<?php
$is_admin = $is_letter_btn_access = $is_emp_page = FALSE;
$get_letters_data = array();
$put_letter_data = array();
$is_edit;
$is_doc_view = $is_doc_insert = $is_doc_edit = $is_doc_delete = NULL;

if (isset($cnt_settings) && !empty($cnt_settings)) {
    $cnt_child = $cnt_settings["cnt_child"];
    $cnt_key = $cnt_settings["cnt_key"];
    $child = $cnt_settings["child"];

    $child_document_view = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_1'];
    $child_document_insert = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_2'];
    $child_document_edit = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_3'];
    $child_document_delete = $cnt_child["cnt_10_6"]['childs']['cnt_10_6_4'];
    if ($this->auth->is_privileged($child_document_view["privilege_key"], $child_document_view["privilege_require"])) {
        $is_doc_view = TRUE;
    }
    if ($this->auth->is_privileged($child_document_insert["privilege_key"], $child_document_insert["privilege_require"])) {
        $is_doc_insert = TRUE;
    }
    if ($this->auth->is_privileged($child_document_edit["privilege_key"], $child_document_edit["privilege_require"])) {
        $is_doc_edit = TRUE;
    }
    if ($this->auth->is_privileged($child_document_delete["privilege_key"], $child_document_delete["privilege_require"])) {
        $is_doc_delete = TRUE;
    }
}

$offer_letter_key = $this->offer_letter_key;
$appointment_letter_key = $this->appointment_letter_key;
$probation_from_training_key = $this->probation_from_training;
$confirmation_letter_key = $this->confirmation_letter_key;
$desingation_upgrade_letter_key = $this->desingation_upgrade_letter_key;
$appraisal_letter_key = $this->appraisal_letter_key;
$experience_letter_key = $this->experience_letter_key;
$relieving_letter_key = $this->relieving_letter_key;
$letter_head_value = $this->letter_head_value;
$print_letter_value = $this->print_letter_value;
$background_border_image = base_url() . 'assets/images/user_letter.png';

if ($this->auth->is_admin()) {
    $is_admin = TRUE;
}

if($profile_data){
    $user_accounts = $profile_data['user_accounts'];
    $user_uacc_id = $user_accounts['uacc_id'];
    $uacc_active = $user_accounts['uacc_active'];
    $uacc_suspend = $user_accounts['uacc_suspend'];
    $uacc_ext_join_status = $user_accounts['uacc_ext_join_status'];
    $uacc_ext_probation_date = $user_accounts['uacc_ext_probation_date'];
    $uacc_ext_confirmation_date = $user_accounts['uacc_ext_confirmation_date'];
    $uacc_ext_start_training_date = $user_accounts['uacc_ext_start_training_date'];
    $uacc_aws_folder = $user_accounts['uacc_aws_folder'];
    $final_good_bye = $user_accounts['final_good_bye'];

    $aws_link_url = "profile/get_aws_file/".$uacc_aws_folder;
    if($is_emp_edit){
        $is_emp_page = TRUE;
        $aws_link_url = "user/get_aws_file/".$uacc_aws_folder;
    }
    //Get letter data
    $get_letters_data = $profile_data['get_letters_data'];
}
if($all_letter_types_list){
    foreach ($all_letter_types_list as $key => $all_let_type) {
        if($all_let_type['letter_type_key'] == $appointment_letter_key){
            $app_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $probation_from_training_key){
            $prob_train_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $confirmation_letter_key){
            $confirm_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $desingation_upgrade_letter_key){
            $design_up_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $experience_letter_key){
            $experience_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $relieving_letter_key){
            $relieving_letter_title_display = $all_let_type['front_end_text'];
        }
    }

}

/*if($all_letter_types_list){
    foreach ($all_letter_types_list as $key => $all_let_type) {
        if($all_let_type['letter_type_key'] == $appointment_letter_key){
            $app_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $probation_from_training_key){
            $prob_train_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $confirmation_letter_key){
            $confirm_letter_title_display = $all_let_type['front_end_text'];
        }
        if($all_let_type['letter_type_key'] == $desingation_upgrade_letter_key){
            $design_up_letter_title_display = $all_let_type['front_end_text'];
        }
    }

}*/

