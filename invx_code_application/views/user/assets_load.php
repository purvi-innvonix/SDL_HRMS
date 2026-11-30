<?php
$assetAddUrl = base_url().'user/assignAsset';

//Assets Permission
$isAssetsView = $isAssetsInsert = $isAssetsEdit = $isAssetsDelete = FALSE;
if(isset($cnt_settings) && !empty($cnt_settings)){
    $cnt = $cnt_settings["cnt"];
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];
    $assetsView = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_1'];
    $assetsInsert = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_2'];
    $assetsEdit = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_3'];
    $assetsDelete = $cnt_child["cnt_10_7"]['childs']['cnt_10_7_4'];
    if ($this->auth->is_privileged($assetsView["privilege_key"], $assetsView["privilege_require"])) {
        $isAssetsView = TRUE;
    }
    if ($this->auth->is_privileged($assetsInsert["privilege_key"], $assetsInsert["privilege_require"])) {
        $isAssetsInsert = TRUE;
    }
    if ($this->auth->is_privileged($assetsEdit["privilege_key"], $assetsEdit["privilege_require"])) {
        $isAssetsEdit = TRUE;
    }
    if ($this->auth->is_privileged($assetsDelete["privilege_key"], $assetsDelete["privilege_require"])) {
        $isAssetsDelete = TRUE;
    }

    $getAllUserList = get_user_active_short_list();
}

 //If user have Add permission
if($is_edit && $isAssetsInsert){
?>
<!-- start Employee remove asset popup -->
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
<!-- End employee remove popup -->

    <?php if($is_asset_page){ ?>
    <div class="form-group row">
        <label for="user_group" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3"> Select User Account<span class="require">*</span></label>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <select class="select2 form-control ass_uacc_id" name="uacc_id" id="ass_uacc_id"  data-parsley-errors-container="#user-error"  data-parsley-required-message="Please select user account" data-placeholder="Select User Account">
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
            <?php echo form_error('uacc_id'); ?>
        </div>
        <div id="user-assign-err" class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: 25%;color:red"></div>
    </div>
    <?php } ?>

<div class="form-group row">
    <label for="asset-group" class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3"> Select Asset<span class="require">*</span></label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
        <div class="multi-select-full">
            <select class="multiselect-filtering" multiple="multiple" tabindex="5"  name="ass_id[]" id="ass_id" data-placeholder="Select Assets">
                <option value="" disabled="disabled">Select Assets</option>
                <?php 
                $field_value = "";
                if(!empty($getAssetsAvailData && count($getAssetsAvailData) > 0)){               
                    foreach ($getAssetsAvailData as $key => $value) {
                        echo "<option value='" . $value['id'] . "' ".($field_value == $value['id'] ? 'selected': '').">" .$value['name'].'---'.$value['unique_code']. "</option>";
                    }
                }
                ?>
            </select>
            <?php echo form_error('ass_id'); ?>
        </div>
    </div>
    <div id="asset-assign-err" class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: 25%;color:red"></div>
</div>
<div class="form-group row">
    <label class="control-label text-right col-lg-3 col-md-3 col-sm-3 col-xs-3" for="from_date">Assign From Date<span class="require">*</span> </label>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
        <input id="from_date" tabindex="2" name="from_date" type="text" class="form-control col-md-7 col-xs-12 date_type"  placeholder="Assign From Date"/>
        <?php echo form_error('from_date'); ?>
    </div>
    <div id="asset-from-date-err" class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: 25%;color:red"></div>
</div>
<div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 assetSaveButton"> 
    <a tabindex="3" class="btn btn-success assign-asset-btn">Save</a>
    <a tabindex="4" class="btn btn-danger assign-cancel-btn">Cancel</a>
</div>
<?php  
} 
$tableStyle = ($isAssetsInsert) ? "margin-top:35px;" : "";

