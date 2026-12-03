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
                    
                            /** Info (audit history) icon — only shown if audit records exist */
                            $info_str = NULL;
                            $icon_start_year = $value['start_year'];
                            $icon_end_year = $value['end_year'];
                            if (empty($icon_start_year) || empty($icon_end_year)) {
                                $current_fy = getFinancialYear(date('m'), date('Y'));
                                if (!empty($current_fy['start_year']) && !empty($current_fy['end_year'])) {
                                    $icon_start_year = $current_fy['start_year'];
                                    $icon_end_year = $current_fy['end_year'];
                                }
                            }
                            $this->db->from('leave_balance_audit');
                            $this->db->where('uacc_id', $value['uacc_id']);
                            $this->db->where('start_year', $icon_start_year);
                            $this->db->where('end_year', $icon_end_year);
                            if ($this->db->count_all_results() > 0) {
                                $info_str = "<li><a title='View Leave Balance History' data-popup='tooltip' class='leave_history_btn' data-id='" . $value['id'] . "' href='javascript:void(0);'><i class='icon-info22 text-info font-lg'></i></a></li>";
                            }
                            if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                                $temp_put_link = $put_link . $id;
                                $edit_str = "<li><a title='Edit' data-popup='tooltip' class='leave_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                                // if ($user_type == 2  || $user_type == 3) {
                                //     $edit_str = "<li></li>";
                                // }
                            } /** End */
                    
                            echo '<tr data-id="' . $value['id'] . '" data-join-status="' . (isset($value['uacc_ext_join_status']) ? $value['uacc_ext_join_status'] : '') . '">';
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
                    
                            echo "<td class='text-center'><div class='leave-action-contain'><ul class='icons-list'>" . $edit_str . $info_str . "</div></ul></td>";
                            echo '</tr>';
                        }
                    }
                }
                ?>
        </tbody>
    </table>
</div>
<!-- Audit History Modal -->
<div class="modal fade" id="leaveHistoryModal" tabindex="-1" role="dialog" aria-labelledby="leaveHistoryModalLabel">
    <div class="modal-dialog modal-lg" role="document" style="width: 960px;">
        <div class="modal-content">
            <div class="modal-header" style="padding-top:30px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #000; opacity: 0.8;"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="leaveHistoryModalLabel" style="color: #000;"> Leave Balance Update History</h4>
            </div>
            <div class="modal-body" id="leaveHistoryBody" style="max-height: 420px; overflow-y: auto;">
                <p class="text-center text-muted">Loading...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- for datatable code -->
