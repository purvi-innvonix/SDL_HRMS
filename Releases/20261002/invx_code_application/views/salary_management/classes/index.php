<?php
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;
    
    $cnt_url = NULL;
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
    
    	$cnt_url = $cnt["url"];
    	$post_link = $cnt_url . "post/";
    	$put_link = $cnt_url . "put/";
    	$delete_link = $cnt_url . "delete/";
    	$profile_link = base_url() . "user/put/";
    }
    ?>
    <style>
    .modal{
        overflow:auto !important;
    }
    #body{
        padding-right:0px !important;
        overflow-y: auto;
    }
    </style>
<div class="modal fade" tabindex="-1" role="dialog" id="priv_delete_modal" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <div class="col-md-12" id="user_delete_msg_log" style="display: none;">
                </div>
                <p>Are you sure you want to remove <?php echo $cnt["short_title"]; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary confirm">Remove</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="classes_user_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="classes_user_form" class="classes_user_form" action="" method="post">
                <input type="hidden" name="scls_id" value="" id="selected_scls_id"/>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title"><?php echo ucwords("salary class user list"); ?></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 msg_log" style="display: none;">
                        </div>
                        <div class="col-md-12">
                            <table id="class_user_list_table" class="table datatable-basic"
                                cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th class='text-center'><input type="checkbox" class="th_checkbox"></th>
                                        <th>User Account</th>
                                        <th class='text-center'>Salary</th>
                                        <th class='text-center'>Basic Salary</th>
                                        <th class='text-center'>Salary Class</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary confirm">Save</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="page-header page-header-default">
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
                <a href="<?php echo $post_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-plus3"></i></b> New <?php echo ($is_cnt_settings) ? ucwords($cnt["full_title"]) : NULL; ?></a>
            </div>
        </div>
        <?php
            }
            ?>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>
