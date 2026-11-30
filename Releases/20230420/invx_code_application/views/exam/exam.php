<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">


        <title>Exam | Innvonix Technologies</title>

        <!-- Bootstrap -->
        <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">

        <!--        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">                -->
        <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/vendors/CodeSeven-toastr/css/toastr.min.css" rel="stylesheet">
        <!-- iCheck -->
        <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
        <!-- Custom Theme Style -->
        <link href="<?php echo base_url(); ?>assets/css/quiz.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>assets/css/datepicker/bootstrap-datetimepicker.min.css" rel="stylesheet">
        <style type="text/css">
             .nav-md .container.body .right_col{margin-left: 0 !important;}
            .main_container .top_nav{margin-left: 0 !important;}
            .nav_menu1{height: 55px; background: rgb(0, 0, 0) none repeat scroll 0% 0%;}
             .nav_menu1 span{color: #fff;}
              .nav_menu1 .title1{color: #fff; line-height: 55px; font-size: larger;}
             .nav_menu1 li{ border-right: 1px solid #fff;padding-right: 10px;}
             .nav_menu1 li.last{border:none;}
               li.active{background: #169F85;}
                .nav_menu1 .top_nav .nav > li:hover{
                    background: #000 !important;
                }
                .question_list{font-weight: bold;font-size: 15px;list-style: none;}
                .question_list li i{margin-right: 4px;}

                .options{list-style: none;}
                .title_left.new{width:100%;border-bottom: 2px solid;margin-bottom: 57px;}
                li.qactive a{color:green;}

        </style>
        <!-- jQuery -->
 <script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script>


         <script type="text/javascript">
       // function store_ans()
       $(document).on('click','.nxt_pre_btn',function(){

           //e.preventDefault(); // otherwise, it won't wait for the ajax response
             $link = $(this);

            // console.log("store ans fun");
            //event.preventDefault();
            var queType = document.forms["testtest"]["queType"].value;
            var u_que = document.forms["testtest"]["c_hidden_que_id"].value;

           //alert(u_que);
           //alert(queType);

            if(queType == "MCQ Single Choice")
            {
                //alert("in radio");
                 var u_ans = document.forms["testtest"]["answer_array[]"].value;
            }
           if(queType == "MCQ Multi Choice")
            {
                //alert("in checkbx");
                var u_ans = [];
                 $("input:checkbox[name=answer_array]:checked").each(function() {
                    u_ans.push($(this).val());
                  });
                  var u_ans = u_ans.toString();

             }


            $.ajax({
            type:'post',
            url:'<?php echo site_url('exam/store_answer'); ?>',
             data:{
                u_ans: u_ans,
                u_que: u_que
            },
            beforeSend: function(){
                    $("#loading").show();
                 },
            complete: function(){
             $("#loading").hide();
            },
            success:function(msg){

            window.location.href = $link.attr('href');
            return true;

            }
            });
            return false;
        });


              $(document).on('click','.end',function(){

           //e.preventDefault(); // otherwise, it won't wait for the ajax response
            $link = $(this);


            // console.log("store ans fun end");
            //event.preventDefault();
            var queType = document.forms["testtest"]["queType"].value;
            var u_que = document.forms["testtest"]["c_hidden_que_id"].value;

           //alert(u_que);
           //alert(queType);

            if(queType == "MCQ Single Choice")
            {
                //alert("in radio");
                 var u_ans = document.forms["testtest"]["answer_array[]"].value;
            }
           if(queType == "MCQ Multi Choice")
            {
                //alert("in checkbx");
                var u_ans = [];
                 $("input:checkbox[name=answer_array]:checked").each(function() {
                    u_ans.push($(this).val());
                  });
                  var u_ans = u_ans.toString();

             }


            $.ajax({
            type:'post',
            url:'<?php echo site_url('exam/store_answer'); ?>',
             data:{
                u_ans: u_ans,
                u_que: u_que
            },
            beforeSend: function(){
                    $("#loading").show();
                 },
            complete: function(){
             $("#loading").hide();
            },
            success:function(msg){

            window.location.href = $link.attr('href');
            return true;

            }
            });
            return false;
        });
         </script>

    </head>

    <body class="nav-md">
        <script type="text/javascript">
            var base_url = "<?php echo base_url(); ?>";
            var base_url_cnt = "<?php echo base_url(); ?>admin/";
            var is_admin = false;
            var current_user = false;
        </script>
                    <script type="text/javascript">
                is_admin = true;

            </script>
        <div class="container body">
            <div class="main_container">

                <div class="top_nav">

                    <div class="nav_menu">
                        <nav class="" role="navigation">

                            <div style="text-align: center;"><h3>Online Examination</h3></div>

                        </nav>
                    </div>

                </div>
                  <div class="top_nav">

                    <div class="nav_menu">
                        <nav class="nav_menu1 text-center" role="navigation">
                        <div class="title1">Quiz Test</div>
                        </nav>
                    </div>
                    </div>

                <!-- /top navigation -->


                <!-- page content -->
                <div class="right_col" role="main" style="min-height: 685px;">

                    <br>
                    <div class="">

                        <div style="margin-top:40px;"></div>
<div id="ajax_response">

</div>

<div class="clearfix"></div>
<div class="row">
<style type="text/css">
    #loading{
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        background: url(' <?php echo base_url() . 'assets/images/loading.gif'; ?>') 50% 50% no-repeat #f1f1f1;
        background-size: 40px;
        opacity: 0.5;
    }
</style>

    <div class="col-md-12 col-sm-12 col-xs-12 question_list" id="basic_detail_part_1" >
    <div id="loading" style="display: none;"> </div>
             <?php

$sessionData = $this->session->userdata('quiz_data');
$attemptedQue = $this->session->userdata('attemptedQue');

if ($attemptedQue == "") {
	$attemptedQue = "0";
}
//echo "<pre>"; print_r($output_data); exit;
if (count($output_data['question_list']) > 0) {
	?>



<!-- container New Theam -->
        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3" style="border-right: 1px solid;height: auto;">
            <ul class="question_list">

            <?php
$m = 0;
	foreach ($output_data['question_list'] as $que) {
		$aclass = (((intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question']) == $m) ? "qactive" : '';
		//if ($m != 0) {
		echo '<li id="' . $que . '" class="' . $aclass . '"><a href="' . base_url() . 'exam/startExam/' . ($m) . '"><i class="fa fa-chevron-right"></i>Question ' . ($m + 1) . '</a></li>';
		//}
		$m++;

	}

	$next_id = ((intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question']) + 1;
//print_r($next_id);
	if (intval($next_id) != (count($output_data['question_list']) - 1) || ((intval($output_data['current_question'])) == (count($output_data['question_list'])))) {
//if ($next_id != $sessionData['current_question'] + 1) {
		$formind = intval($output_data['current_question']) + 1;
		$action_url = base_url() . 'exam/startExam/' . $formind;
	} else {
		$action_url = base_url() . 'candidate/result';
	}
// echo $action_url;
	// exit;
	?>
            </ul>
        </div>
        <div class="col-lg-10 col-md-10 col-sm-9 col-xs-9">

        <form  name="testtest" method="post" >
        <div class="page-title">

         <div class="title_left new" style="border-bottom-color: #e2e2e2;">
         <span class="pull-left">*You can not go back to the Applicant Registration Form, that may cause end test !</span>

        <span class="pull-right">
        <?php
$question_no = (intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question'];
	echo '<b>Attempted Question :' . $attemptedQue . '/' . (count($output_data['question_list'])) . '</b>';
	?>
        </span>

        </div>

</div>
 <div class=" quiz-que col-lg-12 col-md-12 col-sm-12 col-xs-12 pull-left">


                    Question  <?php

	if (isset($output_data['current_question'])) {
		echo $question_no + 1;

	}

	$qtext = $output_data['question']['question']['question_text'];
	$qtype = $output_data['question']['question']['question_type'];
	//echo "<pre>"; print_r($current_answ);
	//echo $current_answ[0]['cand_ans_id'];
	//print_r($var['quiz_data']);

	echo '<p><span>' . $qtext . '</span></p>';
	echo '<input type="hidden" name="c_hidden_que_id" value="' . $output_data['question']['question']['id'] . '">';
	echo '<input type="hidden" name="queType" value="' . $qtype . '">';

	?>
                    <ul class="form-group options">
                    <?php

	foreach ($output_data['question']['question_options'] as $value) {
		$flag_ans_track = false;

		// echo "<pre>";
		// print_r($value['question_id']);exit;
		$que_id = $value['question_id'];
		$options_id = $value['id'];
		//echo $options_id;
		//echo "<pre>";

		foreach ($sessionData['answers'] as $ind_ans) {
			//print_r($ind_ans);
			foreach ($ind_ans as $ansid) {
				//print_r($ansid[0]);
				if ($ansid[0] == $options_id) {
					$flag_ans_track = true;
				}
			}

		}

		if ($qtype == 'MCQ Single Choice') {

			//echo '<li><input type="radio" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array[]">' . $value['option_text'] . '</li>';
			//if ($flag_ans_track == true) {
			if ($current_answ[0]['cand_ans_id'] == $value['id']) {

				echo '<li><input type="radio" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array[]" checked="true">' . ' ' . $value['option_text'] . '</li>';
			} else {
				echo '<li><input type="radio" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array[]">' . ' ' . $value['option_text'] . '</li>';
			}

		} else {

			//echo '<li><input type="checkbox" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array[]">' . $value['option_text'] . '</li>';

			$curr_Ans = $current_answ[0]['cand_ans_id'];
			$curr_Ans1 = explode(',', $curr_Ans);

			//print_r($curr_Ans1);
			// if ($flag_ans_track == true) {

			if (in_array($value['id'], $curr_Ans1)) {
				echo '<li><input type="checkbox" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array"  checked>' . ' ' . $value['option_text'] . '</li>';

			} else {
				echo '<li><input type="checkbox" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array" >' . ' ' . $value['option_text'] . '</li>';
			}

		}

	}

	?>
                    </ul>
                </div>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                   <?php $prev_id = $question_no - 1;
//$_SESSION['active_id'] = $prev_id;
	// print_r($prev_id);
	$disabled_pre = (intval($prev_id) == -1) ? 'none' : 'inline block';

	?>

                 <a class="nxt_pre_btn"  href="<?php echo base_url() . 'exam/startExam/' . $prev_id; ?>" style="display:<?php echo $disabled_pre; ?>"> <button type="button" class="btn btn-dark"><i class="fa fa-angle-double-left"></i>Previous</button></a>
                 <?php
$disabled_next = (intval($next_id) == (count($output_data['question_list']))) ? 'none' : 'inline block';
	$total_no_of_question = $this->session->userdata('total_no_of_question');
//if (intval($next_id) != (count($output_data['question_list']) - 1)) {
	if ($total_no_of_question == $next_id) {?>
       <a class="nxt_pre_btn" href="<?php echo base_url() . 'exam/result'; ?>" style="display:<?php //echo $disabled_next; ?>"> <button type="button" class="btn btn-dark">Next<i class="fa fa-angle-double-right"></i></button></a>

<?php } else {?>

       <a class="nxt_pre_btn" href="<?php echo base_url() . 'exam/startExam/' . $next_id; ?>" > <button type="button" class="btn btn-dark">Next<i class="fa fa-angle-double-right"></i></button></a>
<?php }
	?>
    </div>
     <?php

	echo '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center"><a class="end" href="' . base_url() . 'exam/result"><button type="button" class="btn btn-danger">End Test</button></a></div>';
	exit;

} else {
	//  echo '<div class="alert alert-danger " style="margin-top: 25px; float: left; width: 100%;color:white"><strong>There are no question  added in this category </strong> Contact Admin!!</div>';
	echo '<div class="alert alert-success " style="margin-top: 25px; float: left; width: 100%;color:white"><strong>Your registration form submitted successfully. </strong> Contact HR for fruther process!!</div>';
}

?>
<!-- result_history -->



</form>



<!-- /page content -->

<!-- footer content -->
<footer style="margin-left: 0;">
    <div class="pull-right">
        Innvonix Technologies    </div>
    <div class="clearfix"></div>
</footer>
<!-- /footer content -->
</div>
</div>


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


<script src="<?php echo base_url(); ?>assets/js/quiz.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/parsleyjs/dist/parsley.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {


});
</script>




</body>
</html>