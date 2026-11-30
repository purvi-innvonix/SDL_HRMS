<?php
/**
 * Project management module
 */

/**
*Check if project exist or not 
*/
function is_exists_project($pro_id = NULL){
    $return_data = FALSE;
    if($pro_id){
        $CI = &get_instance();
        $CI->db->select("project_id");
        $CI->db->from("project_master");
        $CI->db->where('project_id', $pro_id);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
}

function get_project_data($pro_id = NULL,$reportArray=NULL){
    $return_data="";
    if($pro_id){
        $CI = &get_instance();
        $CI->db->select("*");
        $CI->db->from("project_master");
        $CI->db->where('project_id', $pro_id);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->row();
        }
    }

    if($reportArray == intval(1)){
        $CI = &get_instance();
        $CI->db->select("project_id,project_name");
        $CI->db->from("project_master");
        $CI->db->where('is_delete', FALSE);
        $CI->db->where('status', TRUE);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }

    return $return_data;
}

//create project slug
function getSlugBackSlash($project_name){
    $project_slug = preg_replace('/\s+/', '-', $project_name);
    $project_slug = strtolower($project_slug);
    $project_slug = rtrim($project_slug, '/') . '/';
    return $project_slug;
}

//Generate slug name using name
function generateSlug($name){
    $slug = trim($name);
    $slug = preg_replace('/\s+/', '-', $slug);
    $return_data = strtolower($slug);
	return $return_data;
}

/**
*Check if change request exist or not 
*/
function is_exists_crs($cr_id = NULL){
    $return_data = FALSE;
    if($cr_id){
        $CI = &get_instance();
        $CI->db->select("id");
        $CI->db->from("project_crs");
        $CI->db->where('id', $cr_id);
        $CI->db->where('is_delete', FALSE);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
} 

/**
*Check if incident exist or not 
*/
function is_exists_incidents($incident_id = NULL, $getPera = NULL){
    if($incident_id){
        $return_data = FALSE;
        $CI = &get_instance();
        $CI->db->select("inci_id");
        $CI->db->from("incidents");
        $CI->db->where('inci_id', $incident_id);
        $CI->db->where('is_delete', FALSE);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
        return $return_data;
    }
       
    if (isset($getPera) && !empty($getPera)) {
        $return_id = NULL;
        $CI = &get_instance();
        $CI->db->select("project_id");
        $CI->db->from("incidents");
        $CI->db->where('inci_id', $getPera);
        $CI->db->where('is_delete', FALSE);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $getId = $sql_query->row();
            $return_id = $getId->project_id;
        }
        return $return_id;
    }
} 

