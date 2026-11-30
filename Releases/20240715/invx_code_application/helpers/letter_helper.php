<?php

/*
    helper created for Letter Management module
*/

//get letter Reference no by passing letter type unique key
function get_letter_ref_count_no(){
	$return_data = NULL;
	$CI = &get_instance();
	$sql_select = array("t1.reference_no");
	$CI->db->select($sql_select);
	$CI->db->from('user_letters t1');
	$CI->db->where('t1.reference_no is NOT NULL', NULL, FALSE);
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->order_by('t1.id', 'desc');
	$CI->db->limit(1);
	$sql_result_set = $CI->db->get();
	if ($sql_result_set->num_rows() > 0) {
		$get_data = $sql_result_set->row();
		$return_data = intval($get_data->reference_no + 1);
	}else{
		$return_data = intval(1);
	}	
	return $return_data;
}

//Get financial year format, format like 202021, for letter generate use this reference no
function get_financial_year($current_year){
	//$current_year = date('Y');
	if(in_array(date('m'), [01,02,03])){
		$pre_text = $current_year - 1;
		$post_text = substr( $current_year, -2);
	}else{
		$pre_text = $current_year;
		$post_text = substr( $current_year, -2) + 1;
	}
	return $pre_text.$post_text;
}

//get Letter templates by using letter type key
function get_letter_templates($letter_type_key = NULL, $letter_type = NULL, $letter_temp_id = NULL){
    $return_data = array();
	$CI = &get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('letter_temp_manages t1');
	$CI->db->join('letter_types t2', 't2.id = t1.letter_type', "inner join");
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t2.status', TRUE);
	$CI->db->where('t2.is_delete', FALSE);
	if(isset($letter_type_key) && !empty($letter_type_key)){
		$CI->db->where('t2.letter_type_key', $letter_type_key);
	}
	if(isset($letter_type) && !empty($letter_type)){
		$CI->db->where('t1.letter_type', $letter_type);
	}
	if(isset($letter_temp_id) && !empty($letter_temp_id)){
		$CI->db->where('t1.id', $letter_temp_id);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
    return $return_data;
}

//count letter type templates
function count_letter_templates($letter_type_key = NULL){
	$return_data = FALSE;
	if($letter_type_key){
		$CI = &get_instance();
		$sql_select = array("t1.id");
		$CI->db->select($sql_select);
		$CI->db->from('letter_temp_manages t1');
        $CI->db->join('letter_types t2', 't2.id = t1.letter_type', "inner join");
		$CI->db->where('t2.letter_type_key', $letter_type_key);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $sql_query = $CI->db->get();
		$count_num_temp = intval($sql_query->num_rows());
		$return_data = $count_num_temp;
	}
	return $return_data;
}

//Get user letter data by using letter type key, candidate id, user id
function get_user_letters_data($letter_type_key, $cand_id = NULL, $uacc_id = NULL, $user_letter_id = NULL, $getNewLetterPera = NULL, $getNewDocKey = NULL){
	$return_data = NULL;
	if($letter_type_key){
		$CI = &get_instance();
		$sql_select = array("t1.*");
		$CI->db->select($sql_select);
		$CI->db->from('user_letters t1');
		$CI->db->where('t1.letter_type_key', $letter_type_key);
		if(isset($cand_id) && !empty($cand_id)){
			$CI->db->where('t1.cand_id', $cand_id);
		}
		if(isset($uacc_id) && !empty($uacc_id)){
			$CI->db->where('t1.uacc_id', $uacc_id);
		}
		if(isset($user_letter_id) && !empty($user_letter_id)){
			$CI->db->where('t1.id', $user_letter_id);
		}
		if(isset($getNewLetterPera) && !empty($getNewLetterPera)){
			$CI->db->where('t1.is_new_doc_letter', $getNewLetterPera);
		}
		if(isset($getNewDocKey) && !empty($getNewDocKey)){
			$CI->db->where('t1.new_letter_key', $getNewDocKey);
		}
		$CI->db->where('t1.status', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->order_by('t1.id', 'ASC');
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->result_array();
		}
	}
	return $return_data;
}

//Get user letter data
function get_user_letter_details($uacc_id = NULL, $user_letter_id = NULL){
	$return_data = NULL;
	$CI = &get_instance();
	$sql_select = array("t1.*", "t2.*", "t1.id as user_letter_doc_id");
	$CI->db->select($sql_select);
	$CI->db->from('user_letters t1');
	$CI->db->join('letter_types t2', 't1.letter_type_key = t2.letter_type_key', "inner join");
	if(isset($uacc_id) && !empty($uacc_id)){
		$CI->db->where('t1.uacc_id', $uacc_id);
	}
	if(isset($user_letter_id) && !empty($user_letter_id)){
		$CI->db->where('t1.id', $user_letter_id);
	}
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t2.status', TRUE);
	$CI->db->where('t2.is_delete', FALSE);
	$CI->db->order_by('t1.id', 'ASC');
	$sql_result_set = $CI->db->get();
	if ($sql_result_set->num_rows() > 0) {
		$return_data = $sql_result_set->result_array();
	}
	return $return_data;
}

//Insert user letter document details
function insert_user_letter($user_letter_data){
    $return_data = FALSE;
    if($user_letter_data){
        $CI = &get_instance();
        try{
            $CI->db->trans_begin();
            $CI->db->insert("user_letters", $user_letter_data);
			$insert_id = $CI->db->insert_id();
            $CI->db->trans_complete();
            if ($CI->db->trans_status() === FALSE) {
				$CI->db->trans_rollback();
				$CI->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$CI->db->trans_commit();
                $return_data = TRUE;
				return $insert_id;
			}
        }catch(Exception $e){
            $CI->db->trans_rollback();
        }
    }
    return $return_data;
}

//Update user letter document details
function update_user_letter($user_letter_id, $user_letter_data, $newDocAppintKey = NULL){
    $return_data = FALSE;
	$passNewDocPera = intval(2);
    if($user_letter_id && $user_letter_data){
        $CI = &get_instance();
        try {
            $CI->db->trans_begin();
            $CI->db->where("id", $user_letter_id);
			if(isset($newDocAppintKey) && !empty($newDocAppintKey)){
				$CI->db->where("is_new_doc_letter", $passNewDocPera);
				$CI->db->where("new_letter_key", $newDocAppintKey);
			}
		    $CI->db->update('user_letters', $user_letter_data);
            $CI->db->trans_complete();
            if ($CI->db->trans_status() === FALSE) {
				$CI->db->trans_rollback();
				$CI->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$CI->db->trans_commit();
                $return_data = TRUE;
				return TRUE;
			}
        } catch (Exception $e) {
			$CI->db->trans_rollback();
		}
    }
    return $return_data;
}

//get letter type data by passing letter type key
function get_letter_type_details($letter_type_key = NULL){
	$return_data = NULL;
	if($letter_type_key){
		$CI = &get_instance();
		$sql_select = array("t1.*");
		$CI->db->select($sql_select);
		$CI->db->from('letter_types t1');
		$CI->db->where('t1.letter_type_key', $letter_type_key);
		$CI->db->where('t1.status', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
	}
	return $return_data;
}

//Get user letter data by using user letter id
function get_appraisal_letter_data($perfo_appraisal_id = NULL){
	$return_data = NULL;
	if($perfo_appraisal_id){
		$CI = &get_instance();
		$sql_select = array("t1.spap_app_letter_id", "t1.spap_app_letterhead_id", "t2.doc_name as letter_name", "t3.doc_name as letter_head_name");
		$CI->db->select($sql_select);
		$CI->db->from('salary_performance_appraisal t1');
		$CI->db->join('user_letters t2', 't2.id = t1.spap_app_letter_id', "inner join");
		$CI->db->join('user_letters t3', 't3.id = t1.spap_app_letterhead_id', "inner join");
		$CI->db->where('t1.spap_id', $perfo_appraisal_id);
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
	}
	return $return_data;
}

//Using user letter id get user letter data
function get_user_letter_record($user_letter_id){
	$return_data = NULL;
	if($user_letter_id){
		$CI = &get_instance();
		$sql_select = array("t1.*");
		$CI->db->select($sql_select);
		$CI->db->from('user_letters t1');
		$CI->db->where('t1.id', $user_letter_id);
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
	}
	return $return_data;
}

//get all main templeteds
function get_letter_type_main_letter($letterId = NULL){
	$return_data = NULL;
	$CI = &get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('letter_types t1');
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	if(isset($letterId) && !empty($letterId)){
		$CI->db->where('t1.id', $letterId);
	}
	$sql_result_set = $CI->db->get();
	if ($sql_result_set->num_rows() > 0) {
		$return_data = $sql_result_set->result_array();
	}
	return $return_data;
}


/*
* IF LETTER EXITs TO get record if not exits to not get result with pass userid, lettertypeid, lettertempid 
*/
function get_user_letter_exits($userid = NULL, $letter_type_id = NULL, $letter_temp_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('user_letters t1');
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t1.uacc_id', $userid);
	$CI->db->where('t1.letter_type_id', $letter_type_id);
	$CI->db->where('t1.letter_temp_id', $letter_temp_id);
	$sql_result_set = $CI->db->get();
	if ($sql_result_set->num_rows() > 0) {
		$return_data = $sql_result_set->result_array();
	}
	return $return_data;
}