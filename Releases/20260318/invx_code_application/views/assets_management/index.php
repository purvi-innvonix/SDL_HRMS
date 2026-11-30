<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $post_link = NULL;
    $put_link = NULL;
    $delete_link = NULL;
    $active_assets_link = NULL;

    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    	$update_data = $output_data["update_data"];
    	$is_update = TRUE;
    }
    
    $is_admin = $this->auth->is_admin();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
        $post_link = $cnt["url"] . "post";
        $put_link = $cnt["url"] . "put";
        $delete_link = $cnt["url"] . "delete/";
        $active_assets_link = $cnt["url"] . "active_assigned_assets/";
        $filter_link = $cnt["url"] . "filter_data/";
        $master_asset_link = $cnt["url"] . "load_master_asset";
        $userAssignLink = $cnt["url"] . "user_assets";
        $generateAssetCodePdfLink = $cnt['url']. "generateAssetsCodePdf";
        //$get_vendor_detail = $cnt["url"] . "get_vendor_detail/";
        $allMasterAssetData = $output_data["master_asset_data"];
        $allCountData = $output_data["all_count_asset"];
        $vendor_list = get_vendor_list();
        $getAllUserList = get_user_active_short_list();
    }
    ?>
<style>
   .custom_tooltip {
    position: relative;
    display: inline-block;
    }
    .custom_tooltip .tooltiptext {
    visibility: hidden;
    width: 120px;
    background-color: white;
    border: 1px solid #bbb;
    color: black;
    text-align: center;
    border-radius: 6px;
    padding: 5px 0;
    position: absolute;
    z-index: 1;
    bottom: 100%;
    left: 50%;
    margin-left: -60px;
    }
    .custom_tooltip .tooltiptext::after { 
    content: ""; 
    position: absolute; 
    top: 100%; 
    left: 50%; 
    margin-left: -5px; 
    border-width: 6px; 
    border-style: solid; 
    border-color: #bbb transparent transparent 
    transparent; 
    } 
    .custom_tooltip:hover .tooltiptext {
    visibility: visible;
    }

    .tabbable .nav.nav-tabs .active a {
        color: #333333;
        border-right: 1px solid transparent;
        border-bottom: none !important;
    }
    .tabbable .nav.nav-tabs .active{
        background-color: transparent !important;
        border-bottom: 0px !important;

    }
    .tabbable .nav.nav-tabs li:nth-child(even), .tabbable .nav.nav-tabs li:nth-child(odd) {
        border-bottom: 0px;
    }
    .letter-home-a{
        border-top-color: #eeeeee !important;
        font-size: larger;
    }
    .ass-nav-tab .active a{
         border-bottom: none !important;
    }
    .nav-tabs > li > a{
        border: none !important; 
    }
    .ass-nav-tab .active li:nth-child(2) {
      background: red;
    }
    .ass-awi-li.active, .ass-ocu-nims-li.active{
        border-right: 1px solid #ddd !important;
    }
    .date-filter{
        width: 300px;
        margin: 10px 30px 10px 10px;
        position: absolute; 
        left: 700px; 
        z-index: 1;
    }
    .dataTables_filter input {
        width: 275px;
    }
    /* #searchData {
        display: none;
    } */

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

    .header-scroll-css {
        margin-top: -2px;
    }
    /* End slider */

    .popover {
        max-width: 350px !important;
    }
    .popover-content {
        word-break: break-all !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        white-space: normal !important;
    }
   

</style>
<script type="text/javascript">
    $('body').addClass('sidebar-xs');
</script>
<script src="<?php echo base_url('assets/ckeditor/ckeditor.js'); ?>"></script>

<!-- header -->
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close closebtn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove asset.</p>
                <lable> Reason : <lable>
                <input type ="text" name="reason" id="reason" class="form-control">
                <div id="reason_error" class="validate-div-error" style="color: red;"></div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<!-- start Employee active asset popup -->
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_asset_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Active Asset Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to active assign asset.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Active</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>
<!-- End employee active popup -->

