$(function () {
    
    $.validator.addMethod("alpha", function(value, element) {
        return this.optional(element) || value == value.match(/^[a-zA-Z][\sa-zA-Z]*/);
    });
    $.validator.addMethod("emailValidation", function (value, element) {
        return this.optional(element) || /^[+a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i.test(value);
    });
    $.validator.addMethod('checkQualificationFields', function (value, element) {
        var add_emp_quli_error_count = $('#add_emp_quli_error_count').val();
        return (add_emp_quli_error_count > 0 );
    }, 'Please enter educational qualification');

    $.validator.addMethod("exactlength", function(value, element, param) {
     return this.optional(element) || value.length == 11;
    }, $.validator.format("IFSC code should be {0} characters"));

    $(".form-validate").validate({
        ignore: 'input[type=hidden]:not(.hidden), .select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        successClass: 'validation-valid-label',
        highlight: function (element, errorClass) {
            if($(element).next().next('span').length){
                $(element).next().next('span').remove();
                $(element).parent().removeClass('has-error');
            }
            $(element).removeClass(errorClass);

            if($(element).parents('div').hasClass('tab-pane')){
                var ids = $(element).parents('div.tab-pane').attr('id');
                //$(".navbar-tabs").find('a[href="#'+ids+'"]').parents('li').addClass('tab-error');
            }else{
                var ids = $(element).parents('div.tab-pane').attr('id');
                //$(".navbar-tabs").find('a[href="#'+ids+'"]').parents('li').removeClass('tab-error');
            }

            if ($("#colored-justified-ad-user-tab").find('.validation-error-label').length == 1){
                $(".admin-info-header").addClass('tab-error');
            }
            if ($("#colored-justified-ad-user-tab").find('.validation-error-label').length == 0){
                $(".admin-info-header").removeClass('tab-error');
            }

            if ($("#colored-justified-usesal-tab").find('.validation-error-label').length == 1){
                $(".salary-info-header").addClass('tab-error');
            }
            if ($("#colored-justified-usesal-tab").find('.validation-error-label').length == 0){
                $(".salary-info-header").removeClass('tab-error');
            }

            if ($("#colored-justified-empuser-tab").find('.validation-error-label').length == 1){
                $(".employment-info-header1").addClass('tab-error');
            }
            if ($("#colored-justified-empuser-tab").find('.validation-error-label').length == 0){
                $(".employment-info-header1").removeClass('tab-error');
            }

            if ($("#colored-justified-tab4").find('.validation-error-label').length == 1){
                $(".cred-header").addClass('tab-error');
            }     
            if ($("#colored-justified-tab4").find('.validation-error-label').length == 0){
                $(".cred-header").removeClass('tab-error');
            }

            if ($("#colored-justified-tab2").find('.validation-error-label').length == 1){
                $(".qualification-header").addClass('tab-error');
            }
            if ($("#colored-justified-tab2").find('.validation-error-label').length == 0){
                $(".qualification-header").removeClass('tab-error');
            }

            if ($("#colored-justified-tab1").find('.validation-error-label').length == 1){
                $(".general-header").addClass('tab-error');
            }
            if ($("#colored-justified-tab1").find('.validation-error-label').length == 0){
                $(".general-header").removeClass('tab-error');
            }

            if ($("#colored-justified-tab6").find('.validation-error-label').length == 1){
                $(".employment-hardware-info").addClass('tab-error');
            }
            if ($("#colored-justified-tab6").find('.validation-error-label').length == 0){
                $(".employment-hardware-info").removeClass('tab-error');
            }
        },
        unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
           // $(".navbar-tabs").find('a[href="#'+ids+'"]').parents('li').removeClass('tab-error');
        },

        // Different components require proper error label placement
        errorPlacement: function (error, element) {

            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container')) {
                if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo(element.parent().parent().parent().parent());
                }
                else {
                    error.appendTo(element.parent().parent().parent());
                }
            }

            // Unstyled checkboxes, radios
            else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
                error.appendTo(element.parent().parent().parent());
            }

            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo(element.parent());
            }

            else if (element.parents('div').hasClass('multi-select-full')) {
                error.appendTo(element.parent());
            }

            // Inline checkboxes, radios
            else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                error.appendTo(element.parent().parent());
            }

            // Input group, styled file input
            else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
                error.appendTo(element.parent().parent());
            }

            else {
                error.insertAfter(element);
            }
        },
        validClass: "validation-valid-label",
        success: function (label) {
            label.remove();
        },
        rules: {
            first_name: {
                required: true,
                alpha:true,
                minlength:2,
                maxlength:20
            },
            middle_name: {
                alpha:true,
                minlength:1,
                maxlength:20
            },
            last_name: {
                required: true,
                alpha:true,
                minlength:2,
                maxlength:20
            },
            uacc_ext_dept_id: {
                required: true,
            },
            uacc_ext_probation_date: {
                required: function (element) { return $("#uacc_ext_join_status").val() == 2;}
            },
            probation_leave: {
               required: function (element) { return $("#uacc_ext_join_status").val() == 2; },
               digits: true,
            },
            uacc_ext_join_status: {
                required: true,
            },
            /*'user_group[]': {
                required:true,
            },*/
            hrm_card_id: {
                required: true,
                digits: true,
                greaterThanZero:true,
            },
            uacc_ext_report_to_uacc_fk: {
                required: true,
            },
            /* uacc_dob: {
                required: true,
                //datematch: true,
            }, */
            uacc_ext_join_date: {
                required: true,
                //datematch: true,
            },
            emp_id:{
                required:true,
            },
            uacc_ext_designation: {
                required: true,
            },
            uacc_ext_resignation_date: {
              //  datematch: true,
            },
            uacc_ext_uan_number: {
                digits: true,
                greaterThanZero:true,
                minlength: 12,
                maxlength: 12
            },
            uacc_email: {
                required: true,
                //emailValidation: true,
            },
            cand_email: {
                //required: true,
                emailValidation: true,
            },
            uacc_ext_user_exp_year: {
                required: true,
            },
            uacc_ext_user_exp_month: {
                required: true,
            },
            uacc_ext_contact_no1:{
                //required: true,
                digits: true,
                greaterThanZero:true,
                minlength: 10,
                maxlength: 15,
            },
            uacc_ext_contact_no2:{
                digits: true,
                greaterThanZero:true,
                minlength: 10,
                maxlength: 15,
            },
            uacc_ext_father_name: {
                //required: true,
                alpha:true,
                minlength:2,
                maxlength:30
            },
            uacc_ext_father_contact_no:{
                digits: true,
                greaterThanZero:true,
                minlength: 10,
                maxlength: 15,
            },
            uacc_ext_mother_contact_no:{
                digits: true,
                greaterThanZero:true,
                minlength: 10,
                maxlength: 15,
            },
            uacc_ext_mother_name: {
                //required: true,
                alpha:true,
                minlength:2,
                maxlength:30
            },
            /* uacc_ext_add2:{
                required: true,
            }, */
            /* uacc_ext_add1:{
                required: true,
            }, */
            uacc_ext_pan_no: {
                //required: true,
                pan_number:true,
                minlength: 2,
                maxlength: 10,
            },
            /*uacc_ext_adhaar_card: {
                required: true,  
            },*/
            uacc_ext_adhaar_card_name: {
                alpha:true,
            },
            uacc_ext_pan_name: {
                alpha:true,
            },
            uacc_ext_driving_licence_name: {
                alpha:true,
            },
            uacc_ext_passport_name: {
                alpha:true,
            },
            uacc_ext_election_card_name: {
                alpha:true,
            },
            uacc_ext_salary_classes:{
                required: true,
            },
            uacc_ext_salary:{
                required: true,
                digits:true,
            },
            uacc_ext_next_increment:{
                required: true,
            },
            uacc_ext_offered_salary: {
                required: true,
                digits: "Enter only numeric value",
            },
            offer_letter_date: {
                required: true,
            },
            next_increment_date: {
                required: true,
            },
            document_needed: {
                required: true,
            },
            document_submitted_date: {
                required: function (element) {
                    return $('input[name="document_needed"]:checked').val() == 1;
                },
            },
            type_of_document: {
                required: function (element) {
                    return $('input[name="document_needed"]:checked').val() == 1;
                },
            },
            doc_return_after: {
                required: function (element) {
                    return $('input[name="document_needed"]:checked').val() == 1;
                },
            },
            committed_doc_return_date: {
                required: function (element) {
                    return $('input[name="doc_return_after"]:checked').val() == 1;
                },
            },
            vmonth:{
                required: true,
            },
            vyear:{
                required: true,
            },
            reg_password: {
                required:false,
                minlength: 6,
            },
            reg_c_password: {
                required:false,
                equalTo: "#reg_password"
            },
            uacc_ext_deduction_rate:{
                digits:true,
            },
            uacc_ext_bank_isfc_code: {
                exactlength: 11,
            },
            /* uacc_ext_account_open_project_username:{
                required: true,
            },
            uacc_ext_account_open_project_password:{
                required: true,
            }, */
            /* uacc_ext_account_spark_username:{
                required: true,
            },
            uacc_ext_account_spark_password:{
                required: true,
            }, */
            /*uacc_ext_account_email_username:{
                required: true,
            },
            uacc_ext_account_email_password:{
                required: true,
            },*/
            uacc_ext_bank_acc_no:{
                digits: true,
                greaterThanZero:true,
                minlength: 10,
                maxlength: 20,
            },
            /* add_emp_quli_error_count:{
                checkQualificationFields:true,
            }, */
            uacc_ext_bank_username: {
                alpha:true,
            }

        },
        messages: {
            first_name: {
                required: "Please enter first name",
                alpha: "The first name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            middle_name: {
                alpha: "The middle name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            last_name: {
                required: "Please enter last name",
                alpha: "The last name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            uacc_ext_father_name: {
                //required: "Please enter father name",
                alpha: "The father name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            uacc_ext_mother_name: {
                //required: "Please enter mother name",
                alpha: "The mother name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            uacc_ext_dept_id: {
                required: "Please select department",
            },
            uacc_ext_probation_date: {
                required: "Please enter probation date",
            },
            probation_leave: {
                required: "Please enter probation leave",
                digits: "Enter only numeric value",
            },
            uacc_ext_join_status: {
                required: "Please select status",
            },
            /*'user_group[]': {
                required: "Please select at least one role",
            },*/
            hrm_card_id: {
                required: "Please enter HRM card id",
                digits: "Enter only numeric value",
                greaterThanZero: "HRM card id not valid",
            },
            uacc_ext_report_to_uacc_fk: {
                required: "Please select reporting to",
            },
            /* uacc_dob: {
                required: "Please enter date of birth",
                datematch: "Please enter valid date format",
            }, */
            uacc_ext_join_date: {
                required: "Please enter joining date",
                 datematch: "Please enter valid date format",
            },
            emp_id:{
                required: "Please enter employee code",
            },
            uacc_ext_designation: {
                required: "Please select designation",
            },
            uacc_ext_resignation_date: {
                datematch: "Please enter valid date format",
            },
            uacc_ext_uan_number: {
                digits: "Enter only numeric value",
                greaterThanZero: "UAN number not valid",
                minlength: jQuery.validator.format("At least {0} digit required"),
                maxlength: jQuery.validator.format("Maximum {0} digit allowed"), 
            },
            uacc_email:{
                required: "Please enter company email address",
                //emailValidation: 'Please enter a valid email address',
            },
            cand_email:{
                //required: "Please enter email id",
                emailValidation: 'Please enter a valid email id',
            },
            uacc_ext_user_exp_year: {
                required: "Please select experience year",
            },
            uacc_ext_user_exp_month: {
                required: "Please select experience month",
            },
            uacc_ext_contact_no1: {
                //required: "Please enter contact number",
                digits: "Enter only numeric value",
                greaterThanZero: "Contact number not valid",
                minlength: jQuery.validator.format("At least {0} digit required"),
                maxlength: jQuery.validator.format("Maximum {0} digit allowed"), 
            },
            uacc_ext_contact_no2: {
                digits: "Enter only numeric value",
                greaterThanZero: "Alternate contact number not valid",
                minlength: jQuery.validator.format("At least {0} digit required"),
                maxlength: jQuery.validator.format("Maximum {0} digit allowed"), 
            },
            uacc_ext_father_contact_no: {
                digits: "Enter only numeric value",
                greaterThanZero: "Contact number not valid",
                minlength: jQuery.validator.format("At least {0} digit required"),
                maxlength: jQuery.validator.format("Maximum {0} digit allowed"), 
            },
            uacc_ext_mother_contact_no: {
                digits: "Enter only numeric value",
                greaterThanZero: "Contact number not valid",
                minlength: jQuery.validator.format("At least {0} digit required"),
                maxlength: jQuery.validator.format("Maximum {0} digit allowed"), 
            },
            /* uacc_ext_add2:{
                required: "Please enter present address",
            }, */
            /* uacc_ext_add1:{
                required: "Please enter permenant address",
            }, */
            uacc_ext_salary_classes:{
                required: "Please select salary class",
            },
            uacc_ext_salary:{
                required: "Please enter salary(CTC)",
                digits: "Enter only numeric value",
            }, 
            uacc_ext_next_increment:{
                required: "Please enter next increment",
            },
            uacc_ext_offered_salary: {
                required: "Please enter offered salary",
                digits: "Enter only numeric value",
            },
            offer_letter_date: {
                required: "Please enter offer letter date",
            },
            next_increment_date: {
                required: "Please enter next increment month",
            },
            document_needed: {
                required: "Please select document needed",
            },
            document_submitted_date: {
                required: "Please enter submitted date",
            },
            type_of_document: {
                required: "Please enter type of document",
            },
            doc_return_after: {
                required: "Please select committed document return",
            },
            committed_doc_return_date: {
                required: "Please enter committed document return date",
            }, 
            uacc_ext_pan_no: {
                //required: "Please enter pan number",
                pan_number: "The pan number may only contain letters, number, dash(-) and spaces",
                minlength: jQuery.validator.format("At least {0} character required"),
                maxlength: jQuery.validator.format("Maximum {0} character allowed"),
            },  
            /*uacc_ext_adhaar_card: {
                required: "Please enter aadhar card number",
            },*/
            uacc_ext_adhaar_card_name: {
                alpha: "The aadhar card name may only contain letters and spaces.",
            },
            uacc_ext_pan_name: {
                alpha: "The pan card name may only contain letters and spaces.",
            },
            uacc_ext_driving_licence_name: {
                alpha: "The driving licence name may only contain letters and spaces.",
            },
            uacc_ext_passport_name: {
                alpha: "The passport name may only contain letters and spaces.",
            },
            uacc_ext_election_card_name: {
                alpha: "The election card name may only contain letters and spaces.",
            }, 
            uacc_ext_deduction_rate:{
                digits: "Enter only numeric value",
            },
            vyear:{
                required: "Please select year",
            },
            vmonth:{
                required: "Please select month",
            },
            reg_password: {
                required: "Please enter a password",
                minlength: jQuery.validator.format("At least {0} characters required"),
            },
            reg_c_password: {
                required: "Please enter a confirm password",
                equalTo: "Please enter the same password as above",
            },
            uacc_ext_bank_acc_no:{
                digits: "Enter only numeric value",
                greaterThanZero: "UAN number not valid",
                minlength: jQuery.validator.format("At least {0} digit required"),
                maxlength: jQuery.validator.format("Maximum {0} digit allowed"), 
            },
            /*course_name: {
                required: "Please select course",
            },
            board_name: {
                required: "Please enter board",
                alpha: "The board name may only contain letters and spaces."
            },
            passing_year: {
                required: "Please enter year",
                digits: "Enter only numeric value",
            },
            perce:{
                required: "Please enter percentage",
            },*/
            uacc_ext_bank_username:{
                alpha: "The name may only contain letters and spaces."
            }
        },
        submitHandler: function (form) {
            $(form).find('button[type="submit"]').attr('disabled', 'disabled');
            form.submit();
        }
    });

    $.validator.addMethod("datematch",function(value,element){
            return this.optional(element) || value == value.match(/^\d{1,2}\/\d{1,2}\/\d{4}$/);
        });
    $.validator.addMethod("greaterThanZero", function(value, element) {
        return this.optional(element) || value > 0;
    });
    $.validator.addMethod("pan_number", function(value, element) {
        return this.optional(element) || value == value.match(/^[a-zA-Z0-9\s\-]*/);
    });

});

    $(document).ready(function(){

        $(".only-digits").keypress(function(e){
            var keyCode = e.which;
            /*
            8 - (backspace)
            32 - (space)
            48-57 - (0-9)Numbers
            */
            if ( (keyCode != 8 || keyCode ==32 ) && (keyCode < 48 || keyCode > 57)) { 
              return false;
            }
          });

        $(".emp-mask").inputmask({"mask": "AAA-99999999"});
        $(".pan-mask").inputmask({"mask": "AAAAA9999A"});
        $(".adhaar-mask").inputmask({"mask": "9999-9999-9999"});


        var des = $('#uacc_ext_designation').find(":selected").text();
        $(".des").html(des);

        var delete_user_id = null;
        var delete_user_row = null;
        var delete_table_select = null;
        var delete_user_id_q = null;
        var delete_user_row_q = null;
        var delete_table_select_q = null;
        var delete_user_id_c = null;
        var delete_user_row_c = null;
        var delete_table_select_c = null;
        var qua_array = [];
        var count = 0;
        var we_count = 0;
        var cred_count = 0;

        $("#uacc_ext_deduction_end_date").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });

         var countChecked = function () {
            
        var n = $("#uacc_ext_deduction_policy").is(":checked");
        //console.log(n);
            if (n >= 1) {
                $("#deduction_info").css({
                    "display": "block"
                });
            } else {
                $("#deduction_info").css({
                    "display": "none"
                });
                $("#uacc_ext_deduction_rate").val("");
                $("#uacc_ext_deduction_end_date").val("");
            }
        };
        countChecked();
        $("#uacc_ext_deduction_policy").on("click", countChecked);

        $(document).on('focus',"#exp_period", function(){
            $('.monthselect').addClass("form-control");
            $(this).daterangepicker({
                showDropdowns: true,
                drops: 'left',
                locale: {
                    format: 'DD-MM-YYYY',
                    cancelLabel: 'Clear'
                }
            });
            $('.monthselect').addClass("form-control");
            $(this).on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });
        });

        //month and year dropdown list add class
        $('body').on('click', '#exp_period', function() {
            $(".monthselect").addClass("form-control");
            $(".yearselect").addClass("form-control");
        });

       /*$(document).on('focus',"#exp_period", function(){
            $(this).daterangepicker({
                drops: 'left',
                locale: {
                    format: 'DD-MM-YYYY',
                    cancelLabel: 'Clear'
                }
            });
            $(this).on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });
        });*/


        $(document).on("click", ".dlt-we", function () {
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

        $(document).on("click", ".dlt-qua", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0) {
                delete_user_id_q = data;
                delete_user_row_q = $this.closest("tr");
                delete_table_select_q = $this.closest("table");
            } else {
                delete_user_id_q = null;
                delete_user_row_q = null;
                delete_table_select_q = null;
            }
        });

        $(document).on("click", ".dlt-cred", function () {
            $this = $(this);
            var data = $this.closest("tr").attr("data-id");
            if (typeof data != "undefined" && data != null && data.length > 0) {
                delete_user_id_c = data;
                delete_user_row_c = $this.closest("tr");
                delete_table_select_c = $this.closest("table");
            } else {
                delete_user_id_c = null;
                delete_user_row_c = null;
                delete_table_select_c = null;
            }
        });

        $(document).on('click','.dlt-qua', function() {
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false,
            },
            function(){
                
                var data = $this.closest("tr").attr("data-id");
                if (typeof data != "undefined" && data != null && data.length > 0) {
                   delete_user_id = data;
                    delete_user_row = $this.closest("tr");
                    delete_table_select = $this.closest("table");
                    delete_user_row.remove();
                    swal({
                        title: "Deleted!",
                        confirmButtonColor: "#66BB6A",
                        type: "success"
                        });

                    
                } else {
                     delete_user_id = null;
                    delete_user_row = null;
                    delete_table_select = null;
                    swal({
                        title: "Cancelled",
                        confirmButtonColor: "#2196F3",
                        type: "error"
                    });

                }
            });
        });

        $(document).on('click','.dlt-qua', function() {

            $this = $(this);

            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false,
            },
            function(){
                
                var data = $this.closest("tr").attr("data-id");
                if (typeof data != "undefined" && data != null && data.length > 0) {
                   delete_user_id_q = data;
                    delete_user_row_q = $this.closest("tr");
                    delete_table_select_q = $this.closest("table");
                    delete_user_row_q.remove();
                    swal({
                        title: "Deleted!",
                        confirmButtonColor: "#66BB6A",
                        type: "success"
                        });
                    var quli_error_count = $('#add_emp_quli_error_count').val();
                    quli_error_count--;
                    var store = $('#add_emp_quli_error_count').val(quli_error_count);
                    
                } else {
                     delete_user_id_q = null;
                        delete_user_row_q = null;
                        delete_table_select_q = null;
                    swal({
                        title: "Cancelled",
                        confirmButtonColor: "#2196F3",
                        type: "error"
                    });

                }
            });
        });



         $(document).on('click','.dlt-cred', function() {

            $this = $(this);

            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false,
            },
            function(){
                
                var data = $this.closest("tr").attr("data-id");
                if (typeof data != "undefined" && data != null && data.length > 0) {
                    delete_user_id_c = data;
                    delete_user_row_c = $this.closest("tr");
                    delete_table_select_c = $this.closest("table");
                    delete_user_row_c.remove();
                    swal({
                        title: "Deleted!",
                        confirmButtonColor: "#66BB6A",
                        type: "success"
                        });

                    
                } else {
                    delete_user_id_c = null;
                    delete_user_row_c = null;
                    delete_table_select_c = null;

                    swal({
                        title: "Cancelled",
                        confirmButtonColor: "#2196F3",
                        type: "error"
                    });

                }
            });
        });


        $(".add-qua").on("click", function () {
            var isDisabled = $(".add-we").attr("disabled");
            var isReadonly = $(".add-we").attr("readonly");
            if(isDisabled || isReadonly){
                return false;
            }
            var course_name = $("#course_name").val();
            var board_name = $("#board_name").val().toUpperCase();
            var passing_year = $("#passing_year").val();
            var perce = $("#perce").val();
            var error = false;
            $(".text-error").remove();
            
            
            if(!$('#course_name').val()) {
               $("#add_emp_quli_error_count-error").remove();
                $('.qualification .select2').after('<div class="text-error">Please select course</div>');
                error =  true;
            }

            if(!$.trim(board_name)) {
               $("#add_emp_quli_error_count-error").remove();
                $('#board_name').after('<div class="text-error">Please enter board</div>');
                 error =  true;
            }

            if(!$.trim(passing_year)) {
                $("#add_emp_quli_error_count-error").remove();
                $('#passing_year').after('<div class="text-error" id="qua_pass_year">Please enter year</div>');
                 error =  true;
            }
            else{
                if(passing_year <= 0){
                    
                    $('#passing_year').after('<div class="text-error">Year may only contain numbers.</div>');
                    error =  true;
                }
                if(!/^[0-9]+$/.test(passing_year)){
                    $('#passing_year').after('<div class="text-error">Year may only contain numbers.</div>');
                    error =  true;
                }
            }

           if(!$.trim(perce)) {
                $("#add_emp_quli_error_count-error").remove();
                $('#perce').after('<div class="text-error" id="qua_percentage">Please enter percentage</div>');
                 error =  true;
            }
            else{
                if(perce <= 0){
                    
                    $('#perce').after('<div class="text-error">Percentage may only contain numbers</div>');
                    error =  true;
                }
                if(!/^[0-9]+$/.test(perce)){
                    $('#perce').after('<div class="text-error">Percentage may only contain numbers</div>');
                    error =  true;
                }
            }
            if(error == false){
                $(".text-error").remove();
            var markup = "<tr data-id='"+ count +"'><td>" + course_name + "<input type='hidden' name='qua["+count+"][course_name]' value='"+course_name+"' ></td><td>" + board_name + "<input type='hidden' name='qua["+count+"][board_name]' value='"+board_name+"'></td><td>" + passing_year + "<input type='hidden' name='qua["+count+"][passing_year]' value='"+passing_year+"' ></td><td>" + perce + " % <input type='hidden' name='qua["+count+"][perce]'  value='"+perce+"'></td><td><ul class='icons-list'><li><i class='icon-bin dlt-qua text-danger font-lg'></i></li></ul></td></tr>";
            count ++;
            $(".table-qua").append(markup);
            $("#course_name").val($("#course_name option:first").text()).trigger('change');
            $('#board_name').val("");
            $('#passing_year').val("");
            $('#perce').val("");
            var quli_error_count = $('#add_emp_quli_error_count').val();
            quli_error_count++;
            var store = $('#add_emp_quli_error_count').val(quli_error_count);
            show_stack('success','Education Qualification added sucessfully');

            }

        });

         $(".add-we").on("click", function () {
            var isDisabled = $(".add-we").attr("disabled");
            var isReadonly = $(".add-we").attr("readonly");
            if(isDisabled || isReadonly){
                return false;
            }
            var company = $("#comapny").val();
            var designation = $("#designation").val();
            var exp_period = $("#exp_period").val();
            var salary = $("#salary").val();
            var reason_for_leave = $("#reason").val();
            var company_contact_details = $("#company_contact_details").val();
            var hr_email_id = $("#hr_email_id").val();
            var reporting_manager_name_id = $("#reporting_manager_name_id").val();
            var error = false;
             
            $(".text-error").remove();
          

            if(!$.trim(company)) {
                $('#comapny').after('<div class="text-error">Please enter company</div>');
             
                 error =  true;
            }

            if(!$.trim(designation)) {
               
                $('#designation').after('<div class="text-error">Please enter designation</div>');
                 error =  true;
            }
            if(!$.trim(exp_period)) {
               
                $('#exp_period').after('<div class="text-error">Please select period</div>');
                 error =  true;
            }
            if(!$.trim(salary)) {
                $('#salary').after('<div class="text-error" id="work-salary-id">Please enter salary</div>');
                error =  true;
            }
            else{
                if(salary < 0){
                    
                    $('#salary').after('<div class="text-error" id="work-salary-id">Invalid salary</div>');
                    error =  true;
                }
                var isnum = /^\d+$/.test(salary);
                if(!isnum){
                    $('#salary').after('<div class="text-error" id="work-salary-id">Salary may only contain numbers</div>');
                    error =  true;
                }
            }
            if(!$.trim(reason_for_leave)) {
                
                $('#reason').after('<div class="text-error">Please enter reason for leave</div>');
                 error =  true;
            }
             if (!$.trim(company_contact_details)) {

                 $('#company_contact_details').after('<div class="text-error">Please enter company contact details</div>');
                error = true;
            }
             if (!$.trim(hr_email_id)) {

                 $('#hr_email_id').after('<div class="text-error">Please enter hr email id</div>');
                error = true;
            }

             if (hr_email_id != "") {
                 $(".text-error").remove();
                 var email_res = validateEmail(hr_email_id);
                 if (email_res == false) {
                     $("#hr_email_id").after('<div class="text-error">Please enter valid email</div>');
                     error = true;
                 }
             }

             if (!$.trim(reporting_manager_name_id)) {

                 $('#reporting_manager_name_id').after('<div class="text-error">Please enter reporting manager name and his email id</div>');
                error = true;
            }


            if(error == false){
                $(".text-error").remove();
                x = salary;
                x=x.toString();
                var afterPoint = '.00';
                if(x.indexOf('.') > 0)
                   afterPoint = x.substring(x.indexOf('.'),x.length);
                x = Math.floor(x);
                x = x.toString();
                var lastThree = x.substring(x.length-3);
                var otherNumbers = x.substring(0,x.length-3);
                if(otherNumbers != '')
                    lastThree = ',' + lastThree;
                var res = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree + afterPoint;
                salary = "&#8377; " + res;
                var exp_tag = "<a  data-id='"+we_count+"' class='custom-arrow-link' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22 exp-a-icon'></i></a>";
                var exp_result = exp_period.split(" ");
                var start_date = exp_result[0];
                start_date = moment(start_date, "DD-MM-YYYY").format('DD-MMM-YYYY');
                var end_date = exp_result[2];
                end_date = moment(end_date, "DD-MM-YYYY").format('DD-MMM-YYYY');
                var exp_range = start_date+" to "+end_date;

                //var markup = "<tr data-id='" + we_count + "'><td>" + company + "<input type='hidden'  name='we[" + we_count + "][company]' value='" + company + "' ></td><td>" + designation + "<input type='hidden' name='we[" + we_count + "][designation]' value='" + designation + "' ></td><td>" + exp_period + "<input type='hidden' name='we[" + we_count + "][exp_period]' value='" + exp_period + "' ></td><td>" + salary + "<input type='hidden' name='we[" + we_count + "][salary]' value='" + salary + "' ></td><td>" + reason_for_leave + "<input type='hidden' name='we[" + we_count + "][reason_for_leave]' value='" + reason_for_leave + "' ></td><td>" + company_contact_details + "<input type='hidden' name='we[" + we_count + "][company_contact_details]' value='" + company_contact_details + "' ></td><td>" + hr_email_id + "<input type='hidden' name='we[" + we_count + "][hr_email_id]' value='" + hr_email_id + "' ></td><td>" + reporting_manager_name_id + "<input type='hidden' name='we[" + we_count + "][reporting_manager_name_id]' value='" + reporting_manager_name_id + "' ></td><td><ul class='icons-list'><li><i class='icon-bin dlt-we text-danger font-lg'></i></li></ul></td></tr>";
                var hidden_tr = "<tr class='test' id='ex_inner_content_"+we_count+"' style='display: none;'><td colspan='5'><div class='panel-body'><p>Company Name:  <b>"+company+"</b></p><p>Designation:  <b>" + designation + "</b></p><p>Salary PM:  <b>" + salary + "</b></p><p>From To Date:  <b>" + exp_range + "</b></p><p>Reason For Leave:  <b>" + reason_for_leave + "</b></p><p>Company Contact Details:  <b>" + company_contact_details + "</b></p><p>HR Email:  <b>" + hr_email_id + "</b></p><p>Reporting Manager Name and Email:  <b>" + reporting_manager_name_id + "</b></p></div></td></tr>";
                var markup = "<tr data-id='" + we_count + "'  class='emp_user_tr_cls' id='ex_tr_" + we_count + "' ><td>"+exp_tag+"</td><td>" + company + "<br/>" + designation + "</td><td>" + salary + "</td><td>" + exp_range + "</td><td><ul class='icons-list text-center'><li><i class='icon-bin dlt-we text-danger font-lg'></i></li></ul></td></tr>"+hidden_tr;
             we_count ++;
                $(".table-we").append(markup);
                $('#comapny').val("");
                $('#designation').val("");
                $('#exp_period').val("");
                $('#salary').val("");
                $('#reason').val("");
                $('#company_contact_details').val("");
                $('#hr_email_id').val("");
                $('#reporting_manager_name_id').val("");
                show_stack('success','Work Experience added successfully');

        }

        });

         $(".add-cred").on("click", function () {
            var title = $("#title").val();
            var user_name = $("#user_name").val();
            var password = $("#password").val();
            var description = $("#description").val();
            var error = false;

            $(".text-error").remove();
        

            if(!$.trim(title)) {
             
                $('#title').after('<div class="text-error">Please enter title</div>');
                 $("html, body").animate({ scrollTop: $(document).height() }, 1000);
                 error =  true;
            }

            if(!$.trim(user_name)) {
              
                $('#user_name').after('<div class="text-error">Please enter username</div>');
                $("html, body").animate({ scrollTop: $(document).height() }, 1000);
                 error =  true;
            }

            if(!$.trim(password)) {
              
                $('#password').after('<div class="text-error">Please enter password</div>');
                $("html, body").animate({ scrollTop: $(document).height() }, 1000);
                 error =  true;
            }

            if(!$.trim(description)) {
              
                $('#description').after('<div class="text-error">Please enter description</div>');
                $("html, body").animate({ scrollTop: $(document).height() }, 1000);
                 error =  true;
            }


            if(error == false){
                $("input").removeClass('error-red');
                $("textarea").removeClass('error-red');
                $(".text-error").remove();  

            var markup = "<tr data-id='"+ cred_count +"'><td>" + title + "<input type='hidden' name='cred["+cred_count+"][title]' value='"+title+"' ></td><td>" + user_name + "<input type='hidden' name='cred["+cred_count+"][user_name]' value='"+user_name+"'></td><td>" + password + "<input type='hidden' name='cred["+cred_count+"][password]' value='"+password+"' ></td><td>" + description + "<input type='hidden' name='cred["+cred_count+"][description]'  value='"+description+"'></td><td><ul class='icons-list'><li><i class='icon-bin dlt-cred text-danger font-lg'></i></li></ul></td></tr>";
            cred_count ++;
            $(".table-credentials").append(markup);
            $('#title').val("");
            $('#user_name').val("");
            $('#password').val("");
            $('#description').val("");
            show_stack('success','Credentials added sucessfully');

            }

        });

        $('input[name="document_needed"]').change(function () {
            if ($('input[name="document_needed"]:checked').val() == '1') {
                $('.document_require').slideDown();
            }
            else {
                $('.document_require').slideUp();
                $("#document_submitted_date").val("");
                $("#type_of_document").val("");
                $("#doc_return_date").val("");
                $('.comm_date_div').slideUp();
                $("#doc_return_after").prop('checked', false);
                $( "#uniform-doc_return_after .checked" ).addClass('').removeClass( "checked" );
                $("#committed_doc_return_date").val("");
                $("#document_submitted_date-error").remove();
                $("#type_of_document-error").remove();
                $("#doc_return_after-error").remove();
                $("#committed_doc_return_date-error").remove();
            }
        });

        $('input[name="doc_return_after"]').change(function () {
            if ($('input[name="doc_return_after"]:checked').val() == '1') {
                $('.comm_date_div').slideDown();
            }
            else {
                $('.comm_date_div').slideUp();
                $("#committed_doc_return_date").val("");
            }
        }); 

         var countChecked = function () {
            
        var n = $("#uacc_ext_deduction_policy").is(":checked");
        //console.log(n);
            if (n >= 1) {
                $("#deduction_info").css({
                    "display": "block"
                });
            } else {
                $("#deduction_info").css({
                    "display": "none"
                });
                $("#uacc_ext_deduction_rate").val("");
                $("#uacc_ext_deduction_end_date").val("");
            }
        };
        countChecked();
        $("#uacc_ext_deduction_policy").on("click", countChecked);

        var yearold = moment().subtract(13, 'years');
        $("#uacc_dob").datetimepicker({
            format: 'DD-MM-YYYY',
            ignoreReadonly: true,
            useCurrent: false,
            maxDate : yearold,
            viewMode: 'decades',
        });
        
        $("#uacc_ext_spouse_dob").datetimepicker({
            format: 'DD-MM-YYYY',
            /*ignoreReadonly: true,
            useCurrent: false,
            maxDate : yearold,
            viewMode: 'decades',*/
        });

        $("#uacc_ext_join_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });

        $("#uacc_ext_confirmation_date, #uacc_ext_probation_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });

        $("#uacc_ext_resignation_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });

        $("#offer_letter_date, #document_submitted_date, #doc_return_date, #committed_doc_return_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });

        $("#next_increment_date").datetimepicker({
            format: 'MM-YYYY',
            /*defaultDate: new Date(),*/
            /*defaultDate:new Date().setFullYear(new Date().getFullYear() + 1),*/
            useCurrent: false
        });
        
      
        $(document).on('click', '.pic', function(){
            $('#imgInp').click();
            return false;
        });
        $(document).on('click', '.signature', function(){
            $('#imgInp2').click();
            return false;
        });

        var next_html = $('#uacc_ext_confirmation_date').next('div.calc_days');
        $('#uacc_ext_confirmation_date').on("dp.change", function (e) {
            $(next_html).html('');
            date1 = $('#uacc_ext_join_date').val();
            date2 = $(this).val();

            if(date1 != ""){
                date1 = date1.split(/[\/\- ]/g);
                date1 = date1[1] + '/' + date1[0] + '/' + date1[2];
            }
            if(date2 != ""){
                date2 = date2.split(/[\/\- ]/g);
                date2 = date2[1] + '/' + date2[0] + '/' + date2[2];
            }

            if(date1 != "" && date2 != ""){
                var resultdays = monthDiff(date1,date2);
                $(next_html).html(resultdays);
            }
        });

        $(document).on('change','#uacc_ext_join_status',function(){
            $(".confirmationDateDiv").hide();
            $(".confirmationDateDiv input").val('');
            if($(this).val() == 1){
                $(".confirmationDateDiv").show();
                 $("#probation_status_div").hide();
                 $('.emp-status-group').attr('id', 'emp-status-group');
            }
            if($(this).val() == 2){
                $("#probation_status_div").show();
                $('.emp-status-group').attr('id', 'emp-status-group');
            }
            if($(this).val() == 3){
                $("#probation_status_div").hide();
                $(".confirmationDateDiv").hide();
                $('#emp-status-group').removeAttr('id');
            }
        });


        //Restrict Probation leave like 2.4 is restrict - 25 DEC
        $('#probation_leave').blur(function(){
            var prob_leave = $(this).val();
            var float_val = Math.floor(prob_leave * 2) / 2;
            $(this).val(float_val);
            if(isNaN($(this).val())){
                $(this).val('');
            }
        });

        $(document).on('change', '#same_address', function() {
           if ($('#same_address').is(':checked')){   
                $('#uacc_ext_add1').val($('#uacc_ext_add2').val());
                $('#uacc_ext_add1').attr('readonly',true);
             }
             else{
                $('#uacc_ext_add1').val('');
                $('#uacc_ext_add1').attr('readonly',false);
             }
        });

        $("#uacc_ext_add2").on('keypress keyup change', function(event) {
             if ($('#same_address').is(':checked')){
                var data=$(this).val();
                $("#uacc_ext_add1").val(data); 
             }   
        });



    });

    function validateEmail(email) {
        var return_data = true;
        var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        if (!filter.test(email)) {
            return_data = false;
        }
        return return_data;
    }

    function isNumberCheck(evt, para=null) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            if(para == "salary"){    
                $("#work-salary-id").remove();
                $('#salary').after('<div class="text-error" id="work-salary-id">Only numeric value allowed</div>');
                return false;
            }else if(para == "qua_year"){
                $("#qua_pass_year").remove();
                $('#passing_year').after('<div class="text-error" id="qua_pass_year">Only numeric value allowed</div>');
                return false;
            }else if(para == "percentage"){
                $("#qua_percentage").remove();
                $('#perce').after('<div class="text-error" id="qua_percentage">Only numeric value allowed</div>');
                return false;
            }else if(para == "num_probation_leave"){
                $("#probation_leave-error").remove();
                $('#probation_leave').after('<label id="probation_leave-error" class="validation-error-label" for="probation_leave">Only numeric value allowed</label>');
                return false;
            }else if(para == "acc_no"){
                $("#uacc_ext_bank_acc_no-error").remove();
                $('#uacc_ext_bank_acc_no').after('<label id="uacc_ext_bank_acc_no-error" class="validation-error-label" for="uacc_ext_bank_acc_no">Only numeric value allowed</label>');
                return false;
            }else if(para == "contact_no1"){
                $("#contact1-error").remove();
                $('#uacc_ext_contact_no1').after('<div class="text-error" id="contact1-error">Only numeric value allowed</div>');
                return false;
            }else if(para == "contact_no2"){
                $("#contact_no2-error").remove();
                $('#uacc_ext_contact_no2').after('<div class="text-error" id="contact_no2-error">Only numeric value allowed</div>');
                return false;
            }else if(para == "father_contact_no"){
                $("#father_contact_no-error").remove();
                $('#uacc_ext_father_contact_no').after('<div class="text-error" id="father_contact_no-error">Only numeric value allowed</div>');
                return false;
            }else if(para == "mother_contact_no"){
                $("#mother_contact_no-error").remove();
                $('#uacc_ext_mother_contact_no').after('<div class="text-error" id="mother_contact_no-error">Only numeric value allowed</div>');
                return false;
            }
        }

        if(para == "salary"){
            $("#work-salary-id").remove();
        }else if(para == "qua_year"){
            $("#qua_pass_year").remove();
        }else if(para == "percentage"){
            $("#qua_percentage").remove();
        }else if(para == "num_probation_leave"){
            $("#probation_leave-error").remove();
        }else if(para == "acc_no"){
            $("#uacc_ext_bank_acc_no-error").remove();
        }else if(para == "contact_no1"){
            $("#contact1-error").remove();
        }else if(para == "contact_no2"){
            $("#contact_no2-error").remove();
        }else if(para == "father_contact_no"){
            $("#father_contact_no-error").remove();
        }else if(para == "mother_contact_no"){
            $("#mother_contact_no-error").remove();
        }
        return true;
    }    

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function readURL2(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah2').attr('src', e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function monthDiff(From_date, To_date) {
        var From_date = new Date(From_date);
        var To_date = new Date(To_date);
        var diff_date =  To_date - From_date;

        var years = Math.floor(diff_date/31536000000);
        var months = Math.floor((diff_date % 31536000000)/2628000000);
        var days = Math.floor(((diff_date % 31536000000) % 2628000000)/86400000);
        return years+" year(s) "+months+" month(s) and "+days+" day(s)";
    }

    $(document).on('change', '#imgInp', function() {
        readURL(this);
    });

    $(document).on('change', '#imgInp2', function() {
        readURL2(this);
    });