/**
*Check if stack holder exist or not 
*/
function is_exists_stack_holders($stack_id = NULL){
    $return_data = FALSE;
    if($stack_id){
        $CI = &get_instance();
        $CI->db->select("sh_id");
        $CI->db->from("stakeholder_master");
        $CI->db->where('sh_id', $stack_id);
        $CI->db->where('is_delete', FALSE);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
} 

//check task id is exists or not
function isExistsTaskId($task_id = NULL){
    $return_data = FALSE;
    if($task_id){
        $CI = &get_instance();
        $CI->db->select("id");
        $CI->db->from("task_masters");
        $CI->db->where('id', $task_id);
        $CI->db->where('status', TRUE);
        $CI->db->where('is_delete', FALSE);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
}

/**
 *check if member already exists in selected project 
 *$pro_id= project id, $uacc_id= user id, $status= if True for Active User, if False for Inactive User
 */
function is_exists_member($pro_id=NULL, $uacc_id=NULL, $status=FALSE){
    $return_data = FALSE;
    if($pro_id && $uacc_id){
        $CI = &get_instance();
        $CI->db->select("id");
        $CI->db->from("project_members");
        $CI->db->where('pro_id', $pro_id);
        $CI->db->where('uacc_id', $uacc_id);
        $CI->db->where('user_role', FALSE);
        if($status){
            $CI->db->where('status', TRUE);
        }else{
            $CI->db->where('status', FALSE);
        }
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data; 
}

/**
*Get Project Lead 
*/
function get_project_lead($pro_id = NULL){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $CI->db->select("t1.uacc_id");
        $CI->db->select($sql_select);
        $CI->db->from('project_members t1');
        $CI->db->where('t1.pro_id', $pro_id);
        $CI->db->where('t1.user_role', TRUE);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}

//Get project members
function getProjectMembers($pro_id=NULL){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $CI->db->select("t1.uacc_id, t2.first_name, t2.last_name");
        $CI->db->select($sql_select);
        $CI->db->from('project_members t1');
        $CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "inner join");
        $CI->db->where('t1.pro_id', $pro_id);
        //$CI->db->where('t1.user_role', TRUE);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->order_by('t2.first_name',"ASC");
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}

function getTimesheetActiveUserList($id = NULL) {
	$CI = &get_instance();
	$is_admin = $CI->auth->is_admin();
	$sql_select = array("uaccos.uacc_id", "uaccos.first_name", "uaccos.last_name", "uaccos.uacc_email");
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

//get all tasks of specific project
function getProjectTasks($pro_id=NULL){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $CI->db->select("t1.id, t1.name");
        $CI->db->select($sql_select);
        $CI->db->from('task_masters t1');
        $CI->db->where('t1.pro_id', $pro_id);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->order_by('t1.name',"ASC");
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}

/**
 * Get project unique id
 */
function generate_new_project_id(){
    $CI = &get_instance();
    $return_new_project_code = "";
    $CI->db->select("project_id");
    $CI->db->from("project_master");
    $CI->db->limit(1);
    $CI->db->order_by('project_id',"DESC");
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row();
        $last_project_id = $result->project_id;
        $digits = sprintf('%05u', $last_project_id);
        
        for ($i=1; $i <100 ; $i++) { 
            $new_increment_code = $digits+$i;
            $new_code = sprintf('%05u', $new_increment_code);
            $full_project_id = "INVX-PRJ-".$new_code;
            $CI->db->select('project_id');
            $CI->db->where('project_auto_id', $full_project_id);
            $CI->db->from('project_master');
            $sql_qu = $CI->db->get();
            if($sql_qu->num_rows() == 0){
                break;
            }	
        }
        $return_new_project_code = $full_project_id;
    }else{
        $result = $sql_query->row();
        $last_project_id = 0;
        $digits = sprintf('%05u', $last_project_id);
        
        for ($i=1; $i <100 ; $i++) { 
            $new_increment_code = $digits+$i;
            $new_code = sprintf('%05u', $new_increment_code);
            $full_project_id = "INVX-PRJ-".$new_code;
            $CI->db->select('project_id');
            $CI->db->where('project_auto_id', $full_project_id);
            $CI->db->from('project_master');
            $sql_qu = $CI->db->get();
            if($sql_qu->num_rows() == 0){
                break;
            }	
        }
        $return_new_project_code = $full_project_id;
    }

    // $digits = $CI->config->item("start_index_project_code");
    // if($digits){
    //     for ($i=1; $i <100 ; $i++) { 
    //         $new_increment_code = $digits+$i;
    //         $new_code = sprintf('%03u', $new_increment_code);
    //         $full_project_id = "PRJ-".$new_code;
    //         $CI->db->select('project_id');
    //         $CI->db->where('project_auto_id', $full_project_id);
    //         $CI->db->from('project_master');
    //         $sql_qu = $CI->db->get();
    //         if($sql_qu->num_rows() == 0){
    //             break;
    //         }	
    //     }
    //     $return_new_project_code = $full_project_id;
    // }
    return $return_new_project_code;
}

//Function for get user list by searching using autocomplate
function search_user_auto($user_search_id = NULL){
    $return_data = array();
    if (isset($user_search_id) && !empty($user_search_id)) {
        $CI = &get_instance();
        $sql_select = array('t1.uacc_id, t1.uacc_email as user_email, CONCAT( CONCAT(UCASE(LEFT(t1.first_name,1)),LCASE(SUBSTRING(t1.first_name,2))) , " ", CONCAT(UCASE(LEFT(t1.last_name,1)),LCASE(SUBSTRING(t1.last_name,2))) )  AS user_name, t1.profile_picture as user_image, t4.desg_name');
        $CI->db->select($sql_select);
        $CI->db->group_start();
        $CI->db->or_like("CONCAT( t1.first_name,  ' ', t1.last_name )", $user_search_id);
        $CI->db->or_like('t1.uacc_email', $user_search_id);
        $CI->db->group_end();
        $CI->db->where('t1.uacc_active', TRUE);
        $CI->db->where('t1.uacc_suspend', FALSE);
        $CI->db->from('user_accounts t1');
        $CI->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
        $CI->db->join('user_desg t4', 't3.uacc_ext_designation = t4.desg_id', "inner join");
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}

//get change request by using specific id
function getChangeRequests($pro_id=NULL){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $CI->db->select("t1.*");
        $CI->db->select($sql_select);
        $CI->db->from('project_crs t1');
        $CI->db->where('t1.pro_id', $pro_id);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->order_by('t1.name',"ASC");
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;  
}

function getChangeRequestData($crId){
    $return_data = array();
    if (isset($crId) && !empty($crId)) {
        $CI = &get_instance();
        $CI->db->select("t1.*");
        $CI->db->select($sql_select);
        $CI->db->from('project_crs t1');
        $CI->db->where('t1.id', $crId);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->row();
        }
    }
    return $return_data;
}

//check task assign to user
function isTaskAssignUser($taskAssignId=NULL, $uacc_id=NULL){
    $returnData = FALSE;
    if($taskAssignId){
        $CI = &get_instance();
        $CI->db->select("id");
        $CI->db->from("task_assign_users");
        $CI->db->where('id', $taskAssignId);
        $CI->db->where('to_uacc_id', $uacc_id);
        if ($CI->db->count_all_results() > 0) {
            $returnData = TRUE;
        }
    }
    return $returnData;
}

//get task assignee details
function getTaskAssigneeDetails($taskAssignId=NULL, $taskId=NULL){
    $returnData = FALSE;
    $CI = &get_instance();
    $CI->db->select("*");
    $CI->db->from("task_assign_users");
    if($taskAssignId && !empty($taskAssignId)){
        $CI->db->where('id', $taskAssignId);
    }
    if($taskId && !empty($taskId)){
        $CI->db->where('task_id', $taskId);
    }
    $CI->db->where('status', TRUE);
    $CI->db->where('is_delete', FALSE);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $returnData = $sql_query->result_array();
    }
    return $returnData;
}

//get task assign members, using project id
function get_task_assign_members($pro_id = NULL){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $CI->db->select("t3.uacc_id,CONCAT(`t3`.`first_name`, ' ', `t3`.`last_name`) as assign_user_name");
        $CI->db->select($sql_select);
        $CI->db->from('task_assign_users t1');
        $CI->db->join('task_masters t2', 't1.task_id = t2.id AND t2.is_delete = 0 AND t2.status = 1 AND t2.pro_id = '.$pro_id, "inner join");
        $CI->db->join('user_accounts t3', 't1.to_uacc_id = t3.uacc_id', "inner join");
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->where('t1.status', TRUE);
        $CI->db->order_by('t3.first_name', 'ASC');
        $CI->db->group_by('assign_user_name');
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}

//compare Task bilable hours with assignee billable hours
function compare_task_assignee_hours($task_billable_hours=NULL, $assignee_total_hrs=NULL){
    $return_data = FALSE;
    if($task_billable_hours && $assignee_total_hrs){
        $task_billable_hours = strtotime($task_billable_hours); 
        $assignee_total_hrs = strtotime($assignee_total_hrs);
        if ($task_billable_hours >= $assignee_total_hrs){
            $return_data = TRUE;
        }
    }
    return $return_data;
}

//Update task status
function updateTaskMasterStatus($id, $taskStatus){
    $CI = &get_instance();
    $currentUserId = $CI->load->get_var("current_user")['uacc_id'];
    $taskMasterStatus = array(
        'task_status' => $taskStatus,
        'updated_by' => $currentUserId,
        'updated_date' => date("Y-m-d H:i:s"),
    );
    $CI->db->where('id', $id);
    $CI->db->update('task_masters', $taskMasterStatus);
    return TRUE;
}

//Update task assignee table
function updateTaskAssigneeStatus($taskId, $toUaccId, $taskStatus){
    $CI = &get_instance();
    $currentUserId = $CI->load->get_var("current_user")['uacc_id'];
    $taskMasterStatus = array(
        'task_status' => $taskStatus,
        'updated_by' => $currentUserId,
        'updated_date' => date("Y-m-d H:i:s"),
    );
    $CI->db->where('task_id', $taskId);
    $CI->db->where('to_uacc_id', $toUaccId);
    $CI->db->where('status', TRUE);
    $CI->db->where('is_delete', FALSE);
    $CI->db->update('task_assign_users', $taskMasterStatus);
    return TRUE;
}

//Increase or Decrease budget
function updateProjectBudget($proId, $crBudget, $oldCrBudget=NULL, $minus=NULL){
    $returnData = FALSE;
    if($proId && $crBudget){
        $CI = &get_instance();
        $currentUserId = $CI->load->get_var("current_user")['uacc_id'];
        $getProjectData = get_project_data($proId);
        $proBudget = $getProjectData->project_budget;
        if($getProjectData){
            if($minus){
                $newBudget = ($proBudget - $crBudget);
            }else{
                if($oldCrBudget){
                    $proBudget = ($proBudget - $oldCrBudget);
                }
                $newBudget = ($proBudget + $crBudget);
            }
            if($newBudget){
                $newBudgetData = array(
                    'project_budget' => trim($newBudget),
                    "project_updated_by" => $currentUserId,
                    "project_update_date" => date("Y-m-d H:i:s"),
                ); 
                $CI->db->where('project_id', $proId);
                $CI->db->update('project_master', $newBudgetData);
                $returnData = TRUE;
            }
        }
    }
    return $returnData;
}


//*********************START Timesheet Module************\\

//check for add-edit time sheet time log for x working days
function is_timesheet_log_current_gap($logged_date = NULL){
    $return_data = FALSE;
    if($logged_date){
        $logged_date = strtotime($logged_date);
        $current_date = date('Y-m-d');
        $compareCurrentDate = strtotime($current_date);

        //check if logged date is higher then current date then return false
        if($logged_date > $compareCurrentDate){
            return $return_data;
        }
        //Get last edit date of timesheet
        $get_last_edit_date = getLastTimesheetEditDay();
        $lastEditDate = strtotime($get_last_edit_date);

        //check that logged date is bigger then timesheet log gap date
        if($logged_date > $lastEditDate){
            $return_data = TRUE;
        }
    }
    return $return_data;
}

/**
 * Check wheather the timesheet hours are already exists 
 */
function is_timesheet_log_hours_exists($logged_date = NULL, $start_time = NULL, $end_time = NULL, $uacc_id = NULL) {
    $return_data = TRUE;
    if ($logged_date && $start_time && $end_time) {
        $logged_date = date('Y-m-d', strtotime($logged_date));
        $start_time = date('H:i:s',strtotime($start_time));
        $end_time = date('H:i:s',strtotime($end_time));
        $CI = &get_instance();
        $CI->db->select('COUNT(id) as existing_records');
        $CI->db->from('task_timesheets');
        $CI->db->where('uacc_id', $uacc_id);
        $CI->db->where('logged_date', $logged_date);
        $CI->db->where('is_delete', FALSE);
        $CI->db->group_start();
        $CI->db->where("'$start_time' BETWEEN start_task_hours AND end_task_hours", NULL, FALSE);
        $CI->db->or_where("'$end_time' BETWEEN start_task_hours AND end_task_hours", NULL, FALSE);
        $CI->db->or_group_start();
        $CI->db->where("'$start_time' <=", 'start_task_hours', FALSE);
        $CI->db->where("'$end_time' >=", 'end_task_hours', FALSE);
        $CI->db->group_end();
        $CI->db->group_end();
        $query = $CI->db->get();
        $result = $query->result_array();
        if ($result[0]['existing_records'] > 0) {
            $return_data = FALSE;
        }
    }
    return $return_data;
}
//check on leave not allow to add time sheet log
function is_working_days_timesheet($logged_date = NULL){
    $return_data = FALSE;
    $holidays = [];
    if($logged_date){
        $logged_month = date("m-Y", strtotime($logged_date));
        $start_month_date = date('Y-m-01', strtotime($logged_date));
        $end_month_date = date('Y-m-t', strtotime($logged_date));
        $working_days = get_working_days($logged_month);
        $holidays_list = get_holiday_list($start_month_date, $end_month_date);
        if($holidays_list){
            foreach ($holidays_list as $hk => $hv) {
                $holidays[] = $hv['hldm_date'];
            }
        }
        $log_date = date("Y-m-d", strtotime($logged_date));
        $working_days_array = array_diff($working_days,$holidays);
        if(in_array($log_date, $working_days_array)){
            $return_data = TRUE;
        }
    }
    return $return_data;
}

//is task is completed
function isTaskNotCompleted($id){
    $returnData = FALSE;
    if($id){
        $CI = &get_instance();
        $CI->db->select("id");
        $CI->db->from("task_masters");
        $CI->db->where('id', $id);
        $CI->db->where("task_status != 1");
        $CI->db->where("status",TRUE);
        $CI->db->where("is_delete",FALSE);
        if ($CI->db->count_all_results() > 0) {
            $returnData = TRUE;
        }
        return $returnData;
    }
}

function getLastTimesheetEditDay(){
    $holidays = [];
    $pre_holidays = [];

    $current_date = date('Y-m-d');
    $preference = get_preference_setting();
    $getadminsettings = get_admin_settings();
    $timesheet_log_current_gap = $preference['timesheet_log_current_gap'];
    $time_sheet_editable_gap =  $getadminsettings->logged_hrs_days;

    //check current date details
    $start_month_date = date('Y-m-01', strtotime($current_date));
    $end_month_date = date('Y-m-t', strtotime($current_date));
    $generate_m = date("m");
    $generate_y = date("Y");
    $pass_data = $generate_m."-".$generate_y;
    $working_days = get_working_days($pass_data);
    $holidays_list = get_holiday_list($start_month_date, $end_month_date);
    if($holidays_list){
        foreach ($holidays_list as $hk => $hv) {
            $holidays[] = $hv['hldm_date'];
        }
    }
    $current_month_working_days = array_diff($working_days,$holidays);

    //check previous month date and get previous month data
    $pre_dt = strtotime($current_date);
    $previous_month_date_pass = date("d-m-Y", strtotime("-1 month", $pre_dt));
    $previous_month_pass = date("m-Y", strtotime("-1 month", $pre_dt));
    $pre_start_month_date = date('Y-m-01', strtotime($previous_month_date_pass));
    $pre_end_month_date = date('Y-m-t', strtotime($previous_month_date_pass));
    $pre_working_days = get_working_days($previous_month_pass);
    $pre_holidays_list = get_holiday_list($pre_start_month_date, $pre_end_month_date);
    if($pre_holidays_list){
        foreach ($pre_holidays_list as $phk => $phv) {
            $pre_holidays[] = $phv['hldm_date'];
        }
    }
    $pre_month_working_days = array_diff($pre_working_days,$pre_holidays);

    //merge current and previous month data
    $merge_month = array_merge($pre_month_working_days, $current_month_working_days);
    $key = array_search($current_date, $merge_month);
    $get_gap_date_key = ($key-$timesheet_log_current_gap);
    $date = new DateTime($current_date);


    $current_date = date('Y-m-d');

    // Calculate the date 15 days back from the current date dynamically
    $date = new DateTime($current_date);
    $date->modify("-$time_sheet_editable_gap days");
    $date_15_days_back = $date->format('Y-m-d');
    $date_15_days_back = calculateDateExcludingWeekends($current_date, $time_sheet_editable_gap);
    return $date_15_days_back;
}

/**
 * Get dates 15 days back without weekends
 */
function calculateDateExcludingWeekends($start_date, $days) {
    $date = new DateTime($start_date);
    $days_counted = 0;

    while ($days_counted < $days) {
        $date->modify('-1 day');
        $day_of_week = $date->format('N'); // 1 (for Monday) through 7 (for Sunday)

        if ($day_of_week < 6) { // Monday to Friday
            $days_counted++;
        }
    }

    return $date->format('Y-m-d');
}
//check timesheet id is exists or not
function isExistsTimesheetTask($timesheet_id = NULL){
    $return_data = FALSE;
    if($timesheet_id){
        $CI = &get_instance();
        $CI->db->select("id");
        $CI->db->from("task_timesheets");
        $CI->db->where('id', $timesheet_id);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
}

//check is allow to access timesheet task
function isAllowTimesheetTask($timesheet_id = NULL){
    $return_data = FALSE;
    if($timesheet_id){
        $CI = &get_instance();
        $current_uacc_id = $CI->auth->get_user_id();
        $CI->db->select("id");
        $CI->db->from("task_timesheets t1");
        $CI->db->where('t1.id', $timesheet_id);
        $CI->db->where('t1.uacc_id', $current_uacc_id);
        if ($CI->db->count_all_results() > 0) {
            $return_data = TRUE;
        }
    }
    return $return_data;
}

//Calculate total sum of time
/*function calculate_total_timesheet_time($time){
    $sum = strtotime('00:00:00');
    $totaltime = 0;
    foreach( $time as $element ) { 
        // Converting the time into seconds 
        $timeinsec = strtotime($element) - $sum;  
        // Sum the time with previous value 
        $totaltime = $totaltime + $timeinsec;
        // totaltime with 3600 
        $h = intval($totaltime / 3600);  
        $totaltime = $totaltime - ($h * 3600);
        // remaining total time with 60 
        $m = intval($totaltime / 60); 
        // Remaining value is seconds 
        $s = $totaltime - ($m * 60); 
        // Printing the result  
    }
    return ("$h:$m:$s");
}*/

//Get logged_hours
function generate_logged_hours($logged_date = NULL, $start_task_hours = NULL, $end_task_hours = NULL){
    //Get diffrence between start time and end time
    $logged_hours;
    if($logged_date && $start_task_hours && $end_task_hours){
        $current_date = date("Y-m-d");
        $start_hours = new DateTime($logged_date . $start_task_hours);
        $end_hours = new DateTime($current_date . $end_task_hours);
        $diff_times = $start_hours->diff($end_hours);
        $logged_hours = date("H:i:s", strtotime($diff_times->h . ':' . $diff_times->i . ':' . $diff_times->s));
    }
    return $logged_hours;
}

//Get project details by using current user id,
//If user is admin then get all projects
function get_projects_details($uacc_id = NULL){
    $return_data = array();
    $CI = &get_instance();
    $is_admin = $CI->auth->is_admin();
    $admin_id = get_admin_id();
    $current_uacc_id = $CI->load->get_var("current_user")['uacc_id'];
    $CI->db->select("t1.*");
    $CI->db->from('project_master t1');
    if(!$is_admin || ($uacc_id && $uacc_id != $admin_id)){
        $CI->db->join('project_members t2', 't1.project_id = t2.pro_id', "inner join");
        if(isset($uacc_id) && !empty($uacc_id)){
            $CI->db->where('t2.uacc_id', $uacc_id);
        }else{
            $CI->db->where('t2.uacc_id', $current_uacc_id);
        }
        $CI->db->where('t2.status', TRUE);
        $CI->db->where('t2.is_delete', FALSE);
    }
    $CI->db->where('t1.status', TRUE);
    $CI->db->where('t1.is_delete', FALSE);
    $CI->db->order_by('t1.project_name',"ASC");
    //limit
    // $CI->db->limit(5);
    $sql_query = $CI->db->get();

    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
}
/**
 * Get the project detials for the admin dashboard  
 */
function get_project_details_admin($uacc_id = NULL){
    $return_data = array();
    $CI = &get_instance();
    $is_admin = $CI->auth->is_admin();
    $admin_id = get_admin_id();
    $current_uacc_id = $CI->load->get_var("current_user")['uacc_id'];
    $CI->db->select("t1.*");
    $CI->db->from('project_master t1');
    if(!$is_admin || ($uacc_id && $uacc_id != $admin_id)){
        $CI->db->join('project_members t2', 't1.project_id = t2.pro_id', "inner join");
        if(isset($uacc_id) && !empty($uacc_id)){
            $CI->db->where('t2.uacc_id', $uacc_id);
        }else{
            $CI->db->where('t2.uacc_id', $current_uacc_id);
        }
        $CI->db->where('t2.status', TRUE);
        $CI->db->where('t2.is_delete', FALSE);
    }
    $CI->db->where('t1.status', TRUE);
    $CI->db->where('t1.is_delete', FALSE);
    $CI->db->order_by('t1.project_start_date',"DESC");
    //limit
    $CI->db->limit(5);
    $sql_query = $CI->db->get();

    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
}

//get tasks details by using project id, current user id
function get_tasks_details($pro_id = NULL, $uacc_id = NULL, $isTimeSheet = true){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $is_admin = $CI->auth->is_admin();
        $admin_id = get_admin_id();
        $current_uacc_id = $CI->load->get_var("current_user")['uacc_id'];
        $task_assign_status = $CI->config->item("task_assign_status");
        $completed_status = $task_assign_status[0]['key'];
        $CI->db->select("t1.id, t1.name");
        $CI->db->from('task_masters t1');
        if(!$is_admin || ($uacc_id && $uacc_id != $admin_id)){
            $CI->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
            if(isset($uacc_id) && !empty($uacc_id)){
                $CI->db->where('t2.to_uacc_id', $uacc_id);
            }else{
                $CI->db->where('t2.to_uacc_id', $current_uacc_id);
            }

            if($isTimeSheet == true){
                $CI->db->where('t2.task_status !=', $completed_status);
            }
            $CI->db->where('t2.status', TRUE);
            $CI->db->where('t2.is_delete', FALSE);
        }
        $CI->db->where('t1.pro_id', $pro_id);
        if($isTimeSheet == true){
            $CI->db->where('t1.task_status !=', $completed_status);
        }
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->order_by('t1.name',"ASC");
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }
}
/**
 * Get task details for timesheet
 */
function get_tasks_details_timesheet($sprint_id = NULL, $uacc_id = NULL, $isTimeSheet = true){
    $return_data = array();
    if (isset($sprint_id) && !empty($sprint_id)) {
        $CI = &get_instance();
        $is_admin = $CI->auth->is_admin();
        $admin_id = get_admin_id();
        $current_uacc_id = $CI->load->get_var("current_user")['uacc_id'];
        $task_assign_status = $CI->config->item("task_assign_status");
        $completed_status = $task_assign_status[0]['key'];
        $CI->db->select("t1.id, t1.name");
        $CI->db->from('task_masters t1');
        if(!$is_admin || ($uacc_id && $uacc_id != $admin_id)){
            $CI->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
            if(isset($uacc_id) && !empty($uacc_id)){
                $CI->db->where('t2.to_uacc_id', $uacc_id);
            }else{
                $CI->db->where('t2.to_uacc_id', $current_uacc_id);
            }

            if($isTimeSheet == true){
                $CI->db->where('t2.task_status !=', $completed_status);
            }
            $CI->db->where('t2.status', TRUE);
            $CI->db->where('t2.is_delete', FALSE);
        }
        $CI->db->where('t1.sprint_id', $sprint_id);
        if($isTimeSheet == true){
            $CI->db->where('t1.task_status !=', $completed_status);
        }
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->order_by('t1.name',"ASC");
        $sql_query = $CI->db->get();
        
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }
}

/**
 * Set the over due table for the employee dashboard
 */
function get_over_due_task_details($uacc_id = NULL, $start_date = NULL, $end_date = NULL){
    $return_data = array();
    $CI = &get_instance();
    $today = date("Y-m-d");
    $task_assign_status = $CI->config->item("task_assign_status");
    $completed_status = $task_assign_status[0]['key'];
    $CI->db->select("t1.id, t1.name , t1.due_date , t3.project_name");
    $CI->db->from('task_masters t1');
    $CI->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
    $CI->db->join('project_master t3', 't1.pro_id = t3.project_id', "inner join");
    $CI->db->where('t2.to_uacc_id', $uacc_id);
    $CI->db->where('t2.status', TRUE);
    // $CI->db->where('t1.created_date BETWEEN "'.$start_date.'" AND "'.$end_date.'"');
    $CI->db->where('t2.is_delete', FALSE);
    $CI->db->where('t1.task_status !=', 1);
    $CI->db->where('t1.due_date <', $today);
    $CI->db->where('t1.status', TRUE);
    $CI->db->where('t1.is_delete', FALSE);
    $CI->db->order_by('t1.name',"ASC");
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
    
}
/**
 * Set the over due table for the manager dashboard
 */
function get_over_due_task_details_manager($project_id = NULL){
    $return_data = array();
    $CI = &get_instance();
    $today = date("Y-m-d");
    $task_assign_status = $CI->config->item("task_assign_status");
    $completed_status = $task_assign_status[0]['key'];
    $CI->db->select("t1.id, t1.name , t1.due_date , t3.project_name");
    $CI->db->from('task_masters t1');
    $CI->db->join('project_master t3', 't1.pro_id = t3.project_id', "inner join");
    if(isset($project_id) && !empty($project_id)){
        $CI->db->where('t3.project_id', $project_id);
    }
    $CI->db->where('t1.status', TRUE);
    $CI->db->where('t1.is_delete', FALSE);
    // $CI->db->group_by('t3.project_name, t1.id, t1.name, t1.due_date');
    $CI->db->where('t1.task_status !=', 1);
    $CI->db->where('t1.due_date <', $today);
    $CI->db->order_by('t1.name', "ASC");
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
}
/***
 * Get estimited vs actual costing for graph 
 */

function get_project_estimate_vs_actual($pro_id = NULL){
    $CI = &get_instance();
    $output_data = array();
    $return_data = array();
    $message = NULL;
    $is_success = FALSE;
    
    $getActualTotalVal = $proId = $getActualTotalValRound = $getProData = $getProBudget = $totalCountAmountProfit = $totalProfitInPer = $totalProfitRound = $passLoseVal = $currentMonth = $getTotalBilledHours = NULL;
    $task_assign_status = $CI->config->item("task_assign_status");
    $completedTask = $task_assign_status[0]['key'];
    $get_timeline_data = array();
    
    if (isset($pro_id) && !empty($pro_id) ) {
        $proId = $pro_id; 
        $currentMonth = date('Y-m');
        $getActualTotalVal = get_new_actual_cost($proId);  //new actual cost formula
        if (is_nan($getActualTotalVal)) {
            $getActualTotalVal = 0;
        }

        $getActualTotalValRound = round($getActualTotalVal, 2); //get total current month consting
        $getProData = get_project_data($proId);
        $getProBudget = round($getProData->project_budget, 2); //get total budget

        $totalCountAmountProfit = (floatval($getProBudget) - floatval($getActualTotalValRound)); //get total value of profit.
        $totalProfitInPer = ((floatval($totalCountAmountProfit) * intval(100)) / floatval($getProBudget) ); //total percantage value of profit.
        $totalProfitRound = (round($totalProfitInPer, 2))." %"; //total profit or lose val.

        $billable_hours = $estimated_hours = $total_billable_hours = $total_estimated_hours = $total_actual_hours = NULL;

        $total_billable_hours = $total_estimated_hours = $total_actual_hours = $getTotalBilledHours = $getTotalEstimatedHours = $getTotalActualHours = array();

        $completedAllTask = intval(0);
        $overTimeDiu = intval(0);
        $onTimeCom = intval(0);

        $get_timeline_data = get_timeline_data($proId ,NULL); //hours calculation to  get all task data

        foreach ($get_timeline_data as $key => $value) {
            $assign_members_count = $value['assign_members_count'];
            $task_id = $value['id'];
            $due_date = $value['due_date'];
            $task_status = $value['task_status'];

            $billable_hours = substr($value['billable_hours'], 0, -3);
            $total_billable_hours[] = $billable_hours; 

            $estimated_hours = substr($value['estimated_hours'], 0, -3);
            $total_estimated_hours[] = $estimated_hours;
            
            if($assign_members_count > 1){
                $get_total_actual_hours = substr($value['total_actual_hours'], 0, -3);
                $total_actual_hours[] = $get_total_actual_hours;
            }elseif($assign_members_count <= 1){
                $get_data = get_task_details($task_id, $single_row=TRUE);
                if($get_data){
                    $get_total_actual_hours =  ($get_data->total_actual_hours) ? substr($get_data->total_actual_hours, 0, -3) : 0;
                    $total_actual_hours[] = $get_total_actual_hours;
                }
            }

            if($completedTask == $value['task_status']){  //get all completed task value
                $completedAllTask++;

                $comBillingHours =  strtotime($billable_hours);
                $comActualHours = strtotime($get_total_actual_hours);

                //$dueDateField = date('j M, Y', strtotime($due_date));
                $comDueDate = strtotime($due_date);
                $comCurrentDate = strtotime(date('Y-m-d'));

                if($comActualHours > $comBillingHours){
                    $overTimeDiu++ ;
                }elseif ($comDueDate < $comCurrentDate && $task_status != $completedTask) {
                    $overTimeDiu++ ;
                }else {
                    $onTimeCom++ ;
                }
            }
        }

        $return_data['getTotalActualHours'] = sum_of_multiple_time($total_actual_hours)." hours";  //pass total actual hours
        $return_data['getTotalBilledHours'] = sum_of_multiple_time($total_billable_hours)." hours";  //pass total billed hours
        $return_data['getTotalEstimatedHours'] = sum_of_multiple_time($total_estimated_hours)." hours"; //pass total estimated hours
        
        // $return_data['getAllCompletedTask'] = $completedAllTask;
        // $return_data['getOnTimeComTask'] = $onTimeCom;
        // $return_data['getDueTimeComTask'] = $overTimeDiu;
        $return_data['Project_Name'] = isset($getProData->project_name) ? $getProData->project_name :'';

        //return profit val
        // if($totalProfitInPer > 0){ 
        //     $return_data['costingVal'] = "$ ".floatval($getActualTotalValRound);
        //     $return_data['projectBudget'] = "$ ".floatval($getProBudget);
        //     $return_data['passProfitVal'] = "( ".round($totalProfitInPer, 2)." % Profit )";
        //     $return_data['profitAmount'] =  "$ ".$totalCountAmountProfit." Profit";
        //     //return lose val
        // }elseif($totalProfitInPer < 0){
        //     $passLoseVal = round($totalProfitInPer, 2);
        //     $return_data['costingVal'] = "$ ".floatval($getActualTotalValRound);
        //     $return_data['projectBudget'] = "$ ".floatval($getProBudget);
        //     $return_data['passProfitVal'] = "( ".abs($passLoseVal)." % Lose )";
        //     $return_data['profitAmount'] =  "$ ". abs($totalCountAmountProfit)." Lose";
        //     //retun Zero Val
        // }else{
        //     $return_data['costingVal'] = "$ ".floatval($getActualTotalValRound);
        //     $return_data['projectBudget'] = "$ ".floatval($getProBudget);
        //     $return_data['passProfitVal'] = "( ".abs(0)." % Stage )";
        //     $return_data['profitAmount'] =  "$ ". abs(0)." Stage";
        // }

        $is_success = TRUE;

    }else{
        $message = "Passed parameter not found";
    }
    // echo json_encode(array("is_success" => $is_success, "msg_string" => $message, "return_data" => $return_data));
    return $return_data;
}

/**
 * Get Estiming Vs Actual Vs Nonbilled for chart data of resource utilization 
 */
function get_est_vs_actual_vs_nonbilled($pro_id = NULL , $start_date = NULL, $end_date = NULL){
    $CI = &get_instance();
    $output_data = array();
    $return_data = array();
    $filter_startDate = isset($start_date) ? $start_date : NULL;
    $filter_endDate = isset($end_date) ? $end_date : NULL; 
    $message = NULL;
    $is_success = FALSE;
    
    $getActualTotalVal = $proId = $getActualTotalValRound = $getProData = $getProBudget = $totalCountAmountProfit = $totalProfitInPer = $totalProfitRound = $passLoseVal = $currentMonth = $getTotalBilledHours = NULL;
    $task_assign_status = $CI->config->item("task_assign_status");
    $completedTask = $task_assign_status[0]['key'];
    $get_timeline_data = array();
    $getProData = get_project_data($pro_id);
    $return_data['Project_Name'] = isset($getProData->project_name) ? $getProData->project_name :'';
    $getProBudget = round($getProData->project_budget, 2);
    
    if (isset($pro_id) && !empty($pro_id) ) {
        $proId = $pro_id; 
        $currentMonth = date('Y-m');
        $billable_hours = $estimated_hours = NULL;

        $total_billable_hours = $total_estimated_hours = $total_actual_hours = array();

        $completedAllTask = intval(0);
        $overTimeDiu = intval(0);
        $onTimeCom = intval(0);

        $get_timeline_data = get_timeline_data($proId ,NULL , $filter_startDate, $filter_endDate); 

        if($get_timeline_data){
            foreach ($get_timeline_data as $key => $value) {
                $assign_members_count = $value['assign_members_count'];
                $task_id = $value['id'];
                $due_date = $value['due_date'];
                $task_status = $value['task_status'];

                $billable_hours = substr($value['billable_hours'], 0, -3);
                $total_billable_hours[] = $billable_hours; 

                $estimated_hours = substr($value['estimated_hours'], 0, -3);
                $total_estimated_hours[] = $estimated_hours;
                
                if($assign_members_count > 1){
                    $get_total_actual_hours = substr($value['total_actual_hours'], 0, -3);
                    $total_actual_hours[] = $get_total_actual_hours;
                }elseif($assign_members_count <= 1){
                    $get_data = get_task_details($task_id, $single_row=TRUE);
                    if($get_data){
                        $get_total_actual_hours =  ($get_data->total_actual_hours) ? substr($get_data->total_actual_hours, 0, -3) : 0;
                        $total_actual_hours[] = $get_total_actual_hours;
                    }
                }

                if($completedTask == $value['task_status']){  //get all completed task value
                    $completedAllTask++;

                    $comBillingHours =  strtotime($billable_hours);
                    $comActualHours = strtotime($get_total_actual_hours);
                    $comDueDate = strtotime($due_date);
                    $comCurrentDate = strtotime(date('Y-m-d'));

                    if($comActualHours > $comBillingHours){
                        $overTimeDiu++ ;
                    }elseif ($comDueDate < $comCurrentDate && $task_status != $completedTask) {
                        $overTimeDiu++ ;
                    }else {
                        $onTimeCom++ ;
                    }
                }
            }
            $return_data['getTotalActualHours'] = intval(sum_of_multiple_time($total_actual_hours));  //pass total actual hours
            $return_data['getTotalBilledHours'] = intval(sum_of_multiple_time($total_billable_hours));  //pass total billed hours
            $return_data['getTotalEstimatedHours'] = intval(sum_of_multiple_time($total_estimated_hours)); //pass total estimated hours
            $return_data['getTotalNonbilledHours'] = sum_of_multiple_time($total_actual_hours) - sum_of_multiple_time($total_estimated_hours);
            if($return_data['getTotalNonbilledHours'] < 0){
                $return_data['getTotalNonbilledHours'] = 0;
            }
            $is_success = TRUE;
    }else{
        $is_success = FALSE;
        $message = "No record found";
    }
    }else{
        $message = "Passed parameter not found";
    }
    return $return_data;
}


/**
 * Resource utilization data table method
 */
function get_resource_utilization($pro_id = NULL){
    $CI = &get_instance();
    $output_data = array();
    $return_data = array();
    $message = NULL;
    $is_success = FALSE;
    
    $getActualTotalVal = $proId = $getActualTotalValRound = $getProData = $getProBudget = $totalCountAmountProfit = $totalProfitInPer = $totalProfitRound = $passLoseVal = $currentMonth = $getTotalBilledHours = NULL;
    $task_assign_status = $CI->config->item("task_assign_status");
    $completedTask = $task_assign_status[0]['key'];
    $get_timeline_data = array();
    $getProData = get_project_data($pro_id);
    $return_data['Project_Name'] = isset($getProData->project_name) ? $getProData->project_name :'';

    if (isset($pro_id) && !empty($pro_id) ) {
        $proId = $pro_id; 
        $currentMonth = date('Y-m');
        $billable_hours = $estimated_hours = NULL;
        $total_billable_hours = $total_estimated_hours = $total_actual_hours = $actual_margin = $ideal_margin =  array();
        $completedAllTask = intval(0);
        $overTimeDiu = intval(0);
        $onTimeCom = intval(0);

        $get_timeline_data = get_timeline_data($proId ,NULL); //hours calculation to  get all task data
        foreach ($get_timeline_data as $key => $value) {
            $get_costing = get_costing($proId);
            $actual_margin = $get_costing->project_budget - $get_costing->total_actual_cost * 100 / $get_costing->project_budget;
            $ideal_margin = $get_costing->project_budget - $get_costing->total_ideal_cost * 100 / $get_costing->project_budget;
            $assign_members_count = $value['assign_members_count'];
            $task_id = $value['id'];
            $due_date = $value['due_date'];
            $task_status = $value['task_status'];

            $billable_hours = substr($value['billable_hours'], 0, -3);
            $total_billable_hours[] = $billable_hours; 

            $estimated_hours = substr($value['estimated_hours'], 0, -3);
            $total_estimated_hours[] = $estimated_hours;
            
            if($assign_members_count > 1){
                $get_total_actual_hours = substr($value['total_actual_hours'], 0, -3);
                $total_actual_hours[] = $get_total_actual_hours;
            }elseif($assign_members_count <= 1){
                $get_data = get_task_details($task_id, $single_row=TRUE);
                if($get_data){
                    $get_total_actual_hours =  ($get_data->total_actual_hours) ? substr($get_data->total_actual_hours, 0, -3) : 0;
                    $total_actual_hours[] = $get_total_actual_hours;
                }
            }
        }
        $return_data['getTotalActualHours'] = intval(sum_of_multiple_time($total_actual_hours));  //pass total actual hours
        $return_data['getTotalBilledHours'] = intval(sum_of_multiple_time($total_billable_hours));  //pass total billed hours
        $return_data['getTotalEstimatedHours'] = intval(sum_of_multiple_time($total_estimated_hours)); //pass total estimated hours
        $return_data['getTotalNonbilledHours'] = sum_of_multiple_time($total_actual_hours) - sum_of_multiple_time($total_estimated_hours);
        $return_data['actual_margin'] = sprintf('%0.2f', $actual_margin);
        $return_data['ideal_margin'] = sprintf('%0.2f', $ideal_margin);
        if($return_data['getTotalNonbilledHours'] < 0){
            $return_data['getTotalNonbilledHours'] = 0;
        }
        
        $is_success = TRUE;
    }else{
        $message = "Passed parameter not found";
    }
    return $return_data;
}
//Get Task details by using task id
function get_task_details($task_id=NULL, $single_row=NULL){
    $return_data=array();
    $CI = &get_instance();
    
    if($task_id){
        $sql_select = array("t1.*, CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as assign_user_name, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = ".$task_id." AND `uacc_id` = `t1`.`to_uacc_id`  AND `is_delete` = FALSE AND `status` = TRUE ) AS total_actual_hours");
        $CI->db->where('t1.task_id', $task_id);
    }else{
        $sql_select = array("t1.*, CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as assign_user_name");
    }
    $CI->db->select($sql_select);
    $CI->db->from('task_assign_users t1');
    $CI->db->join('user_accounts t2', 't1.to_uacc_id = t2.uacc_id', "inner join");
    $CI->db->where('t1.is_delete', FALSE);
    $CI->db->where('t1.status', TRUE);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        if($single_row){
            $return_data = $sql_query->row();
        }else{
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}
/** Get the sprint details by using project id, current user id */
function get_sprint_details($pro_id = NULL, $uacc_id = NULL, $isTimeSheet = true){
    $return_data = array();
    if (isset($pro_id) && !empty($pro_id)) {
        $CI = &get_instance();
        $is_admin = $CI->auth->is_admin();
        $admin_id = get_admin_id();
        $current_uacc_id = $CI->load->get_var("current_user")['uacc_id'];
        $task_assign_status = $CI->config->item("task_assign_status");
        $completed_status = $task_assign_status[0]['key'];
        $CI->db->select("t1.id, t1.sprint_name");
        $CI->db->from('project_sprints t1');
        // if(!$is_admin || ($uacc_id && $uacc_id != $admin_id)){
        //     $CI->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
        //     if(isset($uacc_id) && !empty($uacc_id)){
        //         $CI->db->where('t2.to_uacc_id', $uacc_id);
        //     }else{
        //         $CI->db->where('t2.to_uacc_id', $current_uacc_id);
        //     }

        //     if($isTimeSheet == true){
        //         $CI->db->where('t2.task_status !=', $completed_status);
        //     }
        //     $CI->db->where('t2.status', TRUE);
        //     $CI->db->where('t2.is_delete', FALSE);
        // }
        $CI->db->where('t1.project_id', $pro_id);
        if($isTimeSheet == true){
            $CI->db->where('t1.status !=', $completed_status);
        }
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->order_by('t1.sprint_name',"ASC");
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }
}
/**
 * Get all sprint names 
 */
function get_sprint_names($sprint_id = NULL){
    $return_data = array();
    if (isset($sprint_id) && !empty($sprint_id)) {
        $CI = &get_instance();
        $CI->db->select("t1.sprint_name");
        $CI->db->from('project_sprints t1');
        $CI->db->where('t1.id', $sprint_id);
        $sql_query = $CI->db->get();    
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        print_r($return_data);die;
        return $return_data;
    }
}
	/**Check for the in out time entry for the out of office flag */
	function get_in_out_time($date){
		$CI = & get_instance();
		$CI->db->where('date', $date);
        $CI->db->where('uacc_id', $CI->auth->get_user_id());
        $CI->db->where('(out_time IS NULL OR out_time = "00:00:00")');
        $query = $CI->db->get('in_out_time');
        // echo $CI->db->last_query();exit;
        if ($query->num_rows() > 0) {
            return false; // Date exists
        } else {
            return true; // Date does not exist
        }
    }	

//get timesheet data 
function get_timesheet_details($timesheet_id = NULL){
    $return_data = array();
    if($timesheet_id){
        $CI = &get_instance();
        $CI->db->select("t1.*");
        $CI->db->from('task_timesheets t1');
        $CI->db->where('t1.id', $timesheet_id);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->row();
        }
    }
    return $return_data;
}

//Get parent folder permission
function get_parent_folder_permission($doc_id = NULL, $loc_path = NULL, $pro_id = NULL){
    $return_data = TRUE;
    $get_share_data = NULL;
    if(!empty($loc_path) && !empty($doc_id)){
        $CI = &get_instance();
        $remove_last_slash = rtrim($loc_path, '/');
        $exp_slug = explode("/",$remove_last_slash);
        $total_val = count($exp_slug);
        if($pro_id){
            $loop_count = 3;
        }else{
            $loop_count = 2;
        }
        if($total_val > $loop_count){
            for ($i=$total_val; $i > $loop_count ; $i--) {
                $get_slug = substr(strrchr(rtrim($loc_path, '/'), '/'), 1);
                $loc_path = rtrim($loc_path, '/');
                $loc_path = preg_replace('#[^/]*$#', '', $loc_path);
                $current_user = $CI->load->get_var("current_user")['uacc_id'];
                $CI->db->select('t1.id');
                $CI->db->from('document_masters t1');
                if(!empty($pro_id)){
                    $CI->db->where('t1.pro_id', $pro_id);
                }else{
                    $CI->db->where('t1.other_doc', TRUE);
                }
                $CI->db->where('t1.path', $loc_path);
                $CI->db->where('t1.slug', $get_slug);
                $CI->db->where('t1.is_delete', FALSE);
                $sql_pre_result = $CI->db->get();
                if ($sql_pre_result->num_rows() > 0) {
                    $get_id = $sql_pre_result->row();
                    if($get_id){
                        $get_doc_id = $get_id->id;
                        $CI->db->select('t2.*');
                        $CI->db->from('document_shares t2');
                        $CI->db->where('t2.doc_id', $get_doc_id);
                        $CI->db->where('t2.ref_doc_id', $get_doc_id);
                        $CI->db->where('t2.is_delete', FALSE);
                        $sql_query = $CI->db->get();
                        if ($sql_query->num_rows() > 0) {
                            $get_share_data = $sql_query->result_array();
                            if(!empty($get_share_data)){
                                foreach ($get_share_data as $key => $share_data) {
                                    //record insert share user detail in share table
                                    if(is_array($doc_id)){
                                        foreach ($doc_id as $key => $va) {
                                            delete_specific_doc($va, $share_data['to_uacc_id']);
                                            $share_user_record[] = array(
                                                'doc_id' => $va,
                                                'from_uacc_id' => $share_data['from_uacc_id'],
                                                'to_uacc_id' => $share_data['to_uacc_id'],
                                                'ref_doc_id' => $get_doc_id,
                                                'doc_permission' => $share_data['doc_permission'],
                                                "created_by" => $current_user,
                                                'updated_by' => $current_user,
                                                'created_date' => date("Y-m-d H:i:s"),
                                                'updated_date' => date("Y-m-d H:i:s"),
                                                "is_delete" => FALSE,
                                            );
                                        }
                                    }else{
                                        delete_specific_doc($doc_id, $share_data['to_uacc_id']);
                                        $share_user_record[] = array(
                                            'doc_id' => $doc_id,
                                            'ref_doc_id' => $get_doc_id,
                                            'from_uacc_id' => $share_data['from_uacc_id'],
                                            'to_uacc_id' => $share_data['to_uacc_id'],
                                            'doc_permission' => $share_data['doc_permission'],
                                            "created_by" => $current_user,
                                            'updated_by' => $current_user,
                                            'created_date' => date("Y-m-d H:i:s"),
                                            'updated_date' => date("Y-m-d H:i:s"),
                                            "is_delete" => FALSE,
                                        );
                                    }	
                                }
                            }
                        }
                    }
                }
            }
            //Insert all starting from root permission entry
            if(!empty($share_user_record)){
                $CI->db->insert_batch('document_shares', $share_user_record);	
            }
        }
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

//get project crs documents
function getCrDoc($id = NULL, $idArray=NULL){
    $return_data = array();
    $CI = &get_instance();
    $sql_select = array('t1.*');
    $CI->db->select($sql_select);
    if(!empty($id)){
        $CI->db->where('t1.id', $id);
    }
    if(!empty($idArray)){
        $CI->db->where_in('t1.id', $idArray);
    }
    $CI->db->where('t1.is_delete', false);
    $CI->db->from('document_masters t1');
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        if(!empty($id)){
            $return_data = $sql_query->row();
        }else{
            $return_data = $sql_query->result_array();
        }
    }
    return $return_data;
}

/**get Total project Logged Hours**/
function totalProjectLoggedHours($proId = NULL, $startDate=NULL, $endDate=NULL, $task_id=NULL, $uacc_id = NULL, $passUserTotal = NULL){
    $returnData = NULL;
    if(!empty($proId)){
        $CI = &get_instance();
        $CI->db->select('t1.uacc_id, SUM( TIME_TO_SEC( `logged_hours` ) ) AS totalUserLoggedHours, (SELECT  SUM( TIME_TO_SEC( `logged_hours` ) ) FROM task_timesheets WHERE `pro_id` = "'.$proId.'" AND `status` = TRUE AND `is_delete` = FALSE ) AS totalProjectLoggedHours, CONCAT(t2.first_name, " ", t2.last_name) AS uaccUserName , t4.project_name');
        $CI->db->from('task_timesheets t1');
        $CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "INNER JOIN");
        $CI->db->join('project_master t4', 't1.pro_id = t4.project_id', "INNER JOIN");
        if(!empty($task_id)){
            $CI->db->where('t1.task_id',$task_id);
        }
        if(!empty($uacc_id)){
            $CI->db->where('t1.uacc_id', $uacc_id);
        }
        $CI->db->where_not_in('t1.approved_out_office', [2, 3]);
        $CI->db->where('t1.pro_id',$proId);
        $CI->db->where('t1.status',TRUE);
        $CI->db->where('t1.is_delete',FALSE);
        if($startDate && $endDate){
            $CI->db->group_start();
            $CI->db->where('t1.logged_date >=', $startDate);
            $CI->db->where('t1.logged_date <=', $endDate);
            $CI->db->group_end();
        }
        $CI->db->group_by('t1.uacc_id');
        $CI->db->order_by('t1.uacc_id', 'asc');
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $returnData = $sql_query->result_array();
        }
        return $returnData;
    }else {
        $CI = &get_instance();
        $CI->db->select('t1.uacc_id, SUM( TIME_TO_SEC( `logged_hours` ) ) AS totalUserLoggedHours, (SELECT  SUM( TIME_TO_SEC( `logged_hours` ) ) FROM task_timesheets WHERE `status` = TRUE AND `is_delete` = FALSE ) AS totalProjectLoggedHours, CONCAT(t2.first_name, " ", t2.last_name) AS uaccUserName');
        $CI->db->from('task_timesheets t1');
        $CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "INNER JOIN");

        if(!empty($task_id)){
            $CI->db->where('t1.task_id',$task_id);
        }
        if(!empty($uacc_id)){
            $CI->db->where('t1.uacc_id', $uacc_id);
        }
        //$CI->db->where('t1.pro_id',$proId);
        $CI->db->where_not_in('t1.approved_out_office', [2, 3]);
        $CI->db->where('t1.status',TRUE);
        $CI->db->where('t1.is_delete',FALSE);
        if($startDate && $endDate){
            $CI->db->group_start();
            $CI->db->where('t1.logged_date >=', $startDate);
            $CI->db->where('t1.logged_date <=', $endDate);
            $CI->db->group_end();
        }
        $CI->db->group_by('t1.uacc_id');
        $CI->db->order_by('t1.uacc_id', 'asc');
        $sql_query = $CI->db->get();
        
        if ($sql_query->num_rows() > 0) {
            $returnData = $sql_query->result_array();
        }
        return $returnData;
    }
}
/**get Total project Logged out office Hours**/
function gettotalProjectoutofficeHours($proId = NULL, $startDate=NULL, $endDate=NULL, $uacc_id = NULL, $passUserTotal = NULL){
    $returnData = NULL;
    $totalLoggedSeconds = 0;
    $hours = 0;
    $minutes = 0;
    $totalLoggedHours = 0;
    $CI =& get_instance(); // Ensure $CI is properly initialized
    $CI->db->select('SUM(TIME_TO_SEC(`logged_hours`)) AS totalLoggedSeconds');
    $CI->db->from('project_master as t1');
    $CI->db->join('task_timesheets as t2', 't1.project_id = t2.pro_id', "INNER JOIN");
    if(!empty($proId)){
        $CI->db->where('project_id', $proId);
    }
    if(!empty($uacc_id)){
        $CI->db->where('uacc_id', $uacc_id);
    }
    if($startDate && $endDate){
        $CI->db->group_start();
        $CI->db->where('logged_date >=', $startDate);
        $CI->db->where('logged_date <=', $endDate);
        $CI->db->group_end();
    }
    $CI->db->where('t2.status', TRUE);
    $CI->db->where('t2.out_office', 1);
    $CI->db->where('t2.is_delete', FALSE);
    $CI->db->group_by('pro_id');
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $row = $sql_query->row();
        $totalLoggedSeconds = $row->totalLoggedSeconds;
        $hours = floor($totalLoggedSeconds / 3600);
        $minutes = floor(($totalLoggedSeconds % 3600) / 60);
        $totalLoggedHours = sprintf('%d:%02d', $hours, $minutes);
    }
    return $totalLoggedHours;

}

