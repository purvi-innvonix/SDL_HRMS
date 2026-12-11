<?php
/* Rows and pager of the Federal Tax listing; also returned alone for AJAX page changes. */
$is_admin = $this->auth->is_admin();
$cnt_child = $output_data["cnt_settings"]["cnt_child"];
$is_add_tds = (bool) $this->auth->is_privileged($cnt_child["cnt_16_10_2"]["privilege_key"], $cnt_child["cnt_16_10_2"]["privilege_require"]);
$is_editable_tds = (bool) $this->auth->is_privileged($cnt_child["cnt_16_10_3"]["privilege_key"], $cnt_child["cnt_16_10_3"]["privilege_require"]);

// April..March of all filtered employees, then the yearly total.
$totals = array_values($output_data["month_totals"]);
$totals[] = array_sum($totals);
?>
<div class="tds-list-data" data-totals="<?php echo htmlspecialchars(json_encode($totals)); ?>">
<?php if (!empty($output_data["view_data"])): ?>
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

<?php echo listing_pagination($output_data["total_records"], $output_data["offset"]); ?>
</div>
