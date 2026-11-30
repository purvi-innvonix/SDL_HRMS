<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    
    $post_link = NULL;
    $put_link = NULL;
    $delete_link = NULL;
    $profile_link = NULL;
    
    $is_admin = $this->auth->is_admin();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
    	$cnt_settings = $output_data["cnt_settings"];
    	$cnt = $cnt_settings["cnt"];
    	$cnt_child = $cnt_settings["cnt_child"];
    	$cnt_key = $cnt_settings["cnt_key"];
    	$child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
        $post_link = $cnt["url"] . "post";
    	$put_link = $cnt["url"] . "put/";
    	$delete_link = $cnt["url"] . "delete/";
    	$profile_link = base_url() . "user/put/";
    }
    $year_list = $output_data['year_list'];
    $show_quarter = $output_data['show_quarter'];
    $req_view_year = 1;

    $getYearQurter = explode("-",$show_quarter);
    
    ?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                <?php
                    echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL;
                    ?></span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
        <?php
            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {
            	?>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New Leave Year</a>
            </div>
        </div>
        <?php
            }
            ?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="panel-body" style="padding-bottom: 0;">
    <form action="<?php echo current_full_url(); ?>" class="form-horizontal" id="view_form" method="get" accept-charset="utf-8">
        <div class="quarter_filter_div">
            <div class="row">
                <div class="form-group">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <label class="control-label col-lg-1 col-md-1 col-sm-2 col-xs-2" for="req_view_month">Year:</label>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ">
                            <select class="select2_group select form-control has-required" name="leaveyear" id="quarter" data-placeholder="">
                            <?php
                                if (isset($year_list) && !empty($year_list)) {
                                    foreach ($year_list as $val) {
                                        $selected = '';
                                        if (trim($_GET['leaveyear']) == $val) {
                                            $selected = "selected";
                                        }
                                        echo "<option " . $selected . " value=' " . $val . " '>" . ucwords($val) . "</option>";
                                    }
                                }?>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 ">
                            <button type="submit" class="btn btn-primary" >View</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="clearfix"></div>
