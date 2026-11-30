<?php 
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["child"];
        $child = NULL;
        $is_cnt_settings = TRUE;
        $post_link = $cnt["url"] . "post";
    }
    $depList = get_department_list(); //GET ALL Active Department List
?>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default"> <!-- Add Skill Header Div -->
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                    <?php
                    	echo "<h3>" . "Add " . $cnt["short_title"] . "</h3>";
                    ?>
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div> <!-- END Add Skill Header Div -->

<div class="row"> <!-- Add Skill Div Row -->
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
            <form id="add_skill_form" data-parsley-validate class="form-horizontal form-label-left" method="post">
                <div class="form-group">
                        <label class="control-label text-right col-lg-2 col-md-3 col-sm-3 col-xs-12" for="name">Skill Name<span class="require">*</span>
                        </label>
                        <div class="col-lg-3 col-md-6 col-sm-9 col-xs-12">
                            <input id="name" name="name"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Skill Name"/>
                            <?php echo form_error('name'); ?>
                        </div>
                        <!-- <div id="vendor-firstname-err" class="col-lg-12 col-md-12 col-sm-12 col-xs-12"></div> -->

                       
                        <label class="control-label text-right col-lg-2 col-md-3 col-sm-3 col-xs-12" for="dep_id">Department<span class="require">*</span>
                        </label>
                        <div class="col-lg-3 col-md-6 col-sm-9 col-xs-12">
                            <select class="select form-control" name="dep_id" id="dep_id" data-placeholder="Select Department Name">
                            <?php
                            if (isset($depList) && !empty($depList)) {
                                $user_group = set_value('dep_id');
                                if (!isset($user_group) || empty($user_group)) {                               
                                    echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
                                } 
                                foreach ($depList as $department) {
                                    echo "<option " . ((isset($user_group) && intval($user_group) == intval($department['dept_id'])) ? "selected='selected'" : "") . "value='" . $department['dept_id'] . "'>" . $department['dept_name'] . "</option>";
                                }
                            }?>
                            </select>
                        <!-- <div id="dep-error"></div> -->
                        <?php echo form_error('dep_id'); ?>
                        </div>
                </div>

                <div class="form-group skill_des">
                    <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="description">Description</label>
                    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12">
                    <textarea name="description" id="description" class="form-control tinymce_basic" rows="7" placeholder="Description"></textarea>
                    <?php echo form_error('description'); ?>
                    </div>
                </div>

                <div class="btn_skill">
                    <a href="<?= $cnt['url']; ?>" class="btn btn-danger">Cancel</a>
                    <button type="submit" class="btn btn-success" name="skill_detail">Save</button>
                </div>

            </form>
        </div>
    </div>

    </div>
</div> <!-- End Add Skill Div Row -->

<div id="skillListContain"> <!-- To load skill listing page div -->
<?php $this->load->view("skill/skill_listing"); ?>
</div> <!-- End To load skill listing page div -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script type="text/javascript"> /* Start Javascript Code */

$(document).ready(function(){ /* Check Javascript validation after insert Code */
    $("#add_skill_form").validate({
        rules: {
            name: {
                required: true
            },
            dep_id: {
                required: true
            }
        },
        messages: {
            name: {
                required: "please enter skill name"
            },
            dep_id: {
                required: "please select department"
            }
        },

        errorPlacement: function(error, element) {
            if(element.attr("name") == "dep_id"){
                error.insertAfter(element.next('.select2-container'));
            }else{
                error.insertAfter(element);
            }
          },

        submitHandler: function(form) {
            var data = $("#add_skill_form").serialize();
            var url = '<?php echo $cnt["url"] . "post"; ?>';
            var loadAllRecordFun = base_url +"skill/load_skill_all_record";
            $.ajax({ /* Ajax call to insert data */
                url: url,
                type: "POST",
                data: data,
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                  if (returnData.is_success) {
                     show_stack('success',returnData.msg_string);
                     setTimeout(function(){
                        $(".alert.bg-success").remove();
                     },3000);
                  }else{
                    show_stack('error',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.alert-styled-left").remove();
                    },3000);
                  }
                    $.when().done(function() {
                        $("#skillListContain").load(loadAllRecordFun);
                    });
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                  waitingDialog.hide();
                  $('#name').val("");
                  $('#dep_id').val(null).trigger('change');
                  $('#description').val("");
                }
            });
        }

    });
}); /* End Javascript validation after insert Code */

$(document).on('change keyup blur', '#dep_id', function(){ /* Department Error Remove code  */
    var dep_id = $('#dep_id').val();
    if(dep_id) {
        $('#dep_id-error').remove();
    }
}); /* End Department Error Remove code  */
</script> <!-- End Javascript Code -->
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