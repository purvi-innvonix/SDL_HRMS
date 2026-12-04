  <!-- Created By: Purvi Patel 
      Date: 09/05/2025 -->
  <!-- New TDS Module Design -->
  <?php
  $cnt_settings = array();
  $is_cnt_settings = FALSE;
  $is_success = false;
  
  $post_link = NULL;
  $put_link = NULL;
  $delete_link = NULL;
  $profile_link = NULL;
  $update_all_link = NULL;
  $is_add_tds = FALSE;
  $is_editable_tds = FALSE;
  $lock_tds_link = NULL;
  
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
    $update_all_link = base_url()."update_months/";
    $export_excel = $cnt["url"] . "export_excel/";
    $lock_tds_link = $cnt["url"] . "lock_tds/";
   
  }
  // $req_view_month = $output_data['month_year'];

  $year_list = $output_data['year_list'];
  $cnt_key = "cnt_16_10_2";
  $child = $cnt_child[$cnt_key];
 
  // For the update rights 
  if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
    $is_add_tds = TRUE;
  }

  // For checking salary credited or not and fetching last month and year
  $current_month1= date("F Y");
  $last_month= date('F Y', strtotime('-1 month', strtotime($current_month1)));
  $last_month_data= date('m', strtotime('-1 month', strtotime($current_month1)));
  $last_year_data=date('Y', strtotime('-1 month', strtotime($current_month1)));
  $get_salary_credit_data = get_salary_credited_data( $last_month_data, $last_year_data);

  $cnt_key = "cnt_16_10_3";
  $child = $cnt_child[$cnt_key];
  if ($this->auth->is_privileged($child["privilege_key"], $child["privilege_require"])) {
    $is_editable_tds = TRUE;
  }
  
  ?>
  
