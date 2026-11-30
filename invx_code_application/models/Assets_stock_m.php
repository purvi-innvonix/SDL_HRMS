<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Assets_stock_m extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_user = $this->load->get_var("current_user");
        $this->user_session = $this->session->userdata($this->config->item('session_name'));
        $this->cnt_settings = get_site_menu();
        $this->cnt = $this->cnt_settings["cnt_13"];
        $this->child = $this->cnt["child"];
        $this->message = NULL;
    }

    public function is_exits($id = NULL) {
        $return_value = FALSE;
        if (isset($id) && !is_null($id)) {
            $this->db->from('assets_stock_master');
            $this->db->where("assk_id", $id);
            $this->db->where("assk_is_active", TRUE);
            if ($this->db->count_all_results() > 0) {
                $return_value = TRUE;
            }
        }
        return $return_value;
    }

    function index($id = NULL, $assk_asst_id = NULL) {
        $return_data = array();
        $is_admin = $this->auth->is_admin();
        $user_id = $this->current_user["uacc_id"];

        $sql_select = array("t1.*");
        $this->db->select($sql_select);
        $this->db->where('t1.assk_is_active', TRUE);
        if (isset($id) && !is_null($id)) {
            $this->db->where('t1.assk_id', $id);
        }
        if (isset($assk_asst_id) && !is_null($assk_asst_id)) {
            $this->db->where('t1.assk_asst_id', $assk_asst_id);
        }
        $this->db->from('assets_stock_master t1');
        $sql_query = $this->db->get();
        if ($sql_query->num_rows() > 0) {
            $return_data = $sql_query->result_array();
        }
        return $return_data;
    }

    function post($modal_data = NULL) {
        $return_value = FALSE;
        $is_admin = $this->auth->is_admin();
        $user_id = $this->current_user["uacc_id"];
        $input_data = array();

        if (isset($_POST) && !empty($_POST)) {
            if (isset($modal_data) && !empty($modal_data)) {

                $asst_id = $modal_data["asst_id"];
                $attribute_list = $modal_data["attribute_list"];

                if (isset($attribute_list) && !empty($attribute_list)) {
                    foreach ($attribute_list as $attr_key => $attr_value) {
                        $field = strval($attr_value["aatb_id"]);
                        $field_value = NULL;
                        foreach ($_POST as $post_key => $post_value) {
                            if (intval($field) === intval($post_key)) {
                                $field_value = strval($this->input->post($field));
                            }
                        }
                        array_push($input_data, array('field' => $field, 'field_value' => $field_value));
                    }
                }
                $user_data = array(
                    'assk_asst_id' => $asst_id,
                    'assk_value' => serialize($input_data),
                    'assk_created_by' => $user_id,
                    'assk_updated_by' => $user_id,
                    "assk_created_date" => date("Y-m-d H:i:s"),
                    "assk_updated_date" => date("Y-m-d H:i:s"),
                    "assk_is_active" => TRUE,
                );
                $return_value = $this->db->insert("assets_stock_master", $user_data);
            } else {
                $this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
            }
        } else {
            $this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
        }
        return $return_value;
    }

    function put($modal_data = NULL) {
        $return_value = FALSE;
        $is_admin = $this->auth->is_admin();
        $user_id = $this->current_user["uacc_id"];
        $input_data = array();

        if (isset($_POST) && !empty($_POST)) {
            if (isset($modal_data) && !empty($modal_data)) {

                $asst_id = $modal_data["asst_id"];
                $assk_id = $modal_data["assk_id"];
                $attribute_list = $modal_data["attribute_list"];

                if (isset($attribute_list) && !empty($attribute_list)) {
                    foreach ($attribute_list as $attr_key => $attr_value) {
                        $field = strval($attr_value["aatb_id"]);
                        $field_value = NULL;
                        foreach ($_POST as $post_key => $post_value) {
                            if (intval($field) === intval($post_key)) {
                                $field_value = strval($this->input->post($field));
                            }
                        }
                        array_push($input_data, array('field' => $field, 'field_value' => $field_value));
                    }
                }
                $user_data = array(
                    'assk_value' => serialize($input_data),
                    'assk_updated_by' => $user_id,
                    "assk_updated_date" => date("Y-m-d H:i:s"),
                );
                $this->db->where("assk_id", $assk_id);
                $return_value = $this->db->update("assets_stock_master", $user_data);
            } else {
                $this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
            }
        } else {
            $this->auth->set_error_message("Error into updateing " . $this->cnt["short_title"]);
        }
        return $return_value;
    }

    function delete($id = NULL) {
        $return_value = FALSE;
        $is_admin = $this->auth->is_admin();
        $user_id = $this->current_user["uacc_id"];

        if (isset($id) && !is_null($id)) {
            $this->db->trans_begin();

            $user_data = array(
                'assk_updated_by' => $user_id,
                "assk_updated_date" => date("Y-m-d H:i:s"),
                "assk_is_active" => FALSE,
            );

            $this->db->where("assk_id", $id);
            $this->db->update('assets_stock_master', $user_data);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            } else {
                $this->db->trans_commit();
                return TRUE;
            }
        } else {
            return FALSE;
        }
    }

}