//using loop get value
$getLetterTypeKeyArray = array();
$documentsArray = array();
$getLetterTypeKeyValue = array();

// echo "get all letter data for the user <pre>";
// print_r($get_letters_data);
// exit;


if($get_letters_data && !empty($get_letters_data)){
    foreach ($get_letters_data as $key => $letter_value) {
        $uniq_letter_id = $letter_value['uniq_letter_id'];
        $get_letter_type_key = $letter_value['letter_type_key'];
        $get_is_letter_type = $letter_value['is_letter_type'];
        $getLetterTypeKeyArray[] = $uniq_letter_id;
        $getLetterTypeKeyValue[] = $get_letter_type_key;
        if(!isset($documentsArray[$uniq_letter_id])){
            $documentsArray[$uniq_letter_id] = $letter_value;
        }
        if($letter_value['is_letter_type'] == 1){
            $documentsArray[$uniq_letter_id]['print_pdf'] = $letter_value['doc_name'];
            $documentsArray[$uniq_letter_id]['print_user_letter_doc_id'] = $letter_value['user_letter_doc_id'];
        }else if($letter_value['is_letter_type'] == 0){
            $documentsArray[$uniq_letter_id]['letter_head_pdf'] = $letter_value['doc_name'];
            $documentsArray[$uniq_letter_id]['letter_head_user_letter_doc_id'] = $letter_value['user_letter_doc_id'];
        }
    }
}

