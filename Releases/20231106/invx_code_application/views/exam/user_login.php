<?php
$is_login_error = FALSE;
$is_register_error = FALSE;
$is_forget_error = FALSE;
$is_reset_forgotten_password = FALSE;
if (isset($output_data) && !empty($output_data)) {
	$is_login_error = $output_data["is_login_error"];

}
?>
<script type="text/javascript">
    var is_login_error = false;
</script>

<?php
if ($is_login_error) {
	?>
    <script type="text/javascript">
        is_login_error = true;
    </script>
    <?php
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Exam Login | Innvonix Tech Solutions</title>

        <!-- Bootstrap -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>font-awesome/css/font-awesome.min.css" rel="stylesheet">

        <!-- Custom Theme Style -->
        <link href="<?php echo base_url() . "assets/css/"; ?>custom.css" rel="stylesheet">
    </head>
    <body style="background:#F7F7F7;">
        <div class="">
            <a class="hiddenanchor" id="tologin"></a>


            <div id="wrapper">
                <div id="login" class=" form">
                    <section class="login_content">
                        <?php
echo get_msg();
                            // if(isset($_SESSION['success_msg']) && !empty($_SESSION['success_msg'])){
                            //     echo '<div class="alert bg-success alert-styled-left">
                            //             <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>' . $_SESSION['success_msg'] . '</div>';
                            //             $_SESSION['success_msg'] = "";
                            //             unset($_SESSION['success_msg']);
                            // }
                            if(isset($_COOKIE['success_msg']) && !empty($_COOKIE['success_msg'])){
                                echo '<div class="alert bg-success alert-styled-left">
                                        <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>' . $_COOKIE['success_msg'] . '</div>';
                            }
?>
                        <form action="" method="post">
                            <h1>Applicant Login Form</h1>
                            <?php
$is_filed_error = false;
$is_filed_error = form_error('log_username');
?>
                            <div class="item form-group <?php echo ((isset($is_filed_error) && !empty($is_filed_error) && strlen($is_filed_error) > 0) ? "bad" : ""); ?>">
                                <input type="text" class="form-control" placeholder="User Name" required="" name="log_username" id="log_username" />
                            </div>
                            <?php
$is_filed_error = false;
$is_filed_error = form_error('log_password');
?>
                            <div class="item form-group <?php echo ((isset($is_filed_error) && !empty($is_filed_error) && strlen($is_filed_error) > 0) ? "bad" : ""); ?>">
                                <input type="password" class="form-control" placeholder="Password" required="" name="log_password" id="log_password"/>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-default submit" name="login"> Login</button>

                            </div>
                            <div class="clearfix"></div>
                            <div class="separator">
                                <div class="clearfix"></div>
                                <br />
                                <div><p>©2016 All Rights Reserved. Innvonix Tech. Solutions</p>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>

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
                    var url = "<?php echo isset($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : NULL; ?>";
                    if (typeof url !== "undefined" && url !== null)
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


                jQuery(document).ready(function () {

                });
        </script>

    </body>
</html>