<script type="text/javascript">
    var getpaid;
    var getsick;
    var getDataId;
    var _pendingLeaveDataId = null;

    var leaveTypeLabels = { '1': 'Sick Leave', '2': 'Paid Leave', '3': 'Probation Leave', '10': 'Internship Leave' };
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
            var joinStatus = $(mainRow).attr("data-join-status");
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
            if (joinStatus != "1") {
                $(mainRow+" .total-probation").html(total_probation_leave);
                $(mainRow+" .total-intern").html(total_intern_leave);
            }
    
        }
    
        function createButtons(getDataId){ /* ON CLICK Edit button create dynamically Buttons */
            $("#leave_tr_"+getDataId+" .leave-action-contain").empty();
            var save = "<li><a title='Save' class='list_save_btn' href='javascript:void(0);'><i class='icon-floppy-disk theme-color font-lg'></i></a></li>";
            var cancel = "<li style='color:red;'><a title='Cancel' class='list_cancel_btn' href='javascript:void(0);'><i class='icon-cancel-circle2 font-lg'></i></a></li>";
            $( "#leave_tr_"+getDataId+" .leave-action-contain" ).append( "<ul class='icons-list'>"+save+cancel+"</ul>" );
        } /* END ON CLICK Edit button create dynamically Buttons */

    /* ── Save icon click — show confirmation popup with SweetAlert ── */
    $(document).on("click", ".list_save_btn", function () {
        var getDataId = $(this).closest('tr').attr('data-id');
        var errorPass = false;
        var mainRow   = "#leave_tr_"+getDataId;

        var getpaid      = $(mainRow+" .leave-paid-text-dynamic").val();
        var getsick      = $(mainRow+" .leave-sick-text-dynamic").val();
        var getProbation = $(mainRow+" .leave-probation-text-dynamic").length ? $(mainRow+" .leave-probation-text-dynamic").val() : $(mainRow+" .total-probation").text();
        var getIntern    = $(mainRow+" .leave-intern-text-dynamic").length ? $(mainRow+" .leave-intern-text-dynamic").val() : $(mainRow+" .total-intern").text();

        if (getProbation === undefined || getProbation === "") getProbation = "0";
        if (getIntern    === undefined || getIntern    === "") getIntern    = "0";
        if (getsick      === undefined || getsick      === "") getsick      = "0";
        if (getpaid      === undefined || getpaid      === "") getpaid      = "0";

        if (!getpaid)      { $(mainRow+" .leave_paid_error").html('<label class="leave-error" for="name">Please enter total paid leave</label>');       errorPass = true; }
        if (!getsick)      { $(mainRow+" .leave_sick_error").html('<label class="leave-error" for="name">Please enter total sick leave</label>');       errorPass = true; }
        if ($(mainRow+" .leave-probation-text-dynamic").length && !getProbation) { $(mainRow+" .leave_probation_error").html('<label class="leave-error" for="name">Please enter total probation leave</label>'); errorPass = true; }
        if ($(mainRow+" .leave-intern-text-dynamic").length && !getIntern)    { $(mainRow+" .leave_intern_error").html('<label class="leave-error" for="name">Please enter total intern leave</label>');    errorPass = true; }

        if (errorPass) return false;

        swal({
            title: "Confirm Leave Balance Update",
            text: "Please enter the reason for modifying the leave balance:",
            type: "input",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            confirmButtonText: "Confirm & Save",
            cancelButtonText: "Cancel",
            closeOnConfirm: false,
            inputPlaceholder: "Enter reason..."
        }, function (inputValue) {
            if (inputValue === false) return false;
            if ($.trim(inputValue) === "") {
                swal.showInputError("Reason is required.");
                return false;
            }
            swal.close();
            editOnSave(getDataId, inputValue);
        });
    });

    function editOnSave(getDataId, reason){
        var mainRow      = "#leave_tr_"+getDataId;
        var getpaid      = $(mainRow+" .leave-paid-text-dynamic").val();
        var getsick      = $(mainRow+" .leave-sick-text-dynamic").val();
        var getProbation = $(mainRow+" .leave-probation-text-dynamic").length ? $(mainRow+" .leave-probation-text-dynamic").val() : $(mainRow+" .total-probation").text();
        var getIntern    = $(mainRow+" .leave-intern-text-dynamic").length ? $(mainRow+" .leave-intern-text-dynamic").val() : $(mainRow+" .total-intern").text();

        if (getProbation === undefined || getProbation === "") getProbation = "0";
        if (getIntern    === undefined || getIntern    === "") getIntern    = "0";
        if (getsick      === undefined || getsick      === "") getsick      = "0";
        if (getpaid      === undefined || getpaid      === "") getpaid      = "0";

        var put_link = '<?php echo $put_link ?>';
        $.ajax({
            url: put_link,
            type: "POST",
            data: {
                "id": getDataId,
                "total_paid_leave": getpaid,
                "total_sick_leave": getsick,
                "total_probation_leave": getProbation,
                "total_intern_leave": getIntern,
                "reason": reason
            },
            beforeSend: function () { waitingDialog.show('Please Wait...'); },
            success: function (returnData) {
                if (returnData.is_success) {
                    show_stack('success', returnData.msg_string);
                    setTimeout(function(){ $(".alert.bg-success").remove(); }, 3000);
                    editButtons(getDataId);
                    editSaveDisplayRecord(getDataId, getpaid, getsick, getProbation, getIntern);
                } else {
                    show_stack('error', returnData.msg_string);
                    setTimeout(function(){ $(".alert.alert-styled-left").remove(); }, 3000);
                }
            },
            error: function () { show_stack('error', 'Server encounter an error'); },
            complete: function () { waitingDialog.hide(); }
        });
    }

    function editSaveDisplayRecord(getDataId, getpaid, getsick, getProbation, getIntern){
        var mainRow = "#leave_tr_"+getDataId;
        var joinStatus = $(mainRow).attr("data-join-status");
        var passPaid      = parseFloat(getpaid).toFixed(2);
        var passSick      = parseFloat(getsick).toFixed(2);
        var passProbation = parseFloat(getProbation).toFixed(2);
        var passIntern    = parseFloat(getIntern).toFixed(2);

        $("#"+getDataId.replace(/^/, 'leave_tr_')+" .total-paid").html('<lable class="label label-success">'+passPaid+'</lable>');
        $(mainRow+" .total-paid").html('<lable class="label label-success">'+passPaid+'</lable>');
        $(mainRow+" .total-sick").html('<lable class="label label-success">'+passSick+'</lable>');
        if (joinStatus != "1") {
            $(mainRow+" .total-probation").html('<lable class="label label-success">'+passProbation+'</lable>');
            $(mainRow+" .total-intern").html('<lable class="label label-success">'+passIntern+'</lable>');
        }
    }

    function editButtons(getDataId){ /* TO AFTER CLICK SAVE BUTTON TO DISPLAY EDIT AND DELETE BUTTONS */
            $("#leave_tr_"+getDataId+" .leave-action-contain").empty();
            var edit = "<li><a title='Edit' class='leave_edit_btn' href='javascript:void(0);'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
            var info = "<li><a title='Audit History' class='leave_history_btn' data-id='"+getDataId+"' href='javascript:void(0);'><i class='icon-info22 text-info font-lg'></i></a></li>";
            $("#leave_tr_"+getDataId+" .leave-action-contain").append("<ul class='icons-list'>"+edit+info+"</ul>");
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
        
    /* ── Info icon — load & show audit history ── */
    $(document).on("click", ".leave_history_btn", function () {
        var dataId      = $(this).data('id') || $(this).closest('tr').attr('data-id');
        var history_url = base_url + "leave/leave_page/get_audit_history";
        $("#leaveHistoryBody").html('<p class="text-center text-muted"><i class="icon-spinner2 spinner"></i> Loading...</p>');
        $("#leaveHistoryModal").modal('show');
        $.ajax({
            url: history_url,
            type: "POST",
            data: { "id": dataId },
            success: function (res) {
                if (res.is_success && res.data && res.data.length > 0) {
                    var leaveTypeMap = {'1':'Sick Leave','2':'Paid Leave','3':'Probation Leave','10':'Internship Leave'};
                    var targetUser = res.data[0].target_user_name || 'N/A';
                    var html = '<div style="margin-bottom: 12px; font-size: 14px;"><strong>User Name :</strong> ' + targetUser + '</div>';
                    html += '<div class="table-responsive"><table class="table table-bordered table-striped table-hover" style="table-layout: fixed; width: 100%; margin-bottom: 0;"><style>#leaveHistoryModal .table>thead>tr>th, #leaveHistoryModal .table>tbody>tr>td { padding: 8px 10px; vertical-align: middle; }</style>';
                    html += '<thead><tr style="background-color: #007bffdb;color:#fff;">';
                    html += '<th class="text-center" style="width: 15%;">Leave Type</th>';
                    html += '<th class="text-center" style="width: 13%;">Prev Balance</th>';
                    html += '<th class="text-center" style="width: 17%;">Updated Balance</th>';
                    html += '<th class="text-center" style="width: 18%;">Reason</th>';
                    html += '<th class="text-center" style="width: 17%;">Updated By</th>';
                    html += '<th class="text-center" style="width: 20%;">Date &amp; Time</th>';
                    html += '</tr></thead><tbody>';
                    $.each(res.data, function (i, row) {
                        var ltype = leaveTypeMap[row.leave_type] || ('Type ' + row.leave_type);
                        var diff  = parseFloat(row.updated_leave_balance) - parseFloat(row.prev_leave_balance);
                        var diffText = '';
                        if (diff > 0) {
                            diffText = '<span class="text-success text-semibold" style="margin-left: 6px;">(+' + diff.toFixed(2) + ')</span>';
                        } else if (diff < 0) {
                            diffText = '<span class="text-danger text-semibold" style="margin-left: 6px;">(' + diff.toFixed(2) + ')</span>';
                        }

                        var badgeClass = 'label-default';
                        if (diff < 0) {
                            badgeClass = 'label-danger';
                        } else if (diff > 0) {
                            badgeClass = 'label-success';
                        }

                        html += '<tr>';
                        html += '<td class="text-center"><span class="label ' + badgeClass + '">' + ltype + '</span></td>';
                        html += '<td class="text-center text-semibold">'+parseFloat(row.prev_leave_balance).toFixed(2)+'</td>';
                        html += '<td class="text-center text-semibold">'+parseFloat(row.updated_leave_balance).toFixed(2) + diffText + '</td>';
                        html += '<td class="text-center" style="word-break: break-word; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="' + (row.reason || '').replace(/"/g, '&quot;') + '">'+row.reason+'</td>';
                        html += '<td class="text-center" style="word-break: break-word; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="'+(row.updated_by_name || 'N/A')+'">'+(row.updated_by_name || 'N/A')+'</td>';
                        html += '<td class="text-center">'+row.created_at+'</td>';
                        html += '</tr>';
                    });
                    html += '</tbody></table></div>';
                    $("#leaveHistoryBody").html(html);
                } else {
                    $("#leaveHistoryBody").html('<p class="text-center text-muted">No audit history found for this record.</p>');
                }
            },
            error: function () {
                $("#leaveHistoryBody").html('<p class="text-center text-danger">Failed to load history. Please try again.</p>');
            }
        });
    });
</script>
<!-- /for datatable code -->