<div class="modal fade" role="dialog" id="priv_generate_pdf">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center><h4 class="modal-title">Generate Assets Code PDF</h4></center>
            </div>
            <div class="modal-body">
                <div class="result" id="table_result">

                </div>
                <form id="form_popup_code_export" method="post" class="form-horizontal steps-validation" action="<?= $generateAssetCodePdfLink; ?>" >
                    <div class="form-group">
                        <label class="control-label" for="ass_code_id">Asset Name<span class="required">*</span></label>
                       
                        <select class="select form-control" name="ass_code_id" id="ass_code_id"  data-parsley-required-message="Please select asset name" data-parsley-errors-container="#ass-error-code" data-placeholder="Select Asset Name">
                       
                        <?php
                        if (isset($allMasterAssetData) && !empty($allMasterAssetData)) {
                            $user_group = set_value('ass_code_id');
                            if (!isset($user_group) || empty($user_group)) {                               
                                $user_group = ($is_update ? $update_data['ass_code_id'] : NULL);
                            }
                            if (!(isset($user_group) && !empty($user_group))) {
                                echo "<option value='' selected='selected' disabled='disabled'>Select Asset</option>";
                            } else {
                                echo "<option value='' disabled='disabled'>Select Assset</option>";
                            }
                            foreach ($allMasterAssetData as $asset) {
                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($asset['id'])) ? "selected='selected'" : "") . "value='" . $asset['id'] . "'>" . $asset['name'] . '  (' . $asset['code'] .')'. "</option>";
                            }
                        }?>
                        </select>
                        
                        <div id="ass-error-code" class="asset-error"></div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn email_temp_close" data-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary Save export_excel_save_btn">Export</button> -->
                        <input type="submit" class="btn btn-primary Save export_excel_save_btn" name="export_dynamic_excel" value="Export">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <?php
    if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add")) || $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
        ?>
    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 mainDivcss"> <!-- Add DIV -->
        <?php $this->load->view("templates/flash_messages");?>
        <div class="page-header page-header-default">
            <div class="page-header-content">
                <div class="page-title">
                    <h3><span class="text-semibold">
                        <?php
                            if ($is_update) {
                                echo "<h3>" . "Update " . $cnt["full_title"] . "</h3>";
                                $fieldClass = "col-lg-12 col-md-12 col-sm-12 col-xs-12";
                                $id = $update_data['id'];
                                $addUrl = base_url() . "assets_management/put/".$id; 
                            } else {
                                echo "<h3>" . "Add " . $cnt["full_title"] . "</h3>";
                                $fieldClass = "col-lg-12 col-md-12 col-sm-12 col-xs-12";
                                $addUrl = base_url() . "assets_management/post"; 
                            }
                            ?>
                        </span>
                    </h3>
                    <a class="heading-elements-toggle"><i class="icon-more"></i></a>
                </div>
            </div>
        </div>

        <?php if ($is_update) { ?>
            <div class="panel panel-white panel-collapsed">
                <div class="panel-heading assPanelCls">
                    <h6 class="text-semibold panel-title theme-color">
                    Assign Users Details
                    </h6>
                    <div class="heading-elements">
                        <ul class="icons-list">
                            <li><a data-action="collapse" class="rotate-180"></a></li>
                        </ul>
                    </div>
                </div>
                <div class="table-responsive" style="display:none;">
                    <table class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>User Name</th>
                                <th>From Date</th>
                                <th>To Date</th>
                            </tr>
                        </thead>    
                        <tbody>
                            <?php
                            if (isset($output_data, $output_data["assetsAllData"]) && !empty($output_data["assetsAllData"]) && count($output_data["assetsAllData"]) > 0) {
                                foreach ($output_data["assetsAllData"] as $key => $v) {
                                    $user_name = $from_date = $to_date = NULL;
                                    $user_name = $v["user_name"];
                                    $from_date = $v["from_date"];
                                    $to_date = $v["to_date"];
                                    echo '<tr>';
                                    echo "<td>".$user_name."</td>";
                                    if(!empty($from_date)){
                                        $fromDate = strtotime($from_date);
                                        $fromDateVal = date("j M, Y", $fromDate);
                                        echo "<td>" .$fromDateVal."</td>";
                                    }
                                    if(!empty($to_date)){
                                        $tillDate = strtotime($to_date);
                                        $toDateVal = date("j M, Y", $tillDate);
                                        echo "<td>".$toDateVal."</td>";  
                                    }else{
                                        echo "<td> Till Date </td>";     
                                    }
                                    echo '</tr>';
                                }
                            }else{
                                echo "<td class='text-center' colspan='3'>This assets is not assign any user.</td>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        
        <?php } ?>

        <div class="panel">
            <div class="panel-body">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post"  action="<?= $addUrl; ?>">
                    <div class="form-group">
                        <div class="<?= $fieldClass; ?>">
                        <label class="control-label" for="ass_main_master_id">Asset Name<span class="required">*</span></label>
                        <?php if($is_update){ ?>
                            <select class="select form-control" name="ass_main_master_id" id="ass_main_master_id" disabled='disabled' required=""  data-parsley-required-message="Please select asset name" data-parsley-errors-container="#ass-error" data-placeholder="Select Asset Name">
                        <?php }else{ ?>
                            <select class="select form-control" name="ass_main_master_id" id="ass_main_master_id" required=""  data-parsley-required-message="Please select asset name" data-parsley-errors-container="#ass-error" data-placeholder="Select Asset Name">
                        <?php } ?>
                        <?php
                        if (isset($allMasterAssetData) && !empty($allMasterAssetData)) {
                            $user_group = set_value('ass_main_master_id');
                            if (!isset($user_group) || empty($user_group)) {                               
                                $user_group = ($is_update ? $update_data['ass_main_master_id'] : NULL);
                            }
                            if (!(isset($user_group) && !empty($user_group))) {
                                echo "<option value='' selected='selected' disabled='disabled'>Select Asset</option>";
                            } else {
                                echo "<option value='' disabled='disabled'>Select Assset</option>";
                            }
                            foreach ($allMasterAssetData as $asset) {
                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($asset['id'])) ? "selected='selected'" : "") . "value='" . $asset['id'] . "'>" . $asset['name'] . '  (' . $asset['code'] .')'. "</option>";
                            }
                        }?>
                        </select>
                        
                        <div id="ass-error"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <?php
                        $field_value = NULL;
                        $temp_value = set_value('purchase_date');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            if ($is_update) {
                                if (isset($update_data['purchase_date']) && !empty($update_data['purchase_date'])) {
                                    $warranty_date = new DateTime($update_data['purchase_date']);
                                    $field_value = $warranty_date->format("d/m/Y");
                                }
                            }
                        }
                        ?>
                        <div class="<?= $fieldClass; ?>">
                        <label class="control-label" for="purchase_date">Purchase Date<span class="required">*</span> </label>
                        <input value="<?php echo $field_value; ?>" id="purchase_date" name="purchase_date" type="text" required="required" data-parsley-required-message="Please select purchase date" class="form-control col-md-7 col-xs-12 date_type"  placeholder="Purchase Date"/>
                        <?php echo form_error('purchase_date'); ?>
                        </div>
                    </div>

                        
                    <div class="form-group">
                        <div class="<?= $fieldClass; ?>">
                        <label class="control-label" for="ven_id">Vendor Name<span class="required">*</span></label>
                        <select class="select form-control" name="ven_id" id="ven_id" required=""  data-parsley-required-message="Please select vendor name" data-parsley-errors-container="#ven-error" data-placeholder="Select Vendor Name">
                        <?php
                        if (isset($vendor_list) && !empty($vendor_list)) {
                            $user_group = set_value('ven_id');
                            if (!isset($user_group) || empty($user_group)) {                               
                                $user_group = ($is_update ? $update_data['ven_id'] : NULL);
                            }
                            if (!(isset($user_group) && !empty($user_group))) {
                                echo "<option value='' selected='selected' disabled='disabled'>Select Vendor</option>";
                            } else {
                                echo "<option value='' disabled='disabled'>Select Vendor</option>";
                            }
                            foreach ($vendor_list as $vendor) {
                                echo "<option " . ((isset($user_group) && intval($user_group) == intval($vendor['id'])) ? "selected='selected'" : "") . "value='" . $vendor['id'] . "'>" . $vendor['first_name'] . ' ' . $vendor['last_name'] . "</option>";
                            }
                        }?>
                        </select>
                        <?php echo form_error('ven_id'); ?>
                        <div id="ven-error"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <?php
                        $field_value = NULL;
                        $temp_value = set_value('warranty_date');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            if ($is_update) {
                                if (isset($update_data['warranty_date']) && !empty($update_data['warranty_date'])) {
                                    $warranty_date = new DateTime($update_data['warranty_date']);
                                    $field_value = $warranty_date->format("d/m/Y");
                                }
                            }
                        }
                        ?>
                        <div class="<?= $fieldClass; ?>">
                        <label class="control-label" for="warranty_date">Warranty Till Date<span class="required">*</span> </label>
                        <input value="<?php echo $field_value; ?>" id="warranty_date" name="warranty_date" type="text" required="required" data-parsley-required-message="Please select warranty till date" class="form-control col-md-7 col-xs-12 date_type"  placeholder="Warranty Till Date"/>
                        <?php echo form_error('warranty_date'); ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <?php
                        $field_value = NULL;
                        $temp_value = set_value('unique_code');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                            $field_value = ($is_update ? $update_data['unique_code'] : NULL);
                        }
                        ?>
                        
                        <div class="<?= $fieldClass; ?>">
                        <label class="control-label" for="unique_code">Unique Code: <span data-container="body" data-toggle="popover" data-placement="top" data-content="<div> <b>CODE/ddmmyy/ww/XX/01</b><ul><li>CODE - Master Asset code</li><li>ddmmyy - Date of purchase</li><li>ww - Warranty period in months</li> <li>XX - Vendor Code</li> <li> 01 - Asset number (incremental) </li></ul><div>"> <i class="icon-eye theme-color view-code"></i> </span>
                        </label>
                            <input value="<?php echo $field_value; ?>" id="unique_code"  name="unique_code"  type="text" disabled class="form-control" placeholder="Unique Code"/>
                            <?php echo form_error('unique_code'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <?php
                        $field_value = NULL;
                        $temp_value = set_value('description');
                        if (isset($temp_value) && !empty($temp_value)) {
                            $field_value = $temp_value;
                        } else {
                        if ($is_update) {
                            if (isset($update_data['description']) && !empty($update_data['description'])) {
                                $field_value = $update_data['description'];
                                }
                            }
                        }
                        ?>
                        <div class="<?= $fieldClass; ?>" id="assDescription">
                        <label class="control-label" for="description">Description</label>
                        <textarea name="description" id="description" class="form-control tinymce_basic" rows="4"><?php echo $field_value; ?></textarea>
                        <?php echo form_error('description'); ?>
                        </div>
                    </div>
                        <?php 
                        $codeLast = null;
                        if ($is_update) {
                            if (isset($update_data['cat_unique_id']) && !empty($update_data['cat_unique_id'])) {
                                $codeLast = $update_data['cat_unique_id'];
                                echo "last code catgero".$codeLast;
                            }
                        }
                        ?>
                    <div class="ln_solid"></div>
                    <div class="static-footer-btn sticky">
                        <div class="">
                            <button type="submit" class="btn btn-success" name="basic_detail">Save</button>
                            <a href="<?= $cnt['url']; ?>" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php } ?>

    <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 tab-dis-div assetListTab"> <!-- Display div -->
        <div style="display: block;border-bottom: 0px solid #ddd;">
            <div class="panel panel-flat" style="display: block; border-left: none; border-right: none;margin-right: 10px;">
                <div class="panel-body1 custom-ass-panel">
                <div class="tabbable">
                <ul class="nav nav-tabs nav-tabs-highlight ass-nav-tab" style="margin-bottom: 0px; display: inline-block; border-bottom: none;">
                        <li class="active ass-li" id="ass-all-li"><a href="#ass-list-div" class="letter-home-a text-bold" id="ass-list-tab" data-toggle="tab">All</a></li>
                        <li class="ass-li" id="ass-awi-li"><a href="#ass-awi-list-div" class="letter-home-a text-bold" data-toggle="tab" id="ass-awi-tab">Available</a></li>
                        <li class="ass-li" id="ass-ocu-nims-li"><a href="#ass-ocu-nims" class="letter-home-a text-bold" data-toggle="tab" id="ass-ocu-nims-tab">Occupied</a></li>
                        <li class="ass-li" id="ass-del-nims-li"><a href="#ass-del-nims" class="letter-home-a text-bold" data-toggle="tab" id="ass-del-nims-tab">Deleted</a></li>
                </ul>
                
                    <div class="page-header page-header-default" style="display: inline-block; position: relative; box-shadow: none !important; float: right;">
                    <?php
                    if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) { //can add permission to acces this code
                        ?>

                    <div class="heading-btn-group text-right">
                        <a href="<?php echo $userAssignLink; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> Assign Asset To User</a>
                        <a href="<?php echo $master_asset_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> Add Master Assets</a>
                    </div>
                  
                <?php
                    }
                    ?>
                    
                </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 form-group date-filter displaydatediv" id="wtId">
                <input id="warrantyTillDate" name="warranty_date" type="text" class="form-control col-md-7 col-xs-12 date_type displayWTD"  placeholder="Warranty Till Date"/>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 form-group userDiv">
            <select class="select form-control ass_uacc_id" name="uacc_id" id="ass_uacc_id"  data-parsley-errors-container="#user-error"  data-parsley-required-message="Please select user account" data-placeholder="Select User">
                <?php
                if (isset($getAllUserList) && !empty($getAllUserList)) {
                    $user_group = $user_id;
                    if (!(isset($user_group) && !empty($user_group))) {
                        echo "<option value='' selected='selected' disabled='disabled'>Select User</option>";
                    } else {
                        echo "<option value='' disabled='disabled'>Select User</option>";
                    }
                    foreach ($getAllUserList as $user) {
                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($user['uacc_id'])) ? "selected='selected'" : "") . "value='" . $user['uacc_id'] . "'>" . $user['first_name'] . ' ' . $user['last_name'] . "</option>";
                    }
                }?>
            </select>
        </div>

        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 form-group pdf-assets" id="wtId">
        <a href="" class="btn theme-bg-color btn-labeled excel_modal_button" data-toggle="modal" data-target="#priv_generate_pdf" data-backdrop="static" data-keyboard="false" data-popup="tooltip"><b><i class="icon-file-pdf"></i></b>Assets Code PDF</a>
        </div>

        <div class="clearfix"></div>
        <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Assets Name</th> 
                    <th>Assets Code</th>
                    <th>Vendor Name</th>
                    <th>Occupied Name</th>
                    <th>Purchase Date</th>
                    <th>Warranty Till Date</th>
                    <!-- <th>Description</th> -->
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    
</div>
<!-- for datatable code -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>