<div class="row">
    <div class="clearfix"></div>
    <table id="all_user_list" class="table datatable-basic" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Title</th>
                <th>Basic</th>
                <th>
                    HRA
                    <p class="sal-cls-list-msg">On basic</p>
                </th>
                <th>
                    LTA
                    <p class="sal-cls-list-msg">On basic</p>
                </th>
                <th>Conveyance</th>
                <th>Medical</th>
                <th>
                    Special
                    <p class="sal-cls-list-msg">On basic</p>
                </th>
                <th>PT</th>
                <th>
                    PF
                    <p class="sal-cls-list-msg">On basic</p>
                </th>
                <!-- <th>Employer</th>
                    <th>Employee</th> -->
                <th>Created Date</th>
                <th class='text-center'>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php
                if (isset($output_data, $output_data["view_data"]) && !empty($output_data["view_data"]) && count($output_data["view_data"]) > 0) {
                	$i = 0;
                	foreach ($output_data["view_data"] as $key => $value) {
                		$i = $i + 1;
                		$id = $value["scls_id"];
                		$title = $value["scls_title"];
                		$created_date = new DateTime($value["scls_created_date"]);
                		$update_date = new DateTime($value["scls_updated_date"]);
                
                		$edit_str = $classes_user_str = NULL;
                		$delete_str = NULL;
                		$temp_put_link = "javascript:;";
                
                		//$temp_profile_link = $profile_link . $value["scls_uacc_id"];
                		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_update"))) {
                			$temp_put_link = $put_link . $id;
                			$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
                			$classes_user_str = "<li><a title='View' data-popup='tooltip' class='view_classes_user' href='javascript:void(0);'><i class='icon-eye theme-color font-lg'></i></a></li>";
                		}
                		if ($this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_delete"))) {
                			$delete_str = "<li><a href='' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
                		}
                
                		echo '<tr data-id="' . $id . '">';
                		echo "<td>" . $title . "</td>";
                		echo "<td>";
                		if (((isset($value["scls_basic_type"]) && !is_null($value["scls_basic_type"]) && intval($value["scls_basic_type"]) == 1))) {
                			echo number_format($value["scls_basic_value"]) . " %";
                		} elseif (((isset($value["scls_basic_type"]) && !is_null($value["scls_basic_type"]) && intval($value["scls_basic_type"]) == 2))) {
                			echo "&#8377; " . number_format($value["scls_basic_value"]);
                		}
                		echo "</td>";
                        echo "<td >";
                        if (((isset($value["scls_hra_type"]) && !is_null($value["scls_hra_type"]) && intval($value["scls_hra_type"]) == 1))) {
                            echo number_format($value["scls_hra_value"]) . " %";
                        } elseif (((isset($value["scls_hra_type"]) && !is_null($value["scls_hra_type"]) && intval($value["scls_hra_type"]) == 2))) {
                            echo "&#8377; " . number_format($value["scls_hra_value"]);
                        }
                        echo "</td>";
                        echo "<td >";
                        if (((isset($value["scls_lta_type"]) && !is_null($value["scls_lta_type"]) && intval($value["scls_lta_type"]) == 1))) {
                            echo number_format($value["scls_lta_value"]) . " %";
                        } elseif (((isset($value["scls_lta_type"]) && !is_null($value["scls_lta_type"]) && intval($value["scls_lta_type"]) == 2))) {
                            echo "&#8377; " . number_format($value["scls_lta_value"]);
                        }
                        echo "</td>";
                		echo "<td>";
                		if (((isset($value["scls_conveyance_type"]) && !is_null($value["scls_conveyance_type"]) && intval($value["scls_conveyance_type"]) == 1))) {
                			echo number_format($value["scls_conveyance_value"]) . " %";
                		} elseif (((isset($value["scls_conveyance_type"]) && !is_null($value["scls_conveyance_type"]) && intval($value["scls_conveyance_type"]) == 2))) {
                			echo "&#8377; " . number_format($value["scls_conveyance_value"]);
                		}
                		echo "</td>";
                
                		echo "<td>";
                		if (((isset($value["scls_medical_type"]) && !is_null($value["scls_medical_type"]) && intval($value["scls_medical_type"]) == 1))) {
                			echo number_format($value["scls_medical_value"]) . " %";
                		} elseif (((isset($value["scls_medical_type"]) && !is_null($value["scls_medical_type"]) && intval($value["scls_medical_type"]) == 2))) {
                			echo "&#8377; " . number_format($value["scls_medical_value"]);
                		}
                		echo "</td>";
                		echo "<td >";
                		if (((isset($value["scls_special_type"]) && !is_null($value["scls_special_type"]) && intval($value["scls_special_type"]) == 1))) {
                			echo number_format($value["scls_special_value"]) . " %";
                		} elseif (((isset($value["scls_special_type"]) && !is_null($value["scls_special_type"]) && intval($value["scls_special_type"]) == 2))) {
                			echo "&#8377; " . number_format($value["scls_special_value"]);
                		}
                		echo "</td>";
                		echo "<td >";
                		if (((isset($value["scls_professional_tax_type"]) && !is_null($value["scls_professional_tax_type"]) && intval($value["scls_professional_tax_type"]) == 1))) {
                			echo number_format($value["scls_professional_tax_value"]) . " %";
                		} elseif (((isset($value["scls_professional_tax_type"]) && !is_null($value["scls_professional_tax_type"]) && intval($value["scls_professional_tax_type"]) == 2))) {
                			echo "&#8377; " . number_format($value["scls_professional_tax_value"]);
                		}
                		echo "</td>";
                		echo "<td>";
                		if (((isset($value["scls_provident_fund_type"]) && !is_null($value["scls_provident_fund_type"]) && intval($value["scls_provident_fund_type"]) == 1))) {
                			echo number_format($value["scls_provident_fund_value"]) . " %";
                		} elseif (((isset($value["scls_provident_fund_type"]) && !is_null($value["scls_provident_fund_type"]) && intval($value["scls_provident_fund_type"]) == 2))) {
                			echo "&#8377; " . number_format($value["scls_provident_fund_value"]);
                		}
                		echo "</td>";
                        /*echo "<td>";
                        if (((isset($value["scls_esic_employer_type"]) && !is_null($value["scls_esic_employer_type"]) && intval($value["scls_esic_employer_type"]) == 1))) {
                            echo number_format($value["scls_esic_employer_value"]) . " %";
                        } elseif (((isset($value["scls_esic_employer_type"]) && !is_null($value["scls_esic_employer_type"]) && intval($value["scls_esic_employer_type"]) == 2))) {
                            echo "&#8377; " . number_format($value["scls_esic_employer_value"]);
                        }
                        echo "</td>";
                        echo "<td>";
                        if (((isset($value["scls_esic_employee_type"]) && !is_null($value["scls_esic_employee_type"]) && intval($value["scls_esic_employee_type"]) == 1))) {
                            echo number_format($value["scls_esic_employee_value"]) . " %";
                        } elseif (((isset($value["scls_esic_employee_type"]) && !is_null($value["scls_esic_employee_type"]) && intval($value["scls_esic_employee_type"]) == 2))) {
                            echo "&#8377; " . number_format($value["scls_esic_employee_value"]);
                        }
                        echo "</td>";*/
                		// echo "<td >";
                		// if (((isset($value["scls_esic_type"]) && !is_null($value["scls_esic_type"]) && intval($value["scls_esic_type"]) == 1))) {
                		// 	echo number_format($value["scls_esic_value"]) . " %";
                		// } elseif (((isset($value["scls_esic_type"]) && !is_null($value["scls_esic_type"]) && intval($value["scls_esic_type"]) == 2))) {
                		// 	echo "&#8377; " . number_format($value["scls_esic_value"]);
                		// }
                		// echo "</td>";
                		echo "<td data-order='" . $created_date->getTimestamp() . "'>" . $created_date->format('d/m/Y g:i A') . "</td>";
                		echo "<td class='text-left'><ul class='icons-list'>" . $edit_str . $delete_str . $classes_user_str . "</ul></td>";
                		echo '</tr>';
                	}
                }
                ?>
        </tbody>
    </table>
