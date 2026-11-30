<?php
$is_update = $output_data["is_edit"];
if ($is_update == 1) {

	$profile = $output_data["profile_data"];
	$id = $output_data["profile_data"][0]["id"];
	$uacc_id = $output_data["profile_data"][0]["uacc_id"];
	$empname = $output_data["profile_data"][0]["Employeename"];
	$amount = $output_data["profile_data"][0]["amount"];
	$desc = $output_data["profile_data"][0]["description"];
	$month = $output_data["profile_data"][0]["month_id"];
	$year = $output_data["profile_data"][0]["year_id"];
}

$uacc_ext_report_to_uacc_fk = NULL;
?>

<div class="row">
    <div class="page-title">
        <div class="title_left">
            <?php
if ($is_update) {
	echo "<h3> Update Appreciation Information </h3>";
} else {
	echo "<h3> Add Appreciation Information </h3>";
}
?>
        </div>
    </div>

    <div class="clearfix"></div>
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
        <div class="x_panel">
            <div class="x_content">
                <form id="basic_detail_part_1_form" data-parsley-validate class="form-horizontal form-label-left" method="post" action="<?php echo current_full_url(); ?>" onsubmit="return validate()">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email"> Employeename <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="hidden" name="id" value="<?php echo ($is_update) ? $id : 0; ?>" />
                                    <select name="uacc_id" class="form-control" data-placeholder="">
                                        <?php
foreach ($output_data["users_list"] as $user) {
	if ($is_update == 1 && $user["uacc_id"] == $uacc_id) {
		echo '<option value="' . $user["uacc_id"] . '" selected>' . $user["Employeename"] . '</option>';
	} else {
		echo '<option value="' . $user["uacc_id"] . '">' . $user["Employeename"] . '</option>';
	}

}
?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="amount">Amount <span class="required">*</span>
                                </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <input type="text" id="amount" name="amount" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo ($is_update) ? $amount : ''; ?>" />
                                </div>
                            </div>
                            <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="reg_password">Month
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control" name="month">
                                                <option value="1" <?php echo ($is_update == 1 && $month == 1) ? 'selected' : ''; ?>>JAN</option>
                                                <option value="2" <?php echo ($is_update == 1 && $month == 2) ? 'selected' : ''; ?>>FEB</option>
                                                <option value="3" <?php echo ($is_update == 1 && $month == 3) ? 'selected' : ''; ?>>MARCH</option>
                                                <option value="4" <?php echo ($is_update == 1 && $month == 4) ? 'selected' : ''; ?>>APRIL</option>
                                                <option value="5" <?php echo ($is_update == 1 && $month == 5) ? 'selected' : ''; ?>>MAY</option>
                                                <option value="6" <?php echo ($is_update == 1 && $month == 6) ? 'selected' : ''; ?>>JUNE</option>
                                                <option value="7" <?php echo ($is_update == 1 && $month == 7) ? 'selected' : ''; ?>>JULY</option>
                                                <option value="8" <?php echo ($is_update == 1 && $month == 8) ? 'selected' : ''; ?>>AUG</option>
                                                <option value="9" <?php echo ($is_update == 1 && $month == 9) ? 'selected' : ''; ?>>SEPT</option>
                                                <option value="10" <?php echo ($is_update == 1 && $month == 10) ? 'selected' : ''; ?>>OCT</option>
                                                <option value="11" <?php echo ($is_update == 1 && $month == 11) ? 'selected' : ''; ?>>NOV</option>
                                                <option value="12" <?php echo ($is_update == 1 && $month == 12) ? 'selected' : ''; ?>>DEC</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="reg_c_password">Year
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select class="form-control" name="year">
                                            <option <?php echo ($is_update == 1 && $year == 2017) ? 'selected' : ''; ?>>2017</option>
                                            <option <?php echo ($is_update == 1 && $year == 2018) ? 'selected' : ''; ?>>2018</option>
                                            <option <?php echo ($is_update == 1 && $year == 2019) ? 'selected' : ''; ?>>2019</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="reg_c_password">Description
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <textarea class="form-control" name="description"><?php echo ($is_update) ? $desc : ''; ?></textarea>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-5">
                            <button type="submit" class="btn btn-success" name="basic_detail">Submit</button>
                            <button type="button" class="btn btn-danger" onclick="goBack();">Cancel</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>


<?php $this->load->view("templates/common_footer_1");?>