<style>
    .header-sticky .page-header,
    .header-sticky .page-header-content {
      height: auto;
      overflow: visible;
      width: 100%;
    }
    .header-sticky .page-title.tds-toolbar {
      display: grid;
      grid-template-columns: auto minmax(0, 1fr) auto;
      align-items: center;
      column-gap: 16px;
      width: 100%;
      height: auto;
      float: none;
      padding: 8px 0;
      overflow: visible;
    }
    .tds-toolbar .tds-page-heading {
      float: none;
      margin: 0;
      flex: 0 0 auto;
      white-space: nowrap;
      font-size: 18px;
    }
    .tds-toolbar-form {
      display: contents;
    }
    .tds-toolbar-center {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: nowrap;
      gap: 8px;
      min-width: 0;
    }
    .tds-field {
      display: flex;
      align-items: center;
      gap: 6px;
      flex: 0 1 auto;
      min-width: 0;
    }
    .tds-field > label {
      margin: 0;
      white-space: nowrap;
      font-weight: 500;
    }
    .tds-employee-field {
      width: 180px;
      min-width: 120px;
      flex: 0 1 180px;
    }
    .tds-employee-field .btn-group,
    .tds-employee-field .multiselect {
      width: 100% !important;
    }
    .tds-year-field {
      width: 130px;
      min-width: 110px;
      flex: 0 1 130px;
    }
    .tds-year-field .select2-container {
      width: 100% !important;
    }
    .tds-toolbar-actions,
    .tds-toolbar-end {
      display: flex;
      align-items: center;
      flex-wrap: nowrap;
      gap: 6px;
      flex: 0 0 auto;
    }
    .tds-toolbar-end {
      justify-self: end;
    }
    .tds-toolbar-actions .btn,
    .tds-toolbar-end .btn,
    .tds-toolbar-end .lock-btn-tds {
      flex: 0 0 auto;
      white-space: nowrap;
      margin: 0;
    }
    .tds-switches {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      flex: 0 0 auto;
    }
    .tds-switches .bootstrap-switch {
      margin: 0;
    }
    @media (max-width: 1366px) {
      .tds-field > label {
        font-size: 12px;
      }
      .tds-employee-field {
        width: 150px;
        min-width: 110px;
      }
      .tds-year-field {
        width: 118px;
        min-width: 100px;
      }
    } 
    table {
      width: 100%;
      border-collapse: separate;
    }
    th,td,tr{
      text-align: center;
      white-space: nowrap;
    }
    td{
      border-bottom: 1px solid #ddd;
    }
    .inner2{
      width:auto;
      padding:5px 0px 5px 0px;
    }
    .tdsreport .inner2,.tdsreport .inner3 ,.tdsreport .inner {
      /* max-width: 100%;   */
      /* overflow-x: auto ; */
      margin-left: 165px;
      margin-right:100px;
      border-right: 1px solid #eee; 
      border-left: 1px solid #afaeae;
    }

    .tdsreport table td {
      height: 45px;
    }

    .tdsreport table td.col1{
      display:flex;
      flex-direction:column;
      justify-content:center;
      align-items:flex-start;
    }
    .tdsreport table td.col1, .tdsreport table th.col1 {
      position: absolute;
      left: 0px;
      width: 165px;
    }
    .col1{
      text-align:start;
      padding-left:20px;
    }
    .tdsreport table td.year_total, .tdsreport table th.year_total {
      position: absolute;
      right: 0px;
      width: 100px;
            /* border-right: 1px solid #eee; */
    }
    .tdsreport {
      position: relative;
      border-bottom: 1px solid #afaeae;
    }
    .tdsreport table td, .tdsreport table th {
      width: 8.333333333%;
    }
    .col1{
      padding-left:15px;
    }
    .employee_name_div{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      justify-content:center;
      gap:10px !important;
   
    }
    #tdsreport_table{
      margin-bottom:0px;
    }
     
    .year_row{
      margin-left: 0px !important;
      margin-right: 0px !important;
      display: flex;
      align-items: center;
    }
    .tdsreport table td.year_total{
      height:45px;
      display:flex;
      align-items:center;
      justify-content:center;
    }
   
    .tdsreport::-webkit-scrollbar{
      display:none;
    }
    .tdsreport .inner::-webkit-scrollbar{
      display:none;
    }
    .tdsreport_scrollbar{
      /* overflow-y:auto !important;
      height:71svh; */
      margin-bottom: 5svh;
    }
    .tds_monthly_scrollbar .inner2,.inner3::-webkit-scrollbar{
      display:none;
    }
    .employee_name{
      width:150px;
      color:#000000;
      text-align:left;
    }
    .tds_employee{
      cursor:pointer;
    }
    .tds-edit-color{
      background-color:pink;
    }
    .tds_employee_label{
      margin-bottom:0px;
      color:#4e4a4d;
    }
    .static-footer-btn.sticky{
      padding:0px;
    }
    .allmonths_div {
      padding:10px;
    }
    .add-allmonths-data{
      padding:10px;
      color:red;
    }
    hr{
      margin:0px;
    }
    .popover{
      border-radius:6px;
      width:16%;
    }
    .popover-content{
      padding:0px;
    }
    .allmonths-notes{
      margin-bottom:10px;
      font-size:10px;
      color:#878484;
    }
    .popover.bottom, .popover.top {
      margin-top: 5px;
      margin-left: -39px;
    }
    .popover.bottom > .arrow , .popover.top > .arrow {
      margin-left: 30px;
    
    }
    .btn{
      /* padding:5px 12px; */
    }
    .overall-total-col1{
      display: flex;
      align-items: center;
      height: 50px;
    }
    .table_header{
      padding-top:7px;
      padding-bottom:5px;
    }
    .dataTables_filter input {
    width: 260px;
    }
    .page-header-default {
    padding-bottom: 12px;
    }
    .dataTables_filter {
      margin: 0px;   
    }
    .form-control-inputbox{
      padding:2px 4px;
      height: auto;
      text-align:center;
    }
    .tds_edit{
      padding:0px 5px;
      cursor:pointer;
      font-size:12px;
    }
    .overall-month-total,.year_total{
      font-size:12px;
    }
    .tds_edit.disabled {
      background-color:rgb(224, 224, 224);
      /*pointer-events: none; /* Prevent clicks */
      opacity: 0.7; /* Optional: make it look disabled */
      color:black;
      cursor:not-allowed;
    }
    .no-record{
      padding: 20px; 
      font-weight: bold;
    }
    #user_account_div{
      display:flex;
      justify-content:center;
      align-items:center;
      margin-bottom:0px;
    }
    .tds-block-filter{
      display:flex;
      align-items:center;
    }
    .tds-block-filter .checkbox-switch{
      display:flex;
      align-items:center;
      gap:8px;
      margin:0;
      padding:0;
    }
    label{
      margin-bottom:0px;
    }
  
    .header-sticky{
      position: sticky !important;
      top: 46px;
      z-index: 1002;
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
    }
    .tdsreport-column-header-sticky{
      position: sticky;
      top: calc(46px + var(--tds-filter-height, 110px));
      z-index: 1001;
      background-color: #fff;
    }
 
    #tdsreport_table_header thead th.col1,
    #tdsreport_table_header thead th.year_total{
      z-index: 2;
    }
    .tdsreport table td.col1{
      background-color: #fff;
      z-index: 1;
    }
    .padding_0{
      padding:0px !important;
    }
    .required{
        color: red;
    }
    
    

</style>
<?php $this->load->view("templates/flash_messages");?>

