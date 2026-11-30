<?php
// echo "<pre>";
// //print_r($attempted_que);

// echo "---------<br>";
// print_r($attempted_que_array);
// print_r($current_answ);
// print_r($output_data['question_list']);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">


        <title>Exam | Innvonix Tech Solutions</title>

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

        <!-- jQuery -->
<script src="<?php echo base_url(); ?>assets/vendors/jquery/dist/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('input:radio').click(function() {
            $("input:radio").parent('span').removeClass('checked');
           $("input:radio:checked").parent('span').addClass("checked");
        });

        $('input:checkbox').click(function() {
            if ($(this).is(':checked')){
                $(this).parent('span').addClass("checked");
            }
            else{
                $(this).parent('span').removeClass('checked');
            }
        });

        if ($('input:checkbox').is(':checked')){
            $(this).parent('span').addClass("checked");
        }else
        {
            $(this).parent('span').removeClass('checked');
        }

        if ($('input:radio').is(':checked')){
            $(this).parent('span').addClass("checked");
        }
        else{
            $(this).parent('span').removeClass('checked');
        }
        $('.left_index').css('height', $(window).height()- ($(".bottom").height() + 86));
        $('.que_part').css('min-height', $(window).height()-290);
    });
    $(window).resize(function(){
        $('.left_index').css('height', $(window).height()- ($(".bottom").height() + 86));
        $('.que_part').css('min-height', $(window).height()-290);
    });


    $(document).on('click','.nxt_pre_btn,.left-index',function(){
        $link = $(this);
        var queType = document.forms["testtest"]["queType"].value;
        var u_que = document.forms["testtest"]["c_hidden_que_id"].value;
        if(queType == "MCQ Single Choice"){
            var u_ans = document.forms["testtest"]["answer_array[]"].value;
        }
        if(queType == "MCQ Multi Choice"){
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
                // console.log("Store Ans");
                window.location.href = $link.attr('href');
                return true;
            }
        });
        return false;
    });


        $(document).on('click','.end',function(){
            $link = $(this);

            var queType = document.forms["testtest"]["queType"].value;
            var u_que = document.forms["testtest"]["c_hidden_que_id"].value;

            if(queType == "MCQ Single Choice"){
                var u_ans = document.forms["testtest"]["answer_array[]"].value;
            }
            if(queType == "MCQ Multi Choice"){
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

    <body>
        <script type="text/javascript">
            var base_url = "<?php echo base_url(); ?>";
        </script>
         <div class="body">
            <div class="result">

            <div class="top_nav">
                    <div class="nav_menu col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h3>
                         Online Examination
                        </h3>
                    </div>
            </div>

            <div class="top_nav ">
                    <div class="nav_menu_title">
                        <nav class="" role="navigation">
                            <h4>
                            <?php

$question_no_t = (intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question'];
$quiz_title = $question_no_t + 1;
$total_apptitude_question = $this->session->userdata('total_apptitude_question');
if ($_SESSION['cand_detail']['aptitude_id'] != NULL) {
	if ($quiz_title > $total_apptitude_question) {
		echo $_SESSION['ques_category_name'][0]['category_name'] . " Test";
	} else {
		echo "Aptitude Test";
	}
} else {
	echo $_SESSION['ques_category_name'][0]['category_name'] . " Test";
}
?>
                            </h4>
                        </nav>
                    </div>
            </div>
           </div>

            <div id="ajax_response"></div>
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

             <div class="quiz_test">
             <?php //echo "<pre>"; print_r($_SESSION['ques_category_name'][0]['category_name']); ?>
             <div id="loading" style="display: none;"> </div>
             <?php
$sessionData = $this->session->userdata('quiz_data');
$attemptedQue = $this->session->userdata('attemptedQue');
if ($attemptedQue == "") {
	$attemptedQue = "0";
}
if (count($output_data['question_list']) > 0) {
	?>

                <div class="left_index col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <ul>
    <?php
    $m = 0;
	$attempted_que_array = array();
	if (isset($attempted_que) && !empty($attempted_que)) {
		foreach ($attempted_que as $key => $value) {
			$attempted_que_array[$key] = $value['question_id'];
		}
	}
	$technical_test = $_SESSION['ques_category_name'][0]['category_name'];
	$apptitude_test = "Aptitude";
	$aptitude_id = $_SESSION['cand_detail']['aptitude_id'];
	$if_technical_title = $if_apptitude_title = true;
    $index_count = 1;
    $total_apptitude_question = $this->session->userdata('total_apptitude_question');
	foreach ($output_data['question_list'] as $que) {
		$attemped_class = '';
		if (in_array($que, $attempted_que_array)) {
			$attemped_class = 'attempted_que';
		}
		if ($aptitude_id != NULL) {
			if ($m >= $total_apptitude_question) {
				if ($if_technical_title) {
                    echo '<li class="test-title"><a class="" href="javascript:;">'.$technical_test.'</li>';
					$if_technical_title = false;
				}
			} else {
				if ($if_apptitude_title) {
                    echo '<li class="test-title"><a class="" href="javascript:;">'.$apptitude_test.'</li>';
					$if_apptitude_title = false;
				}
			}
		} else {
			if ($if_technical_title) {
				echo '<li class="test-title"><a class="" href="javascript:;">'.$technical_test.'</li>';
				$if_technical_title = false;
			}
		}

		$aclass = (((intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question']) == $m) ? "active" : '';
		echo '<li id="' . $que . '" class="' . $aclass . '"><a class="left-index ' . $attemped_class . ' " href="' . base_url() . 'exam/startExam/' . ($m) . '"> <span class="hidden-xs">Question </span>' . ($m + 1) . '</a></li>';
		$m++;
        $index_count++;
	}

	$next_id = ((intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question']) + 1;
	if (intval($next_id) != (count($output_data['question_list']) - 1) || ((intval($output_data['current_question'])) == (count($output_data['question_list'])))) {
		$formind = intval($output_data['current_question']) + 1;
		$action_url = base_url() . 'exam/startExam/' . $formind;
	} else {
		$action_url = base_url() . 'candidate/result';
	}
	?>
                    </ul>
                </div>


                <div class="right_div col-lg-10 col-md-10 col-sm-10 col-xs-10">
                <form  name="testtest" method="post" style="overflow: visible;">
                    <div class="attempted">
                        <?php

	$question_no = (intval($output_data['current_question']) == -1) ? 0 : $output_data['current_question'];
	echo 'Attempted Question :' . $attemptedQue . '/' . (count($output_data['question_list']));

	/*$now = new DateTime();
		    $now = $now->format('H:i:s');
		    $now = strtotime($now);
		    $start_time = $_SESSION['exam_time']->format('H:i:s');
		    $start_time = strtotime($start_time);

		    $lefttime = round(abs($now - $start_time) / 3600,2) * 100;
	*/

	?>
                    </div>
                    <div class="que_part">
                    <div class="question q col-lg-1 col-md-1 col-sm-2 col-xs-2">
                    Q.
                    <?php
if (isset($output_data['current_question'])) {
		echo $question_no + 1;
	}
	$qtext = $output_data['question']['question']['question_text'];
	$qtype = $output_data['question']['question']['question_type'];

	?>
                    </div>
                    <div class="question col-lg-10 col-md-10 col-sm-9 col-xs-9 ">
                    <?php

	echo '<b>' . htmlspecialchars_decode($qtext) . '</b>';
	echo '<input type="hidden" name="c_hidden_que_id" value="' . $output_data['question']['question']['id'] . '">';
	echo '<input type="hidden" name="queType" value="' . $qtype . '">';
	?>

                    </div>

                    <div class=" option col-lg-offset-1 col-md-offset-1 col-sm-offset-2 col-xs-offset-2 col-lg-10 col-md-10 col-sm-10 col-xs-10">
                    <ul>
                    <?php
foreach ($output_data['question']['question_options'] as $value) {
		$flag_ans_track = false;
		$que_id = $value['question_id'];
		$options_id = $value['id'];

		foreach ($sessionData['answers'] as $ind_ans) {
			foreach ($ind_ans as $ansid) {
				if ($ansid[0] == $options_id) {
					$flag_ans_track = true;
				}
			}
		}

		if ($qtype == 'MCQ Single Choice') {
			if ($current_answ[0]['cand_ans_id'] == $value['id']) {
				echo '<li><span class="checked"><input type="radio" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array[]" checked="true"></span><label for="' . $value['id'] . '">' . ' ' . str_replace('&lt;br/&gt;', '<br>', $value['option_text']) . '</label></li>';
			} else {
				echo '<li><span><input type="radio" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array[]"></span><label for="' . $value['id'] . '">' . ' ' . str_replace('&lt;br/&gt;', '<br>', $value['option_text']) . '</label></li>';
			}
		} else {
			$curr_Ans = $current_answ[0]['cand_ans_id'];
			$curr_Ans1 = explode(',', $curr_Ans);

			if (in_array($value['id'], $curr_Ans1)) {
				echo '<li><span class="chkbox checked"><input type="checkbox" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array" checked></span><label for="' . $value['id'] . '">' . ' ' . str_replace('&lt;br/&gt;', '<br>', $value['option_text']) . '</label></li>';
				// echo "<li><span class='chkbox checked'><input type='checkbox' id='" . $value['id'] . "' value='" . $value['id'] . "' name='answer_array' checked></span><label for='" . $value['id'] . "'>" . " " . base64_decode($value['option_text']) . "</label></li>";
				//echo "dfg";
			} else {
				echo '<li><span class="chkbox"><input type="checkbox" id="' . $value['id'] . '" value="' . $value['id'] . '" name="answer_array"></span><label for="' . $value['id'] . '">' . ' ' . str_replace('&lt;br/&gt;', '<br>', $value['option_text']) . '</label></li>';
				//echo "<li><span class='chkbox'><input type='checkbox' id='" . $value['id'] . "' value='" . $value['id'] . "' name='answer_array'></span><label for='" . $value['id'] . "'>" . " " . base64_decode($value['option_text']) . "</label></li>";
				// echo "dfg";
			}
		}

	}
	?>

                    </ul>
                    </div>
                    </div>
                    <div class="bottom col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <hr>
                        <?php
$prev_id = $question_no - 1;
	$disabled_pre = (intval($prev_id) == -1) ? 'none' : 'inline-block';
	$disabled_next = (intval($next_id) == (count($output_data['question_list']))) ? 'none' : 'inline-block';
	$total_no_of_question = $this->session->userdata('total_no_of_question');
	?>
                        <span class="next_prev col-lg-4 col-md-3 col-sm-4 col-xs-12">
                            <a class="nxt_pre_btn"  href="<?php echo base_url() . 'exam/startExam/' . $prev_id; ?>" style="display:<?php echo $disabled_pre; ?>"> <button type="button" class="btn btn-lg"><i class="fa fa-angle-double-left"></i> Previous</button></a>
                        <?php if ($total_no_of_question == $next_id) {?>
                            <a class="nxt_pre_btn" href="<?php echo base_url() . 'exam/result'; ?>"> <button type="button" class="btn btn-lg">Finish <i class="fa fa-angle-double-right"></i></button></a>
                        <?php } else {?>
                            <a class="nxt_pre_btn" href="<?php echo base_url() . 'exam/startExam/' . $next_id; ?>" > <button type="button" class="btn btn-lg">Next <i class="fa fa-angle-double-right"></i></button></a>
                        <?php }?>
                        </span>
                        <span class="col-lg-6 col-md-7 col-sm-6 col-xs-12 notice">*You can not go back to the Applicant Registration Form, that may end your test !</span>
                        <span class="col-lg-2 col-md-2 col-sm-2 col-xs-12 end-test-div">
                            <a class="end" href="<?php echo base_url() . 'exam/result'; ?>"><button type="button" class="btn btn-danger btn-lg">End Test</button></a>
                        </span>
                    </div>
                    </form>
                </div>
                <?php
} else {
	echo '<div class="alert alert-success " style="margin-top: 25px; float: left; width: 100%;color:white"><strong>Your registration form submitted successfully. </strong> Contact HR for fruther process!!</div>';
}
?>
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
</body>
</html>
<script type="text/javascript">

</script>