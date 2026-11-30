<?php
$is_update = FALSE;
$update_data = array();
$privilege_data = array();
$cnt_settings = array();
$is_cnt_settings = FALSE;
$pre_default_id = $pre_group_name = NULL;

if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$is_cnt_settings = TRUE;

	if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
		$update_data = $output_data["update_data"];
		$privilege_data = $output_data["privilege_data"];
		$is_update = TRUE;
	}
}

if($get_default_role && !empty($get_default_role)){
    $pre_default_id = $get_default_role->ugrp_id;
    $pre_group_name = $get_default_role->ugrp_name;
}

$post_link = $cnt["url"] . "post/";
$put_link = $cnt["url"] . "put/";
$delete_link = $cnt["url"] . "delete/";
$back = $cnt["url"];
$default_role_link = $cnt["url"] . "get_default_role/";
$update_default_role = $cnt["url"] . "update_default_role/";

?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo ($is_update ? 'Update ' : 'Add ') . ucfirst($cnt["short_title"]); ?></span></h3>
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
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="ugrp_name"><?php echo ucfirst($cnt["short_title"]); ?> Name<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <input type="text" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Name"  id="ugrp_name" name="ugrp_name"  class="form-control" <?php
$field_value = NULL;
$temp_value = set_value('ugrp_name');
if (isset($temp_value) && !empty($temp_value)) {
	$field_value = $temp_value;
} else {
	$field_value = (($is_update) ? $update_data['ugrp_name'] : NULL);
}
?>
                                   value="<?php echo $field_value; ?>"
                                   />
                                   <?php echo form_error('ugrp_name'); ?>

                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="ugrp_desc"><?php echo ucfirst($cnt["short_title"]); ?> Description<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-9 col-sm-9 col-xs-12">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('ugrp_desc');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = (($is_update) ? $update_data['ugrp_desc'] : NULL);
                                }
                            ?>
                            <textarea rows="5" placeholder="<?php echo ucfirst($cnt["short_title"]); ?> Description" id="ugrp_desc" name="ugrp_desc" class="form-control tinymce_basic"><?php echo $field_value; ?></textarea>
                            <?php echo form_error('ugrp_desc'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="ugrp_admin"><?php echo ucfirst($cnt["short_title"]); ?> Admin</label>
                        <div class="col-md-2 col-sm-2 col-xs-12">
                            <?php
                            $field_value = FALSE;
                            $temp_value = set_value('ugrp_admin');
                            if (isset($temp_value) && !empty($temp_value) && intval($temp_value) === intval(1)) {
                            	$field_value = TRUE;
                            } else {
                            	$field_value = (($is_update) ? $update_data['ugrp_admin'] : FALSE);
                            }
                            ?>
                            <label class="switch">
                              <input type="checkbox" name="ugrp_admin" id="ugrp_admin" value="1" <?php echo ((isset($field_value) && $field_value) ? "checked='checked'" : NULL); ?>>
                              <span class="slider round"></span>
                            </label>
                            <span class="help-block <?php echo (isset($field_value) && $field_value ? '' : 'hidden'); ?>">You have default admin rights.</span>
                            <?php echo form_error('ugrp_admin'); ?>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <label class="control-label col-lg-3 col-md-3 col-sm-3 col-xs-12" for="ugrp_default">Default <?php echo ucfirst($cnt["short_title"]); ?></label>
                            <div class="col-md-3 col-sm-3 col-xs-12">
                                <?php
                                $field_value = FALSE;
                                $temp_value = set_value('ugrp_default');
                                if (isset($temp_value) && !empty($temp_value) && intval($temp_value) === intval(1)) {
                                    $field_value = TRUE;
                                } else {
                                    $field_value = (($is_update) ? $update_data['ugrp_default'] : FALSE);
                                }
                                ?>
                                <label class="switch">
                                  <input type="checkbox" name="ugrp_default" id="ugrp_default" value="1" <?php echo ((isset($field_value) && $field_value) ? "checked='checked'" : NULL); ?>>
                                  <span class="slider round"></span>
                                </label>
                                <?php /* ?><span class="help-block <?php echo (isset($field_value) && $field_value ? '' : 'hidden'); ?>">You have default admin rights.</span><?php  */ ?>
                                <?php echo form_error('ugrp_default'); ?>
                            </div>
                        </div>
                    </div>
                    <div  id="privilege_div">

                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <!-- <button type="submit" class="btn btn-success" name="<?php echo (($is_update) ? "put" : "post"); ?>">Save</button> -->
                            <input type="hidden" name="<?php echo (($is_update) ? "put" : "post"); ?>">
                            <input type="submit" class="btn btn-success submit_btn" name="<?php echo (($is_update) ? "put" : "post"); ?>" value="Save">
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
            </form>
            </div>
        </div>
    </div>
</div>

<!--
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script> -->
<!-- <script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script> -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<script type="text/javascript">
var id = "<?=($is_update ? $update_data['ugrp_id'] : '')?>";
var ugrp_admin = "<?=($is_update ? $update_data['ugrp_admin'] : 0)?>";
var pre_default_id = "<?= $pre_default_id; ?>";
var pre_group_name = "<?= $pre_group_name ?>";
var is_update = "<?= $is_update; ?>";
$(document).ready(function () {
    $('.collapse').on('shown.bs.collapse', function (event) {
        event.stopPropagation();
        $selected = $(this).parents(".panel-group:first").find(".fa-plus:first");
        $selected.removeClass("fa-plus").addClass("fa-minus");
    }).on('hidden.bs.collapse', function (event) {
        event.stopPropagation();
        $selected = $(this).parents(".panel:first").find(".fa-minus:first");
        $selected.removeClass("fa-minus").addClass("fa-plus");
    });
    $(document).on("click",".parent input[type='checkbox']",function () {
        $this = $(this);
        $higer_priv = [parseInt(2), parseInt(3), parseInt(4)];
        if ($this.prop("checked") == true) {
            //console.log("checked");
            $value = $this.val();
            $index_value = $value - 1;
            var $selected_panel = $this.parents(".panel-group:first");
            var $parent = $this.parents(".parent");
            var $sub_parent = $this.parents(".sub-parent");

            if ($higer_priv.indexOf(parseInt($value)) >= 0) {
                $selected_panel.find("input[type='checkbox']:eq(0)").prop("checked", true);
            }

            if (typeof $parent !== "undefined" && $parent !== null && $parent.length > 0) {
                //$parent.find("input[type='checkbox']:eq(" + $index_value + ")").prop("checked", true);
                if ($higer_priv.indexOf(parseInt($value)) >= 0) {
                    $parent.find("input[type='checkbox']:eq(0)").prop("checked", true);
                } else {
                    $parent.find("input[type='checkbox']:eq(0)").prop("checked", true);
                }
            }
            if (typeof $sub_parent !== "undefined" && $sub_parent !== null && $sub_parent.length > 0) {
                $sub_parent.each(function (index, value) {
                    if (!($selected_panel.is($(value))))
                    {
                        $(value).find("input[type='checkbox']:eq(0)").prop("checked", true);
                    } else {
                        $(value).find("input[type='checkbox']:eq(0)").prop("checked", true);
                    }
                });
            }
        } else {
            //console.log("unchecked");
        }
    });

    $(document).on("click",".parent-panel input[type='checkbox']",function () {
        $this = $(this);
        $value = $this.val();
        var $parent = $this.parents(".parent");
        $index_value = $value - 1;
        var parent_view = $parent.find(".parent-panel input[type='checkbox']:eq(0)").prop("checked");
        if(!parent_view){
            // console.log("calling");
            $parent.find("input[type='checkbox']").prop("checked", false);
        }
        $parent.find(".children").each(function(index,element){
            $(element).find("input[type='checkbox']:eq(" + $index_value + ")").prop("checked", $this.prop("checked"));
        });
    });

    $(document).on("click",".parent .children input[type='checkbox']",function () {
        $this = $(this);
        $value = $this.val();
        $index_value = $value - 1;
        var $parents = $this.parents(".parent");
        var $parent = $this.parents(".children");
        var parent_view = $parent.find("input[type='checkbox']:eq(0)").prop("checked");

        if(!parent_view){
            $parent.find("input[type='checkbox']").prop("checked", false);
            is_check = false;
            $parents.find(".children input[type='checkbox']").each(function(index,element){
                if($(element).prop('checked')){
                    is_check = true;
                }
            });
            if(!is_check){
                // console.log("call");
                $parents.find(".parent-panel input[type='checkbox']:eq(0)").prop("checked",false);
            }
        }
    });

    if(typeof ugrp_admin != "undefined" && ugrp_admin != '' && ugrp_admin == 0){
        get_privilege_list();
    }
    // $('#ugrp_admin').on('ifChecked', function () {
    //     $("#privilege_div").html('');
    //     $(this).parent().parent().next('span').removeClass("hidden");
    // });
    // $('#ugrp_admin').on('ifUnchecked', function () {
    //     ugrp_admin = 0;
    //     $(this).parent().parent().next('span').addClass("hidden");
    //     get_privilege_list();
    // });

    $(document).on('click','#ugrp_admin',function(){
        if($(this). prop("checked") == true){
            $("#privilege_div").html('');
            $(this).parent().next('span').removeClass("hidden");
        }else{
            ugrp_admin = 0;
            $(this).parent().next('span').addClass("hidden");
            get_privilege_list();
        }
    });

    function get_privilege_list(){
        if(ugrp_admin == 0){
            url = "<?php echo base_url() . 'group/get_privilege_list' ?>";
            $.ajax({
                url: url,
                type: "POST",
                data: {"id": id},
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    $("#privilege_div").html('');
                    $("#privilege_div").html(returnData);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        }else{
            $("#privilege_div").html('');
        }
    }

    $("#basic_detail_part_1_form").validate({
        ignore: 'input[type=hidden]:not(.hidden), .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);

            if($(element).parents('div').hasClass('tab-pane')){
                var ids = $(element).parents('div.tab-pane').attr('id');
            }else{
                var ids = $(element).parents('div.tab-pane').attr('id');
            }            
        },
        unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
        },
        validClass: "validation-valid-label",
        success: function (label) {
            label.remove();
        },
        rules: {
            ugrp_name: {
                required: true,
            },
            ugrp_desc: {
                required: true,
            },
        },
         messages: {
            ugrp_name: {
                required: "Please enter role name",
            },
            ugrp_desc: {
                required: "Please enter role description",
            },
        },
        submitHandler: function (form) {
            var default_val = $("#ugrp_default").prop("checked");
            var current_group_name = $("#ugrp_name").val();
            if(pre_default_id && default_val){
                swal({
                    title: "One role named <b>"+pre_group_name+"</b> is already a default role, are you want to make this as a default role? <br/><br/>After making this role as a default will remove any other role as a default and make this <b>"+current_group_name+"</b> role as a default role",
                    type: "success",
                    html: true,
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    closeOnConfirm: false,
                },
                function(param){
                    if(param == false){
                        $("#ugrp_default").prop( "checked", false);
                        return false;
                    }
                    form.submit();
                }); 
            }else{
                form.submit();
            }   
        }  
    });

});

</script>
<script type="text/javascript">

    $(document).ready(function () {
        $('.submit_btn').click(function () {
            var ugrp_name = $('#ugrp_name').val();
            var ugrp_desc = tinymce.get('ugrp_desc').getContent();

            $('.error-message').remove();
            var isValid = true;
            if (ugrp_name === '') {
                $('#ugrp_name').after('<span class="error-message" style="color:red;"><div class="filed_error">Role Name Field  is required.</div></span>');
                isValid = false;
                
            }
            if (ugrp_desc === '') {
                $('#ugrp_desc').after('<span class="error-message" style="color:red;"><div class="filed_error">Role Description Field is required.</div></span>');
                isValid = false;
            }
            return isValid;

        });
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