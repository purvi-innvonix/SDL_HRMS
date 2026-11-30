<style>
    .form-group-row{
       display:flex;
       flex-direction:column;
       /* width:100%; */
    }
    .form-group{
        display:flex;
        margin-bottom: 3px !important;
    }
    .second-section{
        justify-content:start;
    }
    .panel-body{
        padding: 0px 15px 0px 15px; 
    }
    textarea.form-control {
    /* height:auto; */
    }
    #charCount{
        position : absolute;
        right: 10px;
    }
    .form-horizontal .control-label {
        padding-bottom: 2px;
    }
    /* .form-remarks{
        position: absolute;
        right: 0px;
    } */
    .form-group-button{
        display:flex;
        align-items:flex-end;
        justify-content:end;
        gap:5px;
        right:10px;
    }
    .btn-css{
        padding:6px 7px !important;
    }
    .panel{
        border-bottom:1px solid #ddd;
        /* padding-bottom: 5px; */
    }
    .form-btns{
        display: flex;
        justify-content: end;
        padding-top: 0.5rem;
        gap: 1rem;
        top:40%;
        right:10px;
    }
   
    .form-horizontal .form-group {
        margin-left: -10px !important;
        margin-right: -10px !important;
    }
    .add-row {
        font-size: 25px;
        color: #4CAF50;
    }
    .add-row , .remove-row{
        cursor: pointer;
    }
    .remove-row{
        font-size: 25px;
        color: #C3312D;
    }
    .editing-row {
        background-color: #fff3cd !important; /* Light yellow */
    }
    .file-name{
        width:30%;
        margin-bottom:0px;
    }
    .file-name-div{
        display:flex;
        justify-content: center;
        align-items: center;
        width: 100%;
    }
    .vendor-name{
        display: flex;
        align-items: center;
    }
    .vendor-name-label{
        margin-bottom:2px;
        margin-right:5px;
    }
    .vendor-name-div{
        width:50%;
    }
    #payment-sheet-list-tbl td:nth-child(5),
    #payment-sheet-list-tbl th:nth-child(5) {
        text-align: right;
    }
    #payment-sheet-list-tbl td:nth-child(6),
    #payment-sheet-list-tbl th:nth-child(6) {
        text-align: center;
    }
    #payment-sheet-list-tbl td:nth-child(1),
    #payment-sheet-list-tbl th:nth-child(1) {
        text-align: center;
    }
    .page-title small::before {
        content: none;
        margin-right: 0;
    }
    .page-title small {
        margin-left: 74px;
        display: inline-block;
    }
    .custom-help-block {
        color: #999999;
        font-size: 12px;
        margin-top: 2px;
        margin-bottom: 0px;
    }
    .file-name-div ~ .validation-error-label {
        margin-left: 47px;
    }
    .masked {
        -webkit-text-security: disc;
        text-security: disc;
    }
    .filename-lbl{
        position: absolute;
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }
    .fixed-remarks {
        max-width: 200px;            /* Fixed width */
        white-space: nowrap;         /* Prevent wrapping */
        overflow: hidden;            /* Hide overflow */
        text-overflow: ellipsis;     /* Show ... */
        cursor: pointer;             /* Show pointer cursor on hover */
    }

    #payment-sheet-list-tbl thead
    {
        position: sticky;
        top: 0;
        z-index: 1;
        background: white;

    }
    #payment-sheet-list-tbl tfoot
    {
        position: sticky;
        bottom: 0;
        z-index: 1;
        background: white;
    }
   
    .datatable-scroll {
            width: 100%;
            overflow-x: scroll;
            scrollbar-width: none;
            height: 84vh;
    }
    
  
   
</style>
<?php
$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
$org_bank_details = NULL;
$disabled_field = '';
$readonly_field = '';
$dis_readonly_field = '';
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
}
if (isset($output_data["update_data"]) && !empty($output_data["update_data"])) {
    $update_data = $output_data["update_data"];
    $is_update = TRUE;
    $generate_excel_sheet_link = base_url() . 'administrative/Excel_payment_sheet/put/' . $update_data["full_batch_slug"];
  }else{
    $generate_excel_sheet_link = base_url() . 'administrative/Excel_payment_sheet/generate_excel_sheet';
  }

$s3_URL_get = $this->s3_url = "https://".$this->bucket_name.".s3.".$this->region.".amazonaws.com/";
$org_bank_details = get_organization_detail();
$post_link = base_url() . 'administrative/Excel_payment_sheet/post';
$download_excel_sheet_link = base_url() . 'administrative/Excel_payment_sheet/get_aws_file';
$disabled_field = 'disabled="disabled"';
$readonly_field = 'readonly="readonly"';
$dis_readonly_field = 'disabled="disabled" readonly="readonly"';
$redirect_link = base_url() . 'administrative/Excel_payment_sheet';
$vendorList = getVendorDetails();
$getVendorDetails = base_url() . 'vendor/get_vendor_detail';

