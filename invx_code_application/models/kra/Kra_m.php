<?php
// Created By: Chetan Kukadiya
// Date: 17-01-2018

defined('BASEPATH') OR exit('No direct script access allowed');

class Kra_m extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->current_user = $this->load->get_var("current_user");
		$this->user_session = $this->session->userdata($this->config->item('session_name'));
		$this->cnt_settings = get_site_menu();
		$this->cnt_key = "cnt_20_1";
		$this->cnt = $this->cnt_settings["cnt_20"]["child"][$this->cnt_key];
		$this->child = $this->cnt["childs"];
		$this->recursion_leaves_user_list = array();
	}

	public function index($id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*", "t2.desg_name");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($id) && !is_null($id)) {
			$this->db->where('t1.kra_sheet_id', $id);
		}
		$this->db->from('kra_master t1');
		$this->db->join('user_desg t2', 't1.desg_id = t2.desg_id', "inner");
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function post() {
		$this->db->trans_begin();
		$return_value = FALSE;
		$kra_data = array(
			"desg_id" => $this->input->post("desg_id"),
			"sheet_title" => $this->input->post("sheet_title"),
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("kra_master", $kra_data);
		$insert_id = $this->db->insert_id();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = $insert_id;
		}
		return $return_value;
	}

	public function put($id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$kra_data = array(
			"desg_id" => $this->input->post("desg_id"),
			"sheet_title" => $this->input->post("sheet_title"),
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('kra_sheet_id', $id);
		$this->db->update('kra_master', $kra_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			$user_data = array();
			$sql_select = array("*");
			$this->db->select($sql_select);
			$this->db->where('is_delete', FALSE);
			$this->db->where('fk_kra_sheet_id', $id);
			$this->db->from('user_kra');
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("You can not delete");
				return FALSE;
			}

			$kra_data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('kra_sheet_id', $id);
			$this->db->update('kra_master', $kra_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting ");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing ");
			return FALSE;
		}
	}

	public function post_details($id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$kra_data = array(
			"fk_kra_sheet_id" => $id,
			"functions" => $this->input->post("functions"),
			"objective" => $this->input->post("objective"),
			"weightage" => $this->input->post("weightage"),
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("kra_details", $kra_data);
		$insert_id = $this->db->insert_id();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = $insert_id;
		}
		return $return_value;
	}

	public function put_step2($kra_details_id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$kra_data = array(
			"functions" => $this->input->post("functions"),
			"objective" => $this->input->post("objective"),
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('kra_details_id', $kra_details_id);
		$this->db->update('kra_details', $kra_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function put_step3($kra_content_id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$kra_data = array(
			"content" => $this->input->post("content"),
			"description" => $this->input->post("description"),
			"check_point" => $this->input->post("check_point"),
			"methodology" => $this->input->post("methodology"),
			"critical_competencies" => $this->input->post("critical_competencies"),
			"supportive_competencies" => $this->input->post("supportive_competencies"),
			"updated_date" => date("Y-m-d H:i:s"),
		);

		$this->db->where('kra_content_id', $kra_content_id);
		$this->db->update('kra_contents', $kra_data);

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into updating data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = TRUE;
		}
		return $return_value;
	}

	public function details_functions($kra_sheet_id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($kra_sheet_id) && !is_null($kra_sheet_id)) {
			$this->db->where('t1.fk_kra_sheet_id', $kra_sheet_id);
		}
		$this->db->from('kra_details t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
		return $return_data;
	}

	public function details_functions_step2($kra_details_id = NULL) {
		$return_data = array();
		$sql_select = array("t1.*");
		$this->db->select($sql_select);
		$this->db->where('t1.is_delete', FALSE);
		if (isset($kra_details_id) && !is_null($kra_details_id)) {
			$this->db->where('t1.kra_details_id', $kra_details_id);
		}
		$this->db->from('kra_details t1');
		$sql_query = $this->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
		return $return_data;
	}

	public function details_delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			/**Not possible to delete if sheet assign to specific user*/	
			$sql_select = array("t1.*", "t2.*");
			$this->db->select($sql_select);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t2.is_delete', FALSE);
			if (isset($id) && !is_null($id)) {
				$this->db->where('t2.kra_details_id', $id);
			}
			$this->db->from('user_kra t1');
			$this->db->join('kra_details t2', 't1.fk_kra_sheet_id = t2.fk_kra_sheet_id', "inner");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("You can not delete");
				return FALSE;
			}


			$kra_data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('kra_details_id', $id);
			//$this->db->update('kra_details', $kra_data);
			$this->db->delete('kra_details');

			$this->db->where('fk_kra_details_id', $id);
			//$this->db->update('kra_contents', $kra_data);
			$this->db->delete('kra_contents');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting ");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing ");
			return FALSE;
		}
	}

	public function post_contents($id = NULL) {
		$this->db->trans_begin();
		$return_value = FALSE;
		$kra_data = array(
			"fk_kra_details_id" => $this->input->post("kra_details_id"),
			"content" => $this->input->post("content"),
			"description" => $this->input->post("description"),
			"check_point" => $this->input->post("check_point"),
			"methodology" => $this->input->post("methodology"),
			"critical_competencies" => $this->input->post("critical_competencies"),
			"supportive_competencies" => $this->input->post("supportive_competencies"),
			"weightage_allotment" => $this->input->post("weightage_allotment"),
			"created_date" => date("Y-m-d H:i:s"),
			"updated_date" => date("Y-m-d H:i:s"),
			"is_delete" => FALSE,
		);

		$this->db->insert("kra_contents", $kra_data);
		$insert_id = $this->db->insert_id();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->auth->set_error_message("Error into inserting data");
			$return_value = FALSE;
		} else {
			$this->db->trans_commit();
			$return_value = $insert_id;
		}
		return $return_value;
	}

	public function content_delete($id = NULL) {
		if (isset($id) && !is_null($id)) {
			$this->db->trans_begin();

			/**If sheet assign to specific user then not possible to delete step-3 table content */
			$return_record = "";
			$sql_select = array("t1.fk_kra_sheet_id");
			$this->db->select($sql_select);
			$this->db->where('t1.is_delete', FALSE);
			$this->db->where('t2.is_delete', FALSE);
			if (isset($id) && !is_null($id)) {
				$this->db->where('t2.kra_content_id', $id);
			}
			$this->db->from('kra_details t1');
			$this->db->join('kra_contents t2', 't1.kra_details_id = t2.fk_kra_details_id', "inner");
			$sql_query = $this->db->get();
			if ($sql_query->num_rows() > 0) {
				$return_record = $sql_query->row();
				$fk_kra_sheet_id = $return_record->fk_kra_sheet_id;

				if($fk_kra_sheet_id){
					$user_data = array();
					$sql_select = array("*");
					$this->db->select($sql_select);
					$this->db->where('is_delete', FALSE);
					$this->db->where('fk_kra_sheet_id', $fk_kra_sheet_id);
					$this->db->from('user_kra');
					$sql_query = $this->db->get();
					if ($sql_query->num_rows() > 0) {
						$this->db->trans_rollback();
						$this->auth->set_error_message("You can not delete");
						return FALSE;
					}
				}
			}
			/**End code step -3 condition for user assign sheet*/

			$kra_data = array(
				"updated_date" => date("Y-m-d H:i:s"),
				"is_delete" => TRUE,
			);
			$this->db->where('kra_content_id', $id);
			//$this->db->update('kra_contents', $kra_data);
			$this->db->delete('kra_contents');

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$this->auth->set_error_message("Error into deleting ");
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			$this->auth->set_error_message("Error into removeing ");
			return FALSE;
		}
	}

	function filter_functions($kra_sheet_id = NULL, $kra_details_id = NULL) {
		/* echo "kra_sheet_id ".$kra_sheet_id;
		echo "kra_details_id ".$kra_details_id;exit; */
		$CI = &get_instance();
		$return_data = array();
		$get_details = $details_arr = array();
		$sql_select = array("t1.*", "t2.*", "t3.*");
		$CI->db->select($sql_select);
		$CI->db->group_start();
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->or_where('t2.is_delete', FALSE);
		$CI->db->or_where('t3.is_delete', FALSE);
		$CI->db->group_end();
		if (isset($kra_sheet_id) && !is_null($kra_sheet_id)) {
			$CI->db->where('t1.kra_sheet_id', $kra_sheet_id);
		}
		if (isset($kra_details_id) && !is_null($kra_details_id)) {
			$CI->db->where('t3.fk_kra_details_id', $kra_details_id);
		}
		$CI->db->from('kra_master t1');
		$CI->db->join('kra_details t2', 't1.kra_sheet_id = t2.fk_kra_sheet_id', "left");
		$CI->db->join('kra_contents t3', 't2.kra_details_id = t3.fk_kra_details_id', "left");
		$sql_query = $CI->db->get();
		//echo $CI->db->last_query();exit;
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			foreach ($return_data as $value) {
				if (isset($value['kra_details_id'])) {
					if (!in_array($value['kra_details_id'], $details_arr)) {
						array_push($details_arr, $value['kra_details_id']);
						$row = array();
						$row['kra_details_id'] = $value['kra_details_id'];
						$row['functions'] = $value['functions'];
						$row['objective'] = $value['objective'];
						$row['weightage'] = $value['weightage'];
						if (isset($value['kra_content_id'])) {
							$row['contents'][] = [
								'kra_content_id' => $value['kra_content_id'],
								'content' => $value['content'],
								'description' => $value['description'],
								'check_point' => $value['check_point'],
								'methodology' => $value['methodology'],
								'critical_competencies' => $value['critical_competencies'],
								'supportive_competencies' => $value['supportive_competencies'],
								'weightage_allotment' => $value['weightage_allotment'],
							];
						}
						$get_details[] = $row;
						empty($row);
					} else {
						$found_key = array_search($value['kra_details_id'], array_column($get_details, 'kra_details_id'));
						$get_details[$found_key]['contents'][] = [
							'kra_content_id' => $value['kra_content_id'],
							'content' => $value['content'],
							'description' => $value['description'],
							'check_point' => $value['check_point'],
							'methodology' => $value['methodology'],
							'critical_competencies' => $value['critical_competencies'],
							'supportive_competencies' => $value['supportive_competencies'],
							'weightage_allotment' => $value['weightage_allotment'],
						];
					}
				}
			}
			$return_data = $get_details;
		}
		return $return_data;
	}

	function details_functions_get_step3_Singledata($kra_content_id = NULL) {
		$CI = &get_instance();
		$return_data = array();
		$get_details = $details_arr = array();
		$sql_select = array("t1.*", "t2.*", "t3.*");
		$CI->db->select($sql_select);
		$CI->db->group_start();
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->or_where('t2.is_delete', FALSE);
		$CI->db->or_where('t3.is_delete', FALSE);
		$CI->db->group_end();
		if (isset($kra_content_id) && !is_null($kra_content_id)) {
			$CI->db->where('t3.kra_content_id', $kra_content_id);
		}
		$CI->db->from('kra_master t1');
		$CI->db->join('kra_details t2', 't1.kra_sheet_id = t2.fk_kra_sheet_id', "left");
		$CI->db->join('kra_contents t3', 't2.kra_details_id = t3.fk_kra_details_id', "left");
		$sql_query = $CI->db->get();
		//echo $CI->db->last_query();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			foreach ($return_data as $value) {
				if (isset($value['kra_details_id'])) {
					if (!in_array($value['kra_details_id'], $details_arr)) {
						array_push($details_arr, $value['kra_details_id']);
						$row = array();
						$row['kra_details_id'] = $value['kra_details_id'];
						$row['functions'] = $value['functions'];
						$row['objective'] = $value['objective'];
						$row['weightage'] = $value['weightage'];
						if (isset($value['kra_content_id'])) {
							$row['contents'][] = [
								'kra_content_id' => $value['kra_content_id'],
								'content' => $value['content'],
								'description' => $value['description'],
								'check_point' => $value['check_point'],
								'methodology' => $value['methodology'],
								'critical_competencies' => $value['critical_competencies'],
								'supportive_competencies' => $value['supportive_competencies'],
								'weightage_allotment' => $value['weightage_allotment'],
							];
						}
						$get_details[] = $row;
						empty($row);
					} else {
						$found_key = array_search($value['kra_details_id'], array_column($get_details, 'kra_details_id'));
						$get_details[$found_key]['contents'][] = [
							'kra_content_id' => $value['kra_content_id'],
							'content' => $value['content'],
							'description' => $value['description'],
							'check_point' => $value['check_point'],
							'methodology' => $value['methodology'],
							'critical_competencies' => $value['critical_competencies'],
							'supportive_competencies' => $value['supportive_competencies'],
							'weightage_allotment' => $value['weightage_allotment'],
						];
					}
				}
			}
			$return_data = $get_details;
		}
		return $return_data;
	}

}