$(".styled1").uniform({
    radioClass: 'choice'
});

$(document).ready(function () {
    var doc_return_after = $('input[name=doc_return_after]:checked').val();
    if (doc_return_after == '1') {
        $('.comm_date_div').slideDown();
    }
    else {
        $('.comm_date_div').slideUp();
        $("#committed_doc_return_date").val("");
    }
});

$(document).ready(function () {
    var doc_need = $('input[name=document_needed]:checked').val();
    if (doc_need == '1') {
        $('.document_require').slideDown();
    }
    else {
        $('.document_require').slideUp();
        $("#document_submitted_date").val("");
        $("#type_of_document").val("");
        $('.comm_date_div').slideUp();
        $("#doc_return_after").prop('checked', false);
        $( "#uniform-doc_return_after .checked" ).addClass('').removeClass( "checked" );
        $("#committed_doc_return_date").val("");
        $("#document_submitted_date-error").remove();
        $("#type_of_document-error").remove();
        $("#doc_return_after-error").remove();
        $("#committed_doc_return_date-error").remove();
    }
});

//for display error message for email and remove innvoniix.com
$(document).ready(function () {
    var txtBox = $('.company_email_emp');
    var blackList = ['@', 'innvonix', '.com'];

    function checkBlackList(str) {
        $.each(blackList, function (i, n) {
            if (new RegExp(n, "i").test(str)) {
                txtBox.val(txtBox.val().replace(new RegExp(n, "gi"), ""));
                $("#uacc_email-error").remove();
                $(".invalid_input_error").remove();
                $(".company_email_emp").after(' <label class="invalid_input_error validation-error-label">Not allow to input  @innvonix.com </label>');
                $('.invalid_input_error').delay(3000).fadeOut('slow');
            }
        })
    }
    
    txtBox.on('change keyup blur', function (e) {
        checkBlackList(this.value);
    });
});   
//End code 
$(document).ready(function(){
CKEDITOR.replace( 'offer_note', {
      // Define the toolbar groups as it is a more accessible solution.
      height: '200px',
        toolbarGroups: [
            { name: 'document', groups: [ 'doctools', 'document', 'mode' ] },
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'editing', groups: [ 'find', 'selection',  'editing' ] },
            { name: 'forms', groups: [ 'forms' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
            { name: 'links', groups: [ 'links' ] },
            { name: 'insert', groups: [ 'insert' ] },
            { name: 'styles', groups: [ 'styles' ] },
            { name: 'colors', groups: [ 'colors' ] },
            { name: 'tools', groups: [ 'tools' ] },
            { name: 'others', groups: [ 'others' ] },
            { name: 'about', groups: [ 'about' ] }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
       removeButtons: 'NewPage,Templates,Save,Preview,Print,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,HiddenField,CopyFormatting,RemoveFormat,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Link,Unlink,Anchor,Flash,Smiley,SpecialChar,PageBreak,Iframe,Font,Maximize,ShowBlocks,About',
  });

});
$('.we-qu-table tbody').on('click', '.custom-arrow-link', function () {
    var tr = $(this).closest('tr');
    var emp_id = $(this).attr('data-id');
    if(tr.hasClass('shown')){
        $(tr).removeClass('shown');
        $("#ex_inner_content_"+emp_id).hide();
    }else{
         $("#ex_inner_content_"+emp_id).show();
         $(tr).addClass("shown");
    }
});