<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $child = NULL;
    $delete_link = NULL;
    $put_link = NULL;

    $is_update = FALSE;
    if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    	$update_data = $output_data["update_data"];
    	$is_update = TRUE;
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
    $delete_link = $cnt["url"] . "deleteMasterAsset/";
    $put_link = $cnt["url"] . "editMasterAsset/";
    $masterAssetList = $cnt["url"] . "master_asset_list/";
    $back = base_url() . "assets_management/";
?>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div class="modal fade" tabindex="-1" role="dialog" id="master_asset_del_model"> <!-- Delete Model Div -->
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove asset.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm" >Remove</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div> <!-- End Delete Model Div -->

<div class="page-header page-header-default"> <!-- Add Asset Master Header Div -->
<div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            Add Master Asset</span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a><a class="heading-elements-toggle"><i class="icon-more"></i></a></div>

                <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $back;?>" class="btn btn-labeled theme-bg-color"><b><i class="icon-arrow-left15"></i></b>Back To List</a>
            </div>
        </div>
        
    </div>
</div> <!-- END Add Asset Master Header Div -->

<div class="row"> <!-- Add Master Asset Div Row -->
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
                <form id="add_asset_form" data-parsley-validate class="form-horizontal form-label-left" method="post">
                    <div class="form-group">
                            <label class="control-label text-right col-lg-2 col-md-3 col-sm-3 col-xs-12" for="name">Asset Name<span class="require">*</span>
                            </label>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <input id="name" name="name"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Asset Name"/>
                                <?php echo form_error('name'); ?>
                            </div>

                            <label class="control-label text-right col-lg-2 col-md-3 col-sm-3 col-xs-12" for="code">Asset Code<span class="require">*</span>
                            </label>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <input id="code" name="code"  type="text" class="form-control col-md-7 col-xs-12" placeholder="Asset Code"/>
                                <?php echo form_error('code'); ?>
                            </div>
                    </div>

                    <div class="form-group skill_des">
                        <label class="control-label col-lg-2 col-md-3 col-sm-3 col-xs-12" for="description">Description</label>
                        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12">
                        <textarea name="description" id="description" class="form-control tinymce_basic" rows="5" placeholder="Description"></textarea>
                        <?php echo form_error('description'); ?>
                        </div>
                    </div>

                    <div class="btn_asset_master">
                        <a href="<?= $back ?>" class="btn btn-danger">Cancel</a>
                        <button type="submit" class="btn btn-success" name="add_master_asset">Save</button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div> <!-- End Add Master Asset Div Row -->

<div class="page-header page-header-default"> <!-- Display Asset Master Header Div -->
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                    <?php
                    	echo "<h3>" . "All Master " . $cnt["short_title"] . "</h3>";
                    ?>
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div> <!-- END Display Asset Master Header Div -->

<div class="row" id="AssetListContain"> <!-- Display All Master Skill div -->
    <div class="clearfix"></div>
    <table id="asset-list-tbl" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <!-- <th>Sr. No</th> -->
                <th>Asset Name </th> 
                <th>Asset Code</th>
                <th>Description</th>
                <th>Create Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div> <!-- End Display All Master Skill div -->

