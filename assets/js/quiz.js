/**
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var URL = window.location.href.split('?')[0],
    $BODY = $('body'),
    $MENU_TOGGLE = $('#menu_toggle'),
    $SIDEBAR_MENU = $('#sidebar-menu'),
    $SIDEBAR_FOOTER = $('.sidebar-footer'),
    $LEFT_COL = $('.left_col'),
    $RIGHT_COL = $('.right_col'),
    $NAV_MENU = $('.nav_menu'),
    $FOOTER = $('footer');

// Sidebar

$(function() {

    $('#login-form-link').click(function(e) {
        $("#login-form").delay(100).fadeIn(100);
        $("#register-form").fadeOut(100);
        $('#register-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });
    $('#register-form-link').click(function(e) {
        $("#register-form").delay(100).fadeIn(100);
        $("#login-form").fadeOut(100);
        $('#login-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });

});

$(document).ready(function() {
    // TODO: This is some kind of easy fix, maybe we can improve this
    $RIGHT_COL.css('min-height', $(window).height());
    var setContentHeight = function () {
        // reset height
        $RIGHT_COL.css('min-height', $(window).height());

        var bodyHeight = $BODY.height(),
            leftColHeight = $LEFT_COL.eq(1).height() + $SIDEBAR_FOOTER.height(),
            contentHeight = bodyHeight < leftColHeight ? leftColHeight : bodyHeight;

        // normalize content
        contentHeight -= $NAV_MENU.height() + $FOOTER.height();

        $RIGHT_COL.css('min-height', contentHeight);
    };

    $SIDEBAR_MENU.find('a').on('click', function(ev) {
        var $li = $(this).parent();

        if ($li.is('.active')) {
            $li.removeClass('active');
            $('ul:first', $li).slideUp(function() {
                setContentHeight();
            });
        } else {
            // prevent closing menu if we are on child menu
            if (!$li.parent().is('.child_menu')) {
                $SIDEBAR_MENU.find('li').removeClass('active');
                $SIDEBAR_MENU.find('li ul').slideUp();
            }
            
            $li.addClass('active');

            $('ul:first', $li).slideDown(function() {
                setContentHeight();
            });
        }
    });

    // toggle small or large menu
    $MENU_TOGGLE.on('click', function() {
        if ($BODY.hasClass('nav-md')) {
            $BODY.removeClass('nav-md').addClass('nav-sm');
            $LEFT_COL.removeClass('scroll-view').removeAttr('style');

            if ($SIDEBAR_MENU.find('li').hasClass('active')) {
                $SIDEBAR_MENU.find('li.active').addClass('active-sm').removeClass('active');
            }
        } else {
            $BODY.removeClass('nav-sm').addClass('nav-md');

            if ($SIDEBAR_MENU.find('li').hasClass('active-sm')) {
                $SIDEBAR_MENU.find('li.active-sm').addClass('active').removeClass('active-sm');
            }
        }

        setContentHeight();
    });

    // check active menu
    $SIDEBAR_MENU.find('a[href="' + URL + '"]').parent('li').addClass('current-page');

    $SIDEBAR_MENU.find('a').filter(function () {
        return this.href == URL;
    }).parent('li').addClass('current-page').parents('ul').slideDown(function() {
        setContentHeight();
    }).parent().addClass('active');

    // recompute content when resizing
    $(window).smartresize(function(){  
        setContentHeight();
    });
});
// /Sidebar

// Panel toolbox
$(document).ready(function() {
    $('.collapse-link').on('click', function() {
        var $BOX_PANEL = $(this).closest('.x_panel'),
            $ICON = $(this).find('i'),
            $BOX_CONTENT = $BOX_PANEL.find('.x_content');
        
        // fix for some div with hardcoded fix class
        if ($BOX_PANEL.attr('style')) {
            $BOX_CONTENT.slideToggle(200, function(){
                $BOX_PANEL.removeAttr('style');
            });
        } else {
            $BOX_CONTENT.slideToggle(200); 
            $BOX_PANEL.css('height', 'auto');  
        }

        $ICON.toggleClass('fa-chevron-up fa-chevron-down');
    });

    $('.close-link').click(function () {
        var $BOX_PANEL = $(this).closest('.x_panel');

        $BOX_PANEL.remove();
    });
});
//Panel toolbox
    // Tooltip
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        $("#menu_toggle").on('click',function(){
        if($('body').hasClass('nav-sm')){
            $(".nav-sm li.active-sm ul.nav.child_menu").hide();
        }else{
            $(".nav-md li.active ul.nav.child_menu").show();
        }
    });    
});
//Tooltip

// Progressbar
if ($(".progress .progress-bar")[0]) {
    $('.progress .progress-bar').progressbar(); // bootstrap 3
}
// /Progressbar

// Switchery
$(document).ready(function() {
    if ($(".js-switch")[0]) {
        var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
        elems.forEach(function (html) {
            var switchery = new Switchery(html, {
                color: '#26B99A'
            });
        });
    }
});
// /Switchery

// iCheck
$(document).ready(function() {
    if ($("input.flat")[0]) {
        $(document).ready(function () {
            $('input.flat').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });
        });
    }
});
// /iCheck

    // Table
    $('table input').on('ifChecked', function () {
        checkState = '';
        $(this).parent().parent().parent().addClass('selected');
        countChecked();
    });
    $('table input').on('ifUnchecked', function () {
        checkState = '';
        $(this).parent().parent().parent().removeClass('selected');
        countChecked();
    });

    var checkState = '';

    $('.bulk_action input').on('ifChecked', function () {
        checkState = '';
        $(this).parent().parent().parent().addClass('selected');
        countChecked();
    });
    $('.bulk_action input').on('ifUnchecked', function () {
        checkState = '';
        $(this).parent().parent().parent().removeClass('selected');
        countChecked();
    });
    $('.bulk_action input#check-all').on('ifChecked', function () {
        checkState = 'all';
        countChecked();
    });
    $('.bulk_action input#check-all').on('ifUnchecked', function () {
        checkState = 'none';
        countChecked();
    });

    function countChecked() {
        if (checkState === 'all') {
            $(".bulk_action input[name='table_records']").iCheck('check');
        }
        if (checkState === 'none') {
            $(".bulk_action input[name='table_records']").iCheck('uncheck');
        }

        var checkCount = $(".bulk_action input[name='table_records']:checked").length;

        if (checkCount) {
            $('.column-title').hide();
            $('.bulk-actions').show();
            $('.action-cnt').html(checkCount + ' Records Selected');
        } else {
            $('.column-title').show();
            $('.bulk-actions').hide();
        }
    }
    function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
    }

    function isChar(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        // console.log(charCode);
        if (charCode == 8 || charCode == 9 || charCode > 31 && (charCode < 48 || charCode > 57)) {
            return true;
        }
        return false;
    }
    function isPerc(evt){
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)){
            return false;
        }
     
        return true;
    }
    
// Accordion
$(document).ready(function() {
    $(".expand").on("click", function () {
        $(this).next().slideToggle(200);
        $expand = $(this).find(">:first-child");

        if ($expand.text() == "+") {
            $expand.text("-");
        } else {
            $expand.text("+");
        }
    });
    $('.form-control').change(function(){
        $(this).removeAttr('style');
    });
    $('#basic_detail_part_1_form').on('change','.form-control',function(){
        $(this).removeAttr('style');
        $('#register').removeAttr('disabled');
    });
    $('#basic_detail_part_1_form').on('focus','.validate_table',function(){
        if($(this).val() == ''){
            $(this).css('border','1px solid #a94442'); 
            $('#register').attr('disabled','disabled');
        }
    });

    // question addmin form js
    $('#question_adding_form').on('change','.form-control',function(){
       $(this).removeAttr('style');
    });
    $('#question_adding_form').on('focus','.validate_table_ques',function(){
        if($(this).val() == ''){
            $(this).css('border','1px solid #a94442'); 
            $('#ques_add').attr('disabled','disabled');
        }else{
            $('#ques_add').removeAttr('disabled');
        }
    });
    $('#question_adding_form').on('change','.validate_table_ques',function(){
        if($(this).val() == ''){
            $(this).css('border','1px solid #a94442'); 
            $('#ques_add').attr('disabled','disabled');
        }else{
            $('#ques_add').removeAttr('disabled');
        }
    });

    $(document).on('change','#que_type',function(){
        if($(this).val() == "MCQ Multi Choice"){
            $('#s1').removeAttr('required');
             $('#edit_time_text').removeAttr('required');
            $('#options .validate_table_ques').val(''); 
            $('#options .answer_select').attr('checked',false); 
            $("#options").find("tr:gt(0)").remove(); 
            $('#error_select_op').hide(); 
            $('#error_select_update').hide(); 
        }
        if($(this).val() == "MCQ Single Choice"){
            $('#a1').removeAttr('required');
            $('#edit_time_text1').removeAttr('required');
            $('#multi_select .validate_table_ques').val(''); 
            $('#multi_select .answer_select').attr('checked',false);
            $("#multi_select").find("tr:gt(0)").remove();
            $('#error_select_op').hide(); 
            $('#error_select_update').hide();   
        } 
    });

    $(document).on('click','#ques_add',function(){
        $(".validate_table_ques").each(function(){
            result = '';
            $(this).val($(this).val().trim());
        });
        
        var val111 = validate_question_form();
        if(!val111){
            return false;
        }
        $("#ques_add").prop("disabled",true);
        if($('.answer_select:checked').length> 0){
            if($('#que_type').val() == "MCQ Single Choice"){
                $('#s1').attr('required','required');
          
                var selected_opt = $('.answer_select:checked').parent().parent().next().find('.validate_table_ques').val();
                $('.answer_select').val(selected_opt); 
                }
            else{
                var selected_opt = $('.answer_select:checked');
                $('#a1').attr('required','required');
                $(selected_opt).each(function(index,element){
                var val1 = $(element).parent().parent().next().find('.validate_table_ques').val();
                $(element).val(val1);
                    //console.log($(element).val());
                });
            }
            $('#ques_add').removeAttr('disabled');
        }else{
           // $('#ques_add').attr('disabled','disabled');
        }
    });

    $(document).on('click','#ques_update',function(){
        $(".validate_table_ques").each(function(){
            result = '';
            $(this).val($(this).val().trim());
        });

        var val111 = validate_question_form11();
        if(!val111){
            return false;
        }
        $("#ques_add").prop("disabled",true);
        if($('.answer_select:checked').length> 0){
            if($('#que_type').val() == "MCQ Single Choice"){
                $('#edit_time_text').attr('required','required');
                var selected_opt = $('.answer_select:checked').parent().parent().next().find('.validate_table_ques').val();
                $('.answer_select').val(selected_opt); 
            }else{
                var selected_opt = $('.answer_select:checked');
                $('#edit_time_text1').attr('required','required');

                $(selected_opt).each(function(index,element){
                var val1 = $(element).parent().parent().next().find('.validate_table_ques').val();
                $(element).val(val1);
                    //console.log($(element).val());
                });
            }
            $('#ques_add').removeAttr('disabled');
        }
    });
});

// NProgress
if (typeof NProgress != 'undefined') {
    $(document).ready(function () {
        NProgress.start();
    });

    $(window).load(function () {
        NProgress.done();
    });
}
var flag = "1";
function validate_question_form11(frm){
    $('textarea.ckeditor').each(function () {
       var $textarea = $(this);
       $textarea.val(CKEDITOR.instances[$textarea.attr('name')].getData());
    });

   $('#error_select_update').hide();
   $('#question_adding_form').find('div.text-danger').remove();

    if($.trim($('.ckeditor').val()) == ''){
        flag = "0";
        $('#cke_question_text').after('<div class="text-danger">Text is required</div>');
        return false;
    }else if($('#que_type').val() == 'MCQ Single Choice'){
        var cnm = 0;
        $('#options,#options_edit_time').find('input[name="answer_select"]').each(function(){
            if($(this).prop('checked') == true){
              cnm++;
            }
        });
        if(cnm == 0){
            $('#error_select_update').show();
            flag = "0";
            return false;
        }
        $('#error_select_update').hide();
        return true; 
    }else if($('#que_type').val() == 'MCQ Multi Choice'){
        var cnm1 = 0;
        $('#multi_select_edit_time,#multi_select').find('input[name="answer_select_chk[]"]').each(function(){
            if($(this).prop('checked') == true){
              cnm1++;
            }
        });
        if(cnm1 == 0){
            $('#error_select_update').show();
            return false;
            flag = "0";
        }
        $('#error_select_update').hide();
        return true; 
    }else{
        return true;
    }
}

function validate_question_form(){
    $('#question_adding_form').find('div.text-error').remove();
    $('#error_select_op').hide();
    if($('#dept').prop('selectedIndex') == 0){
        $('#input-dpt .select2-selection').after('<div class="text-error">Category is required</div>');
        flag = "0";
        return false;
    }
    else if($('#que_type').prop('selectedIndex') == 0){
        $('#input-typ .select2-selection').after('<div class="text-error">Type is required</div>');
        flag = "0";
        return false;
    }else if($('#question_text').val() == ''){
        $('#cke_question_text').after('<div class="text-error">Text is required</div>');
        flag = "0";
        $('#input-dpt .select2-selection').css('border','1px solid #ccc');
        return false;
    }else if($('#que_type').val() == 'MCQ Single Choice'){
        $('#cke_question_text').css('border','1px solid #ccc');
        var cnm = 0;
        $('#options').find('input[name="answer_select"]').each(function(){
            if($(this).prop('checked') == true){
                cnm++;    
            }
        });
        if(cnm == 0){
            $("#error_select_op").show();                              
            return false;
            flag = "0";
        }
      
        $('#error_select_op').hide();    
        return true;
    }else if($('#que_type').val() == 'MCQ Multi Choice'){
        $('#cke_question_text').css('border','1px solid #ccc');
                   
        var cnm1 = 0;
        $('#multi_select').find('input[name="answer_select_chk[]"]').each(function(){
            if($(this).prop('checked') == true){
                cnm1++;
            }
        });
        if(cnm1 == 0){
            $("#error_select_op").show();  
            return false;
            flag = "0";
        }
        $('#error_select_op').hide();   
        return true;
    }else{
        $('#error_select_op').hide();   
        return true;
    }
}

if(flag == "1"){
    $('#question_adding_form').submit(function(e){
        e.preventDefault();
        this.submit();
        $("#ques_add").prop("disabled",true);
        $("#ques_update").prop("disabled",true);
    });
}

function phonenumber(inputtxt){  
    var phoneno = /^\d{10}$/;  
    if(inputtxt.value.match(phoneno)) {  
        return true;  
    }else{  
        return false;  
    }  
}  
function validate(frm){

    var error = "0";
 
    var Degree = $('.Degree');
    var Board = $('.Board');
    var Year = $('.Year');
    var Percentage = $('.Percentage');

    var Company = $('.Company');
    var Designation = $('.Designation');
    var fromto = $('.fromto');
    var salary = $('.salary');
    var reason = $('.reason');
    var testSalary = /^\d+(\.\d{1,2})?$/;
    var testEmail = /^[A-Za-z0-9._%+-]+@([A-Za-z-]+\.)+[A-Za-z]{2,4}$/i;
    $('#basic_detail_part_1_form').find('div.text-danger').remove();

    if($('#cand_level').prop('selectedIndex') == 3){
        if(frm.current_ctc.value.trim() == ''){
            error = "1";
            $('#current_ctc').css('border','1px solid #a94442');
            $('#current_ctc').after('<div class="text-danger">Current CTC is required</div>');
            frm.current_ctc.focus = true;
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        }

        $(Company).each(function(index,element){
            var Company_val = $(element).val().trim();
            if(Company_val == ""){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">Company is required</div>');
            }
        });

        $(Designation).each(function(index,element){
            var Designation_val = $(element).val().trim();
            if(Designation_val == ""){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">Designation is required</div>');
            }
        });

        $(fromto).each(function(index,element){
            var fromto_val = $(element).val().trim();
            if(fromto_val == ""){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">From - To is required</div>');
            }
        });

        $(salary).each(function(index,element){
            var salary_val = $(element).val().trim();
            if(salary_val == ""){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">Salary is required</div>');
            }
            if (salary_val.match(/[^a-zA-Z0-9 ]/g)){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">Salary is invalid</div>');
            }
        });

        $(reason).each(function(index,element){
            var reason_val = $(element).val().trim();
            if(reason_val == ""){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">Reason is required</div>');
            }
        });          
    }else{
        $(Company).each(function(index,element){
            $(element).css('border','1px solid #ccc');
        });

        $(Designation).each(function(index,element){
            $(element).css('border','1px solid #ccc');
        });

        $(fromto).each(function(index,element){
            $(element).css('border','1px solid #ccc');
        });

        $(salary).each(function(index,element){
            $(element).css('border','1px solid #ccc');
        });

        $(reason).each(function(index,element){
            $(element).css('border','1px solid #ccc');
        });
        $('#current_ctc').css('border','1px solid #ccc');
    }

    if(frm.firstName.value.trim() == ''){
        error = "1";
        $('#firstName').css('border','1px solid #a94442');
        $('#firstName').after('<div class="text-danger">First Name is required</div>');
        frm.firstName.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }
    // if(frm.middleName.value.trim() == ''){
    //     error = "1";
    //     $('#middleName').css('border','1px solid #a94442');
    //     $('#middleName').after('<div class="text-danger">Middle Name is required</div>');
    //     frm.middleName.focus = true;
    //     $('html, body').animate({ scrollTop: 0 }, 'fast');
    // }
    if(frm.lastName.value.trim() == ''){
        error = "1";
        $('#lastName').css('border','1px solid #a94442');
        $('#lastName').after('<div class="text-danger">Last Name is required</div>');
        frm.lastName.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }

    if(frm.email.value.trim() == ''){
        error = "1";
        $('#email').css('border','1px solid #a94442');
        $('#email').after('<div class="text-danger">Email is required</div>');
        frm.email.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }else if (!testEmail.test(frm.email.value.trim())){
        error = "1";
        $('#email').css('border','1px solid #a94442'); 
        $('#email').after('<div class="text-danger">Email is invalid</div>');
        frm.email.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }
    
    if(frm.contactno.value.trim() == ''){
        error = "1";
        $('#contactno').css('border','1px solid #a94442');
        $('#contactno').after('<div class="text-danger">Contact no is required</div>');
        frm.contactno.focus = true;
       $('html, body').animate({ scrollTop: 0 }, 'fast');
    }else if(frm.contactno.value.length < 10 || frm.contactno.value.length > 10 || frm.contactno.value <= 0){
        error = "1";
        $('#contactno').css('border','1px solid #a94442');
        $('#contactno').after('<div class="text-danger">Please enter exactly 10 digits</div>');
        frm.contactno.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }

    if(frm.alternateno.value.trim() != ''){
        if(frm.alternateno.value.length < 10 || frm.alternateno.value.length > 10 || frm.alternateno.value <= 0){
            error = "1";
            $('#alternateno').css('border','1px solid #a94442');
            $('#alternateno').after('<div class="text-danger">Please enter exactly 10 digits</div>');
            frm.alternateno.focus = true;
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        }
    }
    if(frm.address.value.trim() == ''){
        error = "1";
        $('#address').css('border','1px solid #a94442');
        $('#address').after('<div class="text-danger">Present Address is required</div>');
        frm.address.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }

    if(frm.permanentAddress.value.trim() == ''){
        error = "1";
        $('#permanentAddress').css('border','1px solid #a94442');
        $('#permanentAddress').after('<div class="text-danger">Permanent Address is required</div>');
        frm.permanentAddress.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }

    if($('#cand_level').prop('selectedIndex') == 0){
        error = "1";
        $('#cand_level').css('border','1px solid #a94442');
        $('#cand_level').after('<div class="text-danger">Profession is required</div>');
        frm.cand_level.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }

    if($('#exp_year').prop('selectedIndex') == 0){
        error = "1";
        $('#exp_year').css('border','1px solid #a94442');
        $('#exp_year').after('<div class="text-danger">Experience Year is required</div>');
        frm.exp_year.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }
    if($('#exp_month').prop('selectedIndex') == 0){
        error = "1";
        $('#exp_month').css('border','1px solid #a94442');
        $('#exp_month').after('<div class="text-danger">Experience Month is required</div>');
        frm.exp_month.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }
    
    if(frm.expected_ctc.value.trim() == ''){
        error = "1";
        $('#expected_ctc').css('border','1px solid #a94442');
        $('#expected_ctc').after('<div class="text-danger">Expected CTC is required</div>');
        frm.expected_ctc.focus = true;
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    }else if(frm.expected_ctc.value != ''){
        var e1_salary = frm.expected_ctc.value;
        if (e1_salary.match(/^\d+(\.\d{1,2})?$/)){
        }
        else{
            error = "1";
            $('#expected_ctc').css('border','1px solid #a94442');
            $('#expected_ctc').after('<div class="text-danger">Expected CTC is invalid</div>');
            frm.expected_ctc.focus = true;
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        }
    }

    if(frm.current_ctc.value != ''){
        var e_salary = frm.current_ctc.value;
        if (e_salary.match(/^\d+(\.\d{1,2})?$/)){
        }
        else{
            error = "1";
            $('#current_ctc').css('border','1px solid #a94442');
            $('#current_ctc').after('<div class="text-danger">Current CTC is invalid</div>');
            frm.current_ctc.focus = true;
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        }
    }

    if(frm.notice_period.value.trim() == ''){
        error = "1";
        $('#notice_period').css('border','1px solid #a94442');
        $('#notice_period').after('<div class="text-danger">Notice Period is required</div>');
        frm.notice_period.focus = true;
    }
    if(frm.dob.value.trim() == ''){
        error = "1";
        $('#dob').css('border','1px solid #a94442');
        $('#dob').after('<div class="text-danger">Date of Birth is required</div>');
        frm.dob.focus = true;
    }

    if(frm.past_job_challenging.value.trim() == ''){
        error = "1";
        $('#past_job_challenging').css('border','1px solid #a94442');
        $('#past_job_challenging').after('<div class="text-danger">This field is required</div>');
        frm.past_job_challenging.focus = true;
    }

    if(frm.professional_challenge.value.trim() == ''){
        error = "1";
        $('#professional_challenge').css('border','1px solid #a94442');
        $('#professional_challenge').after('<div class="text-danger">This field is required</div>');
        frm.professional_challenge.focus = true;
    }

    if(frm.strength.value.trim() == ''){
        error = "1";
        $('#strength').css('border','1px solid #a94442');
        $('#strength').after('<div class="text-danger">This field is required</div>');
        frm.strength.focus = true;
    }

    if(frm.weaknesses.value.trim() == ''){
        error = "1";
        $('#weaknesses').css('border','1px solid #a94442');
        $('#weaknesses').after('<div class="text-danger">This field is required</div>');
        frm.weaknesses.focus = true;
    }

    if(frm.good_fit_position.value.trim() == ''){
        error = "1";
        $('#good_fit_position').css('border','1px solid #a94442');
        $('#good_fit_position').after('<div class="text-danger">This field is required</div>');
        frm.good_fit_position.focus = true;
    }

    if(frm.work_before.value == 'yes' && frm.explain.value.trim() == ""){
        error = "1";
        $('#plz_explain').css('border','1px solid #a94442');
        $('#plz_explain').after('<div class="text-danger">Field is required</div>');
        frm.work_before.focus = true;
    }
    if(frm.work_fr.value == 'yes' && frm.state_np.value.trim() == ""){
        error = "1";
        $('#nameAndPos').css('border','1px solid #a94442');
        $('#nameAndPos').after('<div class="text-danger">Field is required</div>');
        frm.work_fr.focus = true;
    }

    $(Degree).each(function(index,element){
        var Degree_val = $(element).val();
        if(!Degree_val){
            error = "1";
            $(element).css('border','1px solid #a94442');
            $(element).after('<div class="text-danger">Course is required</div>');
        }
    });

    $(Board).each(function(index,element){
        var Board_val = $(element).val().trim();
        if(Board_val == ""){
            error = "1";
            $(element).css('border','1px solid #a94442');
            $(element).after('<div class="text-danger">Board is required</div>');
        }
    });

    $(Year).each(function(index,element){
        var Year_val = $(element).val().trim();
        if(Year_val == ""){
            error = "1";
            $(element).css('border','1px solid #a94442');
            $(element).after('<div class="text-danger">Year is required</div>');
        }else if(Year_val.length > 4 || Year_val.length < 4 ){
            error = "1";
            $(element).css('border','1px solid #a94442');
            $(element).after('<div class="text-danger">Please enter 4 digits in Year</div>');
        }
    });

    $(Percentage).each(function(index,element){
        var Percentage_val = $(element).val().trim();
        if(Percentage_val == ""){
            error = "1";
            $(element).css('border','1px solid #a94442');
            $(element).after('<div class="text-danger">Percentage is required</div>');
        }else{
            var res = validate_perc(Percentage_val);
            if(!res){
                error = "1";
                $(element).css('border','1px solid #a94442');
                $(element).after('<div class="text-danger">Percentage is invalid</div>');
            }
        }
    });
   
    if(error == "0"){
        $("#loading").show();
        return true;
    }else{
        return false;
    }
}

function validate_perc(x) {
    var n = parseFloat(x);
    if (isNaN(n))
        return false;
    if (n < 1 || n > 100)
        return false;

    return true;
}
/**
 * Resize function without multiple trigger
 * 
 * Usage:
 * $(window).smartresize(function(){  
 *     // code here
 * });
 */
(function($,sr){
    // debouncing function from John Hann
    // http://unscriptable.com/index.php/2009/03/20/debouncing-javascript-methods/
    var debounce = function (func, threshold, execAsap) {
      var timeout;

        return function debounced () {
            var obj = this, args = arguments;
            function delayed () {
                if (!execAsap)
                    func.apply(obj, args);
                timeout = null; 
            }

            if (timeout)
                clearTimeout(timeout);
            else if (execAsap)
                func.apply(obj, args);

            timeout = setTimeout(delayed, threshold || 100); 
        };
    };

    // smartresize 
    jQuery.fn[sr] = function(fn){  return fn ? this.bind('resize', debounce(fn)) : this.trigger(sr); };

})(jQuery,'smartresize');