// Get total estimated hours and actual hours and project name
function totalProjectHoursEst($proId = NULL){
    $returnData = array();
    $CI = &get_instance();
    $CI->load->database();

    // Retrieve total estimated hours
    $getTotalProjectEstHours = getTotalProjectEstHours($proId);
    $totalProjectEstHours = isset($getTotalProjectEstHours[0]['total_estimated_hours']) ? $getTotalProjectEstHours[0]['total_estimated_hours'] : 0;
    $CI->db->select('t1.project_name, SUM( TIME_TO_SEC( `logged_hours` ) / 3600)  AS totalProjectLoggedHours');
    $CI->db->from('project_master t1');
    $CI->db->join('task_timesheets t2', 't1.project_id = t2.pro_id', 'LEFT');
    $CI->db->where('t1.project_id', $proId);
    
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $returnData = $sql_query->result_array();
    }

    // Add totalProjectEstHours to each return data element
    foreach ($returnData as &$data) {
        $data[]['totalProjectEstHours'] = $totalProjectEstHours;
    }
    return $returnData;
}

/**
 * Get the cost from the view to get the actual cost and ideal cost of an employe for a project
 */
function get_cost($uacc_id = NULL) {
    $CI = &get_instance();
    $CI->db->select('ideal_hourly_rate,actual_hourly_rate');
    $CI->db->from('user_ideal_actual_cost');
    $CI->db->where('uacc_id', $uacc_id);
    $sql_query = $CI->db->get();
    return $sql_query->row();
}
/**
 * Get the cost of employee before salary appraisal
 */
