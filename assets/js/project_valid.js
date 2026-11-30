var getDynamicResponse = false;
$("#basic_detail_part_1_form").validate({
    onkeyup: false,
    ignore: 'input[type=hidden]:not(.hidden), .select2-search__field', // ignore hidden fields
    errorClass: 'validation-error-label',
    successClass: 'validation-valid-label',
    highlight: function (element, errorClass) {
        if ($(element).next().next('span').length) {
            $(element).next().next('span').remove();
            $(element).parent().removeClass('has-error');
        }
        $(element).removeClass(errorClass);

        if ($(element).parents('div').hasClass('tab-pane')) {
            var ids = $(element).parents('div.tab-pane').attr('id');
        } else {
            var ids = $(element).parents('div.tab-pane').attr('id');
        }
    },
    unhighlight: function (element, errorClass) {
        $(element).removeClass(errorClass);
        var ids = $(element).parents('div.tab-pane').attr('id');
    },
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
        else if (element.hasClass('ck-textarea')) {
            error.insertAfter("#cke_project_description");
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
        project_auto_id: {
            required: true,
            projectIdExists: true,
        },
        project_name: {
            required: true,
            projectNameExists: true,
        },
        project_start_date: {
            required: true,
        },
        project_expected_end_date: {
            required: true,
        },
        client_name: {
            required: true,
        },
        'project_lead[]': {
            required: true,
        },
        project_budget: {
            required: true,
        },
        project_description: {
            projectDescriptionValid: true,
        },
        cr_hour_rate: {
            required: true,
        },
        warranty_period: {
            required: true,
        },
        uat_period: {
            required: true,
        },
        account_manager_id: {
            required: true,
        },
    },
    messages: {
        project_auto_id: {
            required: "Please enter project id",
        },
        project_name: {
            required: "Please enter project name",
        },
        project_start_date: {
            required: "Please enter project start date",
        },
        project_expected_end_date: {
            required: "Please enter project end date",
        },
        client_name: {
            required: "Please enter client name",
        },
        'project_lead[]': {
            required: "Please select project lead",
        },
        project_budget: {
            required: "Please enter project budget",
        },
        project_description: {
            projectDescriptionValid: "Please enter description",
        },
        cr_hour_rate: {
            required: "Please enter cr hourly rate",
        },
        warranty_period: {
            required: "Please enter warranty period (in weeks)",
        },
        uat_period: {
            required: "Please enter uat period (in weeks)",
        },
        account_manager_id: {
            required: "Please enter account manager",
        },
    },
    submitHandler: function (form) {
        var checkResult = dynamicFieldValidation();
        if (!checkResult) {
            form.submit();
        }
    }
});
$.validator.addMethod("projectDescriptionValid", function (value, element) {
    var project_description = CKEDITOR.instances.project_description.getData();
    //console.log("project_description: ", project_description);
    return project_description.length > 0;
});

$("#project_save").click(function () { // onclick save button to add dynamic field validation 
    getDynamicResponse = dynamicFieldValidation(); //call dynamicfieldvalidation fun
});

function dynamicFieldValidation() { /* Check client side dynamic field validation */
    sprintErrorStatus = false;
    $(".sprint-name-cls").each(function () {
        var dataId = $(this).closest(".sprint-contain").attr("data-id");
        var sprint_name = $(this).val();
        if (!sprint_name) {
            sprintErrorStatus = true;
            $("#sprint-name-err-" + dataId).html("Please enter sprint");
        }
    });

    $(".sprint-duration-cls").each(function () {
        var dataId = $(this).closest(".sprint-contain").attr("data-id");
        var duration = $(this).val();
        if (!duration) {
            sprintErrorStatus = true;
            $("#sprint-duration-err-" + dataId).html("please enter duration in weeks");
        }
    });

    $(".select").each(function () {
        var dataId = $(this).closest(".sprint-contain").attr("data-id");
        var payment_release = $(this).val();
        if (!payment_release) {
            sprintErrorStatus = true;
            $("#payment-err-" + dataId).html("please select release payment");
        }
    });
    return sprintErrorStatus;
} /* END FUN.. */
