
</div>
</div>
<!-- /page content -->

<!-- footer content -->
<footer>
    <div class="pull-right">

    </div>
    <div class="clearfix"></div>
</footer>
<!-- /footer content -->
</div>
</div>

<!-- jQuery -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/js/bootstrap.min.js"></script>
<!-- FastClick -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>fastclick/lib/fastclick.js"></script>
<!-- NProgress -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>nprogress/nprogress.js"></script>
<!-- iCheck -->
<script src="<?php echo base_url() . "assets/vendors/"; ?>iCheck/icheck.min.js"></script>
<script src="<?php echo base_url() . "assets/js/"; ?>moment/moment.min.js"></script>

<script src="<?php echo base_url() . "assets/vendors/"; ?>datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
<script src="<?php echo base_url() . "assets/vendors/"; ?>CodeSeven-toastr/js/toastr.min.js"></script>
<script src="<?php echo base_url() . "assets/js/"; ?>select/select2.full.js"></script>

<script type="text/javascript">
    /**
     * Module for displaying "Waiting for..." dialog using Bootstrap
     *
     * @author Eugene Maslovich <ehpc@em42.ru>
     * http://bootsnipp.com/snippets/featured/quotwaiting-forquot-modal-dialog
     */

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
            /**
             * Opens our dialog
             * @param message Custom message
             * @param options Custom options:
             * 				  options.dialogSize - bootstrap postfix for dialog size, e.g. "sm", "m";
             * 				  options.progressType - bootstrap postfix for progress bar type, e.g. "success", "warning".
             */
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
            /**
             * Closes dialog
             */
            hide: function () {
                $dialog.modal('hide');
            }
        };
    })(jQuery);
</script>
<script type="text/javascript">
    var toast_option_error = "error";
    var toast_option_success = "success";
    var toast_option_warning = "warning";
    var toast_option_info = "info";

    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }
    function display_toast(t1, t2, type)
    {
        if (typeof type != "undefined")
        {
            Command: toastr[type](t1, t2);
        }
    }
    function goBack() {
        var current_url = String("<?php echo current_full_url(); ?>");
        var url = String("<?php echo isset($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : NULL; ?>");

        if ((typeof url !== "undefined" && url !== null) && (current_url != url))
        {
            location.href = url;
            return;
        }
        window.history.back();
    }
    function getParameterByName(name, url) {
        if (!url)
            url = window.location.href;
        name = name.replace(/[\[\]]/g, "\\$&");
        var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
                results = regex.exec(url);
        if (!results)
            return null;
        if (!results[2])
            return '';
        return decodeURIComponent(results[2].replace(/\+/g, " "));
    }


    $(document).ready(function () {
        $(".select").select2({
            allowClear: true
        });
    });
</script>