if(($is_edit && $isAssetsView) || !$is_edit){
?>
<table id="assets-listing-tbl" class="table table-striped table-bordered table-responsive" cellspacing="0" width="50%" style="<?= $tableStyle; ?>">
    <thead>
        <tr>
            <th> Asset Name</th>
            <th> Asset Code</th>
            <th>Assign Date</th>
            <?php if($is_edit && $isAssetsInsert){ ?>
            <th width="10%"> Action </th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php
            if (!empty($asset_data_display) && count($asset_data_display) > 0) {
                foreach ($asset_data_display as $key => $assData) {
                    $id = $assData['id'];
                    $ass_id = $assData['ass_id'];
                    $unique_code = $assData['unique_code'];
                    $assName = $assData['assets_name'];
                    $description = htmlspecialchars_decode($assData['description']);
                    if($assData['from_date']){
                        $start_date = strtotime($assData['from_date']);
                        $from_date = date("d M, Y", $start_date); 
                    }
                    $descriptionDiv = '<div>'. $description .'</div>';

                    $delete_str = "<a href='' data-toggle='modal' data-target='#priv_delete_asset_modal' title='Deallocate' 
                    data-popup='tooltip' class='list_delete_btn_asset' data-id='" . $id . "' data-asset-id='" . $ass_id . "' style='color: orange;'><i class='icon-rotate-ccw3 font-lg'></i></a>";
                    echo "<tr assets-tr-".$id.">";
                    echo "<td>".$assName."</td>";
                    // echo "<td>".$unique_code."</td>";
                    echo "<td><span data-container='body' data-toggle='popover' data-placement='top' data-content='".$descriptionDiv."'>" . $unique_code . "<span></td>";

                    echo "<td>".$from_date."</td>";
                    if($is_edit && $isAssetsInsert){
                        echo "<td>".$delete_str."</td>";
                    }
                    echo "</tr>";
                } 
            }else {
               echo "<tr>";
               echo "<td colspan='4' align='center'>As of now no any assets assign</td>";
               echo "</tr>";
            }  
        ?>
    </tbody>
</table>
<?php } ?>
<script type="text/javascript" src="<?php echo base_url(). 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>

<script type="text/javascript">
var is_asset_page = "<?php echo $is_asset_page; ?>";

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

$( ".assign-asset-btn" ).bind( "click", function() { 
    if(is_asset_page){
        var user_id = $("#ass_uacc_id").val();
    }else{
        var user_id = uacc_id;
    }
    var emp_edit = true;
    var ass_id = $("#ass_id").val();
    var from_date = $("#from_date").val();
    if (!ass_id) {
        $("#asset-assign-err").html("Please select assets");
    }
    if (!from_date) {
        $("#asset-from-date-err").html("Please enter from date");
    }
    if(!user_id){
        $("#user-assign-err").html("Please select user");
    }
    if(!ass_id || !from_date){
        return false;
    } 
    var url = '<?php echo $assetAddUrl ?>';
    
    $.ajax({
        url: url,
        type: "POST",
        data: {ass_id , from_date, user_id},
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
                if(is_asset_page == 1){
                var assetsPara = {'emp_edit':emp_edit,'user_id': user_id,'is_asset_page':is_asset_page}
                $(".assets-page_contain").load(load_assets_page, {'assets_para' : assetsPara});
                }else{
                    var assetsPara = {'emp_edit':emp_edit,'user_id': user_id,'is_asset_page':is_asset_page}
                    $(".assets-page_contain").load(load_assets_page, {'assets_para' : assetsPara});

                    $(".assets_previos_page_contain").load(load_assets_previos_assets, 
                    {'assets_para' : assetsPara});
                }
                
            });
        },
        error: function (xhr, ajaxOptions, thrownError) {
            show_stack('error','Server encounter an error');
        },
        complete: function () {
            waitingDialog.hide();
        }
    });
});

$('#ass_uacc_id').on('select2:select', function (e) {
    var ass_uacc_id = $('#ass_uacc_id').val();
    $.when().done(function() {
        var assetsPara = {'user_id': ass_uacc_id,'is_asset_page':is_asset_page}
        $(".assets-page_contain").load(load_assets_page, {'assets_para' : assetsPara});
    });
});

