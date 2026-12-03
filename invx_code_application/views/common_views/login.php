<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="<?php echo base_url() . 'assets/images/favicon.png'; ?>" type="image/png">
        <title>SDL - HRM : Sports Data Labs</title>

        <link href="https://fonts.googleapis.com/css?family=Work+Sans" rel="stylesheet">
        <link href="<?php echo base_url() . 'assets/limitless_1/css/icons/icomoon/styles.css'; ?>" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url() . 'assets/limitless_1/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url() . 'assets/limitless_1/css/core.css'; ?>" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url() . 'assets/limitless_1/css/components.css'; ?>" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url() . 'assets/limitless_1/css/colors.css'; ?>" rel="stylesheet" type="text/css">

        <!-- Core JS files -->
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/loaders/pace.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/core/libraries/jquery.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/core/libraries/bootstrap.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/loaders/blockui.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/styling/uniform.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/validation/validate.min.js'; ?>"></script>
        <!-- /core JS files -->

        <!-- Theme JS files -->
        <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/core/app.js'; ?>"></script>
        <!-- /theme JS files -->
        <style type="text/css" media="screen">
            body{
                background-color: #ffffff;
            }
            .panel{
                 border-color: transparent;
            }
            .form-group{float: left;width: 100%;}
            .filed_error{
                padding-left: 25px;
                position: relative;
                float: left;
                color: red;
                margin-top: 5px;
            }
            .filed_error:before{
                content: '\ed63';
                font-family: 'icomoon';
                position: absolute;
                top: 2px;
                left: 0;
                display: inline-block;
                line-height: 1;
                -webkit-font-smoothing: antialiased;
                font-size: 16px;
            }
            .invx-logo img{
              max-width: 80%;
            }
            .invx-logo{
                margin: 10px 0 20px;
            }
            .btn-invx,  .btn-invx:hover, .btn-invx:focus, .btn-invx.focus{
                background-color: #007bffdb;
                border-color: #007bffdb;
                color: #ffffff;
                border-radius: 0;
            }
           .content-group b {
               letter-spacing: 0.5px;
            }
            .big-font {
                font-size: -webkit-xxx-large;
                color: #00008b;
                letter-spacing: 1px;

            }
            .login-container .page-container .login-form{
                width: 450px;
            }
            .login-container .page-container{
                padding-top: 0;
            }
            .to_register{
                padding-right: 20px;
            }
            .unsuccess-grey{
                color: grey;
            }
            .unsuccess-red{
                color: red;
            }
            .success-green{
                color: #4CAF50;
            }

            .password_req_div{
                padding-left: 45px;
                border: 1px solid #ddd;
                display: none;
            }
            #reg_password-error{
                display: none;
            }
            .usericonbox {
                position: absolute;
                top: 0px;
                right: 0px;
                width: 114px;
                height: 36px;
                padding-top: 9px;
                border-left: 1px solid #ddd !important;
                /*background-color: #2af;*/
                /*border-top-right-radius: 6px;
                border-bottom-right-radius: 6px;*/
            }

        </style>
        <div class="ajax-alert"></div>

        <?php
$is_login_error = FALSE;
$is_register_error = FALSE;
$is_forget_error = FALSE;
$is_reset_forgotten_password = FALSE;
$is_set_new_password = FALSE;
if (isset($output_data) && !empty($output_data)) {
    $is_login_error = $output_data["is_login_error"];
    $is_register_error = $output_data["is_register_error"];
    $is_forget_error = $output_data["is_forget_error"];
    $is_reset_forgotten_password = $output_data["is_reset_forgotten_password"];
    $is_set_new_password = $output_data["is_set_new_password"];
    $logo_path_url = base_url() . $this->config->item("salary_logo_path");
    $orgLogo = getOrganizationLogo();
    $orgLogoPath = $logo_path_url.$orgLogo;
}
?>
            <script type="text/javascript">
                var is_login_error = false;
                var is_register_error = false;
                var is_forget_error = false;
                var is_reset_forgotten_password = false;
                var is_set_new_password = false;
            </script>

            <?php
