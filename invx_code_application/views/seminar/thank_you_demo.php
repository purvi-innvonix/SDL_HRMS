<?php
$logo_path_url = base_url() . $this->config->item("salary_logo_path");
$orgLogo = getOrganizationLogo();
$orgLogoPath = $logo_path_url.$orgLogo;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <!-- Meta, title, CSS, favicons, etc. -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon.png"/>
      <title>Innvonix Technologies</title>
      <!-- Bootstrap -->
      <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Font Awesome -->
      <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
      <!-- iCheck -->
      <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
      <!-- Custom Theme Style -->
      <link href="<?php echo base_url(); ?>assets/css/outer.css" rel="stylesheet" type="text/css">
      <link href="<?php echo base_url(); ?>assets/css/layout.min.css" rel="stylesheet" type="text/css">

   </head>
   <body class="bg-white" id="body">
      <nav class="navbar navbar-expand-lg bg-white" id="header">
         <div class="container">
            <div class="row">
               <div class="col-xs-12 col-md-5">
                  <a href="<?php echo base_url() ?>powerups-seminar/" class="d-inline-block">
                     <img src="<?php echo $orgLogoPath; ?>" alt="Innvonix Logo" class="form-logo" height="48" width="170">
                    <?php /*<img src="<?php echo base_url() ?>assets/images/invx_logo1.png" alt="Logo" class="form-logo"> */?>
                  </a>
               </div>
               <div class="col-xs-12 col-md-7">
                  <div class="headre-title">
                  </div>
               </div>
            </div>
         </div>
      </nav>
      <div class="main-page">
         <div class="page-content">
            <div class="container">
               <div class="form-band" style="text-align: center;">
                  <div class="row">
                     <div class="col-xs-12 col-md-10 col-lg-8">
                        <h4>Currently we do not have any upcoming seminar to register, please follow our social media to get update on next interesting seminars. Thank You for showing interest.</h4>
                        	<div class="social-icons">
					        	<a target="_blank" href="https://www.facebook.com/InnvonixTechnologies/" class=""><i class="fa fa-facebook fa-4x"></i></a>
					        	<a target="_blank" href="https://twitter.com/innvonix" class=""><i class="fa fa-twitter fa-4x"></i></a>
					        	<a target="_blank" href="https://in.linkedin.com/company/innvonix-technologies" class=""><i class="fa fa-linkedin fa-4x"></i></a>
				    		</div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      </div>
      <div class="page-content py-3 py-lg-4">
         <div class="content footer" style="display:none;">
         </div>
      </div>

      <div class="nims_copyright_wrp bg-black">
         <div class="container">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
               <div class="dcr_pipeline text-center text-capitalize">
                  <p class="h5">
                     All Rights Reserved <span class="copyright-symbol">&#169;</span> Innvonix Technologies 2019.
                  </p>
               </div>
            </div>
         </div>
      </div>  

   </body>
</html>