$(function () {


    // Table setup
    // ------------------------------
    // Setting datatable defaults
    $.extend($.fn.dataTable.defaults, {
        autoWidth: false,
        responsive: true,
        displayLength: 10,
        /*columnDefs: [{ 
         orderable: false,
         width: '100px',
         targets: [ 8 ]
         }],*/
        dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
        language: {
            search: '<span>Search:</span> _INPUT_',
            lengthMenu: '<span>Show:</span> _MENU_',
            paginate: {'first': 'First', 'last': 'Last', 'next': '&rarr;', 'previous': '&larr;'}
        },
        drawCallback: function () {
            $(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').addClass('dropup');
        },
        preDrawCallback: function () {
            $(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').removeClass('dropup');
        }
    });

    // Basic
    $('.select').select2();

    $('.select_basic').select2({
        minimumResultsForSearch: Infinity,
    });

    // Styled form components
    // ------------------------------

    // Checkboxes, radios
    // $(".styled").uniform({radioClass: 'choice'});

    // // File input
    // $(".file-styled").uniform({
    //     fileButtonClass: 'action btn btn-primary'
    // });

    // Floating labels
    var onClass = "on";
    var showClass = "is-visible";

    // Setup
    $("input:not(.token-input):not(.bootstrap-tagsinput > input), textarea, select").on("checkval change", function () {
        // Define label
        var label = $(this).parents('.form-group-material').children(".control-label");

        // Toggle label
        if (this.value !== "") {
            label.addClass(showClass);
        }
        else {
            label.removeClass(showClass).addClass('animate');
        }
    }).on("keyup", function () {
        $(this).trigger("checkval");
    }).trigger("checkval").trigger('change');

    // Remove animation on page load
    $(window).on('load', function() {
        $(".form-group-material").children('.control-label.is-visible').removeClass('animate');
    });

    $('.multiselect').multiselect({
        nonSelectedText: 'Select',
        clearButton: true,
        /*includeSelectAllOption: true,
        onSelectAll: function() {
            $.uniform.update();
        },*/
        onChange: function() {
            $.uniform.update();
        }
    });

    // $(window).scroll(function() {    
    //     var scroll = $(window).scrollTop();
    //     console.log($(window).height());
    //     console.log(scroll);
    //     if (scroll >= 60) {
    //         $(".main-navbar").addClass("navbar-fixed-top");
    //     } else {
    //         $(".main-navbar").removeClass("navbar-fixed-top");
    //     }
    // });

    //Function to animate slider captions 
    function doAnimations( elems ) {
        //Cache the animationend event in a variable
        var animEndEv = 'webkitAnimationEnd animationend';
        
        elems.each(function () {
            var $this = $(this),
                $animationType = $this.data('animation');
            $this.addClass($animationType).one(animEndEv, function () {
                $this.removeClass($animationType);
            });
        });
    }
    
    //Variables on page load 
    var $myCarousel = $('#carousel-example-generic'),
        $firstAnimatingElems = $myCarousel.find('.item:first').find("[data-animation ^= 'animated']");
        
    //Initialize carousel 
    $myCarousel.carousel();
    
    //Animate captions in first slide on page load 
    doAnimations($firstAnimatingElems);
    
    //Pause carousel  
    $myCarousel.carousel('pause');
    
    
    //Other slides to be animated on carousel slide event 
    $myCarousel.on('slide.bs.carousel', function (e) {
        var $animatingElems = $(e.relatedTarget).find("[data-animation ^= 'animated']");
        doAnimations($animatingElems);
    });  
    $('#carousel-example-generic').carousel({
        interval:3000,
        pause: "false"
    });

});