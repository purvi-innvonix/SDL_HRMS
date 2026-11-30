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
    }, 'Please enter educational qualification detail');

    $.validator.addMethod("exactlength", function(value, element, param) {
     return this.optional(element) || value.length == 11;
    }, $.validator.format("IFSC code should be {0} characters"));

    $.validator.addMethod("onlyDigitsAllow", function(value, element, param, e) {
     return this.optional(element) || isNaN(value);
    }, $.validator.format("Only numeric value allowed"));

    $.validator.addMethod('checkWorkexpFields', function (value, element) {
        var work_exp_error_count_record = $('#work_exp_error_count_record').val();
        return (work_exp_error_count_record > 0);
    }, 'Please enter work experience detail');

    if(emp_edit != 1){ /* Check Add Skill Required validation  */
        $.validator.addMethod('checkSkillFields', function (value, element) {
            var is_skill_available = $('#is_skill_available').val();
            var skill_required_no = $('#skill_required_no').val();
            return (is_skill_available >= skill_required_no);
        },"Please enter " + $('#skill_required_no').val() + " skills mandatory"); 
    } /* End Check Add Skill Required validation  */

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
               // $(".navbar-tabs").find('a[href="#'+ids+'"]').parents('li').removeClass('tab-error');
            }

            if ($("#colored-justified-empedi-tab").find('.validation-error-label').length == 1){
                $(".employment-info-header").addClass('tab-error');
            }
            if ($("#colored-justified-empedi-tab").find('.validation-error-label').length == 0){
                $(".employment-info-header").removeClass('tab-error');
            }

            if ($("#colored-justified-usesal-tab").find('.validation-error-label').length == 1){
                $(".salary-info-header").addClass('tab-error');
            }
            if ($("#colored-justified-usesal-tab").find('.validation-error-label').length == 0){
                $(".salary-info-header").removeClass('tab-error');
            }

            if ($("#colored-justified-tab5").find('.validation-error-label').length == 1) {
                $(".bank-header-tab").addClass('tab-error');
            }
            if ($("#colored-justified-tab5").find('.validation-error-label').length == 0) {
                $(".bank-header-tab").removeClass('tab-error');
            }

            if ($("#colored-justified-tab4").find('.validation-error-label').length == 1){
                $(".cred-header").addClass('tab-error');
            }     
            if ($("#colored-justified-tab4").find('.validation-error-label').length == 0){
                $(".cred-header").removeClass('tab-error');
            }

            if ($("#colored-justified-tab3").find('.validation-error-label').length == 1) {
                $(".work-experience-header").addClass('tab-error');
            }
            if ($("#colored-justified-tab3").find('.validation-error-label').length == 0) {
                $(".work-experience-header").removeClass('tab-error');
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
            
            if ($('#is_skill_available-error').length){  /* Start Show Error in skill tab */
               $(".skill-tab-user").addClass('tab-error');
               // $(".skill-page_contain").addClass('tab-error');
            }
            if ($('#is_skill_available-error').length == 0){
                $(".skill-tab-user").removeClass('tab-error');
                //$(".skill-page_contain").removeClass('tab-error');
            } /* End Show Error in skill tab */
            
        },
        unhighlight: function (element, errorClass) {
            $(element).removeClass(errorClass);
            var ids = $(element).parents('div.tab-pane').attr('id');
            //$(".navbar-tabs").find('a[href="#'+ids+'"]').parents('li').removeClass('tab-error');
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
                required: function (element) { return ($("#uacc_ext_join_status").val() == 2 && $(".probation_date_cls").is(":visible"));}
            },
            probation_leave: {
               required: function (element) { return $("#uacc_ext_join_status").val() == 2; },
               digits: true,
            },
            uacc_ext_join_status: {
                required: true,
            },
            uacc_ext_confirmation_date: {
                required: function (element) { return $("#uacc_ext_join_status").val() == 1; }
            },
            doc_return_date: {
                required: function (element) { return $("#uacc_ext_join_status").val() == 1 && ($('#doc_return_after:checked').val() == 0 ); }
            },
            uacc_ext_offered_salary: {
                digits: true,
            },
            /*doc_return_date: {
                required: function (element) { return $("#uacc_ext_join_status").val() == 1 && ($("#doc_return_after").val() == 0 && $("#doc_return_after").val() != null && $("#doc_return_after").val() != '' ) ; }
            },*/
            'user_group[]': {
                required:true,
            },
            hrm_card_id: {
                // required: function (element) {
                //     return $("#uacc_active").prop("checked") == true;
                // },
                required: true,
                digits: true,
                greaterThanZero:true,
            },
            uacc_ext_report_to_uacc_fk: {
                required: true,
            },
            uacc_dob: {
                required: true,
                //datematch: true,
            },
            /* user_declaration:{
                required: {
                    depends: function(element) {
                        if($('#profile_verify_user').val() == 1){
                            return false;
                        }else{
                            return true;
                        }
                    }
                },
            }, */
            uacc_ext_join_date: {
                required: true,
                //datematch: true,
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
                emailValidation: true,
            },
            cand_email: {
                required: true,
                emailValidation: true,
            },
            uacc_ext_contact_no1:{
                required: true,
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
                required: true,
                alpha:true,
                minlength:2,
                maxlength:30
            },
            uacc_ext_father_contact_no:{
                required: true,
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
                required: true,
                alpha:true,
                minlength:2,
                maxlength:30
            },
            uacc_anniversary_dt: {
                required: {
                    depends: function(element) {
                        if ($('#anniversaty_dt').is(':checked')){ 
                            return true;
                        }else{
                            return false;
                        }
                    }
                },
            },
            uacc_ext_add2:{
                required: true,
            },
            uacc_gender:{
                required: true,
            },
            uacc_ext_add1:{
                required: true,
            },
            uacc_ext_pan_name: {
                required: true,
                alpha:true,
            },
            uacc_ext_pan_no: {
                required: true,
                pan_number:true,
                minlength: 2,
                maxlength: 10,
            },
            uacc_ext_adhaar_card_name: {
                required: true,
                alpha:true,
            },
            uacc_ext_adhaar_card: {
                required: true,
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
                digits:false,
            },
            uacc_ext_next_increment:{
                required: true,
            },
            reg_password: {
                minlength: 6,
            },
            reg_c_password: {
                equalTo: "#reg_password"
            },
            uacc_ext_deduction_rate:{
                digits:true,
            },
            uacc_ext_bank_acc_no:{
                digits: true,
                greaterThanZero:true,
                minlength: 10,
                maxlength: 20,
            },
            uacc_ext_bank_username: {
                required: true,
                alpha:true,
            },
            uacc_ext_bank_name: {
                required: true,
            },
            uacc_ext_bank_branch_name: {
                required: true,
            },
            uacc_ext_bank_acc_no: {
                required: true,
                /*onlyDigitsAllow: true,*/
            },
            uacc_ext_bank_isfc_code: {
                required: true,
                exactlength: 11,
                /*minlength: 11,
                maxlength:11,*/
            },
            add_emp_quli_error_count:{
                checkQualificationFields:true,
            },
            work_exp_error_count_record: {
                checkWorkexpFields: true,
            },
            /** check skill available validation */
            is_skill_available: {
                checkSkillFields: true,
            },

            /*course_name: {
                required: true,
            },
            board_name:{
                required: true,
                alpha:true,
            },
            passing_year:{
                required: true,
                digits: true,
            },
            perce:{
                required: true,
            },*/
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
            /* user_declaration: {
                required: "You must select profile declaration",
            }, */
            uacc_ext_father_name: {
                required: "Please enter father name",
                alpha: "The father name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            uacc_ext_mother_name: {
                required: "Please enter mother name",
                alpha: "The mother name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            uacc_anniversary_dt:{
                required: "Please enter anniversary date",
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
            uacc_ext_confirmation_date: {
                required: "Please enter confirmation date",
            },
            doc_return_date: {
                required: "Please enter document return date",
            },
            uacc_ext_offered_salary: {
                digits: "Enter only numeric value",
            },
            'user_group[]': {
                required: "Please select at least one role",
            },
            hrm_card_id: {
                required: "Please enter HRM card id",
                digits: "Enter only numeric value",
                greaterThanZero: "HRM card id not valid",
            },
            uacc_ext_report_to_uacc_fk: {
                required: "Please select reporting to",
            },
            uacc_dob: {
                required: "Please enter date of birth",
                datematch: "Please enter valid date format",
            },
            uacc_ext_join_date: {
                required: "Please enter joining date",
                 datematch: "Please enter valid date format",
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
                required: "Please enter e-mail address",
                emailValidation: 'Please enter a valid e-mail address',
            },
            cand_email:{
                required: "Please enter e-mail id",
                emailValidation: 'Please enter a valid e-mail id',
            },
            uacc_ext_user_exp_year: {
                required: "Please select experience year",
            },
            uacc_ext_user_exp_month: {
                required: "Please select experience month",
            },
            uacc_ext_contact_no1: {
                required: "Please enter contact number",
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
                required: "Please enter father contact number",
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
            uacc_gender:{
                required : "Please select gender",
            },
            uacc_ext_add2:{
                required: "Please enter present address",
            },
            uacc_ext_add1:{
                required: "Please enter permenant address",
            },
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
            uacc_ext_pan_name: {
                required: "Please enter pan card name",
                alpha: "The pan card name may only contain letters and spaces.",
            },  
            uacc_ext_pan_no: {
                required: "Please enter pan card number",
                pan_number: "The pan number may only contain letters, number, dash(-) and spaces",
                minlength: jQuery.validator.format("At least {0} character required"),
                maxlength: jQuery.validator.format("Maximum {0} character allowed"),
            },
            uacc_ext_adhaar_card_name: {
                required: "Please enter aadhar card name",
                alpha: "The aadhar card name may only contain letters and spaces.",
            }, 
            uacc_ext_adhaar_card: {
                required: "Please enter aadhar card number",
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
            is_skill_available:{
                required: "Please enter three skills mandatory",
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
                required: "Please enter bank account name",
                alpha: "The name may only contain letters and spaces."
            },
            uacc_ext_bank_name: {
                required: "Please enter bank name",
            },
            uacc_ext_bank_branch_name: {
                required: "Please enter branch name",
            },
            uacc_ext_bank_acc_no: {
                required: "Please enter account no",
            },
            uacc_ext_bank_isfc_code: {
                required: "Please enter ifsc code",
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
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

        $(".emp-mask").inputmask({"mask": "AAA-99999999"}).blur(function() {
            //console.log("blur");
               $('.emp-mask').inputmask({ "placeholder": "" });
            });
        $(".pan-mask").inputmask({"mask": "AAAAA9999A"});
        $(".adhaar-mask").inputmask({"mask": "9999-9999-9999"});

        var des = $('#uacc_ext_designation').find(":selected").text();
        $(".des").html(des);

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

        var delete_user_id = null;
        var delete_user_row = null;
        var delete_table_select = null;
        var delete_user_id_q = null;
        var delete_user_row_q = null;
        var delete_table_select_q = null;
        var delete_user_id_c = null;
        var delete_user_row_c = null;
        var delete_table_select_c = null;

        $("#uacc_ext_deduction_end_date").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });

        // Display date dropdowns
        /*$('#exp_period').daterangepicker({
            showDropdowns: true,
            opens: "left",
            applyClass: 'bg-slate-600',
            cancelClass: 'btn-default'
        });*/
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
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false
            },
            function(){
               if (typeof delete_user_id_q != "undefined" && delete_user_id_q != null && typeof delete_user_row_q != "undefined" && delete_user_row_q != null) {
                    var url = delete_qualification + '/'+delete_user_id_q;
                    //console.log(url);
                    $.ajax({
                        url: url,
                        type: "GET",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            //console.log(returnData);
                            if (typeof returnData != "undefined") {
                                if (returnData.is_success) {

                                    delete_user_row_q.remove();
                                    //show_stack('success',returnData.msg_string);
                                    swal({
                                        title: returnData.msg_string,
                                        confirmButtonColor: "#66BB6A",
                                        type: "success"
                                    });
                                    var quli_error_count = $('#add_emp_quli_error_count').val();
                                    quli_error_count--;
                                    var store = $('#add_emp_quli_error_count').val(quli_error_count);
                                } else {
                                    //show_stack('warning',returnData.msg_string);
                                    swal({
                                        title: returnData.msg_string,
                                        confirmButtonColor: "#FF7043",
                                        type: "warning"
                                    });
                                }
                            } else {
                                //show_stack('error','Server encounter an error');
                                swal({
                                    title: "Server encounter an error",
                                    confirmButtonColor: "#2196F3",
                                    type: "error"
                                });
                            }

                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                           //show_stack('error','Server encounter an error');
                           swal({
                                title: "Server encounter an error",
                                confirmButtonColor: "#2196F3",
                                type: "error"
                            });
                        },
                        complete: function () {
                            $(this).removeAttr("disabled");
                        }
                    });
                }
            });
        });


        $(document).on('click','.dlt-cred', function() {
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false
            },
            function(){
               if (typeof delete_user_id_c != "undefined" && delete_user_id_c != null && typeof delete_user_row_c != "undefined" && delete_user_row_c != null) {
                    var url = delete_cred + '/'+delete_user_id_c;
                    $.ajax({
                        url: url,
                        type: "GET",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            //console.log(returnData);
                            if (typeof returnData != "undefined") {
                                if (returnData.is_success) {

                                    delete_user_row_c.remove();
                                    //show_stack('success',returnData.msg_string);
                                    swal({
                                        title: returnData.msg_string,
                                        confirmButtonColor: "#66BB6A",
                                        type: "success"
                                    });
                                } else {
                                    //show_stack('warning',returnData.msg_string);
                                    swal({
                                        title: returnData.msg_string,
                                        confirmButtonColor: "#FF7043",
                                        type: "warning"
                                    });
                                }
                            } else {
                                //show_stack('error','Server encounter an error');
                                swal({
                                    title: "Server encounter an error",
                                    confirmButtonColor: "#2196F3",
                                    type: "error"
                                });
                            }

                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                           //show_stack('error','Server encounter an error');
                           swal({
                                title: "Server encounter an error",
                                confirmButtonColor: "#2196F3",
                                type: "error"
                            });
                        },
                        complete: function () {
                            $(this).removeAttr("disabled");
                        }
                    });
                }
            });
        });

        $(document).on('click','.dlt-we', function() {
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false
            },
            function(){
               if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null) {
                var url = delete_work_exp + '/'+delete_user_id;
                //console.log(url);
                    $.ajax({
                        url: url,
                        type: "GET",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            //console.log(returnData);
                            if (typeof returnData != "undefined") {
                                if (returnData.is_success) {

                                    delete_user_row.remove();
                                    //show_stack('success',returnData.msg_string);
                                    swal({
                                        title: returnData.msg_string,
                                        confirmButtonColor: "#66BB6A",
                                        type: "success"
                                    });
                                    var experi_error_count = $('#work_exp_error_count_record').val();
                                    experi_error_count--;
                                    var store = $('#work_exp_error_count_record').val(experi_error_count);
                                } else {
                                    //show_stack('warning',returnData.msg_string);
                                    swal({
                                        title: returnData.msg_string,
                                        confirmButtonColor: "#FF7043",
                                        type: "warning"
                                    });
                                }
                            } else {
                                //show_stack('error','Server encounter an error');
                                swal({
                                    title: "Server encounter an error",
                                    confirmButtonColor: "#2196F3",
                                    type: "error"
                                });
                            }

                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                           //show_stack('error','Server encounter an error');
                           swal({
                                title: "Server encounter an error",
                                confirmButtonColor: "#2196F3",
                                type: "error"
                            });
                        },
                        complete: function () {
                            $(this).removeAttr("disabled");
                        }
                    });
                }
            });
        });



        $(".add-qua").on("click", function () {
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
            var url = add_qualification;
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    uacc_id : uacc_id,
                    course_name : course_name,
                    board_name : board_name,
                    passing_year : passing_year,
                    perce : perce
                },
                beforeSend: function () {
                    $(".add-qua").attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    //console.log(returnData);
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {
                            $("#not_qua_avail").remove();
                            var markup = "<tr data-id='"+ returnData.id +"'><td>" + course_name + "</td><td>" + board_name + "</td><td>" + passing_year + "</td><td>" + perce + " % </td><td><ul class='icons-list'><li><i class='icon-bin dlt-qua text-danger font-lg'></i></li></ul></td></tr>";
                            $(".table-qua").append(markup);
                            //$("#course_name").val("").trigger('change');
                            $("#course_name").val($("#course_name option:first").text()).trigger('change');
                            $('#board_name').val("");
                            $('#passing_year').val("");
                            $('#perce').val("");
                            var quli_error_count = $('#add_emp_quli_error_count').val();
                            quli_error_count++;
                            var store = $('#add_emp_quli_error_count').val(quli_error_count);

                            $("#add_emp_quli_error_count-error").remove();
                           // $("#course_name").val("").trigger('change');
                            show_stack('success',returnData.msg_string);
                        } else {
                            show_stack('warning',returnData.msg_string);
                        }
                    } else {
                        show_stack('error','Server encounter an error');
                    }

                },
                error: function (xhr, ajaxOptions, thrownError) {
                   show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $(".add-qua").removeAttr("disabled");
                }
            });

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
                 error =  true;
                 $("html, body").animate({ scrollTop: $(document).height() }, 1000);
            }

            if(!$.trim(user_name)) {
              
                $('#user_name').after('<div class="text-error">Please enter username</div>');
                 error =  true;
                $("html, body").animate({ scrollTop: $(document).height() }, 1000);
            }

            if(!$.trim(password)) {
              
                $('#password').after('<div class="text-error">Please enter password</div>');
                 error =  true;
                 $("html, body").animate({ scrollTop: $(document).height() }, 1000);
            }

            if(!$.trim(description)) {
              
                $('#description').after('<div class="text-error">Please enter description</div>');
                 error =  true;
                 $("html, body").animate({ scrollTop: $(document).height() }, 1000);
            }

            if(error == false){
              
            $(".text-error").remove();
            var url = add_cred;
            $.ajax({
                url: url,
                type: "POST",
                data: {   
                    title : title,
                    uacc_id : uacc_id,
                    user_name : user_name,
                    password : password,
                    description : description
                },
                beforeSend: function () {
                    $(".add-cred").attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    //console.log('1111');
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {

                            var markup = "<tr data-id='"+ returnData.id +"'><td>" + title + "</td><td>" + user_name + "</td><td>" + password + "</td><td>" + description + "</td><td><ul class='icons-list'><li><i class='icon-bin dlt-cred text-danger font-lg'></i></li></ul></td></tr>";
                            $(".table-credentials").append(markup);
                            $('#title').val("");
                            $('#user_name').val("");
                            $('#password').val("");
                            $('#description').val("");
                            show_stack('success',returnData.msg_string);
                        } else {
                            show_stack('warning',returnData.msg_string);
                        }
                    } else {
                        show_stack('error','Server encounter an error');
                    }

                },
                error: function (xhr, ajaxOptions, thrownError) {
                   show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $(".add-cred").removeAttr("disabled");
                }
            });

            }

        });



         $(".add-we").on("click", function () {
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

            var url = add_work_exp;
            // console.log(cand_id);
            // return false;
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    uacc_id : uacc_id,
                    company : company,
                    designation : designation,
                    exp_period : exp_period,
                    salary : salary,
                    reason_for_leave: reason_for_leave,
                    company_contact_details: company_contact_details,
                    hr_email_id: hr_email_id,
                    reporting_manager_name_id: reporting_manager_name_id
                },
                beforeSend: function () {
                    $(".add-we").attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    //console.log(returnData);
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {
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
                            var exp_tag = "<a  data-id='"+returnData.id+"' class='custom-arrow-link' href='javascript:void(0)'><i class='custom-arrow-report icon-arrow-right22 exp-a-icon'></i></a>";

                            var exp_result = exp_period.split(" ");
                            var start_date = exp_result[0];
                            start_date = moment(start_date, "DD-MM-YYYY").format('DD-MMM-YYYY');
                            var end_date = exp_result[2];
                            end_date = moment(end_date, "DD-MM-YYYY").format('DD-MMM-YYYY');
                            var exp_range = start_date+" to "+end_date;

                            var hidden_tr = "<tr class='test' id='ex_inner_content_"+returnData.id+"' style='display: none;'><td colspan='5'><div class='panel-body'><p>Company Name:  <b>"+company+"</b></p><p>Designation:  <b>" + designation + "</b></p><p>Salary PM:  <b>" + salary + "</b></p><p>From To Date:  <b>" + exp_range + "</b></p><p>Reason For Leave:  <b>" + reason_for_leave + "</b></p><p>Company Contact Details:  <b>" + company_contact_details + "</b></p><p>HR Email:  <b>" + hr_email_id + "</b></p><p>Reporting Manager Name and Email:  <b>" + reporting_manager_name_id + "</b></p></div></td></tr>";
                            var markup = "<tr data-id='" + returnData.id + "'  class='emp_user_tr_cls' id='ex_tr_" + returnData.id + "' ><td>"+exp_tag+"</td><td>" + company + "<br/>" + designation + "</td><td>" + salary + "</td><td>" + exp_range + "</td><td><ul class='icons-list text-center'><li><i class='icon-bin dlt-we text-danger font-lg'></i></li></ul></td></tr>"+hidden_tr;
                            $("#not_exp_avail").remove();
                            $(".table-we").append(markup);
                            $('#comapny').val("");
                            $('#designation').val("");
                            $('#exp_period').val("");
                            $('#salary').val("");
                            $('#reason').val("");
                            $('#company_contact_details').val("");
                            $('#hr_email_id').val("");
                            $('#reporting_manager_name_id').val("");

                            var experience_error_count = $('#work_exp_error_count_record').val();
                            experience_error_count++;
                            var store = $('#work_exp_error_count_record').val(experience_error_count);

                            $("#work_exp_error_count_record-error").remove();

                            show_stack('success',returnData.msg_string);
                            setTimeout(function(){$('.alert.bg-success').remove();},2000);
                        } else {
                            show_stack('warning',returnData.msg_string);
                        }
                    } else {
                        show_stack('error','Server encounter an error');
                    }

                },
                error: function (xhr, ajaxOptions, thrownError) {
                   show_stack('error','Server encounter an error');
                },
                complete: function () {
                    $(".add-we").removeAttr("disabled");
                }
            });

        }

        });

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

        $("#uacc_anniversary_dt").datetimepicker({  /**Add Anniversary Date Picker */
            format: 'DD-MM-YYYY',
            useCurrent: false,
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

        $("#uacc_ext_next_increment_date").datetimepicker({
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
            var data_popup = false;
            $(".confirmationDateDiv").hide();
            $(".confirmationDateDiv input").val('');
            var store_uacc_ext_join_status = $("#store_uacc_ext_join_status").val();
            if($(this).val() == 1){
                if(selectConfirmStatus()){
                    $(".confirmationDateDiv").show();
                    $(".probation_leave_cls").hide();
                    $('.emp-status-group').attr('id', 'emp-status-group');
                }
            }
            if($(this).val() == 2){
                data_popup = $(this).attr('data-nopop');
                if(data_popup){
                    $(".probation_leave_cls").show();
                    $('.emp-status-group').attr('id', 'emp-status-group');
                    if(store_uacc_ext_join_status == 3){
                        $(".probation_date_cls").show();
                    }
                    $("#uacc_ext_join_status").removeAttr("data-nopop");   
                }else{
                    if(confirmProbationStatus()){
                        $(".probation_leave_cls").show();
                        $('.emp-status-group').attr('id', 'emp-status-group');
                        if(store_uacc_ext_join_status == 3){
                            $(".probation_date_cls").show();
                        }
                    }
                }
            }
            if($(this).val() == 3){
                $(".probation_leave_cls").hide();
                $(".confirmationDateDiv").hide();
                $('#emp-status-group').removeAttr('id');
            }
        });

        $(document).on('click','.employment-info-header',function(){
            var status_val = $('#uacc_ext_join_status').val();
            if(status_val == 1 || status_val == 2){
                $('.emp-status-group').attr('id', 'emp-status-group');
            }else if(status_val == 3){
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

        $(document).on('change', '#anniversaty_dt', function() { /** Add By default disabled Anniversary Date */
            if ($('#anniversaty_dt').is(':checked')){ 
                $('#uacc_anniversary_dt').attr('readonly',false);    
            }
            else{
                $('#uacc_anniversary_dt').val('');
                $('#uacc_anniversary_dt').attr('readonly',true);
            }
        }); /**End */

        let getAnni = $("#uacc_anniversary_dt").val();
        if(getAnni){  //uacc_anniversary_dt is checked if getting anniversary date
            $("#anniversaty_dt").prop('checked', true);  // Checks the box
        }

        let address1 = $('#uacc_ext_add1').val();
        let address2 = $('#uacc_ext_add2').val();

        if(address1 == address2){  //adress one is same adress two the check box is checked
            $("#same_address").prop('checked', true);  // Checks the box
        }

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
    }else {
        $('.document_require').slideUp();
        $("#document_submitted_date").val("");
        $("#type_of_document").val("");
        $('.comm_date_div').slideUp();
        $("#doc_return_after").prop('checked', false);
        $( "#uniform-doc_return_after .checked" ).addClass('').removeClass( "checked" );
        $("#committed_doc_return_date").val("");
    }
});

//code start for inactive employee with enter leave application date
//form validation for leave employee date
var is_submit_inactive_btn = false;
var is_cancel = false;
//For Leaving submitted Date
$("#emp_leaving_date").datetimepicker({
    format: 'DD-MM-YYYY',
    widgetPositioning: {
        horizontal: "auto",
        vertical: "bottom"
    }
});
//for inactive modal
$('input[name="emp_leave_check"]').change(function () {
    if ($('input[name="emp_leave_check"]:checked').val() == '1') {
        $('#emp_leave_check_error').remove();
        $('#emp_leaving_date_error').remove();
        $('.leaving_date_div').slideDown();
        $('.other_reason_div').slideUp();
    }
    else {
        $('.leaving_date_div').slideUp();
        $('.other_reason_div').slideDown();
        $('#other_reason_error').remove();
        $('#emp_leave_check_error').remove();
        $("#emp_leaving_date").val("");
    }
});

$(document).on('change keyup blur', '#emp_leaving_date', function () {
    var date_val = $('#emp_leaving_date').val();
    if (date_val) {
        $('#emp_leaving_date_error').remove();
    }
});

$(document).on('change keyup blur', '#other_reason', function(){
    var other_val = $('#other_reason').val();
    if(other_val) {
        $('#other_reason_error').remove();
    }
});

//for inactive popup box
$('#uacc_active').on({
    'switchChange.bootstrapSwitch': function(e, state) {
        if(state == true){
            $("#active-label").removeClass().addClass('check-label-status');
            $("#inactive-label").removeClass().addClass('uncheck-label-status');
        }else{
            $("#active-label").removeClass().addClass('uncheck-label-status');
            $("#inactive-label").removeClass().addClass('check-label-status');
        }

        $(".emp_inactive_btn").attr("disabled", false);
        if ($(this).prop("checked") == false) {
            var selected_id_inactive = $('#user_id').val();
            if (selected_id_inactive) {
                swal({
                        title: "Are you sure you want to inactive employee?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#28a745",
                        confirmButtonText: "Yes",
                        cancelButtonText: "Cancel",
                        closeOnConfirm: false,
                    },
                    function (param) {
                        if (param == false) {
                            $("#uacc_active").bootstrapSwitch('state', true);
                            return false;
                        }  
                        var url = base_url + "user/getUserListofReportingEmp/";
                        var post_data = {
                            "id": selected_id_inactive,
                        };
                        $.ajax({
                            url: url,
                            type: "POST",
                            data: post_data,
                            cache: false,
                            async: false,
                            beforeSend: function () {
                                waitingDialog.show('Please Wait...');
                            },
                            success: function (returnData) {
                                if (returnData.is_success) {
                                    if (returnData.data) {
                                        var userNames = [];
                                        $.each(returnData.data, function (i, item) {
                                            userNames.push("<li class='text-capitalize'>" + returnData.data[i].first_name + " " + returnData.data[i].last_name + "</li>");
                                        })
                                        $(".sa-button-container .cancel").click();
                                        $.confirm({
                                            title: 'First you have to change below employee reporting user',
                                            content: '<h3>Employees Names: </h3><ol type="1"> ' + userNames.join("") + "</ol>",
                                            type: 'red',
                                            typeAnimated: true,
                                            buttons: {
                                                ok: function () {
                                                    $("#uacc_active").bootstrapSwitch('state', true);
                                                }
                                            }
                                        });
                                    } else {
                                        clearInactiveElements();
                                        $(".sweet-alert").hide();
                                        $(".sweet-alert").remove();
                                        $(".sweet-overlay").css("display", "");
                                        $("#body").removeClass("stop-scrolling");
                                        $('#user_inactive_popup').modal('show');
                                    }
                                } else {
                                    show_stack('error', 'Server encounter an error');
                                   $("#uacc_active").bootstrapSwitch('state', true);
                                    //return false;
                                }
                            },
                            error: function (xhr, ajaxOptions, thrownError) {
                                show_stack('error', 'Server encounter an error');
                            },
                            complete: function () {
                                waitingDialog.hide();
                            }
                        });
                    });
            }
        }else if(!is_cancel && $(this).prop("checked") == true){
            swal({
                title: "Are you sure you want to active employee?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    $("#uacc_active").bootstrapSwitch('state', false);
                    return false;
                }
                swal({
                        title: "Employee activated successfully!",
                        confirmButtonColor: "#66BB6A",
                        type: "success"
                    }, function() {
                });
            });
        }
    },
});

//for Block and unblock user
$('#uacc_suspend').on({
    'switchChange.bootstrapSwitch': function(e, state) {
        if(state == true){
            $("#unblock-label").removeClass().addClass('check-label-status');
            $("#block-label").removeClass().addClass('uncheck-label-status');
            swal({
                title: "Are you sure you want to unblock employee?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    $("#uacc_suspend").bootstrapSwitch('state', false);
                    return false;
                }
                swal({
                        title: "Employee unblocked successfully!",
                        confirmButtonColor: "#66BB6A",
                        type: "success"
                    }, function() {
                });
            });
        }else{
            $("#unblock-label").removeClass().addClass('uncheck-label-status');
            $("#block-label").removeClass().addClass('check-label-status');
            swal({
                title: "Are you sure you want to block employee?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: false,
            },
            function(param){
                if(param == false){
                    $("#uacc_suspend").bootstrapSwitch('state', true);
                    return false;
                }
                swal({
                        title: "Employee blocked successfully!",
                        confirmButtonColor: "#66BB6A",
                        type: "success"
                    }, function() {
                });
            });
        }
    },
});