?>
<div class="ajax-alert"></div>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title row" style="align-items: center;">
            <div class="col-md-2">
                <h3><span class="text-semibold">Add Payment Sheet</span></h3>
            </div>
            <div class="col-md-3 filename-container">
                <?php
                // $field_value = NULL;
                // $temp_value = set_value('file_name');
                // if (isset($temp_value) && !empty($temp_value)) {
                //     $field_value = $temp_value;
                // } else {
                //     $field_value = ($is_update ? $update_data['s3_bucket_path'] : NULL);
                // }
                ?>
                <div class="file-name-div">
                    <label class="control-label file-name" for="file_name" >File Name <span class="require-sym">*</span></label>
                    <input type="text" name="file_name" id="file_name" class="form-control" required>
                </div>
                <small class="custom-help-block">Note: Only _ and - are allowed in file name</small>
                <?php echo form_error('file_name'); ?>
            </div>
           
            <div class="col-md-6 vendor-name">
                <label class="control-label vendor-name-label" for="vendor_name"> Name :</label>
                <div class="vendor-name-div">
                    <select name="vendor_name" id="vendor_name" class="form-control">
                        <option value="">Select Company Name</option>
                        <?php foreach ($vendorList as $vendor): ?>
                        <option value="<?php echo $vendor->id; ?>" data-firstname="<?php echo $vendor->first_name; ?>" 
                            data-lastname="<?php echo $vendor->last_name; ?>" <?php echo ($field_value == $vendor->id) ? 'selected' : ''; ?>>
                            <?php echo $vendor->company_name ;  ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="heading-elements col-md-2">
                <div class="heading-btn-group">
                    <!-- <a href="<?php echo base_url() . 'administrative/Excel_payment_sheet'; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-arrow-left15"></i></b>Back</a> -->
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("templates/flash_messages");?>
<div class="panel mt-5">
    <div class="panel-body">
        <div class="form-content">
            <form id="payment_sheet_form" class="form-horizontal" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <!-- File Name -->
                  
                    <!-- Debit A/C and Payment Type -->
                    <!-- <div class="form-group-row col-md-2">
                        <label class="control-label " for="debit_ac">Debit A/C<span class="require-sym">*</span></label>
                        <div class="">
                            <input type="text" name="debit_ac" id="debit_ac" class="form-control" value="<?php echo $org_bank_details->organization_account_number; ?>" <?php echo $readonly_field; ?> required>
                        </div>
                    </div>
                    <div class="form-group-row col-md-2">
                        <label class="control-label  second-section" for="payment_type">Payment Type<span class="require-sym">*</span></label>
                        <div class="">
                            <input type="text" name="payment_type" id="payment_type" class="form-control" value="N" <?php echo $readonly_field; ?> required>
                        </div>
                    </div>  -->
                        <!-- Beneficiary Name -->
                    <div class="form-group-row col-md-2">
                        <?php
                            // $field_value = NULL;
                            // $temp_value = set_value('beneficiary_name');
                            // if (isset($temp_value) && !empty($temp_value)) {
                            // $field_value = $temp_value;
                            // } else {
                            // $field_value = ($is_update ? $update_data['beneficiary_name'] : NULL);
                            // }
                        ?>
                        <label class="control-label " for="beneficiary_name">Beneficiary Name<span class="require-sym">*</span></label>
                        <div class="">
                            <input type="text" name="beneficiary_name" id="beneficiary_name" class="form-control" required>
                            <?php echo form_error('beneficiary_name'); ?>
                        </div>
                    </div>
                    <input type="hidden" name = "vendor_id" id = "vendor_id">
                    <input type="hidden" name = "contact_name" id = "contact_name">
                    <input type="hidden" name = "company_name" id = "company_name">
                    <!-- Beneficiary A/c No. -->
                    <div class="form-group-row col-md-2">
                        <?php
                        // $field_value = NULL;
                        // $temp_value = set_value('beneficiary_ac_number');
                        // if (isset($temp_value) && !empty($temp_value)) {
                        // $field_value = $temp_value;
                        // } else {
                        // $field_value = ($is_update ? $update_data['beneficiary_account_number'] : NULL);
                        // }
                        ?>
                        <label class="control-label" for="beneficiary_ac_number">Beneficiary A/c No.<span class="require-sym">*</span></label>
                        <div class="beni-ac-no pass-input-cls">
                            <div class="beneficiary-ac-field input-group">
                                <input type="text" name="beneficiary_ac_number" autocomplete="off" id="beneficiary_ac_number" class="form-control cre-pass" required>
                                <span class="input-group-btn benefeciary-ac-span">
                                    <button class="btn btn-default reveal" type="button" id="password_toggle">
                                        <i class="glyphicon glyphicon-eye-close" title="View account number"></i>
                                    </button>
                                </span>
                            </div>
                            <?php echo form_error('beneficiary_ac_number'); ?>
                        </div>
                    </div>
                    <!-- Confirm A/c No. -->
                    <div class="form-group-row col-md-2">
                        <label class="control-label " for="confirm_ac_no">Confirm A/c No.<span class="require-sym">*</span></label>
                        <div class="">
                            <input type="text" name="confirm_ac_no" id="confirm_ac_no" class="form-control" required>
                            <?php echo form_error('confirm_ac_no'); ?>
                        </div>
                    </div>   
                    <!-- IFSC Code  -->
                    <div class="form-group-row col-md-2">
                            <?php
                            // $field_value = NULL;
                            // $temp_value = set_value('ifsc_code');
                            // if (isset($temp_value) && !empty($temp_value)) {
                            // $field_value = $temp_value;
                            // } else {
                            // $field_value = ($is_update ? $update_data['ifsc_code'] : NULL);
                            // }
                            ?>
                            <label class="control-label  second-section" for="ifsc_code">IFSC Code<span class="require-sym">*</span></label>
                            <div class="">
                                <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" maxlength="11" required>
                                <span id="ifsc-error" style="color:red;display:none;">Enter a valid IFSC code (e.g., SBIN0001234)</span>
                                <?php echo form_error('ifsc_code'); ?>
                            </div>
                    </div>  
                    <div class="form-group-row col-md-4 form-remarks" >
                        <?php
                        // $field_value = NULL;
                        // $temp_value = set_value('remarks');
                        // if (isset($temp_value) && !empty($temp_value)) {
                        //     $field_value = $temp_value;
                        // } else {
                        //     $field_value = ($is_update ? $update_data['remarks'] : NULL);
                        // }
                        ?>
                        <label class="control-label " for="remarks">Remarks<span class="require-sym">*</span></label>
                        <small id="charCount" style="display: block; margin-top: 5px; float: right;">0/30</small>
                        <div class="">
                            <input type="text" name="remarks" placeholder="Remarks" id="remarks" class="form-control" maxlength="30">
                            <?php echo form_error('remarks'); ?>
                        </div>
                    </div>      
                </div>
               <div class="form-group" style="flex-wrap: wrap;">
                    <div class="form-group-row col-md-7">
                        <div class="form-group" style="flex-wrap: wrap;">   
                            <!-- Amount  -->
                            <div class="form-group-row col-md-3">
                                <?php
                                // $field_value = NULL;
                                // $temp_value = set_value('amount');
                                // if (isset($temp_value) && !empty($temp_value)) {
                                // $field_value = $temp_value;
                                // } else {
                                // $field_value = ($is_update ? $update_data['amount'] : NULL);
                                // }
                                ?>
                                <label class="control-label " for="amount">Amount<span class="require-sym">*</span></label>
                                <div class="">
                                <!-- <input 
                                    type="text" 
                                    name="amount" 
                                    id="amount" 
                                    class="form-control" 
                                    required 
                                    placeholder="e.g., 1.5"
                                    > -->
                                    <input type='text' name='amount' id='amount' class='leave-paid-text-dynamic text-css'/>
                                    <small class="help-block" id="amount-display" style="color: #888; display: block; margin-top: 5px; width:500%"></small>
                                    <?php echo form_error('amount'); ?>
                                </div>
                            </div>    
                            <!-- Payment date -->
                            <div class="form-group-row col-md-2">
                                <?php
                                // $field_value = NULL;
                                // $temp_value = set_value('payment_date');
                                // if (isset($temp_value) && !empty($temp_value)) {
                                // $field_value = $temp_value;
                                // } else {
                                // $field_value = ($is_update ? $update_data['payment_date'] : NULL);
                                // }
                                ?>
                                <label class="control-label second-section" for="payment_date">Payment Date<span class="require-sym">*</span></label>
                                <div class="">
                                <input type="text" id="payment_date" name="payment_date" class="form-control" required>
                                <?php echo form_error('payment_date'); ?>
                                </div>
                            </div>  
                            <!-- Payment Status -->
                            <div class="form-group-row col-md-3">
                                <?php
                                $field_value = NULL;
                                $temp_value = set_value('payment_status');
                
                                // Determine the field value: use set_value if available, otherwise from update data
                                if (isset($temp_value) && $temp_value !== '') {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = $is_update ? $update_data['status'] : NULL;
                                }
                
                                // If no value is set at all, default to '0' (Unpaid)
                                if ($field_value === NULL || $field_value === '') {
                                    $field_value = '0';
                                }
                                ?>
                                <label class="control-label  second-section" for="payment_status">Status</label>
                                <div class="">
                                    <select name="payment_status" id="payment_status" class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="1" <?php echo ($field_value == '1') ? 'selected' : ''; ?>>Paid</option>
                                        <option value="0" <?php echo ($field_value == '0') ? 'selected' : ''; ?>>Unpaid</option>
                                    </select>
                                    <?php echo form_error('payment_status'); ?>
                                </div>
                            </div>        
                            <!-- Beneficiary Email -->
                            <div class="form-group-row col-md-4">        
                                <?php
                                // $field_value = NULL;
                                // $temp_value = set_value('beneficiary_email');
                                // if (isset($temp_value) && !empty($temp_value)) {
                                //     $field_value = $temp_value;
                                // } else {
                                //     $field_value = ($is_update ? $update_data['beneficiary_email_id'] : NULL);
                                // }
                                ?>
                                <label class="control-label " for="beneficiary_email">Beneficiary Email-ID</label>
                                <div class="">
                                    <input type="email" name="beneficiary_email" id="beneficiary_email" class="form-control">
                                    <?php echo form_error('beneficiary_email'); ?>
                                </div>
                            </div>        
                        </div>
                    </div>
                    <div class="form-group-row col-md-5">
                        <div class="form-group">
                            <!-- Beneficiary Mobile -->
                            <div class="form-group-row col-md-4">
                                <?php
                                // $field_value = NULL;
                                // $temp_value = set_value('beneficiary_mobile');
                                // if (isset($temp_value) && !empty($temp_value)) {
                                //     $field_value = $temp_value;
                                // } else {
                                //     $field_value = ($is_update ? $update_data['beneficiary_mobile_no'] : NULL);
                                // }
                                ?>
                                <label class="control-label second-section" for="beneficiary_mobile">Beneficiary Mobile No.</label>
                                <div class="">
                                    <input type="text" name="beneficiary_mobile" id="beneficiary_mobile" class="form-control">
                                    <?php echo form_error('beneficiary_mobile'); ?>
                                </div>
                            </div>       
                            <div class="form-group-row col-md-8" >
                                <div class="form-group" style="flex-wrap: wrap;justify-content: end;">
                                    <div class="form-group-row col-md-7">
                                        <!-- Invoice Number -->
                                        <?php
                                        // $field_value = NULL;
                                        // $temp_value = set_value('invoice_number');
                                        // if (isset($temp_value) && !empty($temp_value)) {
                                        //     $field_value = $temp_value;
                                        // } else {
                                        //     $field_value = ($is_update ? $update_data['invoice_number'] : NULL);
                                        // }
                                        ?>
                                        <label class="control-label " for="invoice_number">Invoice Number</label>
                                        <div class="">
                                            <input type="text" name="invoice_number" id="invoice_number" class="form-control" required>
                                            <?php echo form_error('invoice_number'); ?>
                                        </div> 
                                    </div>
                                    <div class="form-group-row col-md-5">
                                        <div class="form-group form-btns">
                                            <span class="glyphicon glyphicon-plus-sign add-row" id="add-payment-btn"></span>
                                            <span class="glyphicon glyphicon-minus-sign remove-row" id="clear-button-payment"></span>
                                            <!-- <a href="javascript:void(0);" id="clear-button-payment" class="clear-button-payment">Clear</a> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               </div>        
                <!-- Submit Button -->
                <!-- <div class="static-footer-btn sticky payment_sheet_footer">
                    <button type="submit" id="submit_btn" class="btn btn-success">Save & Download</button>
                    <a href="<?php echo base_url('administrative/Excel_payment_sheet'); ?>" class="btn btn-danger" name="basic_detail" id="reset_btn">Cancel</a>
                </div> -->
                <div class="static-footer-btn sticky payment_sheet_footer">
                    <div class="btn-group dropup">
                        <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                            Save <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#" class="save-action" data-action="save_and_download">Save & Download</a></li>
                            <li><a href="#" class="save-action" data-action="save_as_draft">Save As Draft</a></li>
                            <li><a href="#" class="save-action" data-action="save_only">Save</a></li>
                        </ul>
                    </div>
                    <a href="<?php echo base_url('administrative/Excel_payment_sheet'); ?>" class="btn btn-danger" name="basic_detail" id="reset_btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="table-content">
    <div class="row" id="paymentSheetListContain"> <!-- Display All Payment Sheet div -->
        <div class="clearfix"></div>
        <div class = "filename-lbl">
            <b>File Name : </b><p class = "filename-lbl-value"></p>
        </div>
        <table id="payment-sheet-list-tbl" class="table datatable-basic mt-5" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <!-- <th>File Name </th>  -->
                    <th>Sr. No. </th>
                    <th>Company Name</th> 
                    <th>Beneficiary Name</th>
                    <th>Beneficiary A/c No.</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Invoice Number</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
            <tfoot>
                <tr>
                    <th colspan="3"></th>
                    <th class="text-right">Total:</th>
                    <th id="totalAmount" class="text-right">0</th>
                    <th colspan="4"></th>
                </tr>
            </tfoot>
        </table>
    </div> <!-- End All Payment Sheet div -->
