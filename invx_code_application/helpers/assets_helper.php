<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function assets_index($id = NULL, $asst_module_type = NULL) {
    $CI = & get_instance();
    $return_data = array();
    $is_admin = $CI->auth->is_admin();

    $sql_select = array("t1.asst_id", "t1.asst_module_type", "t1.asst_title");
    $CI->db->select($sql_select);
    $CI->db->where('t1.asst_is_active', TRUE);
    if (isset($id) && !is_null($id)) {
        $CI->db->where('t1.asst_id', $id);
    }
    if (isset($asst_module_type) && !is_null($asst_module_type)) {
        $CI->db->where_in('t1.asst_module_type', $asst_module_type);
    }
    $CI->db->from('assets_master t1');
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
}

function assets_attribute($id = NULL, $aatb_asst_id = NULL) {
    $CI = & get_instance();
    $return_data = array();
    $is_admin = $CI->auth->is_admin();
    $sql_select = array("t1.*");
    $CI->db->select($sql_select);
    $CI->db->where('t1.aatb_is_active', TRUE);
    if (isset($id) && !is_null($id)) {
        $CI->db->where('t1.aatb_id', $id);
    }
    if (isset($aatb_asst_id) && !is_null($aatb_asst_id)) {
        $CI->db->where_in('t1.aatb_asst_id', $aatb_asst_id);
    }
    $CI->db->from('assets_attribute_master t1');
    $sql_query = $CI->db->get();
    if ($sql_query->num_rows() > 0) {
        $return_data = $sql_query->result_array();
    }
    return $return_data;
}
