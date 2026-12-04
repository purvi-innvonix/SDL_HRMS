<!--Offer Letter Modal-->
<style type="text/css">
    .off-drop .choice{
        top: 0px !important;
    }
    .required{
        color: red;
    }
  
</style>
<div class="modal fade"  role="dialog" id="offer_letter_popup" style="overflow: auto;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close create-pass-close text-bold" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <center>
                    <h4 class="modal-title">Give Offer Letter</h4>
                </center>
            </div>
            <hr>
            <div class="modal-body">
                <div class="result" id="table_result">
                </div>
                <form id="form_popup_offerletter_temp" method="post" class="form-horizontal steps-validation111">
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="to_date_letter">Date To: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" name="to_date_letter" placeholder="Letter Date" class="form-control to_date_letter">
                            <?php echo form_error('to_date_letter'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="hidden" id="offer_letter_cand_id" name="offer_letter_cand_id" value="<?php echo $output_data['update_data']['cand_id']; ?>" id="store_result_id">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offer_letter_date">Offer Letter Date: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" name="offer_letter_date" placeholder="Offer Letter Date" id="offer_letter_date" value="" class="form-control">
                            <?php echo form_error('offer_letter_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary">Offer Salary : <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                            <label class="radio-inline new_drop off-drop" style="padding-top: 0px;">
                                <input type="radio" name="offered_salary" id="offered_salary1" class="styled1" value="1"> <span class="convText">Per Month</span>
                            </label>
            
                            <label class="radio-inline new_drop off-drop" style="padding-top: 0px;">
                                <input type="radio" name="offered_salary" id="offered_salary2" class="styled1" value="0"><span class="convText">Per Annum </span>
                            </label>
                            <input type="hidden" class="err_conta_salary" id="err_conta_salary">
                            <?php echo form_error('offered_salary'); ?>
                       </div>    
                    </div>
                    <div class="form-group salary_require" id="salary_require" >
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary_month">Per Month Salary : <span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="offered_salary_month" placeholder="Offer salary Per Month" id="offered_salary_month" data-display="amount-display-monthly" value="" class="form-control" >
                            <small class="help-block" id="amount-display-monthly" style="color: #4e4a4d; display: block; margin-top: 5px; width:190%"></small>
                            <?php echo form_error('offered_salary_month'); ?>
                        </div>
                    </div>
                    <div class="form-group salary_require" id="salary_require" >
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary_annum">Per Annum Salary : <span class="required">*</span></label>

                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="offered_salary_annum" placeholder="Offer salary Per Annum" id="offered_salary_annum" data-display="amount-display-annum" value="" class="form-control" >
                            <small class="help-block" id="amount-display-annum" style="color: #4e4a4d; display: block; margin-top: 5px; width:190%"></small>
                            <?php echo form_error('offered_salary_annum'); ?>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary">Offer Salary PM: *</label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="offered_salary" placeholder="Offered salary PM" id="offered_salary" value="" class="form-control" onkeypress="return isNumberCheck(event)">
                            <?php echo form_error('offered_salary'); ?>
                        </div>
                    </div> -->
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_salary_class">Offer Salary Class: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 salary_class_div">
                            <select class="select offer-drop-cls" data-placeholder="Select offered salary class" name="offered_salary_class" id="offered_salary_class" required="required" data-placeholder="Select Salary Classes">
                            <?php
                            if(isset($output_data['edit_type']) &&  isset($output_data['get_classes_list'])){
                                $get_classes_list = $output_data['get_classes_list'];
                            }
                                if (isset($get_classes_list) && !empty($get_classes_list) && count($get_classes_list) > 0) {
                                   $user_group = set_value('offered_salary_class');
                                   if (!isset($user_group) || empty($user_group)) {
                                      $user_group = ($is_update ? $update_data['offered_salary_class'] : NULL);
                                   }
                                   if (!(isset($user_group) && !empty($user_group))) {
                                      echo "<option value='' selected='selected' disabled='disabled'>Select salary classes</option>";
                                   } else {
                                      echo "<option value='' disabled='disabled'>Select salary classes</option>";
                                   }
                                    foreach ($get_classes_list as $key => $value) {
                                      echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['scls_id'])) ? "selected='selected'" : "") . "value='" . $value['scls_id'] . "'>" . $value['scls_title'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offered_salary'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12 text-nowrap" for="offer_letter_template">Offer Letter Template: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 off-temp-div">
                            <select class="form-control select offer-drop-cls" data-placeholder="Offer Letter Templates" name="offer_letter_template" id="offer_letter_template" required>
                            <?php
                            if(isset($output_data['edit_type']) &&  isset($output_data['get_classes_list'])){
                                $offer_letter_templates_list = $output_data['offer_letter_templates_list'];
                            }
                                $field_value = NULL;
                                $temp_value = set_value('offer_letter_template');
                                if (isset($temp_value) && !empty($temp_value)) {
                                    $field_value = $temp_value;
                                } else {
                                    $field_value = ($is_update ? $update_data['offer_letter_template'] : NULL);
                                }
                                if (isset($offer_letter_templates_list) && !empty($offer_letter_templates_list) && count($offer_letter_templates_list) > 0) {
                                    $user_group = set_value('offer_letter_template');
                                    if (!isset($user_group) || empty($user_group)) {
                                        $user_group = ($is_update ? $update_data['offer_letter_template'] : NULL);
                                    }
                                    echo "<option value=''  " . (!(isset($user_group) && !empty($user_group)) ? "selected='selected'" : NULL) . "  >Select Offer Letter Template</option>";
                                    foreach ($offer_letter_templates_list as $key => $value) {
                                        echo "<option " . ((isset($user_group) && intval($user_group) == intval($value['id'])) ? "selected='selected'" : "") . "value='" . $value['id'] . "'>" . $value['title'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offer_letter_template'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12 text-nowrap" for="can_joining_date">Preferred Joining Date: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text" name="can_joining_date" placeholder="Preferred Joining Date" id="can_joining_date" value="" class="form-control">
                            <?php echo form_error('can_joining_date'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_dept_id">Department: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 offered_dept_div">
                            <select class="select" data-placeholder="Select Department" name="offered_dept_id" id="offered_dept_id" required="required" data-placeholder="Select Department">
                                <?php
                                $get_department_list = get_department_list();
                                if (!isset($user_group) || empty($user_group)) {
                                  $user_group = ($is_update ? $update_data['offered_dept_id'] : NULL);
                                }
                                if (!(isset($user_group) && !empty($user_group))) {
                                  echo "<option value='' selected='selected' disabled='disabled'>Select Department</option>";
                                } else {
                                  echo "<option value='' disabled='disabled'>Select Department</option>";
                                }
                                if (isset($get_department_list) && !empty($get_department_list) && count($get_department_list) > 0) {
                                    echo "<option value='' disabled='disabled'>Select Department</option>";
                                    foreach ($get_department_list as $key => $value) {
                                      echo "<option value='" . $value['dept_id'] . "'>" . $value['dept_name'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offered_dept_id'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="offered_designation">Designation: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 offered_designation_div">
                            <select class="select offer-drop-cls" data-placeholder="Select Designation" name="offered_designation" id="offered_designation" required="required" data-placeholder="Select Designation">
                            <?php
                                $get_designation_list = get_designation_list();
                                if (!isset($user_group) || empty($user_group)) {
                                  $user_group = ($is_update ? $update_data['offered_designation'] : NULL);
                                }
                                if (!(isset($user_group) && !empty($user_group))) {
                                  echo "<option value='' selected='selected' disabled='disabled'>Select Designation</option>";
                                } else {
                                  echo "<option value='' disabled='disabled'>Select Designation</option>";
                                }
                                if (isset($get_designation_list) && !empty($get_designation_list) && count($get_designation_list) > 0) {
                                    echo "<option value='' disabled='disabled'>Select Designation</option>";
                                    foreach ($get_designation_list as $key => $value) {
                                      echo "<option value='" . $value['desg_id'] . "'>" . $value['desg_name'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <?php echo form_error('offered_designation'); ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="document_needed"> Document / Cheque Needed: <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                            <label class="radio-inline new_drop off-drop" style="padding-top: 0px;">
                            <input type="radio" name="document_needed" id="document_needed1" class="styled1" value="1"> <span class="convText">Yes </span>
                            </label>
                            <label class="radio-inline new_drop off-drop" style="padding-top: 0px;">
                            <input type="radio" name="document_needed" id="document_needed2" class="styled1" value="0"><span class="convText"> No </span>
                            </label>
                            <input type="hidden" class="err_conta" id="err_conta">
                            <?php echo form_error('document_needed'); ?>
                        </div>
                    </div>
                    <div class="form-group document_require" id="document_require" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="document_submitted_date">Document / Cheque Submitted Date: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="document_submitted_date" placeholder="Document / Cheque Submitted Date" id="document_submitted_date" value="" class="form-control" >
                            <?php echo form_error('document_submitted_date'); ?>
                        </div>
                    </div>
                    <div class="form-group document_require" id="document_require" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="type_of_document">Document / Cheque Detail: <span class="required">*</span></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="type_of_document" placeholder="Document / Cheque Detail" id="type_of_document" value="" class="form-control" >
                            <?php echo form_error('type_of_document'); ?>
                        </div>
                    </div>
                    <div class="form-group document_require" id="document_require" style="display: none; margin-bottom: 5px;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="document_return_after"> Document / Cheque Return After: <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12 control-label">
                            <label class="radio-inline new_drop off-drop" style="padding-top: 0px;">
                            <input type="radio" name="document_return_after" id="document_return_after2" class="styled1" value="0"> <span class="convText">On Probation Completion </span>
                            </label>
                            <label class="radio-inline new_drop off-drop" style="padding-top: 0px;">
                            <input type="radio" name="document_return_after" id="document_return_after1" class="styled1" value="1"><span class="convText"> Any Date </span>
                            </label>
                            <input type="hidden" class="err_conta_date" id="err_conta_date">
                            <?php echo form_error('document_return_after'); ?>
                        </div>
                    </div>
                    <div class="form-group return_date_div" style="display: none;">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12"></label>
                        <div class="col-md-5 col-sm-5 col-xs-12 ">
                            <input type="text"  name="doc_return_date" placeholder="Document / Cheque Return Date" id="doc_return_date" value="" class="form-control">
                            <?php echo form_error('doc_return_date'); ?>
                        </div>
                    </div>

                    <!-- Vartual commitment div -->
                    <div class="form-group">
                        <label class="control-label col-lg-3 col-md-4 col-sm-4 col-xs-12" for="vmonth">Vartual commitment given to company: <span class="required">*</span></label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <div class="col-md-4 col-sm-4 col-xs-12">
                                <select class="select2" name="vyear" id="vyear" required="required" data-placeholder="Year">
                                    <option value='' disabled='disabled' selected="selected">Year</option>
                                        <?php for ($i=0; $i<=11; $i++) {
                                            ?>
                                            <option value="<?php echo $i; ?>"> <?php echo $i; ?> </option>
                                        <?php } ?>
                                </select>
                                <?php echo form_error('vyear'); ?>
                                <div class="vyearerrordiv"> </div>
                            </div>

                            <div class="col-md-4 col-sm-4 col-xs-12">
                                <select class="select2" data-placeholder="Month" name="vmonth" id="vmonth" required="required">
                                <option value='' disabled='disabled' selected="selected">Month</option>
                                    <?php for ($i=0; $i<=11; $i++) {
                                        ?>
                                        <option value="<?php echo $i; ?>"> <?php echo $i; ?> </option>
                                    <?php } ?>
                                </select>
                                <?php echo form_error('vmonth'); ?>
                                <div class="vmontherrordiv"> </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Div vertual commitment -->

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default downbtn offer_modal_close" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary Save give_offer_letter_btn" name="give_offer_letter_btn"><i style="display:none;" class="icon-spinner4 spinner position-left" id="offer_spinner_loader"></i>Give Offer Letter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--End offer letter modal code  -->

<script type="text/javascript">
$(document).ready(function () { 
    $(".styled1").uniform({
        radioClass: 'choice'
    });

    function on_change_document_needed(){
        if($('input[name="document_needed"]:checked').val() == '1'){
            $("#document_submitted_date").removeAttr("required");
            $("#type_of_document").removeAttr("required");
            $('.document_require').slideDown();
        }else{
            $('.document_require').slideUp();
            $('.return_date_div').slideUp();
            $("#document_submitted_date").val("");
            $("#type_of_document").val("");
            $("#doc_return_date").val("");
            $("#document_submitted_error").remove();
            $("#type_of_document_error").remove();
            $("#document_return_after_error").remove();
            $('input[name="document_return_after"]').prop('checked', false);
            $( "#uniform-document_return_after .checked" ).addClass('').removeClass( "checked" );
        }
    }

    function on_change_document_return_after(){
        if($('input[name="document_return_after"]:checked').val() == '1'){
            $("#doc_return_date_error").remove();
            $("#doc_return_date_error").removeAttr("required");
            $('.return_date_div').slideDown();
        }else{
            $('.return_date_div').slideUp();
            $("#doc_return_date_error").remove();
            $("#doc_return_date").val("");
            $("#doc_return_date_error").removeAttr("required");
            $("#document_return_after_error").remove();
        }
    }

    function on_change_offered_salary(){
         let selected = $('input[name="offered_salary"]:checked').val();

        // Show both fields
        $('.salary_require').slideDown();

        if (selected === '1') {
            // PM selected
            $('#offered_salary_annum').prop('disabled', true).removeAttr('required');
            $('#offered_salary_month').prop('disabled', false).removeAttr('required');
            $('#amount-display-monthly'); 
            $('#amount-display-annum'); 
        } 
        else{
            // PA selected
            $('#offered_salary_month').prop('disabled', true).removeAttr('required');
            $('#offered_salary_annum').prop('disabled', false).removeAttr('required');
            $('#amount-display-monthly');
            $('#amount-display-annum'); 
        }
    }

    $('#offered_salary_month').on('keyup input', function () {
        $("#offered_salary_month_error").remove(); 
        $("#offered_salary_annum_error").remove();

        let val = $(this).val();
        // Allow only digits and a single decimal point
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // prevent multiple decimals

        $(this).val(val);

        let num = parseFloat(val);
        if (!isNaN(num)) {
            $('#amount-display-annum').show();
            $('#amount-display-monthly').show(); 
            let inWords = numberToWordsWithDecimal(num);
            $('#amount-display-monthly').text(inWords + ' \$ Only');
            
            // Calculate annual salary
            let annualSalary = (num * 12).toFixed(2);
            $('#offered_salary_annum').val(annualSalary);

            // Update annual salary in words too (optional)
            let annualInWords = numberToWordsWithDecimal(parseFloat(annualSalary));
            $('#amount-display-annum').text(annualInWords + ' \$ Only');
        } else {
              

            $('#amount-display-monthly').text('');
            $('#offered_salary_annum').val('');
            $('#amount-display-annum').text('');
        }
         
    });
    
    
    $('#offered_salary_annum').on('keyup input', function () {
        $("#offered_salary_annum_error").remove(); 
        $("#offered_salary_month_error").remove();

        let val = $(this).val();
        // Allow only digits and a single decimal point
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // prevent multiple decimals

        $(this).val(val);

        let num = parseFloat(val);
        if (!isNaN(num)) {
            $('#amount-display-annum').show();
            $('#amount-display-monthly').show(); 
            let inWords = numberToWordsWithDecimal(num);
            $('#amount-display-annum').text(inWords + ' \$ Only');

            //calculate monthly salary
            let monthlySalary = (num / 12).toFixed(2);
            $('#offered_salary_month').val(monthlySalary);

            //update month salary in words too
            let monthlyInWords = numberToWordsWithDecimal(parseFloat(monthlySalary));
            $('#amount-display-monthly').text(monthlyInWords + ' \$ Only');
        } else {
            

            $('#amount-display-annum').text('');
            $('#offered_salary_month').val('');
            $('#amount-display-monthly').text('');
        } 
    });

    function handleAnnumSalary(element) {
        let $el = $(element);
        let val = $el.val();

        // Clean the value
        val = val.replace(/[^0-9.]/g, '');
        val = val.replace(/(\..*)\./g, '$1'); // allow only one dot

        let num = parseFloat(val);

        if (!isNaN(num)) {
            let fixed = num.toFixed(2);
            $el.val(fixed); // Set back cleaned value

            // Dynamically find the matching display box
            let displayId = $el.data('display'); 
            if (displayId) {
                let words = numberToWordsWithDecimal(num);
                $('#' + displayId).text(words + ' \$ Only').show();
            }
        } else {
            $el.val('');
            let displayId = $el.data('display');
            if (displayId) {
                $('#' + displayId).text('').hide();
            }
        }
    }

    $('[data-display]').on('blur', function () {
        handleAnnumSalary(this);
    });

    $('[data-display]').on('keydown', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            $(this).blur(); // Triggers blur, which calls handleAnnumSalary
        }
    });

    function numberToWordsWithDecimal(num) {
        if (!num || num === 0) return '';

        let parts = num.toString().split('.');
        let integerPart = parseInt(parts[0], 10);
        let words = numberToWords(integerPart);

        if (parts.length > 1 && parts[1] !== '') {
            let decimalDigits = parts[1].slice(0, 2); // Limit to 2 digits
            let decimalNumber = parseInt(decimalDigits);
            if (decimalNumber > 0) {
                let decimalWords = numberToWords(decimalNumber);
                words += ' Rupees and ' + decimalWords + ' Paise';
            } else {
                words += ' Rupees';
            }
        } else {
            words += ' Rupees';
        }

        return words.trim();
    }
 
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

    if ($('#offered_salary_class').hasClass("select2-hidden-accessible")) {
        $( ".salary_class_div span:last-child" ).remove();
        $('#offered_salary_class').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }
    if ($('#offered_designation').hasClass("select2-hidden-accessible")) {
        $( ".offered_designation_div span:last-child" ).remove();
        $('#offered_designation').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }
    if ($('#offered_dept_id').hasClass("select2-hidden-accessible")) {
        $( ".offered_dept_div span:last-child" ).remove();
        $('#offered_dept_id').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }
    if ($('#offer_letter_template').hasClass("select2-hidden-accessible")) {
        $( ".off-temp-div span:last-child" ).remove();
        $('#offer_letter_template').select2({
            dropdownParent: $('#offer_letter_popup'),
            showClose:true,
        });
    }

    $('input[name="document_needed"]').change(function(){
        on_change_document_needed();
    });

     $('input[name="offered_salary"]').change(function(){
        on_change_offered_salary();
     });

    //on select document return after
    $('body').on('change', 'input[name="document_return_after"]', function() {
        on_change_document_return_after();
    });

    $("#offer_letter_date, #document_submitted_date, #can_joining_date, .to_date_letter").datetimepicker({
        format:'DD-MM-YYYY',
        useCurrent: false,
        widgetPositioning: {
          horizontal: "auto",
          vertical: "bottom"
        }
    });

    $("#doc_return_date").datetimepicker({
        format:'DD-MM-YYYY',
        widgetPositioning: {
          horizontal: "auto",
          vertical: "top"
        }
    });

    $(".offer_give_frm_btn").click(function(){
        $('#offer_letter_popup .validation-error-label').remove();
        $('#offer_letter_popup .to_date_letter').val("");
        $('#offer_letter_popup #offer_letter_date').val("");
        $('#offer_letter_popup #offered_salary_class').val("").trigger('change');
        $('#offer_letter_popup #offered_designation').val("").trigger('change');
        $('#offer_letter_popup #offered_dept_id').val("").trigger('change');
        $('#offer_letter_popup #can_joining_date').val("");
        $('#offer_letter_popup #offered_salary_month').val("");
        $('#offer_letter_popup #offered_salary_annum').val("");
        $('#offer_letter_popup input[name="offered_salary"]').prop('checked', false);
        $("#offer_letter_popup #offer_letter_template").val("").trigger('change');
        $('#offer_letter_popup input[name="document_needed"]').prop('checked', false);
        $('#offer_letter_popup input[name="document_return_after"]').prop('checked', false);
        $('#offer_letter_popup #document_submitted_date').val("");
        $('#offer_letter_popup #type_of_document').val(""); 
        $( "#offer_letter_popup #uniform-offered_salary .checked" ).addClass('').removeClass( "checked" );
        $( "#offer_letter_popup #uniform-document_needed .checked" ).addClass('').removeClass( "checked" );
        $( "#offer_letter_popup #uniform-document_return_after .checked" ).addClass('').removeClass( "checked" );
        $('#offer_letter_popup #doc_return_date').val("");
        $('#offer_letter_popup .document_require').slideUp();
        $('#offer_letter_popup .salary_require').slideUp();
        $('#offer_letter_popup #offer_letter_popup .return_date_div').slideUp();
    });

    //Remove error for offer letter popup
    $(document).on('change keyup blur', '#offer_letter_popup .to_date_letter', function(){
        $("#offer_letter_to_date_letter_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #offer_letter_date', function(){
        $("#offer_letter_date_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #can_joining_date', function(){
        $("#can_joining_date_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #offer_letter_template', function(){
        $("#offer_letter_template_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #offered_salary', function(){
        $("#offered_salary_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #offered_salary_class', function(){
        $("#offered_salary_class_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #offered_designation', function(){
        $("#offered_designation_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #offered_dept_id', function(){
        $("#offered_dept_id_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup input[name="document_needed"]', function(){
        $("#document_needed_error").remove();
    });
    $(document).on('change keyup blur', '#document_submitted_date', function(){
        $("#document_submitted_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #type_of_document', function(){
        $("#type_of_document_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup input[name="document_return_after"]', function(){
        $("#document_return_after_error").remove();
    });
    $(document).on('change keyup blur', '#offer_letter_popup #doc_return_date', function(){
        $("#doc_return_date_error").remove();
    });

    //vartual commitment month error
    $(document).on('change keyup blur', '#offer_letter_popup #vmonth', function(){
        $("#offered_vmonth_error").remove();
    });
    //vartual commitment year error
    $(document).on('change keyup blur', '#offer_letter_popup #vyear', function(){
        $("#offered_vyear_error").remove();
    });

    $(".give_offer_letter_btn").click(function(){
        var currentIndex_valid = true;
        // var offered_salary = $("#offer_letter_popup #offered_salary_month").val();
        var to_date_letter = $("#offer_letter_popup #offer_letter_popup .to_date_letter").val();
        var offer_letter_date = $("#offer_letter_popup #offer_letter_date").val();
        var offered_salary_class = $("#offer_letter_popup #offered_salary_class").val();
        var offered_designation = $("#offer_letter_popup #offered_designation").val();
        var offered_dept_id = $("#offer_letter_popup #offered_dept_id").val();
        var can_joining_date = $("#offer_letter_popup #can_joining_date").val();
        var offer_letter_template = $("#offer_letter_popup #offer_letter_template").val();
        var offered_salary = $('#offer_letter_popup input[name="offered_salary"]:checked').val();
        var document_needed = $('#offer_letter_popup input[name="document_needed"]:checked').val();
        let vmonth = $('#offer_letter_popup #vmonth').val();
        let vyear = $('#offer_letter_popup #vyear').val();

        if(!vmonth){
            $("#offer_letter_popup #offered_vmonth_error").remove();
            $('#offer_letter_popup .vmontherrordiv').after('<label id="offered_vmonth_error" class="validation-error-label">Please select month </label>');
            currentIndex_valid =  false;
        }
        
        if(!vyear){
            $("#offer_letter_popup #offered_vyear_error").remove();
            $('#offer_letter_popup .vyearerrordiv').after('<label id="offered_vyear_error" class="validation-error-label">Please select month </label>');
            currentIndex_valid =  false;
        }

        // if(!$('#offer_letter_popup #offered_salary').val()) {
        //    $("#offer_letter_popup #offered_salary_error").remove();
        //    $('#offer_letter_popup #offered_salary_month').after(' <label id="offered_salary_error" class="validation-error-label">Please enter offer salary</label>');
        //     currentIndex_valid =  false;   
        // }

        if(!$('#offer_letter_popup #offer_letter_date').val()) {
           $("#offer_letter_popup #offer_letter_date_error").remove();
           $('#offer_letter_popup #offer_letter_date').after(' <label id="offer_letter_date_error" class="validation-error-label">Please enter offer letter date </label>');
            currentIndex_valid =  false;   
        }

        if(!$('#offer_letter_popup .to_date_letter').val()) {
           $("#offer_letter_popup #offer_letter_to_date_letter_error").remove();
           $('#offer_letter_popup .to_date_letter').after(' <label id="offer_letter_to_date_letter_error" class="validation-error-label">Please enter letter date </label>');
            currentIndex_valid =  false;   
        }

        if(!$('#offer_letter_popup #offered_salary_class').val()) {
           $("#offer_letter_popup #offered_salary_class_error").remove();
           $('#offer_letter_popup .salary_class_div .select2-container--default.select2-hidden-accessible').after(' <label id="offered_salary_class_error" class="validation-error-label">Please select offer letter class </label>');
            currentIndex_valid =  false;
        }

        if(!$('#offer_letter_popup #offered_designation').val()) {
           $("#offer_letter_popup #offered_designation_error").remove();
           $('#offer_letter_popup .offered_designation_div .select2-container--default.select2-hidden-accessible').after(' <label id="offered_designation_error" class="validation-error-label">Please select Designation </label>');
            currentIndex_valid =  false;
        }

        if(!$('#offer_letter_popup #offered_dept_id').val()) {
           $("#offer_letter_popup #offered_dept_id_error").remove();
           $('#offer_letter_popup .offered_dept_div .select2-container--default').after(' <label id="offered_dept_id_error" class="validation-error-label">Please select department </label>');
            currentIndex_valid =  false;
        }

        if(!$('#offer_letter_popup #offer_letter_template').val()) {
           $("#offer_letter_popup #offer_letter_template_error").remove();
           $('#offer_letter_popup .off-temp-div .select2-container--default').after(' <label id="offer_letter_template_error" class="validation-error-label">Select offer letter template </label>');
            currentIndex_valid =  false;   
        }

        if(!$('#offer_letter_popup #can_joining_date').val()) {
           $("#offer_letter_popup #can_joining_date_error").remove();
           $('#offer_letter_popup #can_joining_date').after(' <label id="can_joining_date_error" class="validation-error-label">Please enter joining date </label>');
            currentIndex_valid =  false;   
        }

        if(!$('#offer_letter_popup input[name="document_needed"]').is(':checked')) {            
           $("#offer_letter_popup #document_needed_error").remove();
           $('#offer_letter_popup #err_conta').after(' <label id="document_needed_error" class="validation-error-label">Please select document needed </label>');
            currentIndex_valid =  false;   
        }

        // if(!$('#offer_letter_popup input[name="offered_salary"]').is(':checked')) {
        //     $("#offer_letter_popup #offered_salary_error").remove();
        //     $('#offer_letter_popup #offered_salary').after(' <label id="offered_salary_error" class="validation-error-label">Please select offer salary </label>');
        //     currentIndex_valid =  false;
        // }

        if($('#offer_letter_popup input[name="document_needed"]:checked').val() == 1){
            if(!$('#offer_letter_popup #document_submitted_date').val()) {
                $("#offer_letter_popup #document_submitted_error").remove();
                $('#offer_letter_popup #document_submitted_date').after(' <label id="document_submitted_error" class="validation-error-label">Please enter document submitted date</label>');
                currentIndex_valid =  false; 
            }
            if(!$('#offer_letter_popup #type_of_document').val()) {
                $("#offer_letter_popup #type_of_document_error").remove();
                $('#offer_letter_popup #type_of_document').after(' <label id="type_of_document_error" class="validation-error-label">Please enter type of document </label>');
                currentIndex_valid =  false; 
            }

            if(!$('#offer_letter_popup input[name="document_return_after"]').is(':checked')) {
               $("#offer_letter_popup #document_return_after_error").remove();
               $('#offer_letter_popup #err_conta_date').after(' <label id="document_return_after_error" class="validation-error-label">Please select document return after </label>');
                currentIndex_valid =  false;   
            }
        }

        if($('#offer_letter_popup input[name="offered_salary"]:checked').val() == 1) {
            if(!$('#offered_salary_month').val()) {
                    $("#offered_salary_month_error").remove();
                    $('#offered_salary_month').after(' <label id="offered_salary_month_error" class="validation-error-label">Please enter per month salary</label>');
                    currentIndex_valid =  false; 
            }
        }

        if($('#offer_letter_popup input[name="offered_salary"]:checked').val() == 0){
             if(!$('#offered_salary_annum').val()) {
                    $("#offered_salary_annum_error").remove();
                    $('#offered_salary_annum').after(' <label id="offered_salary_annum_error" class="validation-error-label">Please enter per annum salary </label>');
                    currentIndex_valid =  false; 
                }
            
        }

        if($('#offer_letter_popup input[name="document_return_after"]:checked').val() == 1){
            if(!$('#offer_letter_popup #doc_return_date').val()) {
                $("#offer_letter_popup #doc_return_date_error").remove();
                $('#offer_letter_popup #doc_return_date').after(' <label id="doc_return_date_error" class="validation-error-label">Please enter document return date</label>');
                currentIndex_valid =  false; 
            }
        }

         if(currentIndex_valid == false){
             return false;
         }   

        if(currentIndex_valid){
            var offer_letter_cand_id = $('#offer_letter_cand_id').val();
            if (offer_letter_cand_id ){
                var link = "<?php echo base_url(); ?>" + "candidate/candidate/update_offer_letter";
                var post_data = {
                    "cand_id": offer_letter_cand_id,
                    "offered_salary": $('#offer_letter_popup #offered_salary_month').val(),
                    "offered_salary_class": $('#offer_letter_popup #offered_salary_class').val(),
                    "offered_designation": $('#offer_letter_popup #offered_designation').val(),
                    "offered_dept_id": $('#offer_letter_popup #offered_dept_id').val(),
                    "letter_current_date": $('#offer_letter_popup .to_date_letter').val(),
                    "offer_letter_date": $('#offer_letter_popup #offer_letter_date').val(),
                    "offer_letter_template": $("#offer_letter_popup #offer_letter_template").val(),
                    "can_joining_date": $('#offer_letter_popup #can_joining_date').val(),
                    "document_needed": $('#offer_letter_popup input[name="document_needed"]:checked').val(),
                    "document_submitted_date": $('#offer_letter_popup #document_submitted_date').val(),
                    "type_of_document": $('#offer_letter_popup #type_of_document').val(),
                    "doc_return_after": $('#offer_letter_popup input[name="document_return_after"]:checked').val(),
                    "doc_return_date": $('#offer_letter_popup #doc_return_date').val(),
                    "vmonth":$('#vmonth').val(),
                    "vyear":$('#vyear').val(),
                };
                $.ajax({
                    url: link,
                    type: 'POST',
                    data: post_data,
                    //async:false,
                    beforeSend: function(){
                        $("#offer_letter_popup .give_offer_letter_btn").prop('disabled', true);
                        $("#offer_letter_popup .offer_modal_close").prop('disabled', true);
                        $('#offer_letter_popup #offer_spinner_loader').show();
                    },
                    success: function(returnData) {
                        if (returnData){
                            if (returnData.is_success){
                                show_stack('success',returnData.msg_string);
                                $("#offer_letter_popup").modal('hide');
                                setTimeout(function () {
                                    $(".alert.bg-success.alert-styled-left").remove();
                                }, 4000);    
                            } 
                        } else {
                            show_stack('error','Server encounter an error');
                            $("#offer_letter_popup").modal('hide');
                        }
                        //setTimeout(location.reload.bind(location), 2000);
                        $('input[name="document_needed"]').prop('checked', false);
                        $("#offered_salary_month").val('');
                        $("#offered_salary_class").val('');
                        $("#offered_designation").val('');
                        $("#offered_dept_id").val('');
                        $("#offer_letter_popup .to_date_letter").val('');
                        $("#offer_letter_date").val('');
                        $("#can_joining_date").val('');
                        $("#offer_letter_template").val();
                        $("#document_submitted_date").val('');
                        $("#type_of_document").val('');
                        $('#vmonth').val('');
                        $('#vyear').val('');
                    },
                    error: function(xhr){
                        show_stack('error','Server encounter an error');
                    },
                    complete: function(){
                        $('#offer_spinner_loader').hide();
                        $(".give_offer_letter_btn").prop('disabled', false);
                        $(".offer_modal_close").prop('disabled', false);
                    } 
                });
            }else{
                show_stack('error','Server encounter an error');
                return false;   
            }
        }       
    });

    //on offer letter modal open get data
    $(document).on('click', '.offer_give_frm_btn', function(){   
        var can_off_id = $(this).attr("data-can-id");
        if($.isNumeric(can_off_id)){
            get_offer_letter_data(can_off_id);
        }else{
           show_stack('error',"Data is not valid"); 
        }
    });

    //close popup modal and remove class
    $(document).on('hidden.bs.modal', '#offer_letter_popup', function (e) {

        $("#body").removeClass("modal-open-custom");
        $("#body").css("padding-right", "0px");
        $('#offer_letter_popup #offer_letter_cand_id').val("");
        $("#offer_letter_popup #form_popup_offerletter_temp").validate().resetForm();
        $(".validation-error-label").remove();
        $('#offer_letter_popup input[name="offered_salary"]').prop('checked', false);
        $.uniform.update('#offer_letter_popup input[name="offered_salary"]');

    });


    function get_offer_letter_data(can_off_id){
        var url = "<?php echo base_url(); ?>" + "candidate/candidate/get_offer_letter_data/";
        $.ajax({
            url: url,
            type: "POST",
            data: {candidate_id: can_off_id},
            beforeSend: function () {
                waitingDialog.show('Please Wait...');
            },
            success: function (returnData) {
                if (returnData.is_success) {
                    var get_response = returnData.response;
                    var offer_letter_date = get_response.offer_letter_date;
                    if(offer_letter_date){
                        offer_letter_date = moment(offer_letter_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                        $("#offer_letter_popup #offer_letter_date").val(offer_letter_date);
                    }
                    var to_date_letter = get_response.letter_current_date;
                    if(to_date_letter){
                        to_date_letter = moment(to_date_letter, "YYYY-MM-DD").format('DD-MM-YYYY');
                        $("#offer_letter_popup .to_date_letter").val(to_date_letter);
                    }
                    var offered_salary = get_response.offered_salary;
                    if(offered_salary){
                        $("#offer_letter_popup #offered_salary_month").val(offered_salary).prop('disabled', true);
                        handleAnnumSalary(document.getElementById('offered_salary_month'));
                        $("#offer_letter_popup #offered_salary_annum").val(offered_salary*12).prop('disabled', true);
                        handleAnnumSalary(document.getElementById('offered_salary_annum'));
                    }
                    var offered_salary_class = get_response.offered_salary_class;
                    var offer_letter_template = get_response.offer_letter_template;
                    var can_joining_date = get_response.can_joining_date;
                    if(can_joining_date){
                        can_joining_date = moment(can_joining_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                        $("#offer_letter_popup #can_joining_date").val(can_joining_date);
                    }
                    var offered_designation = get_response.offered_designation;
                    var offered_dept_id = get_response.offered_dept_id;
                    var document_needed = get_response.document_needed;
                    var document_submitted_date = get_response.document_submitted_date;
                    if(document_submitted_date){
                        document_submitted_date = moment(document_submitted_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                        $("#offer_letter_popup #document_submitted_date").val(document_submitted_date);
                    }
                    var type_of_document = get_response.type_of_document;
                    var doc_return_after = get_response.doc_return_after;
                    var doc_return_date = get_response.doc_return_date;
                    if(doc_return_date){
                        doc_return_date = moment(doc_return_date, "YYYY-MM-DD").format('DD-MM-YYYY');
                        $("#offer_letter_popup #doc_return_date").val(doc_return_date);
                    }
                    // $("#offer_letter_popup #offered_salary_month").val(offered_salary);
                    $('#offer_letter_popup #offered_salary_class').val(offered_salary_class).trigger('change');
                    $('#offer_letter_popup #offer_letter_template').val(offer_letter_template).trigger('change');
                    $('#offer_letter_popup #offered_designation').val(offered_designation).trigger('change');
                    $('#offer_letter_popup #offered_dept_id').val(offered_dept_id).trigger('change');
                    $("#offer_letter_popup #type_of_document").val(type_of_document);
                    $('#offer_letter_popup #offer_letter_cand_id').val(can_off_id);

                    if(document_needed == 1){
                        $( ".new_drop #uniform-document_needed1 span" ).addClass('checked');
                        $('#document_needed1').prop('checked',true);
                    }else if(document_needed == 0){
                        $( ".new_drop #uniform-document_needed2 span" ).addClass('checked');
                        $('#document_needed2').prop('checked',true);
                    }

                    // if(offered_salary == 1){
                    //     $( ".new_drop #uniform-offered_salary1 span" ).addClass('checked');
                    //     $('#offered_salary1').prop('checked',true);
                    // }else if(offered_salary == 0){
                    //     $( ".new_drop #uniform-offered_salary2 span" ).addClass('checked');
                    //     $('#offered_salary2').prop('checked',true);
                    // }

                    if(doc_return_after == 1){
                        $( ".new_drop #uniform-document_return_after1 span" ).addClass('checked');
                        $('#document_return_after1').prop('checked',true);
                    }else if(doc_return_after == 0){
                        $( ".new_drop #uniform-document_return_after2 span" ).addClass('checked');
                        $('#document_return_after2').prop('checked',true);
                    }

                    on_change_document_needed();  
                    on_change_document_return_after();
                    // on_change_offered_salary();
                    $("#offer_letter_popup").modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                    $("#body").addClass("modal-open-custom");
                }else{
                  show_stack('error',returnData.msg_string);
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                 show_stack('error','Server encounter an error');
            },
            complete: function () {
              waitingDialog.hide();
            }
        });    
    }
});
$('.select2').select2({allowClear:true});
</script>