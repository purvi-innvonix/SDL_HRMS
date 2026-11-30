$(function () {
    
    $.validator.addMethod("alpha", function(value, element) {
        return this.optional(element) || value == value.match(/^[a-zA-Z][\sa-zA-Z]*/);
    });
    $.validator.addMethod("emailValidation", function (value, element) {
        return this.optional(element) || /^[+a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i.test(value);
    });
    $(".form-validate").validate({
        ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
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

            if ($("#colored-justified-tab4").find('.validation-error-label').length == 1){
                $(".cred-header").addClass('tab-error');
            }     
            if ($("#colored-justified-tab4").find('.validation-error-label').length == 0){
                $(".cred-header").removeClass('tab-error');
            }
            
            if ($("#colored-justified-tab1").find('.validation-error-label').length == 1){
                $(".general-header").addClass('tab-error');
            }
            if ($("#colored-justified-tab1").find('.validation-error-label').length == 0){
                $(".general-header").removeClass('tab-error');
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
            last_name: {
                required: true,
                alpha:true,
                minlength:2,
                maxlength:20
            },
            uacc_ext_dept_id: {
                required: true,
            },
            probation_leave: {
                required: true,
            },
            'user_group[]': {
                required:true,
            },
            hrm_card_id: {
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
            uacc_ext_add2:{
                required: true,
            },
            uacc_ext_add1:{
                required: true,
            },
            uacc_ext_pan_no: {
                required: true,
                pan_number:true,
                minlength: 2,
                maxlength: 10,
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
            /*uacc_ext_account_open_project_username:{
                required: true,
            },
            uacc_ext_account_open_project_password:{
                required: true,
            },
            uacc_ext_account_spark_username:{
                required: true,
            },
            uacc_ext_account_spark_password:{
                required: true,
            },
            uacc_ext_account_email_username:{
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
            last_name: {
                required: "Please enter last name",
                alpha: "The last name may only contain letters and spaces.",
                minlength: jQuery.validator.format("At least {0} characters required"),
                maxlength: jQuery.validator.format("Maximum {0} characters allowed")
            },
            uacc_ext_dept_id: {
                required: "Please select department",
            },
            probation_leave: {
                required: "Please enter probation leave",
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
                required: "Please enter e-mail address",
                emailValidation: 'Please enter a valid e-mail address',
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
            uacc_ext_pan_no: {
                required: "Please enter pan number",
                pan_number: "The pan number may only contain letters, number, dash(-) and spaces",
                minlength: jQuery.validator.format("At least {0} character required"),
                maxlength: jQuery.validator.format("Maximum {0} character allowed"),
            },  
            uacc_ext_deduction_rate:{
                digits: "Enter only numeric value",
            },
            /*uacc_ext_account_open_project_username:{
                required: "Please enter username",
            },
            uacc_ext_account_open_project_password:{
                required: "Please enter password",
            },
            uacc_ext_account_spark_username:{
                required: "Please enter username",
            },
            uacc_ext_account_spark_password:{
                 required: "Please enter password",
            },
            uacc_ext_account_email_username:{
                required: "Please enter username",
            },
            uacc_ext_account_email_password:{
                 required: "Please enter password",
            },*/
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
        var cred_count = 0;

        $("#uacc_ext_deduction_end_date").datetimepicker({
            format: 'MM-YYYY',
            //minDate:new Date(),
        });

         var countChecked = function () {
            
        var n = $("#uacc_ext_deduction_policy").is(":checked");
        // console.log(n);
            if (n >= 1) {
                $("#deduction_info").css({
                    "display": "block"
                });
            } else {
                $("#deduction_info").css({
                    "display": "none"
                });
            }
        };
        countChecked();
        $("#uacc_ext_deduction_policy").on("click", countChecked);

       $(document).on('focus',"#exp_period", function(){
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
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false
            },
            function(){
               if (typeof delete_user_id_q != "undefined" && delete_user_id_q != null && typeof delete_user_row_q != "undefined" && delete_user_row_q != null) {
                    var url = delete_qualification + '/'+delete_user_id_q;
                    // console.log(url);
                    $.ajax({
                        url: url,
                        type: "GET",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            // console.log(returnData);
                            if (typeof returnData != "undefined") {
                                if (returnData.is_success) {

                                    delete_user_row_q.remove();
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


        $(document).on('click','.dlt-cred', function() {
            swal({
                title: "Are you sure you want to delete?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false
            },
            function(){
               if (typeof delete_user_id_c != "undefined" && delete_user_id_c != null && typeof delete_user_row_c != "undefined" && delete_user_row_c != null) {
                    var url = delete_credentials + '/'+delete_user_id_c;
                    $.ajax({
                        url: url,
                        type: "GET",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            // console.log(returnData);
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
                confirmButtonColor: "#EF5350",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel pls!",
                closeOnConfirm: false
            },
            function(){
               if (typeof delete_user_id != "undefined" && delete_user_id != null && typeof delete_user_row != "undefined" && delete_user_row != null) {
                var url = delete_work_exp + '/'+delete_user_id;
                // console.log(url);
                    $.ajax({
                        url: url,
                        type: "GET",
                        beforeSend: function () {
                            $(this).attr('disabled', 'disabled');
                        },
                        success: function (returnData) {
                            // console.log(returnData);
                            if (typeof returnData != "undefined") {
                                if (returnData.is_success) {

                                    delete_user_row.remove();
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


        $(".add-qua").on("click", function () {
            var course_name = $("#course_name").val();
            var board_name = $("#board_name").val();
            var passing_year = $("#passing_year").val();
            var perce = $("#perce").val();
            var error = false;
            $(".text-error").remove();
            
            
            if(!$('#course_name').val()) {
               
                $('.qualification .select2').after('<div class="text-error">Please select course</div>');
                error =  true;
            }

            if(!$.trim(board_name)) {
                
                $('#board_name').after('<div class="text-error">Please enter board</div>');
                 error =  true;
            }

            if(!$.trim(passing_year)) {
                
                $('#passing_year').after('<div class="text-error">Please enter year</div>');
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
                
                $('#perce').after('<div class="text-error">Please enter percentage</div>');
                 error =  true;
            }
            else{
                if(perce <= 0){
                    
                    $('#perce').after('<div class="text-error">Percentage may only contain numbers.</div>');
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
                    cand_id : cand_id,
                    course_name : course_name,
                    board_name : board_name,
                    passing_year : passing_year,
                    perce : perce
                },
                beforeSend: function () {
                    $(this).attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    // console.log(returnData);
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {

                            var markup = "<tr data-id='"+ returnData.id +"'><td>" + course_name + "</td><td>" + board_name + "</td><td>" + passing_year + "</td><td>" + perce + "</td><td><ul class='icons-list'><li><i class='icon-bin dlt-qua text-danger font-lg'></i></li></ul></td></tr>";
                            $(".table-qua").append(markup);
                            $('#course_name').val("");
                            $('#board_name').val("");
                            $('#passing_year').val("");
                            $('#perce').val("");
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
                    $(this).removeAttr("disabled");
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



         $(".add-we").on("click", function () {
            var company = $("#comapny").val();
            var designation = $("#designation").val();
            var exp_period = $("#exp_period").val();
            var salary = $("#salary").val();
            var reason_for_leave = $("#reason").val();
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
                $('#salary').after('<div class="text-error">Please enter salary</div>');
                error =  true;
            }
            else{
                if(salary < 0){
                    
                    $('#salary').after('<div class="text-error">Invalid salary</div>');
                    error =  true;
                }
                var isnum = /^\d+$/.test(salary);
                if(!isnum){
                    $('#salary').after('<div class="text-error">Salary may only contain numbers</div>');
                    error =  true;
                }
            }
            if(!$.trim(reason_for_leave)) {
                
                $('#reason').after('<div class="text-error">Please enter reason for leave</div>');
                 error =  true;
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
                    cand_id : cand_id,
                    company : company,
                    designation : designation,
                    exp_period : exp_period,
                    salary : salary,
                    reason_for_leave : reason_for_leave
                },
                beforeSend: function () {
                    $(this).attr('disabled', 'disabled');
                },
                success: function (returnData) {
                    console.log(returnData);
                    if (typeof returnData != "undefined") {
                        if (returnData.is_success) {

                            var markup = "<tr data-id='"+ returnData.id +"'><td>" + company + "</td><td>" + designation + "</td><td>" + exp_period + "</td><td>" + salary + "</td><td>" + reason_for_leave + "</td><td><ul class='icons-list'><li><i class='icon-bin dlt-we text-danger font-lg'></i></li></ul></td></tr>";
                            $(".table-we").append(markup);
                            $('#comapny').val("");
                            $('#designation').val("");
                            $('#exp_period').val("");
                            $('#salary').val("");
                            $('#reason').val("");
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
                    $(this).removeAttr("disabled");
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

        $("#uacc_ext_join_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });

        $("#uacc_ext_confirmation_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
        });

        $("#uacc_ext_resignation_date").datetimepicker({
            format: 'DD-MM-YYYY',
            useCurrent: false,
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
                 $("#probation_leave").hide();
            }
            if($(this).val() == 2){
                $("#probation_leave").show();
            }
        });


        //Restrict Probation leave like 2.4 is restrict - 25 DEC
        $('#probation_leave').blur(function(){
            //console.log($(this).val());
            var prob_leave = $(this).val();
            var float_val = Math.floor(prob_leave * 2) / 2;
            $(this).val(float_val);
            if(isNaN($(this).val()))
            {
                $(this).val(' ');
                console.log($(this).val());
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

    