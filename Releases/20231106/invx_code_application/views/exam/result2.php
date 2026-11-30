<?php
$final_que = [];
$your_ans = $_SESSION['quiz_data']['answers'];
$index = 0;
foreach ($your_ans as $key => $value) {
	foreach ($value as $key => $que) {
		$final_que[$index] = get_all_question_detail($key);
		$index++;
	}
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

        <title>Result | Innvonix Tech Solutions</title>

        <!-- Bootstrap -->
        <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/CodeSeven-toastr/css/toastr.min.css" rel="stylesheet">
        <!-- iCheck -->
        <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
        <!-- Custom Theme Style -->
        <link href="<?php echo base_url(); ?>assets/css/quiz.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/css/datepicker/bootstrap-datetimepicker.min.css" rel="stylesheet">

    </head>

    <body class="nav-md">
        <script type="text/javascript">
            var base_url = "<?php echo base_url(); ?>";
        </script>

        <div class="body exam-completed">
            <div class="result">

                <div class="top_nav">
                    <div class="nav_menu col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h3>Online Examination</h3>
                    </div>
                </div>

                <div class="top_nav ">
                    <div class="nav_menu_title">
                        <nav class="" role="navigation">
                            <h4>Your Result History</h4>
                        </nav>
                    </div>
                </div>

                <div class="dashboard">
                    <div class="dashboard-container marks">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div id="rcorners1">
                                    <div class="mark">
                                        <?php echo ($output_data['total_questions']) ? ($output_data['total_questions']) : 0; ?>
                                    </div>
                                </div>
                                <div class="mark_tag blue_color">Total Question</div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div id="rcorners2">
                                    <div class="mark">
                                        <?php echo ($output_data['marks']) ? ($output_data['marks']) : 0; ?>
                                    </div>
                                </div>
                                <div class="mark_tag green_color">True Answer</div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div id="rcorners3">
                                    <div class="mark">
                                        <?php echo ($output_data['wrong_total']) ? ($output_data['wrong_total']) : 0; ?>
                                    </div>
                                </div>
                                <div class="mark_tag red_color">Wrong Answer</div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-container total">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div id="circle">
                                <div class="mark_total">
                                    <?php echo $output_data['marks'] . '/' . $output_data['total_questions']; ?>
                                </div>
                            </div>
                            <div class="mark_tag pista_color">Your Marks</div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 text-center thankyou-message">
                    <div>Thankyou !</div>
                    <div>You have successfully completed Exam. </div>
                </div>
                <div class="col-xs-12 text-center logout-btn">
                    <a href="<?php echo base_url() . 'exam/logout'; ?>">Logout</a>
                </div>
            </div>

            <!-- footer content -->
            <footer style="margin-left: 0;" class="footer">
                <div class="pull-right">Innvonix Tech Solutions</div>
                <div class="clearfix"></div>
            </footer>
            <!-- /footer content -->
        </div>
    </div>

    <!-- jQuery -->
    <script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo base_url(); ?>assets/vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.js"></script>
    <!-- iCheck -->
    <script src="<?php echo base_url(); ?>assets/vendors/iCheck/icheck.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/moment/moment.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/CodeSeven-toastr/js/toastr.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendors/parsleyjs/dist/parsley.min.js"></script>

</body>
</html>