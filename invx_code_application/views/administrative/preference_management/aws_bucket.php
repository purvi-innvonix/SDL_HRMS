<?php
    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
        $update_data = $output_data["update_data"];
        $is_update = TRUE;
        // echo '<pre>';
        // print_r($update_data);exit;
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
    $delete_link = $cnt["url"] . "delete/";
    $add_ip_link = $cnt["url"] . "add_ip/";
    /*back*/
    $link = base_url() . "administrative/preference/";
    
    // echo "<pre>";
    // print_r($output_data);
    ?>
<style type="text/css">
    .static-footer-btn.sticky {
    width: calc(100% - 440px);
    }
    .aws-static{
        color: #f5001d;
        font-size: 1em;
        line-height: 1.5em;
        font-weight: 400;
        font-style: italic;
    }
    /*.aws-url-div{
        margin-top: 15px;
        border-width: 1px;
        border-style: solid;
        border-radius: 3px;
        border: 1px solid #ddd;
        display: block;
        padding: 10px 20px 10px 20px;
    }*/
    .aws-url-main-div{
        display: flex;
        justify-content: center;
    }
    .url-lbl{
        color: #687078;
        font-style: italic;
        padding-top: 7px;
    }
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
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($output_data["title"]) ? ucwords($output_data["title"]) : NULL; ?>
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
                <form id="preference_aws_bucket_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo base_url() . 'administrative/preference/aws_bucket_put'; ?>">
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="access_key">Access Key<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('access_key');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['preferences'][0]['access_key'] : NULL);
                                }
                                ?>
                            <input type="text" name="access_key" placeholder="Access Key" id="access_key" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter access key">
                            <?php echo form_error('access_key'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="secret_key">Secret Key<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('secret_key');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['preferences'][0]['secret_key'] : NULL);
                                }
                                ?>
                            <input type="text" name="secret_key" placeholder="Secret Key" id="secret_key" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter secret key">
                            <?php echo form_error('secret_key'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="bucket_name">Bucket Name<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('bucket_name');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['preferences'][0]['bucket_name'] : NULL);
                                }
                                ?>
                            <input type="text" name="bucket_name" placeholder="Bucket Name" id="bucket_name" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter bucket name">
                            <?php echo form_error('bucket_name'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12" for="region">Region<span class="required">*</span></label>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <?php
                                $field_value = NULL;
                                $temp_value = set_value('region');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['preferences'][0]['region'] : NULL);
                                }
                                ?>
                            <input type="text" name="region" placeholder="Region" id="region" class="form-control" value = "<?php echo $field_value; ?>" required data-parsley-required-message="Please enter region">
                            <?php echo form_error('region'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-4 col-md-4 col-sm-4 col-xs-12">URL</label>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                            <label class="url-lbl">https://<span class='aws-static' id="url-bucket-name">bucket-name</span>.s3.<span class='aws-static' id='url-region'>Region</span>.amazonaws.com/</label>
                        </div>
                    </div>
                    <?php /* ?> <div class="form-group aws-url-main-div">
                        <div class="aws-url-div">
                            <label class="url-lbl">https://<span class='aws-static' id="url-bucket-name">bucket-name</span>.s3.<span class='aws-static' id='url-region'>Region</span>.amazonaws.com/</label> 
                        </div>
                    </div> <?php */ ?>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail" id="submit_btn">Save</button>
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
    $(document).ready(function(){
        $(".sidebar.sidebar-secondary.sidebar-default li").removeClass("active");
        $(".sidebar.sidebar-secondary.sidebar-default li.aws-bucket").addClass("active");

        var bucket_name = $("#bucket_name").val();
        var region = $("#region").val();
        if(bucket_name){
            $("#url-bucket-name").removeClass("aws-static");
            $("#url-bucket-name").text(bucket_name);
        }
        if(region){
            $("#url-region").removeClass("aws-static");
            $("#url-region").text(region);
        }
      
        $('body').on('blur change', '#bucket_name', function() {
            var aws_bucket_val = $(this).val();
            if(aws_bucket_val){
                $("#url-bucket-name").removeClass("aws-static");
                $("#url-bucket-name").text(aws_bucket_val);
            }else{
                $("#url-bucket-name").removeClass("aws-static");
                $("#url-bucket-name").addClass("aws-static");
                $("#url-bucket-name").text("bucket-name");
            }
        });

        $('body').on('blur change', '#region', function() {
            var aws_region_val = $(this).val();
            if(aws_region_val){
                $("#url-region").removeClass("aws-static");
                $("#url-region").text(aws_region_val);
            }else{
                $("#url-region").removeClass("aws-static");
                $("#url-region").addClass("aws-static");
                $("#url-region").text("Region");
            }
        });

    });
</script>