<?php //echo "listing"; ?>
<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $put_link = NULL;
    $delete_link = NULL;
    
    $is_admin = $this->auth->is_admin();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
        $put_link = $cnt["url"] . "put";
        $delete_link = $cnt["url"] . "delete/";
        $getAllSkills = $cnt["url"] . "getAllSkills";
    }
    $depList = get_department_list(); /* Get All Active Department Name */

?>

<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default"> <!-- All Skill Header Div Code -->
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                    <?php
                    	echo "<h3>" . "All Skills"  . "</h3>";
                    ?>
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div> <!-- End All Skill Header Div Code -->

<div class="modal fade" tabindex="-1" role="dialog" id="delete_skill_modal"> <!-- Delete skill div model code -->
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
</div> <!-- End Delete skill div model code -->

<div class="row" id="skillListContain"> <!-- Display All Master Skill div -->
    <div class="clearfix"></div>
    <table id="skill-list-tbl" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <!-- <th>Sr. No</th> -->
                <th>Skill Name </th> 
                <th>Department</th>
                <th>Description</th>
                <th>Create Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div> <!-- End Display All Master Skill div -->

<script type="text/javascript"> /* Start Javascript Code */
var delete_id = null;
var delete_row = null;
var delete_table_select = null;
var loadAllRecordFun = base_url +"skill/load_skill_all_record";

$(document).ready(function () { /* Display All masters Skill */
    var getName;
    var getDept;
    var getDesc;

    var depList = <?php echo json_encode($depList); ?>;

    var url = "<?= $getAllSkills ?>";
    var all_user_list = $('#skill-list-tbl').DataTable({
        responsive:true,
        "processing": true,
        "serverSide": true,
        "order": [[3, "desc"]],
        "ajax": {
            "url": url,
            "type": "POST"
        },
        'createdRow': function( row, data, dataIndex ) {
            var getId = $(row).find("td:eq(0)").find("span").attr("id");
            var getDeptId = $(row).find("td:eq(1)").find("span").attr("id");
            $(row).addClass("skill-tr");
            $(row).attr("id","skill_tr_"+getId);
            $(row).attr("data-id",getId);
            $(row).attr("data-dept-id",getDeptId);
            //Add class to td
            $(row).find("td:eq(0)").addClass("skill-name");
            $(row).find("td:eq(1)").addClass("skill-dep");
            $(row).find("td:eq(2)").addClass("skill-des");
        },
        "columnDefs": [{"targets": [ 4 ],"orderable": false,className: "text-center"}, {"targets": [ 2 ],"orderable": false, 'width':'30%'}],
    });
    $('.dataTables_length select').select2({
        minimumResultsForSearch: Infinity,
        width: 'auto'
    });
});  /* End Display All masters Skill */

