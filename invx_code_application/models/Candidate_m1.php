<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Candidate_m extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_user = $this->load->get_var("current_user");
        $this->user_session = $this->session->userdata($this->config->item('session_name'));
        $this->cnt_settings = $this->config->item("cnt_settings");
        $this->cnt = $this->cnt_settings["cnt_1"];
        $this->child = $this->cnt["child"];
    }

    public function get_interview_taken_user_list() {
        $return_data = array();
        $sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t3.dept_name");
        $this->db->select($sql_select);
        $this->db->from('user_accounts t1');
        $this->db->where('t1.uacc_active', TRUE);
        $this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
        $this->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }

    public function get_apply_for_list($id = NULL) {
        $return_data = array();
        $sql_select = array("t1.car_id", "t1.car_name");
        $this->db->select($sql_select);
        $this->db->from('user_career t1');
        $this->db->where('t1.is_delete', FALSE);
        if (isset($id) && !is_null($id)) {
            $this->db->where('t1.car_id', $id);
        }
        //$this->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }

    public function is_exits($id = NULL) {
        $return_value = FALSE;
        if (isset($id) && !is_null($id)) {
            $this->db->from('candidate');
            $this->db->where("cand_id", $id);
            $this->db->where("cand_is_delete", FALSE);
            if ($this->db->count_all_results() > 0) {
                $return_value = TRUE;
            }
        }
        return $return_value;
    }

    function post() {
        //$activate = ((isset($_POST["uacc_active"]) && intval($_POST["uacc_active"]) === intval(1)) ? TRUE : FALSE);
        $this->db->trans_begin();
        $cand_interview_date_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cand_interview_date") . " " . $this->input->post("cand_interview_time"));
        $return_value = FALSE;

        $temp_cfbk_is_technical = $this->input->post("cfbk_is_technical");
        $cfbk_is_technical = ((isset($temp_cfbk_is_technical) && boolval($temp_cfbk_is_technical)) ? TRUE : FALSE);

        $temp_cfbk_is_practical = $this->input->post("cfbk_is_practical");
        $cfbk_is_practical = ((isset($temp_cfbk_is_practical) && boolval($temp_cfbk_is_practical)) ? TRUE : FALSE);

        $temp_cfbk_is_hr = $this->input->post("cfbk_is_hr");
        $cfbk_is_hr = ((isset($temp_cfbk_is_hr) && boolval($temp_cfbk_is_hr)) ? TRUE : FALSE);


        $user_data = array(
            "cand_first_name" => $this->input->post("cand_first_name"),
            'cand_middle_name' => $this->input->post("cand_middle_name"),
            'cand_last_name' => $this->input->post("cand_last_name"),
            'cand_email' => $this->input->post("cand_email"),
            'cand_contact_no_1' => $this->input->post("cand_contact_no_1"),
            'cand_contact_no_2' => $this->input->post("cand_contact_no_2"),
            'cand_applied_for' => $this->input->post("cand_applied_for"),
            'cand_level' => $this->input->post("cand_level"),
            'cand_expectation' => $this->input->post("cand_expectation"),
            'cand_exp_year' => $this->input->post("cand_exp_year"),
            'cand_exp_month' => $this->input->post("cand_exp_month"),
            'cand_ctc' => $this->input->post("cand_ctc"),
            'cand_interview_date' => $cand_interview_date_time->format("Y-m-d H:i:s"),
            'cand_taken_by' => $this->input->post("cand_taken_by"),
            "cand_comment" => $this->input->post("cand_comment"),
            "created_by" => $this->current_user["uacc_id"],
            "updated_by" => $this->current_user["uacc_id"],
            "cand_created_date" => date("Y-m-d H:i:s"),
            "cand_updated_date" => date("Y-m-d H:i:s"),
            "cand_is_delete" => FALSE,
        );
        $this->db->insert("candidate", $user_data);
        $insert_id = $this->db->insert_id();

        $user_data = array(
            "cfbk_candidate_id" => $insert_id,
            "cfbk_basic_skill" => $this->input->post("basic_skill"),
            'cfbk_technical_skill' => $this->input->post("technical_skill"),
            'cfbk_knowledge_deepness' => $this->input->post("knowledge_deepness"),
            'cfbk_representation_skill' => $this->input->post("representation_skill"),
            'cfbk_overall_skill' => $this->input->post("overall_skill"),
            'cfbk_relevent_work_exp' => $this->input->post("relevent_work_exp"),
            'cfbk_communication_skill' => $this->input->post("communication_skill"),
            'cfbk_comment' => $this->input->post("cfbk_comment"),
            'cfbk_is_technical' => $cfbk_is_technical,
            'cfbk_is_practical' => $cfbk_is_practical,
            'cfbk_is_hr' => $cfbk_is_hr,
            "cfbk_created_date" => date("Y-m-d H:i:s"),
            "cfbk_updated_date" => date("Y-m-d H:i:s"),
            "cfbk_is_delete" => FALSE,
        );
        $this->db->insert("candidate_feedback", $user_data);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->auth->set_error_message("Error into inserting data");
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    function put($id = NULL) {
        $return_value = FALSE;
        if (isset($id) && !is_null($id)) {
            $this->db->trans_begin();

            $temp_cfbk_is_technical = $this->input->post("cfbk_is_technical");
            $cfbk_is_technical = ((isset($temp_cfbk_is_technical) && boolval($temp_cfbk_is_technical)) ? TRUE : FALSE);

            $temp_cfbk_is_practical = $this->input->post("cfbk_is_practical");
            $cfbk_is_practical = ((isset($temp_cfbk_is_practical) && boolval($temp_cfbk_is_practical)) ? TRUE : FALSE);

            $temp_cfbk_is_hr = $this->input->post("cfbk_is_hr");
            $cfbk_is_hr = ((isset($temp_cfbk_is_hr) && boolval($temp_cfbk_is_hr)) ? TRUE : FALSE);

            $cand_interview_date_time = DateTime::createFromFormat('d/m/Y g:i A', $this->input->post("cand_interview_date") . " " . $this->input->post("cand_interview_time"));
            $user_data = array(
                "cand_first_name" => $this->input->post("cand_first_name"),
                'cand_middle_name' => $this->input->post("cand_middle_name"),
                'cand_last_name' => $this->input->post("cand_last_name"),
                'cand_email' => $this->input->post("cand_email"),
                'cand_contact_no_1' => $this->input->post("cand_contact_no_1"),
                'cand_contact_no_2' => $this->input->post("cand_contact_no_2"),
                'cand_applied_for' => $this->input->post("cand_applied_for"),
                'cand_level' => $this->input->post("cand_level"),
                'cand_expectation' => $this->input->post("cand_expectation"),
                'cand_exp_year' => $this->input->post("cand_exp_year"),
                'cand_exp_month' => $this->input->post("cand_exp_month"),
                'cand_ctc' => $this->input->post("cand_ctc"),
                'cand_interview_date' => $cand_interview_date_time->format("Y-m-d H:i:s"),
                'cand_taken_by' => $this->input->post("cand_taken_by"),
                "cand_comment" => $this->input->post("cand_comment"),
                "updated_by" => $this->current_user["uacc_id"],
                "cand_updated_date" => date("Y-m-d H:i:s"),
                "cand_is_delete" => FALSE,
            );
            $this->db->where('cand_id', $id);
            $this->db->update('candidate', $user_data);

            $user_data = array(
                "cfbk_basic_skill" => $this->input->post("cfbk_basic_skill"),
                'cfbk_technical_skill' => $this->input->post("cfbk_technical_skill"),
                'cfbk_knowledge_deepness' => $this->input->post("cfbk_knowledge_deepness"),
                'cfbk_representation_skill' => $this->input->post("cfbk_representation_skill"),
                'cfbk_overall_skill' => $this->input->post("cfbk_overall_skill"),
                'cfbk_relevent_work_exp' => $this->input->post("cfbk_relevent_work_exp"),
                'cfbk_communication_skill' => $this->input->post("cfbk_communication_skill"),
                'cfbk_comment' => $this->input->post("cfbk_comment"),
                'cfbk_is_technical' => $cfbk_is_technical,
                'cfbk_is_practical' => $cfbk_is_practical,
                'cfbk_is_hr' => $cfbk_is_hr,
                "cfbk_updated_date" => date("Y-m-d H:i:s"),
                "cfbk_is_delete" => FALSE,
            );
            $this->db->where('cfbk_candidate_id', $id);
            $this->db->update('candidate_feedback', $user_data);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->auth->set_error_message("Error into updateing candidate");
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        } else {
            $this->auth->set_error_message("Error into updateing candidate");
            return FALSE;
        }
    }

    function put_feedback($id = NULL) {
        $return_value = FALSE;
        if (isset($id) && !is_null($id)) {
            $this->db->trans_begin();

            $temp_cfbk_is_technical = $this->input->post("cfbk_is_technical");
            $cfbk_is_technical = ((isset($temp_cfbk_is_technical) && boolval($temp_cfbk_is_technical)) ? TRUE : FALSE);

            $temp_cfbk_is_practical = $this->input->post("cfbk_is_practical");
            $cfbk_is_practical = ((isset($temp_cfbk_is_practical) && boolval($temp_cfbk_is_practical)) ? TRUE : FALSE);

            $user_data = array(
                "cfbk_basic_skill" => $this->input->post("cfbk_basic_skill"),
                'cfbk_technical_skill' => $this->input->post("cfbk_technical_skill"),
                'cfbk_knowledge_deepness' => $this->input->post("cfbk_knowledge_deepness"),
                'cfbk_representation_skill' => $this->input->post("cfbk_representation_skill"),
                'cfbk_overall_skill' => $this->input->post("cfbk_overall_skill"),
                'cfbk_relevent_work_exp' => $this->input->post("cfbk_relevent_work_exp"),
                'cfbk_communication_skill' => $this->input->post("cfbk_communication_skill"),
                'cfbk_comment' => $this->input->post("cfbk_comment"),
                'cfbk_is_technical' => $cfbk_is_technical,
                'cfbk_is_practical' => $cfbk_is_practical,
                "cfbk_updated_date" => date("Y-m-d H:i:s"),
                "cfbk_is_delete" => FALSE,
            );
            $this->db->where('cfbk_candidate_id', $id);
            $this->db->update('candidate_feedback', $user_data);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->auth->set_error_message("Error into updateing candidate information");
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        } else {
            $this->auth->set_error_message("Error into updateing candidate");
            return FALSE;
        }
    }

    public function get_candidate_data($id = NULL, $where_in = array()) {

        $return_data = array();
        $sql_select = array("t1.*", "t2.*", "t3.car_id", "t3.car_name", "t4.uacc_id as cand_taken_by_id", "t4.first_name as cand_taken_by_first_name", "t4.last_name as cand_taken_by_last_name");
        $this->db->select($sql_select);
        $this->db->where('t1.cand_is_delete', FALSE);
        $this->db->where('t3.is_delete', FALSE);
        $this->db->where('t4.uacc_active', TRUE);
        if (isset($id) && !is_null($id)) {
            $this->db->where('t1.cand_id', $id);
        }
        if (isset($where_in) && !empty($where_in) && is_array($where_in)) {
            foreach ($where_in as $key => $value) {
                $this->db->where($value["key"], $value["value"]);
            }
        }
        $this->db->from('candidate t1');
        $this->db->join('candidate_feedback t2', 't1.cand_id = t2.cfbk_candidate_id', "inner join");
        $this->db->join('user_career t3', 't1.cand_applied_for = t3.car_id', "inner join");
        $this->db->join('user_accounts t4', 't1.cand_taken_by = t4.uacc_id', "inner join");
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }

    function delete($id = NULL) {
        if (isset($id) && !is_null($id)) {
            $this->db->trans_begin();

            $user_data = array(
                "updated_by" => $this->current_user["uacc_id"],
                "cand_updated_date" => date("Y-m-d H:i:s"),
                "cand_is_delete" => TRUE,
            );
            $this->db->where('cand_id', $id);
            $this->db->update('candidate', $user_data);

            $user_data = array(
                "cfbk_updated_date" => date("Y-m-d H:i:s"),
                "cfbk_is_delete" => TRUE,
            );
            $this->db->where('cfbk_candidate_id', $id);
            $this->db->update('candidate_feedback', $user_data);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->auth->set_error_message("Error into deleting candidate");
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        } else {
            $this->auth->set_error_message("Error into removeing user");
            return FALSE;
        }
    }

}