$(document).on('change keyup blur', '#ass_uacc_id', function(){
    var ass_uacc_id = $('#ass_uacc_id').val();
    if(ass_uacc_id) {
        $('#user-assign-err').remove();
    }
});

$(document).on('change keyup blur', '#ass_id', function(){
    var ass_id = $('#ass_id').val();
    if(ass_id) {
        $('#asset-assign-err').remove();
    }
});

$(document).on('change keyup blur', '#from_date', function(){
    var from_date = $('#from_date').val();
    if(from_date) {
        $('#asset-from-date-err').remove();
    }
});

$(".date_type").datetimepicker({
    format: 'DD/MM/YYYY',
});

// Start Delete assign asset popup code 
$("#priv_delete_asset_modal button.confirm").on("click", function () {
    if (typeof delete_id != "undefined" && delete_id != null && (typeof delete_row != "undefined" && delete_row != null) && (typeof assetsId != "undefined" && assetsId != null)){
        var delUrl = base_url +"user/delete_assign_asset/";
        var emp_edit = true; 
        if(is_asset_page){
            var user_id = $("#ass_uacc_id").val();
        }else{
            var user_id = uacc_id;
        } 
        $.ajax({
            url: delUrl,
            type: "POST",
            data: {
                "deleteId" : delete_id,
                "assetsId" :  assetsId,
                },
            beforeSend: function () {
                $(this).attr('disabled', 'disabled');
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success){
                    $('#assets-tr-'+delete_id).remove();
                    show_stack('success',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.bg-success").remove();
                    },3000);
                } else {
                    show_stack('error',returnData.msg_string);
                    setTimeout(function(){
                        $(".alert.alert-styled-left").remove();
                    },3000);
                }
                $("#priv_delete_asset_modal").modal('hide');

                $.when().done(function() {
                    if(is_asset_page == 1){
                        var assetsPara = {'emp_edit':emp_edit,'user_id': user_id,'is_asset_page':is_asset_page}
                        $(".assets-page_contain").load(load_assets_page, {'assets_para' : assetsPara});
                    }else{
                        var assetsPara = {'emp_edit':emp_edit,'user_id': user_id}
                        $(".assets-page_contain").load(load_assets_page, {'assets_para' : assetsPara});
                        $(".assets_previos_page_contain").load(load_assets_previos_assets, 
                        {'assets_para' : assetsPara});
                    }
                    $( ".modal-backdrop" ).remove();
                    $('#body').removeClass();
                    $("#body").addClass('no-banner pace-done');
                    $("#body").removeAttr("style");
                });
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error','Server encounter an error');
            },
            complete: function () {
                $(this).removeAttr("disabled");
                waitingDialog.hide();
            }
        });
    }
});
$(document).on("click", ".list_delete_btn_asset", function () {
    $this = $(this);
    var data = $this.attr("data-id");
    assetsId = $this.attr("data-asset-id");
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

$( ".assign-cancel-btn" ).on( "click", function() { 
    $('.multiselect-filtering').multiselect("deselectAll", false).multiselect("refresh");
    $('.multiselect-container li span').removeClass('checked');
    $("#from_date").val('');
});

//not open dropdown after clear
$("#ass_uacc_id").select2({
    allowClear: true
}).on("select2:unselecting", function(e) {
    $(this).data('state', 'unselected');
}).on("select2:open", function(e) {
    if ($(this).data('state') === 'unselected') {
        $(this).removeData('state'); 
        var self = $(this);
        setTimeout(function() {
            self.select2('close');
        }, 0);
    }
});

$('#ass_uacc_id').on("select2:unselect", function (e) {
    $.when().done(function() {
        var assetsPara = {'is_asset_page':is_asset_page}
        $(".assets-page_contain").load(load_assets_page, {'assets_para' : assetsPara});
    });
});  


$(".ass_uacc_id").select2();
$(".ass_uacc_id").select2({
    allowClear: true
});
</script>