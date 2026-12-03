<?php
$cnt_settings = $this->config->item("cnt_settings");
$user_id = $this->auth->get_user_id();
$logo_path_url = base_url() . $this->config->item("salary_logo_path");
$orgLogo = getOrganizationLogo();
$orgLogoPath = $logo_path_url.$orgLogo;
?>

<!DOCTYPE html>
<html lang="en">



<!--HEADER start-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?php echo base_url() . 'assets/images/favicon.png'; ?>" type="image/png">
    <title><?php echo ((isset($page_title) && !empty($page_title)) ? $page_title : ""); ?>
         | <?php echo $this->config->item("site_title"); ?></title>

    <script type="text/javascript">
        var is_logged_in = true;
    </script>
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



    <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/fonts/fonts.css'; ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/roboto/fonts.css'; ?>" />
    <!-- <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"> -->
    <?php /* ?><link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/fonts/fonts.min.css'; ?>" /><<?php */ ?>


     <link href="<?php echo base_url() . 'assets/limitless_1/css/icons/icomoon/styles.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url() . 'assets/limitless_1/css/bootstrap.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url() . 'assets/limitless_1/css/core.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url() . 'assets/limitless_1/css/components.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url() . 'assets/limitless_1/css/colors.css'; ?>" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/js/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css'; ?>">
    <link href="<?php echo base_url() . 'assets/css/datepicker.min.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url() . 'assets/css/datepicker3.min.css'; ?>" rel="stylesheet" type="text/css">


    <!-- /global stylesheets -->

    <!-- Core JS files -->
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/loaders/pace.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/core/libraries/jquery.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/core/libraries/bootstrap.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/loaders/blockui.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/ui/nicescroll.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/ui/drilldown.js'; ?>"></script>
    <!-- /core JS files -->

    <!-- Report Page CDN -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script	type="text/javascript" src="<?php echo base_url() . 'assets/js/Chart.bundle.min.js'; ?>"></script>
    <!-- END -->

    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/ui/moment/moment.min.js'; ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.62/jquery.inputmask.bundle.js"></script>

     <!-- Boostrap Datepicker Plugin  -->
    <script type="text/javascript" src="<?php echo base_url() . 'assets/js/bootstrap-datepicker.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/js/plugins/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js'; ?>"></script>
    <!-- Boostrap Datepicker Plugin  -->

    <!-- Theme JS files -->
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/wizards/steps.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/validation/validate.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/tables/datatables/datatables.min.js'; ?>"></script>
   <!--  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script> -->

    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/tables/datatables/extensions/responsive.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/selects/select2.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/styling/uniform.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/forms/selects/bootstrap_multiselect.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/media/fancybox.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/notifications/pnotify.min.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/pages/components_notifications_pnotify.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/notifications/sweet_alert.min.js'; ?>"></script>


    <script src="<?php echo base_url() . 'assets/limitless_1/js/plugins/pickers/color/spectrum.js'; ?>" type="text/javascript" async defer></script>


    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/core/app.js'; ?>"></script>
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/pages/form_multiselect.js'; ?>"></script>
    <!-- <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/pages/form_select2.js'; ?>"></script> -->
    <script type="text/javascript" src="<?php echo base_url() . 'assets/limitless_1/js/plugins/notifications/sweet_alert.min.js'; ?>"></script>

    <!-- App JS files -->
     <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/theme.js?v=<?php echo $this->config->item('curr_ver')?>"></script>


   <!--<script type="text/javascript" src="{{ Helper::assets('js/custom.js'; ?>"></script>
   /App JS files -->

    <link href="<?php echo base_url(); ?>assets/css/theme.css?v=<?php echo filemtime(FCPATH . 'assets/css/theme.css'); ?>" rel="stylesheet" type="text/css">

    <!-- jQuery UI start -->
    <!-- <link href="<?php echo base_url() . 'assets/css/jquery-ui.css'; ?>" rel="stylesheet" type="text/css">
    <script src="<?php echo base_url() . 'assets/js/jquery-ui.min.js'; ?>"></script> -->
    <!-- jQuery UI end -->