if ($is_login_error) {
    ?>
                <script type="text/javascript">
                    is_login_error = true;
                </script>
                <?php
}

if ($is_register_error) {
    ?>
                <script type="text/javascript">
                    is_register_error = true;
                </script>
                <?php
}
if ($is_forget_error) {
    ?>
                <script type="text/javascript">
                    is_forget_error = true;
                </script>
                <?php
}
if ($is_reset_forgotten_password) {
    ?>
                <script type="text/javascript">
                    is_reset_forgotten_password = true;
                </script>
                <?php
}
if ($is_set_new_password) {
    ?>
                <script type="text/javascript">
                    is_set_new_password = true;
                </script>
                <?php
}
?>
    </head>


    <body class="login-container">

        <!-- Page container -->
        <div class="page-container">
            <!-- Page content -->
            <div class="page-content">
                <!-- Main content -->
                <div class="content-wrapper">
                    <!-- Content area -->
                    <div class="content">
                        <div id="login" class=" form">
                            <!-- Simple login form -->
                            <form action="" method="post" class="form-validate">
                                <div class="panel panel-body login-form">
                                    <div class="alert-error">
                                        <?php echo get_msg(); ?>
                                    </div>
                                    <div class="text-center">
                                        <!-- <div class="icon-object border-slate-300 text-slate-300"><i class="icon-reading"></i></div> -->
                                        <div class="invx-logo">
                                            <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo">
                                            <?php /*<img src="<?php echo base_url() . 'assets/images/invx_logo2.png'; ?>" alt="Logo"> */ ?>
                                        </div>
                                        <h2>Hello, Sports Community!!!</h2a>
                                        <h5 class="content-group"><b>Welcome to Sports DataLabs (SDL)</b>
                                        <!-- <small class="display-block">Human Resource Software</small> -->
                                    </h5>
                                        <hr>
                                        <h5 class="content-group">Login to your account <small class="display-block">Enter your credentials below</small></h5>

                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-mail5 text-muted"></i>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Email" name="log_username" id="log_username" required="">
                                        <?php echo form_error('log_username'); ?>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" placeholder="Password" name="log_password" id="log_password" required>
                                        <?php echo form_error('log_password'); ?>
                                    </div>
                                    <div class="form-group login-options">
                                        <div class="row">
                                            <div class="col-sm-6 col-xs-6 ">
                                                <div class="checkbox-inline">
                                                    <label>
                                                        <input type="checkbox" name="log_remember" id="log_remember" class="styled" value="1"/>
                                                    Remember Login
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-xs-6 text-right">
                                                <a href="javascript:;" class="to_register">SignUp?</a>
                                                <a href="javascript:;" class="to_forget reset_pass">Forgot password?</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" name="login" class="btn btn-invx btn-block">Login <i class="icon-arrow-right14 position-right"></i></button>
                                    </div>
                                </div>
                            </form>
                            <!-- /simple login form -->
                        </div>

                        <div id="register" class=" form">
                            <!-- Simple SignUp form -->
                            <form action="" method="post" class="form-validate5" autocomplete="off">
                                <div class="panel panel-body login-form">
                                    <div>
                                        <?php echo get_msg(); ?>
                                    </div>

                                    <div class="text-center">
                                        <div class="invx-logo">
                                            <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo">
                                            <?php /*<img src="<?php echo base_url() . 'assets/images/invx_logo2.png'; ?>" alt="Logo">*/ ?>
                                        </div>
                                        <hr>
                                        <h5 class="content-group">SignUp<small class="display-block">Create your password below</small></h5>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-mail5 text-muted"></i>
                                        </div>
                                        <input id="user_name" style="display:none" placeholder="Username" type="text" name="user_name">
                                        <input id="pas1" style="display:none" type="password" name="pas1">
                                        <input type="text" class="form-control" autofill="off" autocomplete="off" placeholder="Username" name="reg_username" id="reg_username" required>
                                        <span class="input-group-addon usericonbox">@innvonix.com</span>

                                        <!-- <div class="form-control-feedback">
                                            <i class="icon-mail5 text-muted"></i>
                                        </div>
                                        <div class="input-group reg_username_group">
                                            <input id="user_name" style="display:none" placeholder="Username" type="text" name="user_name">
                                            <input id="pas1" style="display:none" type="password" name="pas1">
                                            <span class="input-group-addon"><i class="icon-mail5 text-muted"></i></span>
                                            <input type="text" class="form-control" autofill="off" autocomplete="off" placeholder="Username" name="reg_username" id="reg_username" required>
                                            <span class="input-group-addon">@innvonix.com</span>
                                        </div> -->
                                        <?php echo form_error('reg_username'); ?>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" autofill="off" autocomplete="off" placeholder="Password" name="reg_password" id="reg_password" required>
                                        <?php echo form_error('reg_password'); ?>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left password_req_div">
                                        <p class="text-bold">Password must meet the following requirements</p>
                                        <ul class="list-unstyled">
                                            <li class="unsuccess-grey" id="ten_char_li">
                                                <span class="ten-character">
                                                    <i class="icon-checkmark2" id="ten_char_i" aria-hidden="true"></i>
                                                </span>Minimum 10 characters
                                            </li>
                                            <li class="unsuccess-grey" id="upper_li">
                                                <span class="low-upper-case">
                                                    <i class="icon-checkmark2" id="upper_i" aria-hidden="true"></i>
                                                </span>One uppercase
                                            </li>
                                            <li class="unsuccess-grey" id="lower_li">
                                                <span class="low-upper-case">
                                                    <i class="icon-checkmark2" id="lower_i" aria-hidden="true"></i>
                                                </span>One lowercase
                                            </li>
                                            <li class="unsuccess-grey" id="digit_li">
                                                <span class="one-number">
                                                    <i class="icon-checkmark2" id="digit_i" aria-hidden="true"></i>
                                                </span>One digit
                                            </li>
                                            <li class="unsuccess-grey" id="special_li">
                                                <span class="one-special-char">
                                                    <i class="icon-checkmark2" id="special_i" aria-hidden="true"></i>
                                                </span>One special character
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" placeholder="Confirm Password" name="reg_c_password" id="reg_c_password" required>
                                        <?php echo form_error('reg_c_password'); ?>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" name="signup" class="btn btn-invx btn-block">SignUp <i class="icon-arrow-right14 position-right"></i></button>
                                    </div>
                                    <div class="form-group text-center">
                                        <a href="javascript:;" class="btn btn-link to_login">
                                            <i class="icon-arrow-left13 position-left"></i> Back to Login
                                        </a>
                                    </div>
                                </div>
                            </form>
                            <!-- /simple SignUp form -->
                        </div>

                        <div id="forgot" class=" form">
                            <!-- Simple Forgot form -->
                            <form action="" method="post" class="form-validate2">
                                <div class="panel panel-body login-form">
                                    <div>
                                        <?php echo get_msg(); ?>
                                    </div>

                                    <div class="text-center">
                                        <div class="invx-logo">
                                            <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo">
                                            <?php/*<img src="<?php echo base_url() . 'assets/images/invx_logo2.png'; ?>" alt="Logo">*/?>
                                        </div>
                                        <hr>
                                        <h5 class="content-group">Forgot Password<small class="display-block">We'll send you reset password link in email</small></h5>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-mail5 text-muted"></i>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Email" name="forgot_username" id="forgot_username" required="">
                                        <?php echo form_error('forgot_username'); ?>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" name="forget" class="btn btn-invx btn-block">Send Reset Link <i class="icon-arrow-right14 position-right"></i></button>
                                    </div>
                                    <div class="form-group text-center">
                                        <a href="javascript:;" class="btn btn-link to_login">
                                            <i class="icon-arrow-left13 position-left"></i> Back to Login
                                        </a>
                                    </div>
                                </div>
                            </form>
                            <!-- /simple Forgot form -->
                        </div>

                        <div id="reset_forgotten_password" class=" form">
                            <!-- Simple login form -->
                            <form action="<?php echo current_full_url(); ?>" method="post" class="form-validate3">
                                <div class="panel panel-body login-form">
                                    <div>
                                        <?php echo get_msg(); ?>
                                    </div>
