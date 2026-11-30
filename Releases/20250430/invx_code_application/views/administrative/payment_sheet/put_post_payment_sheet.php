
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
    $generate_excel_sheet_link = base_url() . 'administrative/Excel_payment_sheet/put/' . $update_data["id"];
  }else{
    $generate_excel_sheet_link = base_url() . 'administrative/Excel_payment_sheet/generate_excel_sheet';
  }
// echo "<pre>";print_r($output_data['update_data']);exit;
$s3_URL_get = $this->s3_url = "https://".$this->bucket_name.".s3.".$this->region.".amazonaws.com/";
$org_bank_details = get_organization_detail();
$post_link = base_url() . 'administrative/Excel_payment_sheet/post';
$download_excel_sheet_link = base_url() . 'administrative/Excel_payment_sheet/get_aws_file';
$disabled_field = 'disabled="disabled"';
$readonly_field = 'readonly="readonly"';
$dis_readonly_field = 'disabled="disabled" readonly="readonly"';
$redirect_link = base_url() . 'administrative/Excel_payment_sheet';
?>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">Add Payment Sheet</span></h3>
             <div class="heading-elements">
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
    <form id="payment_sheet_form" class="form-horizontal" method="post" enctype="multipart/form-data">
        <!-- File Name -->
        <div class="form-group">
        <?php
                  $field_value = NULL;
                  $temp_value = set_value('file_name');
                  if (isset($temp_value) && !empty($temp_value)) {
                    $field_value = $temp_value;
                  } else {
                    $field_value = ($is_update ? $update_data['s3_bucket_path'] : NULL);
                  }
                  ?>
            <label class="control-label col-md-2" for="File_name">File Name<span class="require-sym">*</span></label>
            <div class="col-md-6">
                <input type="text" name="file_name" id="file_name" class="form-control" value="<?php echo $field_value; ?>" required>
                <?php echo form_error('file_name'); ?>
            </div>
        </div>
        <!-- Debit A/C and Payment Type -->
        <div class="form-group">
            <label class="control-label col-md-2" for="debit_ac">Debit A/C<span class="require-sym">*</span></label>
            <div class="col-md-4">
                <input type="text" name="debit_ac" id="debit_ac" class="form-control" value="<?php echo $org_bank_details->organization_account_number; ?>" <?php echo $readonly_field; ?> required>
            </div>
            <label class="control-label col-md-2 second-section" for="payment_type">Payment Type<span class="require-sym">*</span></label>
            <div class="col-md-4">
                <input type="text" name="payment_type" id="payment_type" class="form-control" value="N" <?php echo $readonly_field; ?> required>
            </div>
        </div>
        <!-- Beneficiary Name and Payment Date -->
        <div class="form-group">
            <?php
                $field_value = NULL;
                $temp_value = set_value('beneficiary_name');
                if (isset($temp_value) && !empty($temp_value)) {
                $field_value = $temp_value;
                } else {
                $field_value = ($is_update ? $update_data['beneficiary_name'] : NULL);
                }
                ?>
            <label class="control-label col-md-2" for="beneficiary_name">Beneficiary Name<span class="require-sym">*</span></label>
            <div class="col-md-4">
                <input type="text" name="beneficiary_name" id="beneficiary_name" class="form-control" value="<?php echo $field_value; ?>" required>
                <?php echo form_error('beneficiary_name'); ?>
            </div>
            <?php
                $field_value = NULL;
                $temp_value = set_value('payment_date');
                if (isset($temp_value) && !empty($temp_value)) {
                $field_value = $temp_value;
                } else {
                $field_value = ($is_update ? $update_data['payment_date'] : NULL);
                }
                ?>
            <label class="control-label col-md-2 second-section" for="payment_date">Payment Date<span class="require-sym">*</span></label>
            <div class="col-md-4">
            <input type="text" id="payment_date" name="payment_date" class="form-control" value="<?php echo $field_value; ?>" required>
                <?php echo form_error('payment_date'); ?>
            </div>
        </div>
        <!-- Beneficiary A/c No. -->
        <div class="form-group">
            <?php
            $field_value = NULL;
            $temp_value = set_value('beneficiary_ac_number');
            if (isset($temp_value) && !empty($temp_value)) {
            $field_value = $temp_value;
            } else {
            $field_value = ($is_update ? $update_data['beneficiary_account_number'] : NULL);
            }
            ?>
            <label class="control-label col-md-2" for="beneficiary_ac_number">Beneficiary A/c No.<span class="require-sym">*</span></label>
            <div class="col-md-4 beni-ac-no pass-input-cls">
                <div class="beneficiary-ac-field">
                <input type="text" name="beneficiary_ac_number" autocomplete="off" id="beneficiary_ac_number" class="form-control cre-pass masked" value="<?php echo $field_value; ?>" required>
                    <span class="input-group-btn benefeciary-ac-span">
                    <span class="input-group-btn benefeciary-ac-span">
                        <button class="btn btn-default reveal" type="button"><i id="password_toggle" title="View password" class="glyphicon glyphicon-eye-close"></i></button>
                    </span>
                </div>
                <?php echo form_error('beneficiary_ac_number'); ?>
            </div>
        </div>
        <!-- Confirm A/c No. -->
        <div class="form-group">
            <label class="control-label col-md-2" for="confirm_ac_no">Confirm A/c No.<span class="require-sym">*</span></label>
            <div class="col-md-4">
                <input type="text" name="confirm_ac_no" id="confirm_ac_no" class="form-control" value="<?php echo $field_value; ?>" required>
                <?php echo form_error('confirm_ac_no'); ?>
            </div>
        </div>
        <!-- Amount and IFSC Code -->
        <div class="form-group">
            <?php
            $field_value = NULL;
            $temp_value = set_value('amount');
            if (isset($temp_value) && !empty($temp_value)) {
            $field_value = $temp_value;
            } else {
            $field_value = ($is_update ? $update_data['amount'] : NULL);
            }
            ?>
            <label class="control-label col-md-2" for="amount">Amount<span class="require-sym">*</span></label>
            <div class="col-md-4">
                <input type="number" name="amount" id="amount" class="form-control" value="<?php echo $field_value; ?>" required min="0">
                <small class="help-block" id="amount-display" style="color: #888; display: block; margin-top: 5px;"></small>
                <?php echo form_error('amount'); ?>
            </div>
            <?php
            $field_value = NULL;
            $temp_value = set_value('ifsc_code');
            if (isset($temp_value) && !empty($temp_value)) {
            $field_value = $temp_value;
            } else {
            $field_value = ($is_update ? $update_data['ifsc_code'] : NULL);
            }
            ?>
            <label class="control-label col-md-2 second-section" for="ifsc_code">IFSC Code<span class="require-sym">*</span></label>
            <div class="col-md-4">
                <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" maxlength="11" value="<?php echo $field_value; ?>" required>
                <span id="ifsc-error" style="color:red;display:none;">Enter a valid IFSC code (e.g., SBIN0001234)</span>
                <?php echo form_error('ifsc_code'); ?>
            </div>
        </div>
        <!-- Remarks -->
        <div class="form-group">
            <?php
            $field_value = NULL;
            $temp_value = set_value('remarks');
            if (isset($temp_value) && !empty($temp_value)) {
                $field_value = $temp_value;
            } else {
                $field_value = ($is_update ? $update_data['remarks'] : NULL);
            }
            ?>
            <label class="control-label col-md-2" for="remarks">Remarks<span class="require-sym">*</span></label>
            <div class="col-md-6">
                <textarea name="remarks" placeholder="Remarks" id="remarks" class="form-control" maxlength="30"><?php echo $field_value; ?></textarea>
                <small id="charCount" style="display: block; margin-top: 5px; float: right;">0/30</small>
                <?php echo form_error('remarks'); ?>
            </div>
        </div>
        <!-- Beneficiary Email and Mobile -->
        <div class="form-group">
            <?php
            $field_value = NULL;
            $temp_value = set_value('beneficiary_email');
            if (isset($temp_value) && !empty($temp_value)) {
                $field_value = $temp_value;
            } else {
                $field_value = ($is_update ? $update_data['beneficiary_email_id'] : NULL);
            }
            ?>
            <label class="control-label col-md-2" for="beneficiary_email">Beneficiary Email-ID</label>
            <div class="col-md-4">
                <input type="email" name="beneficiary_email" id="beneficiary_email" class="form-control" value="<?php echo $field_value; ?>">
                <?php echo form_error('beneficiary_email'); ?>
            </div>
            <?php
            $field_value = NULL;
            $temp_value = set_value('beneficiary_mobile');
            if (isset($temp_value) && !empty($temp_value)) {
                $field_value = $temp_value;
            } else {
                $field_value = ($is_update ? $update_data['beneficiary_mobile_no'] : NULL);
            }
            ?>
            <label class="control-label col-md-2 second-section" for="beneficiary_mobile">Beneficiary Mobile No.</label>
            <div class="col-md-4">
                <input type="text" name="beneficiary_mobile" id="beneficiary_mobile" class="form-control" value="<?php echo $field_value; ?>">
                <?php echo form_error('beneficiary_mobile'); ?>
            </div>
        </div>
        <!-- Invoice Number -->
        <div class="form-group">
            <?php
            $field_value = NULL;
            $temp_value = set_value('invoice_number');
            if (isset($temp_value) && !empty($temp_value)) {
                $field_value = $temp_value;
            } else {
                $field_value = ($is_update ? $update_data['invoice_number'] : NULL);
            }
            ?>
            <label class="control-label col-md-2" for="invoice_number">Invoice Number</label>
            <div class="col-md-4">
                <input type="text" name="invoice_number" id="invoice_number" class="form-control" value="<?php echo $field_value; ?>" required>
                <?php echo form_error('invoice_number'); ?>
            </div>
            <!-- Payment Status -->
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
            <label class="control-label col-md-2 second-section" for="payment_status">Status</label>
            <div class="col-md-4">
                <select name="payment_status" id="payment_status" class="form-control">
                    <option value="">Select Status</option>
                    <option value="1" <?php echo ($field_value == '1') ? 'selected' : ''; ?>>Paid</option>
                    <option value="0" <?php echo ($field_value == '0') ? 'selected' : ''; ?>>Unpaid</option>
                </select>
                <?php echo form_error('payment_status'); ?>
            </div>

        </div>

        <!-- Submit Button -->
        <div class="static-footer-btn sticky payment_sheet_footer">
            <button type="submit" id="submit_btn" class="btn btn-success">Save & Download</button>
            <a href="<?php echo base_url('administrative/Excel_payment_sheet'); ?>" class="btn btn-danger" name="basic_detail" id="reset_btn">Cancel</a>
            <a href="javascript:void(0);" id="clear-button-payment" class="clear-button-payment">Clear</a>
        </div>
    </form>
    </div>
