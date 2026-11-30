<div class="page-title">
    <div class="title_left">
        <h3>Policy Management</h3>
    </div>    
</div>
<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Search Policy</h2>
                <ul class="nav navbar-right panel_toolbox">

                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">  
                <div class="row margin_tb_15" id="policy_search_type_row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                        <div class="btn-group" role="group" aria-label="..." id="policy_search_type">
                            <button type="button" class="btn btn-default">Add Policy</button>
                            <button type="button" class="btn btn-default policy_search_type_btn" data-type="1">Search Policy</button>
                            <button type="button" class="btn btn-default policy_search_type_btn" data-type="2">Unpaid Policy</button>
                            <button type="button" class="btn btn-default policy_search_type_btn" data-type="3">Interest Period</button>
                            <button type="button" class="btn btn-default policy_search_type_btn" data-type="4">Today's Collection</button>                            
                            <button type="button" class="btn btn-default" id="policy_file_btn">Import Data</button>
                            </form>
                        </div>
                        <form method="" action="" class="form-inline hidden" id="policy_import_file_form">
                            <input type="file" name="policy_file" id="policy_import_file" >
                        </form>
                    </div>                        
                </div>
                <div class="row margin_tb_15" id="policy_search_types_row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                        <div class="row">
                            <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 text-center">
                                <div class="row" id="policy_search_type_row_1">
                                    <form class="" name="" id="policy_search_type_form_1" action="" method="post">                                        
                                        <input type="hidden" name="policy_search_date_range_start" id="search_date_range_start" value="">
                                        <input type="hidden" name="policy_search_date_range_end" id="search_date_range_end" value="">
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Date Range</label>
                                                <div id="reportrange" class="pull-right" style="background: #fff; cursor: pointer; padding: 5px 2px; border: 1px solid #ccc">
                                                    <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                                    <span>December 30, 2014 - January 28, 2015</span> <b class="caret"></b>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Policy No</label>
                                                <input type="text" class="form-control" placeholder="Policy No" name="policy_search_policy_no">
                                            </div>
                                        </div>                                    
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Policy Name</label>
                                                <input type="text" class="form-control" placeholder="Policy Name" name="policy_search_policy_name">
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Group Code</label>
                                                <input type="text" class="form-control" placeholder="Group Code" name="policy_search_group_code">
                                            </div>
                                        </div> 
                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                            <div class="form-group">
                                                <label>Mode</label>
                                                <select class="form-control" name="policy_search_mode">
                                                    <option selected="" value="" disabled="">Select</option>
                                                    <option value="1">1</option>
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select class="form-control" name="policy_search_status">
                                                    <option selected="" value="" disabled="">Select</option>
                                                    <option value="1">1</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                            <div class="form-group">
                                                <label>ECS/SSS</label>                                                
                                                <input type="checkbox" class="flat" name="policy_search_ecs_sss">                                                
                                            </div>
                                        </div>                                       
                                    </form>
                                </div>
                                <div class="row" id="policy_search_type_row_2">
                                    <form class="" name="" id="policy_search_type_form_2" action="" method="post">                                        
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Month</label>
                                                <select class="form-control" name="policy_search_month">
                                                    <option value="" >Select Month</option> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Year</label>
                                                <select class="form-control" name="policy_search_year">
                                                    <option value="" >Select year</option> 
                                                </select>
                                            </div>
                                        </div>                                    
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group" >
                                                <label>Mode</label>
                                                <select class="form-control" name="policy_search_mode">
                                                    <option name="" disabled="">Select Mode</option>
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Policy No</label>
                                                <input type="text" class="form-control" placeholder="Policy No" name="policy_search_policy_no">
                                            </div>
                                        </div>                                    
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Policy Name</label>
                                                <input type="text" class="form-control" placeholder="Policy Name" name="policy_search_policy_name">
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Group Code</label>
                                                <input type="text" class="form-control" placeholder="Group code" name="policy_search_group_code">
                                            </div>
                                        </div>                                        
                                    </form>
                                </div>
                                <div class="row" id="policy_search_type_row_3">
                                    <form class="" name="" id="policy_search_type_form_3" action="" method="post">                                       
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Date</label>
                                                <input type="text" class="form-control datepicker" id="search_pm_date"  name="policy_search_date_range_start"/>
                                            </div>
                                        </div>                                        
                                    </form>
                                </div>
                                <div class="row" id="policy_search_type_row_4">
                                    <form class="" name="" id="policy_search_type_form_4" action="" method="post">                                        
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <div class="form-group">
                                                <label>Date</label>
                                                <input type="text" class="form-control datepicker" id="search_pm_date"   name="policy_search_date_range_start"/>
                                            </div>
                                        </div>                                       
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                <div class="form-group">
                                    <label class="">&nbsp;</label><br/>
                                    <button type="button" class="btn btn-primary clearfix" id="policy_search">Search</button>
                                </div>

                            </div>
                        </div>
                    </div>                        
                </div>

                <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>First name</th>
                            <th>Last name</th>
                            <th>User Group</th>
                            <th>Created Date</th>    
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $all_user_detail = $this->auth->get_all_user_detail();
//                        echo "<pre>";
//                        print_r($all_user_detail);
//                        exit;
                        if (isset($all_user_detail) && !empty($all_user_detail) && count($all_user_detail) > 0) {
                            foreach ($all_user_detail as $key => $value) {
                                $value_user_accounts = $value["user_accounts"];
                                $value_uacc_group = $value["uacc_group"];
                                $user_group_str = NULL;

                                if (isset($value_uacc_group) && !empty($value_uacc_group) && count($value_uacc_group) > 0) {
                                    foreach ($value_uacc_group as $group_key => $group_value) {
                                        $user_group_str .= "<label class='label label-primary margin_all_5'>" . $group_value["ugrp_name"] . "</label>";
                                    }
                                } else {
                                    echo "Group not assign";
                                }

                                $user_id = $value_user_accounts['uacc_id'];
                                $user_profile_link = base_url() . "user/profile/" . $user_id;
                                $active_link = NULL;
                                if ($value_user_accounts["uacc_suspend"]) {
                                    $td_active = '<a href="javascript:;" class="color_green"><i class="fa fa-check-circle fa-2x" aria-hidden="true"></i></a>';
                                } else {
                                    $td_active = '<a href="javascript:;" class="color_red"><i class="fa fa-times-circle fa-2x" aria-hidden="true"></i></a>';
                                }

                                echo '<tr data-tr="' . $user_id . '">';
                                echo "<td><a href='" . $user_profile_link . "'>" . $value_user_accounts["uacc_username"] . "</a></td>";
                                echo "<td>" . $value_user_accounts["uacc_email"] . "</td>";
                                echo "<td>" . $value_user_accounts["first_name"] . "</td>";
                                echo "<td>" . $value_user_accounts["last_name"] . "</td>";
                                echo "<td>" . $user_group_str . "</td>";
                                echo "<td data-order='" . strtotime($value_user_accounts["uacc_date_added"]) . "'>" . date("M j,Y h:iA", strtotime($value_user_accounts["uacc_date_added"])) . "</td>";
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>


<?php $this->load->view("templates/common_footer_1"); ?>
<!-- Page Related script here -->
<!-- bootstrap-daterangepicker -->
<script src="<?php echo base_url() . "assets/js/"; ?>datepicker/daterangepicker.js"></script>
<!-- Custom Theme Scripts -->
<script src="<?php echo base_url() . "assets/js/"; ?>custom.js"></script>



<!-- for datatable code -->

<script type="text/javascript">

    function reset_all() {
        $("#policy_search_type button:nth-child(2)").addClass("active");
        var search_type = [parseInt(1), parseInt(2), parseInt(3), parseInt(4)];
        var policy_search_type_class = "policy_search_type_row_";
        search_type.forEach(function (item, index) {
            var temp_class = "#" + policy_search_type_class + item;
            $(temp_class).hide();
        });
        $("#" + policy_search_type_class + "1").show();
    }
    function set_search_type() {
        var search_type_list = [parseInt(1), parseInt(2), parseInt(3), parseInt(4)];
        var search_type = String($('#policy_search_type button.active').data("type"));
        var policy_search_type_class = "policy_search_type_row_";
        if (typeof search_type !== "undefined" && search_type !== null && search_type.length > 0) {
            search_type_list.forEach(function (item, index) {
                var temp_class = "#" + policy_search_type_class + item;
                if (parseInt(item) === parseInt(search_type)) {
                    $(temp_class).find("form")[0].reset();
                    $(temp_class).find("form input[type='hidden']").val(null);
                    $(temp_class).find("div.checked").toggleClass("checked");
                    $(temp_class).show();
                } else {
                    $(temp_class).hide();
                }
            });
        } else {
            display_toast(null, "Search type not found", toast_option_error);
        }
    }
    function hide_policy_search_type_row() {
        $("#policy_search_types_row").hide();
    }
    function show_policy_search_type_row() {
        $("#policy_search_types_row").show();
    }

    $(document).ready(function () {
        $('#datatable-responsive').dataTable({
            keys: true,
            "order": [[5, "desc"]],
            'iDisplayLength': 20,
            columnDefs: [{orderable: false, targets: []}],
        });
        $('#policy_search_type button').click(function () {
            $(this).addClass('active').siblings().removeClass('active');
            hide_policy_search_type_row();
        });
        $('#policy_search_type button.policy_search_type_btn').click(function () {
            set_search_type();
            show_policy_search_type_row();
        });

        $("#policy_file_btn").click(function () {
            $("#policy_import_file_form")[0].reset();
            $("#policy_import_file").trigger('click');
        });

        /* Datepicker script*/
        var cb = function (start, end, label) {
            // console.log(start.toISOString(), end.toISOString(), label);
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        };
        var optionSet1 = {
            startDate: moment().subtract(10, 'days'),
            endDate: moment(),
            /*minDate: '01/01/2012',
             maxDate: '12/31/2015', */
            showDropdowns: true,
            showWeekNumbers: true,
            timePicker: false,
            timePickerIncrement: 1,
            timePicker12Hour: true,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            opens: 'right',
            buttonClasses: ['btn btn-default'],
            applyClass: 'btn-small btn-primary',
            cancelClass: 'btn-small',
            format: 'MM/DD/YYYY',
            separator: ' to ',
            locale: {
                applyLabel: 'Submit',
                cancelLabel: 'Clear',
                fromLabel: 'From',
                toLabel: 'To',
                customRangeLabel: 'Custom',
                daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
                monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                firstDay: 1
            }
        };
        $('#reportrange span').html(moment().subtract(10, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
        $('#reportrange').daterangepicker(optionSet1, cb);
        $('#reportrange').on('apply.daterangepicker', function (ev, picker) {
            /*console.log("apply event fired, start/end dates are " + picker.startDate.format('MMMM D, YYYY') + " to " + picker.endDate.format('MMMM D, YYYY'));*/
            $("#search_date_range_start").val(picker.startDate.format('YYYY-MM-DD'));
            $("#search_date_range_end").val(picker.endDate.format('YYYY-MM-DD'));
        });
        $('#options1').click(function () {
            $('#reportrange').data('daterangepicker').setOptions(optionSet1, cb);
        });
        $('#options2').click(function () {
            $('#reportrange').data('daterangepicker').setOptions(optionSet2, cb);
        });

        $('.datepicker').daterangepicker({
            endDate: moment(),
            singleDatePicker: true,
            showDropdowns: true,
        });

        /**/

        reset_all();

        $('#policy_import_file').on('change', function (event) {
            var files = event.target.files;
            var data = new FormData();
            $.each(files, function (key, value)
            {
                data.append(key, value);
            });


            $.ajax({
                url: base_url + 'dashboard/test_upload/',
                type: 'POST',
                data: data,
                cache: false,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    //$this.attr("disabled", "disabled");
                    waitingDialog.show('Please Wait...');
                },
                success: function (data, textStatus, jqXHR) {
                    if (typeof data !== 'undefined' && typeof data !== null) {
                        if (data.is_success) {
                            display_toast(null, data.msg_string, toast_option_success);
                        } else {
                            display_toast(null, data.msg_string, toast_option_error);
                        }
                    } else {
                        display_toast(null, "Server response not found", toast_option_error);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    display_toast(null, 'ERRORS: ' + textStatus, toast_option_error);
                },
                complete: function () {
                    waitingDialog.hide();
                }
            });

        });

        $("button#policy_search").click(function () {
            var search_type_list = [parseInt(1), parseInt(2), parseInt(3), parseInt(4)];
            var search_type = String($('#policy_search_type button.active').data("type"));
            var policy_search_type_form = "policy_search_type_form_";
            if (typeof search_type !== "undefined" && search_type !== null && search_type.length > 0) {
                var form_data = null;
                if ($("#" + policy_search_type_form + search_type).length > 0) {
                    form_data = $("#" + policy_search_type_form + search_type).serializeArray();
                    form_data.push({name: 'search_type', value: search_type});
                    // console.log(form_data);
                } else {
                    display_toast(null, "form detail not found", toast_option_error);
                }
            } else {
                display_toast(null, "Search type not found", toast_option_error);
            }
        })


    });
</script>
<!-- /for datatable code -->