<?php
$uid = NULL;
$sid = NULL;
if ($this->uri->segment(3) === FALSE) {

} else {
    $uid = $this->uri->segment(3);
}
if ($this->uri->segment(4) === FALSE) {

} else {
    $sid = $this->uri->segment(4);
}
?>
                            <?php echo form_error('uid'); ?>
                            <input type="hidden" name="uid" value="<?php echo $uid; ?>"/>
                            <?php echo form_error('sid'); ?>
                            <input type="hidden" name="sid" value="<?php echo $sid; ?>"/>
                                    <div class="text-center">
                                        <div class="invx-logo">
                                            <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo">
                                            <?php /*<img src="<?php echo base_url() . 'assets/images/invx_logo2.png'; ?>" alt="Logo"> */?>
                                        </div>
                                        <hr>
                                        <h5 class="content-group">Change Password</h5>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" placeholder="New Password" name="reset_password" id="reset_password">
                                        <?php echo form_error('reset_password'); ?>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" placeholder="Confirm Password" name="reset_c_password" id="reset_c_password">
                                        <?php echo form_error('reset_c_password'); ?>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" name="reset_forgotten_password" class="btn btn-invx btn-block">Change Password <i class="icon-arrow-right14 position-right"></i></button>
                                    </div>

                                    <div class="form-group text-center">
                                        <a href="<?php echo base_url(); ?>" class="btn btn-link">
                                            <i class="icon-arrow-left13 position-left"></i> Back to Login
                                        </a>
                                    </div>
                                </div>
                            </form>
                            <!-- /simple login form -->
                        </div>


                        <div id="set_new_password" class="form">
                            <!-- Simple set new password form -->
                            <form action="<?php echo current_full_url(); ?>" method="post" class="form-validate4">
                                <div class="panel panel-body login-form">
                                    <div>
                                        <?php echo get_msg(); ?>
                                    </div>
