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
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
    }
    $is_admin = $this->auth->is_admin();
    $back = base_url()."administrative/letter_type/";
    ?>
<style type="text/css">
    .page-header-default{
        margin-bottom: 10px;
    }
</style>    
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo (($is_cnt_settings) ? ucwords($child["full_title"]) : NULL); ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>">
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('title');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['title'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="title">Title:<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="title" name="title" type="text" required="required" data-parsley-required-message="Please enter title" class="form-control" placeholder="Letter Type Title"/>
                            <?php echo form_error('title'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('letter_type_key');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['letter_type_key'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="letter_type_key">Key:
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <?php 
                                $read_only = "";
                                if($is_update){
                                    $read_only = 'readonly="readonly"';
                                }
                            ?>
                            <input value="<?php echo $field_value; ?>" id="letter_type_key" name="letter_type_key" type="text" <?= $read_only; ?> class="form-control" placeholder="Letter Type Key"/>
                            <?php echo form_error('letter_type_key'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <?php
                            $field_value = NULL;
                            $temp_value = set_value('front_end_text');
                            if (isset($temp_value) && !empty($temp_value)) {
                                $field_value = $temp_value;
                            } else {
                                $field_value = ($is_update ? $update_data['front_end_text'] : NULL);
                            }
                            ?>
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="front_end_text">Front End Title:<span class="required">*</span>
                        </label>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <input value="<?php echo $field_value; ?>" id="front_end_text" name="front_end_text" type="text" required="required" data-parsley-required-message="Please enter front end title" class="form-control" placeholder="Front End Title"/>
                            <?php echo form_error('front_end_text'); ?>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?php echo $back; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script type="text/javascript">  
    $(document).ready(function () {
        var page_status = "<?php echo $is_update; ?>";
        $('#title').bind('keyup blur',function(){ 
            var node = $(this);
            node.val(node.val().replace(/\s\s+/g, ' ') ); 
        });
        if(!page_status){
            $('#title').bind('keyup blur',function(){
                var title_value = $("#title").val().toLowerCase();
                var trimStr = title_value.trim();
                var store_key = trimStr.replace(/ /g,"_");
                $("#letter_type_key").val(store_key);
            });
        } 
    });
</script>