<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    $post_link = NULL;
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
        $post_link = $cnt["url"] . "post";
        $getAllUserSkill = $cnt["url"] . "getAllUserSkill";
        $getSkillAndRating = $cnt["url"] . "getSkillAndRating";
        $getAllUsersData = $output_data['allUserData'];
        $getAllSkillData = $output_data['allSkillData'];
    }

?>

<style type="text/css"> /* START CSS Code  */
.skill-sub-row{
    margin-bottom:2px;
}
.skill-det-lbl{
    font-weight:600;
    margin-right:10px;
}
.skill-sub-row{
    margin-bottom:2px;
}
.letter-arrow-exp-icon{
    font-size: 25px;
}
.letter-arrow-expand-link{
    margin-left: -7px;
}
.skill-list-row.shown i.letter-arrow-exp-icon:before {
    content: '\e9c5' !important;
}
.letter-arrow-expand-link{
    margin-left: -7px;
}
.letter-temp-tbl{
    border-top: 1px solid #ddd !important;
} 
.letter-temp-btn{
    float: right;
    padding: 0px 5px;
}
.letters-his-panel{
    padding-top: 10px !important;
}
.multiselect-filtering + .btn-group,
.multiselect-filtering + .btn-group .multiselect-container.dropdown-menu{
    width:100%;
}

</style>  <!-- END CSS Code -->

<div class="page-header page-header-default page-letter-m-heading"> <!-- Master Skill Add Button Div -->
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <?php
            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
                ?>
        <div class="heading-elements">
            <div class="heading-btn-group">
            <a href="<?php echo $post_link; ?>"
             class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> Add Skills</a>

            </div>
        </div>
        <?php
            }
            ?>
    </div>
</div><!-- END Master Skill Add Button Div -->

<div class="row"> <!-- All Multiple Value Filter Div -->
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 dropdownSkill">
                <select class="multiselect-filtering" multiple="multiple" name="userList[]" id="userList" data-placeholder="Select Full Name">
                <option value="" disabled="disabled">Select Full Name</option>
                    <?php 
                    $field_value = "";
                    if(!empty($getAllUsersData && count($getAllUsersData) > 0)){               
                        foreach ($getAllUsersData as $key => $value) {
                            echo "<option value='" . $value['uacc_id'] . "' ".($field_value == $value['uacc_id'] ? 'selected': '').">" .ucfirst($value['first_name']).' '.ucfirst($value['last_name']). "</option>";
                        }
                    }
                    ?>
                </select>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 dropdownSkill">
            <select class="multiselect-filtering" multiple="multiple" name="skillList[]" id="skillList" data-placeholder="Select Skills">
                <option value="" disabled="disabled">Select Skills</option>
                    <?php 
                    $field_value = "";
                    if(!empty($getAllSkillData && count($getAllSkillData) > 0)){               
                        foreach ($getAllSkillData as $key => $value) {
                            echo "<option value='" . $value['id'] . "' ".($field_value == $value['id'] ? 'selected': '').">" .ucfirst($value['name']). "</option>";
                        }
                    }
                    ?>
            </select>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 dropdownSkill">
            <select class="multiselect-filtering" multiple="multiple" name="rating[]" id="rating" data-placeholder="Select Rating">
            <option value="" disabled="disabled">Select Rating</option>
                <?php 
                    for($i=0.5; $i<=5; $i+= 0.5){
                        echo "<option value=".$i.">".$i."</option>";
                    }
                    ?> 
            </select>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 dropdownSkill">
            <div class="clearfix"></div>
            <label class="btn btn-primary" id="applyUserFilter">Apply</label>
            <label class="btn btn-danger" id="clearUserFilter">Clear</label>
        </div>
    </div>
</div> <!-- End All Multiple Value Filter Div -->

<div class="row"> <!-- Display All User Data Div -->
    <div class="clearfix"></div>
    <table id="allUserSkillTbl" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Sr. No </th>
                <th>Full Name</th> 
                <th>Department</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div> <!-- End Display All User Data Div -->

<!-- Datatable code for user skills -->
<link href="<?php echo base_url() . 'assets/css/jquery-ui.css'; ?>" rel="stylesheet" type="text/css">
<script src="<?php echo base_url() . 'assets/js/jquery-ui.min.js'; ?>"></script>
<script src="<?php echo base_url(); ?>assets/js/skillslider.js?v=<?php echo $this->config->item('curr_ver')?>"></script> 