function get_previous_cost($uacc_id = NULL, $logged_date = NULL , $timesheet_id = NULL) {
    $CI = &get_instance();
    $CI->db->select('emp_actual_cost,emp_ideal_cost');
    $CI->db->from('task_timesheets');
    $CI->db->where('uacc_id', $uacc_id);
    $CI->db->where('logged_date', $logged_date);
    $CI->db->where('id', $timesheet_id);
    $sql_query = $CI->db->get();
    return $sql_query->row();
}

function timeToDecimalHours($time) {
    $parts = explode(':', $time);
    $hours = (int) $parts[0];
    $minutes = (int) $parts[1];
    $seconds = (int) $parts[2];

    return $hours + ($minutes / 60) + ($seconds / 3600);
}
/********************* End Timesheet Module*********************************/


/*********************Start PMS LEAVE DEDUCTION MODULE*********************************/

/**Get Admin Settings for leave deduction in timesheet calculation */
function get_admin_settings(){
    $CI = &get_instance();
    $CI->db->select('*');
    $CI->db->from('preferences');
    $sql_query = $CI->db->get();
    return $sql_query->row();
}
/**Get leave deduction on the basis of timesheet calculation */

// function pms_leave_deduction ($employee_id = NULL ,$startFinancialYear = NULL , $generate_m = NULL ,$get_time_by_month_dt = NULL ,  $generate_end_date = NULL ,$employee_date_of_probation_m = NULL) {
//     //Get admin settings
//     // echo "Date: ". $get_time_by_month_dt;exit;
//     $get_admin_setting = get_admin_settings();
//     $max_deviation = $get_admin_setting->max_deviation;
//     $deviation_0_to_5 = $get_admin_setting->deviation_0_to_5;
//     // $deviation_5_to_10 = $get_admin_setting->deviation_5_to_10;
//     $deviation_5_to_10 = 2;
//     $devation_more_then_10 = $get_admin_setting->devation_more_then_10;
//     $deviation = 0;
//     $difference = 0;
//     $paid_leave_balance = 0;
//     $updated_leave_balance = 0;
//     $LWP_leave = 0;
//     $message = '';

//     //Get user monthly punched  average hours
//     $get_monthly_average_hours = getMonthlyAverageTimeUsingParameter_salary($employee_id, $get_time_by_month_dt, NULL, NULL, NULL, true);

//     //Get user total logged hours
//     $get_total_logged_hrs = totalProjectLoggedHours(NULL,NULL,NULL,NULL,$user_id,NULL);
// 	$totalUserLoggedseconds = $get_total_logged_hrs[0]['totalUserLoggedHours'];
// 	$totalUserLoggedHours = secondsIntoHours($totalUserLoggedseconds);	
//     //Get user total avg hours
//     $total_punch_seconds = $get_monthly_average_hours['monthly'][$employee_id]['total_seconds'];
// 	$total_punch_hours = secondsIntoHours($total_punch_seconds);
//     $user_type = get_user_status($employee_id);// Get the user status to check if the employee is in probation or not 
//     $user_type_status = $user_type['uacc_ext_join_status'];
//     $is_confirm_employee = check_employee_confirmed($employee_id);
//     // echo "total_punch_hours = ".$total_punch_hours." <br>totalUserLoggedHours = ".$totalUserLoggedHours;

//     if($total_punch_hours < $totalUserLoggedHours){// Total punch hours is less than logged hours
//         $difference = $totalUserLoggedHours - $total_punch_hours;
//         $deviation = $difference / $totalUserLoggedHours * 100 ;
//         if($deviation > 0 && $deviation < $max_deviation){ // if deviation is greater than 0 and less than 5
//             if($is_confirm_employee == 1){// if employee is confim
//                 $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//                 if($paid_leave_balance >= $deviation_0_to_5){// If paid leave balance is available then deduct paid leave
//                     $updated_leave_balance = floatval($paid_leave_balance - $deviation_0_to_5);
//                     if($updated_leave_balance > 0){
//                         // 1 day Paid Deduction due to mismatch of punched hours and logged hours for the month May 2024.
//                         deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message =  $deviation_0_to_5 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($paid_leave_balance < $deviation_0_to_5){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                     $updated_leave_balance = 0;
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_0_to_5 - $paid_leave_balance);
//                 }
//             }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//                 $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//                 if($total_probation_leave >= $deviation_0_to_5){
//                     $updated_leave_balance = floatval($total_probation_leave - $deviation_0_to_5);
//                     if($updated_leave_balance > 0){
//                         deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_0_to_5 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($total_probation_leave < $deviation_0_to_5){
//                     $updated_leave_balance = 0;
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $LWP_leave = floatval($deviation_0_to_5 - $total_probation_leave);
//                 }
//             }else{
//                 $LWP_leave = $deviation_0_to_5;
//             }
//         }elseif($deviation > $max_deviation && $deviation < 10){ // if deviation is greater than 5 and less than 10
//             if($is_confirm_employee == 1){// if employee is confim

//                 $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//                 if($paid_leave_balance >= $deviation_5_to_10){// If paid leave balance is available then deduct paid leave
//                     $updated_leave_balance = floatval($paid_leave_balance - $deviation_5_to_10);
//                     if($updated_leave_balance > 0){
//                         deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_5_to_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($paid_leave_balance < $deviation_5_to_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                     $updated_leave_balance = 0;
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_5_to_10 - $paid_leave_balance);
//                 }
//             }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//                 $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//                 if($total_probation_leave >= $deviation_5_to_10){
//                     $updated_leave_balance = floatval($total_probation_leave - $deviation_5_to_10);
//                     if($updated_leave_balance > 0){
//                         deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_5_to_10 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($total_probation_leave < $deviation_5_to_10){
//                     $updated_leave_balance = 0;
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_5_to_10 - $total_probation_leave);
//                 }
//             }else{
//                 $LWP_leave = $deviation_5_to_10;
//             }
//         }elseif ($deviation > 10) {
//             if($is_confirm_employee == 1){// if employee is confim
//                 $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//                 if($paid_leave_balance >= $devation_more_then_10){// If paid leave balance is available then deduct paid leave
//                     $updated_leave_balance = floatval($paid_leave_balance - $devation_more_then_10);
//                     if($updated_leave_balance > 0){
//                         deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $devation_more_then_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($paid_leave_balance < $devation_more_then_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                     $updated_leave_balance = 0;
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message =$paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($devation_more_then_10 - $paid_leave_balance);
//                 }
//             }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//                 $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//                 if($total_probation_leave >= $devation_more_then_10){
//                     $updated_leave_balance = floatval($total_probation_leave - $devation_more_then_10);
//                     if($updated_leave_balance > 0){
//                         deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $devation_more_then_10 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($total_probation_leave < $devation_more_then_10){
//                     $updated_leave_balance = 0;
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($devation_more_then_10 - $total_probation_leave);
//                 }
//             }else{
//                 $LWP_leave = $devation_more_then_10;
//             }
//         }
//     }elseif($total_punch_hours > $totalUserLoggedHours){ /** If total punch hours is greater than logged hours */
//         // echo "<br>Here";
//         $difference = $total_punch_hours - $totalUserLoggedHours;
//         $deviation = $difference / $total_punch_hours * 100 ;
//         // echo "<br>deviation = ".$deviation;
//         if($deviation > 0 && $deviation < $max_deviation){ // if deviation is greater than 0 and less than 5
//             if($is_confirm_employee == 1){// if employee is confim
    
//                 $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//                 if($paid_leave_balance >= $deviation_0_to_5){// If paid leave balance is available then deduct paid leave
//                     $updated_leave_balance = $paid_leave_balance - $deviation_0_to_5;
//                     if($updated_leave_balance > 0){
//                         deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_0_to_5 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($paid_leave_balance < $deviation_0_to_5){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining dayss
//                     $updated_leave_balance = 0;
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_0_to_5 - $paid_leave_balance);
//                 }
//             }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//                 $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//                 if($total_probation_leave >= $deviation_0_to_5){
//                     $updated_leave_balance = floatval($total_probation_leave - $deviation_0_to_5);
//                     if($updated_leave_balance > 0){
//                         deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_0_to_5 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($total_probation_leave < $deviation_0_to_5){
//                     $updated_leave_balance = 0;
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_0_to_5 - $total_probation_leave);
//                 }
//             }else{
//                 $LWP_leave = $deviation_0_to_5;
//             }
//         }elseif($deviation > $max_deviation && $deviation < 10){ // if deviation is greater than 5 and less than 10
//             if($is_confirm_employee == 1){// if employee is confim
//                 $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//                 // echo "Deviation leave: ".$deviation_5_to_10;
//                 if($paid_leave_balance >= $deviation_5_to_10){// If paid leave balance is available then deduct paid leave
//                     $updated_leave_balance = floatval($paid_leave_balance - $deviation_5_to_10);
//                     if($updated_leave_balance > 0){
//                         deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_5_to_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($paid_leave_balance < $deviation_5_to_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                     $updated_leave_balance = 0;
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $paid_leave_balance . "  Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_5_to_10 - $paid_leave_balance);
//                 }
//             }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//                 $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//                 if($total_probation_leave >= $deviation_5_to_10){
//                     $updated_leave_balance = floatval($total_probation_leave - $deviation_5_to_10);
//                     if($updated_leave_balance > 0){
//                         deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $deviation_5_to_10 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($total_probation_leave < $deviation_5_to_10){
//                     $updated_leave_balance = 0;
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($deviation_5_to_10 - $total_probation_leave);
//                 }
//             }else{
//                 $LWP_leave = $deviation_5_to_10;
//             }
//         }elseif ($deviation > 10) {
//             if($is_confirm_employee == 1){// if employee is confim
//                 $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//                 if($paid_leave_balance >= $devation_more_then_10){// If paid leave balance is available then deduct paid leave
//                     $updated_leave_balance = floatval($paid_leave_balance - $devation_more_then_10);
//                     if($updated_leave_balance > 0){
//                         deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $devation_more_then_10 . "  Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($paid_leave_balance < $devation_more_then_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                     $updated_leave_balance = 0;
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($devation_more_then_10 - $paid_leave_balance);
//                 }
//             }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//                 $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//                 if($total_probation_leave >= $devation_more_then_10){
//                     $updated_leave_balance = floatval($total_probation_leave - $devation_more_then_10);
//                     if($updated_leave_balance > 0){
//                         deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                         $message = $devation_more_then_10 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     }
//                 }elseif($total_probation_leave < $devation_more_then_10){
//                     $updated_leave_balance = 0;
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                     $LWP_leave = floatval($devation_more_then_10 - $total_probation_leave);
//                 }
//             }else{
//                 $LWP_leave = $devation_more_then_10;
//             }
//         }
//     }
//     if($LWP_leave > 0){
//         $message = $LWP_leave . " LWP Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//     }
//     return $LWP_leave;
// }

// function pms_leave_deduction ($employee_id = NULL ,$startFinancialYear = NULL , $generate_m = NULL ,$get_time_by_month_dt = NULL ,  $generate_end_date = NULL ,$employee_date_of_probation_m = NULL) {
//     //Get admin settings
//     // echo "Date: ". $get_time_by_month_dt;exit;
//     $get_admin_setting = get_admin_settings();
//     $max_deviation = $get_admin_setting->max_deviation;
//     $deviation_0_to_5 = $get_admin_setting->deviation_0_to_5;
//     // $deviation_5_to_10 = $get_admin_setting->deviation_5_to_10;
//     $deviation_5_to_10 = 2;
//     $devation_more_then_10 = $get_admin_setting->devation_more_then_10;
//     $deviation = 0;
//     $difference = 0;
//     $paid_leave_balance = 0;
//     $updated_leave_balance = 0;
//     $LWP_leave = 0;
//     $message = '';  
//     // $get_time_by_month_dt = 07-2024;
//     $firstDate = DateTime::createFromFormat('m-Y-d', "$get_time_by_month_dt-01");
//     $start_date_1 = $firstDate->format('Y-m-01');
//     $end_date_1 = $firstDate->format('Y-m-t');

//     //Get user monthly punched  average hours
//     $get_monthly_average_hours = getMonthlyAverageTimeUsingParameter($employee_id, $get_time_by_month_dt, NULL, NULL, NULL, true);

//     //Get user total logged hours
//     $get_total_logged_hrs = totalProjectLoggedHours(NULL,$start_date_1,$end_date_1,NULL,$user_id,NULL);
// 	$totalUserLoggedseconds = $get_total_logged_hrs[0]['totalUserLoggedHours'];
// 	$totalUserLoggedHours = secondsIntoHours($totalUserLoggedseconds);	
//     //Get user total avg hours
//     $total_punch_seconds = $get_monthly_average_hours['monthly'][$employee_id]['total_seconds'];
// 	$total_punch_hours = secondsIntoHours($total_punch_seconds);
//     $user_type = get_user_status($employee_id);// Get the user status to check if the employee is in probation or not 
//     $user_type_status = $user_type['uacc_ext_join_status'];
//     $is_confirm_employee = check_employee_confirmed($employee_id);
//     $difference = abs($totalUserLoggedHours - $total_punch_hours);
//     $deviation = $difference / $total_punch_hours * 100 ;
    
//     if($deviation > 0 && $deviation < $max_deviation){
//          // if deviation is greater than 0 and less than 5
//         if($is_confirm_employee == 1){// if employee is confim
//             $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//             if($paid_leave_balance > $deviation_0_to_5){// If paid leave balance is available then deduct paid leave
//                 $updated_leave_balance = floatval($paid_leave_balance - $deviation_0_to_5);
//                 if($updated_leave_balance > 0){
//                     // 1 day Paid Deduction due to mismatch of punched hours and logged hours for the month May 2024.
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                     $message =  $deviation_0_to_5 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//             }elseif($paid_leave_balance < $deviation_0_to_5){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                 $updated_leave_balance = 0;
//                 if($paid_leave_balance != 0){
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message =$paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//                 $LWP_leave = floatval($deviation_0_to_5 - $paid_leave_balance);
//             }
//         }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//             $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//             if($total_probation_leave > $deviation_0_to_5){
//                 $updated_leave_balance = floatval($total_probation_leave - $deviation_0_to_5);
//                 if($updated_leave_balance > 0){
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                     $message = $deviation_0_to_5 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//             }elseif($total_probation_leave < $deviation_0_to_5){
//                 $updated_leave_balance = 0;
//                 if($total_probation_leave != 0){
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//                 $LWP_leave = floatval($deviation_0_to_5 - $total_probation_leave);
//             }
//         }else{
//             $LWP_leave = $deviation_0_to_5;
//         }
//     }elseif($deviation > $max_deviation && $deviation < 10){ // if deviation is greater than 5 and less than 10
//         if($is_confirm_employee == 1){// if employee is confim
//             $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//             if($paid_leave_balance > $deviation_5_to_10){// If paid leave balance is available then deduct paid leave
//                 $updated_leave_balance = floatval($paid_leave_balance - $deviation_5_to_10);
//                 if($updated_leave_balance > 0){
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                     $message = $deviation_5_to_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//             }elseif($paid_leave_balance < $deviation_5_to_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
//                 $updated_leave_balance = 0;
//                 if($paid_leave_balance != 0){
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message =$paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//                 $LWP_leave = floatval($deviation_5_to_10 - $paid_leave_balance);
//             }
//         }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//             $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//             if($total_probation_leave >= $deviation_5_to_10){
//                 $updated_leave_balance = floatval($total_probation_leave - $deviation_5_to_10);
//                 if($updated_leave_balance > 0){
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                     $message = $deviation_5_to_10 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//             }elseif($total_probation_leave < $deviation_5_to_10){
//                 $updated_leave_balance = 0;
//                 if($total_probation_leave != 0){
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//                 $LWP_leave = floatval($deviation_5_to_10 - $total_probation_leave);
//             }
//         }else{
//             $LWP_leave = $deviation_5_to_10;
//         }
//     }elseif ($deviation > 10) {
//         if($is_confirm_employee == 1){// if employee is confim
//             $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear);
//             if($paid_leave_balance > $devation_more_then_10){// If paid leave balance is available then deduct paid leave
//                 $updated_leave_balance = floatval($paid_leave_balance - $devation_more_then_10);
//                 if($updated_leave_balance > 0){
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                     $message = $devation_more_then_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//             }elseif($paid_leave_balance < $devation_more_then_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
             
//                 $updated_leave_balance = 0;
//                 $LWP_leave = floatval($devation_more_then_10 - $paid_leave_balance);
//                 if($paid_leave_balance != 0){
//                     deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message =$paid_leave_balance . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
                    
//             }
//         }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
//             $total_probation_leave = get_emp_probation_leaves($employee_id,$startFinancialYear);
//             if($total_probation_leave >= $devation_more_then_10){
//                 $updated_leave_balance = floatval($total_probation_leave - $devation_more_then_10);
//                 if($updated_leave_balance > 0){
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);
//                     $message = $devation_more_then_10 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//             }elseif($total_probation_leave < $devation_more_then_10){
//                 $updated_leave_balance = 0;
//                 if($total_probation_leave != 0){
//                     deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear);// Updating leave balance to 0 
//                     $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//                     leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//                 }
//                 $LWP_leave = floatval($devation_more_then_10 - $total_probation_leave);
//             }
//         }else{
//             $LWP_leave = $devation_more_then_10;
//         }
//     }
//     if($LWP_leave > 0){
//         $message = $LWP_leave . " LWP Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
//         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
//     }
//     return $LWP_leave;
// }

