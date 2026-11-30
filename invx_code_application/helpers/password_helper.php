<?php

/*
    helper created for Password Management module
*/

/*
	Get admin email id
*/
function get_admin_email(){
	$return_data = array();
	$CI = &get_instance();
	$sql_select = array('uacc_email');
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts');
	$CI->db->where("is_admin", TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->row();
	}
	return $return_data;
}

//Get password details
function get_password_details($pass_id = NULL, $not_is_deleted = TRUE){
	$return_data = array();
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$current_user_id = $CI->load->get_var("current_user")['uacc_id'];
	$admin_id = get_admin_id();
	
	$sql_select = array('*');
    $CI->db->select($sql_select);
	$CI->db->from('passwords');
	if(!$is_admin && $not_is_deleted){
		$CI->db->where("is_delete", FALSE);
	}
	if(isset($pass_id) && !empty($pass_id)){
		$CI->db->where("id", $pass_id);
	}

	/*if($admin_id != $current_user_id){
		$CI->db->where("uacc_id !=", $admin_id);
	}*/
	$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			if(isset($pass_id) && !empty($pass_id)){
				$return_data = $sql_query->row();
			}else{
				$return_data = $sql_query->result_array();
			}
		}
	return $return_data;
}

//Check password is exists or not
function is_exits_password($id = NULL, $not_is_deleted = TRUE){
	$return_value = FALSE;
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$current_user_id = $CI->load->get_var("current_user")['uacc_id'];
	$admin_id = get_admin_id();

		if (isset($id) && !is_null($id)) {
			$CI->db->from('passwords');
			$CI->db->where("id", $id);
			if(!$is_admin && $not_is_deleted){
				$CI->db->where("is_delete", FALSE);
			}
			/*if($admin_id != $current_user_id){
				$CI->db->where("uacc_id !=", $admin_id);
			}*/
			if ($CI->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
}

//Check password is exists or not
function is_exits_group($group_id = NULL){
	$return_value = FALSE;
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
		if (isset($group_id) && !empty($group_id)) {
			$CI->db->from('password_group');
			$CI->db->where("id", $group_id);

			if(!$is_admin){
				$CI->db->where("is_delete", FALSE);
			}

			if ($CI->db->count_all_results() > 0) {
				$return_value = TRUE;
			}
		}
		return $return_value;
}

//Insert password history data in password_archives table
function password_history_insert($history_data = NULL){
	$return_data = FALSE;
	if(isset($history_data) && !empty($history_data)){
		$CI = &get_instance();	
		$history_add = $CI->db->insert("password_archives", $history_data);
		if ($history_add) {
			return true;
		}
		return false;
	}
	return $return_data;
}

//Insert shared password data
function shared_password_insert($owner_shared_data = NULL){
	$return_data = FALSE;
	if(isset($owner_shared_data) && !empty($owner_shared_data)){
		$CI = &get_instance();	
		$shared_add = $CI->db->insert("password_shares", $owner_shared_data);
		if ($shared_add) {
			return true;
		}
		return false;
	}
	return $return_data;
}

/*
Get all data of group details
by passing paramater as group_id, array of list of group
*/
function get_group_details($id = NULL, $group_list_array = array()){
  	$return_data = array();
    $CI = &get_instance();
	$is_admin = $CI->auth->is_admin();

    $sql_select = array('*');
	$CI->db->select($sql_select);
	if(!$is_admin){
		$CI->db->where('is_delete', FALSE);
	}

	if(isset($id) && !empty($id) && empty($group_list_array)){
		$CI->db->where('id', $id);
	}elseif(isset($group_list_array) && !empty($group_list_array)){
		$CI->db->where_in('id', $group_list_array);
		$CI->db->order_by("created_date", "DESC");
		$CI->db->order_by("title", "asc");
		$CI->db->limit(10);
	}elseif($is_admin){
		$CI->db->order_by("created_date", "DESC");
		$CI->db->order_by("title", "asc");
		$CI->db->limit(10);
	}

	$CI->db->from('password_group');
	$sql_query = $CI->db->get();//print_r($CI->db->last_query());
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			if(isset($id) && !empty($id)){
				$return_data = $return_data[0];
			}
		}
	return $return_data;  
}

//get group users listing data
function get_group_users_details($group_id = NULL, $uacc_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();

	if(!empty($group_id)){
		$sql_select = array('*');
		$CI->db->select($sql_select);
		if(!$is_admin){
			$CI->db->where('is_delete', FALSE);
		}
		$CI->db->where('password_group_id', $group_id);

		if(isset($uacc_id) && !empty($uacc_id)){
			$CI->db->where('uacc_id', $uacc_id);
		}
		$CI->db->from('password_group_users');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			if(isset($uacc_id) && !empty($uacc_id)){
				$return_data = $return_data[0];
			}
		}
		return $return_data;
	}
}