</div>
<script>
    $('#confirm_ac_no').on('paste', function(e) {
       e.preventDefault();
    });
    $('#amount , #beneficiary_ac_number , #confirm_ac_no , #beneficiary_mobile').on('input', function () {
        let val = $(this).val();
        val = val.replace(/\D/g, '');
        $(this).val(val);
    });
    $('#amount').on('input', function () {
        let val = $(this).val();
        val = val.replace(/\D/g, '');
        $(this).val(val);
        let num = parseInt(val);
        if (!isNaN(num)) {
            let inWords = numberToWords(num);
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

    // $('#password_toggle').mousedown(function() {
    //     $(this).removeClass('glyphicon-eye-close');
    //     $(this).addClass('glyphicon-eye-open');
    //     $('#beneficiary_ac_number').attr('type', 'text');
    // });

    // $('#password_toggle').mouseup(function() {
    //     $(this).removeClass('glyphicon-eye-open');
    //     $(this).addClass('glyphicon-eye-close');
    //     $('#beneficiary_ac_number').attr('type', 'password');
    // });

    // $('#password_toggle').mouseleave(function() {
    //     // If mouse leaves the button while still holding it down, hide the password.
    //     $(this).removeClass('glyphicon-eye-open');
    //     $(this).addClass('glyphicon-eye-close');
    //     $('#beneficiary_ac_number').attr('type', 'password');
    // });

    $(function(){
        $('#password_toggle').click(function() {
            var inputField = $('#beneficiary_ac_number');
            var icon = $(this).find('i'); // Eye icon inside

            if (inputField.hasClass('masked')) {
                inputField.removeClass('masked'); // Show text
                icon.removeClass('glyphicon-eye-close').addClass('glyphicon-eye-open');
            } else {
                inputField.addClass('masked'); // Mask again
                icon.removeClass('glyphicon-eye-open').addClass('glyphicon-eye-close');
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
        });
        // Set today's date as the default date
        $('#payment_date').val(today.toLocaleDateString('en-GB'));
        updateCharCount();

        $('input, textarea, select').on('input change', function() {
            $(this).closest('.beni-ac-no, .form-group').find('.validation-error-label').remove();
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
        });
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
    $(document).on('click', '#submit_btn', function (e) {
        e.preventDefault();
        $('.validation-error-label').remove();
        let isValid = true;
        const requiredFields = [
            { id: '#debit_ac', name: 'Debit A/C' },
            { id: '#beneficiary_ac_number', name: 'Beneficiary A/C Number' },
            { id: '#beneficiary_name', name: 'Beneficiary Name' },
            { id: '#amount', name: 'Amount' },
            { id: '#payment_type', name: 'Payment Type' },
            { id: '#payment_date', name: 'Payment Date' },
            { id: '#ifsc_code', name: 'IFSC Code' },
            { id: '#remarks', name: 'Remarks' },
            { id: '#payment_status', name: 'Status' },
            { id: '#file_name', name: 'File Name' },
            { id: '#confirm_ac_no', name: 'Confirm A/C Number' }
        ];
        
        requiredFields.forEach(field => {
            const $input = $(field.id);
            const value = $input.val();
            if (!value || value.trim() === "") {
                isValid = false;
                const $parent = $input.closest('.col-md-4, .col-md-10 , .col-md-6');
                $parent.append(`<span class="validation-error-label">Please enter ${field.name}</span>`);
            }
        });

        const beneficiaryAc = $('#beneficiary_ac_number').val();
        const confirmAc = $('#confirm_ac_no').val();

        if (beneficiaryAc && confirmAc && beneficiaryAc.trim() !== confirmAc.trim()) {
            isValid = false;
            const $confirmAcParent = $('#confirm_ac_no').closest('.col-md-4, .col-md-10 , .col-md-6');
            $confirmAcParent.append('<span class="validation-error-label">Confirm A/C Number must match Beneficiary A/C Number</span>');
        }

        if (!isValid) {
            return;
        }
        const form = $("#payment_sheet_form")[0];
        const formData = new FormData(form);
        $.ajax({
            url: '<?php echo $generate_excel_sheet_link; ?>',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            beforeSend: function () {
                $('#submit_btn').prop('disabled', true).text('Processing...');
            },
            success: function (response) {
            if (response.is_success) {
                const downloadUrl = '<?php echo $download_excel_sheet_link; ?>';
                const params = {
                    filename: response.filename
                };

                // Create and submit a form to trigger download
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

                // Give the download a second or two to start, then reload
                setTimeout(function () {
                    location.href = '<?php echo $redirect_link; ?>';
                }, 2000); // 2 seconds delay

                form.remove();
            } else {
                alert(response.message || 'Something went wrong!');
            }
        },
            error: function (xhr, status, error) {
                console.error('Error:', error);
                alert('Something went wrong. Please try again.');
            },
            complete: function () {
                $('#submit_btn').prop('disabled', false).text('Download Excel Sheet');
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

 