/**Get leave deduction on the basis of timesheet calculation */
function pms_leave_deduction ($employee_id = NULL ,$startFinancialYear = NULL ,$endFinancialYear = NULL , $generate_m = NULL ,$get_time_by_month_dt = NULL ,  $generate_end_date = NULL ,$employee_date_of_probation_m = NULL) {
    //Get admin settings
    $get_admin_setting = get_admin_settings();
    $max_deviation = $get_admin_setting->max_deviation;
    $deviation_0_to_5 = $get_admin_setting->deviation_0_to_5;
    $deviation_5_to_10 = $get_admin_setting->deviation_5_to_10;
    $devation_more_then_10 = $get_admin_setting->devation_more_then_10;
    $deviation = 0;
    $difference = 0;
    $paid_leave_balance = 0;
    $updated_leave_balance = 0;
    $LWP_leave = 0;
    $message = '';  
    // $get_time_by_month_dt = 07-2024;
    $firstDate = DateTime::createFromFormat('m-Y-d', "$get_time_by_month_dt-01");
    $start_date_1 = $firstDate->format('Y-m-01');
    $end_date_1 = $firstDate->format('Y-m-t');

    //Get user monthly punched  average hours
    $get_monthly_average_hours = getMonthlyAverageTimeUsingParameter($employee_id, $get_time_by_month_dt, NULL, NULL, NULL, true);

    //Get user total logged hours
    $get_total_logged_hrs = totalProjectLoggedHours(NULL,$start_date_1,$end_date_1,NULL,$employee_id,NULL);
	$totalUserLoggedseconds = $get_total_logged_hrs[0]['totalUserLoggedHours'];
	$totalUserLoggedHours = secondsIntoHours($totalUserLoggedseconds);	
    //Get user total avg hours
    $total_punch_seconds = $get_monthly_average_hours['monthly'][$employee_id]['total_seconds'];
	$total_punch_hours = secondsIntoHours($total_punch_seconds);
    $user_type = get_user_status($employee_id);// Get the user status to check if the employee is in probation or not 
    $user_type_status = $user_type['uacc_ext_join_status'];
    $is_confirm_employee = check_employee_confirmed($employee_id);
    $difference = abs($totalUserLoggedHours - $total_punch_hours);
    $deviation = $difference / $total_punch_hours * 100 ;
        // echo "max_deviation: ".$max_deviation;
        // echo "deviation: ".$deviation;
        // echo "totalUserLoggedHours: ".$totalUserLoggedHours;
        // echo "is_confirm_employee: ".$user_type_status;die;
    
    if($deviation > 0 && $deviation < $max_deviation){
         // if deviation is greater than 0 and less than max_deviation
        if($is_confirm_employee == 1){// if employee is confim
            $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear,$endFinancialYear);
            $used_leave_count = $paid_leave_balance["total_used_days"];
            $total_paid_leave = $paid_leave_balance["total_paid_leave"];
            $available_paid_leave = intval($total_paid_leave) - intval($used_leave_count);
            if($available_paid_leave > $deviation_0_to_5){// If paid leave balance is available then deduct paid leave
                $updated_leave_balance = floatval($total_paid_leave - $deviation_0_to_5);
                if($updated_leave_balance > 0){
                    // Paid Deduction due to mismatch of punched hours and logged hours for the month May 2024.
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message =  $deviation_0_to_5 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_paid_leave < $deviation_0_to_5){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
                $updated_leave_balance = floatval($total_paid_leave - $available_paid_leave);
                if($updated_leave_balance != 0){
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){// Updating leave balance to 0
                        $message = $available_paid_leave . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
                $LWP_leave = floatval($deviation_0_to_5 - $available_paid_leave);
            }elseif($available_paid_leave == $deviation_0_to_5){
                if($deviation_0_to_5 > 0){
                    $updated_leave_balance = floatval($total_paid_leave - $deviation_0_to_5);
                    // 1 day Paid Deduction due to mismatch of punched hours and logged hours for the month May 2024.
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message =  $deviation_0_to_5 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                } 
            }
        }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
            $probation_leave_balance = get_emp_probation_leaves($employee_id,$startFinancialYear,$endFinancialYear);
            $total_probation_leave = $probation_leave_balance["total_probation_leave"];
            $total_used_days = $probation_leave_balance["total_used_days"];
            $available_probation_leave = intval($total_probation_leave) - intval($total_used_days);
            if($available_probation_leave > $deviation_0_to_5){
                $updated_leave_balance = floatval($total_probation_leave - $deviation_0_to_5);
                if($updated_leave_balance > 0){
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                         $message = $deviation_0_to_5 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                         leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_probation_leave < $deviation_0_to_5){
                $updated_leave_balance = floatval($total_probation_leave - $available_probation_leave);
                if($updated_leave_balance != 0){
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        // Updating leave balance to 0 
                        $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
                $LWP_leave = floatval($deviation_0_to_5 - $available_probation_leave);
            }elseif($available_probation_leave == $deviation_0_to_5){
                if($deviation_0_to_5 > 0){
                    $updated_leave_balance = floatval($total_probation_leave - $deviation_0_to_5);
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $deviation_0_to_5 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }
        }else{
            $LWP_leave = $deviation_0_to_5;
        }
    }elseif($deviation > $max_deviation && $deviation < 10){ // if deviation is greater than 5 and less than 10
        if($is_confirm_employee == 1){// if employee is confim
            $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear,$endFinancialYear);
            $used_leave_count = $paid_leave_balance["total_used_days"];
            $total_paid_leave = $paid_leave_balance["total_paid_leave"];
            $available_paid_leave = intval($total_paid_leave) - intval($used_leave_count);
            if($available_paid_leave > $deviation_5_to_10){// If paid leave balance is available then deduct paid leave
                $updated_leave_balance = floatval($total_paid_leave - $deviation_5_to_10);
                if($updated_leave_balance > 0){
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $deviation_5_to_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_paid_leave < $deviation_5_to_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
                $updated_leave_balance = floatval($total_paid_leave - $available_paid_leave);
                if($available_paid_leave != 0){
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        // Updating leave balance to 0 
                        $message = $available_paid_leave . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
                $LWP_leave = floatval($deviation_5_to_10 - $available_paid_leave);
            }elseif($available_paid_leave == $deviation_5_to_10){
                if($deviation_5_to_10 > 0){
                    $updated_leave_balance = floatval($available_paid_leave - $deviation_5_to_10);
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $deviation_5_to_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }
        }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
            $probation_leave_balance = get_emp_probation_leaves($employee_id,$startFinancialYear,$endFinancialYear);
            $total_probation_leave = $probation_leave_balance["total_probation_leave"];
            $total_used_days = $probation_leave_balance["total_used_days"];
            $available_probation_leave = intval($total_probation_leave) - intval($total_used_days);
            if($available_probation_leave > $deviation_5_to_10){
                $updated_leave_balance = floatval($total_probation_leave - $deviation_5_to_10);
                if($updated_leave_balance > 0){
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $deviation_5_to_10 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_probation_leave < $deviation_5_to_10){
                $updated_leave_balance = floatval($total_probation_leave - $available_probation_leave);
                if($updated_leave_balance != 0){
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){// Updating leave balance to 0
                        $message = $total_probation_leave . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
                $LWP_leave = floatval($deviation_5_to_10 - $available_probation_leave);
            }elseif($available_probation_leave == $deviation_5_to_10){
                if($deviation_5_to_10 > 0){
                    $updated_leave_balance = floatval($total_probation_leave - $deviation_5_to_10);
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $deviation_5_to_10 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }
        }else{
            $LWP_leave = $deviation_5_to_10;
        }
    }elseif ($deviation > 10) {
        if($is_confirm_employee == 1){// if employee is confim
            $paid_leave_balance = get_emp_available_leaves($employee_id,$startFinancialYear,$endFinancialYear);
            $used_leave_count = $paid_leave_balance["total_used_days"];
            $total_paid_leave = $paid_leave_balance["total_paid_leave"];
            $available_paid_leave = floatval($total_paid_leave) - floatval($used_leave_count);
            if($available_paid_leave > $devation_more_then_10){// If paid leave balance is available then deduct paid leave
                $updated_leave_balance = floatval($paid_leave_balance - $devation_more_then_10);
                if($updated_leave_balance > 0){
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $devation_more_then_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_paid_leave < $devation_more_then_10){// If paid leave balance is less then deviation leave then remove available paid leave and add LWP for the remaining days
                $updated_leave_balance = floatval($total_paid_leave - $available_paid_leave);
                $LWP_leave = floatval($devation_more_then_10 - $available_paid_leave);
                if($available_paid_leave != 0){
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        // Updating leave balance to 0 
                        $message =$available_paid_leave . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_paid_leave == $devation_more_then_10){
                if($devation_more_then_10 > 0){
                    $updated_leave_balance = floatval($available_paid_leave - $devation_more_then_10);
                    if(deduct_paid_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $devation_more_then_10 . " Paid Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }
        }elseif($user_type_status == 2 || $employee_date_of_probation_m > $get_time_by_month_dt){// if employee is in  probation
            $probation_leave_balance = get_emp_probation_leaves($employee_id,$startFinancialYear,$endFinancialYear);
            $total_probation_leave = $probation_leave_balance["total_probation_leave"];
            $total_used_days = $probation_leave_balance["total_used_days"];
            $available_probation_leave = floatval($total_probation_leave) - floatval($total_used_days);
            if($available_probation_leave > $devation_more_then_10){
                $updated_leave_balance = floatval($total_probation_leave - $devation_more_then_10);
                if($updated_leave_balance > 0){
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $devation_more_then_10 . "  Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }elseif($available_probation_leave < $devation_more_then_10){
                $updated_leave_balance = floatval($total_probation_leave - $available_probation_leave);
                if($updated_leave_balance != 0){
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){// Updating leave balance to 0
                        $message = $updated_leave_balance . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
                $LWP_leave = floatval($devation_more_then_10 - $available_probation_leave);
            }elseif($available_probation_leave == $devation_more_then_10){
                if($devation_more_then_10 > 0){
                    $updated_leave_balance = floatval($total_probation_leave - $devation_more_then_10);
                    if(deduct_probation_leaves($employee_id , $updated_leave_balance , $startFinancialYear)){
                        $message = $devation_more_then_10 . " Probation Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
                        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
                    }
                }
            }
        }else{
            $LWP_leave = $devation_more_then_10;
        }
    }
    if($LWP_leave > 0){
        $message = $LWP_leave . " LWP Deduction due to mismatch of punched hours and logged hours for the month ".$generate_m. ".";
        leave_deduction_log($employee_id,$message,$get_time_by_month_dt);
    }
    return $LWP_leave;
}




/** Check if employee is confirmed or not to get paid leaves */
function check_employee_confirmed($employee_id){
    $CI = &get_instance();
    $CI->db->select('uacc_ext_confirmation_date');
    $CI->db->from('user_accounts_extrainfo');
    $CI->db->where('uacc_id', $employee_id);
    $CI->db->where('uacc_ext_confirmation_date IS NOT NULL');
    $sql_query = $CI->db->get();
    
    if($sql_query->num_rows() > 0){
        return TRUE;
    } else {
        return FALSE;
    }
}

/**Check if employee is in probation or not to get probation  leaves */
function check_employee_probation($employee_id){
    $CI = &get_instance();
    $CI->db->select('uacc_ext_probation_date');
    $CI->db->from('user_accounts_extrainfo');
    $CI->db->where('uacc_id', $employee_id);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row(); 
        $probation_date = $result->uacc_ext_probation_date; 
        return $probation_date;
    } else {
        return FALSE;
    }
}

/** Get employee available paid leaves */
function get_emp_available_leaves($employee_id,$start_year){
    $CI = &get_instance();
    $CI->db->select('total_paid_leave');
    $CI->db->from('leave_details');
    $CI->db->where('uacc_id', $employee_id);
    $CI->db->where('start_year', $start_year);  
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row(); 
        $available_leaves = $result->total_paid_leave; 
        return $available_leaves;
    } else {
        return FALSE;
    }
}
/** Deduct paid leaves from the leave balance */
function deduct_paid_leaves($employee_id, $updated_leave_balance , $start_year){
    $CI = &get_instance();
    $CI->db->set('total_paid_leave', $updated_leave_balance);
    $CI->db->where('uacc_id', $employee_id);
    $CI->db->where('start_year', $start_year);
    $CI->db->update('leave_details');

    if ($CI->db->affected_rows() > 0) {
        return TRUE;
    } else {
        return FALSE;
    }
}

/** Deduct probation leaves from the leave balance */
function deduct_probation_leaves($employee_id, $updated_leave_balance , $start_year){
    $CI = &get_instance();
    $CI->db->set('total_probation_leave', $updated_leave_balance);
    $CI->db->where('uacc_id', $employee_id);
    $CI->db->where('start_year', $start_year);
    $CI->db->update('leave_details');

    if ($CI->db->affected_rows() > 0) {
        return TRUE;
    } else {
        return FALSE;
    }
}
/** Get employee probation leaves */
function get_emp_probation_leaves($employee_id,$start_year){
    $CI = &get_instance();
    $CI->db->select('total_probation_leave');
    $CI->db->from('leave_details');
    $CI->db->where('is_probation',TRUE);
    $CI->db->where('uacc_id', $employee_id);
    $CI->db->where('start_year', $start_year);  

    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row(); 
        $available_leaves = $result->total_probation_leave; 
        return $available_leaves;
    } else {
        return FALSE;
    }
}
/**Create a leave deduciton log for employee */
function leave_deduction_log($employee_id = NULL ,$message = NULL , $get_time_by_month_dt = NULL){
    $admin_id = $admin_id = get_admin_id();
    $CI = &get_instance();
    $data = array(
        'uacc_id' => $employee_id,
        'logged_date' => date('Y-m-d H:i:s'),
        'message' => $message,
        'created_by' => $admin_id,// set the id of admin
        'updated_by' => $admin_id,// Set the id of admin
        'created_date' => date('Y-m-d H:i:s'), // Use formatted date instead of CURRENT_TIMESTAMP
        'updated_date' => date('Y-m-d H:i:s'),
        'is_delete' => 0
    );
    $CI->db->insert('leave_deduction_log', $data);
    if ($CI->db->affected_rows() > 0) {
        return TRUE;
    } else {
        return FALSE;
    }
}
/**TO get the leave dedution logs and set to the popover */
function get_leave_deduction_logs($current_user_id,$startYear = NULL, $endYear = NULL) {
    $CI = &get_instance();
    $CI->db->select('message ,logged_date');
    $CI->db->from('leave_deduction_log');
    $CI->db->where('uacc_id', $current_user_id);
    $CI->db->where('logged_date >=', DATE($startYear . '-04-01'));
    $CI->db->where('logged_date <', DATE($endYear . '-03-31'));
    $CI->db->where('is_delete', 0);
    $CI->db->order_by('logged_date', 'DESC');
    $query = $CI->db->get();
  
    if ($query->num_rows() > 0) {
      return $query->result_array();
    } else {
      return [];
    }
}
  


/********************* End PMS LEAVE DEDUCTION MODULE *********************************/
/*****************************Costing Module ********************************/

/**total seconds count as seconds */
function secondsIntoHours($seconds) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds / 60) % 60);
    $seconds = $seconds % 60;
    $hours = sprintf("%02d", $hours);
    $minutes = sprintf("%02d", $minutes);
    return "$hours.$minutes";
}

/**Count percentage of cost */
function percentageCount($totalValue, $passValue){
    $percent = $passValue/$totalValue;
    $percent_friendly = round($percent * 100, 2);
    return $percent_friendly;
}

/**Get OH overhead data by passing month month format is : 2023-05 */
function getOHCost($month){
    $oHCost = FALSE;
    $useMonth = $month."-01";
    $CI = &get_instance();
    $CI->db->select("t1.*");
    $CI->db->from('cost_settings t1');
    $CI->db->where('t1.date', $useMonth);
    $CI->db->where('t1.is_delete', FALSE);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $getData = $sql_query->row();
        $oHCost['expense_per_hours'] = $getData->expense_per_head;
        $oHCost['usd_exchange_rate'] = $getData->usd_exchange_rate;
    }
    return $oHCost;
}

/**Get Fixed punch hours in Month */
function fixedPunchHours($month){
    $getPreferenceData = get_preference_setting();
    $getAvgMonthHours = $getPreferenceData['average_month_hours'];
    $exAvgMonth = explode(":",$getAvgMonthHours);
    $avgMonthHours = $exAvgMonth[0].".".$exAvgMonth[1];
    $countTotalWorkingDays = countTotalWorkingDays($month);
    $fixedPunchHours = ($countTotalWorkingDays * $avgMonthHours);
    return $fixedPunchHours;
}

/**Fixed Hourly Rate*/
/**Fixed Hourly Rate = (Salary + OH) / Total Fixed punch hours in month**/
function fixedActualHourlyRate($uacc_id, $month){
    $fixedActualHourlyRate = 0;
    $getUserProfile = get_user_profile($uacc_id);
    $uaccSalary = $getUserProfile['uacc_ext_salary'];
    $getOHCost = getOHCost($month);
    $getFixedPunchHours = fixedPunchHours($month);
    if($uaccSalary && $getOHCost['expense_per_hours'] && $getFixedPunchHours){
        $fixedActualHourlyRate = ($uaccSalary + $getOHCost['expense_per_hours']) / $getFixedPunchHours;
        $fixedActualHourlyRate = round($fixedActualHourlyRate, 2);
    }
    return $fixedActualHourlyRate;
}

/**Actual Hourly rate = (Salary + OH) / Total punch hours in month**/
/** Pass Month argument: 2021-05 */
function actualHourlyRate($uacc_id, $month, $start_date = NULL, $end_date = NULL){
    $actualHourlyRate = 0;
    $CI = &get_instance();
    $salaryOnTime = 0;
    $get_user_month_based_ctc = array();
    
    $get_user_month_based_ctc = get_user_apraisal_salary_data($uacc_id); //get salary appraisal data
    if(!empty($get_user_month_based_ctc)){
        foreach ($get_user_month_based_ctc as $key => $value) {
            $sal_start_date = $value['spap_applicable_date'];
            $sal_end_date = $value['spap_next_increment_date'];
            $spap_new_salary = $value['spap_new_salary'];
            $given_date = strtotime($end_date);
            $start_timestamp = strtotime($sal_start_date);
            $end_timestamp = strtotime($sal_end_date);
            // Check if the given date is between the start date and end date
            if ($given_date >= $start_timestamp && $given_date <= $end_timestamp) {
                $salaryOnTime = $spap_new_salary;
            }
        }
    }

    /** IF Appraisal salary is matched between dates so user salary calulcation is start and end date between */
    if(isset($salaryOnTime) && !empty($salaryOnTime)){
        $uaccSalary = $salaryOnTime;
    }else{
        $getUserProfile = get_user_profile($uacc_id);
        $uaccSalary = $getUserProfile['uacc_ext_salary'];
    }

    $getTotalPunchHours = getTotalPunchHours($uacc_id, $month);
    $getOHCost = getOHCost($month);

    if($uaccSalary && $getOHCost['expense_per_hours'] && $getTotalPunchHours){
        $actualHourlyRate = ($uaccSalary + $getOHCost['expense_per_hours']) / $getTotalPunchHours;
        $actualHourlyRate = round($actualHourlyRate, 2);
    }
    return $actualHourlyRate;
}


/* function actualHourlyRate($uacc_id, $month){
    $actualHourlyRate = 0;
    $CI = &get_instance();
    $getUserProfile = get_user_profile($uacc_id);
    $uaccSalary = $getUserProfile['uacc_ext_salary'];
    $getTotalPunchHours = getTotalPunchHours($uacc_id, $month);
    $getOHCost = getOHCost($month);

    if($uaccSalary && $getOHCost['expense_per_hours'] && $getTotalPunchHours){
        $actualHourlyRate = ($uaccSalary + $getOHCost['expense_per_hours']) / $getTotalPunchHours;
        $actualHourlyRate = round($actualHourlyRate, 2);
    }
    return $actualHourlyRate;
} */

/** Fixed hourly Rate */
/**Formula = (salary + OH) / { (Monthly Working Days - Paid Leaves - Sick Leaves) * 9} */
function fixedHourlyRate($uacc_id, $month){
    $CI = &get_instance();
    $fixedHourlyRate = 0;
    $date = $month."-01";
    $getUserProfile = get_user_profile($uacc_id);
    $uaccSalary = $getUserProfile['uacc_ext_salary'];

    $salaryOnTime = $paidLeave = $sickLeave = $probationLeave = $birthdayLeave = $anniversaryLeave = $getUserTotalPaid = $getUserTotalSick =  $getUserTotalProbation = $getUserUsedTillPaid = $getUserUsedTillSick = $getUserUsedTillProbation = 0;
    $get_user_month_based_ctc = $getTotalUsedLeaveTillThisMonth = $passYear = array();
    
    $get_user_month_based_ctc = get_user_apraisal_salary_data($uacc_id); //get salary appraisal data
    if(!empty($get_user_month_based_ctc)){
        foreach ($get_user_month_based_ctc as $key => $value) {
            $sal_start_date = $value['spap_applicable_date'];
            $sal_end_date = $value['spap_next_increment_date'];
            $spap_new_salary = $value['spap_new_salary'];
            $given_date = strtotime($date);
            $start_timestamp = strtotime($sal_start_date);
            $end_timestamp = strtotime($sal_end_date);
            // Check if the given date is between the start date and end date
            if ($given_date >= $start_timestamp && $given_date <= $end_timestamp) {
                $salaryOnTime = $spap_new_salary;
            }
        }
    }

    /** IF Appraisal salary is matched between dates so user salary calulcation is start and end date between */
    if(isset($salaryOnTime) && !empty($salaryOnTime)){
        $uaccSalary = $salaryOnTime;
    }else{
        $getUserProfile = get_user_profile($uacc_id);
        $uaccSalary = $getUserProfile['uacc_ext_salary'];
    }

    $getOHCost = getOHCost($month); //get over head costing data
    $monthlyWorkingDays = countTotalWorkingDays($date); //get total working days
    $getTotalUserLeave = getTotalUserLeave($uacc_id, $month); //get total user leaves 


    //new formula without paid and with paid leaves with all the types of leaves
    $passYear = get_financial_year_leave($date); /**Get financial Year */
    $getFinancialYear = explode("-",$passYear);
    $leave_year_start_date = $getFinancialYear[0]."/04/01";
    $leave_year_end_date = $getFinancialYear[1]."/03/31";
    $getTotalUsedLeaveTillThisMonth = get_total_used_till_this_month_all_types_leave($uacc_id, $leave_year_start_date, $leave_year_end_date); //get user total user leave balance till month

    
    $getLeaveBalanceInYear = get_user_all_leave_data($uacc_id, $getFinancialYear[0], $getFinancialYear[1]); //get user total leave balance
    $getUserTotalPaid = (floatval($getLeaveBalanceInYear->total_paid_leave) - floatval($getTotalUsedLeaveTillThisMonth['paidUsedLeave']));
    $getUserTotalSick = (floatval($getLeaveBalanceInYear->total_sick_leave) - floatval($getTotalUsedLeaveTillThisMonth['sickUsedLeave']));
    $getUserTotalProbation = (floatval($getLeaveBalanceInYear->total_probation_leave) - floatval($getTotalUsedLeaveTillThisMonth['probationUsedLeave']));
    //this calculation for paid leave pass that only paid leave but lwp paid leave is not passed in this condition
    if($getUserTotalPaid > 0){
        $passedPaid = 0;
        $passedPaid = (floatval($getUserTotalPaid) - floatval($getTotalUserLeave['paidLeave']));
        if($passedPaid > 0){
            $paidLeave = $getTotalUserLeave['paidLeave'];
        }else{
            $paidLeave = $getUserTotalPaid;
        }
    }

    //this calculation for sick leave pass that only paid sick leave but lwp sick leave is not passed in this condition
    if($getUserTotalSick > 0){
        $passedSick = 0;
        $passedSick = (floatval($getUserTotalSick) - floatval($getTotalUserLeave['sickLeave']));
        if($passedSick > 0){
            $sickLeave = $getTotalUserLeave['sickLeave'];
        }else{
            $sickLeave = $getUserTotalSick;
        }
    }

    //this calculation for probation leave pass that only paid probation leave but lwp probation leave is not passed in this condition
    if($getUserTotalProbation > 0){
        $passedProbation = 0;
        $passedProbation = (floatval($getUserTotalProbation) - floatval($getTotalUserLeave['probationLeave']));
        if($passedProbation > 0){
            $probationLeave = $getTotalUserLeave['probationLeave'];
        }else{
            $probationLeave = $getUserTotalProbation;
        }
    }

    $birthdayLeave = $getTotalUserLeave['birthdayLeave'];
    $anniversaryLeave = $getTotalUserLeave['anniversaryLeave'];

    $get_preference_setting_data = get_preference_setting(); //get monthly average data
    $time = strtotime($get_preference_setting_data['average_month_hours']);
    $hours = date('H', $time);
    $minutes = date('i', $time);
    $decimal_time = $hours + $minutes/60;
    $get_monthly_average_hours = number_format($decimal_time, 2, '.', '');

    if($uaccSalary && $getOHCost['expense_per_hours'] && $monthlyWorkingDays){
        $fixedHourlyRate = ($uaccSalary + $getOHCost['expense_per_hours']) / ( ($monthlyWorkingDays - $paidLeave - $sickLeave - $probationLeave - $birthdayLeave - $anniversaryLeave) * $get_monthly_average_hours);
        $fixedHourlyRate = round($fixedHourlyRate, 2); 
    }

    return $fixedHourlyRate;
}

/** Get Project New Actual Costing oF project total actual costing per user and per project based */
/** Actual Project Cost =  SUM( hours logged in project * Actual Hourly Rate ) */
/** Pass Month argument: 2023-05 */
function get_new_actual_cost($proId = NULL, $costArray=NULL, $startDate=NULL, $endDate=NULL , $task_id=NULL, $user_id=NULL, $passUserTotal=NULL){
    $CI = &get_instance();
    $finalTotalMonthActualCostArr = array();
    $getProjectData = get_project_data($proId);
    $projectStartDate = $getProjectData->project_start_date;
    $projectEndDate = $getProjectData->project_expected_end_date;

    $startDate = ($startDate) ? date("Y-m-d", strtotime($startDate)) : NULL;
    $endDate = ($endDate) ? date("Y-m-d", strtotime($endDate)) : NULL;

    /***
    * IF start and end is given to function then get data beetween start and end date ELSE Start date is project start date and end date is project end date 
    */
    if(isset($startDate) && !empty($startDate) && isset($endDate) && !empty($endDate)){
        /**Pass start and end dates */
        $start_date = new DateTime($startDate);
        $end_date = new DateTime($endDate);

        $store_start_date = new DateTime($startDate);
        $store_end_date = new DateTime($endDate);
        
        // Create an array to hold the results
        $store_start_end_date_between_dates = array();

        // Set the start date to the beginning of the month
        $start_date->modify('first day of this month');
        
        // Loop through each month and get back array of starting and ending dates
        while ($start_date <= $end_date) {
            $pass_start_date = $pass_end_date = NULL;
            $month_start = clone $start_date;
            $month_end = clone $start_date;
            $month_end->modify('last day of this month');
            
            //check startdate months is matched on start date
            if($store_start_date->format('Ym') == $month_start->format('Ym')){
                $pass_start_date = $store_start_date->format('Y-m-d');
            }else{
                $pass_start_date = $month_start->format('Y-m-d');
            }

            //check end date month is matched on end date
            if($store_end_date->format('Ym') == $month_end->format('Ym')){
                $pass_end_date = $store_end_date->format('Y-m-d');
            }else{
                $pass_end_date = $month_end->format('Y-m-d');
            }
            
            // Add the month start and end dates to the results array
            $store_start_end_date_between_dates[] = array(
                'month_start' => $pass_start_date,
                'month_end' => $pass_end_date
            );
            
            // Set the start date to the beginning of the next month
            $start_date->modify('first day of next month');
        }

        /** Start and end date beetween months loop and get hours and costing of each months */
        foreach ($store_start_end_date_between_dates as $key => $value) {
            $projectActualCost = 0;
            $projectCostArray = array();
            $projectUserCostRecord = $getUserLoggedHours = array();
            $projectIdealCost = $finalIdealVal = $totalProjectCost = $getTotalProjectHours =$actualCostUsdVa = $actualCostUsdVal = $finalActualVal = $total_month_final_actual_costing_project = 0;
            $startNewDate = $value['month_start'];
            $endNewDate = $value['month_end'];
            $month = date('Y-m', strtotime($startNewDate));

            if($proId){
                if($passUserTotal == 1){
                    $getUserLoggedHours = totalProjectLoggedHours(NULL , $startNewDate, $endNewDate, NULL, $user_id, $passUserTotal); //get date between project logged hours
                }else{
                    $getUserLoggedHours = totalProjectLoggedHours($proId, $startNewDate, $endNewDate, $task_id, $user_id); 
                }

                if($getUserLoggedHours){
                    $getTotalProjectHours = $getUserLoggedHours[0]['totalProjectLoggedHours'];
                    $totalProjectLoggedHours = secondsIntoHours($getTotalProjectHours);
                    $countNo = 0;
                    foreach ($getUserLoggedHours as $key => $userValue) {
                        $uaccId = $userValue['uacc_id'];
                        $uaccUserName = $userValue['uaccUserName'];
                        $totalUserLoggedSeconds = $userValue['totalUserLoggedHours'];
                        $totalUserLoggedHours = secondsIntoHours($totalUserLoggedSeconds);
                        $getUserActualHourlyRate = actualHourlyRate($uaccId, $month);
                        $getProjectCost = ($totalUserLoggedHours * $getUserActualHourlyRate); //actual cost
                        $getProjectCost = round($getProjectCost, 2);
                        $usdExchangeRate = getOHCost($month);
                        $actualCostUsdVal = round($usdExchangeRate['usd_exchange_rate'], 2);
                        $finalActualValUser = (floatval($getProjectCost) / floatval($actualCostUsdVal)); //convert INR to DOLLAR total cost based on user
                        if (is_nan($finalActualValUser)) {
							$finalActualValUser = 0;
						}
                        $projectCostArray[] = $getProjectCost;
                        $projectUserCostRecord[$uaccId]['uacc_id'] = $uaccId;
                        $projectUserCostRecord[$uaccId]['uaccUserName'] = $uaccUserName;
                        $projectUserCostRecord[$uaccId]['totalUserLoggedHours'] = $totalUserLoggedHours;
                        $projectUserCostRecord[$uaccId]['totalUserCost'] = round($finalActualValUser, 2);
                        $projectUserCostRecord[$uaccId]['userIndividualPercentage'] = intval(0);
                    }
                }

                if(!empty($projectCostArray)){
                    $projectActualCost = array_sum($projectCostArray);
                    $projectActualCost = round($projectActualCost, 2);
                    $usdExchangeRate = getOHCost($month);
                    $actualCostUsdVal = round($usdExchangeRate['usd_exchange_rate'], 2);
                    $finalActualVal = (floatval($projectActualCost) / floatval($actualCostUsdVal));
                    if (is_nan($finalActualVal)) {
                        $finalActualVal = 0;
                    }
                    //all user actual costing / usd exchange rate - get project total actual costing
                    $projectUserCostRecord['totalProjectLoggedHours'] = $totalProjectLoggedHours;
                    $projectUserCostRecord['totalProjectCost'] = round($finalActualVal, 2);
                }

                if($projectUserCostRecord){
                    $totalProjectLoggedHours = $projectUserCostRecord['totalProjectLoggedHours'];
                    $totalProjectCost = $projectUserCostRecord['totalProjectCost'];
                    if($totalProjectCost){
                        foreach ($projectUserCostRecord as $key => $v) {
                            $totalUserCost = NULL;
                            if(intval($key)){
                                $uaccIdK = $v['uacc_id'];
                                $totalUserCost = $v['totalUserCost'];
                                $individualPercentage = percentageCount($totalProjectCost, $totalUserCost);
                                $projectUserCostRecord[$uaccIdK]['userIndividualPercentage'] = $individualPercentage;
                            }
                        }
                    }
                }
                $finalTotalMonthActualCostArr['finalActualVal'][] = $finalActualVal;
                $finalTotalMonthActualCostArr['projectUserCostRecord'][] = $projectUserCostRecord;
            }
        }

        $get_total_month_final_actual_costing_project = array_sum($finalTotalMonthActualCostArr['finalActualVal']);
        $total_month_final_actual_costing_project = number_format($get_total_month_final_actual_costing_project, 2);
        $project_all_cost_record = array();
        
        if(!empty($finalTotalMonthActualCostArr['projectUserCostRecord'])){
            foreach ($finalTotalMonthActualCostArr['projectUserCostRecord'] as $keyAllData => $valueAllData) {
                if(!empty($valueAllData) && isset($valueAllData)){
                    $project_all_cost_record['totalProjectLoggedHours'] = number_format(($valueAllData['totalProjectLoggedHours']), 2);
                    $project_all_cost_record['totalProjectCost'] = number_format(floatval($project_all_cost_record['totalProjectCost']) + floatval($valueAllData['totalProjectLoggedHours']), 2);
                    foreach ($valueAllData as $key => $value) {
                        if($key != 'totalProjectLoggedHours' && $key != 'totalProjectCost'){
                            if($project_all_cost_record[$key]['uacc_id'] == $value['uacc_id']){
                                $project_all_cost_record[$key]['totalUserLoggedHours'] = number_format(floatval($project_all_cost_record[$key]['totalUserLoggedHours']) + floatval($value['totalUserLoggedHours']), 2);
                                $project_all_cost_record[$key]['totalUserCost'] = number_format(floatval($project_all_cost_record[$key]['totalUserCost']) + floatval($value['totalUserCost']), 2);
                                $project_all_cost_record[$key]['userIndividualPercentage'] = percentageCount($project_all_cost_record[$key]['totalUserLoggedHours'], $project_all_cost_record[$key]['totalUserCost']);
                            }else{
                                $project_all_cost_record[$key] = $value;
                            }
                        }
                    }
                }
            }
        }

        if($costArray){
            return $project_all_cost_record;
        }else{
            return $get_total_month_final_actual_costing_project;
        }
    }else{
        //start new code
        $startPDate = new DateTime($projectStartDate);
        $endPDate = new DateTime($projectEndDate);

        // Create a date period object that iterates over each month between the start and end dates
        $datePeriod = new DatePeriod(
            $startPDate,
            new DateInterval('P1M'), // P1M means "1 month" interval
            $endPDate->modify('+1 month') // modify end date to include last month
        );

        // Loop through each month and output the month-year format
        foreach ($datePeriod as $date) {
            $projectActualCost = 0;
            $projectCostArray = array();
            $projectUserCostRecord = $getUserLoggedHours = array();
            $projectIdealCost = $finalIdealVal = $totalProjectCost = $getTotalProjectHours =$actualCostUsdVa = $actualCostUsdVal = $finalActualVal = $total_month_final_actual_costing_project = 0;
            $passStartDate = $date->format('Y-m-01');
            $passendDate = $date->format('Y-m-31');
            $startNewDate = ($passStartDate) ? date("Y-m-d", strtotime($passStartDate)) : NULL;
            $endNewDate = ($passendDate) ? date("Y-m-d", strtotime($passendDate)) : NULL;
            $month = $date->format('Y-m');            
            if($proId){
                if($passUserTotal == 1){
                    $getUserLoggedHours = totalProjectLoggedHours(NULL , $startNewDate, $endNewDate, NULL, $user_id, $passUserTotal); //get date between project logged hours
                }else{
                    $getUserLoggedHours = totalProjectLoggedHours($proId, $startNewDate, $endNewDate, $task_id, $user_id); 
                }

                if(!empty($getUserLoggedHours)){
                    $getTotalProjectHours = $getUserLoggedHours[0]['totalProjectLoggedHours'];
                    $totalProjectLoggedHours = secondsIntoHours($getTotalProjectHours);
                    $countNo = 0;
                    foreach ($getUserLoggedHours as $key => $userValue) {
                        $uaccId = $userValue['uacc_id'];
                        $uaccUserName = $userValue['uaccUserName'];
                        $totalUserLoggedSeconds = $userValue['totalUserLoggedHours'];
                        $totalUserLoggedHours = secondsIntoHours($totalUserLoggedSeconds);
                        $getUserActualHourlyRate = actualHourlyRate($uaccId, $month, $startNewDate, $endNewDate);
                        $getProjectCost = ($totalUserLoggedHours * $getUserActualHourlyRate); //actual cost
                        $getProjectCost = round($getProjectCost, 2);
                        $usdExchangeRate = getOHCost($month);
                        $actualCostUsdVal = round($usdExchangeRate['usd_exchange_rate'], 2);
                        $finalActualValUser = (floatval($getProjectCost) / floatval($actualCostUsdVal)); //convert INR to DOLLAR total cost based on user
                        $projectCostArray[] = $getProjectCost;
                        $projectUserCostRecord[$uaccId]['uacc_id'] = $uaccId;
                        $projectUserCostRecord[$uaccId]['uaccUserName'] = $uaccUserName;
                        $projectUserCostRecord[$uaccId]['totalUserLoggedHours'] = $totalUserLoggedHours;
                        $projectUserCostRecord[$uaccId]['totalUserCost'] = round($finalActualValUser, 2);
                        $projectUserCostRecord[$uaccId]['userIndividualPercentage'] = intval(0);
                    }
                }

                if(!empty($projectCostArray)){
                    $projectActualCost = array_sum($projectCostArray);
                    $projectActualCost = round($projectActualCost, 2);
                    $usdExchangeRate = getOHCost($month);
                    $actualCostUsdVal = round($usdExchangeRate['usd_exchange_rate'], 2);
                    $finalActualVal = (floatval($projectActualCost) / floatval($actualCostUsdVal)); //all user actual costing / usd exchange rate - get project total actual costing
                    $projectUserCostRecord['totalProjectLoggedHours'] = $totalProjectLoggedHours;
                    $projectUserCostRecord['totalProjectCost'] = round($finalActualVal, 2);
                }

                if($projectUserCostRecord){
                    $totalProjectLoggedHours = $projectUserCostRecord['totalProjectLoggedHours'];
                    $totalProjectCost = $projectUserCostRecord['totalProjectCost'];
                    if($totalProjectCost){
                        foreach ($projectUserCostRecord as $key => $v) {
                            $totalUserCost = NULL;
                            if(intval($key)){
                                $uaccIdK = $v['uacc_id'];
                                $totalUserCost = $v['totalUserCost'];
                                $individualPercentage = percentageCount($totalProjectCost, $totalUserCost);
                                $projectUserCostRecord[$uaccIdK]['userIndividualPercentage'] = $individualPercentage;
                            }
                        }
                    }
                }
                $finalTotalMonthActualCostArr['finalActualVal'][] = $finalActualVal;
                $finalTotalMonthActualCostArr['projectUserCostRecord'][] = $projectUserCostRecord;
            }
        }

        $get_total_month_final_actual_costing_project = array_sum($finalTotalMonthActualCostArr['finalActualVal']);
        $total_month_final_actual_costing_project = number_format($get_total_month_final_actual_costing_project, 2);

        $project_all_cost_record = array();
        
        if(!empty($finalTotalMonthActualCostArr['projectUserCostRecord'])){
            foreach ($finalTotalMonthActualCostArr['projectUserCostRecord'] as $keyAllData => $valueAllData) {
                if(!empty($valueAllData) && isset($valueAllData)){
                    $project_all_cost_record['totalProjectLoggedHours'] = number_format(($valueAllData['totalProjectLoggedHours']), 2);
                    $project_all_cost_record['totalProjectCost'] = number_format(floatval($project_all_cost_record['totalProjectCost']) + floatval($valueAllData['totalProjectLoggedHours']), 2);
                    foreach ($valueAllData as $key => $value) {
                        if($key != 'totalProjectLoggedHours' && $key != 'totalProjectCost'){
                            if($project_all_cost_record[$key]['uacc_id'] == $value['uacc_id']){
                                $project_all_cost_record[$key]['totalUserLoggedHours'] = number_format(floatval($project_all_cost_record[$key]['totalUserLoggedHours']) + floatval($value['totalUserLoggedHours']), 2);
                                $project_all_cost_record[$key]['totalUserCost'] = number_format(floatval($project_all_cost_record[$key]['totalUserCost']) + floatval($value['totalUserCost']), 2);
                                $project_all_cost_record[$key]['userIndividualPercentage'] = percentageCount($project_all_cost_record[$key]['totalUserLoggedHours'], $project_all_cost_record[$key]['totalUserCost']);
                            }else{
                                $project_all_cost_record[$key] = $value;
                            }
                        }
                    }
                }
            }
        }

        if($costArray){
            return $project_all_cost_record;
        }else{
            return $get_total_month_final_actual_costing_project;
        }
    }
}

/*** Get Project New Ideal Costing of project total ideal costing per user and per project based */
/*** Ideal Costing = SUM( Hours logged in project * Fixed hourly rate) */
/*** Implemented 7 April, 2023 */
function get_new_ideal_cost($proId, $costArray=NULL, $startDate=NULL, $endDate=NULL){
    $CI = &get_instance();
    $finalTotalMonthIdealCostArr = array();
    $getProjectData = get_project_data($proId);
    $projectStartDate = $getProjectData->project_start_date;
    $projectEndDate = $getProjectData->project_expected_end_date;

    $startDate = ($startDate) ? date("Y-m-d", strtotime($startDate)) : $projectStartDate;
    $endDate = ($endDate) ? date("Y-m-d", strtotime($endDate)) : $projectEndDate;

    //start new code
    $startPDate = new DateTime($startDate);
    $endPDate = new DateTime($endDate);

    // Create a date period object that iterates over each month between the start and end dates
    $datePeriod = new DatePeriod(
        $startPDate,
        new DateInterval('P1M'), // P1M means "1 month" interval
        $endPDate->modify('+1 month') // modify end date to include last month
    );

    // Loop through each month and output the month-year format
    foreach ($datePeriod as $date) {
        $projectActualCost = 0;
        $projectCostArray = array();
        $projectUserCostRecord = $getUserLoggedHours = array();
        $projectIdealCost = $finalIdealVal = $totalProjectCost = $getTotalProjectHours =$actualCostUsdVa = $actualCostUsdVal = $finalActualVal = $total_month_final_actual_costing_project = 0;
        $passStartDate = $date->format('Y-m-01');
        $passendDate = $date->format('Y-m-31');
        $startNewDate = ($passStartDate) ? date("Y-m-d", strtotime($passStartDate)) : NULL;
        $endNewDate = ($passendDate) ? date("Y-m-d", strtotime($passendDate)) : NULL;
        $monthValue = $date->format('Y-m');       

        if($proId){
            $getUserLoggedHours = totalProjectLoggedHours($proId, $startNewDate, $endNewDate);
            if($getUserLoggedHours){
                $getTotalProjectHours = $getUserLoggedHours[0]['totalProjectLoggedHours'];
                $totalProjectLoggedHours = secondsIntoHours($getTotalProjectHours);
                foreach ($getUserLoggedHours as $key => $userValue) {
                    $uaccId = $userValue['uacc_id'];
                    $uaccUserName = $userValue['uaccUserName'];
                    $totalUserLoggedSeconds = $userValue['totalUserLoggedHours'];
                    $totalUserLoggedHours = secondsIntoHours($totalUserLoggedSeconds);
                    $fixedHourlyRate = fixedHourlyRate($uaccId, $monthValue);
                    $getProjectCost = ($totalUserLoggedHours * $fixedHourlyRate);
                    $getProjectCost = round($getProjectCost, 2);

                    $usdExchangeRate = getOHCost($monthValue);
                    $idealCostUsdVal = round($usdExchangeRate['usd_exchange_rate'], 2);
                    $finalIdealValUser = (floatval($getProjectCost) / floatval($idealCostUsdVal));

                    $projectCostArray[] = $getProjectCost;
                    $projectUserCostRecord[$uaccId]['uacc_id'] = $uaccId;
                    $projectUserCostRecord[$uaccId]['uaccUserName'] = $uaccUserName;
                    $projectUserCostRecord[$uaccId]['totalUserLoggedHours'] = $totalUserLoggedHours;

                    // $projectUserCostRecord[$uaccId]['totalUserCost'] = $getProjectCost;
                    $projectUserCostRecord[$uaccId]['totalUserCost'] = round($finalIdealValUser, 2);
                    $projectUserCostRecord[$uaccId]['userIndividualPercentage'] = intval(0);
                }
                if(!empty($projectCostArray)){
                    $projectIdealCost = array_sum($projectCostArray);
                    $projectIdealCost = round($projectIdealCost, 2);
                    $usdExchangeRate = getOHCost($monthValue);
                    $actualCostUsdVal = round($usdExchangeRate['usd_exchange_rate'], 2);
                    $finalIdealVal = (floatval($projectIdealCost) / floatval($actualCostUsdVal));
                    
                    $projectUserCostRecord['totalProjectLoggedHours'] = $totalProjectLoggedHours;
                    $projectUserCostRecord['totalProjectCost'] = $finalIdealVal;
                }
                if($projectUserCostRecord){
                    $totalProjectLoggedHours = $projectUserCostRecord['totalProjectLoggedHours'];
                    $totalProjectCost = $projectUserCostRecord['totalProjectCost'];
                    if($totalProjectCost){
                        foreach ($projectUserCostRecord as $key => $v) {
                            $totalUserCost = NULL;
                            if(intval($key)){
                                $uaccIdK = $v['uacc_id'];
                                $totalUserCost = $v['totalUserCost'];
                                $individualPercentage = percentageCount($totalProjectCost, $totalUserCost);
                                $projectUserCostRecord[$uaccIdK]['userIndividualPercentage'] = $individualPercentage;
                            }
                        }
                    }
                }
            }
            $finalTotalMonthIdealCostArr['finalIdealVal'][] = $finalIdealVal;
            $finalTotalMonthIdealCostArr['projectUserCostRecord'][] = $projectUserCostRecord;
        }
    }

    $get_total_month_final_ideal_costing_project = array_sum($finalTotalMonthIdealCostArr['finalIdealVal']);
    $total_month_final_ideal_costing_project = number_format($get_total_month_final_ideal_costing_project, 2);

    $project_all_cost_record = array();
    /** All user key with value pair in one load */
    if(!empty($finalTotalMonthIdealCostArr['projectUserCostRecord'])){
        foreach ($finalTotalMonthIdealCostArr['projectUserCostRecord'] as $keyAllData => $valueAllData) {
            if(!empty($valueAllData) && isset($valueAllData)){
                $project_all_cost_record['totalProjectLoggedHours'] = number_format(($valueAllData['totalProjectLoggedHours']), 2);
                $project_all_cost_record['totalProjectCost'] = number_format(floatval($project_all_cost_record['totalProjectCost']) + floatval($valueAllData['totalProjectLoggedHours']), 2);
                foreach ($valueAllData as $key => $value) {
                    if($key != 'totalProjectLoggedHours' && $key != 'totalProjectCost'){
                        if($project_all_cost_record[$key]['uacc_id'] == $value['uacc_id']){
                            $project_all_cost_record[$key]['totalUserLoggedHours'] = number_format(floatval($project_all_cost_record[$key]['totalUserLoggedHours']) + floatval($value['totalUserLoggedHours']), 2);
                            $project_all_cost_record[$key]['totalUserCost'] = number_format(floatval($project_all_cost_record[$key]['totalUserCost']) + floatval($value['totalUserCost']), 2);
                            $project_all_cost_record[$key]['userIndividualPercentage'] = percentageCount($project_all_cost_record[$key]['totalUserLoggedHours'], $project_all_cost_record[$key]['totalUserCost']);
                        }else{
                            $project_all_cost_record[$key] = $value;
                        }
                    }
                }
            }
        }
    }

    if($costArray){
        return $project_all_cost_record;

    }else{
        return $get_total_month_final_ideal_costing_project;
    }

}
/*
* Get costing from project view
*/
function get_costing($pro_id = NULL){
    $CI = &get_instance();
    $sql_select = array("*");
    $CI->db->select($sql_select);
    $CI->db->from('project_ideal_actual_cost');
    if($pro_id){
        $CI->db->where('project_id', $pro_id);
    }
    $sql_query = $CI->db->get();
    return $sql_query->row();
}

/** Get Total Punch hours in Month */
function getTotalPunchHours($uacc_id, $month){
    $totalPunchHours = 0;
    $CI = &get_instance();
    $sql_select = array("(SELECT SUM(TIME_TO_SEC(total_time)) FROM in_out_time WHERE `uacc_id` = '".$uacc_id."' AND `date` LIKE '".$month."%' AND `status` = TRUE ) AS totalPunchingSeconds");
    $CI->db->select($sql_select);
    $sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
        $get_data = $sql_query->row();
        $totalPunchingSeconds = $get_data->totalPunchingSeconds;
        if($totalPunchingSeconds){
            $totalPunchHours = secondsIntoHours($totalPunchingSeconds);
        }
    }
    return $totalPunchHours;
}

/**Get Monthly Office Hours */
function getTotalTimesheetHours($uacc_id, $month){
    $returnData = 0;
    $CI = &get_instance();
    $sql_select = array("(SELECT SUM(TIME_TO_SEC(logged_hours)) FROM task_timesheets WHERE `uacc_id` = '".$uacc_id."' AND `logged_date` LIKE '".$month."%' AND `status` = TRUE AND `is_delete` = FALSE AND `logged_hours` IS NOT NULL) AS totalTimesheetSeconds");
    $CI->db->select($sql_select);
    $CI->db->where_not_in('t1.approved_out_office', [2, 3]);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $get_data = $sql_query->row();
        $totalTimesheetSeconds = $get_data->totalTimesheetSeconds;
        if($totalTimesheetSeconds){
            $totalTimesheetHours = secondsIntoHours($totalTimesheetSeconds);
        }
    }
    return $totalTimesheetHours;
}
/**Get year Office Hours */
function getTotalTimesheetHoursDate($uacc_id=null, $start_date=null, $end_date=null){
    $returnData = array();
    $CI = &get_instance();
    $CI->db->select("t1.*, t2.project_name, t2.project_id, t3.name as task_name"); 
    $CI->db->from("task_timesheets as t1");
    $CI->db->join('project_master t2', 't1.pro_id = t2.project_id', "LEFT JOIN");
    $CI->db->join('task_masters t3', 't1.task_id = t3.id', "LEFT JOIN"); 
    $CI->db->where("t1.uacc_id", $uacc_id);
    $CI->db->where("t1.logged_date BETWEEN '$start_date' AND '$end_date'");
    $CI->db->where("t1.status", TRUE);
    $CI->db->where("t1.is_delete", 0);
    $CI->db->where_not_in('t1.approved_out_office', [2, 3]);
    $CI->db->where("t1.logged_hours IS NOT NULL");
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $returnData = $sql_query->result_array();
    }
    return $returnData;
}
/**
 * Get total in out time for dashboard
 */
function getInoutTime ($uacc_id, $start_date, $end_date){
    $returnData = array();
    $CI = &get_instance();
    $CI->db->select("*");
    $CI->db->from("in_out_time as t1");
    $CI->db->where("t1.uacc_id", $uacc_id);
    $CI->db->where("t1.date BETWEEN '$start_date' AND '$end_date'");
    $CI->db->where("t1.status",1);
    $CI->db->order_by("t1.date","ASC");
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $returnData = $sql_query->result_array();
    }
    return $returnData;
}
/**Get Total Leave */
function getTotalUserLeave($uacc_id, $month){
    $returnData = FALSE;
    $paidLeave = $sickLeave = $probationLeaveWithoutLwp = $birthdayLeave = $anniversaryLeave = 0;
    $paidLeaveArray = array();
    $sickLeaveArray = array();
    $probationLeaveArray = array();
    $returnData = array();

    $CI = &get_instance();
    $temp_start_date = DateTime::createFromFormat('Y-m', $month);
	$temp_end_date = DateTime::createFromFormat('Y-m', $month);
    
    $CI->db->select('*');
	$CI->db->from('leave_master');
    $CI->db->where('leav_uacc_id', $uacc_id);
    $CI->db->where('leav_status', LEAVE_STATUS_APPROVE);
    $CI->db->where('leav_type_system', FALSE);

    $CI->db->group_start();
	$CI->db->where('leav_primary_type', LEAVE_PRIMARY_TYPE_SICK);
	$CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_PAID);
	$CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_PROBATION);
    $CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_BIRTHDAY);
    $CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_ANNIVERSARY);
	$CI->db->group_end();
    
    $CI->db->group_start();

    $CI->db->group_start();
    $CI->db->where('leav_start_date >=', $temp_start_date->format('Y-m-01'));
    $CI->db->where('leav_start_date <=', $temp_end_date->format('Y-m-t'));
    $CI->db->group_end();

    $CI->db->or_group_start();
    $CI->db->where('leav_end_date >=', $temp_start_date->format('Y-m-01'));
    $CI->db->where('leav_end_date <=', $temp_end_date->format('Y-m-t'));
    $CI->db->group_end();

    $CI->db->group_end();
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $getData = $sql_query->result_array();
        if($getData && !empty($getData)){
            foreach ($getData as $key => $value) {
                if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_PAID){
                    $paidLeaveArray[] =  $value['leav_no_of_days'];
                }else if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_SICK){
                    $sickLeaveArray[] =  $value['leav_no_of_days'];
                }else if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_BIRTHDAY){
                    $birthdayLeave =  $value['leav_no_of_days'];
                }else if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_ANNIVERSARY){
                    $anniversaryLeave =  $value['leav_no_of_days'];
                }else if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_PROBATION){
                    $probationLeaveArray[] =  $value['leav_no_of_days'];
                }
            }
            //Get paid Leave
            if(!empty($paidLeaveArray)){
                $paidLeave = array_sum($paidLeaveArray);
            }
            if(!empty($sickLeaveArray)){
                $sickLeave = array_sum($sickLeaveArray);
            }
            if(!empty($probationLeaveArray)){
                $probationLeaveWithoutLwp = array_sum($probationLeaveArray);
            }
        }
    }
    $returnData = array(
        "paidLeave" => $paidLeave,
        "sickLeave" => $sickLeave,
        "probationLeave" => $probationLeaveWithoutLwp,
        "birthdayLeave" => $birthdayLeave,
        "anniversaryLeave" => $anniversaryLeave,
    );
    return $returnData;
}

