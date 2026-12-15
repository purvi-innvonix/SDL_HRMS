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
    $startYear = (isset($output_data['startYear']) && $output_data['startYear'] !== '') ? $output_data['startYear'] : (isset($getYearQurter[0]) ? trim($getYearQurter[0]) : '');
    $endYear = (isset($output_data['endYear']) && $output_data['endYear'] !== '') ? $output_data['endYear'] : (isset($getYearQurter[1]) ? trim($getYearQurter[1]) : '');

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
                <th>Full Name</th>
                <th class='text-center'>Earned Leave (Used/Total)</th>
                <th class='text-center'>Sick Leave (Used/Total)</th>
                <th class='text-center'>Probation Leave (Used/Total)</th>
                <th class='text-center'>Internship Leave (Used/Total)</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>
</div>

<!-- for datatable code -->
<script type="text/javascript">
    var leave_balance_table = null;

    $(document).ready(function () {
        var startYear = '<?php echo isset($startYear) ? $startYear : ''; ?>';
        var endYear = '<?php echo isset($endYear) ? $endYear : ''; ?>';

        leave_balance_table = $('#all_user_list').DataTable({
            "processing": true,
            "serverSide": true,
            "pageLength": 20,
            "lengthMenu": [[10, 20, 50, 100, -1], [10, 20, 50, 100, "All"]],
            dom: '<"datatable-header"fl><"datatable-scroll"rt><"datatable-footer"ip><"clear">',
            "order": [[0, "asc"]],
            "ajax": {
                "url": "<?php echo $cnt["url"]; ?>ajax_leave_balance_list",
                "type": "POST",
                "data": {
                    "startYear": startYear,
                    "endYear": endYear
                }
            },
            "columnDefs": [
                {orderable: false, targets: [1, 2, 3, 4, 5]}
            ],
            "createdRow": function (row, data, dataIndex) {
                var rowId = $(row).find("span.leave-span").attr("id") || '';
                $(row).attr("data-id", rowId).attr("id", rowId ? "leave_tr_" + rowId : "");
            }
        });

        $('.dataTables_length select').select2({
            minimumResultsForSearch: Infinity,
            width: 'auto'
        });
    });
</script>
<!-- /for datatable code -->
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
    
        $(document).on("click", ".leave_edit_btn", function () { //to click on edit icons
            var getDataId = $(this).closest('tr').attr('data-id');
            createDynamicField(getDataId);
            createButtons(getDataId);
        }); //End click on edit icons
    
        function leaveTotal(sel){ /* total balance = the green label of "used / total" */
            var el = $(sel).find("label.label-success, lable.label-success").last();
            var v = $.trim(el.text());
            return v === "" ? "0" : v;
        }
        function leaveKeepUsed(sel){ /* remember the "used" label so it can be restored after save */
            var used = $(sel).find("lable.label-warning, label.label-warning").first().text();
            $(sel).data("used", used);
        }
        function leaveRender(sel, total){
            var used = $(sel).data("used");
            used = (used === undefined || used === "") ? "0.00" : used;
            $(sel).html('<lable class="label label-warning">'+used+'</lable> / <lable class="label label-success">'+total+'</lable>');
        }

        function createDynamicField(getDataId){ /* ON CLICK Edit button to create dynamically field and set value */
            var mainRow = "#leave_tr_"+getDataId;
            getpaid = leaveTotal(mainRow+" .total-paid");
            getsick = leaveTotal(mainRow+" .total-sick");
            getProbation = leaveTotal(mainRow + " .total-probation");
            getIntern = leaveTotal(mainRow + " .total-intern");
    
            var total_paid_leave = "<input type='text' value= '"+getpaid+"' name='total_paid_leave' id='total_paid_leave' class='leave-paid-text-dynamic text-css'/><div class='leave_paid_error'></div>";
    
            var total_sick_leave = "<input type='text' value= '"+getsick+"' name='total_sick_leave' id='total_sick_leave' class='leave-sick-text-dynamic text-css'/><div class='leave_sick_error'></div>";

            var total_probation_leave = "<input type='text' value= '"+getProbation+"' name='total_probation_leave' id='total_probation_leave' class='leave-probation-text-dynamic text-css'/><div class='leave_probation_error'></div>";

            var total_intern_leave = "<input type='text' value= '"+getIntern+"' name='total_intern_leave' id='total_intern_leave' class='leave-intern-text-dynamic text-css'/><div class='leave_intern_error'></div>";
    
            /* Only leave types applicable to the employee have a .total-* cell; others show NA */
            if ($(mainRow+" .total-paid").length) { leaveKeepUsed(mainRow+" .total-paid"); $(mainRow+" .total-paid").html(total_paid_leave); }
            if ($(mainRow+" .total-sick").length) { leaveKeepUsed(mainRow+" .total-sick"); $(mainRow+" .total-sick").html(total_sick_leave); }
            if ($(mainRow+" .total-probation").length) { leaveKeepUsed(mainRow+" .total-probation"); $(mainRow+" .total-probation").html(total_probation_leave); }
            if ($(mainRow+" .total-intern").length) { leaveKeepUsed(mainRow+" .total-intern"); $(mainRow+" .total-intern").html(total_intern_leave); }
    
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
        var getProbation = $(mainRow+" .leave-probation-text-dynamic").length ? $(mainRow+" .leave-probation-text-dynamic").val() : "0";
        var getIntern    = $(mainRow+" .leave-intern-text-dynamic").length ? $(mainRow+" .leave-intern-text-dynamic").val() : "0";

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
        var getProbation = $(mainRow+" .leave-probation-text-dynamic").length ? $(mainRow+" .leave-probation-text-dynamic").val() : "0";
        var getIntern    = $(mainRow+" .leave-intern-text-dynamic").length ? $(mainRow+" .leave-intern-text-dynamic").val() : "0";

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
        if ($(mainRow+" .total-paid").length) leaveRender(mainRow+" .total-paid", parseFloat(getpaid).toFixed(2));
        if ($(mainRow+" .total-sick").length) leaveRender(mainRow+" .total-sick", parseFloat(getsick).toFixed(2));
        if ($(mainRow+" .total-probation").length) leaveRender(mainRow+" .total-probation", parseFloat(getProbation).toFixed(2));
        if ($(mainRow+" .total-intern").length) leaveRender(mainRow+" .total-intern", parseFloat(getIntern).toFixed(2));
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