</div>
<div class="row" id="leaveListContain">
    <div class="clearfix"></div>
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th class='text-center'>Financial year</th>
                <th>Full Name</th>
                <th class='text-center'>Earned leave (Used/Total)</th>
                <th class='text-center'>Sick Leave (Used/Total)</th>
                <th class='text-center'>Probation Leave (Used/Total)</th>
                <th class='text-center'>Intership Leave (Used/Total)</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $prob_user_data = get_prob_user(); /** Get All active Probation User */
                $con_user_data = get_confirmation_user(); /**Get All active confirm user */
                $intern_user_data = get_intern_user();

                $main_quarter_list = array();
                $prob_user_array = array();
                $con_user_array = array();
                $array_push = array();
                
                if (isset($output_data["get_leave_list"]) && !empty($output_data["get_leave_list"]) && count($output_data["get_leave_list"]) > 0) {
                    $leave_list = $output_data["get_leave_list"];

                	$leave_year_list = array_unique(array_column($leave_list, 'start_year'), SORT_NUMERIC); /* Get all starting year */
                    sort($leave_year_list);
                    $leave_uacc_list = array_unique(array_column($leave_list, 'uacc_id'), SORT_NUMERIC); /* Get All Uacc Id */
                    sort($leave_uacc_list);

                    if (isset($con_user_data) && !empty($con_user_data)) { /** Confirmation user s */
                        $count = 0;
                        foreach ($leave_list as $key => $value) {
                            if ((in_array($value['uacc_id'], $con_user_data)) && !empty($value['start_year']) && !empty($value['end_year'])  && (!in_array($value['uacc_id'], $array_push))) {
                                $con_user_array[$count] = array(
                                    "id" => $value['id'],
                                    "uacc_id" => $value['uacc_id'],
                                    "first_name" => $value['first_name'],
                                    "last_name" => $value['last_name'],
                                    "uacc_email" => $value['uacc_email'],
                                    "start_year" => $value['start_year'],
                                    "end_year" => $value['end_year'],
                                    "total_paid_leave" => $value['total_paid_leave'],
                                    "total_sick_leave" => $value['total_sick_leave'],
                                    "join_date" => $value['uacc_ext_join_date'],
                                    "uacc_ext_join_status" => $value['uacc_ext_join_status'],
                                    "uacc_ext_join_date" =>$value['uacc_ext_join_date'],
                                );
                                $count++;
                                array_push($array_push, $value['uacc_id']);
                            }
                        }
                    }
                    
                    if (isset($prob_user_data) && !empty($prob_user_data)) {
                        $count;
                        foreach ($leave_list as $key => $value) {
                            if ((in_array($value['uacc_id'], $prob_user_data)) && $value['is_probation'] && (!in_array($value['uacc_id'], $array_push))) {
                                $con_user_array[$count] = array(
                                    "id" => $value['id'],
                                    "uacc_id" => $value['uacc_id'],
                                    "first_name" => $value['first_name'],
                                    "last_name" => $value['last_name'],
                                    "uacc_email" => $value['uacc_email'],
                                    "total_probation_leave" => $value['total_probation_leave'],
                                    "join_date" => $value['uacc_ext_join_date'],
                                    "uacc_ext_join_status" => $value['uacc_ext_join_status'],
                                    "uacc_ext_join_date" =>$value['uacc_ext_join_date'],
                                );
                                $count++;
                                array_push($array_push, $value['uacc_id']);
                            }
                        }
                    }
                    
                    if (isset($intern_user_data) && !empty($intern_user_data)) {
                        $count;
                        foreach ($leave_list as $key => $value) {
                            if ((in_array($value['uacc_id'], $intern_user_data)) && $value['is_intern'] && (!in_array($value['uacc_id'], $array_push))) {
                                $con_user_array[$count] = array(
                                    "id" => $value['id'],
                                    "uacc_id" => $value['uacc_id'],
                                    "first_name" => $value['first_name'],
                                    "last_name" => $value['last_name'],
                                    "uacc_email" => $value['uacc_email'],
                                    "total_intern_leave" => $value['total_intern_leave'],
                                    "join_date" => $value['uacc_ext_join_date'],
                                    "uacc_ext_join_status" => $value['uacc_ext_join_status'],
                                    "uacc_ext_join_date" =>$value['uacc_ext_join_date'],
                                );
                                $count++;
                            }
                        }
                    }
                }
                if (isset($con_user_array) && !empty($con_user_array)){
                    $i = 0;
                	foreach ($con_user_array as $key => $value) {
                        $user_type = $value["uacc_ext_join_status"];
                        $getProbationLeave = get_probation_leave($value['uacc_id']);
                        $getIntershipLeave = get_intern_leave($value['uacc_id']);
                        $user_join_date = $value['uacc_ext_join_date'];
                        $getUserJoinFinancialYear = get_financial_year_leave($user_join_date);
                        $getJoinYear = explode("-",$show_quarter);
                        $getCurrentYear = explode("-",$getUserJoinFinancialYear);

                        if($getCurrentYear[0] <= $getJoinYear[0] && $getCurrentYear[1] <= $getJoinYear[1] ){
                            /** GET PAID LEAVE  */
                            $used_paid_leave = null;
                            $td_paid_leave = null;
                            if (isset($value["total_paid_leave"])) {
                                $td_paid_leave = '<span class="quarter_count total-paid"><lable class="label label-success">' . number_format(floatval($value["total_paid_leave"]), 2) . '</label></span>';
                            }
                            $used_paid_leave = get_user_used_sick_leave($value["uacc_id"], $getYearQurter, LEAVE_PRIMARY_TYPE_PAID);
                            $leaveData = 0;

                            $leaveData = $used_paid_leave;
                            if ($leaveData > $value["total_paid_leave"]) {
                                $td_used_paid_leave = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($leaveData), 2) . '</label></span>';
                            } else {
                                $td_used_paid_leave = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($leaveData), 2) . '</label></span>';
                            }/*** END  */
                    
                            /** GET SICK LEAVE  */
                            $used_sick_leave = null;
                            $td_sick_leave = null;
                            if (isset($value["total_sick_leave"])) {
                                $td_sick_leave = '<span class="quarter_count total-sick"><lable class="label label-success">' . number_format(floatval($value["total_sick_leave"]), 2) . '</label></span>';
                            }
                            $used_sick_leave = get_user_used_sick_leave($value["uacc_id"], $getYearQurter, LEAVE_PRIMARY_TYPE_SICK);
                            $leave = 0;

                            $leave = $used_sick_leave;
                            if ($leave > $value["total_sick_leave"]) {
                                $td_used_sick_leave = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($leave), 2) . '</label></span>';
                            } else {
                                $td_used_sick_leave = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($leave), 2) . '</label></span>';
                            } /*** END  */
                    
                            /** GET Probation LEAVE  */
                            $used_probation_leave = null;
                            $td_probation_leave = null;
                            if (isset($getProbationLeave["total_probation_leave"])) {
                                $td_probation_leave = '<span class="quarter_count total-probation"><lable class="label label-success">' . number_format(floatval($getProbationLeave["total_probation_leave"]), 2) . '</label></span>';
                            }
                            $used_probation_leave = get_user_used_probation_leave($value["uacc_id"], LEAVE_PRIMARY_TYPE_PROBATION);
                            $leaveProbation = 0;

                            $leaveProbation = $used_probation_leave;
                            if ($leaveProbation > $value["total_probation_leave"]) {
                                $td_used_probation_leave = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($leaveProbation), 2) . '</label></span>';
                            } else {
                                $td_used_probation_leave = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($leaveProbation), 2) . '</label></span>';
                            } /*** END  */

                            /** GET INTERSHIP LEAVE  */
                            $used_intership_leave = null;
                            $td_intership_leave = null;
                            if (isset($getIntershipLeave["total_intern_leave"])) {
                                $td_intership_leave = '<span class="quarter_count total-intern"><lable class="label label-success">' . number_format(floatval($getIntershipLeave["total_intern_leave"]), 2) . '</label></span>';
                            }
                            $used_intership_leave = get_user_used_internship_leave($value["uacc_id"], LEAVE_PRIMARY_TYPE_INTERNSHIP);
                            $leaveIntership = 0;

                            $leaveIntership = $used_intership_leave;
                            if ($leaveIntership > $value["total_intern_leave"]) {
                                $td_used_intership_leave = '<span class="quarter_count"><lable class="label label-danger">' . number_format(floatval($leaveIntership), 2) . '</label></span>';
                            } else {
                                $td_used_intership_leave = '<span class="quarter_count"><lable class="label label-warning">' . number_format(floatval($leaveIntership), 2) . '</label></span>';
                            } /*** END  */
                    
                    
                            /** Edit link */
                            $edit_str = NULL;
                            //$delete_str = NULL;
                            $temp_put_link = "javascript:;";
                    
                            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                                $temp_put_link = $put_link . $id;
                                $edit_str = "<li><a title='Edit' data-popup='tooltip' class='leave_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                                // if ($user_type == 2  || $user_type == 3) {
                                //     $edit_str = "<li></li>";
                                // }
                            } /** End */
                    
                            echo '<tr data-id="' . $value['id'] . '">';
                            echo "<td>2021</td>";
                            
                    
                            echo "<td><span class='leave-span' id='".$value['id']."'>" . strval($value["first_name"]) . " " . strval($value["last_name"]) . "</span></td>";
                            if($td_paid_leave){
                                //paid leave
                                echo "<td class='text-center'>" . $td_used_paid_leave . " / " . $td_paid_leave . "</td>";
                            }else{
                                echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
                            }
                    
                            if ($td_sick_leave) {
                                echo "<td class='text-center'>" . $td_used_sick_leave . " / " . $td_sick_leave . "</td>";
                                //sick leave
                            } else {
                                echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
                            }
                    
                            if($td_probation_leave) {
                                //prob leave
                                echo "<td class='text-center'>" . $td_used_probation_leave . " / " . $td_probation_leave . "</td>";
                            }else {
                                echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
                            }
                    
                            if($td_intership_leave) {
                                //intership leave
                                echo "<td class='text-center'>" . $td_used_intership_leave . " / " . $td_intership_leave . "</td>";
                            }else {
                                echo "<td class='text-center'><span><lable class='label bg-grey'>NA</label></span></td>";
                            }
                    
                            echo "<td class='text-center'><div class='leave-action-contain'><ul class='icons-list'>" . $edit_str . "</div></ul></td>";
                            echo '</tr>';
                        }
                    }
                }
                ?>
        </tbody>
    </table>