$(".emp_inactive_btn").click(function () {
    $(this).prop('disabled', true);
    var valid_res = true;
    var next_inactive = false;
    var emp_leaving_date;
    var selected_id_inactive = $('#user_id').val();
    if (selected_id_inactive) {
        valid_res = checkInactiveValidation();
        if (valid_res) {
            next_inactive = true;
            $("#user_inactive_popup").modal("hide");
            $("#uacc_active").bootstrapSwitch('state', false);
            is_submit_inactive_btn = true;
            swal({
                    title: "Employee inactivated successfully!",
                    confirmButtonColor: "#66BB6A",
                    type: "success"
                }, function() {
                    is_cancel = false;
            });
            //show_stack('success', "Record inserted successfully");
            //setTimeout(function(){$('.alert.bg-success').remove();},2000);
        } else {
            //$("#uacc_active").prop('checked', true);
            $("#uacc_active").bootstrapSwitch('state', true);
            return false;
        }
    }
});

//inactive employee status
function clearInactiveElements(){
    $('.validation-error-label').remove();
    $("#emp_leave_check").prop('checked', false);
    $(".styled1").prop('checked', false);
    $("#uniform-emp_leave_check .checked").addClass('').removeClass("checked");
    $('#emp_leaving_date').val("");
    $('#other_reason').val("");
    $('.leaving_date_div').slideUp();
    $('.other_reason_div').slideUp();
}