<script type="text/javascript">
var storeMainAssetCountVal= <?php echo json_encode($allCountData); ?>; //STORE ALL Count asset
var selectedId;
var delete_id = null;
var delete_row = null;
var delete_table_select = null;
    
    $(document).ready(function () {
        load_datatable();

        $(function(){
            $('body').popover({
                selector: '[data-toggle="popover"]',
                trigger: 'hover',
                container:'body',
                html: true,
                animation:false
            }).on('hide.bs.popover', function () {
                if ($(".popover:hover").length) {
                return false;
                }                
            }); 
            
            $('body').on('mouseleave', '.popover', function(){
                $('.popover').popover('hide');
            });
        });
        
        $(document).on('click', '#ass-all-li', function(){
            var wt = $('#warranty_date').val('');
            $('.userDiv').show();
            $('.pdf-assets').show();
            $('.excel_modal_button').show();
            $('#ass_uacc_id').val('').trigger('change');
            document.getElementById("wtId").style.marginTop = "0px";
            load_datatable(passPara=1);   
        });

        $(document).on('click', '#ass-awi-li', function(){
            var wt = $('#warranty_date').val('');
            $('#ass_uacc_id').val('').trigger('change');
            $('.userDiv').hide();
            $('.excel_modal_button').hide();
            document.getElementById("wtId").style.marginTop = "-12px";
            load_datatable(passPara=2);    
        });

        $(document).on('click', '#ass-ocu-nims-li', function(){
            var wt = $('#warranty_date').val('');
            $('.userDiv').show();
            $('.pdf-assets').show();
            $('.excel_modal_button').show();
            $('#ass_uacc_id').val('').trigger('change');
            document.getElementById("wtId").style.marginTop = "0px";
            load_datatable(passPara=3);    
        });

        $(document).on('click', '#ass-del-nims-li', function(){       
            var wt = $('#warranty_date').val('');
            $('.userDiv').show();
            $('.pdf-assets').hide();
            $('.excel_modal_button').hide();
            $('#ass_uacc_id').val('').trigger('change');
            document.getElementById("wtId").style.marginTop = "0px";
            load_datatable(passPara=4);    
        });

        $('#warrantyTillDate').on('dp.change', function(e){
            var passPara = 1;
            var currentTabId = $(".ass-li.active").attr('id');
            if(currentTabId == "ass-awi-li"){
                passPara = 2;
            }else if(currentTabId == "ass-ocu-nims-li"){
                passPara = 3;
            }else if(currentTabId == "ass-del-nims-li"){
                passPara = 4;
            }
            load_datatable(passPara);
        });

        //One user select event
        $('#ass_uacc_id').on('select2:select', function (e) {
            var passPara = 1;
            var currentTabId = $(".ass-li.active").attr('id');
            if(currentTabId == "ass-awi-li"){
                passPara = 2;
            }else if(currentTabId == "ass-ocu-nims-li"){
                passPara = 3;
            }else if(currentTabId == "ass-del-nims-li"){
                passPara = 4;
            }
            load_datatable(passPara);
        });

        //not open dropdown after clear and reload datatabel
        $("#ass_uacc_id").select2({
            allowClear: true
        }).on("select2:unselecting", function(e) {
            $(this).data('state', 'unselected');
            let selectedUser = $('#ass_uacc_id').val('');
            var passPara = 1;
            var currentTabId = $(".ass-li.active").attr('id');
            if(currentTabId == "ass-awi-li"){
                passPara = 2;
            }else if(currentTabId == "ass-ocu-nims-li"){
                passPara = 3;
            }else if(currentTabId == "ass-del-nims-li"){
                passPara = 4;
            }
            load_datatable(passPara);
        }).on("select2:open", function(e) {
            if ($(this).data('state') === 'unselected') {
                $(this).removeData('state'); 
                var self = $(this);
                setTimeout(function() {
                    self.select2('close');
                }, 0);
            }    
        });

        function load_datatable(passPara = 1){
            var hideField;
            if(passPara == 3){
                hideField = [{"targets": [ 6 ],"orderable": false,className: "text-center","width":"5%"}, 
                    {"targets": [ 2 ],"orderable": false, "width": "5%"},
                    {"targets": [ 1 ],"width": "12%"},
                    {"targets": [ 3 ],"width": "5%"},
                    {"targets": [ 0 ],"width": "0%"},
                    {"targets": [ 4 ],"width": "5%"},
                    {"targets": [ 5 ],"width": "5%"} 

                ];
            }else if(passPara == 1){
                hideField = [{"targets": [ 6 ],"orderable": false,className: "text-center","width":"5%"},
                    {"targets": [ 3 ],"visible": true, "width": "5%"}, 
                    {"targets": [ 2 ],"orderable": false, "width": "5%"},
                    {"targets": [ 1 ],"width": "12%"},
                    {"targets": [ 0 ],"width": "0%"},
                    {"targets": [ 4 ],"width": "5%"},
                    {"targets": [ 5 ],"width": "5%"}
                ];
            }else if(passPara == 4){
                hideField = [{"targets": [ 6 ],"orderable": false,className: "text-center","width":"5%"},
                    {"targets": [ 3 ],"visible": true, "width": "5%"}, 
                    {"targets": [ 2 ],"orderable": false, "width": "5%"}, 
                    {"targets": [ 6 ],"visible": false, "width": "5%"},
                    {"targets": [ 1 ],"width": "12%"},
                    {"targets": [ 0 ],"width": "0%"},
                    {"targets": [ 4 ],"width": "5%"},
                    {"targets": [ 5 ],"width": "5%"} 
                ];
            }else{
                hideField = [{"targets": [ 6 ],"orderable": false,className: "text-center","width":"5%"},
                    {"targets": [ 3 ],"visible": false, "width": "5%"}, 
                    {"targets": [ 2 ],"orderable": false, "width": "5%"},
                    {"targets": [ 1 ],"width": "12%"},  
                    {"targets": [ 0 ],"width": "0%"},
                    {"targets": [ 4 ],"width": "5%"},
                    {"targets": [ 5 ],"width": "5%"} 
                ];  
            }

            let selectedUser = $('#ass_uacc_id').val();
            var warranty_date = $('#warrantyTillDate').val();
            var all_user_list = $('#all_user_list').DataTable({
                responsive:true,
                "processing": true,
                "serverSide": true,
                "pageLength": 50,
                "destroy": true,
                "order": [[0, "ASC"]],
                "ajax": {
                    "url": "<?=$filter_link?>",
                    "data": { warranty_date, passPara , selectedUser},
                    "type": "POST"
                },
                "columnDefs": hideField,
            });
            $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
    
            /**Delete assets */
            $("#priv_delete_modal button.confirm").on("click", function () {
                let reason;
                reason = $('#reason').val();

                if(!reason){
                    $('#reason_error').show();
                    $("#reason_error").html("please enter valid reason");
                    return false;
                }

                if (typeof delete_id != "undefined" && delete_id != null && (typeof delete_row != "undefined" && delete_row != null) || (typeof delete_row1 != "undefined" && delete_row1 != null)){
                    var url = "<?php echo $delete_link; ?>";
                    $.ajax({
                        url: url,
                        data: {"id": delete_id , "reason": reason},
                        type: "POST",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            if (typeof returnData != "undefined"){
                                if (returnData.is_success){
                                    if((typeof delete_row != "undefined" && delete_row != null)){
                                        all_user_list.row(delete_row).remove().draw(false);
                                    }
                                    all_user_list.draw();
                                    show_stack('success',returnData.msg_string);
                                    setTimeout(function(){
                                        window.location.reload();
                                        $(".alert.bg-success").remove();
                                    },3000);
                                } else {
                                    show_stack('error',returnData.msg_string);
                                    setTimeout(function(){
                                        window.location.reload();
                                        $(".alert.alert-styled-left").remove();
                                    },3000);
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

            /**Active assets */
            $("#priv_delete_asset_modal button.confirm").on("click", function () {                
                if (typeof delete_id != "undefined" && delete_id != null && (typeof delete_row != "undefined" && delete_row != null) || (typeof delete_row1 != "undefined" && delete_row1 != null)){
                    var url = "<?php echo $active_assets_link; ?>";
                    $.ajax({
                        url: url,
                        data: {"id": delete_id},
                        type: "POST",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            if (typeof returnData != "undefined"){
                                if (returnData.is_success){
                                    if((typeof delete_row != "undefined" && delete_row != null)){
                                        all_user_list.row(delete_row).remove().draw(false);
                                    }
                                    all_user_list.draw();
                                    show_stack('success',returnData.msg_string);
                                    setTimeout(function(){
                                        window.location.reload();
                                        $(".alert.bg-success").remove();
                                    },2000);
                                } else {
                                    show_stack('error',returnData.msg_string);
                                    setTimeout(function(){
                                        $(".alert.alert-styled-left").remove();
                                    },2000);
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

            $(document).on("click", ".closebtn", function () {
                $('#reason').val('');
                $('#reason_error').hide();
            });

            $(document).on("click", ".list_delete_btn", function () {
                $this = $(this);
                var data = $this.attr("data-id");
                if (typeof data != "undefined" && data != null && data.length > 0){
                    delete_id = data;
                    delete_row = $this.closest("tr");
                    delete_table_select = $this.closest("table");
                } else {
                    delete_id = null;
                    delete_row = null;
                    delete_table_select = null;
                }
            });

            //$(".view-code" ).click(function() {
            // $(document).on("click", ".view-code", function () {
            //     let code = "<div><ul><li>test</li></ul><div>";
            //     $("#view_code_div").html('<span data-container="body" data-toggle="popover" data-placement="top" data-content="<div><ul><li>PHP</li><li>PYTHON</li><li>JAVA</li><li>ANDROID</li></ul><div>"> <i class="icon-eye theme-color view-code"> </i> </span>');
            // });
        }

        $(".date_type").datetimepicker({
            useCurrent: false,
            format: 'DD/MM/YYYY',
        });

        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
        });
        CKEDITOR.replace('description', {
            height: 200,
            width: '300px',
            allowedContent: true,
            removeFormatAttributes: '',
            toolbarGroups: [
                { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
                { name: 'paragraph', groups: [ 'list', 'align' ] },
                { name: 'insert', groups: [ 'insert' ] },
                { name: 'styles', groups: [ 'styles' ] }
            ],
            removeButtons: 'Source,Save,NewPage,ExportPdf,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,Find,Replace,SelectAll,Form,Checkbox,Radio,TextField,CopyFormatting,RemoveFormat,Strike,Subscript,Superscript,Textarea,Select,Button,ImageButton,HiddenField,Blockquote,CreateDiv,Outdent,Indent,Language,Link,Image,Flash,Unlink,Anchor,Table,Smiley,SpecialChar,PageBreak,Iframe,FontSize,Font,Styles,TextColor,ShowBlocks,Maximize,About,BGColor'
        });

    //     tinymce.init({
    //         selector: '.tinymce_basic',
    //         height: 300,
    //         theme: 'modern',
    //         plugins: [
    //             'advlist autolink lists link image charmap print preview hr anchor pagebreak',
    //             'searchreplace wordcount visualblocks visualchars code fullscreen',
    //             'insertdatetime media nonbreaking save table contextmenu directionality',
    //             'emoticons template paste textcolor colorpicker textpattern imagetools codesample toc'
    //         ],
    //         toolbar1: 'styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist',
    //         image_advtab: true,
    //         templates: [
    //             {title: 'Test template 1', content: 'Test 1'},
    //             {title: 'Test template 2', content: 'Test 2'}
    //         ],
    //         content_css: [
    //             '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
    //             '//www.tinymce.com/css/codepen.min.css'
    //         ]
    //     });
    });

    $('#ass_main_master_id').on('select2:select', function (e) {
        createAssetsCode();
    });

    $('#ven_id').on('select2:select', function (e) {
        createAssetsCode();
    });

    //Create dynamic assets code function
    function createAssetsCode() {
        let selectedId = $('#ass_main_master_id').val();
        let purchaseDate = $("#purchase_date").val();
        let timePeriodWt = $("#warranty_date").val();
        let ven_id = $("#ven_id").val();

        let changeFormatePurchaseDate = purchaseDate.split("/").reverse().join("-"); //change purchase date formate
        let changeFormateWtDate = timePeriodWt.split("/").reverse().join("-"); //change wt date formate
        
        const monthsBtwnDates = (startDate, endDate) => {
            startDate = new Date(startDate);
            endDate = new Date(endDate);
            return Math.max(
                (endDate.getFullYear() - startDate.getFullYear()) * 12 +
                endDate.getMonth() -
                startDate.getMonth(),
                0
            )
        };
        
        let wtPeriodsInMonth = monthsBtwnDates(changeFormatePurchaseDate, changeFormateWtDate); //warranty periods in month //third pera
        let vendorCode = "VAN".concat(ven_id); //Fourth Per

        //Change date formate
        let firstDt = purchaseDate.replace("/", "");
        let finalPurchaseDate = firstDt.replace("/", ""); //create date with this formate : 15042022 //second pera

        if(selectedId){   
            var getRemoveIndex = $.map(storeMainAssetCountVal, function(elementOfArray, indexInArray) {
                if (elementOfArray.id == selectedId) {
                    return indexInArray;
                }
            });

            //var selectedName = storeMainAssetCountVal[getRemoveIndex].name;
            var selectedCode = storeMainAssetCountVal[getRemoveIndex].code;
            var totalVal = storeMainAssetCountVal[getRemoveIndex].total_assets_count;
            var totalCountValId = ++totalVal;

            let lastCatId = "<?php echo $codeLast; ?>";
            let totalCountVal = null;

            if(lastCatId){
                totalCountVal = lastCatId;
            }else{
                totalCountVal = totalCountValId;
            }
            
            var title_code = selectedCode.toUpperCase();
            let trimCode = title_code.trim(); //first Pera of code  
            var getstValue= "/";

            let conWithSecond = trimCode.concat(getstValue);
            let withSecondPera = conWithSecond.concat(finalPurchaseDate); //with first and second pera
            let conwithThird = withSecondPera.concat(getstValue);
            let withThirdPera = conwithThird.concat(wtPeriodsInMonth);
            let conWithFourth = withThirdPera.concat(getstValue);
            let withFourth = conWithFourth.concat(vendorCode);
            let conWithFifthPera = withFourth.concat(getstValue);
            let finalCode = conWithFifthPera.concat(totalCountVal); //generate final code
            $("#unique_code").val(finalCode);
        }else{
            $("#unique_code").val("");
        }
    }

    $('#ass_main_master_id').on("select2:unselect", function (e) {
        $("#unique_code").val("");
    });  
    
    $('#ven_id').on("select2:unselect", function (e) {
        $("#unique_code").val("");
    });
    

    $(document).on('change keyup blur', '#ass_main_master_id', function(){
      var ass_main_master_id = $('#ass_main_master_id').val();
      if(ass_main_master_id) {
          $('#parsley-id-5').remove();
      }
    });

    $(document).on('change keyup blur', '#ven_id', function(){
      var ven_id = $('#ven_id').val();
      if(ven_id) {
          $('#parsley-id-9').remove();
      }
    });

    $(document).on('change keyup blur', '#warranty_date', function(){
      var warranty_date = $('#warranty_date').val();
      if(warranty_date) {
          $('#parsley-id-11').remove();
      }
      createAssetsCode();
    });

    $(document).on('change keyup blur', '#purchase_date', function(){
      var purchase_date = $('#purchase_date').val();
      if(purchase_date) {
          $('#parsley-id-7').remove();
      }
      createAssetsCode();
    });

    //dom ready handler
    jQuery(function ($) {
        //form submit handler
        $('#form_popup_code_export').submit(function (e) {
            //check atleat 1 checkbox is checked
            let passCodeVal = $('#ass_code_id').val();
            
            if(!passCodeVal){
                $("#ass-error-code").html("please select asset");
                return false;
                e.preventDefault();
            }else{
                $("#priv_generate_pdf").modal('hide');
            }
        })
    });

    $(document).on('change keyup blur', '#ass_code_id', function(){
        var ass_main_master_id = $('#ass_code_id').val();
        if(ass_main_master_id) {
            $('#ass-error-code').remove();
        }
    });

</script>