//Check appoinment letter key exists or not
$is_exists_appoinment_letter = $is_exists_training_letter = $is_exists_confirmation_letter = $is_exists_designation_upgrade_letter = $is_exists_appraisal_letter = FALSE;
if (in_array($appointment_letter_key, $getLetterTypeKeyValue)){
    $is_exists_appoinment_letter = TRUE;
}
if (in_array($probation_from_training_key, $getLetterTypeKeyValue)){
    $is_exists_training_letter = TRUE;
}
if (in_array($confirmation_letter_key, $getLetterTypeKeyValue)){
    $is_exists_confirmation_letter = TRUE;
}
if (in_array($desingation_upgrade_letter_key, $getLetterTypeKeyValue)){
    $is_exists_designation_upgrade_letter = TRUE;
}
if (in_array($appraisal_letter_key, $getLetterTypeKeyValue)){
    $is_exists_appraisal_letter = TRUE;
}
if (in_array($experience_letter_key, $getLetterTypeKeyValue)){
    $is_exists_experience_letter = TRUE;
}
if (in_array($relieving_letter_key, $getLetterTypeKeyValue)){
    $is_exists_relieving_letter = TRUE;
}
?>
<div class="row letter-contain-row">

    <?php if(isset($is_admin)){ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ver-content"> 
            <!-- Create Document div -->
            <div class="generateLetter">
            <!-- <a class="btn theme-bg-color btn-labeled letter-dynamic-generate"><b><i class="icon-plus3"></i></b>Create Document</a>  -->
            <a data-can-id=<?php echo $user_uacc_id; ?> data-popup='tooltip' class='btn theme-bg-color btn-labeled' id="letter-dynamic-generate"> <b><i class="icon-plus3"></i></b>Create Document</a>
            </div>
        </div>
    <?php } ?>

    <?php 
        if(!empty($documentsArray)){
            foreach ($documentsArray as $key => $doc_value) {
                $user_letter_id = $getLetterKey = $cand_id = $ref_no_count = $header_title = $reference_no = $pdf_print_file = $letter_head_file = NULL;
                $doc_letterhead_pdf = $doc_print_pdf = $regenerate_button = $letter_head_file = $pdf_print_file = NULL;
                $letter_head_title = $print_pdf_file_url = $letterhead_pdf_file_url = $doc_new_key = $get_sub_title = $letter_temp_id = $name_of_sub_title = NULL;
                $is_new_doc_letter = intval(1);
                $user_letter_id = $doc_value['print_user_letter_doc_id'];
                $user_letterhead_id = $doc_value['letter_head_user_letter_doc_id'];
                $getLetterKey = $doc_value['letter_type_key'];
                $doc_print_pdf = $doc_value['print_pdf'];
                $doc_letterhead_pdf = $doc_value['letter_head_pdf'];
                $cand_id = $doc_value['cand_id'];
                $ref_no_count = $doc_value['reference_no'];
                $header_title = ucwords($doc_value['front_end_text']);
                $reference_no = "INVX/HR/".$ref_no_count."/202021";
                $rege_button_title = "Re-Generate";
                $print_pdf_file_url = $aws_link_url . $doc_print_pdf;
                $letterhead_pdf_file_url = $aws_link_url . $doc_letterhead_pdf;
                $letter_head_title = $header_title." head";
                $is_new_doc_letter = $doc_value['is_new_doc_letter'];
                $doc_new_key = $doc_value['new_letter_key'];
                $letter_temp_id = $doc_value['letter_temp_id'];
                $get_sub_title = get_letter_templates(NULL, NULL, $letter_temp_id);
                $name_of_sub_title = $get_sub_title[0]['title'];
                
                $letter_head_file = "<a class='offer-caret-value' href='".site_url($letterhead_pdf_file_url)."' target='_blank' title='".$letter_head_title."'><i class='icon-file-pdf font-offer-lg theme-color'></i></a>";
                $pdf_print_file = "<a class='offer-caret-value' href='".site_url($print_pdf_file_url)."' target='_blank' title='".$header_title."'><i class='icon-printer font-offer-lg theme-color'></i></a>";

                if($getLetterKey == $offer_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-can-id='".$cand_id."'  title='".$rege_button_title."' data-popup='tooltip' class='btn btn-primary btn-sm offer_give_frm_btn offer-caret-value user-letter-btn offer_give_frm_btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-can-id='".$cand_id."'  title='".$rege_button_title."' data-popup='tooltip' class='btn btn-primary btn-sm offer_give_frm_btn offer-caret-value user-letter-btn offer_give_frm_btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $appointment_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-title= '".$header_title."' title='".$rege_button_title."' id='appoi-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-title= '".$header_title."' title='".$rege_button_title."' id='appoi-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $probation_from_training_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-title= '".$header_title."' title='".$rege_button_title."' id='training-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-title= '".$header_title."' title='".$rege_button_title."' id='training-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $confirmation_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-title= '".$header_title."' title='".$rege_button_title."' id='confirmation-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-title= '".$header_title."' title='".$rege_button_title."' id='confirmation-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $desingation_upgrade_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='desig-upgrade-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='desig-upgrade-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $appraisal_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='appraisal-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='appraisal-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $experience_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='experience-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>";
                    }else{
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='experience-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>";
                    }
                }else if($getLetterKey == $relieving_letter_key){
                    if($is_new_doc_letter == intval(2)){
                        // $regenerate_button = "";
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='relieving-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='".$is_new_doc_letter."' data-new-key='".$doc_new_key."'>".$rege_button_title."</a>"; 
                    }else{
                        $regenerate_button = "<a data-print-id='".$user_letter_id."' data-letter-head-id = '".$user_letterhead_id."' data-title= '".$header_title."' title='".$rege_button_title."' id='relieving-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn' data-new-pera='' data-new-key=''>".$rege_button_title."</a>"; 
                    }  
                }

                //Appraisal letter only can access by admin only
                if(($getLetterKey == $appraisal_letter_key && $is_admin) || ($getLetterKey != $appraisal_letter_key)){    
    ?>
                    <div class="col-lg-2 col-md-2 col-xs-6 user-letter-box">
                        <div class="offer-heading text-bold text-nowrap text-center">
                            <h7><u><?= $header_title; ?></u></h7>
                        </div>
                        <div class="content-overlay-icon">
                            <img class="letter-image" src="<?php echo $background_border_image; ?>">
                            <div class="overlay-block-content">
                                <p class="letter-ref-no text-bold"><?= $reference_no; ?></p>
                                <?php 
                                    if($is_emp_edit){
                                        if($is_doc_edit){
                                            echo $letter_head_file;
                                            echo $pdf_print_file;
                                        }
                                        if($is_doc_insert){
                                            echo $regenerate_button;
                                        }
                                    }else{
                                        echo $letter_head_file;
                                    }
                                ?>
                            </div>
                            <?php if(!empty($name_of_sub_title)){?>
                             <h7><u><p class="sub_title_letter"> <?= $name_of_sub_title ?></p></h7></u>   
                             <?php } ?>
                        </div>
                    </div>
<?php
                }               
            }
        }