<div class="ajax-alert"></div>
<div class="header-sticky">
<div class="page-header page-header-default time-calendar d-flex flex-wrap">
    <div class="page-header-content w-[100%]">
        <div class="page-title tds-toolbar">
            <h3 class="tds-page-heading"><span class="text-semibold">Federal Tax Withholding</span></h3>
            <?php
              if (isset($output_data['user_stage']) && (string) $output_data['user_stage'] === '0') {
                $status_checked = '';
                $status_val = '0';
              } else {
                $status_checked = 'checked';
                $status_val = '1';
              }
              if (isset($output_data['user_suspend']) && (string) $output_data['user_suspend'] === '1') {
                $suspend_checked = '';
                $suspend_value = '1';
              } else {
                $suspend_checked = 'checked';
                $suspend_value = '0';
              }
            ?>
            <form action="<?php echo current_full_url(); ?>" class="tds-toolbar-form" id="view_form" method="get" accept-charset="utf-8">
              <div class="tds-toolbar-center">
              <div class="tds-field">
                <label for="tds_uacc_id">Search Employee:</label>
                <div class="tds-employee-field">
                  <select class="multiselect-filtering" multiple="multiple" name="tds_uacc_id[]" id="tds_uacc_id" data-parsley-errors-container="#user-error" data-parsley-required-message="Please select Employee Name" data-placeholder="Select Employee">
                  <?php
                    $get_user_active_short_list = isset($output_data['employee_list']) ? $output_data['employee_list'] : array();
                    if (isset($get_user_active_short_list) && !empty($get_user_active_short_list) && count($get_user_active_short_list) > 0) {
                      $user_group = isset($output_data['tds_uacc_id']) ? $output_data['tds_uacc_id'] : array();
                      $user_group_arr = is_array($user_group) ? $user_group : (empty($user_group) ? array() : explode(',', $user_group));
                      foreach ($get_user_active_short_list as $key => $value) {
                        echo "<option " . (in_array($value['uacc_id'], $user_group_arr) ? "selected='selected' " : "") . "value='" . $value['uacc_id'] . "'>" . strval($value['first_name'] . " " . $value['last_name']) . "</option>";
                      }
                    }
                  ?>
                  </select>
                  <?php echo form_error('leav_uacc_id'); ?>
                  <div id="user-error"></div>
                </div>
              </div>
              <div class="tds-field">
                <label for="quarter">Financial Year:</label>
                <div class="tds-year-field">
                  <select class="select2_group select form-control has-required" name="financialyear" id="quarter" data-placeholder="">
                    <?php
                      if (isset($year_list) && !empty($year_list)) {
                        foreach ($year_list as $val) {
                          $selected = '';
                          if (isset($_GET['financialyear']) && trim($_GET['financialyear']) == $val) {
                            $selected = "selected";
                          }
                          echo "<option " . $selected . " value='" . $val . "'>" . ucwords($val) . "</option>";
                        }
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="tds-toolbar-actions">
                <button type="submit" class="btn btn-primary view_financial_year">View</button>
                <button type="button" class="btn btn-danger clear_filters">Clear</button>
              </div>
              </div>
              <div class="tds-toolbar-end">
                <div class="tds-switches">
                  <input type="checkbox" id="user_status" class="switch" data-on-text="Active" data-off-text="Inactive" data-on-color="success" data-off-color="default" <?php echo $status_checked; ?> >
                  <input id="user_stage" type="hidden" value="<?php echo $status_val; ?>" name="user_stage">
                  <input type="checkbox" id="user_suspend_check" class="switch" data-on-text="Unblock" data-off-text="Block" data-on-color="success" data-off-color="default" <?php echo $suspend_checked; ?> >
                  <input id="user_suspend" type="hidden" value="<?php echo $suspend_value; ?>" name="user_suspend">
                </div>
                <?php if ($is_admin || $is_add_tds) { ?>
                  <button type="button" class="btn theme-bg-color btn-labeled export-btn-report">
                    <b><i class="icon-file-excel"></i></b> Export
                  </button>
                  <label class="btn label-success btn-labeled text-white lock-btn-tds" data-toggle="modal" data-target="#lock_tds_modal">
                    <b><i class="icon-file-locked2"></i></b> Lock TDS
                  </label>
                <?php } ?>
              </div>
            </form>
                
           
            
        </div>
    </div>
</div>
</div>

<div class="tdsreport-column-header-sticky">
<div class="tdsreport ">
    <div class="inner2">
        <table id="tdsreport_table_header" class="table_header">
            <thead>
              <tr>
                  <th class="col1">Employee Name</th>
                  <?php 
                    // Check if 'financialyear' is provided in the URL
                    if (isset($_GET['financialyear']) && !empty($_GET['financialyear'])) {
                        $selected_fyear = trim($_GET['financialyear']);
                    } else {
                        $current_month = date('n'); // 1–12
                        $current_year = date('Y');
                        if ($current_month >= 4) {
                            $start_year = $current_year;
                            $end_year = $current_year + 1;
                        } else {
                            $start_year = $current_year - 1;
                            $end_year = $current_year;
                        }
                        $selected_fyear = "$start_year - $end_year";
                    }

                    // Now split the financial year
                    $fyear_parts = explode("-", $selected_fyear);
                    $start_year = (int)trim($fyear_parts[0]);
                    $end_year = (int)trim($fyear_parts[1]);
                    
                    $month_labels = [];

                    // April to December of start year
                    for ($m = 4; $m <= 12; $m++) {
                        $month_labels[] = date('M-y', strtotime("$start_year-$m-01"));
                    }

                    // January to March of end year
                    for ($m = 1; $m <= 3; $m++) {
                        $month_labels[] = date('M-y', strtotime("$end_year-$m-01"));
                    }

                    // Output as table headers
                    foreach ($month_labels as $label) {
                        echo "<th>$label</th>";
                    }
                  ?>
                  <th class="year_total">Yearly Total</th>
              </tr>
            </thead>
        </table>
    </div>
</div>
</div>
<?php if (isset($output_data, $output_data["view_data"]) && !empty($output_data["view_data"])): 
 
  ?>
  <div class="tdsreport tdsreport_scrollbar">
    <div class="tdsreport_data inner">
     <table id="tdsreport_table">
      <?php foreach ($output_data["view_data"] as $value): ?>
        
        <tr class="tds-tr" data-id="<?php echo htmlspecialchars($value['uacc_id']); ?>">
          <td class="col1">
            <div class="employee_name">
              <?php echo htmlspecialchars($value['first_name'] . ' ' . $value['last_name']); ?>
            </div>
   
            <div class="employee_name_div">
              <?php if($is_add_tds || $is_editable_tds){ ?>
              <label for="tds_employee" class="tds_employee_label">TDS for all months</label>
             
              <div id="tds_employee" class="tds_employee" name="tds_employee" data-id="<?php echo $value['uacc_id']; ?>"
                data-container="body" data-toggle="popover" data-placement="bottom"
                data-content='
                  <div class="tds_popup">
                    <div class="allmonths_div">
                      TDS Amount
                      <button type="button" class="close close-popover" aria-label="Close"><i class="icon-cross3"></i></button>
                    </div>
                    <hr>
                    <div class="add-allmonths-data">
                      <label>Enter TDS for all months:</label>
                      <input type="text" id="allmonths-data" class="form-control form-control-sm allmonths-data" placeholder="Enter TDS amount" value="">
                      <div class="allmonths-notes">Enter TDS amount would be applied for all remaining months in FY</div>
                      <button class="btn btn-success" id="allmonths-save">Save</button>
                    </div>
                  </div>'>
                <img src="<?php echo base_url() . "assets/images/CopyForAll.svg"; ?>" />
              </div>
              <?php } ?>
            </div>
          </td>
          <?php
          foreach ($value['monthly_data'] as $data) {
            foreach ($data as $user) {
          
              $locked   = $user['is_locked'] ? 'true' : 'false';
              $editable = $user['is_editable'] ? 'true' : 'false';

              if ($is_admin) {
                  // Admin ignores lock
                  $class    = $user['is_editable'] ? 'tds_edit' : 'tds_edit disabled';
                  $editable = $user['is_editable'] ? 'true' : 'false';
              } else {
                  // Non-admin must be editable when TDS not locked
                  if ($user['is_editable'] && !$user['is_locked']) {
                      $class    = 'tds_edit';
                  } else {
                      $class   = 'tds_edit disabled';
                  }
              }

              $is_updated = isset($user['is_updated']) ? $user['is_updated'] : 0;


              echo '<td class="' . $class . '" data-id="' . $user['id'] . '" data-editable="' . $editable . '" data-isupdated="' . $is_updated . '" data-locked="' . $locked . '">'
                  . sprintf('%.2f', $user['tds_amount']) .
                  '</td>';

            }
          }
          ?>
          <td class="year_total">
          </td>
        </tr>
      <?php endforeach; ?>
     </table>
    </div>
  </div>
  <?php else: ?>
  <div class="tdsreport tdsreport_scrollbar">
    <div class="tdsreport_data inner">
      <div class="no-record text-center" >
        No record found
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="static-footer-btn sticky">
    <div class="tdsreport tds_monthly_scrollbar">
      <div class="inner3">
          <table id="overall_tdsreport_table">
              <thead>
                <tr class="totals-row">
                    <th class="col1 overall-total-col1">Overall Monthly Total</th>
                    <?php
                                // Loop through all 12 months
                                for ($m = 1; $m <= 12; $m++) {
                                    echo '<td class="overall-month-total"></td>';
                                }
                                ?>

                    <td class="year_total overall-month-total"> </td>
                    </tr>
              </thead>
          </table>
      </div>
    </div>
</div>

<!-- Lock TDS modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="lock_tds_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Lock TDS</h4>
            </div>
            <div class="modal-body">
                <form  action="<?php echo $lock_tds_link; ?>" class="form-horizontal" id="lock_tds_form" method="post" accept-charset="utf-8">
                    
                    <div class="col-md-12">
                            <div class="form-group">
                                <label for="month">Select Month to Lock TDS : <span class="required">*</span></label>
                                <?php if($get_salary_credit_data){ ?>       
                                    <select class="select2_group select form-control month has-required" name="month" id="month" > 
                                    <option value="">---Select month---</option>    
                                    <option value="<?=$current_month1?>"><?php echo $current_month1; ?></option>                         
                                    </select>
                                    <div id="err_conta_month"></div>

                                <?php    }  else{ ?>
                                    <select class="select2_group select form-control month has-required" name="month" id="month" > 
                                    <option value="">---Select month---</option> 
                                 <?php 
                                    // Put months in an array
                                    $months = [
                                        $current_month1,
                                        $last_month
                                    ];
                                   
                                    // Loop through and print
                                    foreach ($months as $m) {
                                        echo '<option value="'.$m.'">'.$m.'</option>';
                                    }
                                    ?>      
                                  <!-- <option value="<?=$current_month1?>"><?php echo $current_month1; ?></option> 
                                 <option value="<?=$last_month?>"><?php echo $last_month; ?></option>                             --> -->
                                    </select>                         
                                    <div id="err_conta_month"></div>

                                <?php    } ?>
                            </div>                            
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary confirm" >Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
       
<script src="<?php echo base_url() . "assets/js/datepicker/bootstrap-datetimepicker.min.js"; ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/styling/switch.min.js'; ?>"></script>

<script>

    function updateTdsStickyOffset() {
      var filterHeight = $('.header-sticky').outerHeight() || 0;
      document.documentElement.style.setProperty('--tds-filter-height', filterHeight + 'px');
    }

    $(document).ready(function () {
      var is_admin = '<?= $is_admin; ?>';
      yearlyTotal();
      updateTdsStickyOffset();

      $(window).on('resize', updateTdsStickyOffset);

      setTimeout(function() {
          $('#tds_uacc_id').multiselect('setOptions', {
              numberDisplayed: 0,
              includeSelectAllOption: true,
              selectAllText: 'Select all',
              onSelectAll: function() {
                  if ($.fn.uniform) {
                      $.uniform.update();
                  }
              }
          });
          $('#tds_uacc_id').multiselect('rebuild');
          
          // Re-apply uniform styling to the newly built checkboxes to restore padding/styles
          if ($.fn.uniform) {
              $('#tds_uacc_id').next('.btn-group').find('.multiselect-container input').uniform({ radioClass: 'choice' });
          }
          updateTdsStickyOffset();
      }, 500);

      $('#tds_uacc_id').on('change', function() {
          setTimeout(updateTdsStickyOffset, 100);
      });

      var is_add_tds = '<?= $is_add_tds; ?>';
      var is_editable_tds = '<?= $is_editable_tds; ?>';
      $('body').addClass('sidebar-xs');

      // horizontal scrollbar
      $(".inner,.inner2,.inner3").scroll(function(){
                $(".inner2,.inner,.inner3")
                    .scrollLeft($(this).scrollLeft());
      });

      // tooltip popover for checkbox
      $(function () {
        $('body').popover({
          selector: '[data-toggle="popover"]',
          trigger: 'click',
          container: 'body',
          html: true,
          animation: false,
          placement: function (context, source) {
          // Get position of the popover trigger
          var position = $(source).offset();
          var popoverHeight = 200; // Approximate height of popover
          var scrollTop = $(window).scrollTop();
          var windowHeight = $(window).height();

          // Check if there's enough space below
          if ((position.top - scrollTop + $(source).outerHeight() + popoverHeight) > windowHeight) {
            return 'top';
          } else {
            return 'bottom';
          }
        }
        });

        // Close popover on custom close button
        $(document).on('click', '.close-popover', function () {
          $('[data-toggle="popover"]').popover('hide');
        });
      });

      // Track and control popover toggle
      $(document).on('click', '[data-toggle="popover"]', function (e) {
        const $this = $(this);

        // If this is already open, let it toggle normally and reset
        if (lastPopoverBtn && lastPopoverBtn[0] === $this[0]) {
          lastPopoverBtn = null;
          return;
        }

        // Hide previous if different
        if (lastPopoverBtn && lastPopoverBtn[0] !== $this[0]) {
          lastPopoverBtn.popover('hide');
        }

        // Set the new active popover button
        lastPopoverBtn = $this;
      });

      
      // Hide popover when clicking outside
      $(document).on('click', function (e) {
        // If a popover is open and the click is outside both the popover and the trigger
        if (
          lastPopoverBtn &&
          !lastPopoverBtn.is(e.target) &&
          lastPopoverBtn.has(e.target).length === 0 &&
          $('.popover').has(e.target).length === 0
        ) {
          lastPopoverBtn.popover('hide');
          lastPopoverBtn = null;
        }
      });
            
      let lastPopoverBtn = null;

      // Track the last clicked popover trigger
      $(document).on('click', '.tds_employee', function () {
          lastPopoverBtn = $(this); // Save the clicked button
          $(".allmonths-data").bind("keypress", function (e) {   
            var regex = new RegExp("^[0-9.]+$");
            var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
            if (!regex.test(key) ) {
                  event.preventDefault();  
                  return false;
            }
          });
      });

      // On Save button click inside the popover
      $(document).on('click', '#allmonths-save', function (e) {
          var inputVal = $('.allmonths-data').val();
          if (!inputVal){
            e.preventDefault();

          }else{
            var roundedVal = parseFloat(inputVal).toFixed(2);

            if (!lastPopoverBtn) return;

            var $popover = $(this).closest('.popover');
            var relatedDiv = $('[data-toggle="popover"][aria-describedby="' + $popover.attr('id') + '"]');
            var $tableRow = relatedDiv.closest('.tds-tr');
            var editableData = [];
            var all_update = true;

            // Loop through all .tds_edit td in that row
            $tableRow.find('.tds_edit').each(function () {
                var cell = $(this);
                var cellData = {
                    data_id: cell.data('id'),              // gets data-id
                    editable: cell.data('editable'), 
                    locked: cell.data('locked'),
                    value: $.trim(cell.text())             // gets inner text (trimmed)
                };

                // Push data to array
                editableData.push(cellData);

                if(is_admin){
                    // Admin specific logic
                }else{
                if (cellData.locked === true || cellData.locked === 'true') {
                        return true; // continue loop
                }}
                // Check if the value is not empty and not equal to 0 or 0.00
                if (cellData.value !== '' && parseFloat(cellData.value) !== 0 && is_editable_tds == false) {
                  show_stack('error','You can add  only TDS amounts for all months , existing amounts cannot be edited.');     
                  setTimeout(function(){
                    $('.bg-danger').hide();
                  }, 2000);     
                  all_update = false;
                }

                
            });

            if(all_update == false){
              return;
            }
            
            // Get the correct row using the last clicked button
            let $row = lastPopoverBtn.closest("tr");
            
            let rowId = $row.data("id");
            var YearVal = $('#quarter').val(); 
        
            var parts = YearVal.split('-');

            var startYear = parseInt(parts[0].trim());
            var endYear = parseInt(parts[1].trim());
            // Update all tds_edit columns (12 months)
            $.ajax({
                  url: '<?= $put_link ?>',
                  method: 'POST',
                  data: {
                      tds_startyear_id: startYear,
                      tds_endyear_id: endYear,
                      uacc_id: rowId,
                      tds_amount: roundedVal,
                      editableData : editableData
                  },
                  beforeSend: function () {
                    $(this).attr('disabled', 'disabled');
                    waitingDialog.show('Please Wait...');
                  },
                  success: function (returnData) {   
                    waitingDialog.hide();               
                    if (typeof returnData != "undefined")
                    {
                        if (returnData.is_success)
                        {
                          // Update all editable cells with the rounded value
                          $tableRow.find('.tds_edit').each(function () {
                            let $cell = $(this);
                            let isEditable = $cell.data('editable');
                            let isLocked = $cell.data('locked');

                            if (is_admin) {
                              // Admin can override locked, but not salary credited
                              if (isEditable === true || isEditable === 'true') {
                                $cell.text(roundedVal);
                              }
                            } else {
                              // Normal user: editable + not locked only
                              if ((isEditable === true || isEditable === 'true') && !(isLocked === true || isLocked === 'true')) {
                                $cell.text(roundedVal);
                              }
                            }
                          });

                          yearlyTotal();
                          setTimeout(function(){
                              show_stack('success',returnData.message);
                          }, 500);
                          setTimeout(function(){
                                    $('.bg-success').hide();
                          }, 2000);
                        } else {
                          show_stack('error',returnData.message);
                        }                       
                  } else {
                        show_stack('error','Server encounter an error');
                        setTimeout(() => {
                          location.reload();
                        }, 2000);
                    }
                  },
                   error: function (xhr, ajaxOptions, thrownError) {
                        show_stack('error','Server encounter an error');
                  },
            });
            
            // Hide the popover
            lastPopoverBtn.popover('hide');
          }
      });
     

      if(is_add_tds==true || is_editable_tds==true){
        // Prevent from entering alphabets
        $(".tds_edit").bind("keypress", function (e) {   
              var regex = new RegExp("^[0-9.]+$");
              var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
              if (!regex.test(key) ) {
                  event.preventDefault();  
                  return false;
              }
        });

        // Edit specific month TDS 
        $('.tds_edit').on('click', function() {
          var isUpdated = parseInt($(this).data('isupdated')) || 0;

          
          

          if ($(this).data('editable') === false && $(this).hasClass('disabled')) {
              // amount of this month is not editable
              show_stack('error','You can not edit the amount of this month as the salary has been credited.');     
              setTimeout(function(){
                $('.bg-danger').hide();
              }, 2000);     
              return; 
          }
          if($(this).data('locked')===true && $(this).hasClass('disabled')) {
            show_stack('error','You can not edit the amount of this month as the TDS has been locked.');
            setTimeout(function(){
                $('.bg-danger').hide();
            }, 2000);     
            return; 
          }


          var dataId = $(this).data('id');
          var parent_dataId = $(this).closest('tr').data('id');

          if ($(this).find('input').length > 0) return; // Already editing

          var cell = $(this);
          var currentText = cell.text().trim();

          if(is_add_tds==true && is_editable_tds==false && currentText > 0){
            // If only add TDS is allowed, do not allow editing existing amounts
            show_stack('error','You can only add TDS for this month, not edit existing amounts.');
            setTimeout(function(){
              $('.bg-danger').hide();
            }, 2000);
            return;
          } 
          var input = $('<input type="text" class="form-control form-control-sm form-control-inputbox">').val(currentText);
          cell.html(input);
          input.focus();
          if (currentText > 0 ) {
              
              $(this).data('isupdated', 1).attr('data-isupdated', 1);
              var isUpdated = 1;

          }

          input.on('blur', function() {
              var newText = $(this).val().trim();
              
              var roundedText = parseFloat(newText).toFixed(2);
              if (isNaN(roundedText)) {
                  roundedText = '0.00';
              }
              if (roundedText == currentText) {
                  cell.text(roundedText);
                  yearlyTotal();
              }else{
                  if (isUpdated >= 1 && roundedText >= 0) {
                    swal({
                        title: "This month's TDS amount has been already updated.\nAre you sure want to update it again?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#28a745",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No",
                        closeOnConfirm: true
                    }, function(isConfirm) {
                        if (isConfirm) {
                            // Continue with value processing

                            var YearVal = $('#quarter').val();
                            var parts = YearVal.split('-');
                            var startYear = parseInt(parts[0].trim());
                            var endYear = parseInt(parts[1].trim());

                            var inputRef = input;

                                $.ajax({
                                    url: '<?= $put_link ?>',
                                    method: 'POST',
                                    dataType: 'json',
                                    data: {
                                        editid: dataId,
                                        uacc_id: parent_dataId,
                                        tds_amount: roundedText,
                                    },
                                    beforeSend: function () {
                                        inputRef.attr('disabled', 'disabled');
                                        waitingDialog.show('Please Wait...');
                                    },
                                    success: function (returnData) { 
                                        waitingDialog.hide();                  
                                        if (typeof returnData != "undefined") {
                                            if (returnData.is_success) {
                                                cell.text(roundedText);
                                                yearlyTotal();
                                                show_stack('success', returnData.message);
                                                
                                                setTimeout(function(){
                                                    $('.bg-success').hide();
                                                }, 2000);

                                            } else {
                                                show_stack('error', returnData.message);
                                                setTimeout(function(){
                                                    $('.bg-success').hide();
                                                    location.reload();
                                                }, 2000);
                                            }
                                        } else {
                                            show_stack('error', 'Server encountered an error');
                                        }
                                    },
                                    error: function (xhr, ajaxOptions, thrownError) {
                                        show_stack('error','Server encountered an error');
                                        setTimeout(() => {
                                            location.reload();
                                        }, 2000);
                                    }
                                });
                            } else {
                            // Revert on cancel
                            input.val(currentText);
                            input.focus();
                            cell.text(currentText);
                            return false;
                        }
                    });
                  } else {
                  
                    var YearVal = $('#quarter').val(); 
                    var parts = YearVal.split('-');
                    var startYear = parseInt(parts[0].trim());
                    var endYear = parseInt(parts[1].trim());

                    var inputRef = input;
                    $.ajax({
                            url: '<?= $put_link ?>',
                            method: 'POST',
                            dataType: 'json',
                            data: {
                                editid: dataId,
                                uacc_id: parent_dataId,
                                tds_amount: roundedText,
                            },
                            beforeSend: function () {
                                inputRef.attr('disabled', 'disabled');
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (returnData) { 
                                waitingDialog.hide();                  
                                if (typeof returnData != "undefined") {
                                    if (returnData.is_success) {
                                        cell.text(roundedText);
                                        yearlyTotal();
                                        show_stack('success', returnData.message);
                                        setTimeout(function(){
                                            $('.bg-success').hide();
                                        }, 2000);
                                    } else {
                                        show_stack('warning', returnData.message);
                                    }
                                } else {
                                    show_stack('error', 'Server encountered an error');
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                                show_stack('error','Server encountered an error');
                                setTimeout(() => {
                                    location.reload();
                                }, 2000);
                            }
                    });
                  }
            }

          });

          input.on('keypress', function(e) {
            if (e.which === 13) {
                $(this).blur(); // Trigger blur to save
            }                
          });           
        });
      }
      
      $('.clear_filters').on('click', function(e) {
          e.preventDefault();
          window.location.href = '<?= base_url(uri_string()); ?>';
      });

      $("#user_status").bootstrapSwitch({
        onSwitchChange: function(e, state) {
          $('#user_stage').val(state ? '1' : '0');
          $('#view_form').submit();
        }
      });

      $("#user_suspend_check").bootstrapSwitch({
        onSwitchChange: function(e, state) {
          $('#user_suspend').val(state ? '0' : '1');
          $('#view_form').submit();
        }
      });

      $(document).on('click', '.export-btn-report', function () {
        var year = $('#quarter').val();
        var uacc_id = $('#tds_uacc_id').val()? $('#tds_uacc_id').val() : 0;
        var user_stage = $('#user_stage').val();
        var user_suspend = $('#user_suspend').val();
        var link = "<?php echo $export_excel; ?>";
        var export_link = link + "?uacc_id=" + uacc_id + "&financialyear=" + encodeURIComponent(year);
        export_link += "&user_stage=" + encodeURIComponent(user_stage);
        export_link += "&user_suspend=" + encodeURIComponent(user_suspend);
        location.href = export_link;
        return false;
      });



      
    });
      
    function yearlyTotal() {
        // --- ROW TOTALS ---
        $('#tdsreport_table tr').each(function () {
          let sum = 0;
          
          // Exclude 'year_total' and 'col1' columns
          $(this).find('td').not('.year_total, .col1').each(function () {
            let value = parseFloat($(this).text()) || 0;
            sum += value;
          });

          // Place the sum in the row's 'year_total' column
          if(sum > 0){
            $(this).find('.year_total').text(sum.toFixed(2));
          }else{
            sum = 0;
            $(this).find('.year_total').text(sum.toFixed(2));
          }


        });

        // --- COLUMN TOTALS ---
        let numCols = $('#tdsreport_table tr:first td').length;
        let totals = new Array(numCols).fill(0);

        // Sum all columns in main table
        $('#tdsreport_table tr:not(.col1)').each(function () {
          $(this).find('td').each(function (index) {
            if(index>=1){
                  let value = parseFloat($(this).text()) || 0;
                  totals[index-1] += value;
                
            }
          });
        });

        // Set column totals into another table (tds_total_table)
        $('#overall_tdsreport_table tr td.overall-month-total').each(function (index) {
          const total = totals[index];
          if (typeof total !== 'undefined' && total > 0) {
            $(this).text(total.toFixed(2));
          } else {
            
            $(this).text('0.00'); // leave cell empty
          }
        });
    }

    // Lock TDS
    $(document).on('click','#lock_tds_modal .confirm',function(){
      var selected_month = $('#month').find(':selected').val();
      var month_only = selected_month.split(" ")[0]; 
      let month_digit = getMonthDigit(month_only);
      var year_only = selected_month.split(" ")[1];
  
      if(!selected_month){
        $('#err_conta_month').html('<label id="month_needed_error" class="validation-error-label" style="color:red;">please select month</label>');
        currentIndex_valid = false;
      }else{
        $('#err_conta_month').empty();
        currentIndex_valid = true;
      }
      if(currentIndex_valid){
       swal({
            title: "<span style='font-size:17px;'>Once the TDS for " + month_only + "-"  + year_only + " is locked, no further modifications or deletions will be allowed.</span>",
            text: "<span style='font-size:18px;'>Are you sure you want to proceed?</span>",
            html: true,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Lock it!",
            cancelButtonText: "Cancel",
            closeOnConfirm: true     
            },function(isConfirm) {
                $('#lock_tds_modal').modal('hide');
                if (isConfirm) {

                                $.ajax({
                                    url: '<?= $lock_tds_link ?>',
                                    method: 'POST',
                                    dataType: 'json',
                                    data: {
                                        year: year_only,
                                        month: month_digit
                                    },
                                    beforeSend: function () {
                                        waitingDialog.show('Please Wait...');
                                    },
                                    success: function (returnData) { 
                                        waitingDialog.hide();                  
                                        if (typeof returnData != "undefined") {
                                            if (returnData.is_success) {
                                                show_stack('success', returnData.message);
                                                setTimeout(function(){
                                                    $('.bg-success').hide();
                                                }, 2000);

                                            } else {
                                                show_stack('error', returnData.message);
                                                setTimeout(function(){
                                                    $('.bg-danger').hide();
                                                }, 2000);
                                            }
                                            setTimeout(() => {
                                              location.reload();
                                            }, 2000);
                                            
                                        } else {
                                            show_stack('error', 'Server encountered an error');
                                            setTimeout(() => {
                                              location.reload();
                                            }, 2000);
                                        }
                                    },
                                    error: function (xhr, ajaxOptions, thrownError) {
                                        show_stack('error','Server encountered an error');
                                      
                                    }
                                });
                  
                } else {
                    return false;
                }
       });
    
      }
    });
function getMonthDigit(monthName) {
  let formatter = new Intl.DateTimeFormat("en", { month: "long" });

  for (let m = 0; m < 12; m++) {
    let name = formatter.format(new Date(2000, m, 1));
    if (name.toLowerCase() === monthName.toLowerCase()) {
      return (m + 1).toString().padStart(2, "0"); // always 2 digits
    }
  }

  return null; // if not found
}


    //Reset Values When Close the Lock TDS Modal
    $('#lock_tds_modal').on('hidden.bs.modal', function () {
         
            $('#lock_tds_modal #err_conta_month').empty().html('');
            $('#lock_tds_modal #err_conta').empty().html('');
            $('#lock_tds_modal #month').val('').change();
    });
     
    //
    $('#lock_tds_modal').on('shown.bs.modal', function () {
        $('#month').select2({
            dropdownParent: $('#lock_tds_modal'),
            placeholder: "---Select Month---",
            allowClear: true,
            minimumResultsForSearch: Infinity
        });
    });

    
</script>