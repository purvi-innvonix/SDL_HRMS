<?php
$cnt_settings = $this->config->item("cnt_settings");
?><!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>
        <?php echo ((isset($page_title) && !empty($page_title)) ? $page_title : ""); ?>
         | <?php echo $this->config->item("site_title"); ?>
        </title>
        <link rel="icon" href="<?php echo base_url() . 'assets/images/innvonix-fav.png'; ?>" type="image/png">
        <!-- Bootstrap -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>font-awesome/css/font-awesome.min.css" rel="stylesheet">

        <!--        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">                -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url() . "assets/vendors/"; ?>datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url() . "assets/vendors/"; ?>CodeSeven-toastr/css/toastr.min.css" rel="stylesheet">
        <!-- iCheck -->
        <link href="<?php echo base_url() . "assets/vendors/"; ?>iCheck/skins/flat/green.css" rel="stylesheet">
        <link href="<?php echo base_url() . "assets/"; ?>css/select/select2.min.css" rel="stylesheet">
        <!-- Custom Theme Style -->
        <link href="<?php echo base_url() . "assets/"; ?>css/custom.css" rel="stylesheet">
        <!--<link href="<?php //echo base_url() . "assets/"; ?>css/quiz.css" rel="stylesheet"> -->
        <link href="<?php echo base_url() . 'assets/css/datepicker/bootstrap-datetimepicker.min.css'; ?>" rel="stylesheet">
    </head>

    <body class="nav-md">
        <script type="text/javascript">
            var base_url = "<?php echo base_url(); ?>";
            var base_url_cnt = "<?php echo base_url_cnt(); ?>";
            var is_admin = false;
            var current_user = false;
        </script>
        <?php
if ($this->auth->is_admin()) {
	?>
            <script type="text/javascript">
                is_admin = true;
            </script>
            <?php
}
?>
        <div class="container body">
            <div class="main_container">
                <div class="col-md-3 left_col">
                    <div class="left_col scroll-view">
                        <div class="navbar nav_title" style="border: 0;">
                            <a href="<?php echo base_url_cnt(); ?>" class="site_title"><span><?php echo $this->config->item("site_title"); ?></span></a>
                        </div>

                        <div class="clearfix"></div>

                        <!-- menu profile quick info -->
                        <div class="profile">
                            <div class="profile_pic">
                                <img src="<?php echo base_url() . "assets/images/"; ?>img.jpg" alt="..." class="img-circle profile_img">
                            </div>
                            <div class="profile_info">
                                <span>Welcome,</span>
                                <h2><?php echo $current_user["first_name"] . " " . $current_user["last_name"]; ?></h2>
                            </div>
                        </div>
                        <!-- /menu profile quick info -->

                        <br />

                        <?php
$this->load->view("templates/template_sidebar");
?>
                        <!-- /menu footer buttons -->
                        <!--
                        <div class="sidebar-footer hidden-small">
                            <a data-toggle="tooltip" data-placement="top" title="Settings">
                                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                            </a>
                            <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                            </a>
                            <a data-toggle="tooltip" data-placement="top" title="Lock">
                                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
                            </a>
                            <a data-toggle="tooltip" data-placement="top" title="Logout">
                                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                            </a>
                        </div>
                        -->
                        <!-- /menu footer buttons -->
                    </div>
                </div>

                <!-- top navigation -->
                <div class="top_nav">

                    <div class="nav_menu">
                        <nav class="" role="navigation">
                            <div class="nav toggle">
                                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                            </div>

                            <ul class="nav navbar-nav navbar-right">
                                <li class="">
                                    <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                        <img src="<?php echo base_url() . "assets/images/"; ?>img.jpg" alt=""><?php echo $current_user["first_name"] . " " . $current_user["last_name"]; ?>
                                        <span class=" fa fa-angle-down"></span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-usermenu pull-right">
                                        <li><a href="<?php echo base_url() . "profile/"; ?>">  Profile</a>
                                        </li>
                                        <li><a href="<?php echo base_url() . "home/logout/"; ?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="grade-icon"><i title="I Grade" class="grade-icon-<?=get_user_grade()?>"></i> &nbsp;</li>
                            </ul>
                        </nav>
                    </div>

                </div>
                <!-- /top navigation -->

                <!-- page content -->
                <div class="right_col" role="main">

                    <br />
                    <div class="">

                        <?php $this->load->view("templates/flash_messages");?>