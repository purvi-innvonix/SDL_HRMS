<?php 
    $cnt_settings = array();
    $is_cnt_settings = FALSE;
    $is_success = false;

    // $is_admin = $this->auth->is_admin();
    if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
        $cnt_settings = $output_data["cnt_settings"];
        $cnt = $cnt_settings["cnt"];
        $cnt_child = $cnt_settings["cnt_child"];
        $cnt_key = $cnt_settings["cnt_key"];
        $child = $cnt_settings["child"];
        $is_cnt_settings = TRUE;
        $getAllUsersData = $output_data['allUserData'];
    }

    $getUserImages = $cnt["url"] . "get_user_images";
    $is_admin = $this->auth->is_admin();

    $is_access = 0;

    if($is_admin == 1){
        $is_access = 1;
    }

?>
<style>
    /* Report progress module css */
    .filter-row-rm-div{
        margin-top: 25px;
    }

    .image-view-icon{
        margin-left: 30px;
    }

    .multiselect-filtering + .btn-group,
    .multiselect-filtering + .btn-group .multiselect-container.dropdown-menu{
        width:100%;
    }
</style>

<!-- header -->
<?php $this->load->view("templates/flash_messages");?>
<div class="ajax-alert"></div>

<div>
<div class="page-header page-header-default page-letter-m-heading"> <!-- Resource management view page header -->
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
                Resource Management</span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div><!-- END header -->

<div class="row filter-row-rm-div"> <!-- Filder Div -->
    <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 date-filter-css">
    </div>
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 date-filter-css">
            <?php if($is_admin == 1){ ?>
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
            <?php } ?>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 date-filter-css"> <!-- Date Filter Div -->
        <div class="project_head" id="range_date_div">
            <div class="pro_fil_switch has-feedback has-feedback-right" id="report-range">
                <input type="text" class="form-control daterange-basic" name="start_date_range" id="start_date_range" placeholder="Date Range">
                <div class="form-control-feedback">
                    <i class="icon-calendar text-muted"></i>
                </div>
            </div>
        </div>
    </div> <!-- End -->
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 apply-div"> <!-- Apply and cancel button div -->
            <div class="clearfix"></div>
            <label class="btn btn-primary" id="applyUserFilter">Apply</label>
            <label class="btn btn-danger" id="clearUserFilter">Clear</label>
        </div> <!-- End -->
 </div>

 <div class="row filter-row-rm-div">
    <div class="clearfix">
    </div> 
    <table id="resource_management_table" class="table datatable-basic dataTable no-footer dtr-inline" cellspacing="0" width="100%"> 
        <thead>
            <tr>
                <th>Image</th>
                <th>Username</th> 
                <th>Date</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

</div>


<script type="text/javascript" src="<?php echo base_url() .'assets/daterangepicker/daterangepicker.js'; ?>"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/daterangepicker/daterangepicker.css'; ?>">
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/selects/select2.min.js'; ?>"></script>

<script type="text/javascript">
    var is_access = <?php echo $is_access; ?>; //Get User Id    
    var userList;

    getTodayDate(); //set current date in daterangepicker and call API

    //Get User Image Data
    function loadUserApisImages(startDate, endDate, userList) {
        $(document).ready(function () {
            waitingDialog.show('Please Wait...');
            var resource_management_table = $('#resource_management_table').DataTable({
                responsive:true,
                "processing": true,
                "serverSide": true,
                "pageLength": 10,
                "destroy": true,
                "ajax": {
                    "url": "<?=$getUserImages?>",
                    "type": "POST",
                    "data" : {
                        "uacc_id" : userList, //pass current user id
                        "start_date" :startDate , //pass start date
                        "end_date" :endDate , //pass start date
                    },
                },
                'createdRow': function( row, data, dataIndex ) {
                },
                "drawCallback": function( settings ) {
                    waitingDialog.hide();
                },
                "columnDefs": [{"targets": [ 0 ], "orderable": false}],
            });

            $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity,
                width: 'auto'
            });
        });
    }

    //starting Date Range filter
    $(document).on('focus',"#start_date_range", function(){
        $('.monthselect').addClass("form-control");
        $(this).daterangepicker({
            showDropdowns: true,
            drops: 'left',
            opens: 'center',
            applyClass: 'applyBtn btn btn-sm btn-success pro-list-date-filter',
            locale: {
                format: 'DD-MM-YYYY',
                cancelLabel: 'Clear',
            },
        });
        $('.monthselect').addClass("form-control");
        $(this).on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
            $(".left .daterangepicker_input [name='daterangepicker_start']").val("");
            $(".right .daterangepicker_input [name='daterangepicker_end']").val("");
        });
    });

    //Get Current date and pass to API function
    function getTodayDate() {
        userList = [];
        $("#start_date_range").daterangepicker({
            locale: {
            format: 'DD-MM-YYYY'
            },
        },); //by default set today date

        var today = new Date();
        var dd = today.getDate();
        var mm = today.getMonth() + 1;

        var yyyy = today.getFullYear();
        if (dd < 10) {
            dd = '0' + dd;
        }
        if (mm < 10) {
            mm = '0' + mm;
        }
        let todayDate = dd + '-' + mm + '-' + yyyy; //Get Today Date

        loadUserApisImages(todayDate, todayDate, userList); //call function to load images
        $('#clearUserFilter').hide();
    }

    //month and year dropdown list add class
    $('body').on('click', '#report-range', function() {
        $(".monthselect").addClass("form-control");
        $(".yearselect").addClass("form-control");
    });
    //End Date range filter

    $(document).on('click', '#applyUserFilter', function(){ /* On Click Apply button to load filer data time */
        userList = [];
        let start_range_val = $(".left .daterangepicker_input [name='daterangepicker_start']").val(); //start date range filter val
        let end_range_val = $(".right .daterangepicker_input [name='daterangepicker_end']").val(); //ending date range filter val
        let start_range = (start_range_val) ? (start_range_val) : '';
        let end_range = (end_range_val) ? (end_range_val) : '';
        userList = $('#userList').val();

        loadUserApisImages(start_range, end_range, userList); //call function to load images
        $('#clearUserFilter').show();
    });

    $(document).on('click', '#clearUserFilter', function(){ /* On Click Clear button to load datatable */
        $('.multiselect-filtering').multiselect("deselectAll", false).multiselect("refresh"); //clear multiselect dropdown val
        $('.multiselect-container li span').removeClass('checked');
        $('#clearUserFilter').hide();
        $('#userList').val('');
        getTodayDate();
    });

    //On click Clear button then fire event
    $('body').on('click', '.cancelBtn', function() {
        $("#start_date_range").daterangepicker({
            locale: {
            format: 'DD-MM-YYYY'
            },
        },); //by default set today date
    });


</script>