$("#delete_skill_modal button.confirm").on("click", function () { //Delete Masters Skills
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
                        $('#skill_tr_'+delete_id).remove();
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
                    $("#delete_skill_modal").modal('hide');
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

$(document).on("click", ".list_remove_skill_btn", function () {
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
}); //End Delete Masters Skills

$(document).on("click", ".skill_edit_btn", function () { //to click on edit icons
    var getDataId = $(this).closest('tr').attr('data-id');
    var getDeptId = $(this).closest('tr').attr('data-dept-id');
    createDynamicField(getDataId, getDeptId);
    createButtons(getDataId);
}); //End click on edit icons

function createDynamicField(getDataId, getDeptId=null){ /* ON CLICK Edit button to create dynamically field and set value */
    var mainRow = "#skill_tr_"+getDataId;
    getName = $(mainRow+" .skill-name").text();
    getDept = $(mainRow+" .skill-dep").text();
    getDesc = $(mainRow+" .skill-des").text();
    var textBox = "<input type='text' value= '"+getName+"' name='name' id='name' class='form-control name-text-dynamic'/><div class='skill_name_error'></div>";
    var depList = <?php echo json_encode($depList); ?>;
    var dropDownDepa = '<select class="select form-control dept-id" name="dep_id" id="dep_id" data-placeholder="Select Department Name"><option value="" selected="selected" disabled="disabled">Select Department</option>';
    $.each(depList, function(idx, obj) {
        dropDownDepa += '<option  value= "'+obj.dept_id+'">'+obj.dept_name+'</option>';
    });
    dropDownDepa += '</select><div class="dept_error"></div>';

    var discription = '<textarea name="description" id="description" class="form-control description" rows="4" placeholder="Description">'+getDesc+'</textarea>';
    $(mainRow+" .skill-name").html(textBox);
    $(mainRow+" .skill-dep").html(dropDownDepa);
    $(mainRow+" .skill-des").html(discription);
    $(mainRow+" .dept-id").select2();
    $(mainRow+" .dept-id").val(getDeptId); 
    $(mainRow+" .dept-id").trigger('change');
} /* END ON CLICK Edit button to create dynamically field and set value */

function createButtons(getDataId){ /* ON CLICK Edit button create dynamically Buttons */
    $("#skill_tr_"+getDataId+" .skill-action-contain").empty();
    var save = "<li><a title='Save' class='list_save_btn' href='javascript:void(0);'><i class='icon-plus-circle2 theme-color font-lg'></i></a></li>";
    var cancel = "<li><a title='Cancel' class='list_cancel_btn' href='javascript:void(0);'><i class='icon-cancel-square font-lg'></i></a></li>";
    $( "#skill_tr_"+getDataId+" .skill-action-contain" ).append( "<ul class='icons-list'>"+save+cancel+"</ul>" );
} /* END ON CLICK Edit button create dynamically Buttons */

$(document).on("click", ".list_save_btn", function () { /* On Click dynamic Save button */
    var getDataId = $(this).closest('tr').attr('data-id');
    var getDeptId = $(this).closest('tr').attr('data-dept-id');

    editOnSave(getDataId, getDeptId);
}); /* End On Click dynamic Save button */

//Get Department Name
function getDeptName(getDept){
    var dept_name;
    var depList = <?php echo json_encode($depList); ?>;
    depList.forEach(function(e) {
        if (getDept == e.dept_id){
            dept_name = e.dept_name;
            return false;
        }
    }); return dept_name;
} //End 

function editOnSave(getDataId, getDeptId){ /* To click save button and edit code */
    var errorPass = false;
    var mainRow = "#skill_tr_"+getDataId;
    var getName = $(mainRow+" .name-text-dynamic").val();
    var getDept = $(mainRow+" .dept-id").val();
    var getDesc = $(mainRow+" .description").val();
    if (!getName) { 
        $(mainRow+ " .skill_name_error").html('<label class="skill-error" id="name-error-lbl" for="name">please enter skill name</label>');
        errorPass = true;
    }
    if (!getDept) {
        $(mainRow+ " .dept_error").html('<label class="skill-error" id="dept-error-lbl" for="name">please select department</label>');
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
                "dep_id" : getDept,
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
                    var deptFullName = getDeptName(getDept);
                    editSaveDisplayRecord(getDataId, getName, getDept, getDesc, deptFullName);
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

$(document).on("click", ".list_cancel_btn", function () { /* on click dynamically cancel button */
    var getDataId = $(this).closest('tr').attr('data-id');
    var getDeptId = $(this).closest('tr').attr('data-dept-id');

    listingOnCancel(getDataId, getDeptId);
    editButtons(getDataId);
}); /* End on click dynamically cancel button */

function listingOnCancel(getDataId,getDeptId=null){ /* on click dynamically cancel button to display old data */
    $.when().done(function() {
        $("#skillListContain").load(loadAllRecordFun);
    });
} /* End on click dynamically cancel button to display old data */

function editSaveDisplayRecord(getDataId, getName, getDept, getDesc, deptFullName){ /* on click dynamically save button to display record */
    var tdSkillName = '<span class="skill-span" id="'+getDataId+'">'+getName+'</span>';
    var tdSkillDept = '<span id="'+getDept+'">'+deptFullName+'</span>';
    $("#skill_tr_"+getDataId+" .skill-name").html(tdSkillName);
    $("#skill_tr_"+getDataId+" .skill-dep").html(tdSkillDept);
    $("#skill_tr_"+getDataId+" .skill-des").html(getDesc);
    $("#skill_tr_"+getDataId).attr('data-dept-id',getDept);
} /* on click dynamically save button to display record */

function editButtons(getDataId){ /* to after click save button to display edit and delete buttons */
    $("#skill_tr_"+getDataId+" .skill-action-contain").empty();
    var edit = "<li><a title='Edit' class='skill_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
    var deleteData = "<li><a href='' data-toggle='modal' data-target='#delete_skill_modal' title='Delete' data-popup='tooltip' class='list_remove_skill_btn text-danger' data-id='"+getDataId+"'><i class='icon-bin font-lg'></i></a></li>";
    $( "#skill_tr_"+getDataId+" .skill-action-contain" ).append( "<ul class='icons-list'>"+edit+deleteData+"</ul>" );
} /* End to after click save button to display edit and delete buttons */

$(document).on("keypress keydown keyup", ".name-text-dynamic", function () {
    var getVal = $(this).val();
    var dataId = $(this).parents('tr').data('id'); 
    if(getVal){
        $("#skill_tr_"+dataId+" .skill_name_error #name-error-lbl").remove();
    }
});

</script> <!-- END javascript code -->