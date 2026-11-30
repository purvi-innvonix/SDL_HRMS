<?php
$back_link = base_url() . "candidate/candidate/";
?>
<style type="text/css">
ul {
  list-style-type: none;
}
</style>
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3><span class="text-semibold">
            <?php echo $page_title; ?></span></h3>
        <a class="heading-elements-toggle"><i class="icon-more"></i></a></div>
        <div class="heading-elements">
            <div class="heading-btn-group">
                <a href="<?php echo $back_link; ?>" class="btn theme-bg-color btn-labeled"><b><i class="icon-arrow-left7"></i></b>Back</a>
            </div>
        </div>
    </div>
</div>
<div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel-heading">
        </div>
        <div class="panel">
            <div class="panel-body">
            <?php if (!empty($output_data['result_data']) && isset($output_data['result_data'])) {?>
                <div class="dashboard">
                <div class="dashboard-container marks">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 result">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div id="rcorners1"><div class="mark">
                <?php echo ($output_data['result_data'][0]['total']) ? ($output_data['result_data'][0]['total']) : 0; ?>
                </div></div>
                <div class="mark_tag blue_color">Total Question</div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div id="rcorners2"><div class="mark">
                <?php echo ($output_data['result_data'][0]['true_ans']) ? ($output_data['result_data'][0]['true_ans']) : 0; ?>
                </div></div>
                <div class="mark_tag green_color">True Answer</div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div id="rcorners3"><div class="mark">
                <?php echo ($output_data['result_data'][0]['wrong_ans']) ? ($output_data['result_data'][0]['wrong_ans']) : 0; ?>
                </div></div>
                <div class="mark_tag red_color" >Wrong Answer</div>
                </div>
                </div>
                </div>

                <div class="dashboard-container total result">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style='margin-top: 2%;margin-bottom:2%;'>

                <div id="circle"><div class="mark_total">
                <?php echo $output_data['result_data'][0]['true_ans'] . '/' . $output_data['result_data'][0]['total']; ?>
                </div></div>
                <div class="mark_tag pista_color">Total Marks</div>

                </div>
                </div>
                </div>
            <?php } else {
	echo '<div class="alert bg-info alert-styled-left"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button> No result history available for this user</div>';
	echo '<h3><b><center>' . 'NOT AVAILABLE' . '</center></b></h3>';
}
?>


<?php
if (!empty($output_data['result_data']) && isset($output_data['result_data'])) {
	?>

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="total_result">
                    <div class="total_result-container">

                    <div class="total_result_data col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="question col-lg-10 col-md-10 col-sm-11 col-xs-11 col-lg-offset-1">

                    <?php
$p = 1;
	foreach ($question_list as $key => $value) {
		?>
                    <div class="que col-lg-12 col-md-12 col-sm-12 col-xs-12">

                    <h4>
                        <span>Q<?php echo $p; ?></span>
                        <strong><?php echo html_entity_decode($value['question_text']); ?></strong>
                    </h4>
                    <ul>

                    <?php
$this->db->where('question_id', $value['question_id']);
		$answer_list = $this->db->get('options')->result_array();

		if ($value['question_type'] == "MCQ Single Choice") {
			echo '<li>';
			foreach ($answer_list as $key => $value1) {
				if ($value1['id'] == $value['cand_ans_id']) {
					$checked = 'checked';
				} else {
					$checked = '';
				}

				if ($value['correct_answer_id'] == $value['cand_ans_id'] && $value['cand_ans_id'] == $value1['id']) {
					$color_class = 'green_color';
				} else {
					$color_class = '';
				}

				if ($value['correct_answer_id'] != $value['cand_ans_id'] && $value['cand_ans_id'] == $value1['id']) {
					$color_class = 'red_color';
				}
				if ($value['correct_answer_id'] != $value['cand_ans_id'] && $value['correct_answer_id'] == $value1['id']) {
					$color_class = 'green_color';
				}
				?>

                   <!-- <ul>
                    <li> -->
                     <span class="<?php echo $checked; ?>">
                         <input type="radio" id=<?php echo $value1['id']; ?> value= <?php $value1['id'];?> name="answer_array[]" disabled>
                     </span>
                    <div class=" <?php echo $color_class; ?> ">
                      <?php echo str_replace('&lt;br/&gt;', '<br>', $value1['option_text']); ?>
                    </div>
                    <?php
}
			echo '</li>';
		} else {
			echo '<li>';
			foreach ($answer_list as $key => $value2) {

				$user_ans = explode(",", $value['cand_ans_id']);
				$correct_answer_array = explode(",", $value['correct_answer_id']);

				if (in_array($value2['id'], $user_ans)) {
					$checked = 'checked';
				} else {
					$checked = '';
				}

				if (in_array($value2['id'], $correct_answer_array)) {
					$color_class = 'green_color';
				} else {

					$color_class = '';

					if (in_array($value2['id'], $user_ans)) {
						$color_class = 'red_color';
					}

				}

				/*if ($value['correct_answer_id'] != $value['cand_ans_id'] && in_array($value2['id'], $user_ans)) {
					                        $color_class = 'red_color';
					                    }

					                    $result_common = array_intersect($correct_answer_array, $user_ans);
					                    if (in_array($value2['id'], $result_common)) {
					                        $color = 'green_color';
				*/
				?>

                            <span class=" chkbox <?php echo $checked; ?>">
                            <input type="checkbox" id="<?php echo $value2['id']; ?>" value="<?php $value2['id'];?> name="answer_array[]" disabled>
                            </span>
                            <div class="<?php echo $color_class; ?>"><?php echo str_replace('&lt;br/&gt;', '<br>', $value2['option_text']); ?>
                            </div>
                            <?php
}
			echo '</li>';
		}
		?>

                    </ul>
                    </div>
                    <?php
$p++;
	}
	$this->session->unset_userdata('quiz_data');?>




                    </div>
                    </div>

                    </div>
                    </div>
                    </div>
                    <?php }?>


            </div>
        </div>
    </div>
</div>