/** Get total used levae based on the till month with financial year */
function get_total_used_till_this_month_all_types_leave($uacc_id, $leave_year_start_date, $leave_year_end_date){
    $returnData = FALSE;
    $paidLeave = $sickLeave = $probationLeave = 0;
    $paidLeaveArray = array();
    $sickLeaveArray = array();
    $probationLeaveArray = array();
    $returnData = array();

    $CI = &get_instance();
    // $temp_start_date = DateTime::createFromFormat('Y-m', $month);
	// $temp_end_date = DateTime::createFromFormat('Y-m', $month);
    
    $CI->db->select('*');
	$CI->db->from('leave_master');
    $CI->db->where('leav_uacc_id', $uacc_id);
    $CI->db->where('leav_status', LEAVE_STATUS_APPROVE);
    $CI->db->where('leav_type_system', FALSE);

    $CI->db->group_start();
	$CI->db->where('leav_primary_type', LEAVE_PRIMARY_TYPE_SICK);
	$CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_PAID);
	$CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_PROBATION);
	$CI->db->group_end();
    
    $CI->db->group_start();
    $CI->db->where('leav_end_date >=', $leave_year_start_date);
    $CI->db->where('leav_end_date <=', $leave_year_end_date);

    // $CI->db->group_start();
    // $CI->db->where('leav_start_date >=', $temp_start_date->format('Y-m-01'));
    // $CI->db->where('leav_start_date <=', $temp_end_date->format('Y-m-t'));
    // $CI->db->group_end();

    // $CI->db->or_group_start();
    // $CI->db->where('leav_end_date >=', $temp_start_date->format('Y-m-01'));
    // $CI->db->where('leav_end_date <=', $temp_end_date->format('Y-m-t'));
    // $CI->db->group_end();

    $CI->db->group_end();
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $getData = $sql_query->result_array();
        if($getData && !empty($getData)){
            foreach ($getData as $key => $value) {
                if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_PAID){
                    $paidLeaveArray[] =  $value['leav_no_of_days'];
                }else if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_SICK){
                    $sickLeaveArray[] =  $value['leav_no_of_days'];
                }else if($value['leav_primary_type'] == LEAVE_PRIMARY_TYPE_PROBATION){
                    $probationLeaveArray[] =  $value['leav_no_of_days'];
                }
            }
            //Get paid Leave
            if(!empty($paidLeaveArray)){
                $paidLeave = array_sum($paidLeaveArray);
            }
            if(!empty($sickLeaveArray)){
                $sickLeave = array_sum($sickLeaveArray);
            }
            if(!empty($probationLeaveArray)){
                $probationLeave = array_sum($probationLeaveArray);
            }
        }
    }
    $returnData = array(
        "paidUsedLeave" => $paidLeave,
        "sickUsedLeave" => $sickLeave,
        "probationUsedLeave" => $probationLeave,
    );
    return $returnData;
}