/**Employee inactive jquery validation */
function checkInactiveValidation(){
    var currentIndex_valid = true;
    var docuemp_leave_checkment_needed = $('#emp_leave_check:checked').val();
    if (!$('#emp_leave_check:checked').val()) {
        $("#emp_leave_check_error").remove();
        $('#err_conta').after('<label id="emp_leave_check_error" class="validation-error-label">Please select employee leaving reason </label>');
        currentIndex_valid = false;
    }
    if ($('#emp_leave_check:checked').val() == 1) {
        if (!$('#emp_leaving_date').val()) {
            $("#emp_leave_check_error").remove();
            $("#emp_leaving_date_error").remove();
            $('#emp_leaving_date').after(' <label id="emp_leaving_date_error" class="validation-error-label">Please enter leaving date</label>');
            currentIndex_valid = false;
        }
    }else if($('#emp_leave_check:checked').val() == 2){
        if (!$('#other_reason').val()) {
            $("#other_reason_error").remove();
            $('#other_reason').after(' <label id="other_reason_error" class="validation-error-label">Please enter reason</label>');
            currentIndex_valid = false;
        }
    }
    if (currentIndex_valid == true){
        is_submit_inactive_btn = true;
        $(".emp_inactive_btn").attr("disabled", true);
    }else{
        $(".emp_inactive_btn").attr("disabled", false);
    }
    return currentIndex_valid;
}

$('#user_inactive_popup').on('hidden.bs.modal', function () {
    if (is_submit_inactive_btn != true) {
        is_cancel = true;
        $("#uacc_active").bootstrapSwitch('state', true);
    }else{
        $("#uacc_active").bootstrapSwitch('state', false);
    }
    is_submit_inactive_btn = false;
});
//end code of leave employee and make user status inactive
$(document).ready(function(){
    var emp_edit_onpage = $("#emp_edit_onpage").val();
    if(emp_edit_onpage){
        var areas = Array('offer_note');
        $.each(areas, function (i, area) {
          CKEDITOR.replace( area, {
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
    }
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