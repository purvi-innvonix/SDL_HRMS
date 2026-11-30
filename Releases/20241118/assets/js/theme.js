$(document).ready(function(){
    $('.select').select2({
        allowClear: true,
        placeholder: "",
    });
    $(document).on('focus', '.select2', function (e) {
        if (e.originalEvent) {
            var s2element = $(this).siblings('select');
            s2element.select2('open');
            // Set focus back to select2 element on closing.
            s2element.on('select2:closing', function (e) {
                s2element.select2('focus');
           });
        }
    }); 
    $('.select_basic').select2({
        minimumResultsForSearch: Infinity,
    });

    $('.multiselect1').multiselect({
        //nonSelectedText: 'Select',
        clearButton: true,
        onChange: function() {
            $.uniform.update();
        }
    });

    $('div.alert').not('.alert-important').delay(5000).fadeOut(350);
    $('#flash-overlay-modal').modal();
    
    $.extend( true, $.fn.dataTable.defaults, {
        autoWidth: false,
        responsive: true,
        displayLength: 10,
        "lengthMenu": [[10, 20, 50, 100, -1], [10, 20, 50, 100, "All"]],
        dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
        language: {
            search: '<span id="searchData">Search:</span> _INPUT_',
            lengthMenu: '<span>Show:</span> _MENU_',
            //paginate: {'first': 'First', 'last': 'Last', 'next': '<i class="icon-arrow-right13"></i>', 'previous': '<i class="icon-arrow-left12"></i>'}
            paginate: {'first': 'First', 'last': 'Last', 'next': 'Next', 'previous': 'Prev'}
        },
        drawCallback: function () {
            $(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').addClass('dropup');
        },
        preDrawCallback: function () {
            $(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').removeClass('dropup');
        }
    });
});

// *********************************************
    var waitingDialog = waitingDialog || (function ($) {
    'use strict';
    // Creating modal dialog's DOM
    var $dialog = $(
        '<div class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true" style="padding-top:15%; overflow-y:visible;">' +
        '<div class="modal-dialog modal-m">' +
        '<div class="modal-content">' +
        '<div class="modal-header"><h3 style="margin:0;"></h3></div>' +
        '<div class="modal-body">' +
        '<div class="progress progress-striped active" style="margin-bottom:0;"><div class="progress-bar" style="width: 100%"></div></div>' +
        '</div>' +
        '</div></div></div>');
    return {
        show: function (message, options) {
            // Assigning defaults
            if (typeof options === 'undefined') {
                options = {};
            }
            if (typeof message === 'undefined') {
                message = 'Loading';
            }
            var settings = $.extend({
                dialogSize: 'm',
                progressType: '',
                onHide: null // This callback runs after the dialog was hidden
            }, options);
            // Configuring dialog
            $dialog.find('.modal-dialog').attr('class', 'modal-dialog').addClass('modal-' + settings.dialogSize);
            $dialog.find('.progress-bar').attr('class', 'progress-bar');
            if (settings.progressType) {
                $dialog.find('.progress-bar').addClass('progress-bar-' + settings.progressType);
            }
            $dialog.find('h3').text(message);
            // Adding callbacks
            if (typeof settings.onHide === 'function') {
                $dialog.off('hidden.bs.modal').on('hidden.bs.modal', function (e) {
                    settings.onHide.call($dialog);
                });
            }
            // Opening dialog
            $dialog.modal();
        },
        hide: function () {
            $dialog.modal('hide');
        }
    };
    })(jQuery);
    // *********************************************

/* function for display ajax call message  dhrumi 09-05-2018*/
function show_stack(type,msg) {       
    $(".alert-styled-left").remove();
    switch (type) {
        case 'error':
        $('<div class="alert bg-danger alert-styled-left alert-important"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+msg+'</div>').insertBefore('.ajax-alert');
        break;

        case 'success':
        $('<div class="alert bg-success alert-styled-left"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+msg+'</div>').insertBefore('.ajax-alert');
        break;

        case 'warning':
        $('<div class="alert bg-warning alert-styled-left alert-important"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+msg+'</div>').insertBefore('.ajax-alert');
        break;
    }
}