<script type="text/javascript"> /* Start Javascript Code */
$(document).ready(function () {
    load_datatable();
    var allUserSkillTbl;

    $(document).on('click', '#applyUserFilter', function(){ /* On Click Apply button to load datatable */
        load_datatable();
    }); /* End On Click Apply button to load datatable */

    $(document).on('click', '#clearUserFilter', function(){ /* On Click Clear button to load datatable */
        $('.multiselect-filtering').multiselect("deselectAll", false).multiselect("refresh");
        $('.multiselect-container li span').removeClass('checked');

        load_datatable();
    }); /* End On Click Clear button to load datatable */

    function load_datatable(){ /* Load All USer Skill Data And Display User Skill Data */
        var userList = $('#userList').val();
        var skillList = $('#skillList').val();
        var rating = $('#rating').val();
       
        allUserSkillTbl = $('#allUserSkillTbl').DataTable({
            responsive:true,
            "processing": true,
            "serverSide": true,
            "pageLength": 50,
            "destroy": true,
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            "order": [[0, "ASC"]],
            "ajax": {
                "url": "<?=$getAllUserSkill?>",
                "type": "POST",
                "data":{
                    "user_id": userList,
                    "skill_id": skillList,
                    "rating": rating,
                },
            },
            'createdRow': function( row, data, dataIndex ) {
                $(row).addClass('skill-list-row');
                var getUserID = $(row).find("td:eq(1)").find("span").attr("id");
                $(row).attr("data-user-id",getUserID);
            },
            "columnDefs": [{"targets": [ 2 ],"orderable": false},{"targets": [ 0 ],"orderable": false}],
        });
        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    } /* End Load All USer Skill Data And Display User Skill Data */

    $(document).on('click', '.letter-arrow-expand-link', function () { /* ON CLICK caret sing to display per user data */
        var id = $(this).attr('data-id');
        var uacc_id =  $( this ).closest( 'tr' ).attr('data-user-id');
        var tr = $(this).closest('tr');
        var row = allUserSkillTbl.row(tr);

        if (tr.hasClass('shown')) {
            row.child.hide();
            tr.removeClass('shown');
        }else{
            if (uacc_id) {
                var url = "<?php echo $getSkillAndRating ?>";
                $.ajax({
                        url: url,
                        type: "POST",
                        data: {
                            id: id,
                            uacc_id : uacc_id,
                        },
                        beforeSend: function () {
                            waitingDialog.show('Please Wait...');
                        },
                        success: function (returnData) {
                            var store_record = "";
                            var getRecord = "";
                    
                            if (returnData) {
                                if (returnData.is_success) {
                                    if (returnData.response) {                                            
                                        var responseData = returnData.response;
                                        $.each(responseData, function(i, item) {
                                            if(item.deleted_date){
                                                getRecord += "<tr class='delete-pass-class'>"; 
                                                getRecord += "<td>"+item.name+"</td>";
                                                getRecord += "<td>"+item.experience+"</td>";
                                                getRecord += "<td>"+item.rating+"</td>";
                                                var dateDelete = item.deleted_date;
                                                var dateTime = moment( dateDelete, 'YYYY-MM-DD HH:mm:ss',true).format("DD MMM, YYYY");
                                                getRecord += "<td>"+dateTime+"</td>";
                                                getRecord += "</tr>";
                                            }else{
                                                getRecord += "<tr>";
                                                getRecord += "<td>"+item.name+"</td>";
                                                getRecord += "<td>"+item.experience+"</td>";
                                                getRecord += "<td>"+item.rating+"</td>";
                                                getRecord += "<td>Till Date</td>";
                                                getRecord += "</tr>";
                                            }
                                        }); 
                                    }else{
                                        getRecord = "<tr><td colspan='3' class='text-center'><b>No Skill Yet</b></td></tr>";
                                    }
                                    var data_title = "<u>User skill details</u>";

                                    store_record = '<div class="panel-body letters-his-panel"><div><label><b>'+data_title+'</b></label></div><table class="table table-striped table-bordered dt-responsive letter-temp-tbl" cellspacing="0" width="100%"><thead><tr class="appr-list-head"><th width="25%">Skills</th><th width="25%">Expireance</th><th width="25%">Rating</th><th width="25%"> Deleted Date </th></tr></thead><tbody>'+getRecord+'</tbody></table></div>';
                                    
                                    row.child( store_record ).show();
                                    tr.addClass('shown');
                                }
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
        }
    }); /* End ON CLICK caret sing to display per user data */
    
});
</script>
