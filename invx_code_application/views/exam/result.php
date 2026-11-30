<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Profile | Innvonix Tech Solutions</title>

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
             .nav_menu1 li{ border-right: 1px solid #fff;padding-right: 10px;}
             .nav_menu1 li.last{border:none;}
               li.active{background: #169F85;}
                .nav_menu1 .top_nav .nav > li > a:hover{
                    background: #000 !important;
                }
                .title_left.new{width:100%;border-bottom: 2px solid;margin-bottom: 57px;}
                 .options{list-style: none;}
ul {
  list-style-type: none;
}
        </style>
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

                 <!-- top navigation -->
                    <div class="top_nav">

                        <div class="nav_menu">
                        <nav class="navbar navbar-inverse nav-custom">
      <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#myNavbar" aria-expanded="false">
            <span class="icon-bar"></span>
                             
          </button>
          
        </div><div class="navbar-collapse collapse" id="myNavbar" aria-expanded="false" style="height: 1px;">
          <ul class="quiz nav navbar-nav">
            <li><a href="<?php echo base_url() . 'exam/logout'; ?>">Logout</a></li>
          </ul>
        </div>
    </nav>
                        </div>

                </div>

                <!-- /top navigation -->


                <!-- page content -->
                <div class="right_col" role="main" style="min-height: 746px;">

                    <br>
                    <div class="">

                        <div style="margin-top:40px;"></div>
<div id="ajax_response">

</div>

<div class="page-title">
    <div class="title_left new">
        <h5 style="text-align: center;"><b>Your Result History</b></h5>
    </div>
    <hr>
</div>
<div class="clearfix"></div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12" id="basic_detail_part_1">
             <table id="all_user_list" class="table table-striped table-bordered dt-responsive " cellspacing="0" width="100%">

                    <tbody>
<?php

// echo "<pre>";
// print_r($output_data);
// print_r($_SESSION['quiz_data']);exit;
$final_que = [];
$your_ans = $_SESSION['quiz_data']['answers'];
//print_r($your_ans);exit;
$index = 0;
foreach ($your_ans as $key => $value) {
	//print_r($value);
	foreach ($value as $key => $que) {
		// echo "<br>";

		$final_que[$index] = get_all_question_detail($key);
		$index++;
	}
}
//exit;
//echo "<pre>";
//print_r($final_que);exit;

?>
<tr>
    <td><b>Total Question</b></td>
    <td><?php echo ($output_data['total_questions']) ? ($output_data['total_questions']) : 0; ?></td>

</tr>
<tr>
    <td><b>True Answer</b></td>
    <td><?php echo ($output_data['marks']) ? ($output_data['marks']) : 0; ?></td>
</tr>
<tr>
    <td><b>Wrong Answer</b></td>
    <td><?php echo ($output_data['wrong_total']) ? ($output_data['wrong_total']) : 0; ?></td>
</tr>
<tr>
    <td><b>Marks</b></td>
    <td><?php echo $output_data['marks'] . '/' . $output_data['total_questions']; ?></td>
</tr>
                    </tbody>
                </table>
   </div>

</div>

<div class="page-title">
<div class="row">


<div class="title_left new" style="margin-bottom:0px">
        <h5 style="text-align: center;"><b>View Result</b></h5>
    </div>
    <hr>
	<div style="height:10px; background-color: #FFF"></div>

<div class="col-lg-12" style="background-color: #FFF">

<div class="col-lg-11">
<?php
$p = 1;
//echo "<pre>";print_r($question_list); die;
foreach ($question_list as $key => $value) {  
   
              // echo "<pre>"; echo "value"; print_r($value);           //die;
?>
<div style="float: left;margin-right: 25px; ">Question <?php echo $p; ?></div>
    <div style="float:left;width : 100%;">
  <p id="<?php echo $value['question_id']; ?>" style="width: 95%;"><span><?php echo $value['question_text']; ?></span></p>
<?php

                    $this->db->where('question_id', $value['question_id']);
                    $answer_list = $this->db->get('options')->result_array();

    if($value['question_type'] == "MCQ Single Choice")
    {
                echo '<ul class="form-group options">';
                foreach ($answer_list as $key => $value1) {  
             //  echo "<pre>"; echo "value1"; print_r($value1);           //die;
                    if($value1['id'] == $value['cand_ans_id'])
                    {
                    
                        $checked =  'checked="checked"';
                    }
                    else
                    {
                     $checked = "";   
                    } 
                    if($value['correct_answer_id'] == $value['cand_ans_id'] && $value['cand_ans_id'] == $value1['id'])                  
                    {
                                            $color =  'style="color:green;float:left;"';
                    } 
                    else {
                                            $color =  '';
                    } 
                    if($value['correct_answer_id'] != $value['cand_ans_id'] && $value['cand_ans_id'] == $value1['id'])
                    {
                                            $color =  'style="color:red;float:left;"';
                    }

                    if($value['correct_answer_id'] != $value['cand_ans_id'] && $value['correct_answer_id'] == $value1['id'])                    
                    {
                                            $color =  'style="color:green;float:left;"';
                    }               

                    ?>
                    <li style="width:100%;float:left;">
                    <input type="radio" style="float:left;" id=<?php echo $value1['id']; ?> value= <?php $value1['id']; ?> name="answer_array[]"  disabled <?php echo $checked; ?>  > <p <?php echo $color; //echo $colorwrong; ?> ><?php echo $value1['option_text']; ?> </p>
                    </li> 
                    <?php echo "</br>";
        }
    echo '</ul>';
       // die;   
    }
    else
    {
                //echo "<pre>"; echo "value"; print_r($value);      
        echo '<ul class="form-group options">';
                foreach ($answer_list as $key => $value2) {
                  
                //print_r($value2); 
                 
                $user_ans = explode(",",$value['cand_ans_id']);
                //print_r($user_ans); 
                    if (in_array($value2['id'], $user_ans))
                   // if($value2['id'] == $value['cand_ans_id'])
                    {
                    
                        $checked =  'checked="checked"';
                    }
                    else
                    {
                     $checked = "";   
                    } 
                $correct_answer_array = explode(",",$value['correct_answer_id']);
                    if(in_array($value2['id'], $correct_answer_array))              
                    {
                        $color =  'style="color:green;float:left;"';
                    } 
                    else {
                        $color =  '';
                    } 
                    if($value['correct_answer_id'] != $value['cand_ans_id'] && in_array($value2['id'], $user_ans))
                    {
                                            $color =  'style="color:red;float:left;"';
                    }

                    
$result_common = array_intersect($correct_answer_array, $user_ans);                 
                    
                    if( in_array($value2['id'], $result_common))                    
                    {
                                            $color =  'style="color:green;float:left;"';
                    }  
                    ?>

                    <li style="width:100%;float:left;">
                    <input type="checkbox" style="float:left;" id=<?php echo $value2['id']; ?> value=<?php  $value2['id']; ?> name="answer_array"   disabled  <?php echo $checked;  ?> > <p <?php echo $color; //echo $colorwrong; ?> > <?php echo $value2['option_text']; ?> </p> </li>
               <?php  echo "</br>"; 
               } 
                echo '</ul>';
    }
    ?>
    </div>
<?php  $p++; } $this->session->unset_userdata('quiz_data');  ?> </div></div>

    </div>

</div>
</div>
</div>
<!-- /page content -->

<!-- footer content -->
<footer style="margin-left: 0;">
    <div class="pull-right">
        Innvonix Tech Solutions </div>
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
<script src="<?php echo base_url(); ?>assets/js/custom.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/parsleyjs/dist/parsley.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {


    });
</script></body>
</html>