?>

    <?php
    //if letter is not generated then for generate
        if(!$is_exists_appoinment_letter && $uacc_active && $uacc_suspend == intval(0) && count($uacc_suspend) > 0 && $is_emp_edit){
    ?>    
            <div class="col-lg-2 col-md-2 col-xs-6">
                <div class="offer-heading text-bold text-nowrap">
                    <h7><u><?= $app_letter_title_display; ?></u></h7>
                </div>
                <div class="content-overlay-icon">
                    <img class="letter-image" src="<?php echo $background_border_image; ?>">
                    <div class="overlay-block-content">
                        <a title='Generate' id='appoi-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn'>Generate</a>
                    </div>
                </div>
            </div>
    <?php
        }
    ?>   

    <?php
    //for On Probation from Training
       if(!$is_exists_training_letter && $uacc_ext_start_training_date && $is_emp_edit){
    ?>
        <div class="col-lg-2 col-md-2 col-xs-6 user-letter-box">
            <div class="offer-heading text-bold text-nowrap text-center">
                <h7><u><?= $prob_train_letter_title_display; ?></u></h7>
            </div>
            <div class="content-overlay-icon">
                <img class="letter-image" src="<?php echo $background_border_image; ?>">
                <div class="overlay-block-content">
                    <a title='Generate' data-title='<?= $prob_train_letter_title_display; ?>' id='training-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn'>Generate</a>
                </div>
            </div>
        </div>
    <?php
        }
    ?>

    <?php
    //for Confirmation letter from Probation period
        if(!$is_exists_confirmation_letter && $uacc_ext_join_status == intval(1) && $uacc_ext_confirmation_date && $is_emp_edit){
    ?>
        <div class="col-lg-2 col-md-2 col-xs-6 user-letter-box">
            <div class="offer-heading text-bold text-nowrap text-center">
                <h7><u><?= $confirm_letter_title_display; ?></u></h7>
            </div>
            <div class="content-overlay-icon">
                <img class="letter-image" src="<?php echo $background_border_image; ?>">
                <div class="overlay-block-content">
                    <a title='Generate' data-title= '<?= $confirm_letter_title_display; ?>' id='confirmation-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn'>Generate</a>
                </div>
            </div>
        </div>
    <?php
        } 
    ?> 

    <?php
    //for Experience letter
        if(!$is_exists_experience_letter && $final_good_bye && $is_emp_edit){
    ?>
        <div class="col-lg-2 col-md-2 col-xs-6 user-letter-box">
            <div class="offer-heading text-bold text-nowrap text-center">
                <h7><u><?= $experience_letter_title_display; ?></u></h7>
            </div>
            <div class="content-overlay-icon">
                <img class="letter-image" src="<?php echo $background_border_image; ?>">
                <div class="overlay-block-content">
                    <a title='Generate' data-title= '<?= $experience_letter_title_display; ?>' id='experience-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn'>Generate</a>
                </div>
            </div>
        </div>
    <?php
        } 
    ?> 

    <?php
    //for Relieving letter
        if(!$is_exists_relieving_letter && $final_good_bye && $is_emp_edit){
    ?>
        <div class="col-lg-2 col-md-2 col-xs-6 user-letter-box">
            <div class="offer-heading text-bold text-nowrap text-center">
                <h7><u><?= $relieving_letter_title_display; ?></u></h7>
            </div>
            <div class="content-overlay-icon">
                <img class="letter-image" src="<?php echo $background_border_image; ?>">
                <div class="overlay-block-content">
                    <a title='Generate' data-title= '<?= $relieving_letter_title_display; ?>' id='relieving-letter-btn' data-popup='tooltip' class='btn btn-primary btn-sm user-letter-btn'>Generate</a>
                </div>
            </div>
        </div>
    <?php
        } 
    ?>  

</div>