<script src="<?php echo base_url() . "assets/vendors/"; ?>tinymce/tinymce.min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
    load_datatable();
    var getName;
    var getCode;
    var getDesc;

    function load_datatable(){
        var all_user_list = $('#asset-list-tbl').DataTable({
            responsive:true,
            "processing": true,
            "serverSide": true,
            "destroy": true,
            "pageLength": 20,
            "order": [[3, "ASC"]],
            "ajax": {
                "url": "<?=$masterAssetList?>",
                "type": "POST"
            },
            'createdRow': function( row, data, dataIndex ) {
                var getId = $(row).find("td:eq(0)").find("span").attr("id");
                $(row).addClass("asset-tr");
                $(row).attr("id","asset_tr_"+getId);
                $(row).attr("data-id",getId);
               
                $(row).find("td:eq(0)").addClass("asset-name");
                $(row).find("td:eq(1)").addClass("asset-code");
                $(row).find("td:eq(2)").addClass("asset-des");
            },
            "columnDefs": [{"targets": [ 4 ],"orderable": false,className: "text-center"},{"targets": [ 2 ],"width": "40%"}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    }

    $("#add_asset_form").validate({ /* Insert Master asset form event */
        rules: {
            name: {
                required: true
            },
            code: {
                required: true
            }
        },
        messages: {
            name: {
                required: "please enter asset name"
            },
            code: {
                required: "please enter asset code"
            }
        },

        submitHandler: function(form) {
            var data = $("#add_asset_form").serialize();

            var url = '<?php echo $cnt["url"] . "add_master_asset"; ?>';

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
                        $.when().done(function() {
                            load_datatable();
                        });
                        $('#name').val("");
                        $('#code').val("");
                        $('#description').val(""); 
                    }else{
                        show_stack('error',returnData.msg_string);
                        setTimeout(function(){
                            $(".alert.alert-styled-left").remove();
                        },3000);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        }

    }); /**End Insert Code */

    $("#master_asset_del_model button.confirm").on("click", function () {
        if (typeof delete_id != "undefined" && delete_id != null && (typeof delete_row != "undefined" && delete_row != null) || (typeof delete_row1 != "undefined" && delete_row1 != null)){
            var url = "<?php echo $delete_link; ?>" + delete_id;
            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function () {
                    $(this).attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    if (typeof returnData != "undefined"){
                        if (returnData.is_success){
                            $(delete_row).remove();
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
                        $("#master_asset_del_model").modal('hide');
                        $.when().done(function() {
                            load_datatable();
                        });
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

    $(document).on("click", ".list_remove_asset_btn", function () {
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

    $(document).on("click", ".asset_edit_btn", function () { //to click on edit icons
        var getDataId = $(this).closest('tr').attr('data-id');
        createDynamicField(getDataId);
        createButtons(getDataId);
    }); //End click on edit icons

    function createDynamicField(getDataId){ /* ON CLICK Edit button to create dynamically field and set value */
        var mainRow = "#asset_tr_"+getDataId;
        getName = $(mainRow+" .asset-name").text();
        getcode = $(mainRow+" .asset-code").text();
        getDesc = $(mainRow+" .asset-des").text();
        var nameTextbox = "<input type='text' value= '"+getName+"' name='name' id='name' class='form-control name-text-dynamic'/><div class='name_error'></div>";
        var codeTextbox = "<input type='text' value= '"+getcode+"' name='code' id='code' readonly class='form-control code'/><div class='code_error'></div>";
        var discription = '<textarea name="description" id="description" class="form-control description" rows="4" placeholder="Description">'+getDesc+'</textarea>';
        $(mainRow+" .asset-name").html(nameTextbox);
        $(mainRow+" .asset-code").html(codeTextbox);
        $(mainRow+" .asset-des").html(discription);
    } /* END ON CLICK Edit button to create dynamically field and set value */

    function createButtons(getDataId){ /* ON CLICK Edit button to append save and cancel */
        $("#asset_tr_"+getDataId+" .asset-action-contain").empty();
        var save = "<li><a title='Save' class='list_save_btn' href='javascript:void(0);'><i class='icon-floppy-disk theme-color font-lg'></i></a></li>";
        var cancel = "<li style='color:red;'><a title='Cancel' class='list_cancel_btn' href='javascript:void(0);'><i class='icon-cancel-circle2 font-lg'></i></a></li>";
        $( "#asset_tr_"+getDataId+" .asset-action-contain" ).append( "<ul class='icons-list'>"+save+cancel+"</ul>" );
    } /* END ON CLICK Edit button to append save and cancel */

    $(document).on("click", ".list_save_btn", function () { /* On Click dynamic Save button */
        var getDataId = $(this).closest('tr').attr('data-id');
        editOnSave(getDataId);
    }); /* End On Click dynamic Save button */

    function editOnSave(getDataId){ /* To click save button and edit code */
        var errorPass = false;
        var mainRow = "#asset_tr_"+getDataId;
        var getName = $(mainRow+" .name-text-dynamic").val();
        var getDesc = $(mainRow+" .description").val();
        
        if (!getName) { 
            $(mainRow+ " .name_error").html('<label class="asset-error" id="name-error-lbl" for="name">please enter asset name</label>');
            errorPass = true;
        }
        if(errorPass){
            return false;
        }

        var put_link = '<?php echo $put_link ?>';
        $.ajax({
            url: put_link,
            type: "POST",
            data: {
                "id" : getDataId ,
                "name" : getName ,
                "description" : getDesc, 
                },
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success) {
                    show_stack('success',returnData.msg_string);
                    setTimeout(function(){
                    $(".alert.bg-success").remove();
                    },3000);
                    editButtons(getDataId);
                    editSaveDisplayRecord(getDataId, getName, getcode, getDesc);
                }else{
                show_stack('error',returnData.msg_string);
                setTimeout(function(){
                    $(".alert.alert-styled-left").remove();
                    },3000);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                show_stack('error','Server encounter an error');
            },
            complete: function () {
                waitingDialog.hide();
            }
        });
    } /* End click save button and edit code */

    function editSaveDisplayRecord(getDataId, getName, getcode, getDesc){ /* on click dynamically save button to display record */
        var tdSkillName = '<span class="asset-span" id="'+getDataId+'">'+getName+'</span>';
        $("#asset_tr_"+getDataId+" .asset-name").html(tdSkillName);
        $("#asset_tr_"+getDataId+" .asset-code").html(getcode);
        $("#asset_tr_"+getDataId+" .asset-des").html(getDesc);

    } /* on click dynamically save button to display record */

    function editButtons(getDataId){ /* to after click save button to display edit and delete buttons */
        $("#asset_tr_"+getDataId+" .asset-action-contain").empty();
        var edit = "<li><a title='Edit' class='asset_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
        var deleteData = "<li><a href='' data-toggle='modal' data-target='#master_asset_del_model' title='Delete' data-popup='tooltip' class='list_remove_asset_btn text-danger' data-id='"+getDataId+"'><i class='icon-bin font-lg'></i></a></li>";
        $( "#asset_tr_"+getDataId+" .asset-action-contain" ).append( "<ul class='icons-list'>"+edit+deleteData+"</ul>" );
    } /* End to after click save button to display edit and delete buttons */

    $(document).on("click", ".list_cancel_btn", function () { /* on click dynamically cancel button */
        var getDataId = $(this).closest('tr').attr('data-id');
        listingOnCancel(getDataId);
        editButtons(getDataId);
    }); /* End on click dynamically cancel button */

    function listingOnCancel(getDataId){ /* on click dynamically cancel button to display old data */
        $.when().done(function() {
            load_datatable()
        });
    } /* End on click dynamically cancel button to display old data */

    $(document).on("keypress keydown keyup", ".name-text-dynamic", function () {
        var getVal = $(this).val();
        var dataId = $(this).parents('tr').data('id'); 
        if(getVal){
            $("#asset_tr_"+dataId+" .name_error #name-error-lbl").remove();
        }
    });

});

</script>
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
