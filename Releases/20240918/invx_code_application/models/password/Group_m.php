<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Group_m extends CI_Model {

    var $table = 'password_group';
	var $column_order = array('favourite', 'title', 'created_by_user', 'up_date'); //set column field database for datatable orderable
	var $column_search = array('t1.title', 'CONCAT(`t2`.`first_name`, " ", `t2`.`last_name` )', 't1.updated_date'); //set column field database for datatable searchable
	var $order = array('t1.updated_date' => 'desc'); // default order

    public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_24";
		$this->cnt = $this->cnt_settings[$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->message = NULL;
    }
    

    //Function for get user list by searching using autocomplate
    public function search_user_group($user_search_id = NULL){
        $return_data = array();

        if (isset($user_search_id) && !empty($user_search_id)) {
            $sql_select = array('t1.uacc_id as user_id, t1.uacc_email as user_email, CONCAT( CONCAT(UCASE(LEFT(t1.first_name,1)),LCASE(SUBSTRING(t1.first_name,2))) , " ", CONCAT(UCASE(LEFT(t1.last_name,1)),LCASE(SUBSTRING(t1.last_name,2))) )  AS user_name, t1.profile_picture as user_image');
            $this->db->select($sql_select);
            $this->db->group_start();
            //$this->db->or_like('t1.first_name', $user_search_id);
            //$this->db->or_like('t1.last_name', $user_search_id);
            $this->db->or_like("CONCAT( t1.first_name,  ' ', t1.last_name )", $user_search_id);
            $this->db->or_like('t1.uacc_email', $user_search_id);
            $this->db->group_end();
            $this->db->where('t1.uacc_active', TRUE);
            $this->db->where('t1.uacc_suspend', FALSE);
            $this->db->from('user_accounts t1');
            $sql_query = $this->db->get();
            if ($sql_query->num_rows() > 0) {
                $return_data = $sql_query->result_array();
            }
        }
        return $return_data;
    }

    //Function for searching group in sidebar
    public function searching_group($user_search_id = NULL){
        $return_data = array();
        $is_admin = $this->auth->is_admin();
        $current_user = $this->current_user['uacc_id'];
        if (isset($user_search_id) && !empty($user_search_id)) {
            if(!$is_admin){
                $get_user_involve_group = get_user_groups_list($current_user);
                $this->db->where_in('t1.id', $get_user_involve_group);
            }
            $this->db->select('t1.id as search_id, t1.title as search_title' );
            $this->db->like('t1.title', $user_search_id);
            $this->db->where('t1.is_delete', FALSE);
            $this->db->from('password_group t1');
            $sql_query = $this->db->get();
            if ($sql_query->num_rows() > 0) {
                $return_data = $sql_query->result_array();
            }
        }
        return $return_data;
    }

    //Function for lazy loading get group data
    /* public function get_num_rows_loading($last_loading_id = NULL, $loading_limit = NULL, $total_row_count = NULL){
        $return_data = array(); 

        if(isset($last_loading_id) && !empty($last_loading_id)){
            $sql_select = array('*');
            $this->db->select($sql_select);
            $this->db->where('is_delete', FALSE);
            $this->db->where('id <', $last_loading_id);
            $this->db->order_by("created_date", "DESC");
            $this->db->order_by("title", "asc");

            if(isset($loading_limit) && !empty($loading_limit) && !is_null($loading_limit)){
                $this->db->limit($loading_limit,1);
            }

            $this->db->from('password_group');
            $sql_query = $this->db->get();
            if(isset($total_row_count) && !empty($total_row_count)){
                $return_data = $sql_query->num_rows();
            }else{
                if ($sql_query->num_rows() > 0) {
                    $return_data = $sql_query->result_array();
                }
            }
            return $return_data;
        }    
    } */

    public function get_num_rows_loading($last_loading_id = NULL, $loading_limit = NULL, $total_row_count = NULL){
        $return_data = array(); 
        $is_admin = $this->auth->is_admin();
        $current_user = $this->current_user['uacc_id'];
        $start_index = $_POST['start_index'];

        if(isset($last_loading_id) && !empty($last_loading_id)){

            if($is_admin){
                $sql_select = array('*');
                $this->db->select($sql_select);
                $this->db->where('id <', $last_loading_id);
                $this->db->where('is_delete', FALSE);
                $this->db->order_by("created_date", "DESC");
                $this->db->order_by("title", "asc");
            }else{
                $get_user_involve_group = get_user_groups_list($current_user);
                $sql_select = array('*');
                $this->db->select($sql_select);
                $this->db->where('is_delete', FALSE);
                $this->db->order_by("created_date", "DESC");
                $this->db->order_by("title", "asc");
                $this->db->where('id <', $last_loading_id);
                $this->db->where_in('id', $get_user_involve_group);
            }

            if(isset($loading_limit) && !empty($loading_limit) && !is_null($loading_limit)){
                $this->db->limit($loading_limit);
                //$this->db->limit($loading_limit, $start_index);
            }

            $this->db->from('password_group');
            $sql_query = $this->db->get();//print_r($this->db->last_query());
            if(isset($total_row_count) && !empty($total_row_count)){
                $return_data = $sql_query->num_rows();
            }else{
                if ($sql_query->num_rows() > 0) {
                    $return_data = $sql_query->result_array();
                }
            }
            return $return_data;
        }    
    }

    //on validation ajax request check group name exist or not
    public function group_exists(){
        $return_value = FALSE;
        $group_slug = trim($_POST['group_slug']);
        $group_id = trim($_POST['group_id']);
            if (isset($group_slug) && !empty($group_slug)) {
                $this->db->select('id');
                $this->db->from('password_group');
                $this->db->where("title", $group_slug);
                if(!empty($group_id)){
                    $this->db->where_not_in('id', $group_id);
                }
                $sql_query = $this->db->get();
                if ($sql_query->num_rows() > 0) {
                    $return_value = TRUE;
                }
            }
            return $return_value;
    }

    //in listing page display group contain password
    public function group_password_list(){
        
    }

    //Create Group
    public function post() {
        $group_user_role =  $this->config->item("group_user_role");
		try {
			$this->db->trans_begin();
			$return_value = FALSE;
            $current_user = $this->current_user["uacc_id"];
           
			$group_data = array(
                'title' => trim($this->input->post("group_name")),
                //"uacc_id" => $current_user,
				"created_by" => $current_user,
				"updated_by" => $current_user,
				"created_date" => date("Y-m-d H:i:s"),
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => FALSE,
			);

			$this->db->insert("password_group", $group_data);
			$insert_id = $this->db->insert_id();

			//insert record as password history
			if(isset($insert_id) && !empty($insert_id) ){
                $user_id = json_decode($this->input->post("user_id"));

                foreach ($user_id as $key => $group_user_id) {
                    
                    $group_user_data[] = array(
                        'password_group_id' => $insert_id,
                        'uacc_id' => $group_user_id,
                        'user_role' => $group_user_role['group_member'],
                        "created_by" => $current_user,
                        'updated_by' => $current_user,
                        'created_date' => date("Y-m-d H:i:s"),
                        'updated_date' => date("Y-m-d H:i:s"),
                        "is_delete" => FALSE,
                    );
                }

                 //Add Group owner Entry
                $group_user_data[] = array(
                        'password_group_id' => $insert_id,
                        'uacc_id' => $current_user,
                        'user_role' => $group_user_role['is_owner'],
                        "created_by" => $current_user,
                        'updated_by' => $current_user,
                        'created_date' => date("Y-m-d H:i:s"),
                        'updated_date' => date("Y-m-d H:i:s"),
                        "is_delete" => FALSE,
                    );
                   
                $this->db->insert_batch('password_group_users', $group_user_data);

                //Get template id for send email
                $this->load->model("administrative/email_temp_m");
                $group_create = $this->config->item('password_email_key')['group_create'];
				$email_template = $this->email_temp_m->index(NULL, $group_create);
				$email_template_id = $email_template[0]['emat_id'];   

                //For Send email to all group members with group owner
                foreach ($group_user_data as $key => $group_data) {
                    $user_id = $group_data['uacc_id'];
                    $email_group_id = $group_data['password_group_id'];
                    $share_send_email_data[] = array(
                        'is_group_id' => $email_group_id,
                        'email_temp_id' => $email_template_id,
                        'from_uacc_id' => $current_user,
                        'to_uacc_id' => $user_id,
                        "created_by" => $current_user,
                        'updated_by' => $current_user,
                        'created_date' => date("Y-m-d H:i:s"),
                        'updated_date' => date("Y-m-d H:i:s"),
                    );
                }

                //Insert all users records for send email users and group users list
				if(!empty($share_send_email_data)){
					$this->db->insert_batch('password_send_emails', $share_send_email_data);
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
    }
    
    //Edit- Update group
    public function put(){
        $previous_user_id = array();
        $previous_user_data = array();
        $group_user_role =  $this->config->item("group_user_role");
        $owner = $group_user_role['is_owner'];
        $group_member = $group_user_role['group_member'];
        try {
			$this->db->trans_begin();
			$return_value = FALSE;
            $current_user = $this->current_user["uacc_id"];
            $group_id = trim($this->input->post("group_id"));
            $group_name = trim($this->input->post("group_name"));

            //Update group table
            if($group_name){
                $update_group_record = array(
                    "title" => $group_name,
                    "updated_by" => $current_user,
                    "updated_date" => date("Y-m-d H:i:s"),
                );
                $this->db->where('id', $group_id);
                $this->db->update('password_group', $update_group_record);
            }

            //get previous all group user list
            $this->db->select("uacc_id");
            $this->db->from('password_group_users');
            $this->db->where('password_group_id', $group_id);
            $this->db->where('user_role !=', TRUE);
            $this->db->where('is_delete', FALSE);
            $sql_query = $this->db->get();
            if ($sql_query->num_rows() > 0) {
                $previous_user_data = $sql_query->result_array();
                foreach ($previous_user_data as $key => $val) {
                    $previous_user_id[] = $val['uacc_id'];
                }
            }

            //delete previous entry of group
            $this->db->where('user_role !=', $owner);
            $this->db->where('password_group_id', $group_id);
			$result = $this->db->delete('password_group_users');

			//insert record all user in password group user
			if(isset($group_id) && !empty($group_id) ){
                $user_id = json_decode($this->input->post("user_id"));

                foreach ($user_id as $key => $group_user_id) {
                    $group_user_data[] = array(
                        'password_group_id' => $group_id,
                        'uacc_id' => $group_user_id,
                        'user_role' => $group_member,
                        "created_by" => $current_user,
                        'updated_by' => $current_user,
                        'created_date' => date("Y-m-d H:i:s"),
                        'updated_date' => date("Y-m-d H:i:s"),
                        "is_delete" => FALSE,
                    );
                }
                $this->db->insert_batch('password_group_users', $group_user_data);

                //get differnce user id and send email notification to new user
                $get_new_user = array_diff($user_id, $previous_user_id);
                
                if(!empty($get_new_user)){
                    //for send email get templates id
                    $this->load->model("administrative/email_temp_m");
                    $group_add_new_member = $this->config->item('password_email_key')['group_add_new_member'];
                    $email_template = $this->email_temp_m->index(NULL, $group_add_new_member);
                    $email_template_id = $email_template[0]['emat_id'];
                    foreach ($get_new_user as $key => $new_user_id) {
                        $share_send_email_data[] = array(
                            'email_temp_id' => $email_template_id,
                            'is_group_id' => $group_id,
                            'from_uacc_id' => $current_user,
                            'to_uacc_id' => $new_user_id,
                            "created_by" => $current_user,
                            'updated_by' => $current_user,
                            'created_date' => date("Y-m-d H:i:s"),
                            'updated_date' => date("Y-m-d H:i:s"),
                        );   
                    }
                    
                    //Insert all users records for send email users and group users list
                    if(!empty($share_send_email_data)){
                        $this->db->insert_batch('password_send_emails', $share_send_email_data);
                    }
                }
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into inserting data");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
			return $return_value;
		} catch (Exception $e) {
			$this->db->trans_rollback();
		}
    }

    //delete group member from group
	function remove_group_member($id = NULL, $group_id = NULL) {
        try {
            $group_user_role = $this->config->item("group_user_role");
            $group_member = $group_user_role['group_member'];
    
            $this->db->trans_begin();
            $return_value = FALSE;
    
            // Select the uacc_id from the password_group_users table
            $this->db->select('uacc_id');
            $this->db->where('id', $id);
            $this->db->where('user_role', $group_member);
            $query = $this->db->get('password_group_users');
    
            if ($query->num_rows() > 0) {
                $uacc_id = $query->row()->uacc_id;
    
                // Delete the user from the password_group_users table
                $this->db->where('id', $id);
                $this->db->where('user_role', $group_member);
                $this->db->delete('password_group_users');
    
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $this->auth->set_error_message("Error deleting user from password_group_users");
                    return FALSE;
                } else {
                    // Delete corresponding records from the password_shares table
                    $this->db->where('to_uacc_id', $uacc_id);
                    $this->db->where('password_group_id', $group_id);
                    $this->db->delete('password_shares');
    
                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        $this->auth->set_error_message("Error deleting data from password_shares");
                        return FALSE;
                    } else {
                        $this->db->trans_commit();
                        return TRUE;
                    }
                }
            } else {
                $this->db->trans_rollback();
                $this->auth->set_error_message("User not found or incorrect role");
                return FALSE;
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->auth->set_error_message($e->getMessage());
            return FALSE;
        }
    }
    

    function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
//		print_r($this->db->last_query());exit;
		return $query->result();
    }
    
    function count_filtered() {
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
    }
    
    public function count_all() {
		//$this->db->from($this->table. ' t1');
		return $this->db->count_all_results();
    }
    
    private function _get_datatables_query() {
        $return_data = array();
        $uacc_id = $this->current_user["uacc_id"];
        $is_admin = $this->auth->is_admin();

        //get post data
        $pass_list_type = trim($this->input->post("pass_list_type"));

        //get data from config file
        $my_group = $this->config->item('password_list_type')['my_group'];
        $group_user_role =  $this->config->item("group_user_role");
        $owner = $group_user_role['is_owner'];

        if(empty($pass_list_type) && ($pass_list_type != $my_group)){
            $sql_select = array('DISTINCT(`t1`.`id`), t1.*, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS created_by_user,`t1`.`updated_date` as `up_date`, `t3`.`fav_status`');
            $this->db->select($sql_select);
            $this->db->from($this->table. ' t1');
            $this->db->join('password_group_users t4', 't1.id = t4.password_group_id', "LEFT");
            $this->db->join('user_accounts t2', 't1.created_by = t2.uacc_id', "LEFT");
            $this->db->join('password_favourites t3', 't3.fav_password_group_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
            $this->db->where('t4.is_delete', FALSE);

            if (isset($_POST['user_account']) && !empty($_POST['user_account']) && $_POST['user_account'] != '') {
                $this->db->where('t4.uacc_id', $_POST['user_account']);
            }
        }elseif($pass_list_type != $my_group){
            $sql_select = array('t1.*, CONCAT(CONCAT(UCASE(LEFT(t2.first_name,1)),LCASE(SUBSTRING(t2.first_name,2))), " ", CONCAT(UCASE(LEFT(t2.last_name,1)),LCASE(SUBSTRING(t2.last_name,2)))) AS created_by_user,`t1`.`updated_date` as `up_date`, `t3`.`fav_status`');
            $this->db->select($sql_select);
            $this->db->from($this->table. ' t1');
            $this->db->join('password_group_users t4', 't1.id = t4.password_group_id', "LEFT");
            $this->db->join('user_accounts t2', 't4.uacc_id = t2.uacc_id', "LEFT");
            $this->db->join('password_favourites t3', 't3.fav_password_group_id = t1.id AND t3.fav_uacc_id ='.$uacc_id, 'LEFT');
            $this->db->where('t4.user_role', $owner);
            $this->db->where('t1.is_delete', FALSE);
            $this->db->where('t4.is_delete', FALSE);

            if (isset($_POST['user_account']) && !empty($_POST['user_account']) && $_POST['user_account'] != '') {
                $this->db->where('t4.uacc_id', $_POST['user_account']);
            }else{
                $this->db->where('t4.uacc_id', $uacc_id);
            }
        }    

        //by default get active user when set all_users_list then get all user list
        if(empty($_POST['all_users_list'])){
            $this->db->where('t2.uacc_active', TRUE);
        }

        if (isset($_POST['deleted']) && !empty($_POST['deleted']) && $_POST['deleted'] != '') {
            $array_of_ordered_ids = array(1,0);
            $order = sprintf('FIELD(t1.is_delete, %s)', implode(', ', $array_of_ordered_ids));
            $this->db->group_start();
            $this->db->where_in('t1.is_delete', array(TRUE,FALSE));
            $this->db->order_by($order);
            $this->db->group_end();
        }else{
            $this->db->where('t1.is_delete', FALSE);
        }

        if(!$is_admin){
            $this->db->join('user_accounts_extrainfo t9', 't4.uacc_id = t9.uacc_id', "inner join");
            $this->db->group_start();
            $this->db->where('t9.allow_to_show_snoflakes', TRUE);
            $this->db->group_end();
            $this->db->where('t2.is_admin', FALSE);
            $this->db->where('t4.uacc_id !=', $uacc_id);
        }

        $i = 0;
		// loop column
		foreach ($this->column_search as $item) {
			// if datatable send POST for search
			if ($_POST['search']['value']) {
				// first loop
				if ($i === 0) {
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				//last loop
				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}
		// here order processing
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}

    }


}