<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>parsleyjs/dist/parsley.min.js"></script>
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script type="text/javascript">

	function validate(){
		var amount=$("#amount").val();
		var intRegex = /^\d+$/;
		var floatRegex = /^((\d+(\.\d *)?)|((\d*\.)?\d+))$/;
		if(intRegex.test(amount) || floatRegex.test(amount)) {
		   return true;
		}
		else{
			alert("Enter Valid Amount");
			return false;
		}
	}

    function get_report_to_user(event) {
        var uacc_ext_designation = parseFloat($("#uacc_ext_designation").val());

        if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null)
        {
            var select_str = '<option selected="" disabled="" value="">Select Reporting user</option>';
            $.ajax({
                url: base_url + "user/get_report_to_user/" + uacc_ext_designation,
                data: $("#select_branch_form").serialize(),
                type: "GET",
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if (typeof returnData !== "undefined" && returnData !== null)
                    {
                        if (typeof returnData.is_success !== "undefined" && returnData.is_success !== null)
                        {
                            if (returnData.is_success === true)
                            {
                                if (typeof returnData.return_data !== "undefined" && returnData.return_data !== null && returnData.return_data.length > 0)
                                {
                                    var user_list = returnData.return_data;
                                    user_list.forEach(function (item, index) {
                                        select_str += '<option value="' + item["uacc_id"] + '">' + String(item["first_name"] + " " + item["last_name"]) + '</option>';
                                    });
                                    $("#uacc_ext_report_to_uacc_fk").html(select_str);
                                }
                            } else {
                                display_toast(null, returnData.msg_string, toast_option_error);
                            }
                        } else {
                            display_toast(null, "Server response not found", toast_option_error);
                        }
                    } else {
                        display_toast(null, "Server response not found", toast_option_error);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    display_toast(null, "Server encounter an error..", toast_option_error);
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        } else {
            display_toast(null, "Designation not found", toast_option_error);
        }
    }

    function get_report_to_user_is_update(event) {
        var uacc_ext_designation = parseFloat($("#uacc_ext_designation").val());

        if (typeof uacc_ext_designation !== "undefined" && uacc_ext_designation !== null)
        {
            var select_str = '<option selected="" disabled="" value="">Select Reporting user</option>';
            $.ajax({
                url: base_url + "user/get_report_to_user/" + uacc_ext_designation,
                data: $("#select_branch_form").serialize(),
                type: "GET",
                beforeSend: function () {
                    waitingDialog.show('Please Wait...');
                },
                success: function (returnData) {
                    if (typeof returnData !== "undefined" && returnData !== null)
                    {
                        if (typeof returnData.is_success !== "undefined" && returnData.is_success !== null)
                        {
                            if (returnData.is_success === true)
                            {
                                if (typeof returnData.return_data !== "undefined" && returnData.return_data !== null && returnData.return_data.length > 0)
                                {
                                    var user_list = returnData.return_data;
                                    if (typeof uacc_ext_report_to_uacc_fk !== "undefined" && uacc_ext_report_to_uacc_fk !== null)
                                    {
                                        var select_str = '<option disabled="" value="">Select Reporting user</option>';
                                        user_list.forEach(function (item, index) {
                                            if (parseInt(item["uacc_id"]) == parseInt(uacc_ext_report_to_uacc_fk)) {
                                                select_str += '<option selected="" value="' + item["uacc_id"] + '">' + String(item["first_name"] + " " + item["last_name"]) + '</option>';
                                            } else {
                                                select_str += '<option value="' + item["uacc_id"] + '">' + String(item["first_name"] + " " + item["last_name"]) + '</option>';
                                            }
                                        });
                                    }


                                    $("#uacc_ext_report_to_uacc_fk").html(select_str);
                                }
                            } else {
                                //display_toast(null, returnData.msg_string, toast_option_error);
                            }
                        } else {
                            display_toast(null, "Server response not found", toast_option_error);
                        }
                    } else {
                        display_toast(null, "Server response not found", toast_option_error);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    display_toast(null, "Server encounter an error..", toast_option_error);
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });
        } else {
            display_toast(null, "Designation not found", toast_option_error);
        }
    }

    $(document).ready(function () {
        $('#basic_detail_part_1_form').parsley().on('field:validated', function () {
            var ok = $('.parsley-error').length === 0;
            $('#basic_detail_part_1 .alert-warning').toggleClass('hidden', ok);
        });

        $("#uacc_ext_dept_id").change(function () {
            var dept_fk_id = parseFloat($(this).val());

            //waitingDialog.show('Please Wait..', {dialogSize: 'sm'});
            var select_str = '<option selected="" disabled="" value="">Select Parent Designation</option>';
            if (typeof dept_fk_id !== "undefined" && dept_fk_id !== null) {
                if (typeof get_department_list !== "undefined" && get_department_list !== null && get_department_list.length > 0) {
                    get_department_list.forEach(function (item, index) {
                        if (parseInt(item["dept_id"]) === parseInt(dept_fk_id)) {
                            var child = item["desg"];
                            if (typeof child !== "undefined" && child !== null && child.length > 0) {
                                child.forEach(function (child_item, child_index) {
                                    select_str += '<option value="' + child_item["desg_id"] + '">' + child_item["desg_name"] + '</option>';
                                });
                            }
                        }
                        //demoP.innerHTML = demoP.innerHTML + "index[" + index + "]: " + item + "<br />";
                    });
                }
            }
            $("#uacc_ext_designation").html(select_str);
        });

        $("#uacc_ext_designation").change(function (event) {
            get_report_to_user(event);
        });

        $("#uacc_ext_join_date,#uacc_ext_resignation_date").datetimepicker({
            format: 'DD/MM/YYYY',
        });

    });
</script>
<?php
if ($is_update) {
	?>
    <script type="text/javascript">
        $(document).ready(function () {
            get_report_to_user_is_update();
        });
    </script>
    <?php
}
?>