/**Get user timeline data to display in report */
function get_timeline_data($pro_id = null , $user_id = null , $start_date = null, $end_date = null){
    $returnData = 0;
    $CI = &get_instance();
    $sql_select = array('t1.*, (SELECT COUNT(*) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE ) AS assign_members_count, (SELECT SUM(billable_hours) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE ) AS total_billable_hours, (SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(logged_hours))) FROM task_timesheets WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE AND `status` = TRUE ) AS total_actual_hours, (SELECT SUM(estimated_hours) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE ) AS total_estimated_hours');

    $CI->db->select($sql_select);
    $CI->db->from('task_masters t1');
    if(isset($pro_id) && !empty($pro_id)){
        $CI->db->where('t1.pro_id', $pro_id);
    }
    if(isset($user_id) && !empty($user_id)){
        $CI->db->where('task_assign_users.to_uacc_id', $user_id);
    }
    if(isset($start_date) && !empty($start_date) && isset($end_date) && !empty($end_date)){
        $CI->db->where('t1.start_date >=', $start_date);
        $CI->db->where('t1.due_date <=', $end_date);
    }
    $CI->db->where('t1.status', TRUE);
    $CI->db->where('t1.is_delete', FALSE);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $returnData = $sql_query->result_array();
    }

    return $returnData;
}
/**Get total estimated hours of specific user */
function totalEstUserHours($proId, $uacc_id = NULL){
    $returnData = NULL;
    $CI = &get_instance();
    if($proId){
        $sql_select = array('t1.id,t3.uacc_id,t3.first_name,t3.last_name,(SELECT SUM(TIME_TO_SEC(estimated_hours)) FROM task_assign_users WHERE `task_id` = `t1`.`id` AND `is_delete` = FALSE AND `to_uacc_id` = '.$uacc_id.' ) AS total_estimated_hours');
        $CI->db->join('task_assign_users t2', 't1.id = t2.task_id', "inner join");
        $CI->db->join('user_accounts t3', 't2.to_uacc_id = t3.uacc_id', "inner join");
        $CI->db->where('t3.uacc_id', $uacc_id); 
        $CI->db->where('t2.status', TRUE);
        $CI->db->where('t2.is_delete', FALSE);
        $CI->db->select($sql_select);
        $CI->db->from('task_masters t1');
        $CI->db->where('t1.pro_id', $proId);
        $CI->db->where('t1.status', TRUE);
        $CI->db->where('t1.is_delete', FALSE);
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $returnData = $sql_query->result_array();
        }
        return $returnData;
    }
}
/**
 * Retrieves the total estimated hours for bar chart.
 *
 * @param int $proId The ID of the project.
 * @param int|null $uacc_id The ID of the user (optional).
 * @return array|null The total estimated hours for the project, or null if no project found.
 */