<!--  contex menu -->
<?php $password_cnt = array('cnt_24', 'cnt_24_1', 'cnt_24_2', 'cnt_24_3', 'cnt_24_4');
if (in_array($output_data['cnt_settings']['cnt_key'], $password_cnt)){ ?>
    <script src="<?php echo base_url() . 'assets/contextmenu/jquery.contextMenu.js'; ?> "></script>
    <script src="<?php echo base_url() . 'assets/contextmenu/jquery.ui.position.min.js'; ?> "></script>
    <link rel="stylesheet" href="<?php echo base_url() . 'assets/contextmenu/jquery.contextMenu.min.css'; ?> ">
<?php } ?>
<!--Contex Menu End -->

<?php
//Project Management module
$project_cnt = array('cnt_17', 'cnt_17_1', 'cnt_17_1_1', 'cnt_17_1_2', 'cnt_17_1_3', 'cnt_17_1_4', 'cnt_17_2' ,'cnt_17_3' ,'cnt_17_4', 'cnt_27', 'cnt_27_1', 'cnt_27_2', 'cnt_27_3', 'cnt_27_4');
if (in_array($output_data['cnt_settings']['cnt_key'], $project_cnt)){ ?>
    <!-- <link href="<?php echo base_url() . 'assets/css/project.css'; ?>" rel="stylesheet" type="text/css"> -->
    <!-- Versioning css for project -->
    <link href="<?php echo base_url()?>assets/css/project.css?v=<?php echo $this->config->item('curr_ver')?>" rel="stylesheet" type="text/css">

    <script type="text/javascript" src="<?php echo base_url() . 'assets/daterangepicker/daterangepicker.js'; ?>"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/daterangepicker/daterangepicker.css'; ?>" />
    <!-- <script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" /> -->
<?php } ?>

</head>
<!--HEADER end-->

<script>
        const PMS_APP_DOMAIN = "<?= getenv('PMS_APP_DOMAIN'); ?>";

$(document).on('click', "#redirect-link", function(e) {    
		e.preventDefault(); // Prevent default link behavior

		// Function to read a cookie by name
		function getCookie(name) {
			const value = `; ${document.cookie}`;
			const parts = value.split(`; ${name}=`);
			if (parts.length === 2) return parts.pop().split(';').shift();
		}

		// Get the token from cookies
		var token = getCookie('jwt_access_token'); // <-- make sure the cookie name matches your backend

		// Your base URL
		// var url = "http://192.168.137.150:3000/invx-session/";
		var url = PMS_APP_DOMAIN ;

		// Append the token as a query parameter
		if (token) {
			url += encodeURIComponent(token);
		}

		// Redirect the user
		window.open(url, '_blank'); // Open in a new tab
	});</script>


<body id="body" class="no-banner">
<?php
//echo "<pre>";
//echo $this->input->ip_address();
// print_r($_SERVER);
// exit;
?>