</div>
<!-- for datatable code -->
<script type="text/javascript">
    var getpaid;
    var getsick;
    var getDataId;
    
        $(document).ready(function () {
    
            var all_user_list = $('#all_user_list').DataTable({
                keys: true,
                "order": [[1, "asc"]],
                'iDisplayLength': -1,
                'createdRow': function( row, data, dataIndex ) {
                   
                    var getId = $(row).find("td:eq(0)").find("span").attr("id");
                    $(row).addClass("leave-tr");
                    $(row).attr("id","leave_tr_"+getId);
                    
                    //Add class to td
                    $(row).find("td:eq(1)").addClass("leave-paid");
                    $(row).find("td:eq(2)").addClass("leave-sick"); 
                    $(row).find("td:eq(3)").addClass("leave-probation");
                    $(row).find("td:eq(4)").addClass("leave-intern");
                },
    
                columnDefs: [{orderable: false,  targets: [3, 4, 5, 6] },{visible : false, targets : [0]}],
            });
            $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
            $("#req_year").datetimepicker({
                format: 'YYYY',
            });
        });
    
        $(document).on("click", ".leave_edit_btn", function () { //to click on edit icons
            var getDataId = $(this).closest('tr').attr('data-id');
            createDynamicField(getDataId);
            createButtons(getDataId);
        }); //End click on edit icons
    
        function createDynamicField(getDataId){ /* ON CLICK Edit button to create dynamically field and set value */
            var mainRow = "#leave_tr_"+getDataId;
            getpaid = $(mainRow+" .total-paid").text();
            getsick = $(mainRow+" .total-sick").text();
            getProbation = $(mainRow + " .total-probation").text();
            getIntern = $(mainRow + " .total-intern").text();
    
            var total_paid_leave = "<input type='text' value= '"+getpaid+"' name='total_paid_leave' id='total_paid_leave' class='leave-paid-text-dynamic text-css'/><div class='leave_paid_error'></div>";
    
            var total_sick_leave = "<input type='text' value= '"+getsick+"' name='total_sick_leave' id='total_sick_leave' class='leave-sick-text-dynamic text-css'/><div class='leave_sick_error'></div>";

            var total_probation_leave = "<input type='text' value= '"+getProbation+"' name='total_probation_leave' id='total_probation_leave' class='leave-probation-text-dynamic text-css'/><div class='leave_probation_error'></div>";

            var total_intern_leave = "<input type='text' value= '"+getIntern+"' name='total_intern_leave' id='total_intern_leave' class='leave-intern-text-dynamic text-css'/><div class='leave_intern_error'></div>";
    
            $(mainRow+" .total-paid").html(total_paid_leave);
            $(mainRow+" .total-sick").html(total_sick_leave);
            $(mainRow+" .total-probation").html(total_probation_leave);
            $(mainRow+" .total-intern").html(total_intern_leave);
    
        }
    
        function createButtons(getDataId){ /* ON CLICK Edit button create dynamically Buttons */
            $("#leave_tr_"+getDataId+" .leave-action-contain").empty();
            var save = "<li><a title='Save' class='list_save_btn' href='javascript:void(0);'><i class='icon-floppy-disk theme-color font-lg'></i></a></li>";
            var cancel = "<li style='color:red;'><a title='Cancel' class='list_cancel_btn' href='javascript:void(0);'><i class='icon-cancel-circle2 font-lg'></i></a></li>";
            $( "#leave_tr_"+getDataId+" .leave-action-contain" ).append( "<ul class='icons-list'>"+save+cancel+"</ul>" );
        } /* END ON CLICK Edit button create dynamically Buttons */
    
        $(document).on("click", ".list_save_btn", function () { /* On Click dynamic Save button */
            var getDataId = $(this).closest('tr').attr('data-id');
            editOnSave(getDataId);
        }); /* End On Click dynamic Save button */
    
        function editOnSave(getDataId){ /* To click save button and edit code */
            var errorPass = false;
            var mainRow = "#leave_tr_"+getDataId;
            var getpaid = $(mainRow+" .leave-paid-text-dynamic").val();
            var getsick = $(mainRow+" .leave-sick-text-dynamic").val();
            var getProbation = $(mainRow+" .leave-probation-text-dynamic").val();
            var getIntern = $(mainRow+" .leave-intern-text-dynamic").val();

            if(getProbation === undefined){
                getProbation = "0";
            }
            if(getIntern === undefined){
                getIntern = "0";
            }
            if(getsick === undefined){
                getsick = "0";
            }
            if(getpaid === undefined){
                getpaid = "0";
            }
            
            if (!getpaid) { 
                $(mainRow+ " .leave_paid_error").html('<label class="leave-error" id="leave-paid-error-lbl" for="name">please enter total paid leave</label>');
                errorPass = true;
            }
            if (!getsick) {
                $(mainRow+ " .leave_sick_error").html('<label class="leave-error" id="leave-sick-error-lbl" for="name">please enter total sick leave</label>');
                errorPass = true;
            }
            if (!getProbation) {
                $(mainRow+ " .leave_probation_error").html('<label class="leave-error" id="leave-probation-error-lbl" for="name">please enter total probation leave</label>');
                errorPass = true;
            }
            if (!getIntern) {
                $(mainRow+ " .leave_intern_error").html('<label class="leave-error" id="leave-intern-error-lbl" for="name">please enter total intern leave</label>');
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
                    "total_paid_leave" : getpaid ,
                    "total_sick_leave" : getsick,
                    "total_probation_leave" : getProbation,
                    "total_intern_leave" : getIntern,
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
                        editSaveDisplayRecord(getDataId, getpaid, getsick , getProbation ,getIntern );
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
    
    
        } /** End */
    
        
    
        function editSaveDisplayRecord(getDataId, getpaid, getsick , getProbation , getIntern){ /* on click dynamically save button to display record */
            var mainRow = "#leave_tr_"+getDataId;
            $(mainRow+" .total-paid").text('');
            $(mainRow+" .total-sick").text('');
            $(mainRow+" .total-probation").text('');
            $(mainRow+" .total-intern").text('');
            var convertPaidVal = parseFloat(getpaid);
            var convertSickVal = parseFloat(getsick);
            var convertProbationVal = parseFloat(getProbation);
            var convertInternVal = parseFloat(getIntern);
    
            var numPaid = convertPaidVal;
            var passPaidLeave = numPaid.toFixed(2);
    
            var numSick = convertSickVal;
            var passSickLeave = numSick.toFixed(2);

            var numProbation = convertProbationVal;
            var passProbationLeave = numProbation.toFixed(2);

            var numIntern = convertInternVal;
            var passInternLeave = numIntern.toFixed(2);
    
            var td_paid_leave = '<lable class="label label-success">'+passPaidLeave+'</label>';
            var td_sick_leave = '<lable class="label label-success">'+passSickLeave+'</label>';
            var td_probation_leave = '<lable class="label label-success">'+passProbationLeave+'</label>';
            var td_intern_leave = '<lable class="label label-success">'+passInternLeave+'</label>';
    
            $("#leave_tr_"+getDataId+" .total-paid").html(td_paid_leave);
            $("#leave_tr_"+getDataId+" .total-sick").html(td_sick_leave);
            $("#leave_tr_"+getDataId+" .total-probation").html(td_probation_leave);
            $("#leave_tr_"+getDataId+" .total-intern").html(td_intern_leave);
        } /* on click dynamically save button to display record */
    
        function editButtons(getDataId){ /* to after click save button to display edit and delete buttons */
            $("#leave_tr_"+getDataId+" .leave-action-contain").empty();
            var edit = "<li><a title='Edit' class='leave_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
            $( "#leave_tr_"+getDataId+" .leave-action-contain" ).append( "<ul class='icons-list'>"+edit+"</ul>" );
        } /* End to after click save button to display edit and delete buttons */
    
        $(document).on("click", ".list_cancel_btn", function () { /* on click dynamically cancel button */
            var getDataId = $(this).closest('tr').attr('data-id');
            listingOnCancel(getDataId);
            editButtons(getDataId);
        }); /* End on click dynamically cancel button */
    
        function listingOnCancel(getDataId){ /* on click dynamically cancel button to display old data */
            window.location.href = base_url +"leave/leave_page/";
        } /* End on click dynamically cancel button to display old data */
    
        $(document).on("keypress keydown keyup", ".leave-paid-text-dynamic", function () { /** Remove Dynamic field total paid leave error  */
            var getValPaidLeave = $(this).val();
            var dataId = $(this).parents('tr').data('id'); 
            if(getValPaidLeave){
                $("#leave_tr_"+dataId+" .leave_paid_error #leave-paid-error-lbl").remove();
            }
        }); /** End */
    
        $(document).on("keypress keydown keyup", ".leave-sick-text-dynamic", function () { /** Remove Dynamic field total sick leave error  */
            var getValSickLeave = $(this).val();
            var dataId = $(this).parents('tr').data('id'); 
            if(getValSickLeave){
                $("#leave_tr_"+dataId+" .leave_sick_error #leave-sick-error-lbl").remove();
            }
        }); /** End */
        $(document).on("keypress keydown keyup", ".leave-probation-text-dynamic", function () { /** Remove Dynamic field total probation leave error  */
            var getValProbationLeave = $(this).val();
            var dataId = $(this).parents('tr').data('id'); 
            if(getValProbationLeave){
                $("#leave_tr_"+dataId+" .leave_probation_error #leave-probation-error-lbl").remove();
            }
        }); /** End */
        $(document).on("keypress keydown keyup", ".leave-intern-text-dynamic", function () { /** Remove Dynamic field total intern leave error  */
            var getValInternLeave = $(this).val();
            var dataId = $(this).parents('tr').data('id'); 
            if(getValInternLeave){
                $("#leave_tr_"+dataId+" .leave_intern_error #leave-intern-error-lbl").remove();
            }
        }); /** End */
    
    
    
</script>
<!-- /for datatable code -->