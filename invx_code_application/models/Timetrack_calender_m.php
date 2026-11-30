<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Timetrack_calender_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_22_3";
		$this->cnt = $this->cnt_settings["cnt_22"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
	}

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		$this->db->where('t2.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.pg_id', $id);
		}
		$this->db->from('project_grading t1');
		$this->db->join('project_master t2', 't1.project_id = t2.project_id', "left");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}
}
?>