/*
get users group list, list of groups where user are involved in group
by passing user_id as a parameter
*/
function get_user_groups_list($user_id = NULL){
	$store_data = array();
	$return_data = array();
	if(isset($user_id) && !empty($user_id)){
		$CI = &get_instance();
		$CI->db->select('t1.id as group_id');
		$CI->db->where('t1.uacc_id', $user_id);
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->from('password_group t1');
		$query1 = $CI->db->get_compiled_select();

		$CI = &get_instance();
		$CI->db->select('t1.password_group_id as group_id');
		$CI->db->where('t1.uacc_id', $user_id);
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->from('password_group_users t1');
		$query2 = $CI->db->get_compiled_select();

		$query_merge = $CI->db->query($query1 . ' UNION ' . $query2);
//print_r($CI->db->last_query());exit;
		if ($query_merge->num_rows() > 0) {
			$store_data = $query_merge->result_array();
			foreach ($store_data as $key => $value) {
				$return_data[] = $value['group_id'];
			}
		}
	}
	return $return_data;

}

//get group user list, group members list
function get_group_user_list($group_id = NULL){
	$return_data = array();
	if(isset($group_id) && !empty($group_id)){
		$CI = &get_instance();
		$CI->db->select('t2.uacc_id as uacc_id, t1.user_role, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS group_member_name, t2.uacc_email, t2.profile_picture');
		$CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT join");
		$CI->db->from('password_group_users t1');
		$CI->db->where('t1.password_group_id', $group_id);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}
// To select all the group user list
function get_group_user_list_share($group_id = NULL){
	$return_data = array();
	if(isset($group_id) && !empty($group_id)){
		$CI = &get_instance();
		$CI->db->select('t2.uacc_id as uacc_id, t1.user_role, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS group_member_name, t2.uacc_email, t2.profile_picture');
		$CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT join");
		$CI->db->from('password_group_users t1');
		$CI->db->where('t1.password_group_id', $group_id);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}
//For share password, search field Get Specific username for share password functionality
function search_share_username($search_slug = NULL, $get_group_slug = NULL){
	$return_data = $getGroupUserList = $getOnlyUserGroup = array();

	//if group slug is getting to first get group user list
	if(isset($get_group_slug) && !empty($get_group_slug)){
		$getGroupUserList = get_group_user_list_share($get_group_slug);
		foreach ($getGroupUserList as $key => $value) {
			$getOnlyUserGroup[] = $value['uacc_id'];
		}
	} //End
	$CI = &get_instance();
	$currentUserId = $CI->load->get_var("current_user")['uacc_id'];
	$sql_select = array('t1.uacc_id as user_id, t1.uacc_email as user_email, CONCAT( CONCAT(UCASE(LEFT(t1.first_name,1)),LCASE(SUBSTRING(t1.first_name,2))) , " ", CONCAT(UCASE(LEFT(t1.last_name,1)),LCASE(SUBSTRING(t1.last_name,2))) )  AS user_name, t1.profile_picture as user_image');
	$CI->db->select($sql_select);
	if (isset($search_slug) && !empty($search_slug)) {
		$CI->db->group_start();
		//$CI->db->or_like('t1.first_name', $search_slug);
		//$CI->db->or_like('t1.last_name', $search_slug);
		$CI->db->or_like("CONCAT( t1.first_name,  ' ', t1.last_name )", $search_slug);
		$CI->db->or_like('t1.uacc_email', $search_slug);
		$CI->db->group_end();
	}
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t1.uacc_suspend', FALSE);

	/**Only Group user to get group users only */
	if(isset($getOnlyUserGroup) && !empty($getOnlyUserGroup)){
		$CI->db->where_in('t1.uacc_id', $getOnlyUserGroup);
		$CI->db->where('t1.uacc_id !=', $currentUserId);
	}else{
		$CI->db->where('t1.uacc_id !=', $currentUserId);
	} 
	/**End */
	// $CI->db->where('t1.uacc_id !=', $currentUserId);
	$CI->db->from('user_accounts t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

//For share password, search field Get Specific groupname for share password functionality
function search_share_groupname($search_slug = NULL, $all_group_search = NULL){
	$return_data = array();

	if (isset($search_slug) && !empty($search_slug)) {
		$CI = &get_instance();
		$current_user_id = $CI->load->get_var("current_user")['uacc_id'];
		//$is_admin = $CI->auth->is_admin();
		//$admin_id = get_admin_id();
		//$get_user_involve_group = get_user_groups_list($current_user_id);
		
		$sql_select = array(' (SELECT COUNT(id) FROM password_group_users WHERE password_group_id = t1.id) as total_group_members,  t1.id as group_id, CONCAT( CONCAT(UCASE(LEFT(t1.title,1)),LCASE(SUBSTRING(t1.title,2))) )  AS group_title');
		$CI->db->select($sql_select);
		$CI->db->or_like('t1.title', $search_slug);
		if(!$all_group_search){
			//$CI->db->where_in('t1.id', $get_user_involve_group);
			$CI->db->where('`t1`.`id` = (SELECT `password_group_id` FROM `password_group_users` WHERE `password_group_id` = `t1`.`id` AND `uacc_id` ='. $current_user_id.' )', NULL, FALSE);
		}
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->from('password_group t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

//Get details of password creation user
function get_password_create_user_details($pass_id = NULL, $not_is_deleted = TRUE){
	$return_data = array();
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$config_share_permisssion = $CI->config->item("password_share_status");
	if (!empty($pass_id)) {
		$CI->db->select('CONCAT( CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))) , " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2))) ) AS user_name, t3.uacc_email as user_email, t1.uacc_id as user_id, t3.profile_picture as user_image' );
		$CI->db->where('t1.id', $pass_id);
		if(!$is_admin && $not_is_deleted){
			$CI->db->where('t1.is_delete', FALSE);
		}
		$CI->db->join('user_accounts t3', 't1.uacc_id = t3.uacc_id', "inner join");
		$CI->db->from('passwords t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data[0]['password_permission'] = $config_share_permisssion['is_owner'];
		}
	}
	return $return_data;
}

//Get shared password details using password id
function get_shared_password_details_username($share_pass_id = NULL, $not_is_deleted = TRUE){
	$return_data = array();
	if (isset($share_pass_id) && !is_null($share_pass_id)) {
		$CI = &get_instance();
		$is_admin = $CI->auth->is_admin();
		$CI->db->select('t1.password_permission, CONCAT( CONCAT(UCASE(LEFT(t3.first_name,1)),LCASE(SUBSTRING(t3.first_name,2))) , " ", CONCAT(UCASE(LEFT(t3.last_name,1)),LCASE(SUBSTRING(t3.last_name,2))) ) AS user_name, t3.uacc_email as user_email, t1.to_uacc_id as user_id, t3.profile_picture as user_image');
		$CI->db->where('t1.password_creation_id', $share_pass_id);
		if(!$is_admin && $not_is_deleted){
			$CI->db->where('t1.is_delete', FALSE);
			$CI->db->where('t2.is_delete', FALSE);
		}
		$CI->db->join('passwords t2', 't1.password_creation_id = t2.id', "inner join");
		$CI->db->join('user_accounts t3', 't1.to_uacc_id = t3.uacc_id', "inner join");
		$CI->db->order_by("user_name", "ASC");
		$CI->db->from('password_shares t1');
		$sql_query = $CI->db->get();//print_r($CI->db->last_query());exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

//For group user
function get_shared_password_details_group($share_pass_id = NULL, $not_is_deleted = TRUE){
	$return_data = array();
	if (isset($share_pass_id) && !is_null($share_pass_id)) {
		$CI = &get_instance();
		$is_admin = $CI->auth->is_admin();
		$CI->db->select('t1.password_permission,(SELECT COUNT(id) FROM password_group_users WHERE password_group_id = t3.id AND user_role != 1) as total_group_members, CONCAT( CONCAT(UCASE(LEFT(t3.title,1)),LCASE(SUBSTRING(t3.title,2))) ) AS user_name, CONCAT(UCASE(LEFT(t2.name,1)),LCASE(SUBSTRING(t2.name,2))) as password_title, t1.password_group_id as group_id' );
		$CI->db->where('t1.password_creation_id', $share_pass_id);
		if(!$is_admin && $not_is_deleted){
			$CI->db->where('t1.is_delete', FALSE);
			$CI->db->where('t2.is_delete', FALSE);
		}
		$CI->db->join('passwords t2', 't1.password_creation_id = t2.id', "inner join");
		$CI->db->join('password_group t3', 't1.password_group_id = t3.id', "inner join");
		$CI->db->order_by("user_name", "ASC");
		$CI->db->group_by('t1.password_group_id');
		$CI->db->from('password_shares t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

//Before Edit password check user have edit permission
/* function allow_edit_password($uacc_id = NULL, $pass_id = NULL, $get_group_list = array()){
	$return_data = array();
	if(isset($uacc_id) && !empty($uacc_id) && isset($pass_id) && !empty($pass_id) ){
		$CI = &get_instance();
		$CI->db->select('t1.*, t2.*');
		$CI->db->where('t1.id', $pass_id);
		$CI->db->group_start();
		$CI->db->where('t1.created_by', $uacc_id);
		$CI->db->or_where('t2.to_uacc_id', $uacc_id);
		$CI->db->or_where_in('t2.password_group_id', $get_group_list);
		$CI->db->where('t2.is_delete', false);
		$CI->db->group_end();
		$CI->db->join('password_shares t2', 't1.id = t2.password_creation_id', 'LEFT');
		$CI->db->where('t1.is_delete', false);
		$CI->db->from('password_creation t1');
		$sql_query = $CI->db->get();print_r($CI->db->last_query());exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
} */

//Before edit password check user have share edit permission or not
function allow_password_permission($share_permission_list = array(), $uacc_id = NULL, $pass_id = NULL, $get_group_list = array()){
	$return_data = array();
	$share_permission = !empty($share_permission_list) ? $share_permission_list : array('');
	$group_list = !empty($get_group_list) ? $get_group_list : array('');

	if(isset($uacc_id) && !empty($uacc_id) && isset($pass_id) && !empty($pass_id) ){
		$CI = &get_instance();
		$CI->db->select('t1.*');
		$CI->db->where('t1.password_creation_id', $pass_id);
		$CI->db->where_in('t1.password_permission', $share_permission);
		$CI->db->group_start();
		$CI->db->where('t1.to_uacc_id', $uacc_id);
		$CI->db->or_where_in('t1.password_group_id', $group_list);
		$CI->db->group_end();
		$CI->db->where('t1.is_delete', false);
		$CI->db->from('password_shares t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

/*
	pass group id
	get all group users list by passing group id
*/
function get_group_member_list($group_id = NULL){
	$return_data = array();
	if(isset($group_id) && !empty($group_id)){
		$CI = &get_instance();
		$CI->db->select('t1.uacc_id');
		$CI->db->from('password_group_users t1');
		//$CI->db->where('t1.user_role !=', TRUE);
		$CI->db->where('t1.password_group_id', $group_id);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}

/*
 	get all shared user list by using password_id,
 	get single user list with shared group user list
*/
function get_all_user_list_using_password($password_id = NULL){
	$return_data = array();
	if(isset($password_id) && !empty($password_id)){
		$CI = &get_instance();
		$CI->db->select('t1.*');
		$CI->db->from('password_shares t1');
		$CI->db->where('t1.password_creation_id', $password_id);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}

/*
For all group access, if user have check allow to access or user created group
*/
function all_groups_access($group_id = NULL, $uacc_id = NULL){
	$return_data = false;
	if($group_id){
		$CI = &get_instance();
		$CI->db->select('t1.id');
		$CI->db->from('password_group t1');
		$CI->db->join('user_accounts_extrainfo t2', 't1.created_by = t2.uacc_id AND t1.id ='.$group_id, "inner join");
		$CI->db->join('user_accounts t3', 't1.created_by = t3.uacc_id', "LEFT");
		$CI->db->group_start();
        $CI->db->where('t2.allow_to_show_snoflakes', TRUE);
        $CI->db->or_where('t1.created_by', $uacc_id);
		$CI->db->group_end();
		$CI->db->where('t1.id', $group_id);
		$CI->db->where('t3.is_admin', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = true;
		}
	}
	return $return_data;
}

/*
for check password have allow to access checkbox in employee form
*/
function allow_show_my_snowflakes($uacc_id = NULL){
	$return_data = false;
	if($uacc_id){
		$CI = &get_instance();
		$CI->db->select('t1.uacc_ext_id');
		$CI->db->from('user_accounts_extrainfo t1');
		$CI->db->where('t1.uacc_id', $uacc_id);
		$CI->db->where('t1.allow_to_show_snoflakes', TRUE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = true;
		}
	}
	return $return_data;
}

/*
function for remove dublicate id for send email
*/
function unique_array($my_array, $key) { 
    $result = array(); 
    $i = 0; 
    $key_array = array(); 
    
    foreach($my_array as $val) { 
        if (!in_array($val[$key], $key_array)) { 
            $key_array[$i] = $val[$key]; 
            $result[$i] = $val; 
        } 
        $i++; 
    } 
    return $result; 
}

/*
Get active user list with user created password
*/
function get_password_user_active_list($id = NULL) {
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$sql_select = array("uaccos.uacc_id", "uaccos.first_name", "uaccos.last_name", "uaccos.uacc_email", "(SELECT count(`id`) FROM `passwords` WHERE `uacc_id` = `uaccos`.`uacc_id` AND `is_delete` = FALSE) as `total_passwords`" );
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts uaccos');
	//$CI->db->where('uaccos.uacc_active', TRUE);
	$CI->db->order_by('uaccos.first_name', 'asc');
	$CI->db->order_by('uaccos.last_name', 'asc');
	if (isset($id) && !empty($id)) {
		$CI->db->where('uaccos.uacc_id', $id);
	}
	if(!$is_admin){
		$CI->db->where('uaccos.is_admin', FALSE);
	}
	$result = $CI->db->get()->result_array();
	return $result;
}


/**
 * Get user list whom i have shared password
 */
function i_shared_get_user_list($uacc_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	if($uacc_id){
		$CI->db->select("pa_shar.password_creation_id,pa_shar.to_uacc_id as shared_id, CONCAT(uaccos.first_name, ' ',uaccos.last_name) as shared_name, pa_shar.to_uacc_id");
		$CI->db->from('password_shares pa_shar');
		$CI->db->join('passwords pass', 'pa_shar.password_creation_id = pass.id', "join");
		$CI->db->join('user_accounts uaccos', 'pa_shar.to_uacc_id = uaccos.uacc_id', "inner join");
		$CI->db->where('pa_shar.from_uacc_id', $uacc_id);
		$CI->db->where('pass.uacc_id', $uacc_id);
		$CI->db->where('pa_shar.is_delete', FALSE);
		$CI->db->where('pass.is_delete', FALSE);
		$CI->db->group_by('pa_shar.to_uacc_id'); 
		$CI->db->order_by('uaccos.first_name', 'asc'); 
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}

/**
 * Get Group list whom i have shared password
 */
function i_shared_get_group_list($uacc_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	if($uacc_id){
		$CI->db->select("pa_shar.password_creation_id,pa_shar.password_group_id as shared_id, pass_group.title as shared_name, pa_shar.password_group_id");
		$CI->db->from('password_shares pa_shar');
		$CI->db->join('passwords pass', 'pa_shar.password_creation_id = pass.id', "join");
		$CI->db->join('password_group pass_group', 'pa_shar.password_group_id = pass_group.id', "inner join");
		$CI->db->where('pa_shar.from_uacc_id', $uacc_id);
		$CI->db->where('pass.uacc_id', $uacc_id);
		$CI->db->where('pa_shar.is_delete', FALSE);
		$CI->db->where('pass.is_delete', FALSE);
		$CI->db->group_by('pa_shar.password_group_id'); 
		$CI->db->order_by('pass_group.title', 'asc'); 
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {	
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}

/**
 * Get assign snowflakes data
 */
function get_assign_user_id($uacc_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	
	$CI->db->select('t1.resign_uacc_id, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `created_by_username`');
	$CI->db->from('assign_snowflakes_user t1');
	$CI->db->join('user_accounts t5', 't1.resign_uacc_id = t5.uacc_id', "inner join");
	if(!empty($uacc_id)){
		$CI->db->where('t1.assign_uacc_id', $uacc_id);
	}
	$CI->db->group_by('t1.resign_uacc_id'); 
	$CI->db->where('t1.is_delete', TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {	
		$return_data = $sql_query->result_array();
	}
	return $return_data;

}
/**
 * New function created to check the assgin users in modal 
 */

function  get_assigned_users($uacc_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	if($uacc_id){
		$CI->db->select('t1.assign_uacc_id as `user_id`, CONCAT(`t5`.`first_name`, " ", `t5`.`last_name` ) as `user_name` , t5.uacc_email as `user_email`');
		$CI->db->from('assign_snowflakes_user t1');
		$CI->db->join('user_accounts t5', 't1.assign_uacc_id = t5.uacc_id', "left join");
		$CI->db->where('t1.resign_uacc_id', $uacc_id);
		$CI->db->group_by('t1.assign_uacc_id'); 
		$CI->db->where('t1.is_delete', TRUE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {	
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}

/**
 * Delete the user assigned passwords 
 */
function deleteAssignedPasswords($toUser = NULL, $fromUser = NULL){
    $CI = &get_instance();
    
    if ($toUser && $fromUser) {
        $CI->db->trans_begin();
        $CI->db->where('assign_uacc_id', $toUser);
        $CI->db->where('resign_uacc_id', $fromUser);
        $CI->db->update('assign_snowflakes_user', ['is_delete' => FALSE]);  

        if ($CI->db->trans_status() === FALSE) {
			$CI->db->trans_rollback();
			return false;
        } else {
			$CI->db->trans_commit();
            return true;
        }
    }
    return false;
}



/**
*to get whom user shared password to me 
*/
function shared_with_me_user_list($uacc_id = NULL){
	$return_data = array();
	$CI = &get_instance();
	if($uacc_id){
		$res_get_group_list = get_user_groups_list($uacc_id);//get group list
		
		$CI->db->select("pa_shar.password_creation_id,pass.uacc_id as shared_id, CONCAT(uaccos.first_name, ' ',uaccos.last_name) as shared_name, pass.uacc_id");
		$CI->db->from('password_shares pa_shar');
		$CI->db->join('passwords pass', 'pa_shar.password_creation_id = pass.id', "join");
		$CI->db->join('user_accounts uaccos', 'pass.uacc_id = uaccos.uacc_id', "inner join");
		$CI->db->where('pa_shar.to_uacc_id', $uacc_id);

		if(!empty($res_get_group_list)){
			$get_group_list = implode(",",$res_get_group_list);
			$CI->db->or_where_in('pa_shar.password_group_id', $get_group_list, FALSE);
		}
		$CI->db->where("pass.uacc_id !=",$uacc_id);
		$CI->db->where('pa_shar.is_delete', FALSE);
		$CI->db->where('pass.is_delete', FALSE);
		$CI->db->group_by('pass.uacc_id'); 
		$CI->db->order_by('uaccos.first_name', 'asc'); 
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}


/*
A simple multidimensional key-value sorting function, allowing you to sort an array by a multidimensional key without having to write callback functions. This concept appears to be missing in PHP, this function allows for easy array sorting. Works with both strings and numbers, case sensitive and doesn't drop/mash keys. PHP 5.3.0 > only.

via: http://projects.westhost.com/contest/php/function/simple-multi-dimensional-key-sort/151

*/
function msort ($data, $k, $options = array()) {
 
	usort($data, function($a, $b) use (&$k, &$options) {
 
		list($a,$b) = ((isset($options['DESC']) && $options['DESC'] == True) ?
			array($a[$k], $b[$k]) : array($b[$k], $a[$k]));
 
		if ($a == $b) return 0;
 
		if (is_string($a) && is_string($b)) {
			return strcmp(strtolower($b), strtolower($a));
		} else {
			return ($a > $b) ? -1 : 1;
		}
 
	});
 
	return $data;
}

//get group user list, group members list
function get_group_user_active_list($group_id = NULL, $creater_user_id = NULL){
	$return_data = array();
	$not_in_user = array($creater_user_id);
	if(isset($group_id) && !empty($group_id)){
		$CI = &get_instance();
		$CI->db->select('t2.uacc_id as uacc_id, t1.user_role, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS group_member_name, t2.uacc_email, t2.profile_picture');
		$CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT join");
		$CI->db->from('password_group_users t1');
		$CI->db->where('t1.password_group_id', $group_id);
		$CI->db->where('t2.uacc_active', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->where_not_in('t1.uacc_id', $not_in_user);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}
function update_password_shares($toSelect = NULL,$fromSelect = NULL){
	$CI = &get_instance();
    $data = array(
        'to_uacc_id' => $toSelect,
        'updated_date' => date('Y-m-d H:i:s')
    );
	$CI->db->where('to_uacc_id', $fromSelect);
	$CI->db->update('password_shares', $data);
	
}
function update_password_shares_group($toSelect = NULL,$fromSelect = NULL){
	$CI = &get_instance();
	$data = array(
        'uacc_id' => $toSelect,
        'updated_date' => date('Y-m-d H:i:s')
    );
	$CI->db->where('uacc_id', $fromSelect);
	$CI->db->update('password_group_users', $data);
}
function update_passwords($toSelect = NULL,$fromSelect = NULL,$pass_id = NULL){
	$CI = &get_instance();
	$data = array(
        'uacc_id' => $toSelect,
        'created_by' => $toSelect,
        'updated_date' => date('Y-m-d H:i:s')
    );
	$CI->db->where('uacc_id', $fromSelect);
	if(isset($pass_id) && !empty($pass_id)){
		$CI->db->where('id', $pass_id); 
	}
	$CI->db->update('passwords', $data);
}

function create_password_user_active_list($id = NULL) {
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$sql_select = array("uaccos.uacc_id", "uaccos.first_name", "uaccos.last_name", "uaccos.uacc_email", "(SELECT count(`id`) FROM `passwords` WHERE `uacc_id` = `uaccos`.`uacc_id` AND `is_delete` = FALSE) as `total_passwords`" );
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts uaccos');
	$CI->db->where('uaccos.uacc_active', TRUE);
	$CI->db->order_by('uaccos.first_name', 'asc');
	$CI->db->order_by('uaccos.last_name', 'asc');
	if (isset($id) && !empty($id)) {
		$CI->db->where('uaccos.uacc_id', $id);
	}
	if(!$is_admin){
		$CI->db->where('uaccos.is_admin', FALSE);
	}
	$result = $CI->db->get()->result_array();
	return $result;
}