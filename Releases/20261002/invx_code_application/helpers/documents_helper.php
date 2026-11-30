<?php

/*
    helper created for Document Management module
*/
//project exists or not
function is_exists_project($pro_id = NULL){
    $return_data = FALSE;
    if($pro_id){
        $CI = &get_instance();
        $CI->db->select("project_id");
        $CI->db->from("project_master");
        $CI->db->where('project_id', $pro_id);
        $CI->db->where('is_delete', FALSE);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
} 

//check document id already exists or not
function isExistsDocs($doc_id = NULL){
	$return_value = FALSE;
	$CI = &get_instance();
	if($doc_id) {
		$CI->db->from('document_masters');
		$CI->db->where("id", $doc_id);
		//$CI->db->where("is_delete", FALSE);
		if ($CI->db->count_all_results() > 0) {
			$return_value = TRUE;
		}
	}
	return $return_value;
}

//check other documents exists or not, Check full path or specific folder name
function isExistsDocUseSlug($doc_path = NULL, $specific_slug = NULL, $pro_id = NULL, $is_other_documents = NULL){
	$return_value = FALSE;
	$CI = &get_instance();
	if($doc_path) {
		$CI->db->from('document_masters');
		if(isset($is_other_documents) && !empty($is_other_documents)){
			$CI->db->where('other_doc', TRUE);
		}
		if(isset($pro_id) && !empty($pro_id)){
			$CI->db->where('pro_id', $pro_id);
		}
		$CI->db->where('is_delete', FALSE);
		$CI->db->group_start();
		$CI->db->where('path', $doc_path);
		$CI->db->or_where('slug', $specific_slug);
		$CI->db->group_end();
		if ($CI->db->count_all_results() > 0) {
			$return_value = TRUE;
		}
	}
	return $return_value;
}

//get slug name using document slug and its parent path
function get_folder_name($slug_name=NULL, $pro_id=NULL, $parent_path=NULL){
	$return_data = "";
	if($slug_name){
		$CI = &get_instance();
		$sql_select = array("t1.*");
		$CI->db->select($sql_select);
		$CI->db->where('t1.slug', $slug_name);
		$CI->db->where('t1.is_delete', FALSE);
		if(isset($parent_path) && $parent_path !== ''){
			$CI->db->where('t1.path', $parent_path);
		}
		if(isset($pro_id) && !empty($pro_id)){
			$CI->db->where('t1.pro_id', $pro_id);
		}else{
			$CI->db->where('t1.other_doc', TRUE);
		}
		$CI->db->where('t1.is_folder', FALSE);
		$CI->db->from('document_masters t1');
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
	}
	return $return_data;
}

//Get documnets all details
function get_pro_doc_details($doc_id=NULL){
	$return_data = "";
	if($doc_id){
		$CI = &get_instance();
		$sql_select = array("t1.*");
		$CI->db->select($sql_select);
		$CI->db->where('t1.id', $doc_id);
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->from('document_masters t1');
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$return_data = $sql_result_set->row();
		}
	}
	return $return_data;
}

//count project members
function count_project_members($pro_id = NULL){
	$return_value = FALSE;
	if($pro_id) {
		$CI = &get_instance();
		$CI->db->from('project_members');
		$CI->db->where("pro_id", $pro_id);
		$CI->db->where("status", TRUE);
		$CI->db->where("is_delete", FALSE);
		$return_value = $CI->db->count_all_results();
	}
	return $return_value;
}