<?php
$uid = NULL;
$sid = NULL;
if ($this->uri->segment(3) === FALSE) {

} else {
    $uid = $this->uri->segment(3);
}
if ($this->uri->segment(4) === FALSE) {

} else {
    $sid = $this->uri->segment(4);
}
?>
                            <?php echo form_error('uid'); ?>
                            <input type="hidden" name="uid" value="<?php echo $uid; ?>"/>
                            <?php echo form_error('sid'); ?>
                            <input type="hidden" name="sid" value="<?php echo $sid; ?>"/>
                                    <div class="text-center">
                                        <div class="invx-logo">
                                            <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo">
                                            <?php /*<img src="<?php echo base_url() . 'assets/images/invx_logo2.png'; ?>" alt="Logo"> */?>
                                        </div>
                                        <hr>
                                        <h5 class="content-group">Set New Password
                                        <small class="display-block">Enter your new password below</small></h5>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" placeholder="New Password" name="reset_password" id="reset_password2">
                                        <?php echo form_error('reset_password'); ?>
                                    </div>

                                    <div class="form-group has-feedback has-feedback-left">
                                        <div class="form-control-feedback">
                                            <i class="icon-lock2 text-muted"></i>
                                        </div>
                                        <input type="password" class="form-control" placeholder="Confirm Password" name="reset_c_password" id="reset_c_password2">
                                        <?php echo form_error('reset_c_password'); ?>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" name="set_new_password" class="btn btn-invx btn-block">Set Password <i class="icon-arrow-right14 position-right"></i></button>
                                    </div>

                                    <div class="form-group text-center">
                                        <a href="<?php echo base_url(); ?>" class="btn btn-link">
                                            <i class="icon-arrow-left13 position-left"></i> Back to Login
                                        </a>
                                    </div>
                                </div>
                            </form>
                            <!-- /simple login form -->
                        </div>

                        <!-- Footer -->
                        <div class="footer text-muted text-center">
                            &copy; 2018. All Rights Reserved. Innvonix Technologies.
                        </div>
                        <!-- /footer -->
                    </div>
                    <!-- /content area -->
                </div>
                <!-- /main content -->
            </div>
            <!-- /page content -->
        </div>
        <!-- /page container -->