function getTotalProjectEstHours($proId){
    $returnData = NULL;
    $CI = &get_instance();
    if($proId){
        $sql_select = 'SUM(TIME_TO_SEC(estimated_hours)) / 3600 AS total_estimated_hours';
        $CI->db->select($sql_select);
        $CI->db->from('task_masters');
        $CI->db->where('pro_id', $proId);
        $CI->db->where('status', TRUE);
        $CI->db->where('is_delete', FALSE);
        $sql_query = $CI->db->get();
       
        if ($sql_query->num_rows() > 0) {
            $returnData = $sql_query->result_array();
        }
        return $returnData;
    }
}

function get_user_list_of_all($id = NULL){
    $CI = &get_instance();
    $return_data = array();

    $sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name");
    $CI->db->select($sql_select);
    $CI->db->from('user_accounts t1');
    $CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
    $CI->db->where('t1.uacc_active', TRUE);
    $CI->db->order_by('t1.first_name', 'ASC'); 
    $CI->db->order_by('t1.last_name', 'ASC'); 
    if (isset($id) && !empty($id)) {
        $CI->db->where('t1.uacc_id', $id); 
    }
    
    $CI->db->where('t1.is_admin', FALSE);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
}

function get_user_project_list($uacc_id=NULL, $pro_id=NULL, $rangeStart=NULL,$rangeEnd=NULL){
    $CI = &get_instance();
    $return_data = array();
    $row = NULL;
    $weekStartDate = $weekEndingDate = NULL;
    $weekStartDate = $rangeStart;
    $weekEndingDate = $rangeEnd;

    if(!empty($pro_id)){ //on get project id to display users
        $sql_select = array('t3.project_id',"CONCAT(`t2`.`first_name`, ' ', `t2`.`last_name`) as user_name",'t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
        $CI->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
        $CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
        $CI->db->select($sql_select);
        $CI->db->from('task_timesheets t1');
        $CI->db->where_not_in('t1.approved_out_office', [2, 3]);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->where('t1.status', TRUE);
        if(!empty($pro_id)){
            $CI->db->where('t1.pro_id', $pro_id);
        }
        $CI->db->group_start();
        $CI->db->where('t1.logged_date >=', $weekStartDate); //date range start
        $CI->db->where('t1.logged_date <=', $weekEndingDate); //date range End
        $CI->db->group_end();
        $CI->db->group_by('t1.uacc_id');
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            //$return_data = $sql_query->result_array();
            $row = $sql_query->num_rows();
        }
        return $row;
    }else { //on get user id to display project
        $sql_select = array('t3.project_id','t3.project_name','t1.uacc_id',"SUM( TIME_TO_SEC( `logged_hours` ) ) AS duration");
        $CI->db->join('project_master t3', 't1.pro_id = t3.project_id AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
        $CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id', "LEFT");
        $CI->db->select($sql_select);
        $CI->db->from('task_timesheets t1');
        $CI->db->where_not_in('t1.approved_out_office', [2, 3]);
        $CI->db->where('t1.is_delete', FALSE);
        $CI->db->where('t1.status', TRUE);
        if(!empty($uacc_id)){
            $CI->db->where('t1.uacc_id', $uacc_id);
        }
        $CI->db->group_start();
        $CI->db->where('t1.logged_date >=', $weekStartDate); //date range start
        $CI->db->where('t1.logged_date <=', $weekEndingDate); //date range End
        $CI->db->group_end();
        $CI->db->group_by('t1.pro_id');
        $sql_query = $CI->db->get();

        if ($sql_query->num_rows() > 0) {
            $row = $sql_query->num_rows();
            //$return_data = $sql_query->result_array();
        }
        return $row;
    }
}

function get_user_roles($userId, $pro_id){
    $CI = &get_instance();
    $return_data = array();
    if(!empty($userId)){
        $sql_select = array('t1.*');
        $CI->db->select($sql_select);
        $CI->db->from('project_user_role_master t1');
        $CI->db->where('t1.to_uacc_id', $userId);
        $CI->db->where('t1.pro_id', $pro_id);
        $CI->db->where('t1.is_deleted', FALSE); 
        $sql_query = $CI->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }else{
        return $return_data;
    }
}
/**
 * Get the number of projects
 */
function get_total_projects(){
    $CI = &get_instance();
    // Subquery to select limited project ids
        $CI->db->select('t1.project_id');
        $CI->db->from('project_master t1');
        $CI->db->where('t1.status', 1);
        $CI->db->where('t1.is_delete', 0);
        $CI->db->order_by('t1.project_name', "ASC");
        $CI->db->limit(5);
        $subquery = $CI->db->get_compiled_select();

        // Main query to count and group concat the limited project ids
        $CI->db->select('COUNT(*) as total_projects, GROUP_CONCAT(sub.project_id) as project_ids');
        $CI->db->from("($subquery) sub");
        $sql_query = $CI->db->get();

        if ($sql_query->num_rows() > 0) {
            $result = $sql_query->row(); // Get the single row result
            return array(
                'total_projects_count' => $result->total_projects,
                'project_ids' => $result->project_ids
            );
        } else {
            return array(
                'total_projects_count' => 0,
                'project_ids' => ''
            );
        }
}
/**
 * Get total number of on going projects
 */
function get_projects_count(){
    $CI = &get_instance();
    $CI->db->select('COUNT(*) as total_projects,COUNT(IF(project_status=0, 0, NULL)) as active_projects');
    $CI->db->from('project_ideal_actual_cost t1');
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row(); // Get the single row result
        return array(
            'total_projects_count' => $result->total_projects,
            'total_active_projects'=>  $result->active_projects,
        );
    } else {
        return array(
            'total_projects_count' => 0,
            'total_active_projects'=> 0
        );
    }
}
/**
 * Get the number of total on going projects
 */
function get_total_ongoing_projects(){
    $CI = &get_instance();
    $CI->db->select('COUNT(*) as total_ongoing_projects, GROUP_CONCAT(t1.project_id) as project_ids, GROUP_CONCAT(t1.project_name) as project_names, GROUP_CONCAT(t1.project_expected_end_date) as project_end_dates');
    $CI->db->from('project_master t1');
    $CI->db->where('t1.project_expected_end_date >=', date('Y-m-d'));
    $CI->db->where('t1.status', 1);
    $CI->db->where('t1.is_delete', 0);
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row(); // Get the single row result
        return array(
            'total_ongoing_projects_count' => $result->total_ongoing_projects,
            'project_ids' => $result->project_ids,
            'project_names' => $result->project_names,
            'project_end_dates' => $result->project_end_dates
        );
    } else {
        return array(
            'total_ongoing_projects_count' => 0,
            'project_ids' => '',
            'project_names' => '',
            'project_end_dates' => ''
        );
    }
}


/**
 * Get project progress for top 5 projects
 */
function get_project_progress($pro_id = NULL) {
    $CI = &get_instance();
    $CI->db->select('t1.*, COUNT(t2.id) as task_count, SUM(CASE WHEN t2.task_status = 1 THEN 1 ELSE 0 END) as completed_task_count');
    $CI->db->from('project_master t1');
    $CI->db->join('task_masters t2', 't2.pro_id = t1.project_id', 'left');
    $CI->db->where('t1.project_id', $pro_id);
    $CI->db->order_by('t1.project_start_date', 'ASC'); // Order by project_start_date in ascending order
    $CI->db->limit(5); // Limit the result to 5 projects
    $CI->db->group_by('t1.project_id');
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->result_array(); // Get the result as an array
        return $result;
    } else {
        return array();
    }
}
/**
 * Get project revenu for the admin dashboard
 */
function get_project_revenue($projectid = NULL){
    $CI = &get_instance();
    $CI->db->select('SUM(project_budget) as total_revenue');
    $CI->db->where('is_delete', 0);
    $CI->db->where('status', 1);
    if($projectid){
        $CI->db->where('project_id', $projectid);
    }
    $CI->db->from('project_master');
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        $result = $sql_query->row(); // Get the single row result
        return $result->total_revenue;
    } else {
        return 0;
    }
}
/**
 * Get the project margin on the basis of top 5 project
*/
function get_top_5_project_margins(){
    $CI = &get_instance();
    $CI->db->select('t1.*,t2.*,CONCAT(t4.first_name, " ", t4.last_name) AS project_lead_name');
    $CI->db->where('project_status', 1);
    $CI->db->join('project_master t2', 't2.project_id = t1.project_id', 'left');
    $CI->db->join('project_members t3', 't2.project_id = t3.pro_id AND t3.user_role = 1 AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
	$CI->db->join('user_accounts t4', 't4.uacc_id = t3.uacc_id', "LEFT");
    $CI->db->from('project_ideal_actual_cost as t1');
    $CI->db->order_by('t1.project_profit', 'DESC');
    $CI->db->limit(5);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        return $sql_query->result_array(); // Return the result as an array of objects
    } else {
        return array(); // Return an empty array if no results are found
    }
}
/**
 * Get least 5 project margin
 */
function get_least_5_project_margins(){
    $CI = &get_instance();
    $CI->db->select('t1.*,t2.*,CONCAT(t4.first_name, " ", t4.last_name) AS project_lead_name');
    $CI->db->where('project_status', 1);
    $CI->db->join('project_master t2', 't2.project_id = t1.project_id', 'left');
    $CI->db->join('project_members t3', 't2.project_id = t3.pro_id AND t3.user_role = 1 AND t3.status = 1 AND t3.is_delete = 0 ', "LEFT");
	$CI->db->join('user_accounts t4', 't4.uacc_id = t3.uacc_id', "LEFT");
    $CI->db->from('project_ideal_actual_cost as t1');
    $CI->db->order_by('t1.project_profit', 'ASC');
    $CI->db->limit(5);
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        return $sql_query->result_array(); // Return the result as an array of objects
    } else {
        return array(); // Return an empty array if no results are found
    }
}

/**
 * Check if task  exist in sprint or not
 */
function check_task_exist($sprint_id = NULL){
    $CI = &get_instance();
    $CI->db->select('sprint_id');
    $CI->db->where('is_delete', 0);
    $CI->db->where('status', 1);
    $CI->db->where('sprint_id', $sprint_id);
    $CI->db->from('task_masters');
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        return FALSE;
    } else {
        $CI->db->where('id', $sprint_id);
        $CI->db->update('project_sprints', array('is_delete' => 1));
        return TRUE;
    }
}
/**
 * Check if sprint  exist in project or not
 */
function check_sprint_exist($sprint_id = NULL){
    $CI = &get_instance();
    $CI->db->select('id');
    $CI->db->where('is_delete', 0);
    $CI->db->where('status', 1);
    $CI->db->where('id', $sprint_id);
    $CI->db->from('project_sprints');
    $sql_query = $CI->db->get();
    
    if ($sql_query->num_rows() > 0) {
        return TRUE;
    } else {
        return FALSE;
    }
}
/**
 * Total profit calculation for admin dashboard
 */
function ProjectProfitCaculation($projectid = NULL){
    $CI = &get_instance();
    $CI->db->select('*');
    $CI->db->from('project_ideal_actual_cost');
    if($projectid){
        $CI->db->where('project_id', $projectid);
    }
    $CI->db->where('project_status', 1);
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $results = $sql_query->result_array();
        $total_margin = 0;
        foreach ($results as $result) {
            $total_margin += $result['project_total_margin'];
        }
        $average_margin = $total_margin / count($results);
        return array('results' => $results, 'average_margin' => $average_margin);
    } else {
        return array('results' => array(), 'average_margin' => 0);
    }
}

/**
 * Function to get the total number of present employee to get the resource utilization chart
 */
function get_report_to_user_list($uacc_id = NULL) {
	$CI = &get_instance();
	$return_data = array();

	$sql_select = array("t1.*", "t2.*",
		"t3.dept_id", "t3.dept_name",
		"t4.desg_id", "t4.desg_name",
	);
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
	$CI->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
	$CI->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
	$CI->db->where('t1.uacc_active', TRUE);
	if (isset($uacc_id) && !empty($uacc_id) && is_array($uacc_id)) {
		$CI->db->where_in('t1.uacc_id', $uacc_id);
	} else if (isset($uacc_id) && !empty($uacc_id)) {
		$CI->db->where('t1.uacc_id', $uacc_id);
	}
	$CI->db->where('t1.is_admin', FALSE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}
/**
 * Get the total number of leave employee to get the resource utilization chart
 */
function getLeaveData($date = NULL, $reoprtToID = NULL) {
	try {
		$CI = &get_instance();
		$list = $CI->config->item("app_settings_7");
		$approve_key = array_search("status_reject", array_column($list, 'dev_key'));

		$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.profile_picture");
		$CI->db->select($sql_select);
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where("leav_status <>", $list[$approve_key]['key']);
		$CI->db->where('t2.uacc_active', TRUE);
		$CI->db->where('t2.is_admin', FALSE);

		if (isset($reoprtToID) && !empty($reoprtToID)) {
			$CI->db->where_in('t1.leav_uacc_id', $reoprtToID);
		}
		if (isset($date) && !empty($date)) {
			$date = date("Y-m-d H:i:s", strtotime($date));

			//21-08-2018 DHRUMI
			$CI->db->group_start();

			$CI->db->group_start();
			$CI->db->where('t1.leav_start_date', $date);
			$CI->db->group_end();

			$CI->db->or_group_start();
			$CI->db->where('t1.leav_end_date', $date);
			$CI->db->group_end();

			$CI->db->or_group_start();

			$CI->db->group_start();
			$CI->db->where('t1.leav_start_date <', $date);
			$CI->db->group_end();
			$CI->db->group_start();
			$CI->db->where('t1.leav_end_date >', $date);
			$CI->db->group_end();

			$CI->db->group_end();

			$CI->db->group_end();
			//21-08-2018 DHRUMI
		}
		$CI->db->from('leave_master t1');
		$CI->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', "inner");
		$CI->db->join('user_accounts_extrainfo t3', 't2.uacc_id = t3.uacc_id', "inner");
		$sql_query = $CI->db->get();

		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	} catch (Exception $e) {

	}
}

?>