//For share documents, search field Get Specific username for share documents functionality
function search_doc_share_username($search_slug = NULL, $pro_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	$currentUserId = $CI->load->get_var("current_user")['uacc_id'];
	$sql_select = array('t1.uacc_id as user_id, t1.uacc_email as user_email, CONCAT( CONCAT(UCASE(LEFT(t1.first_name,1)),LCASE(SUBSTRING(t1.first_name,2))) , " ", CONCAT(UCASE(LEFT(t1.last_name,1)),LCASE(SUBSTRING(t1.last_name,2))) )  AS user_name, t1.profile_picture as user_image');
	$CI->db->select($sql_select);
	if (!empty($search_slug)) {
		$CI->db->group_start();
		$CI->db->or_like("CONCAT( t1.first_name,  ' ', t1.last_name )", $search_slug);
		$CI->db->or_like('t1.uacc_email', $search_slug);
		$CI->db->group_end();
	}
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t1.uacc_suspend', FALSE);
	$CI->db->from('user_accounts t1');
	if(isset($pro_id) && !empty($pro_id)){
		$CI->db->join('project_members t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$CI->db->where('t2.status', TRUE);
		$CI->db->where('t2.is_delete', FALSE);
		$CI->db->where('t2.pro_id', $pro_id);
	}
	$CI->db->where('t1.uacc_id !=', $currentUserId);
	$CI->db->order_by("t1.first_name", "asc");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

//Get details of documents creation user
function get_docs_create_user_details($doc_id = NULL, $not_is_deleted = TRUE){
	$return_data = array();
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$config_share_permisssion = $CI->config->item("password_share_status");
	if (!empty($doc_id)) {
		$CI->db->select('CONCAT( CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))) , " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2))) ) AS user_name, t3.uacc_email as user_email, t1.uacc_id as user_id, t3.profile_picture as user_image' );
		$CI->db->where('t1.id', $doc_id);
		if(!$is_admin && $not_is_deleted){
			$CI->db->where('t1.is_delete', FALSE);
		}
		$CI->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$CI->db->from('document_masters t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data[0]['doc_permission'] = $config_share_permisssion['is_owner'];
		}
	}
	return $return_data;
}

//Get shared documents details using document id
function get_shared_doc_details_username($doc_id = NULL, $not_is_deleted = TRUE){
	$return_data = array();
	if (isset($doc_id) && !is_null($doc_id)) {
		$CI = &get_instance();
		$is_admin = $CI->auth->is_admin();
		$CI->db->select('t1.doc_permission, CONCAT( CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))) , " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2))) ) AS user_name, t3.uacc_email as user_email, t1.to_uacc_id as user_id, t3.profile_picture as user_image');
		$CI->db->where('t1.doc_id', $doc_id);
		//$CI->db->where('t1.ref_doc_id', $doc_id);
		$CI->db->where('t1.doc_permission is NOT NULL', NULL, FALSE);
		if(!$is_admin && $not_is_deleted){
			$CI->db->where('t1.is_delete', FALSE);
			$CI->db->where('t2.is_delete', FALSE);
		}
		$CI->db->join('document_masters t2', 't1.doc_id = t2.id', "inner join");
		$CI->db->join('user_accounts t3', 't1.to_uacc_id = t3.uacc_id', "inner join");
		$CI->db->order_by("user_name", "ASC");
		$CI->db->from('document_shares t1');
		$sql_query = $CI->db->get();//print_r($this->db->last_query());exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

//Check employee have project permission
function is_project_permission($pro_id=NULL){
    $return_value = FALSE;
    $CI = &get_instance();
	if($pro_id) {
        $current_user_id = $CI->load->get_var("current_user")['uacc_id'];
		$CI->db->from('project_members t1');
        $CI->db->where("t1.pro_id", $pro_id);
        $CI->db->where("t1.uacc_id", $current_user_id);
        $CI->db->where("t1.status", TRUE);
		$CI->db->where("t1.is_delete", FALSE);
		if ($CI->db->count_all_results() > 0) {
			$return_value = TRUE;
		}
	}
	return $return_value;
}

//check project share permission
function is_project_share_permission($pro_id=NULL){
	$return_value = FALSE;
    $CI = &get_instance();
	if($pro_id) {
        $current_user_id = $CI->load->get_var("current_user")['uacc_id'];
		$CI->db->from('project_master t1');
		$CI->db->join('document_masters t4', 't4.pro_id = t1.project_id', 'left');
		$CI->db->join('document_shares t5', 't5.doc_id = t4.id AND t5.is_delete = 0', 'left');
		$CI->db->where("t1.project_id", $pro_id);
		$CI->db->where("t1.is_delete", FALSE);
		$CI->db->group_start();
		$CI->db->where("t5.to_uacc_id", $current_user_id);
		$CI->db->or_where("t1.project_created_by", $current_user_id);
		$CI->db->or_where("t4.uacc_id", $current_user_id);
		$CI->db->group_end();
        $CI->db->where("t1.status", TRUE);
		if ($CI->db->count_all_results() > 0) {
			$return_value = TRUE;
		}
	}
	return $return_value;
}

//check file sharing permission
function is_file_sharing_permission($full_path = NULL, $specific_slug = NULL, $to_uacc_id = NULL){
	$return_value = FALSE;
	if($full_path){
		$get_slug = substr(strrchr(rtrim($full_path, '/'), '/'), 1);
		$remove_last_slash = rtrim($full_path, '/');
		$get_path = preg_replace('#[^/]*$#', '', $remove_last_slash);
		$CI = &get_instance();
		$CI->db->select('t1.id');
		$CI->db->from('document_masters t1');
		$CI->db->join('document_shares t2', 't2.doc_id = t1.id AND t2.to_uacc_id = ' . (int)$to_uacc_id . ' AND t2.is_delete = 0', 'left');
		$CI->db->group_start();
			$CI->db->where('t1.path', $full_path);
			$CI->db->or_group_start();
				$CI->db->where('t1.path', $get_path);
				$CI->db->where('t1.slug', $get_slug);
			$CI->db->group_end();
		$CI->db->group_end();

		if($to_uacc_id){
			$CI->db->group_start();
			$CI->db->where('t2.id IS NOT NULL', NULL, FALSE);
			$CI->db->or_where('t1.uacc_id', $to_uacc_id);
			$CI->db->group_end();
		}
		$CI->db->where('t1.is_delete', FALSE);
		if ($CI->db->count_all_results() > 0) {
			$return_value = TRUE;
		}
	}
	return $return_value;
}

//Get specific path permission
function get_path_permission($full_path = NULL, $to_uacc_id = NULL, $pro_id = NULL, $other_doc = NULL){
	$return_data = FALSE;
	if($full_path && $to_uacc_id){
		$slug = substr(strrchr(rtrim($full_path, '/'), '/'), 1);
		$remove_last_slash = rtrim($full_path, '/');
		$loc_path = preg_replace('#[^/]*$#', '', $remove_last_slash);
		$CI = &get_instance();
		$CI->db->select('t2.doc_permission, t1.uacc_id');
		$CI->db->from('document_masters t1');
		$CI->db->join('document_shares t2', 't2.doc_id = t1.id AND t2.to_uacc_id = ' . (int)$to_uacc_id . ' AND t2.is_delete = 0', 'left');
		$CI->db->where('t1.path', $loc_path);
		$CI->db->where('t1.slug', $slug);
		if($pro_id){
			$CI->db->where('t1.pro_id', $pro_id);
		}
		if($other_doc){
			$CI->db->where('t1.other_doc', TRUE);
		}
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$get_data = $sql_query->row();
			if($get_data->uacc_id == $to_uacc_id){
				$return_data = 4;
			}else{
				$return_data = $get_data->doc_permission;
			}
		}
	}
	return $return_data;
}

//Get specific document permission
function is_document_permission($doc_id = NULL, $to_uacc_id = NULL){
	$return_data = FALSE;
	if($doc_id && $to_uacc_id){
		$CI = &get_instance();
		$CI->db->select('t2.doc_permission, t1.uacc_id');
		$CI->db->from('document_masters t1');
		$CI->db->join('document_shares t2', 't2.doc_id = t1.id AND t2.to_uacc_id = ' . (int)$to_uacc_id . ' AND t2.is_delete = 0', 'left');
		$CI->db->where('t1.id', $doc_id);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$get_data = $sql_query->row();
			if($get_data->uacc_id == $to_uacc_id){
				$return_data = 4;
			}else{
				$return_data = $get_data->doc_permission;
			}
		}
	}
	return $return_data;
}

//Generate slug name using name
function generate_slug($name = NULL){
	$return_data = FALSE;
	if(!empty($name)){
		$slug = trim($name);
		$slug = preg_replace('/\s+/', '-', $slug);
		$slug = strtolower($slug);
		$return_data = $slug;
	}
	return $return_data;
}

//Delete specific records before folder and file creation
function delete_specific_doc($doc_id = NULL, $to_uacc_id = NULL){
	if($doc_id && $to_uacc_id){
		$CI = &get_instance();
		$CI->db->where('doc_id', $doc_id);
		$CI->db->where('ref_doc_id', $doc_id);
		$CI->db->where('to_uacc_id', $to_uacc_id);
		$CI->db->delete('document_shares');
	}
}

//Document user active list
function docUserActiveList(){
	$returnData = NULL;
	$CI = &get_instance();
	$CI->db->select('t1.uacc_id,t1.first_name,t1.last_name');
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t1.uacc_suspend', FALSE);
	$CI->db->from('user_accounts t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$returnData = $sql_query->result_array();
	}
	return $returnData;
}

/**pass slug to get id of destination folder */
function getDestinationFolderDetail($slug = NULL, $path = NULL, $fileName = NULL,$pro_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	$CI->db->select('t1.*');
	$CI->db->where('t1.is_delete', FALSE);
	if(isset($slug) && !empty($slug)){
		$CI->db->where('t1.slug', $slug);
	}
	if(isset($path) && !empty($path)){
		$CI->db->where('t1.path', $path);
	}
	if(isset($fileName) && !empty($fileName)){
		$CI->db->where('t1.name', $fileName);
	}
	if(isset($pro_id) && !empty($pro_id)){
		$CI->db->where('t1.pro_id', $pro_id);
	}
	$CI->db->from('document_masters t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$returnData = $sql_query->result_array();
	}
	return $returnData;
}