<header style="z-index: 9999 !important;"  id="stick" class="header-scroll-css">
<!-- Main navbad top menu -->
<!-- Main navbar -->
<div class="navbar navbar-inverse ">
    <div class="navbar-header">
        <a class="navbar-brand" id="header-logo-a" href="<?php echo base_url_cnt(); ?>">
            <img id="header-logo-i" src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo">
            <?php /*<img src="<?php echo base_url() . 'assets/images/invx_logo1.png'; ?>" alt="Logo">*/ ?>
        </a>
        <ul class="nav navbar-nav pull-right visible-xs-block">
            <li><a data-toggle="collapse" data-target="#navbar-mobile"><i class="icon-tree5"></i></a></li>
            <li><a class="sidebar-mobile-main-toggle"><i class="icon-paragraph-justify3"></i></a></li>
        </ul>
    </div>

    <ul class="nav navbar-nav">
        <li><a class="sidebar-control sidebar-main-toggle hidden-xs"><i class="icon-paragraph-justify3"></i></a></li>
    </ul>

    <div class="navbar-collapse collapse" id="navbar-mobile">
        <ul class="nav navbar-nav navbar-right">
				<!-- <li> 
                    <div class="btn p-0 flex items-center justify-center">
                    <a id="redirect-link" href="#">
                        <img src="<?php echo base_url() . 'assets/images/go_to_pms.gif'; ?>" alt="PMS" style="height: 30px; width: auto;">
                    </a>
                    </div>
                </li> -->
            <!-- <li class="grade-icon"><i title="I Grade" class="grade-icon-<?=get_user_grade($current_user['uacc_id'])?>"></i> &nbsp;</li> -->
            <li class="dropdown dropdown-user">
                <a class="dropdown-toggle" data-toggle="dropdown">
                    <span><?php echo ucwords($current_user["first_name"] . " " . $current_user["last_name"]); ?></span>
                    <i class="caret"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li class="">
                        <a href="<?php echo base_url() . "profile/change_password/"; ?>"><i class="icon-key"></i> Change Password</a>
                    </li>
                    <li class="">
                    <?php if($current_user['uacc_suspend'] == 1){ ?>
                        <a href="<?php echo base_url() . "profile_verify/newput/".$current_user["uacc_id"]."/profile_edit"; ?>"><i class="icon-profile"></i> My Profile</a>
                    <?php   }else{ ?>    
                        <a href="<?php echo base_url() . "profile/newput/".$current_user["uacc_id"]."/profile_edit"; ?>"><i class="icon-profile"></i> My Profile</a>
                    <?php } ?>    
                    </li>
                    <li>

                        <?php if($current_user['uacc_suspend'] == 1 || is_null($current_user['uacc_suspend'])){ ?>
                                <a href="<?php echo base_url() . "profile_verify/logout/"; ?>" id="logout-btn1">
                                    <i class="icon-switch2"></i> Logout
                                </a>
                        <?php   }else{ ?>
                                <a href="<?php echo base_url() . "home/logout/"; ?>" id="logout-btn">
                                    <i class="icon-switch2"></i> Logout
                                </a>
                     <?php   }  ?>
                     
                    </li>
                </ul>

            </li>
        </ul>
    </div>
</div>
<!-- /main navbar -->
<!-- /Main navbad top menu -->
</header>


<style type="text/css">
	/*.content{padding:0 20px;}
	.select2-results__option[aria-selected=true]{background-color: #81723F;}*/
</style>


<!-- Page container -->
<div class="page-container scroll-page-container">
    <!-- Page content -->
    <div class="page-content">


			<!-- Main sidebar -->
			<?php
$this->load->view("templates/template_sidebar");
?>
			<!-- /main sidebar -->

            <!-- Main sidebar -->
            <?php
if (isset($output_data['cnt_settings']['cnt_key'])) {
	if (($output_data['cnt_settings']['cnt_key'] == 'cnt_12_5_1') || ($output_data['cnt_settings']['cnt_key'] == 'cnt_12_5_3')) {
		$this->load->view("templates/template_second_sidebar");
	}

    $password_cnt = array('cnt_24', 'cnt_24_1', 'cnt_24_2', 'cnt_24_3', 'cnt_24_4', 'cnt_24_5', 'cnt_24_5_1', 'cnt_24_5_2', 'cnt_24_5_3', 'cnt_24_5_4');
    if (in_array($output_data['cnt_settings']['cnt_key'], $password_cnt)){
        $this->load->view("templates/template_password_sidebar");
    }
}

?>
            <!-- /main sidebar -->


		<!-- Main content -->
		<div class="content-wrapper scroll-content-wrapper">
			<!-- Content area -->
			<div class="content">

<script>
document.getElementById('logout-btn','logout-btn1').addEventListener('click', function () {
    // Clear JWT and other localStorage values
    localStorage.removeItem('jwt_token');

    // Optionally clear sessionStorage or cookies too
    sessionStorage.clear();

   
});
</script>
