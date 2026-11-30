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
$(document).ready(function() {
    // TODO: This is some kind of easy fix, maybe we can improve this
    $RIGHT_COL.css('min-height', $(window).height());

    var setContentHeight = function () {
        // reset height
        //$RIGHT_COL.css('min-height', $(window).height());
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
$(window).load(function(){
    $LEFT_COL.css('min-height', $BODY.height());
});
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
// /Panel toolbox

// Tooltip
$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
});
// /Tooltip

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
           $(this).css('border','3px solid red'); 
          $('#register').attr('disabled','disabled');
         
        }
    });

// question addmin form js
    $('#question_adding_form').on('change','.form-control',function(){
       $(this).removeAttr('style');
    });
    $('#question_adding_form').on('focus','.validate_table_ques',function(){
        if($(this).val() == ''){
           $(this).css('border','3px solid red'); 
          $('#ques_add').attr('disabled','disabled');
         
        }else{
            $('#ques_add').removeAttr('disabled');
        }
    });
    $('#question_adding_form').on('change','.validate_table_ques',function(){
        if($(this).val() == ''){
           $(this).css('border','3px solid red'); 
          $('#ques_add').attr('disabled','disabled');
         
        }else{
            $('#ques_add').removeAttr('disabled');
        }
    });

     $('#question_adding_form').on('change','.answer_select',function(){
        var selected_opt = $(this).parent().next().find('.validate_table_ques').val();
        $(this).val(selected_opt); 
        var c = 0;
        $('#options').find('.answer_select').each(function(){
                if($(this).prop('checked') == true)
                {
                    c++;   
                }
        });
        // console.log(c);
        if(c==0){
            if($('#ques_add').attr('disabled'))
            {
                $('#ques_add').attr('disabled','disabled');
            }
        }else{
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
function validate_question_form(frm)
{
    if($('#dept').prop('selectedIndex') == 0){
        $('#dept').css('border','3px solid red');
        frm.dept.focus = true;
        return false;
    }
    else if($('#que_type').prop('selectedIndex') == 0){
    $('#que_type').css('border','3px solid red');
        frm.que_type.focus = true;
        return false;
    }
    else if(frm.question_text.value == ''){
        $('#question_text').css('border','3px solid red');
        frm.question_text.focus = true;
        return false;
    }
    else{
        return true;
    }
}
function validate(frm){

    if(frm.firstName.value == ''){
   
    $('#firstName').css('border','3px solid red');
    frm.firstName.focus = true;
        return false;
    }
    else if(frm.lastName.value == ''){
   
        $('#lastName').css('border','3px solid red');
        frm.lastName.focus = true;
        return false;
    }
    else if(frm.email.value == ''){
   
        $('#email').css('border','3px solid red');
        frm.lastName.focus = true;
        return false;
    }
    else if(frm.contactno.value == ''){
        $('#contactno').css('border','3px solid red');
        frm.contactno.focus = true;
        return false;
    }
    else if(frm.address.value == ''){
      
        $('#address').css('border','3px solid red');
        frm.address.focus = true;
        return false;
    }
    else if(frm.per_address.value == ''){
      
        $('#per_address').css('border','3px solid red');
        frm.per_address.focus = true;
        return false;
    }
    else if($('#cand_level').prop('selectedIndex') == 0){
      
        $('#cand_level').css('border','3px solid red');
        frm.cand_level.focus = true;
        return false;
    }
   else if($('#Applied_for').prop('selectedIndex') == 0){
  
        $('#Applied_for').css('border','3px solid red');
        frm.Applied_for.focus = true;
        return false;
    }
    else if($('#exp_year').prop('selectedIndex') == 0){
      
        $('#exp_year').css('border','3px solid red');
        frm.exp_year.focus = true;
        return false;
    }
    else if($('#exp_month').prop('selectedIndex') == 0){
        $('#exp_month').css('border','3px solid red');
        frm.exp_month.focus = true;
        return false;
    }
    else if(frm.current_ctc.value == ''){
       
        $('#current_ctc').css('border','3px solid red');
        frm.current_ctc.focus = true;
        return false;
    }
    else if(frm.expected_ctc.value == ''){
        
        $('#expected_ctc').css('border','3px solid red');
        frm.expected_ctc.focus = true;
        return false;
    }else if(frm.notice_period.value == ''){
      
        $('#notice_period').css('border','3px solid red');
        frm.notice_period.focus = true;
        return false;
    }else if(frm.mstatus.value == ''){
      
        $('#mstatus').css('border','3px solid red');
        frm.mstatus.focus = true;
        return false;
    }else if(frm.dob.value == ''){
      
        $('#dob').css('border','3px solid red');
        frm.dob.focus = true;
        return false;
    }else if($('#fcompany').val() == ''){
       
        $('#fcompany').css('border','3px solid red');
        //frm.comapny.focus = true;
        return false;
    }else if($('#fdesignation').val() == ''){
       
        $('#fdesignation').css('border','3px solid red');
        //frm.designation.focus = true;
        return false;
    }else if($('#fformto').val() == ''){
     
        $('#fformto').css('border','3px solid red');
        //frm.fromto.focus = true;
        return false;
    }else if($('#fsalary').val() == ''){
        
        $('#fsalary').css('border','3px solid red');
        //frm.salary.focus = true;
        return false;
    }else if($('#freason').val() == ''){
       
        $('#freason').css('border','3px solid red');
        frm.reason.focus = true;
        return false;
    }
    else{
        return true;
    }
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
/*

function static_button(){
    $('.static-footer-btn').removeClass('sticky');
    // console.log("body size="+$("body").height());
    // console.log("window size="+$(window).height());
    // console.log("content size="+$(".x_panel").height());
    if ($("body").height() > $(window).height() && $(window).height() < $(".x_panel").height()) {
        $('.static-footer-btn').addClass('sticky');
    }
}
$(window).on('load ',function(){
    setTimeout(function(){
       static_button(); 
    }, 500);    
});
$(window).on('resize',function(){
    static_button();
});

*/