</div>
<!-- for datatable code -->
<script type="text/javascript">
    var cnt_url = "<?php echo $cnt_url; ?>";
    var post_link = "<?php echo $post_link; ?>";
    var put_link = "<?php echo $put_link; ?>";
    var delete_link = "<?php echo $delete_link; ?>";
    var profile_link = "<?php echo $profile_link; ?>";
    
    var $selected_btn = null;
    var delete_user_id = null;
    var delete_user_row = null;
    var delete_table_select = null;
    
    var class_user_list_table = all_user_list = null;
    
    
    
    $(document).ready(function () {
    
        var all_user_list = $('#all_user_list').DataTable({
            keys: true,
            responsive:true,
            "order": [[9, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [9]},{visible : false, targets : [9]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
    
        class_user_list_table = $('#class_user_list_table').DataTable({
            keys: true,
            //"order": [[1, "desc"]],
            'iDisplayLength': 10,
            columnDefs: [{orderable: false, targets: [0]}],
        });
        $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
        //console.log(class_user_list_table);
        $("#priv_delete_modal button.confirm").on("click", function () {
            if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null) {
                var url = "<?php echo $delete_link; ?>" + delete_user_id;
                $.ajax({
                    url: url,
                    type: "GET",
                    beforeSend: function () {
                        $(this).attr('disabled', 'disabled');
                    },
                    success: function (returnData) {
    
                        if (typeof returnData != "undefined") {
                            if (returnData.is_success) {
                                all_user_list.row(delete_user_row).remove().draw(false);
                                show_stack('success',returnData.msg_string);
                            } else {
                               show_stack('error',returnData.msg_string);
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
        $(document).on("click", ".list_delete_btn", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0) {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });
        $(document).on("click", ".view_classes_user", function () {
            $this = $(this);
            $selected_btn = $this;
            var data = $this.closest("tr").attr("data-id");
            $("#classes_user_modal .msg_log").html(null);
            if (typeof data != "undefined" && data != null && data.length > 0) {
                delete_user_id = data;
                delete_user_row = $this.closest("tr");
                delete_table_select = $this.closest("table");
                get_classes_user();
            } else {
                delete_user_id = null;
                delete_user_row = null;
                delete_table_select = null;
            }
        });
    
        $("#classes_user_form").submit(function (event) {
            event.preventDefault();
            var form_data = $("#classes_user_form").serializeArray();
            // console.log(form_data);
            var url = cnt_url + "update_classes_user/";
            $.ajax({
                url: url,
                type: "POST",
                data: form_data,
                beforeSend: function () {
                    waitingDialog.show('Loading please Wait...');
                },
                success: function (returnData) {
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {
                            $("#classes_user_modal .msg_log").html(returnData.msg_string).show();
                            setTimeout(function () {
                                $('#classes_user_modal').modal('hide');
                            }, 5000);
                        } else {
                            $("#classes_user_modal .msg_log").html(returnData.msg_string).show();
                        }
                        $("#priv_delete_modal").modal('hide');
                    } else {
                        show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    waitingDialog.hide();
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        })
    
        $(document).on("click", "#class_user_list_table input[type='checkbox'].th_checkbox", function () {
            var td_checkbox = $("#class_user_list_table tbody input[type='checkbox'].td_checkbox").length;
            var checked_count = 0;
            if (parseInt(td_checkbox) > 0) {
                if ($(this).prop("checked") == true) {
                    $("#class_user_list_table tbody input[type='checkbox'].td_checkbox").each(function (index, value) {
                        $(value).prop("checked", true);
                        checked_count = checked_count + 1;
                        //$(value).parents("tr:first").addClass("selected");
                    });
                } else if ($(this).prop("checked") == false) {
                    $("#class_user_list_table tbody input[type='checkbox'].td_checkbox").each(function (index, value) {
                        $(value).prop("checked", false);
                        //$(value).parents("tr:first").removeClass("selected");
                    });
                    //checked_count = $search_total_rows.val();
                }
            }
        });
        
    });
    
    function get_classes_user() {
        if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null) {
            var url = cnt_url + "get_classes_user/";
            $.ajax({
                url: url,
                type: "POST",
                beforeSend: function () {
                    waitingDialog.show('Loading please Wait...');
                    $selected_btn.attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {
                            if (typeof returnData.return_data != "undefined" && returnData.return_data != null && returnData.return_data.length > 0) {
                                var class_user_list = returnData.return_data;
                                var body_str = "";
    
                                //Get asending order data
                                multiSort(class_user_list, {
                                    first_name: 'asc',
                                });
    
                                class_user_list.forEach(function (item, index) {
                                    if (item["scls_id"]) {
                                        if (parseInt(delete_user_id) === parseInt(item["scls_id"])) {
                                            is_checked = true;
                                            class_user_list[index]["checked"] = true;
                                        }else{
                                            class_user_list[index]["checked"] = false;
                                        }
                                    }
                                });
    
                                multiSort(class_user_list, {
                                    checked: 'desc',
                                });
    
                                class_user_list.forEach(function (item, index) {
                                    body_str += "<tr>";
                                    var is_checked = false;
                                    if (typeof item["scls_id"] !== "undefined" && item["scls_id"] !== null) {
                                        if (parseInt(delete_user_id) === parseInt(item["scls_id"])) {
                                            is_checked = true;
                                            class_user_list[index]["checked"] = true;
                                        }
                                    }
                                    body_str += "<td class='text-center'><input type='checkbox'" + ((is_checked) ? 'checked="checked"' : " ") + "class='td_checkbox' name='uacc_id[]' value='" + item["uacc_id"] + "'></td>";
                                    body_str += "<td>" + item["first_name"] + " " + item["last_name"] + "</td>";
                                    body_str += "<td class='text-center'>" + parseFloat(item["uacc_ext_salary"]).toLocaleString('en-US', {minimumFractionDigits: 2}) + "</td>";
                                    var basicSalary = (typeof item["basic_salary"] !== "undefined" && item["basic_salary"] !== null && item["basic_salary"] !== "") ? parseFloat(item["basic_salary"]) : 0;
                                    body_str += "<td class='text-center'>" + basicSalary.toLocaleString('en-US', {minimumFractionDigits: 2}) + "</td>";
                                    body_str += "<td>" + ((typeof item["scls_title"] !== "undefined" && item["scls_title"] !== null) ? item["scls_title"] : "") + "</td>";
                                    body_str += "</tr>";
                                });
    
                                class_user_list_table.clear().draw();
                                class_user_list_table.rows.add($(body_str)).draw();
                                $("#selected_scls_id").val(delete_user_id);
                                $('#classes_user_modal').modal('show');
                            } else {
                                show_stack('error','Server encounter an error');
                            }
                        } else {
                            show_stack('error','returnData.msg_string');
                        }
                        $("#priv_delete_modal").modal('hide');
                    } else {
                        show_stack('error','Server encounter an error');
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    waitingDialog.hide();
                    $selected_btn.removeAttr("disabled");
                    show_stack('error','Server encounter an error');
                },
                complete: function () {
                    waitingDialog.hide();
                    $selected_btn.removeAttr("disabled");
                }
            });
        }
    }
    
    //Get Data asending or desending order
    function multiSort(array, sortObject = {}) {
        const sortKeys = Object.keys(sortObject);
        // Return array if no sort object is supplied.
        if (!sortKeys.length) {
            return array;
        }
    
        // Change the values of the sortObject keys to -1, 0, or 1.
        for (let key in sortObject) {
            sortObject[key] = sortObject[key] === 'desc' || sortObject[key] === -1 ? -1 : (sortObject[key] === 'skip' || sortObject[key] === 0 ? 0 : 1);
        }
    
        const keySort = (a, b, direction) => {
            direction = direction !== null ? direction : 1;
    
            if (a === b) { // If the values are the same, do not switch positions.
                return 0;
            }
    
            // If b > a, multiply by -1 to get the reverse direction.
            return a > b ? direction : -1 * direction;
        };
    
        return array.sort((a, b) => {
            let sorted = 0;
            let index = 0;
    
            // Loop until sorted (-1 or 1) or until the sort keys have been processed.
            while (sorted === 0 && index < sortKeys.length) {
                const key = sortKeys[index];
    
                if (key) {
                    const direction = sortObject[key];
    
                    sorted = keySort(a[key], b[key], direction);
                    index++;
                }
            }
            return sorted;
        });
    }
</script>
<!-- /for datatable code -->