</div>
<script>
    $('#confirm_ac_no').on('paste', function(e) {
       e.preventDefault();
    });
    $('#beneficiary_ac_number , #confirm_ac_no , #beneficiary_mobile').on('input', function () {
        let val = $(this).val();
        val = val.replace(/\D/g, '');
        $(this).val(val);
    });
    $('#amount').on('input', function () {
        let val = $(this).val();

        // Allow only digits and a single decimal point
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // prevent multiple decimals

        $(this).val(val);

        let num = parseFloat(val);
        if (!isNaN(num)) {
            let inWords = numberToWordsWithDecimal(num);
            $('#amount-display').text(inWords + ' ₹ Only');
        } else {
            $('#amount-display').text('');
        }
    });

    $('#beneficiary_mobile').on('input', function () {
        // Remove non-digit characters
        let input = $(this).val().replace(/\D/g, '');
        
        // Limit to 10 digits
        if (input.length > 10) {
            input = input.substring(0, 10);
        }

        $(this).val(input);
    });

    $('#file_name').on('keypress', function (e) {
        const char = String.fromCharCode(e.which);
        // Allow only letters, numbers, underscore, and hyphen
        if (!/^[a-zA-Z0-9_-]$/.test(char)) {
            e.preventDefault();
            return false;
        }
    });

    // payment status select 2 
    $('#payment_status').select2({
        width: 'resolve',
        minimumResultsForSearch: Infinity // hides the search box
    }).focus();


    $(function () {
        var inputField = $('#beneficiary_ac_number');
        var toggleButton = $('#password_toggle');
        var icon = toggleButton.find('i');

        var manuallyUnmasked = false; // Track manual toggle state

        // On focus: always show unmasked
        inputField.on('focus', function () {
            inputField.removeClass('masked');
        });

        // On blur: mask only if not manually unmasked
        inputField.on('blur', function () {
            if (!manuallyUnmasked) {
                inputField.addClass('masked');
                icon.removeClass('glyphicon-eye-open').addClass('glyphicon-eye-close');
            }
        });

        // On eye icon click: toggle visibility
        toggleButton.on('click', function () {
            if (inputField.hasClass('masked')) {
                // Make it visible
                inputField.removeClass('masked');
                icon.removeClass('glyphicon-eye-close').addClass('glyphicon-eye-open');
                manuallyUnmasked = true;
            } else {
                // Hide again
                inputField.addClass('masked');
                icon.removeClass('glyphicon-eye-open').addClass('glyphicon-eye-close');
                manuallyUnmasked = false;
            }
        });
    });



    // // Get today's date in YYYY-MM-DD format
    // var today = new Date().toISOString().split('T')[0];

    // // Set the min attribute to today's date and set the default value to today
    // $('#payment_date').attr('min', today).val(today);

    $(document).ready(function() {
        var today = new Date();

        $("#payment_date").datetimepicker({
            format: 'DD/MM/YYYY',
            minDate: today,
        }).on('focus', function() {
            // Set the default date to today when the input is focused
            $(this).datetimepicker('date', today);
        });
         const is_update = [<?php echo  $is_update; ?>];

         if(is_update == 1){
            // When editing the whole file set the values in the local storage 
            var rawData = [<?php echo json_encode($output_data["update_data"]); ?>];                
            rawData = rawData[0]['payment_data'];
            if(rawData.length > 0 && rawData !== null){
              // Map raw data to rowData format
                const rowData = rawData.map(item => ({
                    id: item.id,
                    fileName: item.s3_bucket_path.replace(/\.xls$/i, ""),
                    beneficiaryName: item.beneficiary_name,
                    beneficiaryAcNo: item.beneficiary_account_number,
                    amount: item.amount,
                    paymentDate: item.payment_date,
                    payment_status: item.status,
                    remarks: item.remarks,
                    ifsc_code: item.ifsc_code,
                    beneficiaryEmail: item.beneficiary_email_id,
                    beneficiaryMobile: item.beneficiary_mobile_no,
                    invoiceNumber: item.invoice_number,
                    vendor_id: item.vendor_id,
                    contact_name: item.contact_name,
                    company_name: item.company_name 

                }));

                // Store in localStorage
                localStorage.setItem('paymentData', JSON.stringify(rowData));
            
            }
        }
      

        // Set today's date as the default date
        $('#payment_date').val(today.toLocaleDateString('en-GB'));
        updateCharCount();

        $('input, textarea, select').on('input change', function () {
            $(this).closest('.form-group-row').find('.validation-error-label').remove();
        });  

        $('#clear-button-payment').click(function(e){
            e.preventDefault();
            $('#payment_sheet_form').find('input[type=text], input[type=email], input[type=number], input[type=password], textarea, select').each(function(){
                var fieldId = $(this).attr('id'); 
                if (fieldId !== 'debit_ac' && fieldId !== 'payment_type' && fieldId !== 'payment_date' && fieldId !== 'payment_status') {
                    if ($(this).is('select')) {
                        $(this).prop('selectedIndex', 0); 
                    } else {
                        $(this).val(''); 
                    }
                }
            });
            $('#charCount').text('0/30');
            $('.masked').removeClass('masked');
            $('#vendor_name').val(null).trigger('change');
        });
        $('body').addClass('sidebar-xs');


        const table = $('#payment-sheet-list-tbl').DataTable({
            paging: false,
            searching: false,
            ordering: false,
            info: false
        });

        // Serial number updater
        function updateSerialNumbers() {
            table.rows().every(function (rowIdx) {
                let node = this.node();
                if (node) {
                    $('td:eq(0)', node).html(rowIdx + 1);
                }
            });
        }

        // Trigger numbering after each draw
        table.on('draw.dt', updateSerialNumbers);

        const storedPayments = JSON.parse(localStorage.getItem('paymentData')) || [];

            storedPayments.forEach(record => {
                table.row.add([
                    // record.fileName,
                    '',
                    record.company_name,
                    record.beneficiaryName,
                    record.beneficiaryAcNo,
                    record.amount,
                    record.paymentDate,
                    record.invoiceNumber,
                    renderRemarksCell(record.remarks),
                    `<ul class="icons-list">
                        <li>
                            <a href="#" class="list_edit_btn" data-id="${record.id}">
                                <i class="icon-pencil7 theme-color font-lg"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="list_delete_btn text-danger" data-id="${record.id}">
                                <i class="icon-bin font-lg"></i>
                            </a>
                        </li>
                    </ul>`
                ]).draw(false);
            });

            if (Array.isArray(storedPayments) && storedPayments.length > 0) {
                $('#file_name').val(storedPayments[0].fileName);
            }
            // Add payment button button
            $('#add-payment-btn').on('click', function (e) {
                e.preventDefault();
                $('.validation-error-label').remove();

                let isValid = true;
                const requiredFields = [
                    { id: '#file_name', name: 'File Name' },
                    { id: '#beneficiary_name', name: 'Beneficiary Name' },
                    { id: '#beneficiary_ac_number', name: 'Beneficiary A/C Number' },
                    { id: '#confirm_ac_no', name: 'Confirm A/C Number' },
                    { id: '#amount', name: 'Amount' },
                    { id: '#payment_date', name: 'Payment Date' },
                    { id: '#ifsc_code', name: 'IFSC Code' },
                    { id: '#remarks', name: 'Remarks' },
                    { id: '#payment_status', name: 'Status' }
                ];

                requiredFields.forEach(field => {
                    const $input = $(field.id);
                    const value = $input.val();
                    if (!value || value.trim() === "") {
                        isValid = false;
                        const $parent = $input.closest('.form-group-row , .filename-container');
                        if ($parent.find('.validation-error-label').length === 0) {
                            $parent.append(`<span class="validation-error-label" style="color:red;">Please enter ${field.name}</span>`);
                        }
                    }
                });

                const beneficiaryAc = $('#beneficiary_ac_number').val().trim();
                const confirmAc = $('#confirm_ac_no').val().trim();
                if (beneficiaryAc !== confirmAc) {
                    isValid = false;
                    const $confirmAcParent = $('#confirm_ac_no').closest('.form-group-row');
                    if ($confirmAcParent.find('.validation-error-label').length === 0) {
                        $confirmAcParent.append('<span class="validation-error-label" style="color:red;">Confirm A/C Number must match Beneficiary A/C Number</span>');
                    }
                }

                const fileNameValue = $('#file_name').val().trim();

                // Check for special characters or spaces
                const invalidFileNamePattern = /[^a-zA-Z0-9_-]/; // allows only letters, numbers, underscore, hyphen

                if (invalidFileNamePattern.test(fileNameValue)) {
                    isValid = false;
                    const $fileNameParent = $('#file_name').closest('.form-group-row, .filename-container');
                    if ($fileNameParent.find('.validation-error-label').length === 0) {
                        $fileNameParent.append('<span class="validation-error-label" style="color:red;">File Name cannot contain spaces or special characters. Only letters, numbers, _ and - are allowed.</span>');
                    }
                }


                if (!isValid) return;

                const fileName = $('#file_name').val();
                const beneficiaryName = $('#beneficiary_name').val();
                const beneficiaryAcNo = $('#beneficiary_ac_number').val();
                // const amount = $('#amount').val();
                let amount = parseFloat($('#amount').val());
                if (!isNaN(amount)) {
                    amount = amount.toFixed(2);
                } else {
                    amount = "0.00"; // default or handle as needed
                }
                const rawPaymentDate = $('#payment_date').val();
                let paymentDate = '';

                if (rawPaymentDate) {
                    // Check if already in YYYY-MM-DD format
                    const isoDateRegex = /^\d{4}-\d{2}-\d{2}$/;

                    if (isoDateRegex.test(rawPaymentDate)) {
                        paymentDate = rawPaymentDate; // already formatted correctly
                    } else {
                        // Try converting from DD/MM/YYYY
                        const parts = rawPaymentDate.split('/');
                        if (parts.length === 3) {
                            const [day, month, year] = parts;
                            paymentDate = `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
                        }
                    }
                }
                const ifsc_code = $('#ifsc_code').val();
                const remarks = $('#remarks').val();
                const payment_status = $('#payment_status').val();
                const beneficiaryEmail = $('#beneficiary_email').val();
                const beneficiaryMobile = $('#beneficiary_mobile').val();
                const invoiceNumber = $('#invoice_number').val();
                const vendor_id = $('#vendor_id').val();
                const contact_name = $('#contact_name').val();
                const company_name = $('#company_name').val();

                let storedPayments = JSON.parse(localStorage.getItem('paymentData')) || [];

                const editingId = $('#payment_sheet_form').data('editing-id');
                let rowId = editingId || Date.now(); // Use existing ID for edit or new one for add

                const rowData = {
                    id: rowId,
                    fileName,
                    beneficiaryName,
                    beneficiaryAcNo,
                    amount,
                    paymentDate,
                    payment_status,
                    remarks,
                    ifsc_code,
                    beneficiaryEmail,
                    beneficiaryMobile,
                    invoiceNumber,
                    vendor_id,
                    contact_name,
                    company_name
                };

                if (editingId) {
                    // Update existing record
                    storedPayments = storedPayments.map(item =>
                        String(item.id) === String(editingId) ? rowData : item
                    );

                    localStorage.setItem('paymentData', JSON.stringify(storedPayments));

                    // Update row in DataTable
                    const $row = $(`a.list_edit_btn[data-id="${editingId}"]`).closest('tr');
                    table.row($row).data([
                        // fileName,
                        '',
                        company_name,
                        beneficiaryName,
                        beneficiaryAcNo,
                        amount,
                        paymentDate,
                        invoiceNumber,
                        renderRemarksCell(remarks),
                        `<ul class="icons-list">
                            <li>
                                <a href="#" class="list_edit_btn" data-id="${rowId}">
                                    <i class="icon-pencil7 theme-color font-lg"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="list_delete_btn text-danger" data-id="${rowId}">
                                    <i class="icon-bin font-lg"></i>
                                </a>
                            </li>
                        </ul>`
                    ]).draw(false);
                    $('#add-payment-btn')
                        .removeClass('glyphicon-ok-sign')
                        .addClass('glyphicon-plus-sign');
                    $('#clear-button-payment').show();
                } else {
                    // Add new record
                    storedPayments.push(rowData);
                    localStorage.setItem('paymentData', JSON.stringify(storedPayments));
                    table.row.add([
                        // fileName,
                        '',
                        company_name,
                        beneficiaryName,
                        beneficiaryAcNo,
                        amount,
                        paymentDate,
                        invoiceNumber,
                        renderRemarksCell(remarks),
                        `<ul class="icons-list">
                            <li>
                                <a href="#" class="list_edit_btn" data-id="${rowId}">
                                    <i class="icon-pencil7 theme-color font-lg"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="list_delete_btn text-danger" data-id="${rowId}">
                                    <i class="icon-bin font-lg"></i>
                                </a>
                            </li>
                        </ul>`
                    ]).draw(false);
                }

                // Reset
                $('#payment_sheet_form').data('editing-id', null);
                $('#payment-sheet-list-tbl tbody tr').removeClass('editing-row');
                $('#payment_sheet_form').find('input, select, textarea ,small').not('#payment_date ,#payment_status').val('');
                $('#payment_sheet_form').find('small').text('');
                $('#vendor_name').val(null).trigger('change');
                $('#vendor_id').val('');
                $('#contact_name').val('');
                $('#company_name').val('');
                updateTotalAmount();
            });

            // On change the file name remove the error below it 
            $('#file_name').on('input', function () {
                $(this).closest('.form-group-row, .filename-container').find('.validation-error-label').remove();
            });
            $(document).on('click', '.list_edit_btn', function (e) {
                e.preventDefault();

                const rowId = $(this).data('id'); // Get the data-id                

                // Fetch stored payments from localStorage
                const storedPayments = JSON.parse(localStorage.getItem('paymentData')) || [];

                // Find the matching row
                const dataToEdit = storedPayments.find(item => String(item.id) === String(rowId));


                if (dataToEdit) {
                    // Set form field values
                    $('#file_name').val(dataToEdit.fileName);
                    $('#beneficiary_name').val(dataToEdit.beneficiaryName);
                    $('#beneficiary_ac_number').val(dataToEdit.beneficiaryAcNo);
                    $('#confirm_ac_no').val(dataToEdit.beneficiaryAcNo); // Assuming same as beneficiary
                    $('#amount').val(dataToEdit.amount);
                    $('#payment_date').val(dataToEdit.paymentDate);
                    $('#ifsc_code').val(dataToEdit.ifsc_code);
                    $('#remarks').val(dataToEdit.remarks);
                    $('#payment_status').val(dataToEdit.payment_status == 1 ? '1' : '0');
                    $('#beneficiary_email').val(dataToEdit.beneficiaryEmail);
                    $('#beneficiary_mobile').val(dataToEdit.beneficiaryMobile);
                    $('#invoice_number').val(dataToEdit.invoiceNumber);
                    $('#vendor_id').val(dataToEdit.vendor_id);
                    $('#contact_name').val(dataToEdit.contact_name);
                    $('#company_name').val(dataToEdit.company_name);
                    // $('#vendor_name').val(dataToEdit.vendor_id);
                    if (dataToEdit.vendor_id && dataToEdit.vendor_id != 0) {
                        $('#vendor_name').val(dataToEdit.vendor_id).trigger('change');
                    }


                    // Remove previous highlight
                    $('#payment-sheet-list-tbl tbody tr').removeClass('editing-row');

                    // Highlight current row
                    $(this).closest('tr').addClass('editing-row');

                    // Store editing ID for later update (optional)
                    $('#payment_sheet_form').data('editing-id', rowId);
                    $('#add-payment-btn')
                    .removeClass('glyphicon-plus-sign')
                    .addClass('glyphicon-ok-sign');
                    $('#clear-button-payment').hide();
                    updateTotalAmount();
                } else {
                    alert('Record not found in local storage.');

                }
            });

            $(document).on('click', '.list_delete_btn', function (e) {
                e.preventDefault();

                const rowId = $(this).data('id');
                const $btn = $(this); 
                swal({
                    title: "Are you sure you want to delete payment sheet?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    confirmButtonText: "Yes",
                    cancelButtonText: "No",
                    closeOnConfirm: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        // 1. Remove from localStorage
                        let storedPayments = JSON.parse(localStorage.getItem('paymentData')) || [];
                        
                        storedPayments = storedPayments.filter(item => item.id != rowId);
                        
                        localStorage.setItem('paymentData', JSON.stringify(storedPayments));

                        // 2. Remove row from DataTable
                        const row = $btn.closest('tr'); // ✅ Use the captured button reference
                        table.row(row).remove().draw(false);

                        // 3. Clear form if this was the edited row
                        if ($('#payment_sheet_form').data('editing-id') === rowId) {
                            $('#payment_sheet_form').data('editing-id', null);
                            $('#payment_sheet_form').find('input, select, textarea').not('#payment_date ,#payment_status').val('');
                            $('#payment-sheet-list-tbl tbody tr').removeClass('editing-row');
                        }

                        // Optional: Show success
                        swal("Deleted!", "The record has been deleted.", "success");
                        updateTotalAmount();
                    } else {
                        swal("Cancelled", "The deletion has been cancelled.", "error");
                        updateTotalAmount();
                    }
                });
            });

            $('#reset_btn').on('click', function () {
                localStorage.removeItem('paymentData');
            });

            $('#vendor_name').select2({
                placeholder: "Select Company or Vendor Name",
                allowClear: true,
                templateResult: function(data) {
                    if (!data.id) return data.text;

                    var $option = $(data.element);
                    var company = data.text;
                    var firstName = $option.data('firstname') || '';
                    var lastName = $option.data('lastname') || '';

                    var fullName = `${firstName} ${lastName}`.trim();

                    return $(`
                        <div style="line-height: 1.2;">
                            <div>${company}</div>
                            <div style="font-size: 12px; color: #777;">${fullName}</div>
                        </div>
                    `);
                },
                templateSelection: function(data) {
                    if (!data.id) return data.text;

                    var $option = $(data.element);
                    var company = data.text;
                    var firstName = $option.data('firstname') || '';
                    var lastName = $option.data('lastname') || '';
                    var fullName = `${firstName} ${lastName}`.trim();

                    return `${company} (${fullName})`;
                },
                matcher: function(params, data) {
                    if ($.trim(params.term) === '') {
                        return data;
                    }

                    const term = params.term.toLowerCase();

                    const $option = $(data.element);
                    const company = data.text.toLowerCase();
                    const firstName = ($option.data('firstname') || '').toLowerCase();
                    const lastName = ($option.data('lastname') || '').toLowerCase();

                    if (company.includes(term) || firstName.includes(term) || lastName.includes(term)) {
                        return data;
                    }

                    return null;
                }
            });
            updateTotalAmount();

            $(function () {
                // 1. On input: update label live
                $('#file_name').on('input', function () {
                    var filename = $(this).val();
                    $('.filename-lbl-value').text(filename);
                });

                // 2. On page load: initialize label with input's current value
                var initialFilename = $('#file_name').val();
                $('.filename-lbl-value').text(initialFilename);
            });

            $(function(){
                $('body').popover({
                    selector: '[data-toggle="popover"]',
                    trigger: 'hover',
                    container:'body',
                    html: true,
                    animation:false
                }).on('hide.bs.popover', function () {
                    if ($(".popover:hover").length) {
                    return false;
                    }                
                }); 
                
                $('body').on('mouseleave', '.popover', function(){
                    $('.popover').popover('hide');
                });
            });
    });

    function updateTotalAmount() {
        let total = 0;
        const amountCells = document.querySelectorAll("#payment-sheet-list-tbl tbody tr td:nth-child(5)");

        amountCells.forEach(cell => {
            const value = parseFloat(cell.textContent.replace(/,/g, '')) || 0;
            total += value;
        });

        document.getElementById("totalAmount").textContent = '₹ ' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function renderRemarksCell(remarkText) {
        var shortText = remarkText.length > 10 ? remarkText.substring(0, 12) + '...' : remarkText;
        let remarks = "<span " +
            "data-container='body' " +
            "data-html='true' " +
            "data-trigger='hover' " +
            "data-toggle='popover' " +
            "data-placement='top' " +
            "data-content='" + remarkText + "'>" +
            shortText +
            "</span>";

        return remarks;
    }
    $('#vendor_name').on('change', function () {
        var vendorId = $(this).val();
        
        if (vendorId) {
            $.ajax({
                url: '<?= $getVendorDetails; ?>',
                type: 'POST',
                dataType: 'json',
                data: { id: vendorId },
                success: function (response) {
                    var data = response.response ;
                    
                    if (response) {
                        $('#beneficiary_name')
                            .val(data.beneficiary_name)
                            .prop('disabled', true);

                        $('#vendor_id')
                            .val(data.id)
                            .prop('disabled', true);

                        $('#contact_name')
                            .val(`${data.first_name} ${data.last_name}`)
                            .prop('disabled', true);
                        $('#company_name')
                            .val(`${data.company_name}`)
                            .prop('disabled', true);

                        $('#beneficiary_ac_number')
                            .val(data.beneficiary_no)
                            .prop('disabled', true);

                        $('#confirm_ac_no')
                            .val(data.beneficiary_no)
                            .prop('disabled', true);

                        $('#ifsc_code')
                            .val(data.ifsc_code)
                            .prop('disabled', true);

                        $('#beneficiary_email')
                            .val(data.email)
                            .prop('disabled', true);
                    } else {
                        $('#beneficiary_name, #beneficiary_ac_number, #confirm_ac_no, #ifsc_code, #beneficiary_email , #amount, #remarks , #company_name ,#contact_name , #vendor_id').val('').prop('disabled', false);
                        $('#amount-display').html('');
                    }
                },
                error: function () {
                    alert('Failed to fetch vendor details.');
                }
            });
        } else {
            $('#beneficiary_name, #beneficiary_ac_number, #confirm_ac_no, #ifsc_code, #beneficiary_email , #amount , #remarks , #company_name ,#contact_name , #vendor_id').val('').prop('disabled', false);
            $('#amount-display').html('');
        }
    });


    $('#ifsc_code').on('input', function () {
        let ifsc = $(this).val().toUpperCase();
        $(this).val(ifsc); // auto uppercase

        let regex = /^[A-Z]{4}0[A-Z0-9]{6}$/;

        if (ifsc.length === 11 && regex.test(ifsc)) {
            $('#ifsc-error').hide();
            $(this).removeClass('is-invalid');
        } else {
            $('#ifsc-error').show();
            $(this).addClass('is-invalid');
        }
    });

    // Function to convert number to words (basic version)
    function numberToWords(num) {
        if (num === 0) return 'Zero';
        var a = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen',
            'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'
        ];
        var b = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        function convert(n) {
            if (n < 20) return a[n];
            if (n < 100) return b[Math.floor(n / 10)] + (n % 10 ? ' ' + a[n % 10] : '');
            if (n < 1000) return a[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' ' + convert(n % 100) : '');
            return '';
        }
        let result = '';
        let crore = Math.floor(num / 10000000);
        num %= 10000000;
        let lakh = Math.floor(num / 100000);
        num %= 100000;
        let thousand = Math.floor(num / 1000);
        num %= 1000;
        let hundred = num;
        if (crore) result += convert(crore) + ' Crore ';
        if (lakh) result += convert(lakh) + ' Lakh ';
        if (thousand) result += convert(thousand) + ' Thousand ';
        if (hundred) result += convert(hundred);
        return result.trim();
    }

    function numberToWordsWithDecimal(num) {
        let parts = num.toString().split('.');
        let integerPart = parseInt(parts[0], 10);
        let words = numberToWords(integerPart);

        if (parts.length > 1 && parts[1] !== '') {
            let decimalDigits = parts[1].slice(0, 2); // Limit to 2 digits for paise
            let decimalWords = '';
            for (let digit of decimalDigits) {
                decimalWords += ' ' + numberToWords(parseInt(digit));
            }
            words += ' Rupees and' + decimalWords + ' Paise';
        } else {
            words += ' Rupees';
        }

        return words;
    }
    // $(document).on('click', '#submit_btn', function (e) {
    //     e.preventDefault();
    //     $('.validation-error-label').remove();
    //     let isValid = true;
    //     const requiredFields = [
    //         { id: '#debit_ac', name: 'Debit A/C' },
    //         { id: '#beneficiary_ac_number', name: 'Beneficiary A/C Number' },
    //         { id: '#beneficiary_name', name: 'Beneficiary Name' },
    //         { id: '#amount', name: 'Amount' },
    //         { id: '#payment_type', name: 'Payment Type' },
    //         { id: '#payment_date', name: 'Payment Date' },
    //         { id: '#ifsc_code', name: 'IFSC Code' },
    //         { id: '#remarks', name: 'Remarks' },
    //         { id: '#payment_status', name: 'Status' },
    //         { id: '#file_name', name: 'File Name' },
    //         { id: '#confirm_ac_no', name: 'Confirm A/C Number' }
    //     ];
        
    //     requiredFields.forEach(field => {
    //         const $input = $(field.id);
    //         const value = $input.val();
    //         if (!value || value.trim() === "") {
    //             isValid = false;
    //             const $parent = $input.closest('.col-md-4, .col-md-10 , .col-md-6');
    //             $parent.append(`<span class="validation-error-label">Please enter ${field.name}</span>`);
    //         }
    //     });

    //     const beneficiaryAc = $('#beneficiary_ac_number').val();
    //     const confirmAc = $('#confirm_ac_no').val();

    //     if (beneficiaryAc && confirmAc && beneficiaryAc.trim() !== confirmAc.trim()) {
    //         isValid = false;
    //         const $confirmAcParent = $('#confirm_ac_no').closest('.col-md-4, .col-md-10 , .col-md-6');
    //         $confirmAcParent.append('<span class="validation-error-label">Confirm A/C Number must match Beneficiary A/C Number</span>');
    //     }

    //     if (!isValid) {
    //         return;
    //     }
    //     const form = $("#payment_sheet_form")[0];
    //     const formData = new FormData(form);
    //     $.ajax({
    //         url: '<?php echo $generate_excel_sheet_link; ?>',
    //         type: 'POST',
    //         data: formData,
    //         contentType: false,
    //         processData: false,
    //         dataType: 'json',
    //         beforeSend: function () {
    //             $('#submit_btn').prop('disabled', true).text('Processing...');
    //         },
    //         success: function (response) {
    //         if (response.is_success) {
    //             const downloadUrl = '<?php echo $download_excel_sheet_link; ?>';
    //             const params = {
    //                 filename: response.filename
    //             };

    //             // Create and submit a form to trigger download
    //             const form = $('<form>', {
    //                 action: downloadUrl,
    //                 method: 'POST'
    //             });

    //             for (const key in params) {
    //                 form.append($('<input>', {
    //                     type: 'hidden',
    //                     name: key,
    //                     value: params[key]
    //                 }));
    //             }

    //             $('body').append(form);
    //             form.submit();

    //             // Give the download a second or two to start, then reload
    //             setTimeout(function () {
    //                 location.href = '<?php echo $redirect_link; ?>';
    //             }, 2000); // 2 seconds delay

    //             form.remove();
    //         } else {
    //             alert(response.message || 'Something went wrong!');
    //         }
    //     },
    //         error: function (xhr, status, error) {
    //             console.error('Error:', error);
    //             alert('Something went wrong. Please try again.');
    //         },
    //         complete: function () {
    //             $('#submit_btn').prop('disabled', false).text('Download Excel Sheet');
    //         }
    //     });
    // });

    $(document).on('click', '.save-action', function (e) {
        e.preventDefault();
        const actionType = $(this).data('action'); // e.g., 'save_and_download' or 'save_as_draft' or 'save_only'

        const $fileNameInput = $('#file_name');
        const paymentStatusInput = $('#payment_status').val();
        
        const fileName = $fileNameInput.val().trim();
        const $fileNameParent = $fileNameInput.closest('.form-group-row , .filename-container');

        // Remove existing error message
        $fileNameParent.find('.validation-error-label').remove();

        if (!fileName) {
            $fileNameParent.append('<span class="validation-error-label" style="color:red;">Please enter File Name</span>');
            return;
        }

        let storedPayments = JSON.parse(localStorage.getItem('paymentData')) || [];

        // Update file name in stored data
        var updatedPayments = storedPayments.map(function (payment) {
            payment.fileName = fileName;
            payment.payment_status = paymentStatusInput;
            return payment;
        });
        localStorage.setItem('paymentData', JSON.stringify(updatedPayments));

        storedPayments = JSON.parse(localStorage.getItem('paymentData')) || [];

        if (storedPayments.length === 0) {
            show_stack('error', 'No Data to submit');
            return;
        }

        $.ajax({
            url: '<?php echo $generate_excel_sheet_link; ?>',
            type: 'POST',
            data: JSON.stringify({
                payments: storedPayments,
                action_type: actionType // Send action type to backend
            }),
            contentType: 'application/json',
            processData: false,
            dataType: 'json',
            beforeSend: function () {
                $('.btn.btn-success').prop('disabled', true).text('Processing...');
                waitingDialog.show('Loading...');
            },
            success: function (response) {
                if (response.is_success) {
                    if (actionType === 'save_and_download') {
                        const downloadUrl = '<?php echo $download_excel_sheet_link; ?>';
                        const params = { filename: response.filename };

                        const form = $('<form>', {
                            action: downloadUrl,
                            method: 'POST'
                        });

                        for (const key in params) {
                            form.append($('<input>', {
                                type: 'hidden',
                                name: key,
                                value: params[key]
                            }));
                        }

                        $('body').append(form);
                        form.submit();

                        setTimeout(function () {
                            localStorage.removeItem('paymentData');
                            location.href = '<?php echo $redirect_link; ?>';
                        }, 2000);

                        form.remove();
                    } else if (actionType === 'save_as_draft') {
                        show_stack('success', 'Saved as draft successfully.');
                        setTimeout(function () {
                            localStorage.removeItem('paymentData');
                            location.href = '<?php echo $redirect_link; ?>';
                        }, 1000);
                        // Optional: redirect or reset form
                    }else if(actionType === 'save_only'){
                        show_stack('success', 'File Saved successfully.');
                        setTimeout(function () {
                            localStorage.removeItem('paymentData');
                            location.href = '<?php echo $redirect_link; ?>';
                        }, 1000);
                    }
                } else {
                    alert(response.message || 'Something went wrong!');
                }
            },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                alert('Something went wrong. Please try again.');
            },
            complete: function () {
                $('.btn.btn-success').prop('disabled', false).text('Save');
                waitingDialog.hide();
            }
        });
    });


    function updateCharCount() {
        let text = $('#remarks').val();
        let cleanedText = text.replace(/[^a-zA-Z0-9\s]/g, ''); // Remove special characters
        if (text !== cleanedText) {
            $('#remarks').val(cleanedText); // Set cleaned text back if special characters were removed
        }
        $('#charCount').text(cleanedText.length + "/30");
    }

    $('#remarks').on('input', function() {
        updateCharCount();
    });   
</script>

 