<?php /* ?><script src="<?php echo base_url() . 'assets/js/jquery.disable-autofill.js';?>"></script> <?php */ ?>       
        <script type="text/javascript">
        /*$('input[autofill="off"]').disableAutofill();*/    
            $(document).ready(function () {
                $(".styled").uniform({
                    radioClass: 'choice'
                });
                if (is_login_error || is_register_error || is_forget_error || is_reset_forgotten_password || is_set_new_password) {
                    $("#login").hide();
                    $("#register").hide();
                    $("#forgot").hide();
                    $("#reset_forgotten_password").hide();
                    $("#set_new_password").hide();
                }
                if (is_login_error) {
                    $("#login").show();
                    $("#register").hide();
                    $("#register").find(".alert").remove();
                    $("#forgot").find(".alert").remove();
                    $("#reset_forgotten_password").find(".alert").remove();
                    $("#set_new_password").find(".alert").remove();
                    $("#forgot").hide();
                    $("#reset_forgotten_password").hide();
                    $("#set_new_password").hide();
                }
                if (is_register_error) {
                    $("#login").hide();
                    $("#register").show();
                    $("#login").find(".alert").remove();
                    $("#forgot").find(".alert").remove();
                    $("#reset_forgotten_password").find(".alert").remove();
                    $("#forgot").hide();
                    $("#reset_forgotten_password").hide();
                    $("#set_new_password").find(".alert").remove();
                    $("#set_new_password").hide();
                }
                if (is_forget_error) {
                    $("#login").hide();
                    $("#register").hide();
                    $("#login").find(".alert").remove();
                    $("#register").find(".alert").remove();
                    $("#reset_forgotten_password").find(".alert").remove();
                    $("#forgot").show();
                    $("#reset_forgotten_password").hide();
                    $("#set_new_password").find(".alert").remove();
                    $("#set_new_password").hide();
                }
                if (is_reset_forgotten_password) {
                    $("#login").hide();
                    $("#register").hide();
                    $("#forgot").hide();
                    $("#login").find(".alert").remove();
                    $("#register").find(".alert").remove();
                    $("#forgot").find(".alert").remove();
                    $("#reset_forgotten_password").show();
                    $("#set_new_password").find(".alert").remove();
                    $("#set_new_password").hide();
                }
                if (is_set_new_password) {
                    $("#login").hide();
                    $("#register").hide();
                    $("#forgot").hide();
                    $("#login").find(".alert").remove();
                    $("#register").find(".alert").remove();
                    $("#forgot").find(".alert").remove();
                    $("#reset_forgotten_password").hide();
                    $("#reset_forgotten_password").find(".alert").remove();
                    $("#set_new_password").show();

                }
                if (!is_login_error && !is_register_error && !is_forget_error && !is_reset_forgotten_password && !is_set_new_password) {
                    $("#login").show();
                    $("#register").hide();
                    $("#forgot").hide();
                    $("#reset_forgotten_password").hide();
                    $("#set_new_password").hide();
                }
                $(".to_register").click(function () {
                    $("#login").hide();
                    $("#register").show();
                    $("#forgot").hide();
                    $("#set_new_password").hide();
                });
                $(".to_login").click(function () {
                    $("#login").show();
                    $("#register").hide();
                    $("#forgot").hide();
                    $("#reset_forgotten_password").hide();
                    $("#set_new_password").hide();
                });
                $(".to_forget").click(function () {
                    $("#register").hide();
                    $("#login").hide();
                    $("#forgot").show();
                    $("#set_new_password").hide();
                });
            });
            // $(function() {
            //     $(".form-validate").validate({
            //         ignore: 'input[type=hidden]', // ignore hidden fields
            //         errorClass: 'validation-error-label',
            //         successClass: 'validation-valid-label',
            //         highlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         unhighlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         // Different components require proper error label placement
            //         errorPlacement: function(error, element) {
            //             // Styled checkboxes, radios, bootstrap switch
            //             if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
            //                 if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
            //                     error.appendTo( element.parent().parent().parent().parent() );
            //                 }
            //                  else {
            //                     error.appendTo( element.parent().parent().parent().parent().parent() );
            //                 }
            //             }
            //             // Inline checkboxes, radios
            //             else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
            //                 error.appendTo( element.parent().parent() );
            //             }
            //             else {
            //                 error.insertAfter(element);
            //             }
            //         },
            //         validClass: "validation-valid-label",
            //         success: function(label) {
            //             label.remove();
            //         },
            //         rules: {
            //             log_username:{
            //                 required:true,
            //                 email:true,
            //             },
            //             log_password: {
            //                 required:true,
            //             },
            //             forgot_username:{
            //                 required:true,
            //                 email:true,
            //             },
            //         },
            //         messages: {
            //             log_username: {
            //                 required:"Please enter your email",
            //                 email:"Please enter valid email",
            //             },
            //             log_password: {
            //                 required: "Please enter your password",
            //             },
            //             forgot_username: {
            //                 required:"Please enter your email",
            //                 email:"Please enter valid email",
            //             },
            //         },
            //         submitHandler: function(form) {
            //             const formData = $(form).serialize() + '&login=true';
            //             $.ajax({
            //                 url: '<?= base_url("account/") ?>',
            //                 type: 'POST',
            //                 data: formData,
            //                 dataType: 'json',
            //                 success: function(res) {
            //                     if (res.status && res.access_token) {
            //                         localStorage.setItem('jwt_token', res.access_token);
            //                         window.location.href = res.redirect_url;
            //                     } else {
            //                           var error_message = '<div class="alert bg-danger alert-styled-left"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button><p class="status">Login Failed.</p></div>';
            //                           $('.alert-error').html(error_message);
            //                     }
            //                 },
            //                 error: function(xhr) {
            //                     var error_message = '<div class="alert bg-danger alert-styled-left"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button><p class="status">Login Unsuccessful.</p></div>';
            //                     $('.alert-error').html(error_message);
            //                 }       
            //             });
            //         }
                
            //     });

            //     // $('.form-validate').on('submit', function(e) {
            //     //     e.preventDefault();
                
            //     //     if (!$(this).valid()) return false;

            //     //     const formData = $(this).serialize() + '&login=true';
                    
            //     //     $.ajax({
            //     //         url: '<?= base_url("account/") ?>',
            //     //         type: 'POST',
            //     //         data: formData,
            //     //         dataType: 'json',
            //     //         success: function(res) {
            //     //             if (res.status && res.access_token) {
            //     //                 localStorage.setItem('jwt_token', res.access_token);
            //     //                 window.location.href = res.redirect_url;
            //     //             } else {
            //     //                 alert(res.message || 'Login failed.');
            //     //             }
            //     //         },
            //     //         error: function(xhr) {
            //     //             alert('Something went wrong. Check console.');
            //     //             console.error(xhr.responseText);  // debug output
            //     //         }
            //     //     });
            //     // });
               

            //     //check allow sign up or not
            //     $.validator.addMethod("allowSignUp", function (value, element) {
            //          var signup_url= "<?php echo base_url().'account/allowSignUp'; ?>";
            //          let success = false;
            //          $.ajax({
            //             url: signup_url,
            //             data: {"slug": value},
            //             type: "POST",
            //             async:false,
            //             //dataType: "json",
            //             success: function (returnData) {
            //                 if (returnData){
            //                    if (returnData.is_success){ //change condition true is succes and false is error on sign up user.
            //                       success = true
            //                     }else{
            //                     success = false;
            //                     }
            //                   }
            //                },
            //             });
            //             return success;
            //         }, function(params, element) {
            //             return 'You are not allowed for SignUp';
            //     });

            //     $.validator.addMethod('checkPasswordValid', function (value, element) {
            //        return this.optional(element) || /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9])(?!.*\s).{10,30}$/.test(value);
            //     }, "Please enter password with below requirements");

            //     /*$.validator.addMethod('notAllowName', function (value, element) {
            //         console.log("value", value)
            //             return (value != '@' );
            //         }, 'Not allow to input  @innvonix.com');*/

            //     $(".form-validate5").validate({
            //         onkeyup: false,
            //         ignore: 'input[type=hidden]', // ignore hidden fields
            //         errorClass: 'validation-error-label',
            //         successClass: 'validation-valid-label',
            //         highlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         unhighlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         errorPlacement: function(error, element) {
            //             error.insertAfter(element);
            //             if (element.attr("name") == "reg_username" ){
            //                 $('.not-allow-at').remove();
            //                 $('#reg_username-error').addClass('not-allow-at');
            //             }
            //         },
            //         validClass: "validation-valid-label",
            //         success: function(label) {
            //             label.remove();
            //         },
            //         rules: {
            //             reg_username:{  
            //                 required:true,
            //                 allowSignUp:true,
            //                 //notAllowName:true,
            //             },
            //             reg_password: {
            //                 required:true,
            //                 //minlength: 10,
            //                 checkPasswordValid: true,
            //             },
            //             reg_c_password: {
            //                 required:true,
            //                 equalTo: "#reg_password"
            //             },
            //         },
            //         messages: {
            //             reg_username: {
            //                 required:"Please enter username",
            //             },
            //             reg_password: {
            //                 required: "Please enter password",
            //                 //checkPasswordValid: "Password must contain at least one lowercase, uppercase,number,special character",
            //             },
            //             reg_c_password: {
            //                 required: "Please enter confirm password",
            //                 equalTo: "Please enter the same password as above",
            //             },
            //         }
            //     });

            //     $(".form-validate2").validate({
            //         ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
            //         errorClass: 'validation-error-label',
            //         successClass: 'validation-valid-label',
            //         highlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         unhighlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         errorPlacement: function(error, element) {
            //             error.insertAfter(element);
            //         },
            //         validClass: "validation-valid-label",
            //         success: function(label) {
            //             label.remove();
            //         },
            //         rules: {
            //             forgot_username:{
            //                 required:true,
            //                 email:true,
            //             },
            //         },
            //         messages: {
            //             forgot_username: {
            //                 required:"Please enter your email",
            //                 email:"Please enter a valid email",
            //             },
            //         }
            //     });

            //     $(".form-validate3").validate({
            //         ignore: 'input[type=hidden]', // ignore hidden fields
            //         errorClass: 'validation-error-label',
            //         successClass: 'validation-valid-label',
            //         highlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         unhighlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         errorPlacement: function(error, element) {
            //             error.insertAfter(element);
            //         },
            //         validClass: "validation-valid-label",
            //         success: function(label) {
            //             label.remove();
            //         },
            //         rules: {
            //             reset_password: {
            //                 required:true,
            //             },
            //             reset_c_password: {
            //                 required:true,
            //                 equalTo: "#reset_password"
            //             },
            //         },
            //         messages: {
            //             reset_password: {
            //                 required: "Please enter new password",
            //             },
            //             reset_c_password: {
            //                 required: "Please enter confirm password",
            //                 equalTo: "Please enter the same password as above",
            //             },
            //         }
            //     });

            //     $(".form-validate4").validate({
            //         ignore: 'input[type=hidden]', // ignore hidden fields
            //         errorClass: 'validation-error-label',
            //         successClass: 'validation-valid-label',
            //         highlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         unhighlight: function(element, errorClass) {
            //             $(element).removeClass(errorClass);
            //         },
            //         errorPlacement: function(error, element) {
            //             error.insertAfter(element);
            //         },
            //         validClass: "validation-valid-label",
            //         success: function(label) {
            //             label.remove();
            //         },
            //         rules: {
            //             reset_password: {
            //                 required:true,
            //             },
            //             reset_c_password: {
            //                 required:true,
            //                 equalTo: "#reset_password2"
            //             },
            //         },
            //         messages: {
            //             reset_password: {
            //                 required: "Please enter new password",
            //             },
            //             reset_c_password: {
            //                 required: "Please enter confirm password",
            //                 equalTo: "Please enter the same password as above",
            //             },
            //         }
            //     });

            // });

            //not allow to add @ with below word
            $(document).ready(function () {
                var txtBox = $('#reg_username');
                var blackList = ['@', 'innvonix', '.com'];

                function checkBlackList(str) {
                    $.each(blackList, function (i, n) {
                        if (new RegExp(n, "i").test(str)) {
                            txtBox.val(txtBox.val().replace(new RegExp(n, "gi"), ""));
                            $(".not-allow-at").remove();
                            $("#reg_username").after(' <label id="reg_username-error" class="validation-error-label not-allow-at">Not allow to input  @innvonix.com </label>');
                            return false;
                        }
                    })
                }
                
                txtBox.on('change keyup blur', function (e) {
                    checkBlackList(this.value);
                });
            });

            /*$(document).on("click","#reg_password",function() {
                $("#reg_username-error").remove();
            });*/
            /*$(document).on("focus","#reg_c_password",function() {
                $("#reg_username-error").remove();
            });*/

            $(document).on("focus","#reg_password",function() {
                $(".password_req_div").show();
            });
            //for password check
            $('#reg_password').keyup(function() {
                var password_val = $('#reg_password').val();
                checkStrength(password_val);
            });

            $('#reg_password').change(function() {

                if (!$("#upper_li").hasClass("success-green")) {
                    $('#upper_i').removeClass('icon-checkmark2').addClass('icon-cross3');
                    $('#upper_li').removeClass('unsuccess-grey').addClass('unsuccess-red');
                }

                if (!$("#lower_li").hasClass("success-green")) {
                    $('#lower_i').removeClass('icon-checkmark2').addClass('icon-cross3');
                    $('#lower_li').removeClass('unsuccess-grey').addClass('unsuccess-red');
                }

                if (!$("#digit_li").hasClass("success-green")) {
                    $('#digit_i').removeClass('icon-checkmark2').addClass('icon-cross3');
                    $('#digit_li').removeClass('unsuccess-grey').addClass('unsuccess-red');
                }

                if (!$("#special_li").hasClass("success-green")) {
                    $('#special_i').removeClass('icon-checkmark2').addClass('icon-cross3');
                    $('#special_li').removeClass('unsuccess-grey').addClass('unsuccess-red');
                }

                if (!$("#ten_char_li").hasClass("success-green")) {
                    $('#ten_char_i').removeClass('icon-checkmark2').addClass('icon-cross3');
                    $('#ten_char_li').removeClass('unsuccess-grey').addClass('unsuccess-red');
                }

            });

            function checkStrength(password) {
                //If password match with upper case
                if (password.match(/([A-Z])/)) {
                    $('#upper_i').removeClass('icon-cross3').addClass('icon-checkmark2');
                    $('#upper_li').removeClass('unsuccess-grey').addClass('success-green');
                } else {
                    $('#upper_li').removeClass('success-green').addClass('unsuccess-grey');
                }

                //If password match with lower case
                if (password.match(/([a-z])/)) {
                    $('#lower_i').removeClass('icon-cross3').addClass('icon-checkmark2');
                    $('#lower_li').removeClass('unsuccess-grey').addClass('success-green');
                } else {
                    $('#lower_li').removeClass('success-green').addClass('unsuccess-grey');
                }

                //If password match with digits
                if (password.match(/([0-9])/)) {
                    $('#digit_i').removeClass('icon-cross3').addClass('icon-checkmark2');
                    $('#digit_li').removeClass('unsuccess-grey').addClass('success-green');
                } else {
                    $('#digit_li').removeClass('success-green').addClass('unsuccess-grey');
                }

                //If it has one special character,
                if (password.match(/([!,%,&,@,#,$,^,*,?,_,~,+,|,-,<,>,?,=,:,<,>,{,}])/)) {
                    $('#special_i').removeClass('icon-cross3').addClass('icon-checkmark2');
                    $('#special_li').removeClass('unsuccess-grey').addClass('success-green');
                } else {
                    $('#special_li').removeClass('success-green').addClass('unsuccess-grey');
                }

                //if password length is match
                if (password.length > 9) {
                    $('#ten_char_i').removeClass('icon-cross3').addClass('icon-checkmark2');
                    $('#ten_char_li').removeClass('unsuccess-grey').addClass('success-green');
                } else {
                    $('#ten_char_li').removeClass('success-green').addClass('unsuccess-grey');
                }

            }

        </script>
    </body>
</html>