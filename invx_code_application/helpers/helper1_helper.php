<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function base_url_cnt()
{
	$CI = & get_instance();
	$return_value = base_url();
	if ($CI->auth->is_logged_in()) {
		if ($CI->auth->is_admin()) {
			$return_value .= $CI->config->item("cnt_1");
		} /* elseif ($CI->auth->in_group($CI->config->item("ugrp_2_id"))) {
  $return_value .= $CI->config->item("cnt_2");*/
		else {
			//$CI->auth->logout();
			$return_value .= $CI->config->item("cnt_3");
		}
	}
	return $return_value;
}

function get_site_menu()
{
	$CI = & get_instance();
	$cnt_settings = array(
		"cnt_10" => array( // user - employee
			"is_menu" => TRUE,
			"url" => base_url() . "user/",
			"privilege_key" => "_user_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Employee",
			"short_title" => "Employee",
			"icon" => "icon-users4",
			"assets_key" => "cnt_10",
			"active_menu" => array("cnt_10", "cnt_10_1", "cnt_10_2", "cnt_10_3"),
			"childs" => array(
				"cnt_10_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "user/",
					"privilege_key" => "_user_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "view employee",
					"short_title" => "employee",
					"active_menu" => array("cnt_10_1"),
					"child" => array(),
				),
				"cnt_10_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "user/post/",
					"privilege_key" => "_user_management_",
					"privilege_require" => $CI->load->get_var("can_add"),
					"full_title" => "add employee",
					"short_title" => "employee",
					"active_menu" => array("cnt_10_2"),
					"child" => array(),
				),
				"cnt_10_3" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "user/post/",
					"privilege_key" => "_user_management_",
					"privilege_require" => $CI->load->get_var("can_update"),
					"full_title" => "update employee",
					"short_title" => "employee",
					"active_menu" => array("cnt_10_3"),
					"child" => array(),
				),
				"cnt_10_5" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "user/newput/",
					"privilege_key" => "_employee_salary_information_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "employee salary information",
					"short_title" => "employee",
					"active_menu" => array("cnt_10_5"),
					"childs" => array(
						"cnt_10_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_salary_information_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Time Track",
							"short_title" => "Time Track",
							"icon" => NULL,
							"active_menu" => array("cnt_10_5_1"),
							"child" => array(),
						),
						"cnt_10_5_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_salary_information_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Time Track",
							"short_title" => "Time Track",
							"active_menu" => array("cnt_10_5_2"),
							"child" => array(),
						),
						"cnt_10_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_salary_information_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Time Track",
							"short_title" => "Time Track",
							"active_menu" => array("cnt_10_5_3"),
							"child" => array(),
						),
						"cnt_10_5_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_salary_information_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Time Track",
							"short_title" => "Time Track",
							"active_menu" => array("cnt_10_5_4"),
							"child" => array(),
						),
					),
				),
				"cnt_10_6" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "user/newput/",
					"privilege_key" => "_employee_document_information_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Documents",
					"short_title" => "Documents",
					"active_menu" => array("cnt_10_6"),
					"childs" => array(
						"cnt_10_6_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_document_information_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Documents",
							"short_title" => "Documents",
							"icon" => NULL,
							"active_menu" => array("cnt_10_6_1"),
							"child" => array(),
						),
						"cnt_10_6_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_document_information_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Documents",
							"short_title" => "Documents",
							"active_menu" => array("cnt_10_6_2"),
							"child" => array(),
						),
						"cnt_10_6_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_document_information_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Documents",
							"short_title" => "Documents",
							"active_menu" => array("cnt_10_6_3"),
							"child" => array(),
						),
						"cnt_10_6_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_document_information_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Documents",
							"short_title" => "Documents",
							"active_menu" => array("cnt_10_6_4"),
							"child" => array(),
						),
					),
				),
				"cnt_10_7" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "user/newput/",
					"privilege_key" => "_employee_assets_information_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Employee Assets",
					"short_title" => "Employee Assets",
					"active_menu" => array("cnt_10_7"),
					"childs" => array(
						"cnt_10_7_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_assets_information_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Employee Assets",
							"short_title" => "Employee Assets",
							"icon" => NULL,
							"active_menu" => array("cnt_10_7_1"),
							"child" => array(),
						),
						"cnt_10_7_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_assets_information_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Employee Assets",
							"short_title" => "Employee Assets",
							"active_menu" => array("cnt_10_7_2"),
							"child" => array(),
						),
						"cnt_10_7_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_assets_information_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Employee Assets",
							"short_title" => "Employee Assets",
							"active_menu" => array("cnt_10_7_3"),
							"child" => array(),
						),
						"cnt_10_7_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_assets_information_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Employee Assets",
							"short_title" => "Employee Assets",
							"active_menu" => array("cnt_10_7_4"),
							"child" => array(),
						),
					),
				),
				"cnt_10_8" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "user/newput/",
					"privilege_key" => "_employee_skills_information_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Employee Skills",
					"short_title" => "Employee Skills",
					"active_menu" => array("cnt_10_8"),
					"childs" => array(
						"cnt_10_8_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_skills_information_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Employee Skills",
							"short_title" => "Employee Skills",
							"icon" => NULL,
							"active_menu" => array("cnt_10_8_1"),
							"child" => array(),
						),
						"cnt_10_8_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_skills_information_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Employee Skills",
							"short_title" => "Employee Skills",
							"active_menu" => array("cnt_10_8_2"),
							"child" => array(),
						),
						"cnt_10_8_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_skills_information_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Employee Skills",
							"short_title" => "Employee Skills",
							"active_menu" => array("cnt_10_8_3"),
							"child" => array(),
						),
						"cnt_10_8_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_skills_information_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Employee Skills",
							"short_title" => "Employee Skills",
							"active_menu" => array("cnt_10_8_4"),
							"child" => array(),
						),
					),
				),
				"cnt_10_9" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "user/newput/",
					"privilege_key" => "_employee_active_inactive_information_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Employee Active Inactive",
					"short_title" => "Employee Active Inactive",
					"active_menu" => array("cnt_10_9"),
					"childs" => array(
						"cnt_10_9_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_active_inactive_information_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Employee Active Inactive",
							"short_title" => "Employee Active Inactive",
							"icon" => NULL,
							"active_menu" => array("cnt_10_9_1"),
							"child" => array(),
						),
						"cnt_10_9_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_active_inactive_information_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Employee Active Inactive",
							"short_title" => "Employee Active Inactive",
							"active_menu" => array("cnt_10_9_2"),
							"child" => array(),
						),
						"cnt_10_9_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_active_inactive_information_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Employee Active Inactive",
							"short_title" => "Employee Active Inactive",
							"active_menu" => array("cnt_10_9_3"),
							"child" => array(),
						),
						"cnt_10_9_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "user/newput/",
							"privilege_key" => "_employee_active_inactive_information_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Employee Active Inactive",
							"short_title" => "Employee Active Inactive",
							"active_menu" => array("cnt_10_9_4"),
							"child" => array(),
						),
					),
				),
			),
		),
		"cnt_24" => array( // Password Management
			"is_menu" => TRUE,
			"url" => base_url() . "password/create/",
			"privilege_key" => "_snowflakes_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Snowflakes",
			"short_title" => "Snowflakes",
			"icon" => "icon-snowflake",
			"assets_key" => "cnt_24",
			"active_menu" => array("cnt_24", "cnt_24_1", "cnt_24_2", "cnt_24_3", "cnt_24_4", "cnt_24_5", "cnt_24_5_1", "cnt_24_5_2", "cnt_24_5_3", "cnt_24_5_4", "cnt_24_6", "cnt_24_6_1", "cnt_24_6_2", "cnt_24_6_3", "cnt_24_6_4", "cnt_24_7", "cnt_24_7_1", "cnt_24_7_2", "cnt_24_7_3", "cnt_24_7_4"),
			"childs" => array(
				"cnt_24_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "password/create/",
					"privilege_key" => "_snowflakes_password_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "view password",
					"short_title" => "password",
					"active_menu" => array("cnt_24_1"),
					"child" => array(),
				),
				"cnt_24_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "password/create/post/",
					"privilege_key" => "_snowflakes_password_management_",
					"privilege_require" => $CI->load->get_var("can_add"),
					"full_title" => "add password",
					"short_title" => "password",
					"active_menu" => array("cnt_24_2"),
					"child" => array(),
				),
				"cnt_24_3" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "password/create/put/",
					"privilege_key" => "_snowflakes_password_management_",
					"privilege_require" => $CI->load->get_var("can_update"),
					"full_title" => "update password",
					"short_title" => "password",
					"active_menu" => array("cnt_24_3"),
					"child" => array(),
				),
				"cnt_24_4" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "password/create/delete/",
					"privilege_key" => "_snowflakes_password_management_",
					"privilege_require" => $CI->load->get_var("can_delete"),
					"full_title" => "Delete Password",
					"short_title" => "Password",
					"active_menu" => array("cnt_24_4"),
					"child" => array(),
				),
				"cnt_24_5" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "password/group/",
					"privilege_key" => "_snowflakes_group_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Group",
					"short_title" => "Group",
					"active_menu" => array("cnt_24_5"),
					"childs" => array(
						"cnt_24_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "password/group/",
							"privilege_key" => "_snowflakes_group_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Group",
							"short_title" => "Group",
							"icon" => NULL,
							"active_menu" => array("cnt_24_5_1"),
							"child" => array(),
						),
						"cnt_24_5_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "password/group/post/",
							"privilege_key" => "_snowflakes_group_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Group",
							"short_title" => "Group",
							"active_menu" => array("cnt_24_5_2"),
							"child" => array(),
						),
						"cnt_24_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "password/group/put/",
							"privilege_key" => "_snowflakes_group_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Group",
							"short_title" => "Group",
							"active_menu" => array("cnt_24_5_3"),
							"child" => array(),
						),
						"cnt_24_5_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "password/group/delete/",
							"privilege_key" => "_snowflakes_group_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Group",
							"short_title" => "Group",
							"active_menu" => array("cnt_24_5_4"),
							"child" => array(),
						),
					),
				),
				"cnt_24_6" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "password/create/all/",
					"privilege_key" => "_snowflakes_all_passwords_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "All Password",
					"short_title" => "All Password",
					"active_menu" => array("cnt_24_6"),
					"childs" => array(
						"cnt_24_6_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "password/create/all/",
							"privilege_key" => "_snowflakes_all_passwords_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Password",
							"short_title" => "Password",
							"icon" => NULL,
							"active_menu" => array("cnt_24_6_1"),
							"child" => array(),
						),
						"cnt_24_6_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "password/create/post/",
							"privilege_key" => "_snowflakes_all_passwords_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Password",
							"short_title" => "Password",
							"active_menu" => array("cnt_24_6_2"),
							"child" => array(),
						),
						"cnt_24_6_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "password/create/put/",
							"privilege_key" => "_snowflakes_all_passwords_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Password",
							"short_title" => "Password",
							"active_menu" => array("cnt_24_6_3"),
							"child" => array(),
						),
						"cnt_24_6_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "password/create/delete/",
							"privilege_key" => "_snowflakes_all_passwords_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Password",
							"short_title" => "Password",
							"active_menu" => array("cnt_24_6_4"),
							"child" => array(),
						),
					),
				),
				"cnt_24_7" => array(
					"is_menu" => FALSE,
					"url" => base_url() . "password/create/all/",
					"privilege_key" => "_snowflakes_all_groups_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "All Password",
					"short_title" => "All Password",
					"active_menu" => array("cnt_24_7"),
					"childs" => array(
						"cnt_24_7_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "password/create/all/",
							"privilege_key" => "_snowflakes_all_groups_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Group",
							"short_title" => "Group",
							"icon" => NULL,
							"active_menu" => array("cnt_24_7_1"),
							"child" => array(),
						),
						"cnt_24_7_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "password/create/all/",
							"privilege_key" => "_snowflakes_all_groups_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Group",
							"short_title" => "Group",
							"active_menu" => array("cnt_24_7_2"),
							"child" => array(),
						),
						"cnt_24_7_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "password/create/all/",
							"privilege_key" => "_snowflakes_all_groups_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Group",
							"short_title" => "Group",
							"active_menu" => array("cnt_24_7_3"),
							"child" => array(),
						),
						"cnt_24_7_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "password/create/all/",
							"privilege_key" => "_snowflakes_all_groups_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Group",
							"short_title" => "Group",
							"active_menu" => array("cnt_24_7_4"),
							"child" => array(),
						),
					),
				),
			),
		),
		// "cnt_17" => array( // project
		// 	"is_menu" => TRUE,
		// 	"url" => "",
		// 	"privilege_key" => "_project_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Projects",
		// 	"short_title" => "Projects",
		// 	"icon" => "icon-delicious",
		// 	"active_menu" => array("cnt_17"),
		// 	"childs" => array()
		// ),
		// "cnt_17" => array( // project
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "project/",
		// 	"privilege_key" => "_project_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Projects",
		// 	"short_title" => "Projects",
		// 	"icon" => "icon-delicious",
		// 	"active_menu" => array("cnt_17", "cnt_17_1","cnt_17_1_1", "cnt_17_1_2", "cnt_17_1_3", "cnt_17_1_4", "cnt_17_2","cnt_17_3", "cnt_17_4"),
		// 	"child" => array(
		// 		"cnt_17_1" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "project/",
		// 			"privilege_key" => "_all_project_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "All Projects",
		// 			"short_title" => "All Projects",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_17_1", "cnt_17_1_1", "cnt_17_1_2", "cnt_17_1_3", "cnt_17_1_4"),
		// 			"childs" => array(
		// 				"cnt_17_1_1" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/",
		// 					"privilege_key" => "_all_project_management_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "View Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_1_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_1_2" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/post/",
		// 					"privilege_key" => "_all_project_management_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_1_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_1_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/put/",
		// 					"privilege_key" => "_all_project_management_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_1_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_1_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/delete/",
		// 					"privilege_key" => "_all_project_management_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_1_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 		"cnt_17_2" => array(
		// 			"is_menu" => TRUE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "project/PMS_dashboard",
		// 			"privilege_key" => "_admin_project_dashboard_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Executive Dashboard",
		// 			"short_title" => "Dashborad",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_17_2"),
		// 			"childs" => array( 
		// 				"cnt_17_2_1" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/PMS_dashboard",
		// 					"privilege_key" => "_admin_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "View Executive Dashboard",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_2_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_2_2" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/PMS_dashboard",
		// 					"privilege_key" => "_admin_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_2_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_2_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/PMS_dashboard",
		// 					"privilege_key" => "_admin_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_2_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_2_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/PMS_dashboard",
		// 					"privilege_key" => "_admin_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_2_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 		"cnt_17_3" => array(
		// 			"is_menu" => TRUE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "project/ManagerDashboard",
		// 			"privilege_key" => "_manager_project_dashboard_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Manager Dashborad",
		// 			"short_title" => "Dashborad",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_17_3"),
		// 			"childs" => array(
		// 				"cnt_17_3_1" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/ManagerDashboard",
		// 					"privilege_key" => "_manager_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "View Manager Dashboard",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_3_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_3_2" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/ManagerDashboard",
		// 					"privilege_key" => "_manager_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_3_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_3_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/ManagerDashboard",
		// 					"privilege_key" => "_manager_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_3_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_3_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/ManagerDashboard",
		// 					"privilege_key" => "_manager_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_3_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 		"cnt_17_4" => array(
		// 			"is_menu" => TRUE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "project/EmployeeDashboard",
		// 			"privilege_key" => "_employee_project_dashboard_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Employee Dashborad",
		// 			"short_title" => "Dashborad",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_17_4"),
		// 			"childs" => array(
		// 				"cnt_17_4_1" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/EmployeeDashboard",
		// 					"privilege_key" => "_employee_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "View Employee Dashboard",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_4_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_4_2" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "project/EmployeeDashboard",
		// 					"privilege_key" => "_employee_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_4_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_4_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/EmployeeDashboard",
		// 					"privilege_key" => "_employee_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_4_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_17_4_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "project/EmployeeDashboard",
		// 					"privilege_key" => "_employee_project_dashboard_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Project",
		// 					"short_title" => "Project",
		// 					"active_menu" => array("cnt_17_4_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 	),

		// ),
		// "cnt_26" => array( // Document Management
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "docs/create/",
		// 	"privilege_key" => "_documents_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Documents",
		// 	"short_title" => "Documents",
		// 	"icon" => "icon-files-empty2",
		// 	//"assets_key" => "cnt_26",
		// 	"active_menu" => array("cnt_26", "cnt_26_1", "cnt_26_1_1", "cnt_26_1_2", "cnt_26_1_3", "cnt_26_1_4", "cnt_26_2", "cnt_26_2_1", "cnt_26_2_2", "cnt_26_2_3", "cnt_26_2_4", "cnt_26_3", "cnt_26_3_1", "cnt_26_3_2", "cnt_26_3_3", "cnt_26_3_4"),
		// 	"child" => array(
		// 		// "cnt_26_1" => array(
		// 		// 	"is_menu" => TRUE,
		// 		// 	"url" => base_url() . "docs/create/",
		// 		// 	"privilege_key" => "_project_documents_management_",
		// 		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 		// 	"full_title" => "Project Doc",
		// 		// 	"short_title" => "Project Doc",
		// 		// 	"icon" => "",
		// 		// 	"active_menu" => array("cnt_26_1", "cnt_26_1_1", "cnt_26_1_2", "cnt_26_1_3", "cnt_26_1_4"),
		// 		// 	"childs" => array(
		// 		// 		"cnt_26_1_1" => array(
		// 		// 			"is_menu" => TRUE,
		// 		// 			"url" => base_url() . "docs/create/",
		// 		// 			"privilege_key" => "_project_documents_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 		// 			"full_title" => "Project Doc",
		// 		// 			"short_title" => "Project Doc",
		// 		// 			"icon" => NULL,
		// 		// 			"active_menu" => array("cnt_26_1_1"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_1_2" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"url" => base_url() . "docs/create/post/",
		// 		// 			"privilege_key" => "_project_documents_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 		// 			"full_title" => "Add Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_1_2"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_1_3" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"is_update" => TRUE,
		// 		// 			"url" => base_url() . "docs/create/put/",
		// 		// 			"privilege_key" => "_project_documents_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 		// 			"full_title" => "Update Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_1_3"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_1_4" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"is_update" => FALSE,
		// 		// 			"url" => base_url() . "docs/create/delete/",
		// 		// 			"privilege_key" => "_project_documents_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 		// 			"full_title" => "Delete Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_1_4"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 	),
		// 		// ),
		// 		// "cnt_26_2" => array(
		// 		// 	"is_menu" => TRUE,
		// 		// 	"url" => base_url() . "docs/favorites",
		// 		// 	"privilege_key" => "_documents_favorites_management_",
		// 		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 		// 	"full_title" => "Favorites",
		// 		// 	"short_title" => "favorites",
		// 		// 	"icon" => "",
		// 		// 	"active_menu" => array("cnt_26_2", "cnt_26_2_1", "cnt_26_2_2", "cnt_26_2_3", "cnt_26_2_4"),
		// 		// 	"childs" => array(
		// 		// 		"cnt_26_2_1" => array(
		// 		// 			"is_menu" => TRUE,
		// 		// 			"url" => base_url() . "docs/favorites",
		// 		// 			"privilege_key" => "_documents_favorites_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 		// 			"full_title" => "Project Doc",
		// 		// 			"short_title" => "Project Doc",
		// 		// 			"icon" => NULL,
		// 		// 			"active_menu" => array("cnt_26_2_1"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_2_2" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"url" => base_url() . "docs/favorites",
		// 		// 			"privilege_key" => "_documents_favorites_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 		// 			"full_title" => "Add Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_2_2"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_2_3" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"is_update" => TRUE,
		// 		// 			"url" => base_url() . "docs/favorites",
		// 		// 			"privilege_key" => "_documents_favorites_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 		// 			"full_title" => "Update Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_2_3"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_2_4" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"is_update" => FALSE,
		// 		// 			"url" => base_url() . "docs/favorites",
		// 		// 			"privilege_key" => "_documents_favorites_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 		// 			"full_title" => "Delete Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_2_4"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 	),
		// 		// ),
		// 		// "cnt_26_3" => array(
		// 		// 	"is_menu" => TRUE,
		// 		// 	"url" => base_url() . "docs/ndocs/",
		// 		// 	"privilege_key" => "_ndocs_management_",
		// 		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 		// 	"full_title" => "nDocs",
		// 		// 	"short_title" => "nDocs",
		// 		// 	"icon" => "",
		// 		// 	"active_menu" => array("cnt_26_3", "cnt_26_3_1", "cnt_26_3_2", "cnt_26_3_3", "cnt_26_3_4"),
		// 		// 	"childs" => array(
		// 		// 		"cnt_26_3_1" => array(
		// 		// 			"is_menu" => TRUE,
		// 		// 			"url" => base_url() . "docs/ndocs/",
		// 		// 			"privilege_key" => "_ndocs_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 		// 			"full_title" => "Project Doc",
		// 		// 			"short_title" => "Project Doc",
		// 		// 			"icon" => NULL,
		// 		// 			"active_menu" => array("cnt_26_3_1"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_3_2" => array(
		// 		// 			"is_menu" => TRUE,
		// 		// 			"url" => base_url() . "docs/ndocs/",
		// 		// 			"privilege_key" => "_ndocs_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 		// 			"full_title" => "Add Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_3_2"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_3_3" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"is_update" => TRUE,
		// 		// 			"url" => base_url() . "docs/ndocs/",
		// 		// 			"privilege_key" => "_ndocs_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 		// 			"full_title" => "Update Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_3_3"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 		"cnt_26_3_4" => array(
		// 		// 			"is_menu" => FALSE,
		// 		// 			"is_update" => FALSE,
		// 		// 			"url" => base_url() . "docs/ndocs/",
		// 		// 			"privilege_key" => "_ndocs_management_",
		// 		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 		// 			"full_title" => "Delete Document",
		// 		// 			"short_title" => "Project Document",
		// 		// 			"active_menu" => array("cnt_26_3_4"),
		// 		// 			"child" => array(),
		// 		// 		),
		// 		// 	),
		// 		// ),
		// 	),
		// ),
		// "cnt_30" => array( // Report tab
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "report_progress/",
		// 	"privilege_key" => "_report_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Reports",
		// 	"short_title" => "Reports",
		// 	"icon" => "icon-stats-growth",
		// 	"active_menu" => array("cnt_30", "cnt_30_1", "cnt_30_2", "cnt_30_3", "cnt_30_4"),
		// 	"childs" => array(
		// 		"cnt_30_1" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "report_progress/",
		// 			"privilege_key" => "_report_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "View Reports",
		// 			"short_title" => "Reports",
		// 			"active_menu" => array("cnt_30_1"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_30_2" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "report_progress/post/",
		// 			"privilege_key" => "_report_management_",
		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 			"full_title" => "Add Reports",
		// 			"short_title" => "Reports",
		// 			"active_menu" => array("cnt_30_2"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_30_3" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "report_progress/put/",
		// 			"privilege_key" => "_report_management_",
		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 			"full_title" => "Update Reports",
		// 			"short_title" => "Reports",
		// 			"active_menu" => array("cnt_30_3"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_30_4" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "report_progress/delete/",
		// 			"privilege_key" => "_report_management_",
		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 			"full_title" => "Delete Reports",
		// 			"short_title" => "Reports",
		// 			"active_menu" => array("cnt_30_4"),
		// 			"child" => array(),
		// 		),
		// 	),
		// ),

		// "cnt_27" => array( // Timesheet Management
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "timesheet/",
		// 	"privilege_key" => "_timesheet_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Timesheet",
		// 	"short_title" => "Timesheet",
		// 	"icon" => " icon-history",
		// 	"active_menu" => array("cnt_27", "cnt_27_1", "cnt_27_2", "cnt_27_3", "cnt_27_4"),
		// 	"childs" => array(
		// 		"cnt_27_1" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "timesheet/",
		// 			"privilege_key" => "_timesheet_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "View Timesheet",
		// 			"short_title" => "Timesheet",
		// 			"active_menu" => array("cnt_27_1"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_27_2" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "timesheet/post/",
		// 			"privilege_key" => "_timesheet_management_",
		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 			"full_title" => "Add Timesheet",
		// 			"short_title" => "Timesheet",
		// 			"active_menu" => array("cnt_27_2"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_27_3" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "timesheet/put/",
		// 			"privilege_key" => "_timesheet_management_",
		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 			"full_title" => "Update Timesheet",
		// 			"short_title" => "Timesheet",
		// 			"active_menu" => array("cnt_27_3"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_27_4" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "timesheet/delete/",
		// 			"privilege_key" => "_timesheet_management_",
		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 			"full_title" => "Delete Timesheet",
		// 			"short_title" => "Timesheet",
		// 			"active_menu" => array("cnt_27_4"),
		// 			"child" => array(),
		// 		),
		// 	),
		// ),

		"cnt_22" => array( // Time track - In Out Time ,Forgot card misspunch request
			"is_menu" => TRUE,
			"url" => base_url() . "in_out_time/",
			"privilege_key" => "_time_track_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Time Track",
			"short_title" => "Time Track",
			"icon" => "icon-alarm",
			"active_menu" => array("cnt_22", "cnt_22_1", "cnt_22_1_1", "cnt_22_1_2", "cnt_22_1_3", "cnt_22_1_4", "cnt_22_2", "cnt_22_2_1", "cnt_22_2_2", "cnt_22_2_3", "cnt_22_2_4", "cnt_22_3", "cnt_22_3_1", "cnt_22_3_2", "cnt_22_3_3", "cnt_22_3_4", "cnt_22_4", "cnt_22_4_1", "cnt_22_4_2", "cnt_22_4_3", "cnt_22_4_4"),
			"child" => array(
				"cnt_22_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "in_out_time/",
					"privilege_key" => "_in_out_time_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Time Track",
					"short_title" => "Time Track",
					"icon" => "",
					"active_menu" => array("cnt_22_1", "cnt_22_1_1", "cnt_22_1_2", "cnt_22_1_3", "cnt_22_1_4"),
					"childs" => array(
						"cnt_22_1_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "in_out_time/",
							"privilege_key" => "_in_out_time_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Time Track",
							"short_title" => "Time Track",
							"icon" => NULL,
							"active_menu" => array("cnt_22_1_1"),
							"child" => array(),
						),
						"cnt_22_1_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "in_out_time/post/",
							"privilege_key" => "_in_out_time_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Time Track",
							"short_title" => "Time Track",
							"active_menu" => array("cnt_22_1_2"),
							"child" => array(),
						),
						"cnt_22_1_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "in_out_time/put/",
							"privilege_key" => "_in_out_time_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Time Track",
							"short_title" => "Time Track",
							"active_menu" => array("cnt_22_1_3"),
							"child" => array(),
						),
						"cnt_22_1_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "in_out_time/delete/",
							"privilege_key" => "_in_out_time_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Time Track",
							"short_title" => "Time Track",
							"active_menu" => array("cnt_22_1_4"),
							"child" => array(),
						),
					),
				),
				"cnt_22_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "forgot_card_miss_punch/",
					"privilege_key" => "_forgot_cad_miss_punch_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Forgot Card / Mispunch",
					"short_title" => "Forgot Card / Mispunch",
					"icon" => "",
					"active_menu" => array("cnt_22_2", "cnt_22_2_1", "cnt_22_2_2", "cnt_22_2_3", "cnt_22_2_4"),
					"childs" => array(
						"cnt_22_2_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "forgot_card_miss_punch/",
							"privilege_key" => "_forgot_cad_miss_punch_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Forgot Card / Mispunch",
							"short_title" => "Forgot Card / Mispunch",
							"icon" => NULL,
							"active_menu" => array("cnt_22_2_1"),
							"child" => array(),
						),
						"cnt_22_2_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "forgot_card_miss_punch/",
							"privilege_key" => "_forgot_cad_miss_punch_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Forgot Card / Mispunch",
							"short_title" => "Forgot Card / Miss Mispunch",
							"child" => array(),
						),
						"cnt_22_2_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "forgot_card_miss_punch/",
							"privilege_key" => "_forgot_cad_miss_punch_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Forgot Card / Mispunch",
							"short_title" => "Forgot Card / Mispunch",
							"active_menu" => array("cnt_22_2_3"),
							"child" => array(),
						),
						"cnt_22_2_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "forgot_card_miss_punch/",
							"privilege_key" => "_forgot_cad_miss_punch_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Forgot Card / Mispunch",
							"short_title" => "Forgot Card / Mispunch",
							"active_menu" => array("cnt_22_2_4"),
							"child" => array(),
						),
					),
				),
				"cnt_22_3" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "timetrack_calender/",
					"privilege_key" => "_time_track_calender_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Hourly Report",
					"short_title" => "Hourly Report",
					"icon" => "",
					"active_menu" => array("cnt_22_3", "cnt_22_3_1", "cnt_22_3_2", "cnt_22_3_3", "cnt_22_3_4"),
					"childs" => array(
						"cnt_22_3_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "timetrack_calender/",
							"privilege_key" => "_time_track_calender_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Hourly Report",
							"short_title" => "Hourly Report",
							"icon" => NULL,
							"active_menu" => array("cnt_22_3_1"),
							"child" => array(),
						),
						"cnt_22_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "timetrack_calender/",
							"privilege_key" => "_time_track_calender_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Hourly Report",
							"short_title" => "Hourly Report",
							"active_menu" => array("cnt_22_3_2"),
							"child" => array(),
						),
						"cnt_22_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "timetrack_calender/",
							"privilege_key" => "_time_track_calender_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Hourly Report",
							"short_title" => "Hourly Report",
							"active_menu" => array("cnt_22_3_3"),
							"child" => array(),
						),
						"cnt_22_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "timetrack_calender/",
							"privilege_key" => "_time_track_calender_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Hourly Report",
							"short_title" => "Hourly Report",
							"active_menu" => array("cnt_22_3_4"),
							"child" => array(),
						),
					),
				),
				"cnt_22_4" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "approve_time_entries/",
					"privilege_key" => "_approve_time_track_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Approve Time Entries",
					"short_title" => "Approve Time Entries",
					"icon" => "",
					"active_menu" => array("cnt_22_4", "cnt_22_4_1", "cnt_22_4_2", "cnt_22_4_3", "cnt_22_4_4"),
					"childs" => array(
						"cnt_22_4_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "approve_time_entries/",
							"privilege_key" => "_approve_time_track_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Approve Time Entries",
							"short_title" => "Approve Time Entries",
							"icon" => NULL,
							"active_menu" => array("cnt_22_4_1"),
							"child" => array(),
						),
						"cnt_22_4_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "approve_time_entries/",
							"privilege_key" => "_approve_time_track_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Approve Time Entries",
							"short_title" => "Approve Time Entries",
							"active_menu" => array("cnt_22_4_2"),
							"child" => array(),
						),
						"cnt_22_4_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "approve_time_entries/",
							"privilege_key" => "_approve_time_track_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Approve Time Entries",
							"short_title" => "Approve Time Entries",
							"active_menu" => array("cnt_22_4_3"),
							"child" => array(),
						),
						"cnt_22_4_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "approve_time_entries/",
							"privilege_key" => "_approve_time_track_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Approve Time Entries",
							"short_title" => "Approve Time Entries",
							"active_menu" => array("cnt_22_4_4"),
							"child" => array(),
						),
					),
				),
			),
		),
		"cnt_15" => array( // leave tracker
			"is_menu" => TRUE,
			"url" => base_url() . "leave/leave_application/",
			"privilege_key" => "_leave_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "leave Tracker",
			"short_title" => "leave information",
			"icon" => "icon-sort-numeric-asc",
			"active_menu" => array("cnt_15", "cnt_15_1", "cnt_15_1_1", "cnt_15_1_2", "cnt_15_1_3", "cnt_15_1_4", "cnt_15_1_5", "cnt_15_2", "cnt_15_2_1", "cnt_15_2_2", "cnt_15_2_3", "cnt_15_2_4", "cnt_15_6", "cnt_15_6_1", "cnt_15_6_2", "cnt_15_6_3", "cnt_15_6_4", "cnt_15_3", "cnt_15_3_1", "cnt_15_3_2", "cnt_15_3_3", "cnt_15_3_4", "cnt_15_4", "cnt_15_4_1", "cnt_15_4_2", "cnt_15_4_3", "cnt_15_4_4", "cnt_15_5", "cnt_15_5_1", "cnt_15_5_2", "cnt_15_5_3", "cnt_15_5_4"),
			"child" => array(
				"cnt_15_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "leave/leave_application/",
					"privilege_key" => "_leave_application_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Leaves",
					"short_title" => "Leaves",
					"icon" => "",
					"active_menu" => array("cnt_15_1", "cnt_15_1_1", "cnt_15_1_2", "cnt_15_1_3", "cnt_15_1_4", "cnt_15_1_5"),
					"childs" => array(
						"cnt_15_1_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/leave_application/",
							"privilege_key" => "_leave_application_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Leaves",
							"short_title" => "Leaves",
							"icon" => NULL,
							"active_menu" => array("cnt_15_1_1"),
							"child" => array(),
						),
						"cnt_15_1_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/leave_application/post/",
							"privilege_key" => "_leave_application_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Leave Application",
							"short_title" => "Leave Application",
							"active_menu" => array("cnt_15_1_2"),
							"child" => array(),
						),
						"cnt_15_1_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "leave/leave_application/put/",
							"privilege_key" => "_leave_application_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Leave Application",
							"short_title" => "Leave Application",
							"active_menu" => array("cnt_15_1_3"),
							"child" => array(),
						),
						"cnt_15_1_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "leave/leave_application/delete/",
							"privilege_key" => "_leave_application_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Leave application",
							"short_title" => "Leave Application",
							"active_menu" => array("cnt_15_1_4"),
							"child" => array(),
						),
						"cnt_15_1_5" => array(
							"is_menu" => TRUE,
							"is_update" => FALSE,
							"url" => base_url() . "leave/leave_application/calendar/",
							"privilege_key" => "_leave_application_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Leave Calendar",
							"short_title" => "Leave Calendar",
							"active_menu" => array("cnt_15_1_5"),
							"child" => array(),
						),
					),
				),
				/* "cnt_15_2" => array(  //Leave Quarter
			 "is_menu" => TRUE,
			 "url" => base_url() . "leave/leave_quarter/",
			 "privilege_key" => "_leave_quarter_management_",
			 "privilege_require" => $CI->load->get_var("can_view"),
			 "full_title" => "Leave Quarter",
			 "short_title" => "Leave Quarter",
			 "icon" => "",
			 "active_menu" => array("cnt_15_2", "cnt_15_2_1", "cnt_15_2_2", "cnt_15_2_3", "cnt_15_2_4"),
			 "childs" => array(
			 "cnt_15_2_1" => array(
			 "is_menu" => TRUE,
			 "url" => base_url() . "leave/leave_quarter/",
			 "privilege_key" => "_leave_quarter_management_",
			 "privilege_require" => $CI->load->get_var("can_view"),
			 "full_title" => "Leave Quarter List",
			 "short_title" => "Leave Quarter",
			 "icon" => NULL,
			 "active_menu" => array("cnt_15_2_1"),
			 "child" => array(),
			 ),
			 "cnt_15_2_2" => array(
			 "is_menu" => TRUE,
			 "url" => base_url() . "leave/leave_quarter/post/",
			 "privilege_key" => "_leave_quarter_management_",
			 "privilege_require" => $CI->load->get_var("can_add"),
			 "full_title" => "Add Leave Quarter",
			 "short_title" => "Leave Quarter",
			 "active_menu" => array("cnt_15_2_2"),
			 "child" => array(),
			 ),
			 "cnt_15_2_3" => array(
			 "is_menu" => FALSE,
			 "is_update" => TRUE,
			 "url" => base_url() . "leave/leave_quarter/put/",
			 "privilege_key" => "_leave_quarter_management_",
			 "privilege_require" => $CI->load->get_var("can_update"),
			 "full_title" => "Update Leave Quarter",
			 "short_title" => "Leave Quarter",
			 "active_menu" => array("cnt_15_2_3"),
			 "child" => array(),
			 ),
			 "cnt_15_2_4" => array(
			 "is_menu" => FALSE,
			 "is_update" => FALSE,
			 "url" => base_url() . "administrative/leave_quarter/delete/",
			 "privilege_key" => "_leave_quarter_management_",
			 "privilege_require" => $CI->load->get_var("can_delete"),
			 "full_title" => "Delete Leave Quarter",
			 "short_title" => "Leave Quarter",
			 "active_menu" => array("cnt_15_2_4"),
			 "child" => array(),
			 ),
			 ),
			 ), */
				"cnt_15_6" => array( //leave page
					"is_menu" => TRUE,
					"url" => base_url() . "leave/leave_page/",
					"privilege_key" => "_leave_page_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Leave Balance",
					"short_title" => "Leaves",
					"icon" => "",
					"active_menu" => array("cnt_15_6", "cnt_15_6_1", "cnt_15_6_2", "cnt_15_6_3", "cnt_15_6_4"),
					"childs" => array(
						"cnt_15_6_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/leave_page/",
							"privilege_key" => "_leave_page_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Leave Balance",
							"short_title" => "Leaves",
							"icon" => NULL,
							"active_menu" => array("cnt_15_6_1"),
							"child" => array(),
						),
						"cnt_15_6_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/leave_quarter/post/",
							"privilege_key" => "_leave_page_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Leave Balance",
							"short_title" => "Leaves",
							"active_menu" => array("cnt_15_6_2"),
							"child" => array(),
						),
						"cnt_15_6_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "leave/leave_page/put/",
							"privilege_key" => "_leave_page_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Leave Balance",
							"short_title" => "Leaves",
							"active_menu" => array("cnt_15_6_3"),
							"child" => array(),
						),
						"cnt_15_6_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "administrative/leave_page/delete/",
							"privilege_key" => "_leave_page_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Leave Balance",
							"short_title" => "Leaves",
							"active_menu" => array("cnt_15_6_4"),
							"child" => array(),
						),
					),
				),
				"cnt_15_3" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "leave/holiday_management/",
					"privilege_key" => "_holiday_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Holiday",
					"short_title" => "Holiday",
					"icon" => "",
					"active_menu" => array("cnt_15_3", "cnt_15_3_1", "cnt_15_3_2", "cnt_15_3_3", "cnt_15_3_4"),
					"childs" => array(
						"cnt_15_3_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/holiday_management/",
							"privilege_key" => "_holiday_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Holiday List",
							"short_title" => "Holiday",
							"icon" => NULL,
							"active_menu" => array("cnt_15_3_1"),
							"child" => array(),
						),
						"cnt_15_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/holiday_management/post/",
							"privilege_key" => "_holiday_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add New Holiday",
							"short_title" => "Holiday",
							"active_menu" => array("cnt_15_3_2"),
							"child" => array(),
						),
						"cnt_15_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "leave/holiday_management/put/",
							"privilege_key" => "_holiday_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Holiday",
							"short_title" => "Holiday",
							"active_menu" => array("cnt_15_3_3"),
							"child" => array(),
						),
						"cnt_15_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "leave/holiday_management/delete/",
							"privilege_key" => "_holiday_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Holiday",
							"short_title" => "Holiday",
							"active_menu" => array("cnt_15_3_4"),
							"child" => array(),
						),
					),
				),
				"cnt_15_4" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "leave/leave_list/",
					"privilege_key" => "_leave_list_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Leave list",
					"short_title" => "Leave list",
					"icon" => "",
					"active_menu" => array("cnt_15_4", "cnt_15_4_1", "cnt_15_4_2", "cnt_15_4_3", "cnt_15_4_4"),
					"childs" => array(
						"cnt_15_4_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/leave_list/",
							"privilege_key" => "_leave_list_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Leave List",
							"short_title" => "Leave List",
							"icon" => NULL,
							"active_menu" => array("cnt_15_4_1"),
							"child" => array(),
						),
						"cnt_15_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/leave_list/post/",
							"privilege_key" => "_leave_list_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Leave List",
							"short_title" => "Leave List",
							"active_menu" => array("cnt_15_4_2"),
							"child" => array(),
						),
						"cnt_15_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "leave/leave_list/put/",
							"privilege_key" => "_leave_list_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Leave List",
							"short_title" => "Leave List",
							"active_menu" => array("cnt_15_4_3"),
							"child" => array(),
						),
						"cnt_15_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "leave/leave_list/delete/",
							"privilege_key" => "_leave_list_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Leave List",
							"short_title" => "Leave List",
							"active_menu" => array("cnt_15_4_4"),
							"child" => array(),
						),
					),
				),
				"cnt_15_5" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "leave/working_day/",
					"privilege_key" => "_working_day_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Working Days",
					"short_title" => "Working Day",
					"icon" => "",
					"active_menu" => array("cnt_15_5", "cnt_15_5_1", "cnt_15_5_2", "cnt_15_5_3", "cnt_15_5_4"),
					"childs" => array(
						"cnt_15_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/working_day/",
							"privilege_key" => "_working_day_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Working Days",
							"short_title" => "Working Day",
							"icon" => NULL,
							"active_menu" => array("cnt_15_5_1"),
							"child" => array(),
						),
						"cnt_15_5_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "leave/working_day/post/",
							"privilege_key" => "_working_day_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add New Working Day",
							"short_title" => "Working Day",
							"active_menu" => array("cnt_15_5_2"),
							"child" => array(),
						),
						"cnt_15_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "leave/working_day/put/",
							"privilege_key" => "_working_day_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Working Day",
							"short_title" => "Working Day",
							"active_menu" => array("cnt_15_5_3"),
							"child" => array(),
						),
						"cnt_15_5_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "leave/working_day/delete/",
							"privilege_key" => "_working_day_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Working Day",
							"short_title" => "Working Day",
							"active_menu" => array("cnt_15_5_4"),
							"child" => array(),
						),
					),
				),
			),
		),
		"cnt_28" => array( //Skill management
			"is_menu" => TRUE,
			"url" => base_url() . "skill/",
			"privilege_key" => "_skill_matrix_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Skill Matrix",
			"short_title" => "Skill",
			"icon" => "icon-embed2",
			"assets_key" => "cnt_28",
			"active_menu" => array("cnt_28", "cnt_28_1", "cnt_28_2", "cnt_28_3", "cnt_28_4"),
			"childs" => array(
				"cnt_28_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "skill/",
					"privilege_key" => "_skill_matrix_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Skill Matrix",
					"short_title" => "Skill",
					"active_menu" => array("cnt_28_1"),
					"child" => array(),
				),
				"cnt_25_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "skill/",
					"privilege_key" => "_skill_matrix_management_",
					"privilege_require" => $CI->load->get_var("can_add"),
					"full_title" => "Skill Matrix",
					"short_title" => "Skill",
					"active_menu" => array("cnt_28_2"),
					"child" => array(),
				),
				"cnt_25_3" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "skill/",
					"privilege_key" => "_skill_matrix_management_",
					"privilege_require" => $CI->load->get_var("can_update"),
					"full_title" => "Skill Matrix",
					"short_title" => "Skill",
					"active_menu" => array("cnt_28_3"),
					"child" => array(),
				),
				"cnt_25_4" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "skill/",
					"privilege_key" => "_skill_matrix_management_",
					"privilege_require" => $CI->load->get_var("can_delete"),
					"full_title" => "Skill Matrix",
					"short_title" => "Skill",
					"active_menu" => array("cnt_28_4"),
					"child" => array(),
				),
			),
		),
		"cnt_16" => array( // payroll - salary
			"is_menu" => TRUE,
			"url" => base_url() . "salary/",
			"privilege_key" => "_salary_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Payroll",
			"short_title" => "Payroll",
			"icon" => "icon-cash2",
			"active_menu" => array("cnt_16", "cnt_16_1", "cnt_16_1_1", "cnt_16_1_2", "cnt_16_1_3", "cnt_16_1_4", "cnt_16_7_1", "cnt_16_7_2", "cnt_16_7_3", "cnt_16_2", "cnt_16_2_1", "cnt_16_2_2", "cnt_16_2_3", "cnt_16_2_4", "cnt_16_3", "cnt_16_3_1", "cnt_16_3_2", "cnt_16_3_3", "cnt_16_3_4", "cnt_16_4", "cnt_16_4_1", "cnt_16_4_2", "cnt_16_4_3", "cnt_16_4_4", "cnt_16_5", "cnt_16_5_1", "cnt_16_5_2", "cnt_16_5_3", "cnt_16_5_4", "cnt_16_6", "cnt_16_6_1", "cnt_16_6_2", "cnt_16_6_3", "cnt_16_6_4", "cnt_16_7", "cnt_16_8", "cnt_16_8_1", "cnt_16_8_2", "cnt_16_8_3"),
			"child" => array(
				"cnt_16_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/create/",
					"privilege_key" => "_salary_creation_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "salary creation",
					"short_title" => "salary information",
					"icon" => "",
					"active_menu" => array("cnt_16_1", "cnt_16_1_1", "cnt_16_1_2", "cnt_16_1_3", "cnt_16_1_4"),
					"childs" => array(
						"cnt_16_1_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/create/",
							"privilege_key" => "_salary_creation_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "view created salary",
							"short_title" => "created salary",
							"icon" => NULL,
							"active_menu" => array("cnt_16_1_1"),
							"child" => array(),
						),
						"cnt_16_1_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/create/create_salary/",
							"privilege_key" => "_salary_creation_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "create salary",
							"short_title" => "salary information",
							"active_menu" => array("cnt_16_1_2"),
							"child" => array(),
						),
						"cnt_16_1_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/create/put/",
							"privilege_key" => "_salary_creation_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update salary information",
							"short_title" => "salary information",
							"active_menu" => array("cnt_16_1_3"),
							"child" => array(),
						),
					),
				),
				"cnt_16_7" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/salary_filter/",
					"privilege_key" => "_salary_view_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Pay Slip",
					"short_title" => "Pay Slip",
					"icon" => "",
					"active_menu" => array("cnt_16_7", "cnt_16_7_1", "cnt_16_7_2", "cnt_16_7_3"),
					"childs" => array(
						"cnt_16_7_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/salary_filter/",
							"privilege_key" => "_salary_view_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "view created salary",
							"short_title" => "created salary",
							"icon" => NULL,
							"active_menu" => array("cnt_16_7_1"),
							"child" => array(),
						),
						"cnt_16_7_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/salary_filter/",
							"privilege_key" => "_salary_view_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "create salary",
							"short_title" => "salary information",
							"active_menu" => array("cnt_16_7_2"),
							"child" => array(),
						),
						"cnt_16_7_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/salary_filter/",
							"privilege_key" => "_salary_view_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update salary information",
							"short_title" => "salary information",
							"active_menu" => array("cnt_16_7_3"),
							"child" => array(),
						),
					),
				),
				"cnt_16_8" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/salary_release/",
					"privilege_key" => "_salary_release_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Salary Release",
					"short_title" => "Salary Release",
					"icon" => "",
					"active_menu" => array("cnt_16_8", "cnt_16_8_1", "cnt_16_8_2", "cnt_16_8_3"),
					"childs" => array(
						"cnt_16_8_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/salary_release/",
							"privilege_key" => "_salary_view_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "view holded salary",
							"short_title" => "Release salary",
							"icon" => NULL,
							"active_menu" => array("cnt_16_8_1"),
							"child" => array(),
						),
						"cnt_16_8_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/salary_release/",
							"privilege_key" => "_salary_view_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add holded salary",
							"short_title" => "Release salary",
							"active_menu" => array("cnt_16_8_2"),
							"child" => array(),
						),
						"cnt_16_8_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/salary_release/",
							"privilege_key" => "_salary_view_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update holded salary",
							"short_title" => "Release salary",
							"active_menu" => array("cnt_16_8_3"),
							"child" => array(),
						),
					),
				),
				"cnt_16_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/performance_appraisal/",
					"privilege_key" => "_performance_appraisal_management",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "performance appraisal",
					"short_title" => "performance appraisal",
					"icon" => "",
					"active_menu" => array("cnt_16_2", "cnt_16_2_1", "cnt_16_2_2", "cnt_16_2_3", "cnt_16_2_4"),
					"childs" => array(
						"cnt_16_2_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/performance_appraisal/",
							"privilege_key" => "_performance_appraisal_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "performance appraisal list",
							"short_title" => "performance appraisal information",
							"icon" => NULL,
							"active_menu" => array("cnt_16_2_1"),
							"child" => array(),
						),
						"cnt_16_2_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/performance_appraisal/post/",
							"privilege_key" => "_performance_appraisal_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add performance appraisal",
							"short_title" => "performance appraisal information",
							"active_menu" => array("cnt_16_2_2"),
							"child" => array(),
						),
						"cnt_16_2_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/performance_appraisal/put/",
							"privilege_key" => "_performance_appraisal_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "update performance appraisal",
							"short_title" => "performance appraisal information",
							"active_menu" => array("cnt_16_2_3"),
							"child" => array(),
						),
						"cnt_16_2_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "salary/performance_appraisal/delete/",
							"privilege_key" => "_performance_appraisal_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "delete performance appraisal",
							"short_title" => "performance appraisal information",
							"active_menu" => array("cnt_16_2_4"),
							"child" => array(),
						),
					),
				),
				"cnt_16_3" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/performance_allowance/",
					"privilege_key" => "_performance_allowance_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Performance Bonus",
					"short_title" => "Performance Bonus",
					"icon" => "",
					"active_menu" => array("cnt_16_3", "cnt_16_3_1", "cnt_16_3_2", "cnt_16_3_3", "cnt_16_3_4"),
					"childs" => array(
						"cnt_16_3_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/performance_allowance/",
							"privilege_key" => "_performance_allowance_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Performance Bonus",
							"short_title" => "Performance Bonus",
							"icon" => NULL,
							"active_menu" => array("cnt_16_3_1"),
							"child" => array(),
						),
						"cnt_16_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/performance_allowance/post/",
							"privilege_key" => "_performance_allowance_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add performance Bonus",
							"short_title" => "performance Bonus",
							"active_menu" => array("cnt_16_3_2"),
							"child" => array(),
						),
						"cnt_16_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/performance_allowance/put/",
							"privilege_key" => "_performance_allowance_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "update performance Bonus",
							"short_title" => "performance Bonus",
							"active_menu" => array("cnt_16_3_3"),
							"child" => array(),
						),
						"cnt_16_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "salary/performance_allowance/delete/",
							"privilege_key" => "_performance_allowance_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "delete performance Bonus",
							"short_title" => "performance Bonus",
							"active_menu" => array("cnt_16_3_4"),
							"child" => array(),
						),
					),
				),
				"cnt_16_4" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/classes/",
					"privilege_key" => "_salary_classes_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Salary classes",
					"short_title" => "Salary classes",
					"icon" => "",
					"active_menu" => array("cnt_16_4", "cnt_16_4_1", "cnt_16_4_2", "cnt_16_4_3", "cnt_16_4_4"),
					"childs" => array(
						"cnt_16_4_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/classes/",
							"privilege_key" => "_salary_classes_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Salary class list",
							"short_title" => "Salary class information",
							"icon" => NULL,
							"active_menu" => array("cnt_16_4_1"),
							"child" => array(),
						),
						"cnt_16_4_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/classes/post/",
							"privilege_key" => "_salary_classes_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add salary class",
							"short_title" => "Salary class information",
							"active_menu" => array("cnt_16_4_2"),
							"child" => array(),
						),
						"cnt_16_4_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/classes/put/",
							"privilege_key" => "_salary_classes_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update salary class",
							"short_title" => "Salary class information",
							"active_menu" => array("cnt_16_4_3"),
							"child" => array(),
						),
						"cnt_16_4_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "salary/classes/delete/",
							"privilege_key" => "_salary_classes_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "delete salary class",
							"short_title" => "Salary class information",
							"active_menu" => array("cnt_16_4_4"),
							"child" => array(),
						),
					),
				),
				"cnt_16_5" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "salary/deduction_credit/",
					"privilege_key" => "_deduction_credit_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Performance Allowance Management",
					"short_title" => "Performance Allowance Management",
					"icon" => "",
					"active_menu" => array("cnt_16_5", "cnt_16_5_1", "cnt_16_5_2", "cnt_16_5_3", "cnt_16_5_4"),
					"childs" => array(
						"cnt_16_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/deduction_credit/deduction_credit",
							"privilege_key" => "_deduction_credit_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Performance Allowance",
							"short_title" => "Performance Allowance",
							"icon" => NULL,
							"active_menu" => array("cnt_16_3_1"),
							"child" => array(),
						),
						"cnt_16_5_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "salary/deduction_credit/post/",
							"privilege_key" => "_deduction_credit_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Performance Allowance",
							"short_title" => "Performance Allowance",
							"active_menu" => array("cnt_16_3_2"),
							"child" => array(),
						),
						"cnt_16_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "salary/deduction_credit/put/",
							"privilege_key" => "_deduction_credit_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Performance Allowance",
							"short_title" => "Performance Allowance",
							"active_menu" => array("cnt_16_3_3"),
							"child" => array(),
						),
						"cnt_16_5_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "salary/deduction_credit/delete/",
							"privilege_key" => "_deduction_credit_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Performance Allowance",
							"short_title" => "Performance Allowance",
							"active_menu" => array("cnt_16_3_4"),
							"child" => array(),
						),
					),
				),
				// "cnt_16_6" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "administrative/tds/",
				// 	"privilege_key" => "_administrative_tds_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "TDS Financial Year",
				// 	"short_title" => "tds information",
				// 	"icon" => "",
				// 	//"icon" => "fa fa-bar-chart-o",
				// 	"active_menu" => array("cnt_16_6", "cnt_16_6_1", "cnt_16_6_2", "cnt_16_6_3", "cnt_16_6_4"),
				// 	"childs" => array(
				// 		"cnt_16_6_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "administrative/tds/",
				// 			"privilege_key" => "_administrative_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "View TDS Financial Year",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_16_6_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_16_6_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "administrative/tds/post/",
				// 			"privilege_key" => "_administrative_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add TDS Financial Year",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_16_6_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_16_6_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "administrative/tds/put/",
				// 			"privilege_key" => "_administrative_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update TDS Financial Year",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_16_6_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_16_6_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "administrative/tds/delete/",
				// 			"privilege_key" => "_administrative_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Update TDS Financial Year",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_16_6_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
				// "cnt_16_9" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "administrative/Excel_payment_sheet/",
				// 	"privilege_key" => "_payment_sheet_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "Generate Payment Sheet",
				// 	"short_title" => "Payment Excel Sheet",
				// 	"icon" => "",
				// 	//"icon" => "fa fa-bar-chart-o",
				// 	"active_menu" => array("cnt_16_9", "cnt_16_9_1", "cnt_16_9_2", "cnt_16_9_3", "cnt_16_9_4"),
				// 	"childs" => array(
				// 		"cnt_16_9_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "administrative/Excel_payment_sheet/",
				// 			"privilege_key" => "_payment_sheet_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "View Payment Excel Sheet",
				// 			"short_title" => "Payment Excel Sheet",
				// 			"active_menu" => array("cnt_16_9_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_16_9_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "administrative/Excel_payment_sheet/post/",
				// 			"privilege_key" => "_payment_sheet_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add Payment Excel Sheet",
				// 			"short_title" => "Payment Excel Sheet",
				// 			"active_menu" => array("cnt_16_9_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_16_9_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "administrative/Excel_payment_sheet/put/",
				// 			"privilege_key" => "_payment_sheet_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update Payment Excel Sheet",
				// 			"short_title" => "Payment Excel Sheet",
				// 			"active_menu" => array("cnt_16_9_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_16_9_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "administrative/Excel_payment_sheet/delete/",
				// 			"privilege_key" => "_payment_sheet_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Delete Payment Excel Sheet",
				// 			"short_title" => "Payment Excel Sheet",
				// 			"active_menu" => array("cnt_16_9_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
				"cnt_16_10" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "administrative/Generate_tds/",
					"privilege_key" => "_generate_tds_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Federal Tax",
					"short_title" => "Federal Tax",
					"icon" => "",
					"active_menu" => array("cnt_16_10", "cnt_16_10_1"),
					"childs" => array(
						"cnt_16_10_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/Generate_tds/",
							"privilege_key" => "_generate_tds_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Federal Tax",
							"short_title" => "Federal Tax",
							"active_menu" => array("cnt_16_10_1"),
							"child" => array(),
						),
						"cnt_16_10_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/Generate_tds/post/",
							"privilege_key" => "_generate_tds_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add TDS",
							"short_title" => "Federal Tax",
							"active_menu" => array("cnt_16_10_2"),
							"child" => array(),
						),
						"cnt_16_10_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/Generate_tds/put/",
							"privilege_key" => "_generate_tds_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update TDS",
							"short_title" => "Federal Tax",
							"active_menu" => array("cnt_16_10_3"),
							"child" => array(),
						),
						"cnt_16_10_4" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/Generate_tds/delete/",
							"privilege_key" => "_generate_tds_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete TDS",
							"short_title" => "Federal Tax",
							"active_menu" => array("cnt_16_10_4"),
							"child" => array(),
						),

					),
				)
			),
		),
		"cnt_12" => array( // admin setting - administrative
			"is_menu" => TRUE,
			"url" => base_url() . "administrative/",
			"privilege_key" => "_administrative_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Admin Setting",
			"short_title" => "Admin Setting",
			"icon" => " icon-cog52",
			"active_menu" => array("cnt_12", "cnt_12_1", "cnt_12_1_1", "cnt_12_1_2", "cnt_12_1_3", "cnt_12_2", "cnt_12_2_1", "cnt_12_2_2", "cnt_12_2_3", "cnt_12_2_4", "cnt_12_3", "cnt_12_3_1", "cnt_12_3_2", "cnt_12_3_3", "cnt_12_3_4", "cnt_12_4", "cnt_12_4_1", "cnt_12_4_2", "cnt_12_1_3", "cnt_12_4_3", "cnt_12_5", "cnt_12_5_1", "cnt_12_5_3", "cnt_12_6", "cnt_12_6_1", "cnt_12_6_2", "cnt_12_6_3", "cnt_12_6_4", "cnt_12_7", "cnt_12_7_1", "cnt_12_7_2", "cnt_12_7_3", "cnt_12_7_4", "cnt_12_8", "cnt_12_8_1", "cnt_12_8_2", "cnt_12_8_3", "cnt_12_8_4", "cnt_12_9", "cnt_12_9_1", "cnt_12_9_2", "cnt_12_9_3", "cnt_12_9_4", "cnt_12_9_5", "cnt_12_9_5_1", "cnt_12_9_5_2", "cnt_12_9_5_3", "cnt_12_9_5_4", "cnt_12_9_6", "cnt_12_9_6_1", "cnt_12_9_6_2", "cnt_12_9_6_3", "cnt_12_9_6_4"),
			"child" => array(
				"cnt_12_7" => array( // group - role
					"is_menu" => TRUE,
					"url" => base_url() . "group/",
					"privilege_key" => "key_group_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Roles",
					"short_title" => "Role",
					//"icon" => "fa fa-universal-access",
					"icon" => "",
					"active_menu" => array("cnt_12_7", "cnt_12_7_1", "cnt_12_7_2", "cnt_12_7_3", "cnt_12_7_4"),
					"childs" => array(
						"cnt_12_7_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "group/",
							"privilege_key" => "key_group_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Role list",
							"short_title" => "Role information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_7_1"),
							"child" => array(),
						),
						"cnt_12_7_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "group/post/",
							"privilege_key" => "key_group_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add Role",
							"short_title" => "Role information",
							"active_menu" => array("cnt_12_7_2"),
							"child" => array(),
						),
						"cnt_12_7_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "group/put/",
							"privilege_key" => "key_group_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "update Role",
							"short_title" => "Role information",
							"active_menu" => array("cnt_12_7_3"),
							"child" => array(),
						),
						"cnt_12_7_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "group/delete/",
							"privilege_key" => "key_group_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "delete Role",
							"short_title" => "Role information",
							"active_menu" => array("cnt_12_7_4"),
							"child" => array(),
						),
					),
				),
				"cnt_12_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "administrative/assets/",
					"privilege_key" => "_administrative_assets_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "assets",
					"short_title" => "assets",
					"icon" => "",
					//"icon" => "fa fa-plug",
					"active_menu" => array("cnt_12_2", "cnt_12_2_1", "cnt_12_2_2", "cnt_12_2_3", "cnt_12_2_4"),
					"childs" => array(
						"cnt_12_2_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/assets/",
							"privilege_key" => "_administrative_assets_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "view assets",
							"short_title" => "assets information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_2_1"),
							"child" => array(),
						),
						"cnt_12_2_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/assets/post/",
							"privilege_key" => "_administrative_assets_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add asset",
							"short_title" => "assets",
							"icon" => NULL,
							"active_menu" => array("cnt_12_2_2"),
							"child" => array(),
						),
						"cnt_12_2_3" => array(
							"is_menu" => FALSE,
							"url" => base_url() . "administrative/assets/attribute/",
							"privilege_key" => "_administrative_assets_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Assets attribute",
							"short_title" => "attribute information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_2_3"),
							"child" => array(),
						),
						"cnt_12_2_4" => array(
							"is_menu" => FALSE,
							"url" => base_url() . "administrative/assets/attribute/",
							"privilege_key" => "_administrative_assets_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Assets attribute",
							"short_title" => "attribute information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_2_4"),
							"child" => array(),
						),
					),
				),
				// "cnt_12_3" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "administrative/email_temp/",
				// 	"privilege_key" => "_email_template_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "email template",
				// 	"short_title" => "email template",
				// 	//"icon" => "fa fa-file-code-o",
				// 	"icon" => "",
				// 	"active_menu" => array("cnt_12_3", "cnt_12_3_1", "cnt_12_3_2", "cnt_12_3_3"),
				// 	"childs" => array(
				// 		"cnt_12_3_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "administrative/email_temp/",
				// 			"privilege_key" => "_email_template_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "email template",
				// 			"short_title" => "email template",
				// 			"icon" => NULL,
				// 			"active_menu" => array("cnt_12_3_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_12_3_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "administrative/email_temp/post/",
				// 			"privilege_key" => "_email_template_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "add email template",
				// 			"short_title" => "email template information",
				// 			"active_menu" => array("cnt_12_3_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_12_3_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "administrative/email_temp/put/",
				// 			"privilege_key" => "_email_template_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update email template",
				// 			"short_title" => "email template information",
				// 			"active_menu" => array("cnt_12_3_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_12_3_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "administrative/email_temp/delete/",
				// 			"privilege_key" => "_email_template_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Update email template",
				// 			"short_title" => "email template information",
				// 			"active_menu" => array("cnt_12_3_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
				"cnt_12_4" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "administrative/letter_template/",
					"privilege_key" => "_letter_template_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "letter template",
					"short_title" => "letter template",
					"icon" => "",
					//"icon" => "fa fa-file-word-o",
					"assets_key" => "cnt_12_4",
					"active_menu" => array("cnt_12_4", "cnt_12_4_1", "cnt_12_4_2", "cnt_12_4_3", "cnt_12_4_4"),
					"childs" => array(
						"cnt_12_4_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/letter_template/",
							"privilege_key" => "_letter_template_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "letter template",
							"short_title" => "letter template information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_4_1"),
							"child" => array(),
						),
						"cnt_12_4_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/letter_template/post/",
							"privilege_key" => "_letter_template_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add new letter template",
							"short_title" => "letter template information",
							"active_menu" => array("cnt_12_4_2"),
							"child" => array(),
						),
						"cnt_12_4_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/letter_template/put/",
							"privilege_key" => "_letter_template_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update letter template",
							"short_title" => "letter template information",
							"active_menu" => array("cnt_12_4_3"),
							"child" => array(),
						),
						"cnt_12_4_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "administrative/letter_template/delete/",
							"privilege_key" => "_letter_template_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Update letter template",
							"short_title" => "letter template information",
							"active_menu" => array("cnt_12_4_4"),
							"child" => array(),
						),
					),
				),
				"cnt_12_9" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "administrative/letter_type/",
					"privilege_key" => "_letter_setting_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Letter Settings",
					"short_title" => "Letter Settings",
					"icon" => "",
					"assets_key" => "cnt_12_9",
					"active_menu" => array("cnt_12_9", "cnt_12_9_1", "cnt_12_9_2", "cnt_12_9_3", "cnt_12_9_4", "cnt_12_9_5", "cnt_12_9_5_1", "cnt_12_9_5_2", "cnt_12_9_5_3", "cnt_12_9_5_4", "cnt_12_9_6", "cnt_12_9_6_1", "cnt_12_9_6_2", "cnt_12_9_6_3", "cnt_12_9_6_4"),
					"childs" => array(
						"cnt_12_9_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/letter_type/",
							"privilege_key" => "_letter_setting_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "letter template",
							"short_title" => "letter template information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_9_1"),
							"child" => array(),
						),
						"cnt_12_9_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/letter_type/post/",
							"privilege_key" => "_letter_setting_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add new letter template",
							"short_title" => "letter template information",
							"active_menu" => array("cnt_12_9_2"),
							"child" => array(),
						),
						"cnt_12_9_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/letter_type/put/",
							"privilege_key" => "_letter_setting_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update letter template",
							"short_title" => "letter template information",
							"active_menu" => array("cnt_12_9_3"),
							"child" => array(),
						),
						"cnt_12_9_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "administrative/letter_type/delete/",
							"privilege_key" => "_letter_setting_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Update letter template",
							"short_title" => "letter template information",
							"active_menu" => array("cnt_12_9_4"),
							"child" => array(),
						),
						"cnt_12_9_5" => array(
							"is_menu" => FALSE,
							"url" => base_url() . "administrative/letter_type/",
							"privilege_key" => "_letter_type_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Letter type",
							"short_title" => "Letter type",
							"active_menu" => array("cnt_12_9_5", "cnt_12_9_5_1", "cnt_12_9_5_2", "cnt_12_9_5_3", "cnt_12_9_5_4"),
							"childs" => array(
								"cnt_12_9_5_1" => array(
									"is_menu" => TRUE,
									"url" => base_url() . "administrative/letter_type/",
									"privilege_key" => "_letter_type_management_",
									"privilege_require" => $CI->load->get_var("can_view"),
									"full_title" => "Letter type",
									"short_title" => "Letter type",
									"icon" => NULL,
									"active_menu" => array("cnt_12_9_5_1"),
									"child" => array(),
								),
								"cnt_12_9_5_2" => array(
									"is_menu" => TRUE,
									"url" => base_url() . "administrative/letter_type/post/",
									"privilege_key" => "_letter_type_management_",
									"privilege_require" => $CI->load->get_var("can_add"),
									"full_title" => "Add letter type",
									"short_title" => "Letter type",
									"active_menu" => array("cnt_12_9_5_2"),
									"child" => array(),
								),
								"cnt_12_9_5_3" => array(
									"is_menu" => FALSE,
									"is_update" => TRUE,
									"url" => base_url() . "administrative/letter_type/put/",
									"privilege_key" => "_letter_type_management_",
									"privilege_require" => $CI->load->get_var("can_update"),
									"full_title" => "Update letter type",
									"short_title" => "Letter Type",
									"active_menu" => array("cnt_12_9_5_3"),
									"child" => array(),
								),
								"cnt_12_9_5_4" => array(
									"is_menu" => FALSE,
									"is_update" => FALSE,
									"url" => base_url() . "administrative/letter_type/delete/",
									"privilege_key" => "_letter_type_management_",
									"privilege_require" => $CI->load->get_var("can_delete"),
									"full_title" => "Delete letter type",
									"short_title" => "Letter Type",
									"active_menu" => array("cnt_12_9_5_4"),
									"child" => array(),
								),
							),
						),
						"cnt_12_9_6" => array(
							"is_menu" => FALSE,
							"url" => base_url() . "administrative/letter_temp/",
							"privilege_key" => "_letter_temp_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Letter template",
							"short_title" => "Letter template",
							"active_menu" => array("cnt_12_9_6", "cnt_12_9_6_1", "cnt_12_9_6_2", "cnt_12_9_6_3", "cnt_12_9_6_4"),
							"childs" => array(
								"cnt_12_9_6_1" => array(
									"is_menu" => TRUE,
									"url" => base_url() . "administrative/letter_temp/",
									"privilege_key" => "_letter_temp_management_",
									"privilege_require" => $CI->load->get_var("can_view"),
									"full_title" => "Letter template",
									"short_title" => "Letter template",
									"icon" => NULL,
									"active_menu" => array("cnt_12_9_6_1"),
									"child" => array(),
								),
								"cnt_12_9_6_2" => array(
									"is_menu" => TRUE,
									"url" => base_url() . "administrative/letter_temp/post/",
									"privilege_key" => "_letter_temp_management_",
									"privilege_require" => $CI->load->get_var("can_add"),
									"full_title" => "Add letter template",
									"short_title" => "Letter template",
									"active_menu" => array("cnt_12_9_6_2"),
									"child" => array(),
								),
								"cnt_12_9_6_3" => array(
									"is_menu" => FALSE,
									"is_update" => TRUE,
									"url" => base_url() . "administrative/letter_temp/put/",
									"privilege_key" => "_letter_temp_management_",
									"privilege_require" => $CI->load->get_var("can_update"),
									"full_title" => "Update letter template",
									"short_title" => "Letter template",
									"active_menu" => array("cnt_12_9_6_3"),
									"child" => array(),
								),
								"cnt_12_9_6_4" => array(
									"is_menu" => FALSE,
									"is_update" => FALSE,
									"url" => base_url() . "administrative/letter_temp/delete/",
									"privilege_key" => "_letter_temp_management_",
									"privilege_require" => $CI->load->get_var("can_delete"),
									"full_title" => "Delete letter template",
									"short_title" => "Letter template",
									"active_menu" => array("cnt_12_9_6_4"),
									"child" => array(),
								),
							),
						),
					),
				),
				"cnt_12_5" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "administrative/preference/",
					"privilege_key" => "_preference_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "preference",
					"short_title" => "preference",
					//"icon" => "fa fa-file-word-o",
					"icon" => "",
					"active_menu" => array("cnt_12_5", "cnt_12_5_1", "cnt_12_5_3"),
					"childs" => array(
						"cnt_12_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/preference/",
							"privilege_key" => "_preference_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "preference",
							"short_title" => "preference",
							"icon" => NULL,
							"active_menu" => array("cnt_12_5_1"),
							"child" => array(),
						),
						"cnt_12_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/preference",
							"privilege_key" => "_preference_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "preference",
							"short_title" => "preference",
							"active_menu" => array("cnt_12_5_3"),
							"child" => array(),
						),
					),
				),
				"cnt_12_6" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "privilege/",
					"privilege_key" => "key_privilege_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "privilege",
					"short_title" => "privilege",
					//"icon" => "fa fa-universal-access",
					"icon" => "",
					"active_menu" => array("cnt_12_6", "cnt_12_6_1", "cnt_12_6_2", "cnt_12_6_3", "cnt_12_6_4"),
					"childs" => array(
						"cnt_12_6_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "privilege/",
							"privilege_key" => "key_privilege_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "privilege list",
							"short_title" => "privilege information",
							"icon" => NULL,
							"active_menu" => array("cnt_12_6_1"),
							"child" => array(),
						),
						"cnt_12_6_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "privilege/post/",
							"privilege_key" => "key_privilege_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add privilege",
							"short_title" => "privilege information",
							"active_menu" => array("cnt_12_6_2"),
							"child" => array(),
						),
						"cnt_12_6_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "privilege/put/",
							"privilege_key" => "key_privilege_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "update privilege",
							"short_title" => "privilege information",
							"active_menu" => array("cnt_12_6_3"),
							"child" => array(),
						),
						"cnt_12_6_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "privilege/delete/",
							"privilege_key" => "key_privilege_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "delete privilege",
							"short_title" => "privilege information",
							"active_menu" => array("cnt_12_6_4"),
							"child" => array(),
						),
					),
				),
				"cnt_12_8" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "administrative/email_type/",
					"privilege_key" => "_email_type_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "email type",
					"short_title" => "email type",
					//"icon" => "fa fa-file-code-o",
					"icon" => "",
					"active_menu" => array("cnt_12_8", "cnt_12_8_1", "cnt_12_8_2", "cnt_12_8_3", "cnt_12_8_4"),
					"childs" => array(
						"cnt_12_8_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/email_type/",
							"privilege_key" => "_email_type_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "email type",
							"short_title" => "email type",
							"icon" => NULL,
							"active_menu" => array("cnt_12_8_1"),
							"child" => array(),
						),
						"cnt_12_8_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "administrative/email_type/post/",
							"privilege_key" => "_email_type_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add email type",
							"short_title" => "email type information",
							"active_menu" => array("cnt_12_8_2"),
							"child" => array(),
						),
						"cnt_12_8_3" => array(
							"is_menu" => TRUE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/email_type/put/",
							"privilege_key" => "_email_type_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update email type",
							"short_title" => "email type information",
							"active_menu" => array("cnt_12_8_3"),
							"child" => array(),
						),
						"cnt_12_8_4" => array(
							"is_menu" => TRUE,
							"is_update" => TRUE,
							"url" => base_url() . "administrative/email_type/delete/",
							"privilege_key" => "_email_type_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Update email type",
							"short_title" => "email type information",
							"active_menu" => array("cnt_12_8_4"),
							"child" => array(),
						),
					),
				),
			),
		),
		"cnt_11" => array( // master
			"is_menu" => TRUE,
			"url" => base_url() . "master/",
			"privilege_key" => "_master_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Masters",
			"short_title" => "masters",
			"icon" => "icon-cogs",
			"active_menu" => array("cnt_11", "cnt_11_1", "cnt_11_1_1", "cnt_11_1_2", "cnt_11_1_3", "cnt_11_1_4", "cnt_11_2", "cnt_11_2_1", "cnt_11_2_2", "cnt_11_2_3", "cnt_11_2_4", "cnt_11_3", "cnt_11_3_1", "cnt_11_3_2", "cnt_11_3_3", "cnt_11_3_4", "cnt_11_4", "cnt_11_4_1", "cnt_11_4_2", "cnt_11_4_3", "cnt_11_4_4", "cnt_11_5", "cnt_11_5_1", "cnt_11_5_2", "cnt_11_5_3", "cnt_11_5_4", "cnt_11_6", "cnt_11_6_1", "cnt_11_6_2", "cnt_11_6_3", "cnt_11_6_4", "cnt_11_8", "cnt_11_8_1", "cnt_11_8_2", "cnt_11_8_3", "cnt_11_8_4", "cnt_11_9", "cnt_11_9_1", "cnt_11_9_2", "cnt_11_9_3", "cnt_11_9_4"),
			"child" => array(
				// "cnt_11_9" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "assets_management/",
				// 	"privilege_key" => "_assets_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "Assets Management",
				// 	"short_title" => "Assets",
				// 	"icon" => NULL,
				// 	"active_menu" => array("cnt_11_9", "cnt_11_9_1", "cnt_11_9_2", "cnt_11_9_3", "cnt_11_9_4"),
				// 	"childs" => array(
				// 		"cnt_11_9_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "assets_management/",
				// 			"privilege_key" => "_assets_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "View Assets Management",
				// 			"short_title" => "Assets",
				// 			"active_menu" => array("cnt_11_9_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_9_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "assets_management/post/",
				// 			"privilege_key" => "_assets_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add Assets Management",
				// 			"short_title" => "Assets",
				// 			"active_menu" => array("cnt_11_9_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_9_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "assets_management/put/",
				// 			"privilege_key" => "_assets_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update Assets Management",
				// 			"short_title" => "Assets",
				// 			"active_menu" => array("cnt_11_9_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_9_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "assets_management/delete/",
				// 			"privilege_key" => "_assets_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Delete Assets Management",
				// 			"short_title" => "Assets",
				// 			"active_menu" => array("cnt_11_9_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
				"cnt_11_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "department/",
					"privilege_key" => "_department_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Department",
					"short_title" => "Department",
					"icon" => NULL,
					"active_menu" => array("cnt_11_2", "cnt_11_2_1", "cnt_11_2_2", "cnt_11_2_3", "cnt_11_2_4"),
					"childs" => array(
						"cnt_11_2_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "department/",
							"privilege_key" => "_department_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Department",
							"short_title" => "Department",
							"active_menu" => array("cnt_11_2_1"),
							"child" => array(),
						),
						"cnt_11_2_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "department/post/",
							"privilege_key" => "_department_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Department",
							"short_title" => "Department",
							"active_menu" => array("cnt_11_2_2"),
							"child" => array(),
						),
						"cnt_11_2_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "department/put/",
							"privilege_key" => "_department_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Department",
							"short_title" => "Department",
							"active_menu" => array("cnt_11_2_3"),
							"child" => array(),
						),
						"cnt_11_2_4" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "department/delete/",
							"privilege_key" => "_department_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Department",
							"short_title" => "Department",
							"active_menu" => array("cnt_11_2_4"),
							"child" => array(),
						),
					),
				),
				"cnt_11_3" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "designation/",
					"privilege_key" => "_designation_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Designation",
					"short_title" => "Designation",
					"icon" => NULL,
					"active_menu" => array("cnt_11_3", "cnt_11_3_1", "cnt_11_3_2", "cnt_11_3_3", "cnt_11_3_4"),
					"childs" => array(
						"cnt_11_3_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "designation/",
							"privilege_key" => "_designation_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Designation",
							"short_title" => "Designation",
							"active_menu" => array("cnt_11_3_1"),
							"child" => array(),
						),
						"cnt_11_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "designation/post/",
							"privilege_key" => "_designation_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Designation",
							"short_title" => "Designation",
							"active_menu" => array("cnt_11_3_2"),
							"child" => array(),
						),
						"cnt_11_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "designation/put/",
							"privilege_key" => "_designation_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Designation",
							"short_title" => "Designation",
							"active_menu" => array("cnt_11_3_3"),
							"child" => array(),
						),
						"cnt_11_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "designation/delete/",
							"privilege_key" => "_designation_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delte Designation",
							"short_title" => "Designation",
							"active_menu" => array("cnt_11_3_4"),
							"child" => array(),
						),
					),
				),
				// "cnt_11_1" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "tds/",
				// 	"privilege_key" => "_tds_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "Tax Deducted at Source",
				// 	"short_title" => "TDS information",
				// 	"icon" => NULL,
				// 	"active_menu" => array("cnt_11_1", "cnt_11_1_1", "cnt_11_1_2", "cnt_11_1_3", "cnt_11_1_4"),
				// 	"childs" => array(
				// 		"cnt_11_1_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "tds/",
				// 			"privilege_key" => "_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "view TDS information",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_11_1_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_1_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "tds/post/",
				// 			"privilege_key" => "_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add TDS information",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_11_1_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_1_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "tds/post/",
				// 			"privilege_key" => "_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "update tds information",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_11_1_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_1_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "tds/delete/",
				// 			"privilege_key" => "_tds_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "update tds information",
				// 			"short_title" => "tds information",
				// 			"active_menu" => array("cnt_11_1_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
				"cnt_11_4" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "opening/",
					"privilege_key" => "_opening_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Opening",
					"short_title" => "Opening",
					"icon" => NULL,
					"active_menu" => array("cnt_11_4", "cnt_11_4_1", "cnt_11_4_2", "cnt_11_4_3", "cnt_11_4_4"),
					"childs" => array(
						"cnt_11_4_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "opening/",
							"privilege_key" => "_opening_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "view Opening",
							"short_title" => "Opening",
							"active_menu" => array("cnt_11_4_1"),
							"child" => array(),
						),
						"cnt_11_4_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "opening/post/",
							"privilege_key" => "_opening_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add Opening",
							"short_title" => "Opening",
							"active_menu" => array("cnt_11_4_2"),
							"child" => array(),
						),
						"cnt_11_4_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "opening/put/",
							"privilege_key" => "_opening_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "update Opening",
							"short_title" => "Opening",
							"active_menu" => array("cnt_11_4_3"),
							"child" => array(),
						),
						"cnt_11_4_4" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "opening/delete/",
							"privilege_key" => "_opening_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Opening",
							"short_title" => "Opening",
							"active_menu" => array("cnt_11_4_4"),
							"child" => array(),
						),
					),
				),
				"cnt_11_5" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "letter/",
					"privilege_key" => "_letter_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Letter",
					"short_title" => "letter",
					"icon" => NULL,
					"assets_key" => "cnt_11_5",
					"active_menu" => array("cnt_11_5", "cnt_11_5_1", "cnt_11_5_2", "cnt_11_5_3", "cnt_11_5_4"),
					"childs" => array(
						"cnt_11_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "letter/",
							"privilege_key" => "_letter_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Letter",
							"short_title" => "Letter Information",
							"icon" => NULL,
							"active_menu" => array("cnt_11_5_1"),
							"child" => array(),
						),
						"cnt_11_5_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "letter/post/",
							"privilege_key" => "_letter_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Letter",
							"short_title" => "Letter Information",
							"active_menu" => array("cnt_11_5_2"),
							"child" => array(),
						),
						"cnt_11_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "letter/put/",
							"privilege_key" => "_letter_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Letter",
							"short_title" => "Letter Information",
							"active_menu" => array("cnt_11_5_3"),
							"child" => array(),
						),
						"cnt_11_5_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "letter/delete/",
							"privilege_key" => "_letter_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Letter",
							"short_title" => "Letter Information",
							"active_menu" => array("cnt_11_5_4"),
							"child" => array(),
						),
					),
				),
				"cnt_11_6" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "practical_task/",
					"privilege_key" => "_practical_task_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Practical Task",
					"short_title" => "Practical Task",
					"icon" => NULL,
					"active_menu" => array("cnt_11_6", "cnt_11_6_1", "cnt_11_6_2", "cnt_11_6_3", "cnt_11_6_4"),
					"childs" => array(
						"cnt_11_6_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "practical_task/",
							"privilege_key" => "_practical_task_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Practical Task",
							"short_title" => "Practical Task",
							"active_menu" => array("cnt_11_6_1"),
							"child" => array(),
						),
						"cnt_11_6_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "practical_task/post/",
							"privilege_key" => "_practical_task_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Practical Task",
							"short_title" => "Practical Task",
							"active_menu" => array("cnt_11_6_2"),
							"child" => array(),
						),
						"cnt_11_6_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "practical_task/put/",
							"privilege_key" => "_practical_task_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Practical Task",
							"short_title" => "Practical Task",
							"active_menu" => array("cnt_11_6_3"),
							"child" => array(),
						),
						"cnt_11_6_4" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "practical_task/delete/",
							"privilege_key" => "_practical_task_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Practical Task",
							"short_title" => "Practical Task",
							"active_menu" => array("cnt_11_6_4"),
							"child" => array(),
						),
					),
				),
				"cnt_11_7" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "resign_reason/",
					"privilege_key" => "_resign_reason_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Resignation Reason",
					"short_title" => "Resignation Reason",
					"icon" => NULL,
					"active_menu" => array("cnt_11_7", "cnt_11_7_1", "cnt_11_7_2", "cnt_11_7_3", "cnt_11_7_4"),
					"childs" => array(
						"cnt_11_7_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "resign_reason/",
							"privilege_key" => "_resign_reason_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "view Resignation Reason",
							"short_title" => "Resignation Reason",
							"active_menu" => array("cnt_11_7_1"),
							"child" => array(),
						),
						"cnt_11_7_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "resign_reason/post/",
							"privilege_key" => "_resign_reason_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "add Resignation Reason",
							"short_title" => "Resignation Reason",
							"active_menu" => array("cnt_11_7_2"),
							"child" => array(),
						),
						"cnt_11_7_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "resign_reason/put/",
							"privilege_key" => "_resign_reason_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "update Resignation Reason",
							"short_title" => "Resignation Reason",
							"active_menu" => array("cnt_11_7_3"),
							"child" => array(),
						),
						"cnt_11_7_4" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "resign_reason/delete/",
							"privilege_key" => "_resign_reason_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Resignation Reason",
							"short_title" => "Resignation Reason",
							"active_menu" => array("cnt_11_7_4"),
							"child" => array(),
						),
					),
				),
				// "cnt_11_8" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "vendor/",
				// 	"privilege_key" => "_vendor_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "Vendor Management",
				// 	"short_title" => "Vendor",
				// 	"icon" => NULL,
				// 	"active_menu" => array("cnt_11_8", "cnt_11_8_1", "cnt_11_8_2", "cnt_11_8_3", "cnt_11_8_4"),
				// 	"childs" => array(
				// 		"cnt_11_8_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "vendor/",
				// 			"privilege_key" => "_vendor_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "View Vendor Management",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_8_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_8_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "vendor/post/",
				// 			"privilege_key" => "_vendor_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add Vendor Management",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_8_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_8_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "vendor/put/",
				// 			"privilege_key" => "_vendor_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update Vendor Management",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_8_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_8_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "vendor/delete/",
				// 			"privilege_key" => "_vendor_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Delete Vendor Management",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_8_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
				// "cnt_11_9" => array(
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "confirmation_question/",
				// 	"privilege_key" => "_confirmation_question_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "Confirmation Questions",
				// 	"short_title" => "Confirmation Questions",
				// 	"icon" => NULL,
				// 	"active_menu" => array("cnt_11_9", "cnt_11_9_1", "cnt_11_9_2", "cnt_11_9_3", "cnt_11_9_4"),
				// 	"childs" => array(
				// 		"cnt_11_9_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "confirmation_question/",
				// 			"privilege_key" => "_confirmation_question_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "View Confirmation Questions",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_9_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_9_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "confirmation_question/post/",
				// 			"privilege_key" => "_confirmation_question_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add Confirmation Questions",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_9_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_9_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "confirmation_question/put/",
				// 			"privilege_key" => "_confirmation_question_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update Confirmation Questions",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_9_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_11_9_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "confirmation_question/delete/",
				// 			"privilege_key" => "_confirmation_question_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Delete Confirmation Questions",
				// 			"short_title" => "Vendor",
				// 			"active_menu" => array("cnt_11_9_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
			),
		),
		"cnt_1" => array( // applicant - candidate
			"is_menu" => TRUE,
			"url" => base_url() . "candidate/candidate",
			"privilege_key" => "_candidate_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Applicant Track",
			"short_title" => "Applicant Track",
			"icon" => "icon-users2",
			"active_menu" => array("cnt_1", "cnt_1_1", "cnt_1_1_1", "cnt_1_1_2", "cnt_1_1_3", "cnt_1_1_4", "cnt_1_2", "cnt_1_2_1", "cnt_1_2_2", "cnt_1_2_3", "cnt_1_2_4", "cnt_1_3", "cnt_1_3_1", "cnt_1_3_2", "cnt_1_3_3", "cnt_1_3_4", "cnt_1_4", "cnt_1_4_1", "cnt_1_4_2", "cnt_1_4_3", "cnt_1_4_4", "cnt_1_5", "cnt_1_5_1", "cnt_1_5_2", "cnt_1_5_3", "cnt_1_5_4"),
			"child" => array(
				"cnt_1_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "candidate/candidate",
					"privilege_key" => "_child_candidate_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Applicant",
					"short_title" => "Applicant",
					"icon" => "",
					"active_menu" => array("cnt_1_1", "cnt_1_1_1", "cnt_1_1_2", "cnt_1_1_3", "cnt_1_1_4"),
					"childs" => array(
						"cnt_1_1_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "candidate/candidate",
							"privilege_key" => "_child_candidate_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Applicant",
							"short_title" => "View Applicant",
							"icon" => NULL,
							"active_menu" => array("cnt_1_1_1"),
							"child" => array(),
						),
						"cnt_1_1_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "candidate/candidate/post",
							"privilege_key" => "_child_candidate_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Applicant",
							"short_title" => "Add Applicant",
							"active_menu" => array("cnt_1_1_2"),
							"child" => array(),
						),
						"cnt_1_1_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "candidate/candidate/put",
							"privilege_key" => "_child_candidate_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Applicant",
							"short_title" => "Update Applicant",
							"active_menu" => array("cnt_1_1_3"),
							"child" => array(),
						),
						"cnt_1_1_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "candidate/candidate/delete",
							"privilege_key" => "_child_candidate_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Applicant",
							"short_title" => "Delete Applicant",
							"active_menu" => array("cnt_1_1_4"),
							"child" => array(),
						),
					),
				),
				"cnt_1_5" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "candidate/web_applicant",
					"privilege_key" => "_web_applicant_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Web Applicant",
					"short_title" => "Web Applicant",
					"icon" => "",
					"active_menu" => array("cnt_1_5", "cnt_1_5_1", "cnt_1_5_2", "cnt_1_5_3", "cnt_1_5_4"),
					"childs" => array(
						"cnt_1_5_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "candidate/web_applicant",
							"privilege_key" => "_web_applicant_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Web Applicant",
							"short_title" => "Web Applicant",
							"icon" => NULL,
							"active_menu" => array("cnt_1_5_1"),
							"child" => array(),
						),
						"cnt_1_5_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "candidate/web_applicant/post",
							"privilege_key" => "_web_applicant_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Web Applicant",
							"short_title" => "Web Applicant",
							"active_menu" => array("cnt_1_5_2"),
							"child" => array(),
						),
						"cnt_1_5_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "candidate/web_applicant/put",
							"privilege_key" => "_web_applicant_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Web Applicant",
							"short_title" => "Web Applicant",
							"active_menu" => array("cnt_1_5_3"),
							"child" => array(),
						),
						"cnt_1_5_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "candidate/web_applicant/delete",
							"privilege_key" => "_web_applicant_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Web Applicant",
							"short_title" => "Web Applicant",
							"active_menu" => array("cnt_1_5_4"),
							"child" => array(),
						),
					),
				),
				"cnt_1_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "candidate/feedback/",
					"privilege_key" => "_candidate_feedback_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Applicant feedback",
					"short_title" => "Applicant feedback",
					"icon" => "",
					"active_menu" => array("cnt_1_2", "cnt_1_2_1", "cnt_1_2_2", "cnt_1_2_3", "cnt_1_2_4"),
					"childs" => array(
						"cnt_1_2_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "candidate/feedback/",
							"privilege_key" => "_candidate_feedback_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Applicant feedback",
							"short_title" => "Applicant feedback",
							"icon" => NULL,
							"active_menu" => array("cnt_1_2_1"),
							"child" => array(),
						),
						"cnt_1_2_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "candidate/feedback/post/",
							"privilege_key" => "_candidate_feedback_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add applicant feedback",
							"short_title" => "Add applicant feedback",
							"active_menu" => array("cnt_1_2_2"),
							"child" => array(),
						),
						"cnt_1_2_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "candidate/feedback/put/",
							"privilege_key" => "_candidate_feedback_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update applicant feedback",
							"short_title" => "Update applicant feedback",
							"active_menu" => array("cnt_1_2_3"),
							"child" => array(),
						),
						"cnt_1_2_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "candidate/feedback/delete/",
							"privilege_key" => "_candidate_feedback_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete applicant feedback",
							"short_title" => "Delete applicant feedback",
							"active_menu" => array("cnt_1_2_4"),
							"child" => array(),
						),
					),
				),
				"cnt_1_3" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "question/question/",
					"privilege_key" => "_question_creation_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Question",
					"short_title" => "Question",
					"icon" => "",
					"active_menu" => array("cnt_1_3", "cnt_1_3_1", "cnt_1_3_2", "cnt_1_3_3", "cnt_1_3_4"),
					"childs" => array(
						"cnt_1_3_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "question/question",
							"privilege_key" => "_question_creation_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Question",
							"short_title" => "Question",
							"icon" => NULL,
							"active_menu" => array("cnt_1_3_1"),
							"child" => array(),
						),
						"cnt_1_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "question/question/post",
							"privilege_key" => "_question_creation_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add question",
							"short_title" => "Add question",
							"active_menu" => array("cnt_1_3_2"),
							"child" => array(),
						),
						"cnt_1_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "question/question/put",
							"privilege_key" => "_question_creation_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Edit question",
							"short_title" => "Edit question",
							"active_menu" => array("cnt_1_3_3"),
							"child" => array(),
						),
						"cnt_1_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "question/question/delete",
							"privilege_key" => "_question_creation_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete question",
							"short_title" => "delete question",
							"active_menu" => array("cnt_1_3_4"),
							"child" => array(),
						),
					),
				),
				"cnt_1_4" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "question/question_category/",
					"privilege_key" => "_question_category_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Question Category",
					"short_title" => "Question Category",
					"icon" => "",
					"active_menu" => array("cnt_1_4", "cnt_1_4_1", "cnt_1_4_2", "cnt_1_4_3", "cnt_1_4_4"),
					"childs" => array(
						"cnt_1_4_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "question/question_category/",
							"privilege_key" => "_question_category_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Question Category",
							"short_title" => "Question Category",
							"icon" => NULL,
							"active_menu" => array("cnt_1_4_1"),
							"child" => array(),
						),
						"cnt_1_4_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "question/question_category/post/",
							"privilege_key" => "_question_category_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Question Category",
							"short_title" => "Add Question Category",
							"active_menu" => array("cnt_1_4_2"),
							"child" => array(),
						),
						"cnt_1_4_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "question/question_category/put/",
							"privilege_key" => "_question_category_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Question Category",
							"short_title" => "Update Question Category",
							"active_menu" => array("cnt_1_4_3"),
							"child" => array(),
						),
						"cnt_1_4_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "question/question_category/delete_question_category/",
							"privilege_key" => "_question_category_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Question Category",
							"short_title" => "Delete Question Category",
							"active_menu" => array("cnt_1_4_4"),
							"child" => array(),
						),
					),
				),
			),
		),
		"cnt_20" => array( // KRA
			"is_menu" => TRUE,
			"url" => base_url() . "kra/kra/",
			"privilege_key" => "_kra_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "KRAs & KPIs",
			"short_title" => "KRAs & KPIs",
			"icon" => "icon-libreoffice",
			"active_menu" => array("cnt_20", "cnt_20_1", "cnt_20_1_1", "cnt_20_1_2", "cnt_20_1_3", "cnt_20_1_4", "cnt_20_1_5", "cnt_20_2", "cnt_20_2_1", "cnt_20_2_2", "cnt_20_2_3", "cnt_20_2_4", "cnt_20_3", "cnt_20_3_1", "cnt_20_3_2", "cnt_20_3_3", "cnt_20_3_4", "cnt_20_4", "cnt_20_4_1", "cnt_20_4_2", "cnt_20_4_3", "cnt_20_4_4"),
			"child" => array(
				"cnt_20_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "kra/kra/",
					"privilege_key" => "_kra_sheet_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Sheet Info",
					"short_title" => "Sheet Info",
					"icon" => "",
					"active_menu" => array("cnt_20_1", "cnt_20_1_1", "cnt_20_1_2", "cnt_20_1_3", "cnt_20_1_4", "cnt_20_1_5"),
					"childs" => array(
						"cnt_20_1_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "kra/kra/",
							"privilege_key" => "_kra_sheet_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "Sheet Info",
							"short_title" => "Sheet Info",
							"icon" => NULL,
							"active_menu" => array("cnt_20_1_1"),
							"child" => array(),
						),
						"cnt_20_1_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "kra/kra/post/",
							"privilege_key" => "_kra_sheet_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add Sheet Info",
							"short_title" => "Sheet Information",
							"active_menu" => array("cnt_20_1_2"),
							"child" => array(),
						),
						"cnt_20_1_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "kra/kra/put/",
							"privilege_key" => "_kra_sheet_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Sheet Info",
							"short_title" => "KRA Information",
							"active_menu" => array("cnt_20_1_3"),
							"child" => array(),
						),
						"cnt_20_1_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "kra/kra/delete/",
							"privilege_key" => "_kra_sheet_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Sheet Info",
							"short_title" => "Sheet Information",
							"active_menu" => array("cnt_20_1_4"),
							"child" => array(),
						),
					),
				),
				"cnt_20_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "kra/rating/",
					"privilege_key" => "_kra_rating_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Assign Sheet For Rating",
					"short_title" => "Rating Management",
					"icon" => "",
					"active_menu" => array("cnt_20_2", "cnt_20_2_1", "cnt_20_2_2", "cnt_20_2_3", "cnt_20_2_4"),
					"childs" => array(
						"cnt_20_2_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "kra/rating/",
							"privilege_key" => "_kra_rating_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "View Assigned Sheet Of Rating",
							"short_title" => "Rating",
							"icon" => NULL,
							"active_menu" => array("cnt_20_2_1"),
							"child" => array(),
						),
						"cnt_20_2_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "kra/rating/post/",
							"privilege_key" => "_kra_rating_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Assign Sheet For Rating",
							"short_title" => "Assign Sheet For Rating",
							"active_menu" => array("cnt_20_2_2"),
							"child" => array(),
						),
						"cnt_20_2_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "kra/rating/put/",
							"privilege_key" => "_kra_rating_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update Rating",
							"short_title" => "Rating",
							"active_menu" => array("cnt_20_2_3"),
							"child" => array(),
						),
						"cnt_20_2_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "kra/rating/delete/",
							"privilege_key" => "_kra_rating_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete Rating",
							"short_title" => "Rating",
							"active_menu" => array("cnt_20_2_4"),
							"child" => array(),
						),
					),
				),
				"cnt_20_3" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "kra/user_rating/",
					"privilege_key" => "_kra_user_rating_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "User Rating",
					"short_title" => "User Rating",
					"icon" => "",
					"active_menu" => array("cnt_20_3", "cnt_20_3_1", "cnt_20_3_2", "cnt_20_3_3", "cnt_20_3_4"),
					"childs" => array(
						"cnt_20_3_1" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "kra/user_rating/",
							"privilege_key" => "_kra_user_rating_management_",
							"privilege_require" => $CI->load->get_var("can_view"),
							"full_title" => "User Rating",
							"short_title" => "User Rating",
							"icon" => NULL,
							"active_menu" => array("cnt_20_3_1"),
							"child" => array(),
						),
						"cnt_20_3_2" => array(
							"is_menu" => TRUE,
							"url" => base_url() . "kra/user_rating/post/",
							"privilege_key" => "_kra_user_rating_management_",
							"privilege_require" => $CI->load->get_var("can_add"),
							"full_title" => "Add User Rating",
							"short_title" => "User Rating",
							"active_menu" => array("cnt_20_3_2"),
							"child" => array(),
						),
						"cnt_20_3_3" => array(
							"is_menu" => FALSE,
							"is_update" => TRUE,
							"url" => base_url() . "kra/user_rating/put/",
							"privilege_key" => "_kra_user_rating_management_",
							"privilege_require" => $CI->load->get_var("can_update"),
							"full_title" => "Update User Rating",
							"short_title" => "User Rating",
							"active_menu" => array("cnt_20_3_3"),
							"child" => array(),
						),
						"cnt_20_3_4" => array(
							"is_menu" => FALSE,
							"is_update" => FALSE,
							"url" => base_url() . "kra/user_rating/delete/",
							"privilege_key" => "_kra_user_rating_management_",
							"privilege_require" => $CI->load->get_var("can_delete"),
							"full_title" => "Delete User Rating",
							"short_title" => "User Rating",
							"active_menu" => array("cnt_20_3_4"),
							"child" => array(),
						),
					),
				),
				// "cnt_20_4" => array( // Goal setting
				// 	"is_menu" => TRUE,
				// 	"url" => base_url() . "goal_setting/",
				// 	"privilege_key" => "_goal_setting_management_",
				// 	"privilege_require" => $CI->load->get_var("can_view"),
				// 	"full_title" => "Goal Setting",
				// 	"short_title" => "Goal Setting",
				// 	"icon" => "",
				// 	//"icon" => "fa fa-tasks",
				// 	"active_menu" => array("cnt_20_4", "cnt_20_4_1", "cnt_20_4_2", "cnt_20_4_3", "cnt_20_4_4"),
				// 	"childs" => array(
				// 		"cnt_20_4_1" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "goal_setting/",
				// 			"privilege_key" => "_goal_setting_management_",
				// 			"privilege_require" => $CI->load->get_var("can_view"),
				// 			"full_title" => "View Goal Setting",
				// 			"short_title" => "Goal Setting",
				// 			"active_menu" => array("cnt_20_4_1"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_20_4_2" => array(
				// 			"is_menu" => TRUE,
				// 			"url" => base_url() . "goal_setting/post/",
				// 			"privilege_key" => "_goal_setting_management_",
				// 			"privilege_require" => $CI->load->get_var("can_add"),
				// 			"full_title" => "Add Goal Setting",
				// 			"short_title" => "Goal Setting",
				// 			"active_menu" => array("cnt_20_4_2"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_20_4_3" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "goal_setting/post/",
				// 			"privilege_key" => "_goal_setting_management_",
				// 			"privilege_require" => $CI->load->get_var("can_update"),
				// 			"full_title" => "Update Goal Setting",
				// 			"short_title" => "Goal Setting",
				// 			"active_menu" => array("cnt_20_4_3"),
				// 			"child" => array(),
				// 		),
				// 		"cnt_20_4_4" => array(
				// 			"is_menu" => FALSE,
				// 			"is_update" => TRUE,
				// 			"url" => base_url() . "goal_setting/post/",
				// 			"privilege_key" => "_goal_setting_management_",
				// 			"privilege_require" => $CI->load->get_var("can_delete"),
				// 			"full_title" => "Delete Goal Setting",
				// 			"short_title" => "Goal Setting",
				// 			"active_menu" => array("cnt_20_4_4"),
				// 			"child" => array(),
				// 		),
				// 	),
				// ),
			),
		),
		// "cnt_14" => array( // Grading
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "grade/",
		// 	"privilege_key" => "_i_grade_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "iGrade",
		// 	"short_title" => "iGrade",
		// 	"icon" => "icon-info22",
		// 	"active_menu" => array("cnt_14", "cnt_14_1", "cnt_14_1_1", "cnt_14_1_2", "cnt_14_1_3", "cnt_14_1_4", "cnt_14_1_5", "cnt_14_2", "cnt_14_2_1", "cnt_14_2_2", "cnt_14_2_3", "cnt_14_2_4", "cnt_14_3", "cnt_14_3_1", "cnt_14_3_2", "cnt_14_3_3", "cnt_14_3_4"),
		// 	"child" => array(
		// 		"cnt_14_1" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "grade/project_grading/",
		// 			"privilege_key" => "_project_grade_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Project Grading",
		// 			"short_title" => "Project Grading",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_14_1", "cnt_14_1_1", "cnt_14_1_2", "cnt_14_1_3", "cnt_14_1_4", "cnt_14_1_5"),
		// 			"childs" => array(
		// 				"cnt_14_1_1" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "grade/project_grading/",
		// 					"privilege_key" => "_project_grade_management_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "Project Grading",
		// 					"short_title" => "Project Grading",
		// 					"icon" => NULL,
		// 					"active_menu" => array("cnt_14_1_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_1_2" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "grade/project_grading/post/",
		// 					"privilege_key" => "_project_grade_management_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Project Grading",
		// 					"short_title" => "Project Grading Information",
		// 					"active_menu" => array("cnt_14_1_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_1_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "grade/project_grading/put/",
		// 					"privilege_key" => "_project_grade_management_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Project Grading",
		// 					"short_title" => "Project Grading Information",
		// 					"active_menu" => array("cnt_14_1_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_1_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => FALSE,
		// 					"url" => base_url() . "grade/project_grading/delete/",
		// 					"privilege_key" => "_project_grade_management_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Project Grading",
		// 					"short_title" => "Project Grading Information",
		// 					"active_menu" => array("cnt_14_1_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 		"cnt_14_2" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "grade/incidents/",
		// 			"privilege_key" => "_incidents_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Incidents",
		// 			"short_title" => "Incident",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_14_2", "cnt_14_2_1", "cnt_14_2_2", "cnt_14_2_3", "cnt_14_2_4"),
		// 			"childs" => array(
		// 				"cnt_14_2_1" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "grade/incidents/",
		// 					"privilege_key" => "_incidents_management_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "View Incidents",
		// 					"short_title" => "Incident",
		// 					"icon" => NULL,
		// 					"active_menu" => array("cnt_14_2_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_2_2" => array(
		// 					"is_menu" => TRUE,
		// 					"url" => base_url() . "grade/incidents/post/",
		// 					"privilege_key" => "_incidents_management_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Incidents",
		// 					"short_title" => "Incident",
		// 					"active_menu" => array("cnt_14_2_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_2_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "grade/incidents/put/",
		// 					"privilege_key" => "_incidents_management_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Incidents",
		// 					"short_title" => "Incident",
		// 					"active_menu" => array("cnt_14_2_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_2_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => FALSE,
		// 					"url" => base_url() . "grade/incidents/delete/",
		// 					"privilege_key" => "_incidents_management_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Incidents",
		// 					"short_title" => "Incident",
		// 					"active_menu" => array("cnt_14_2_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 		"cnt_14_3" => array(
		// 			"is_menu" => FALSE,
		// 			"url" => base_url() . "grade/stakeholder/",
		// 			"privilege_key" => "_stakeholder_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Stakeholder",
		// 			"short_title" => "Stakeholder",
		// 			"icon" => "",
		// 			"active_menu" => array("cnt_14_3", "cnt_14_3_1", "cnt_14_3_2", "cnt_14_3_3", "cnt_14_3_4"),
		// 			"childs" => array(
		// 				"cnt_14_3_1" => array(
		// 					"is_menu" => FALSE,
		// 					"url" => base_url() . "grade/stakeholder/",
		// 					"privilege_key" => "_stakeholder_management_",
		// 					"privilege_require" => $CI->load->get_var("can_view"),
		// 					"full_title" => "View Stakeholder",
		// 					"short_title" => "Stakeholder",
		// 					"icon" => NULL,
		// 					"active_menu" => array("cnt_14_3_1"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_3_2" => array(
		// 					"is_menu" => FALSE,
		// 					"url" => base_url() . "grade/stakeholder/post/",
		// 					"privilege_key" => "_stakeholder_management_",
		// 					"privilege_require" => $CI->load->get_var("can_add"),
		// 					"full_title" => "Add Stakeholder",
		// 					"short_title" => "Stakeholder",
		// 					"active_menu" => array("cnt_14_3_2"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_3_3" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => TRUE,
		// 					"url" => base_url() . "grade/stakeholder/put/",
		// 					"privilege_key" => "_stakeholder_management_",
		// 					"privilege_require" => $CI->load->get_var("can_update"),
		// 					"full_title" => "Update Stakeholder",
		// 					"short_title" => "Stakeholder",
		// 					"active_menu" => array("cnt_14_3_3"),
		// 					"child" => array(),
		// 				),
		// 				"cnt_14_3_4" => array(
		// 					"is_menu" => FALSE,
		// 					"is_update" => FALSE,
		// 					"url" => base_url() . "grade/stakeholder/delete/",
		// 					"privilege_key" => "_stakeholder_management_",
		// 					"privilege_require" => $CI->load->get_var("can_delete"),
		// 					"full_title" => "Delete Stakeholder",
		// 					"short_title" => "Stakeholder",
		// 					"active_menu" => array("cnt_14_3_4"),
		// 					"child" => array(),
		// 				),
		// 			),
		// 		),
		// 	),
		// ),
		"cnt_25" => array( //Resignation Management
			"is_menu" => TRUE,
			"url" => base_url() . "resignation/",
			"privilege_key" => "_resignation_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Resignation",
			"short_title" => "Resignation",
			"icon" => "icon-arrow-left16",
			"assets_key" => "cnt_25",
			"active_menu" => array("cnt_25", "cnt_25_1", "cnt_25_2", "cnt_25_3", "cnt_25_4"),
			"childs" => array(
				"cnt_25_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "resignation/",
					"privilege_key" => "_resignation_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "Resignation",
					"short_title" => "password",
					"active_menu" => array("cnt_25_1"),
					"child" => array(),
				),
				"cnt_25_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "resignation/",
					"privilege_key" => "_resignation_management_",
					"privilege_require" => $CI->load->get_var("can_add"),
					"full_title" => "add password",
					"short_title" => "password",
					"active_menu" => array("cnt_25_2"),
					"child" => array(),
				),
				"cnt_25_3" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "resignation/",
					"privilege_key" => "_resignation_management_",
					"privilege_require" => $CI->load->get_var("can_update"),
					"full_title" => "update password",
					"short_title" => "password",
					"active_menu" => array("cnt_25_3"),
					"child" => array(),
				),
				"cnt_25_4" => array(
					"is_menu" => FALSE,
					"is_update" => TRUE,
					"url" => base_url() . "resign/",
					"privilege_key" => "_resignation_management_",
					"privilege_require" => $CI->load->get_var("can_delete"),
					"full_title" => "Delete Password",
					"short_title" => "Password",
					"active_menu" => array("cnt_25_4"),
					"child" => array(),
				),
			),
		),

		// "cnt_29" => array( //Resource Management
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "resource_management/",
		// 	"privilege_key" => "_resource_management_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Resource Management",
		// 	"short_title" => "Resource Management",
		// 	"icon" => "icon-images2",
		// 	"assets_key" => "cnt_29",
		// 	"active_menu" => array("cnt_29", "cnt_29_1", "cnt_29_2", "cnt_29_3", "cnt_29_4"),
		// 	"childs" => array(
		// 		"cnt_29_1" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "resource_management/",
		// 			"privilege_key" => "_resource_management_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "Resource Management",
		// 			"short_title" => "Resource Management",
		// 			"active_menu" => array("cnt_29_1"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_29_2" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "resource_management/",
		// 			"privilege_key" => "_resource_management_",
		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 			"full_title" => "Add Resource Management",
		// 			"short_title" => "Add Resource Management",
		// 			"active_menu" => array("cnt_29_2"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_29_3" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "resource_management/",
		// 			"privilege_key" => "_resource_management_",
		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 			"full_title" => "update Resource Management",
		// 			"short_title" => "update resource",
		// 			"active_menu" => array("cnt_29_3"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_29_4" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "resource_management/",
		// 			"privilege_key" => "_resource_management_",
		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 			"full_title" => "Delete Resource Management",
		// 			"short_title" => "Delete Resource",
		// 			"active_menu" => array("cnt_29_4"),
		// 			"child" => array(),
		// 		),
		// 	),
		// ),

		// "cnt_23" => array( // Forgot card misspunch request
		// 	"is_menu" => TRUE,
		// 	"url" => base_url() . "forgot_card_miss_punch/",
		// 	"privilege_key" => "_forgot_cad_miss_punch_",
		// 	"privilege_require" => $CI->load->get_var("can_view"),
		// 	"full_title" => "Forgot Card / Miss Punch",
		// 	"short_title" => "Forgot Card / Miss Punch",
		// 	"icon" => "icon-vcard",
		// 	"active_menu" => array("cnt_23", "cnt_23_1", "cnt_23_2", "cnt_23_3", "cnt_23_4"),
		// 	"childs" => array(
		// 		"cnt_23_1" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "forgot_card_miss_punch/",
		// 			"privilege_key" => "_forgot_cad_miss_punch_",
		// 			"privilege_require" => $CI->load->get_var("can_view"),
		// 			"full_title" => "View Forgot Card / Miss Punch",
		// 			"short_title" => "Forgot Card / Miss Punch",
		// 			"icon" => NULL,
		// 			"active_menu" => array("cnt_23_1"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_23_2" => array(
		// 			"is_menu" => TRUE,
		// 			"url" => base_url() . "forgot_card_miss_punch/",
		// 			"privilege_key" => "_forgot_cad_miss_punch_",
		// 			"privilege_require" => $CI->load->get_var("can_add"),
		// 			"full_title" => "Add Forgot Card / Miss Punch",
		// 			"short_title" => "Forgot Card / Miss Punch",
		// 			"active_menu" => array("cnt_23_2"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_23_3" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => TRUE,
		// 			"url" => base_url() . "forgot_card_miss_punch/",
		// 			"privilege_key" => "_forgot_cad_miss_punch_",
		// 			"privilege_require" => $CI->load->get_var("can_update"),
		// 			"full_title" => "Update Forgot Card / Miss Punch",
		// 			"short_title" => "Forgot Card / Miss Punch",
		// 			"active_menu" => array("cnt_23_3"),
		// 			"child" => array(),
		// 		),
		// 		"cnt_23_4" => array(
		// 			"is_menu" => FALSE,
		// 			"is_update" => FALSE,
		// 			"url" => base_url() . "forgot_card_miss_punch/",
		// 			"privilege_key" => "_forgot_cad_miss_punch_",
		// 			"privilege_require" => $CI->load->get_var("can_delete"),
		// 			"full_title" => "Delete Forgot Card / Miss Punch",
		// 			"short_title" => "Forgot Card / Miss Punch",
		// 			"active_menu" => array("cnt_23_4"),
		// 			"child" => array(),
		// 		),
		// 	),
		// ),
		"cnt_13" => array( // assets_stock
			"is_menu" => FALSE,
			"url" => base_url() . "assets_stock/",
			"privilege_key" => "_asset_stock_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "asset stock",
			"short_title" => "asset information",
			"icon" => "fa fa-laptop",
			"child" => array(
				"cnt_13_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "assets_stock/",
					"privilege_key" => "_asset_stock_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "view asset stock",
					"short_title" => "asset information",
					"child" => array(),
				),
				"cnt_13_2" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "assets_stock/post/",
					"privilege_key" => "_asset_stock_management_",
					"privilege_require" => $CI->load->get_var("can_add"),
					"full_title" => "add asset stock",
					"short_title" => "asset information",
					"child" => array(),
				),
			),
		),

		"cnt_5" => array( // Dashboard // 14-07-18
			"is_menu" => FALSE,
			"url" => base_url() . "dashboard/",
			"privilege_key" => "_dashboard_management_",
			"privilege_require" => $CI->load->get_var("can_view"),
			"full_title" => "Dashboard",
			"short_title" => "Dashboard",
			"icon" => "fa fa-laptop",
			"active_menu" => array("cnt_5", "cnt_5_1"),
			"child" => array(
				"cnt_5_1" => array(
					"is_menu" => TRUE,
					"url" => base_url() . "dashboard/",
					"privilege_key" => "_dashboard_management_",
					"privilege_require" => $CI->load->get_var("can_view"),
					"full_title" => "View Dashboard",
					"short_title" => "Dashboard",
					"child" => array(),
				),
			),
		),
	);
	return $cnt_settings;
}

function clean($var)
{
	$CI = & get_instance();
	$var = urldecode($var);
	$var = trim($var);
	$var = stripslashes($var);
	//$var = htmlspecialchars($var);
	$clean_var = $CI->security->xss_clean($var);
	return $clean_var;
}

function current_full_url()
{
	$CI = & get_instance();
	$url = $CI->config->site_url($CI->uri->uri_string());
	return $_SERVER['QUERY_STRING'] ? $url . '?' . $_SERVER['QUERY_STRING'] : $url;
}

function get_profile_by_value($value = NULL, $thumb = false)
{
	$return_value = NULL;
	$CI = & get_instance();
	//$picture_path = $CI->config->item("profile_picture_path");
	$picture_path = '';
	//$profile_thumb_path = $CI->config->item("profile_thumb_path");
	$profile_thumb_path = '';
	if (isset($value) && strlen($value) > 0) {
		if ($thumb) {
			$return_value = base_url() . $profile_thumb_path . $value;
		}
		else {
			$return_value = base_url() . $picture_path . $value;
		}
	}
	else {
		$return_value = base_url() . $picture_path . "default.png";
	}
	return $return_value;
}

function user_exits($user_id = NULL)
{
	$return_value = FALSE;
	if (isset($user_id)) {
		$CI = & get_instance();
		$CI->db->where('uacc_id', $user_id);
		if ($CI->db->count_all_results('user_accounts') == 1) {
			$return_value = TRUE;
		}
	}
	return $return_value;
}

function short_msg_content($get_string = NULL)
{
	$return_string = NULL;
	if (isset($get_string) && !empty($get_string)) {
		$string = strip_tags($get_string);
		$return_string = $string;
		if (strlen($string) > 80) {
			// truncate string
			$stringCut = substr($string, 0, 80);
			// make sure it ends in a word so assassinate doesn't become ass...
			$return_string = substr($stringCut, 0, strrpos($stringCut, ' ')) . '. . .';
		}
	}
	return $return_string;
}

function formatDate($time)
{
	if ($time >= strtotime("today 00:00")) {
		return date("g:i A", $time);
	}
	elseif ($time >= strtotime("yesterday 00:00")) {
		return "Yesterday at " . date("g:i A", $time);
	}
	elseif ($time >= strtotime("-6 day 00:00")) {
		return date("l \\a\\t g:i A", $time);
	}
	else {
		return date("M j, Y", $time);
	}
}

function get_msg()
{
	$CI = & get_instance();
	$get_messages_array = NULL;
	$get_messages_array = $CI->auth->get_messages_array();
	$str = "";
	if (isset($get_messages_array) && !empty($get_messages_array) && is_array($get_messages_array) && count($get_messages_array) > 0) {
		foreach ($get_messages_array as $key => $value) {
			if ($key == 'status' && strlen($value) > 0) {
				$str .= '<div class="alert bg-success alert-styled-left">
                                        <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>' . $value . '</div>';
			}
			elseif ($key == 'errors' && strlen($value) > 0) {
				$str .= '<div class="alert bg-danger alert-styled-left alert-important">
                                        <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>' . $value . '</div>';
			}
		}
	}

	$get_messages_array = NULL;
	$get_messages_array = $CI->session->flashdata();
	if (isset($get_messages_array) && !empty($get_messages_array) && is_array($get_messages_array) && count($get_messages_array) > 0) {
		foreach ($get_messages_array as $key => $value) {
			if ($key == 'status' && strlen($value) > 0) {
				$str .= '<div class="alert bg-success alert-styled-left">
                                        <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>' . $value . '</div>';
			}
			elseif ($key == 'errors' && strlen($value) > 0) {
				$str .= '<div class="alert bg-danger alert-styled-left alert-important">
                                        <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>' . $value . ' </div>';
			}
		}
	}

	return $str;
}

function time2str($ts)
{
	if (!ctype_digit($ts)) {
		$ts = strtotime($ts);
	}
	$diff = time() - $ts;

	if ($diff == 0) {
		return 'now';
	}
	elseif ($diff > 0) {
		$day_diff = floor($diff / 86400);
		if ($day_diff == 0) {
			if ($diff < 60) {
				return 'just now';
			}

			if ($diff < 120) {
				return '1 minute ago';
			}

			if ($diff < 3600) {
				return floor($diff / 60) . ' minutes ago';
			}

			if ($diff < 7200) {
				return '1 hour ago';
			}

			if ($diff < 86400) {
				return floor($diff / 3600) . ' hours ago';
			}

		}
		if ($day_diff == 1) {
			return 'Yesterday';
		}
		if ($day_diff < 7) {
			return $day_diff . ' days ago';
		}
		if ($day_diff < 31) {
			return ceil($day_diff / 7) . ' weeks ago';
		}
		if ($day_diff < 60) {
			return 'last month';
		}
		if ($day_diff <= 365) {
			return date("M j, Y", $ts);
		}
		return date("jS \of F Y h:i A", $ts);
	}
	else {
		$diff = abs($diff);
		$day_diff = floor($diff / 86400);
		if ($day_diff == 0) {
			if ($diff < 120) {
				return 'in a minute';
			}
			if ($diff < 3600) {
				return 'in ' . floor($diff / 60) . ' minutes';
			}
			if ($diff < 7200) {
				return 'in an hour';
			}
			if ($diff < 86400) {
				return 'in ' . floor($diff / 3600) . ' hours';
			}
		}
		if ($day_diff == 1) {
			return 'Tomorrow';
		}
		if ($day_diff < 4) {
			return date('l', $ts);
		}
		if ($day_diff < 7 + (7 - date('w'))) {
			return 'next week';
		}
		if (ceil($day_diff / 7) < 4) {
			return 'in ' . ceil($day_diff / 7) . ' weeks';
		}
		if (date('n', $ts) == date('n') + 1) {
			return 'next month';
		}
		return date('F Y', $ts);
	}
}

function custom_excerpt($x, $length)
{
	$return_value = null;
	if (strlen($x) <= $length) {
		$return_value = $x;
	}
	else {
		$return_value = substr($x, 0, $length) . '...';
	}
	return $return_value;
}

function human_filesize($size, $precision = 2)
{
	$units = array('kB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB');
	$step = 1024;
	$i = 0;

	while (($size / $step) > 0.9) {
		$size = $size / $step;
		$i++;
	}
	return round($size, $precision) . $units[$i];
}

function display_child_node($privilege_list = NULL)
{
	$post_link = base_url() . "privilege/post/";
	$put_link = base_url() . "privilege/put/";
	$delete_link = base_url() . "privilege/delete/";
	$CI = & get_instance();
	if (isset($privilege_list) && !empty($privilege_list) && count($privilege_list) > 0) {
		foreach ($privilege_list as $key => $value) {
			$id = $value["upriv_id"];
			$title = $value["upriv_title"];
			$temp_delete_link = $delete_link . $id;
			$created_date_ts = strtotime($value["created_date"]);
			$created_date = date("M j,Y h:iA", $created_date_ts);
			$edit_str = NULL;
			$delete_str = NULL;
			$temp_put_link = "javascript:;";
			if ($CI->auth->is_privileged($CI->config->item("key_privilege_management_"), $CI->load->get_var("can_update"))) {
				$temp_put_link = $put_link . $id;
				//$edit_str = "<a class='margin_rl_10 pull-right' title='Edit " . $title . "'  href='" . $temp_put_link . "'><i class='fa fa-edit' aria-hidden='true'></i></a>";
				$edit_str = "<li><a title='Edit' data-popup='tooltip' class='' href='" . $temp_put_link . "'><i class='icon-pencil7 theme-color font-lg'></i></a></li>";
			}
			if ($CI->auth->is_privileged($CI->config->item("key_privilege_management_"), $CI->load->get_var("can_delete"))) {
				//$delete_str = "<a href='javascript:;' class='list_delete_btn margin_rl_10 pull-right' data-toggle='modal' data-target='#priv_delete_modal' type='button' title='Delete " . $title . "' ><i class='fa fa-close' aria-hidden='true'></i></a>";
				$delete_str = "<li><a href='javascript:;' data-toggle='modal' data-target='#priv_delete_modal' title='Delete' data-popup='tooltip' class='list_delete_btn text-danger' ><i class='icon-bin font-lg'></i></a></li>";
			}
			if (isset($value["children"]) && !empty($value["children"])) {
?>
                <div class="panel-group panel-group-control" data-id="<?php echo $id; ?>">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-1"0>
                                    <h5 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" href="#<?php echo $id; ?>">
                                            <!-- <i class='fa fa-plus' aria-hidden='true'></i>&nbsp; -->
                                            <?php echo $title; ?>
                                        </a>
                                        <!-- <a href="<?php echo $temp_put_link; ?>">
                                            <?php echo $title; ?>
                                        </a> -->
                                    </h5>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 text-right">
                                <ul class='icons-list'>
                                    <?php
				echo $edit_str;
				echo $delete_str;
?>
                                </ul></div>
                            </div>
                        </div>
                        <div id="<?php echo $id; ?>" class="panel-collapse collapse">
                            <div class="panel-body">
                                <?php display_child_node($value["children"]); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
			}
			else {
?>
                <div class="panel-group" data-id="<?php echo $id; ?>">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-1"0>
                                    <h5 class="panel-title">
                                        <?php echo $title; ?>
                                    </h5>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 text-right">
                                <ul class='icons-list'>
                                    <?php
				echo $edit_str;
				echo $delete_str;
?>
                                </ul></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
			}
		}
	}
}

function display_group_child_node($privilege_list = NULL, $privilege_data = NULL)
{
	$CI = & get_instance();
	if (isset($privilege_list) && !empty($privilege_list) && count($privilege_list) > 0) {
		foreach ($privilege_list as $key => $value) {
			$view_info = $value["view_info"];
			$insert_info = $value["insert_info"];
			$update_info = $value["update_info"];
			$delete_info = $value["delete_info"];
			$id = $value["upriv_id"];
			$title = $value["upriv_title"];

			if (isset($value["children"]) && !empty($value["children"])) {
?>
                <div class="panel-group panel-group-control sub-parent" data-id="<?php echo $id; ?>">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                    <h5 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" href="#<?php echo $id; ?>">
                                            <?php echo $title; ?>
                                        </a>
                                    </h5>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_view"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_view"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_view"))) ? "checked='checked'" : NULL); ?>
                                                />View</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_add"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_add"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_add"))) ? "checked='checked'" : NULL); ?>
                                                />Insert</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_update"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_update"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_update"))) ? "checked='checked'" : NULL); ?>
                                                />Update</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_delete"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_delete"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_delete"))) ? "checked='checked'" : NULL); ?>
                                                />Delete</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="<?php echo $id; ?>" class="panel-collapse collapse">
                            <div class="panel-body">
                                <?php display_group_child_node($value["children"], $privilege_data); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
			}
			else {
?>
                <div class="panel-group children" data-id="<?php echo $id; ?>">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                    <h5 class="panel-title">
                                        <?php echo $title; ?>
										<span title='Edit' data-target="#childeditModal" data-toggle="modal" data-id="<?php echo $id; ?>" class='edit-buttonchild'><i class='icon-pencil7 theme-color font-lg'></i></span>
                                    </h5>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox child-checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_view"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_view"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_view"))) ? "checked='checked'" : NULL); ?>
                                                />View</label>
												<span data-popup="popover" class="icon-info22" title="<b>View Information</b>" data-html="true" data-placement="right" data-trigger="hover" data-content="<?php echo htmlspecialchars($view_info)?>"><span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox child-checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_add"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_add"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_add"))) ? "checked='checked'" : NULL); ?>
                                                />Insert</label>
												<span data-popup="popover" class="icon-info22" title="<b>Insert Information</b>" data-html="true" data-placement="right" data-trigger="hover" data-content="<?php echo htmlspecialchars($insert_info)?>"><span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox child-checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_update"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_update"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_update"))) ? "checked='checked'" : NULL); ?>
                                                />Update</label>
												<span data-popup="popover" class="icon-info22" title="<b>Update Information</b>" data-html="true" data-placement="right" data-trigger="hover" data-content="<?php echo htmlspecialchars($update_info)?>"><span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="checkbox child-checkbox">
                                            <label><input type="checkbox"
                                                          name="upriv_groups[<?php echo $id; ?>][<?php echo $CI->load->get_var("can_delete"); ?>]"
                                                          value="<?php echo $CI->load->get_var("can_delete"); ?>"
                                                    <?php echo (($CI->auth->is_group_right_privileged($privilege_data, $id, $CI->load->get_var("can_delete"))) ? "checked='checked'" : NULL); ?>
                                                />Delete</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
			}
		}
	}
}

function display_menu_child_node($cnt_settings = NULL)
{
	$CI = & get_instance();
	if (isset($cnt_settings) && !empty($cnt_settings) && count($cnt_settings) > 0) {

		$active_menu_key = $CI->load->get_var("active_menu_key");
		$is_active_menu_update = boolval($CI->load->get_var("is_active_menu_update"));
		foreach ($cnt_settings as $key => $value) {
			$is_menu = ((isset($value["is_menu"]) && boolval($value["is_menu"])) ? boolval($value["is_menu"]) : FALSE);
			$is_update = ((isset($value["is_update"]) && boolval($value["is_update"])) ? boolval($value["is_update"]) : FALSE);
			$url = ((isset($value["url"]) && !empty($value["url"])) ? $value["url"] : NULL);
			$privilege_key = ((isset($value["privilege_key"]) && !empty($value["privilege_key"])) ? $value["privilege_key"] : NULL);
			$privilege_require = ((isset($value["privilege_require"]) && !empty($value["privilege_require"])) ? $value["privilege_require"] : NULL);
			$full_title = ((isset($value["full_title"]) && !empty($value["full_title"])) ? $value["full_title"] : NULL);
			$short_title = ((isset($value["short_title"]) && !empty($value["short_title"])) ? $value["short_title"] : NULL);
			$icon = ((isset($value["icon"]) && !empty($value["icon"])) ? $value["icon"] : NULL);
			$active_menu = ((isset($value["active_menu"]) && !empty($value["active_menu"])) ? $value["active_menu"] : array());
			$child = ((isset($value["child"]) && !empty($value["child"])) ? $value["child"] : NULL);
			$is_current = FALSE;
			$is_update_menu = FALSE;

			if ($is_active_menu_update && $is_update) {
				if (isset($active_menu, $active_menu_key) && !empty($active_menu_key) && !empty($active_menu) && count($active_menu) > 0) {
					if (in_array($active_menu_key, $active_menu)) {
						$is_update_menu = TRUE;
						$url = current_full_url();
					}
				}
			}

			if (($is_menu || $is_update_menu) && $CI->auth->is_privileged($privilege_key, $privilege_require)) {
				if (isset($active_menu, $active_menu_key) && !empty($active_menu_key) && !empty($active_menu) && count($active_menu) > 0) {
					if (in_array($active_menu_key, $active_menu)) {
						$is_current = TRUE;
					}
				}
				if (isset($child) && !empty($child)) {
?>
                    <li <?php echo (($is_current) ? 'class="active"' : NULL); ?>>
                        <a title="<?php echo ucwords($full_title); ?>">
                            <?php if ($icon) { ?>
                                <i class="<?php echo $icon; ?>"></i>
                            <?php
					}?>
                            <?php echo custom_excerpt(ucwords($full_title), SIDEBAR_TITLE_LENGTH); ?>
                            <span class="fa fa-chevron-down"></span>
                        </a>
                        <ul class="nav child_menu" <?php echo (($is_current) ? 'style="display: block;"' : NULL); ?>>
                            <?php display_menu_child_node($child); ?>
                        </ul>
                    </li>
                    <?php
				}
				else {
?>
                    <li <?php echo (($is_current) ? 'class="sub_menu current-page active"' : NULL); ?>>
                        <a title="<?php echo ucwords($full_title); ?>" href="<?php echo $url; ?>">
                            <?php if ($icon) { ?>
                                <i class="<?php echo $icon; ?>"></i>
                            <?php
					}?>
                            <?php echo custom_excerpt(ucwords($full_title), SIDEBAR_TITLE_LENGTH); ?>
                        </a>
                    </li>
                    <?php
				}
			}
		}
	}
}

function get_user_profile($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.*", "t2.*");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts t1');
		$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
		$CI->db->where('t1.uacc_id', $id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	return $return_data;
}

function get_salary_class_detail($sal_cl_id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($sal_cl_id) && !empty($sal_cl_id)) {
		$sql_select = array("t1.scls_title");
		$CI->db->select($sql_select);
		$CI->db->from('salary_classes t1');
		$CI->db->where('t1.scls_id', $sal_cl_id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	return $return_data;
}

function get_user_name($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("first_name", "last_name");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts');
		$CI->db->where('uacc_id', $id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
	}
	return $return_data;
}

function get_leave_detail($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$CI->db->select('*');
		$CI->db->from('leave_master');
		$CI->db->where('leav_id', $id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
		}
	}
	return $return_data;
}

function get_user_status($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.uacc_ext_join_status");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts_extrainfo t1');
		$CI->db->where('t1.uacc_id', $id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	return $return_data;
}
/* function get_probation_leave($id = NULL) {
 $CI = &get_instance();
 $return_data = array();
 if (isset($id) && !empty($id)) {
 $sql_select = array("t1.leaq_probation_leave");
 $CI->db->select($sql_select);
 $CI->db->from('leave_quarter t1');
 $CI->db->where('t1.leaq_uacc_fk', $id);
 $CI->db->where('t1.leaq_quarter', '0');
 $sql_query = $CI->db->get();
 if ($sql_query->num_rows() > 0) {
 $return_data = $sql_query->result_array();
 $return_data = $return_data[0];
 }
 }
 //echo $CI->db->last_query();
 return $return_data;
 } */
function get_probation_leave($id = NULL)
{ /**Get all probation user */
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.id", "t1.total_probation_leave");
		$CI->db->select($sql_select);
		$CI->db->from('leave_details t1');
		$CI->db->where('t1.uacc_id', $id);
		$CI->db->where('t1.is_probation', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	return $return_data;
}

function get_intern_leave($id = NULL)
{ /**Get all probation user */
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.id", "t1.total_intern_leave");
		$CI->db->select($sql_select);
		$CI->db->from('leave_details t1');
		$CI->db->where('t1.uacc_id', $id);
		$CI->db->where('t1.is_intern', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	return $return_data;
}

/**
 * Get the internship leave of the user 
 */

function get_internship_leave($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.total_intern_leave");
		$CI->db->select($sql_select);
		$CI->db->from('leave_details t1');
		$CI->db->where('t1.uacc_id', $id);
		$CI->db->where('t1.is_intern', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	return $return_data;
}


function getYearBasedData($startYear, $endYear)
{
	$returnData = array();
	$CI = & get_instance();

	$gener_start_date = $startYear . '-04-01 00:00:00'; //financial year start date from april
	$gener_ended_date = $endYear . '-03-31 23:59:59';
	$sql_select = array("t1.leav_id", "t1.leav_uacc_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days", "leav_primary_type");
	$CI->db->select($sql_select);
	$CI->db->where('t1.leav_is_delete', FALSE);
	$CI->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);

	$CI->db->group_start();

	$CI->db->group_start();
	$CI->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_PAID);
	$CI->db->or_where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_SICK);
	$CI->db->group_end();
	$CI->db->group_start();
	$CI->db->where('DATE(leav_start_date) >= ', $gener_start_date);
	$CI->db->where('DATE(leav_end_date) <= ', $gener_ended_date);
	$CI->db->group_end();

	$CI->db->group_end();

	$CI->db->from('leave_master t1');
	$CI->db->join('user_accounts t2', 't1.leav_uacc_id = t2.uacc_id', 'RIGHT');
	$CI->db->where('t2.uacc_active', TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$returnData = $sql_query->result_array();
	}
	return $returnData;
}

function getYearBasedLeaveType($uacc_id, $leave_type, $startYear, $endYear)
{
	$returnData = array();
	$CI = & get_instance();
	$leaveStatusArray = array(1, LEAVE_STATUS_APPROVE); //1= leave pending
	$gener_start_date = $startYear . '-04-01 00:00:00'; //financial year start date from april
	$gener_ended_date = $endYear . '-03-31 23:59:59';
	$sql_select = array("t1.leav_id", "t1.leav_uacc_id", "t1.leav_start_date", "t1.leav_end_date", "t1.leav_no_of_days", "t1.leav_primary_type", "t1.leav_status");
	$CI->db->select($sql_select);
	$CI->db->from('leave_master t1');
	$CI->db->where('t1.leav_uacc_id', $uacc_id);
	$CI->db->where('t1.leav_primary_type', $leave_type);
	$CI->db->where_in('t1.leav_status', $leaveStatusArray);
	$CI->db->where('t1.leav_is_delete', FALSE);
	$CI->db->group_start();
	$CI->db->where('DATE(t1.leav_start_date) >= ', $gener_start_date);
	$CI->db->where('DATE(t1.leav_end_date) <= ', $gener_ended_date);
	$CI->db->group_end();
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$returnData = $sql_query->result_array();
	}
	return $returnData;
}

function getLeaveData1($confirmation_date = NULL)
{ /* Get all leaves calculations data  */
	$CI = & get_instance();
	$return_data = array();
	if (isset($confirmation_date) && !empty($confirmation_date)) {
		$time = strtotime($confirmation_date);
		$month = date("m", $time);
		$date = date("d", $time);
		if ($date <= 15) {
			$sql_select = array("t1.paid_leave_before", "t1.sick_leave_before");
			$CI->db->select($sql_select);
			$CI->db->from('leave_preferences t1');
			$CI->db->where('t1.month', $month);
			$sql_query = $CI->db->get();
			if ($sql_query->num_rows() > 0) {
				$getData = $sql_query->row();
				$return_data['paidLeave'] = $getData->paid_leave_before;
				$return_data['sickLeave'] = $getData->sick_leave_before;
			}
		}
		else {
			$sql_select = array("t1.paid_leave_after", "t1.sick_leave_after");
			$CI->db->select($sql_select);
			$CI->db->from('leave_preferences t1');
			$CI->db->where('t1.month', $month);
			$sql_query = $CI->db->get();
			if ($sql_query->num_rows() > 0) {
				$getData = $sql_query->row();
				$return_data['paidLeave'] = $getData->paid_leave_after;
				$return_data['sickLeave'] = $getData->sick_leave_after;
			}
		}
	}
	return $return_data;
} /* End */

function get_confirmation_user()
{ /** Get confirmation user active list */
	$CI = & get_instance();
	$return_data = array();
	$array = array();
	$sql_select = array("t1.uacc_id");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts_extrainfo t1');
	$CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id');
	$CI->db->where('t1.uacc_ext_join_status', '1');
	$CI->db->where('t2.uacc_active', TRUE);
	$CI->db->where('t2.is_admin', FALSE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
		$count = 0;
		foreach ($return_data as $key => $value) {
			$array[$count] = $value['uacc_id'];
			$count++;
		}
	}
	return $array;
}

function get_user_all_leave_data($uacc_id = NULL, $startYear = NULL, $endYear = NULL)
{ /**get all leave in leave detail table */
	$CI = & get_instance();
	$return_data = array();
	$array = array();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('leave_details t1');
	if (isset($startYear) && !empty($startYear) && isset($endYear) && !empty($endYear)) {
		$CI->db->group_start();
		$CI->db->where('t1.start_year', $startYear);
		$CI->db->where('t1.end_year', $endYear);
		$CI->db->group_end();
	}
	$CI->db->where('t1.uacc_id', $uacc_id);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->row();
	}
	return $return_data;
}

function get_financial_year_leave($confirmation_date = NULL)
{ /**Get Financial Year */
	if (isset($confirmation_date) && !empty($confirmation_date)) {
		$financial_year = NULL;
		$date = date_create($confirmation_date);
		if (date_format($date, "m") >= 4) { //On or After April (FY is current year - next year)
			$financial_year = (date_format($date, "Y")) . '-' . (date_format($date, "Y") + 1);
		}
		else { //On or Before March (FY is previous year - current year)
			$financial_year = (date_format($date, "Y") - 1) . '-' . date_format($date, "Y");
		}
		return $financial_year;
	}
}

/** getDate = "2021-05" Get Financial Year */
function getFinancialYear($getMonth, $getYear)
{
	$financial_year = NULL;
	if (!empty($getMonth) && !empty($getYear)) {
		$date = date_create($getYear . "-" . $getMonth . "-01");
		if (date_format($date, "m") >= 4) { //On or After April (FY is current year - next year)
			$financial_year['start_year'] = (date_format($date, "Y"));
			$financial_year['end_year'] = (date_format($date, "Y") + 1);
		}
		else { //On or Before March (FY is previous year - current year)
			$financial_year['start_year'] = (date_format($date, "Y") - 1);
			$financial_year['end_year'] = date_format($date, "Y");
		}
	}
	return $financial_year;
}

function get_prob_user_usedleave($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.leaq_used_leave");
		$CI->db->select($sql_select);
		$CI->db->from('leave_quarter t1');
		$CI->db->where('t1.leaq_uacc_fk', $id);
		$CI->db->where('t1.leaq_quarter', '0');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$return_data = $return_data[0];
		}
	}
	//echo $CI->db->last_query();
	return $return_data;
}

function get_immidiate_reportsto($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($id) && !empty($id)) {
		$sql_select = array("t1.uacc_id");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts_extrainfo t1');
		$CI->db->where('t1.uacc_ext_report_to_uacc_fk', $id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	//echo $CI->db->last_query();
	return $return_data;
}

function get_prob_user()
{
	$CI = & get_instance();
	$return_data = array();
	$array = array();
	$sql_select = array("t1.uacc_id");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts_extrainfo t1');
	$CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id');
	$CI->db->where('t1.uacc_ext_join_status', '2');
	$CI->db->where('t2.uacc_active', TRUE);
	$CI->db->where('t2.is_admin', FALSE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
		$count = 0;
		foreach ($return_data as $key => $value) {
			$array[$count] = $value['uacc_id'];
			$count++;
		}
	}

	return $array;
}
/** GET Intern User */
function get_intern_user()
{
	$CI = & get_instance();
	$return_data = array();
	$array = array();
	$sql_select = array("t1.uacc_id");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts_extrainfo t1');
	$CI->db->join('user_accounts t2', 't1.uacc_id = t2.uacc_id');
	$CI->db->where('t1.uacc_ext_join_status', '3');
	$CI->db->where('t2.uacc_active', TRUE);
	$CI->db->where('t2.is_admin', FALSE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
		$count = 0;
		foreach ($return_data as $key => $value) {
			$array[$count] = $value['uacc_id'];
			$count++;
		}
	}
	return $array;
}

function get_user_used_sick_leave($id = NULL, $year = NULL, $leaveType = NULL)
{
	$CI = & get_instance();
	$quarter_start_date = DateTime::createFromFormat('Y-m-d', $year[0] . '-04-01');
	$quarter_end_date = DateTime::createFromFormat('Y-m-d', $year[1] . '-03-01');

	$return_data = array();
	if (isset($id) && !empty($id)) {
		$CI->db->select("*");
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where('t1.leav_uacc_id', $id);
		$CI->db->where('t1.leav_primary_type', $leaveType);
		$CI->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);

		$CI->db->group_start();

		$CI->db->group_start();
		$CI->db->where('t1.leav_start_date >=', $quarter_start_date->format('Y-m-d'));
		$CI->db->where('t1.leav_start_date <=', $quarter_end_date->format('Y-m-t'));
		$CI->db->group_end();

		$CI->db->or_group_start();
		$CI->db->where('t1.leav_end_date >=', $quarter_start_date->format('Y-m-d'));
		$CI->db->where('t1.leav_end_date <=', $quarter_end_date->format('Y-m-t'));
		$CI->db->group_end();

		$CI->db->group_end();

		$CI->db->from('leave_master t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}

	$total_leave_days = 0;
	if (isset($return_data) && !empty($return_data)) {
		foreach ($return_data as $key => $value) {
			$leave_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $value['leav_start_date']);
			$leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $value['leav_end_date']);

			$quarter_end_date1 = $quarter_end_date->format('Y-m-t');
			$quarter_end_date2 = DateTime::createFromFormat('Y-m-d', $quarter_end_date1);

			if (($leave_start_date <= $quarter_start_date) && ($leav_end_date >= $quarter_start_date)) {
				$data = "start qurter leave";
				$total_leave_days += leaveDaysCount($quarter_start_date->format('Y-m-d'), $leav_end_date->format('Y-m-d'));
			}
			else if (($leave_start_date <= $quarter_end_date2) && ($leav_end_date >= $quarter_end_date2)) {
				$data = "end qurter leave";
				$total_leave_days += leaveDaysCount($leave_start_date->format('Y-m-d'), $quarter_end_date1);
			}
			else {
				$total_leave_days += $value['leav_no_of_days'];
			}
		}
	}
	return $total_leave_days;
}

/** user used applied and approved leave coming */
function get_user_used_paid_sick_leave($id = NULL, $year = NULL, $leaveType = NULL, $leav_id = NULL)
{
	$CI = & get_instance();
	$quarter_start_date = DateTime::createFromFormat('Y-m-d', $year[0] . '-04-01');
	$quarter_end_date = DateTime::createFromFormat('Y-m-d', $year[1] . '-03-01');
	$in_leave_data = array(1, 2);

	$return_data = array();
	if (isset($id) && !empty($id)) {
		$CI->db->select("*");
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where('t1.leav_uacc_id', $id);
		$CI->db->where('t1.leav_primary_type', $leaveType);
		$CI->db->where_in('t1.leav_status', $in_leave_data); //apply and approve leave coming

		/** User applied leave id not in */
		if (!empty($leav_id)) {
			$leave_id_not_id = array($leav_id);
			$CI->db->where_not_in('t1.leav_id', $leave_id_not_id);
		}
		$CI->db->group_start();

		$CI->db->group_start();
		$CI->db->where('t1.leav_start_date >=', $quarter_start_date->format('Y-m-d'));
		$CI->db->where('t1.leav_start_date <=', $quarter_end_date->format('Y-m-t'));
		$CI->db->group_end();

		$CI->db->or_group_start();
		$CI->db->where('t1.leav_end_date >=', $quarter_start_date->format('Y-m-d'));
		$CI->db->where('t1.leav_end_date <=', $quarter_end_date->format('Y-m-t'));
		$CI->db->group_end();

		$CI->db->group_end();

		$CI->db->from('leave_master t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}

	$total_leave_days = 0;
	if (isset($return_data) && !empty($return_data)) {
		foreach ($return_data as $key => $value) {
			$leave_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $value['leav_start_date']);
			$leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $value['leav_end_date']);

			$quarter_end_date1 = $quarter_end_date->format('Y-m-t');
			$quarter_end_date2 = DateTime::createFromFormat('Y-m-d', $quarter_end_date1);

			if (($leave_start_date <= $quarter_start_date) && ($leav_end_date >= $quarter_start_date)) {
				$data = "start qurter leave";
				$total_leave_days += leaveDaysCount($quarter_start_date->format('Y-m-d'), $leav_end_date->format('Y-m-d'));
			}
			else if (($leave_start_date <= $quarter_end_date2) && ($leav_end_date >= $quarter_end_date2)) {
				$data = "end qurter leave";
				$total_leave_days += leaveDaysCount($leave_start_date->format('Y-m-d'), $quarter_end_date1);
			}
			else {
				$total_leave_days += $value['leav_no_of_days'];
			}
		}
	}
	return $total_leave_days;
}

function get_user_used_probation_leave($id = NULL, $leaveType = NULL)
{
	$CI = & get_instance();
	$return_data = intval(0);
	if (isset($id) && !empty($id)) {
		$CI->db->select("sum(leav_no_of_days) as used_probation_leave");
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where('t1.leav_uacc_id', $id);
		$CI->db->where('t1.leav_primary_type', $leaveType);
		$CI->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
		$CI->db->from('leave_master t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
			$total_leave_days = $return_data->used_probation_leave;
		}
	}
	return $total_leave_days;
}
/**
 * Get user total used internship leave
 */
function get_user_used_internship_leave($id = NULL, $leaveType = NULL)
{
	$CI = & get_instance();
	$return_data = intval(0);
	if (isset($id) && !empty($id)) {
		$CI->db->select("sum(leav_no_of_days) as used_internship_leave");
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where('t1.leav_uacc_id', $id);
		$CI->db->where('t1.leav_primary_type', $leaveType);
		$CI->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);
		$CI->db->from('leave_master t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->row();
			$total_leave_days = $return_data->used_internship_leave;
		}
	}
	return $total_leave_days;
}

function get_user_used_comp_leave($id = NULL, $month = NULL, $year = NULL)
{
	$CI = & get_instance();

	$quarter_start_date = DateTime::createFromFormat('Y-m-d', $year . '-' . $month . '-01');
	$quarter_end_date = DateTime::createFromFormat('Y-m-d', $year . '-' . $month . '-01');

	$return_data = array();
	if (isset($id) && !empty($id)) {
		$CI->db->select("*");
		$CI->db->where('t1.leav_is_delete', FALSE);
		$CI->db->where('t1.leav_uacc_id', $id);
		$CI->db->where('t1.leav_primary_type', LEAVE_PRIMARY_TYPE_COMPOSITION);
		$CI->db->where('t1.leav_status', LEAVE_STATUS_APPROVE);

		$CI->db->group_start();

		$CI->db->group_start();
		$CI->db->where('t1.leav_start_date >=', $quarter_start_date->format('Y-m-d'));
		$CI->db->where('t1.leav_start_date <=', $quarter_end_date->format('Y-m-t'));
		$CI->db->group_end();

		$CI->db->or_group_start();
		$CI->db->where('t1.leav_end_date >=', $quarter_start_date->format('Y-m-d'));
		$CI->db->where('t1.leav_end_date <=', $quarter_end_date->format('Y-m-t'));
		$CI->db->group_end();

		$CI->db->group_end();

		$CI->db->from('leave_master t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}

	$total_leave_days = 0;
	if (isset($return_data) && !empty($return_data)) {
		foreach ($return_data as $key => $value) {
			$leave_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $value['leav_start_date']);
			$leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $value['leav_end_date']);

			$quarter_end_date1 = $quarter_end_date->format('Y-m-t');
			$quarter_end_date2 = DateTime::createFromFormat('Y-m-d', $quarter_end_date1);

			if (($leave_start_date <= $quarter_start_date) && ($leav_end_date >= $quarter_start_date)) {
				$data = "start qurter leave";
				$total_leave_days += leaveDaysCount($quarter_start_date->format('Y-m-d'), $leav_end_date->format('Y-m-d'));
			}
			else if (($leave_start_date <= $quarter_end_date2) && ($leav_end_date >= $quarter_end_date2)) {
				$data = "end qurter leave";
				$total_leave_days += leaveDaysCount($leave_start_date->format('Y-m-d'), $quarter_end_date1);
			}
			else {
				$total_leave_days += $value['leav_no_of_days'];
			}
		}
	}
	return $total_leave_days;
///return $CI->db->last_query();
}

function get_all_active_users_name_map()
{
	$CI = & get_instance();
	$return_data = array();
	$CI->db->select("t1.uacc_id", "t1.first_name", "t1.last_name");
	$CI->db->from('user_accounts t1');
	$CI->db->where('t1.uacc_active', TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		foreach ($sql_query->result_array() as $row) {
			$return_data[$row["uacc_id"]] = $row["first_name"] . " " . $row["last_name"];
		}
	}
	return $return_data;
}

function get_all_salary_class_name_map()
{
	$CI = & get_instance();
	$return_data = array();
	$CI->db->select("t1.scls_id", "t1.scls_title");
	$CI->db->from('salary_classes t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		foreach ($sql_query->result_array() as $row) {
			$return_data[$row["scls_id"]] = $row["scls_title"];
		}
	}
	return $return_data;
}

function get_user_active_list($id = NULL, $isReporting = false)
{
	$CI = & get_instance();
	$return_data = array();

	$sql_select = array("t1.*", "t2.*",
		"t3.dept_id", "t3.dept_name",
		"t4.desg_id", "t4.desg_name"
	);
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
	$CI->db->join('user_dept t3', 't2.uacc_ext_dept_id = t3.dept_id', "left");
	$CI->db->join('user_desg t4', 't2.uacc_ext_designation = t4.desg_id', "left");
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->order_by('t1.first_name', 'ASC'); //24-08-18
	$CI->db->order_by('t1.last_name', 'ASC'); //24-08-18
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.uacc_id', $id); // 10-01-18
	}
	if ($isReporting == false) {
		$CI->db->where('t1.is_admin', FALSE);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function countWeekendDays($start, $end)
{
	/*
	 * The function returns the no. of business days between two dates and it skips the holidays
	 * http://stackoverflow.com/questions/2958693/calculating-the-number-of-saturdays-and-sundays
	 */
	$iter = 24 * 60 * 60; // whole day in seconds
	$count = 0; // keep a count of Sats & Suns
	for ($i = $start; $i <= $end; $i = $i + $iter) {
		//if (Date('D', $i) == 'Sat' || Date('D', $i) == 'Sun') {
		if (Date('D', $i) == 'Sun') {
			$count++;
		}
	}
	return $count;
}

function get_weekend($start_time = null, $end_time = null)
{

	$start_time = new DateTime($start_time . "00:00:00");
	$end_time = new DateTime($end_time . " 23:59:59");
	/* $two = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	 $fourth = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y")))); */

	/**All satruday off expect last saturday of month start code*/
	$first = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$second = intval(date('d', strtotime("second sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$third = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fourth = intval(date('d', strtotime("fourth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fifth = intval(date('d', strtotime("fifth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	/**End code*/

	$selected_month = $start_time->format("m");
	$selected_year = $start_time->format("Y");

	/**Count total saturday in specific month */
	$count_month_saturday = total_saturdays_month($selected_month, $selected_year);
	/**End code */

	$weekend_counter = 0;

	for ($i = $start_time; $i <= $end_time; $i->add(new DateInterval('P1D'))) {
		if (intval($i->format('w')) === intval(0)) {
			$weekend_counter += 1;
		}
		if (intval($i->format('w')) === intval(6)) {
			if ((intval($i->format('d')) === $first) || (intval($i->format('d')) === $second) || (intval($i->format('d')) === $third)) {
				$weekend_counter += 1;
			}

			/**if five saturday in month then fourth saturday will be off */
			if ($count_month_saturday == 5 && (intval($i->format('d')) === $fourth)) {
				$weekend_counter += 1;
			}
		}
	}
	return $weekend_counter;
}

function get_days_between_dates($start_time = null, $end_time = null)
{
	$start_time = new DateTime($start_time . "00:00:00");
	$end_time = new DateTime($end_time . " 23:59:59");
	$weekend_counter = 0;
	for ($i = $start_time; $i <= $end_time; $i = $i->add(new DateInterval('P1D'))) {
		$weekend_counter += 1;
	}
	return $weekend_counter;
}

function get_user_active_short_list($id = NULL, $where = array(), $or_where = array(), $where_in = array(), $or_where_in = array(), $where_not_in = array())
{
	$CI = & get_instance();
	$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.uacc_username", "t1.uacc_email", "t1.hrm_card_id");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->order_by('t1.first_name', 'asc');
	$CI->db->order_by('t1.last_name', 'asc');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.uacc_id', $id);
	}
	if (isset($where) && !empty($where)) {
		$CI->db->where($where);
	}
	if (isset($or_where) && !empty($or_where)) {
		$CI->db->or_where($or_where);
	}
	if (isset($where_in) && !empty($where_in)) {
		$CI->db->where_in('t1.uacc_id', $where_in);
	}
	if (isset($or_where_in) && !empty($or_where_in)) {
		$CI->db->or_where_in($or_where_in);
	}
	if (isset($where_not_in) && !empty($where_not_in)) {
		$CI->db->where_not_in('uacc_id', $where_not_in);
	}
	$result = $CI->db->get()->result_array();
	return $result;
}

function is_admin_modrater()
{
	$CI = & get_instance();
	$is_admin = $CI->auth->is_admin();
	$group_id = $CI->config->item("ugrp_2_id");
	$current_user = $CI->load->get_var("current_user");
	$user_session = $CI->session->userdata($CI->config->item('session_name'));
	$return_value = FALSE;
	if (($CI->auth->is_logged_in()) && $is_admin) {
		$return_value = TRUE;
	}
	return $return_value;
}

function send_email_dynamic($email_data = NULL)
{
	$CI = & get_instance();
	$CI->load->library('email');

	$email_to = ((isset($email_data["to"]) && !is_null($email_data["to"])) ? $email_data["to"] : NULL);
	$email_cc = ((isset($email_data["cc"]) && !is_null($email_data["cc"])) ? $email_data["cc"] : NULL);
	$email_bcc = ((isset($email_data["bcc"]) && !is_null($email_data["bcc"])) ? $email_data["bcc"] : NULL);
	$email_subject = ((isset($email_data["subject"]) && !is_null($email_data["subject"])) ? $email_data["subject"] : NULL);
	$email_message = ((isset($email_data["message"]) && !is_null($email_data["message"])) ? $email_data["message"] : NULL);
	$email_attach = ((isset($email_data["attach"]) && !is_null($email_data["attach"])) ? $email_data["attach"] : NULL);

	if (empty($email_to) || empty($email_message) || !$CI->email->load_custom_config()) {
		return FALSE;
	}

	//$message = $CI->load->view($template, $data, TRUE);
	$email_setting = $CI->config->item("email");
	$preference = get_preference_setting();
	$SMTP_from_name = $preference['SMTP_from_name'];
	$smtp_reply_mail = $preference['smtp_reply_mail'];

	// $CI->email->initialize(array('mailtype' => $email_setting['email_type']));
	// $CI->email->set_newline("\r\n");
	// //$CI->email->set_crlf("\r\n");
	// $CI->email->from($smtp_reply_mail, $SMTP_from_name);
	$CI->email->to($email_to);
	if (isset($email_cc) && !empty($email_cc)) {
		$CI->email->cc($email_cc);
	}
	if (isset($email_bcc) && !empty($email_bcc)) {
		$CI->email->bcc($email_bcc);
	}
	$CI->email->subject($email_subject . " - " . $SMTP_from_name);
	if (isset($email_attach) && !empty($email_attach)) {
		$CI->email->attach($email_attach);
	}
	$CI->email->message($email_message);
	return $CI->email->send();
}

function send_email_test($email_data = NULL)
{
	$CI = & get_instance();
	$CI->load->library('email');

	$email_to = ((isset($email_data["to"]) && !is_null($email_data["to"])) ? $email_data["to"] : NULL);
	$email_cc = ((isset($email_data["cc"]) && !is_null($email_data["cc"])) ? $email_data["cc"] : NULL);
	$email_bcc = ((isset($email_data["bcc"]) && !is_null($email_data["bcc"])) ? $email_data["bcc"] : NULL);
	$email_subject = ((isset($email_data["subject"]) && !is_null($email_data["subject"])) ? $email_data["subject"] : NULL);
	$email_message = ((isset($email_data["message"]) && !is_null($email_data["message"])) ? $email_data["message"] : NULL);

	if (empty($email_to) || empty($email_message)) {
		return FALSE;
	}

	//$message = $CI->load->view($template, $data, TRUE);
	$email_setting = $CI->config->item("email");

	$CI->email->clear(TRUE);
	$CI->email->set_newline("\r\n");

	$config['smtp_host'] = strval($email_data['SMTP_host']);
	$config['smtp_user'] = strval($email_data['SMTP_username']);
	$config['smtp_pass'] = strval($email_data['SMTP_password']);
	$config['smtp_port'] = strval($email_data['SMTP_Port']);
	$config['smtp_crypto'] = strtolower(strval($email_data['SMTP_Security']));
	$CI->email->initialize($config);

	$CI->email->from($email_data['smtp_reply_mail'], ucfirst($email_data['SMTP_from_name']));
	$CI->email->to($email_to);
	if (isset($email_cc) && !empty($email_cc)) {
		$CI->email->cc($email_cc);
	}
	if (isset($email_bcc) && !empty($email_bcc)) {
		$CI->email->bcc($email_bcc);
	}
	$CI->email->subject($email_subject . " - " . $email_data['SMTP_from_name']);
	$CI->email->message($email_message);
	return $CI->email->send();
}
function get_preference_setting($id = NULL)
{
	$CI = & get_instance();
	$return_data = '';

	$sql_select = array("*");
	$CI->db->select($sql_select);
	$CI->db->where('pref_is_active', TRUE);
	$CI->db->where('pref_id', 1);
	$CI->db->from('preferences');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
		$return_data = $return_data[0];
	}
	return $return_data;
}

function get_holiday_list($start_time = null, $end_time = null)
{
	$CI = & get_instance();
	$return_data = '';

	$sql_select = array('hldm_date', 'hldm_title', 'hldm_message');
	$CI->db->select($sql_select);
	if (isset($start_time) && !empty($start_time)) {
		$CI->db->where('hldm_date >=', $start_time);
	}
	if (isset($end_time) && !empty($end_time)) {
		$CI->db->where('hldm_date <=', $end_time);
	}
	$CI->db->where('hldm_is_active', TRUE);
	$CI->db->from('holiday_master');
	$sql_query = $CI->db->get();
	//echo $CI->db->last_query();exit;
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

/* function get_holiday_list_timetrack($start_time = null, $end_time = null) {
 $CI = &get_instance();
 
 $temp_req_view_month = DateTime::createFromFormat('Y-m-d', $start_time);
 $temp_start_time = $temp_req_view_month->format("Y-m-01");
 $temp_end_time = $temp_req_view_month->format("Y-m-t");
 $start_time_date = new DateTime($temp_start_time . "00:00:00");
 $end_time_date = new DateTime($temp_end_time . " 23:59:59");
 $last_sat = intval(date('d', strtotime("last sat of " . $start_time_date->format("F") . " " . $start_time_date->format("Y"))));
 $last_sat_date = $temp_req_view_month->format("Y-m-".$last_sat);
 $sql_select = array('hldm_date', 'hldm_title', 'hldm_message');
 $CI->db->select($sql_select);
 if (isset($start_time) && !empty($start_time)) {
 $CI->db->where('hldm_date >=', $start_time);
 }
 if (isset($end_time) && !empty($end_time)) {
 $CI->db->where('hldm_date <=', $end_time);
 }
 if (isset($last_sat_date) && !empty($last_sat_date)) {
 $CI->db->where_not_in('hldm_date', $last_sat_date);
 }
 $CI->db->where('hldm_is_active', TRUE);
 $CI->db->from('holiday_master');
 $sql_query = $CI->db->get();
 //echo $CI->db->last_query();exit;
 if ($sql_query->num_rows() > 0) {
 $return_data = $sql_query->result_array();
 }
 return $return_data;
 } */

/*******************QUIZ FUNCTIONS***********************************************************/
function get_all_question_category($ai = FALSE)
{
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	if ($ai) {
		$CI->db->where('t1.is_active', true);
	}
	$CI->db->from('question_category_mstr t1');
	$result = $CI->db->get()->result_array();
	return $result;

}

function get_all_question_detail($id = NULL)
{
	$result = array();
	$CI = & get_instance();

	$sql_select = array("t1.*", 't2.*');
	$CI->db->select($sql_select);
	$CI->db->from('questions_mstr t1');
	$CI->db->join('question_category_mstr t2', 't1.technology = t2.cat_id', "inner");
	$CI->db->where('t1.state', TRUE);
	$CI->db->where('t2.is_active', true);
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.id', $id);
	}
	if (isset($where) && !empty($where)) {
		$CI->db->where($where);
	}

	// question_detail

	$result['question_detail'] = $CI->db->get()->result_array();
	$sql_select = array('t1.*');
	$CI->db->select($sql_select);
	$CI->db->from('options t1');
	$CI->db->join('questions_mstr t4', 't4.id = t1.question_id', "inner");
	$CI->db->where('t4.state', TRUE);
	if (isset($id) && !empty($id)) {
		$CI->db->where('t4.id', $id);
	}
	$result['option_detail'] = $CI->db->get()->result_array();

	// answer_detail
	$sql_select = array('t1.*');
	$CI->db->select($sql_select);
	$CI->db->from('answers_mstr t1');
	$CI->db->join('questions_mstr t4', 't4.id = t1.question_id', "inner");
	$CI->db->where('t4.state', TRUE);
	if (isset($id) && !empty($id)) {
		$CI->db->where('t4.id', $id);
	}
	$result['answer_detail'] = $CI->db->get()->result_array();

	return $result;
}

function get_question_by_category($catid = NULL)
{
	//echo $catid;exit;
	$result = array();
	$CI = & get_instance();

	$sql_select = array("t1.*", 't2.*');
	$CI->db->select($sql_select);
	$CI->db->from('questions_mstr t1');
	$CI->db->join('question_category_mstr t2', 't1.technology = t2.cat_id', "inner");
	$CI->db->where('t1.state', TRUE);
	if (isset($catid) && !empty($catid)) {
		$CI->db->where('t1.technology', $catid);
	}

	$result['question_detail'] = $CI->db->get()->result_array();
	//echo $CI->db->last_query();exit;
	return $result;

}

function get_specific_que_category($cat_id = NULL, $ai = FALSE)
{
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('question_category_mstr t1');
	if (isset($cat_id) && !empty($cat_id)) {
		$CI->db->where('t1.cat_id', $cat_id);

	}
	if ($ai) {
		$CI->db->where('t1.is_active', true);
	}

	$result = $CI->db->get()->result_array();
	//echo $CI->db->last_query();exit;
	return $result;
}

function get_apt_que_category($cat_type = NULL, $ai = FALSE)
{
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('question_category_mstr t1');
	$CI->db->where('t1.cat_type', $cat_type);
	if (isset($cat_id) && !empty($cat_id)) {
		$CI->db->where('t1.cat_id', $cat_id);

	}
	if ($ai) {
		$CI->db->where('t1.is_active', true);
	}

	$result = $CI->db->get()->result_array();
	//echo $CI->db->last_query();exit;
	return $result;
}

function checkbycategname1($name = NULL, $catid = NULL)
{
	$return_value = "0";
	if (isset($name)) {
		$CI = & get_instance();
		$CI->db->where('category_name', $name);

		$CI->db->where('cat_id !=', $catid);
		if ($CI->db->count_all_results('question_category_mstr') > 0) {
			$return_value = "1";
		}
	}
	//echo $CI->db->last_query();exit;
	return $return_value;
}

function user_login($username = NULL, $password = NULL)
{
	$result = array();
	$CI = & get_instance();

	$sql_select = array("t1.*", 't2.*');
	$CI->db->select($sql_select);
	$CI->db->from('candidate t1');
	$CI->db->join('invite_master t2', 't1.cand_id = t2.cand_id', "left");
	$CI->db->where('t1.cand_user_name', $username);
	$CI->db->where('t1.random_pwd', $password);
	$CI->db->where('t1.cand_is_delete', FALSE);
	$CI->db->where('t2.is_invited', "1");
	$CI->db->where('t2.is_attempt', "0");

	$result = $CI->db->get()->result_array();
	//echo $CI->db->last_query();exit;
	return $result;

}

function get_inviteId($userid = NULL, $catid = FALSE)
{
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('invite_master t1');
	$CI->db->where('t1.ques_category_id', $catid);
	$CI->db->where('t1.cand_id', $userid);
	$CI->db->where('t1.is_attempt', 0);

	$result = $CI->db->get()->result_array();
	//echo $CI->db->last_query();exit;
	return $result;
}

function get_uname_by_randompwd($id = NULL)
{
	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.cand_user_name");
	$CI->db->select($sql_select);
	$CI->db->from('candidate t1');
	$CI->db->where('t1.random_pwd', $id);

	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function get_candidate_data($id = NULL)
{
	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('candidate t1');
	$CI->db->where('t1.cand_id', $id);

	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function get_work_exp($id = NULL, $current_wx_id = NULL)
{
	//echo $catid;exit;
	$return_data = array();
	$CI = & get_instance();

	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('work_expierance_mstr t1');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.uacc_id', $id);
	}
	if (isset($current_wx_id) && !empty($current_wx_id)) {
		$CI->db->where('t1.exp_id', $current_wx_id);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;

}

function get_qualification($id = NULL, $current_qu_id = NULL)
{
	//echo $catid;exit;
	$return_data = array();
	$CI = & get_instance();

	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('education_qualification_mstr t1');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.uacc_id', $id);
	}
	if (isset($current_qu_id) && !empty($current_qu_id)) {
		$CI->db->where('t1.edu_id', $current_qu_id);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;

}

function get_credentials($id = NULL)
{
	//echo $catid;exit;
	$return_data = array();
	$CI = & get_instance();

	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('user_credentials t1');
	$CI->db->where('t1.uacc_id', $id);

	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;

}

function get_question_by_candid($candid = NULL)
{
	//echo $catid;exit;
	$result = array();
	$CI = & get_instance();

	$sql_select = array("t1.*", 't2.*', 't3.*');
	$CI->db->select($sql_select);
	$CI->db->from('questions_mstr t1');
	$CI->db->join('exam_result t2', 't1.id = t2.question_id', "left");
	$CI->db->join('answers_mstr t3', 't1.id = t3.question_id', "right");
	$CI->db->where('t2.cand_id', $candid);
	/*if (isset($catid) && !empty($catid)) {
	 $CI->db->where('t1.technology', $catid);
	 }*/

	$result = $CI->db->get()->result_array();
	//echo $CI->db->last_query();exit;
	return $result;

}
/********************************************************************************************/
//COUNT LEAVE DAY BETWEEN DATES
/***function make comment because on every new year week of month get error**/
/*function weekOfMonth($date) {
 $firstOfMonth = strtotime(date("Y-m-01", $date));
 return intval(date("W", $date)) - intval(date("W", $firstOfMonth)) + 1;
 }*/
/*******https://stackoverflow.com/questions/32615861/get-week-number-in-month-from-date-in-php/32624747*****/
function weekOfMonth($date)
{
	//Get the first day of the month.
	$firstOfMonth = strtotime(date("Y-m-01", $date));
	//Apply above formula.
	return weekOfYear($date) - weekOfYear($firstOfMonth) + 1;
}
function weekOfYear($date)
{
	$weekOfYear = intval(date("W", $date));
	if (date('n', $date) == "1" && $weekOfYear > 51) {
		// It's the last week of the previos year.
		$weekOfYear = 0;
	}
	return $weekOfYear;
}
function leaveDaysCount($startdate, $endDate)
{
	$events = array();
	$total = 0;
	$leav_no_of_days = 0;
	$total_no_of_holidays = 0;
	$from_date = date("Y-m-d", strtotime($startdate));
	$to_date = date("Y-m-d", strtotime($endDate));
	$month_pass = date("m-Y", strtotime($startdate));

	$holidays_list = get_holiday_list($from_date, $to_date);
	$working_day = get_working_days_from_table($month_pass);
	$holidays = array();
	if (isset($holidays_list) && !empty($holidays_list) && count($holidays_list)) {
		foreach ($holidays_list as $value) {
			$hldm_date = new DateTime($value['hldm_date']);
			$holidays[] = $hldm_date->format("Y-m-d");
		}
	}

	for ($j = $from_date; $j <= $to_date; ) {
		$leav_no_of_days++;
		$week_day = weekOfMonth(strtotime($j));
		$dates = date('Y-m-d', strtotime($j));
		$dt = new DateTime($dates);
		$daydate = $dt->format('l');
		if ($daydate == 'Sunday') {
			$daydate = 0;
		}
		else if ($daydate == 'Monday') {
			$daydate = 1;
		}
		else if ($daydate == 'Tuesday') {
			$daydate = 2;
		}
		else if ($daydate == 'Wednesday') {
			$daydate = 3;
		}
		else if ($daydate == 'Thursday') {
			$daydate = 4;
		}
		else if ($daydate == 'Friday') {
			$daydate = 5;
		}
		else {
			$daydate = 6;
		}
		/*echo '<br>' . $week_day . '<br>';
		 print_r($dt);*/

		$temp_firstDay = new DateTime(date('Y-m-01', strtotime($j)));
		$temp_firstDay = $temp_firstDay->format('l');
		if ($temp_firstDay == 'Sunday') {
			if ($daydate != 'Sunday') {
				$week_day = $week_day - 1;
			}
		}
		if ($week_day == 1) {
			if ($daydate == 6) {
				$total++;
				$date_details = $dates;
				$e2 = array();
				$e2['title'] = 'First Saturday ';
				$e2['start'] = $date_details;
				array_push($events, $e2);
			}
		}

		if ($week_day == 2) {
			if ($daydate == 6) {
				$total++;
				$date_details = $dates;
				$e12 = array();
				$e12['title'] = 'Second Saturday ';
				$e12['start'] = $date_details;
				array_push($events, $e12);
			}
		}

		if ($week_day == 3) {
			if ($daydate == 6) {
				$total++;
				$date_details = $dates;
				$e3 = array();
				$e3['title'] = 'Third Saturday ';
				$e3['start'] = $date_details;
				array_push($events, $e3);
			}
		}

		/**Count total saturday in specific month */
		$selected_month = date("m", strtotime($startdate));
		$selected_year = date("Y", strtotime($endDate));
		$count_month_saturday = total_saturdays_month($selected_month, $selected_year);

		/** If fifth saturday of month then count forth saturday holiday */
		if ($count_month_saturday == 5) {
			if ($week_day == 4) {
				if ($daydate == 6) {
					$total++;
					$date_details = $dates;
					$e13 = array();
					$e13['title'] = 'Fourth Saturday ';
					$e13['start'] = $date_details;
					array_push($events, $e13);
				}
			}
		}
		/**End code */

		if ($daydate == 0) {
			$total++;
			$date_details = $dates;
			$e4 = array();
			$e4['title'] = 'Sunday';
			$e4['start'] = $date_details;
			array_push($events, $e4);
		}
		// get total holiday between this date
		if (in_array($dates, $holidays)) {
			$total++;
			$date_details = $dates;
			$e4 = array();
			$e4['title'] = 'Holiday';
			$e4['start'] = $date_details;
			array_push($events, $e4);
		}
		// get check working day between this date
		if (in_array($dates, $working_day)) {
			$total--;
			$date_details = $dates;
			$e4 = array();
			$e4['title'] = 'Working Day';
			$e4['start'] = $date_details;
		//array_push($events, $e4);
		}
		$j = date('Y-m-d', strtotime($j . ' +1 day'));
	}
	//echo 'total first saturday, third saturday,sunday and holidays:' . $total;exit;
	$leav_no_of_days = $leav_no_of_days - $total;
	return $leav_no_of_days;
}

/**User Birthdate Lwp */
function userConvertBdayInPaid($uacc_id = NULL, $generate_m = NULL, $generate_y = NULL)
{
	$CI = & get_instance();
	$getUserData = get_user_active_list($uacc_id); //Get user birthdate.
	$userBirthDate = $getUserData[0]['uacc_dob']; //get user birthdate.
	if ($userBirthDate) {
		$userBirthDateFormate = date("m-d", strtotime($userBirthDate)); //User birthdate convert
		$userBirthdateFinal = $generate_y . "-" . $userBirthDateFormate;

		$CI->db->select('*');
		$CI->db->from('leave_master');
		$CI->db->where("leav_uacc_id", $uacc_id);
		$CI->db->where("leav_status", LEAVE_STATUS_APPROVE);
		$CI->db->where('leav_is_delete', FALSE);
		$CI->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_BIRTHDAY);
		$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
		$CI->db->where($where);
		$temp_leave_data1 = $CI->db->get(); //get users approve birthday.
		if ($temp_leave_data1->num_rows() > 0) {
			$leaveStatusArray = array(LEAVE_PRIMARY_TYPE_PAID, LEAVE_PRIMARY_TYPE_PROBATION);
			$CI->db->select('leav_id, leav_uacc_id');
			$CI->db->from('leave_master');
			$CI->db->where("leav_uacc_id", $uacc_id);
			$CI->db->where("leav_status", LEAVE_STATUS_APPROVE);
			$CI->db->where_in("leav_primary_type", $leaveStatusArray);
			$CI->db->where('leav_is_delete', FALSE);
			$CI->db->where('leav_start_date >=', $userBirthdateFinal);
			$CI->db->where('leav_end_date <=', $userBirthdateFinal);
			$getSystemData = $CI->db->get(); //get user birthday less hours paid leaves.

			if ($getSystemData->num_rows() > 0) {
				$getDataToUpdate = $getSystemData->row();
				$leaveId = $getDataToUpdate->leav_id;
				$leaveUaccId = $getDataToUpdate->leav_uacc_id;
				$date = date_create($userBirthdateFinal);
				$reasonDate = date_format($date, "j M, Y");

				//convert paid leave non birthday to added LWP leave.
				$leave_data = array(
					"leav_id" => $leaveId,
					"leav_uacc_id" => $leaveUaccId,
					"leav_reason" => "Less hours lwp leave added by " . $CI->config->item('system_name') . " for " . $reasonDate,
					"leav_primary_type" => intval(LEAVE_PRIMARY_TYPE_LWP),
					"is_not_lwp" => intval(1),
					"leav_type_system" => intval(0),
					"leav_updated_date" => date("Y-m-d H:i:s"),
				);

				$CI->db->where('leav_id', $leaveId);
				$CI->db->update('leave_master', $leave_data);
			}
		}
	}
} /**End */

/**User Anniversary Lwp */
function userConvertAnniInPaid($uacc_id = NULL, $generate_m = NULL, $generate_y = NULL)
{
	$CI = & get_instance();
	$getUserData = get_user_active_list($uacc_id); //Get user anniversary.
	$userAnniDate = $getUserData[0]['uacc_anniversary_dt']; //get user anniversary.
	if ($userAnniDate) {
		$userAnniDateFormate = date("m-d", strtotime($userAnniDate)); //User anniversary convert
		$userAnniFinal = $generate_y . "-" . $userAnniDateFormate;

		$CI->db->select('*');
		$CI->db->from('leave_master');
		$CI->db->where("leav_uacc_id", $uacc_id);
		$CI->db->where("leav_status", LEAVE_STATUS_APPROVE);
		$CI->db->where('leav_is_delete', FALSE);
		$CI->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_ANNIVERSARY);
		$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
		$CI->db->where($where);
		$temp_leave_data1 = $CI->db->get(); //get users approve anniversary.
		if ($temp_leave_data1->num_rows() > 0) {
			$leaveStatusArray = array(LEAVE_PRIMARY_TYPE_PAID, LEAVE_PRIMARY_TYPE_PROBATION);
			$CI->db->select('leav_id, leav_uacc_id');
			$CI->db->from('leave_master');
			$CI->db->where("leav_uacc_id", $uacc_id);
			$CI->db->where("leav_status", LEAVE_STATUS_APPROVE);
			$CI->db->where_in("leav_primary_type", $leaveStatusArray);
			$CI->db->where('leav_is_delete', FALSE);
			$CI->db->where('leav_start_date >=', $userAnniFinal);
			$CI->db->where('leav_end_date <=', $userAnniFinal);
			$getSystemData = $CI->db->get(); //get user anniversary less hours paid leaves.

			if ($getSystemData->num_rows() > 0) {
				$getDataToUpdate = $getSystemData->row();
				$leaveId = $getDataToUpdate->leav_id;
				$leaveUaccId = $getDataToUpdate->leav_uacc_id;
				$date = date_create($userAnniFinal);
				$reasonDate = date_format($date, "j M, Y");

				//convert paid leave non anniversary to added LWP leave.
				$leave_data = array(
					"leav_id" => $leaveId,
					"leav_uacc_id" => $leaveUaccId,
					"leav_reason" => "Less hours lwp leave added by " . $CI->config->item('system_name') . " for " . $reasonDate,
					"leav_primary_type" => intval(LEAVE_PRIMARY_TYPE_LWP),
					"is_not_lwp" => intval(1),
					"leav_type_system" => intval(0),
					"leav_updated_date" => date("Y-m-d H:i:s"),
				);

				$CI->db->where('leav_id', $leaveId);
				$CI->db->update('leave_master', $leave_data);
			}
		}
	}
} /**End */


function checkLeaveDateExists($uacc_id = NULL, $startdate = NULL, $endDate = NULL, $leav_id = NULL)
{
	$is_success = FALSE;
	$startdate = date("Y-m-d H:i:s", strtotime($startdate));
	$endDate = date("Y-m-d H:i:s", strtotime($endDate));

	$result = array();
	$CI = & get_instance();

	$sql_select = array("leav_id");
	$CI->db->select($sql_select);
	$CI->db->from('leave_master');
	if (isset($uacc_id) && !empty($uacc_id)) {
		$CI->db->where('leav_uacc_id', $uacc_id);
	}
	if (isset($leav_id) && !empty($leav_id)) {
		$CI->db->where('leav_id !=', $leav_id);
	}

	$CI->db->group_start();
	$CI->db->group_start();

	$CI->db->group_start();
	$CI->db->where('leav_start_date <= ', $startdate);
	$CI->db->where('leav_end_date >= ', $startdate);
	$CI->db->group_end();

	$CI->db->or_group_start();
	$CI->db->where('leav_start_date <= ', $endDate);
	$CI->db->where('leav_end_date >= ', $endDate);
	$CI->db->group_end();

	$CI->db->group_end();

	$CI->db->or_group_start();

	$CI->db->group_start();
	$CI->db->where('leav_start_date >= ', $startdate);
	$CI->db->where('leav_start_date <= ', $endDate);
	$CI->db->group_end();

	$CI->db->or_group_start();
	$CI->db->where('leav_end_date >= ', $startdate);
	$CI->db->where('leav_end_date <= ', $endDate);
	$CI->db->group_end();

	$CI->db->group_end();
	$CI->db->group_end();

	$CI->db->where('leav_is_delete', FALSE);

	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$is_success = TRUE;
	//$return_data = $sql_query->result_array();
	}

	//return $CI->db->last_query();
	return $is_success;
}

function leave_convert_after_confirmation($uacc_ext_confirmation_date = NULL, $uacc_id = NULL)
{
	$CI = & get_instance();

	$prev_leav_no_of_days = 0;
	$probation_leave_list = array();
	$paid_leave_list = array();

	$static_quarter = $CI->config->item("app_settings_8");
	$leav_primary_type = $CI->config->item("app_settings_14");
	$uacc_ext_confirmation_day = $uacc_ext_confirmation_date->format("d");
	$list = $CI->config->item("app_settings_7");
	$approve_key = array_search("status_approve", array_column($list, 'dev_key'));

	$CI->db->select('*');
	$CI->db->from('leave_master');
	$CI->db->where("leav_uacc_id", $uacc_id);
	$CI->db->where("leav_is_delete", FALSE);
	$CI->db->where_not_in('leav_primary_type', intval(8)); //on user confirm not converted birthday leave in paid leave
	$CI->db->where_not_in('leav_primary_type', intval(9)); //on user confirm not converted anniversary leave in paid leave
	$CI->db->where("leav_status", $list[$approve_key]['key']);
	if ($uacc_ext_confirmation_day <= 10) {
		$CI->db->where('leav_end_date >= ', $uacc_ext_confirmation_date->format('Y-m-01'));
	}
	else {
		$tmp_uacc_ext_confirmation_date = $uacc_ext_confirmation_date->add(new DateInterval('P1M'));
		$CI->db->where('leav_end_date >= ', $tmp_uacc_ext_confirmation_date->format('Y-m-01'));
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$previous_leave_data = $sql_query->result_array();
		foreach ($previous_leave_data as $prev_leave_data) {
			$prev_leav_no_of_days += $prev_leave_data['leav_no_of_days'];
			$tmp_uacc_ext_confirmation_date = date('Y-m-d H:i:s', strtotime($uacc_ext_confirmation_date->format('Y-m-01')));
			if ($prev_leave_data['leav_start_date'] < $tmp_uacc_ext_confirmation_date) {
				// probation leave
				$temp_leav_start_date = $prev_leave_data['leav_start_date'];
				$temp_leav_end_date = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($tmp_uacc_ext_confirmation_date)));
				$leav_no_of_days = leaveDaysCount($temp_leav_start_date, $temp_leav_end_date);
				$temp_probation_leave = array('leav_uacc_id' => $prev_leave_data['leav_uacc_id'],
					'leav_start_date' => $temp_leav_start_date,
					'leav_end_date' => $temp_leav_end_date,
					'leav_no_of_days' => $leav_no_of_days);
				$probation_leave_list[] = $temp_probation_leave;

				$probation_key = array_search("probation_leave", array_column($leav_primary_type, 'dev_key'));
				$user_data = array(
					"leav_primary_type" => $leav_primary_type[$probation_key]['key'],
					"leav_type" => $prev_leave_data['leav_type'],
					'leav_reason' => $prev_leave_data['leav_reason'],
					'leav_no_of_days' => $leav_no_of_days,
					'leav_start_date' => $temp_leav_start_date,
					'leav_end_date' => $temp_leav_end_date,
					"leav_uacc_id" => $prev_leave_data["leav_uacc_id"],
					"leav_status" => $prev_leave_data["leav_status"],
					"leav_created_by" => $prev_leave_data["leav_created_by"],
					"leav_updated_by" => $prev_leave_data["leav_created_by"],
					"leav_created_date" => date("Y-m-d H:i:s"),
					"leav_updated_date" => date("Y-m-d H:i:s"),
					"leav_ip_address" => isset($prev_leave_data["leav_ip_address"]) ? $prev_leave_data["leav_ip_address"] : NULL,
					"leav_is_delete" => FALSE,
				);
				$return_value = $CI->db->insert("leave_master", $user_data);

				// paid leave
				$temp_leav_start_date = $tmp_uacc_ext_confirmation_date;
				$temp_leav_end_date = $prev_leave_data['leav_end_date'];
				$leav_no_of_days = leaveDaysCount($temp_leav_start_date, $temp_leav_end_date);
				$temp_paid_leave = array('leav_uacc_id' => $prev_leave_data['leav_uacc_id'],
					'leav_start_date' => $temp_leav_start_date,
					'leav_end_date' => $temp_leav_end_date,
					'leav_no_of_days' => $leav_no_of_days);
				$paid_leave_list[] = $temp_paid_leave;

				$paid_key = array_search("paid_leave", array_column($leav_primary_type, 'dev_key'));
				$user_data = array(
					"leav_primary_type" => $leav_primary_type[$paid_key]['key'],
					"leav_type" => $prev_leave_data['leav_type'],
					'leav_reason' => $prev_leave_data['leav_reason'],
					'leav_no_of_days' => $leav_no_of_days,
					'leav_start_date' => $temp_leav_start_date,
					'leav_end_date' => $temp_leav_end_date,
					"leav_uacc_id" => $prev_leave_data["leav_uacc_id"],
					"leav_status" => $prev_leave_data["leav_status"],
					"leav_created_by" => $prev_leave_data["leav_created_by"],
					"leav_updated_by" => $prev_leave_data["leav_created_by"],
					"leav_created_date" => date("Y-m-d H:i:s"),
					"leav_updated_date" => date("Y-m-d H:i:s"),
					"leav_ip_address" => isset($prev_leave_data["leav_ip_address"]) ? $prev_leave_data["leav_ip_address"] : NULL,
					"leav_is_delete" => FALSE,
				);
				$return_value = $CI->db->insert("leave_master", $user_data);

				// delete probation leave
				$CI->db->where("leav_id", $prev_leave_data['leav_id']);
				$CI->db->delete('leave_master');

			}
			else {
				$paid_leave_list[] = array('leav_uacc_id' => $prev_leave_data['leav_uacc_id'],
					'leav_start_date' => $prev_leave_data['leav_start_date'],
					'leav_end_date' => $prev_leave_data['leav_end_date'],
					'leav_no_of_days' => $prev_leave_data['leav_no_of_days']);

				$paid_key = array_search("paid_leave", array_column($leav_primary_type, 'dev_key'));
				$leave_application_update_data1 = array(
					"leav_primary_type" => $leav_primary_type[$paid_key]['key'],
					"leav_updated_date" => date("Y-m-d H:i:s"),
				);
				$CI->db->where("leav_id", $prev_leave_data["leav_id"]);
				$CI->db->update('leave_master', $leave_application_update_data1);
			}
		}

		// probation leave substract

		/** Probation Leave Substract in new leave changes */
		/* $getProbationLeaveData = get_probation_leave($uacc_id);
		 if($getProbationLeaveData){
		 $leaveDetailsId = $getProbationLeaveData['id'];
		 $getUsedProbationLeave = $getProbationLeaveData['used_probation_leave']; 
		 $newUsedProbationLeave = floatval(floatval($getUsedProbationLeave) - floatval($prev_leav_no_of_days));
		 //Update Yearly leaves details
		 $allProbationLeaveData = array(
		 "used_probation_leave" => $newUsedProbationLeave,
		 "updated_date" => date("Y-m-d H:i:s"),
		 );
		 $CI->db->where("id", $leaveDetailsId);
		 $CI->db->update('leave_details', $allProbationLeaveData);
		 } */

		if ($uacc_ext_confirmation_day <= 10) {
			$CI->db->where('leav_end_date >= ', $uacc_ext_confirmation_date->format('Y-m-01'));
		}
		else {
			$tmp_uacc_ext_confirmation_date = $uacc_ext_confirmation_date->add(new DateInterval('P1M'));
			$CI->db->where('leav_end_date >= ', $tmp_uacc_ext_confirmation_date->format('Y-m-01'));
		}
		/* $CI->db->where("leav_status !=", $list[$approve_key]['key']);
		 $CI->db->delete('leave_master'); */

		/** Pending leave add as a paid leave from probation leave after confirmation user*/
		$paid_leave_key = array_search("paid_leave", array_column($leav_primary_type, 'dev_key'));
		$pending_key = array_search("status_pending", array_column($list, 'dev_key'));

		$leave_application_update_paid_type = array(
			"leav_primary_type" => $leav_primary_type[$paid_leave_key]['key'],
			"leav_updated_date" => date("Y-m-d H:i:s"),
		);
		$CI->db->where('leav_status', $list[$pending_key]['key']);
		$CI->db->where("leav_uacc_id", $uacc_id);
		$CI->db->where('leav_is_delete', FALSE);
		$CI->db->update('leave_master', $leave_application_update_paid_type);
	/**End code */

	// convert probation leave into paid leave
	/* if (isset($paid_leave_list) && !empty($paid_leave_list)) {
	 foreach ($paid_leave_list as $paid_leave_value) {
	 $leav_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $paid_leave_value['leav_start_date']);
	 $leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $paid_leave_value['leav_end_date']);
	 $leav_no_of_days = $paid_leave_value['leav_no_of_days'];
	 $isSameFinancialYear = TRUE;
	 $list_of_month_date = array();
	 //Get leave start and end date month and year
	 $startDateMonth = intval($leav_start_date->format("m"));
	 $startDateYear = intval($leav_start_date->format("Y"));
	 $endDateMonth = intval($leav_end_date->format("m"));
	 $endDateYear = intval($leav_end_date->format("Y"));
	 //Get financial year
	 $getStartFinancialYear = getFinancialYear($startDateMonth,$startDateYear);
	 $getEndFinancialYear = getFinancialYear($endDateMonth,$endDateYear);
	 $startingStartYear = intval($getStartFinancialYear['start_year']);
	 $startingEndYear = intval($getStartFinancialYear['end_year']);
	 $endingStartYear = intval($getEndFinancialYear['start_year']);
	 $endingEndYear = intval($getEndFinancialYear['end_year']);
	 //if financial year is different then go this condition
	 if( ($startingStartYear != $endingStartYear)  && ($startingEndYear != $endingEndYear)){
	 $isSameFinancialYear = FALSE;
	 $start = new DateTime($leav_start_date->format("Y-m-d"));
	 $start->modify('first day of this month');
	 $end = new DateTime($leav_end_date->format("Y-m-d"));
	 $end->modify('first day of next month');
	 $interval = DateInterval::createFromDateString('1 month');
	 $period = new DatePeriod($start, $interval, $end);
	 foreach ($period as $dt) {
	 $list_of_month_date[] = array('month' => $dt->format("m"), 'year' => $dt->format("Y"));
	 }
	 }
	 //If all leave is on different financial year
	 if (!$isSameFinancialYear) {
	 foreach ($list_of_month_date as $list_month) {
	 $yearlyLeaveData = array();
	 $getMonth = $getYear = NULL;
	 $leaveDetailsId = $usedPaidLeave = $newUsedPaidLeave = NULL;
	 $getMonth = $list_month['month'];
	 $getYear = $list_month['year'];
	 $getFinancialYear = getFinancialYear($getMonth,$getYear);
	 $startYear = $getFinancialYear['start_year'];
	 $endYear = $getFinancialYear['end_year'];
	 $getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	 if($getYearlyleaveData){
	 $temp_start_date = date($list_month['year'] . "-" . $list_month['month'] . "-01");
	 $temp_end_date = date('Y-m-t', strtotime($list_month['year'] . "-" . $list_month['month'] . "-01"));
	 if ($temp_start_date < $leav_start_date->format("Y-m-d")) {
	 $temp_start_date = $leav_start_date->format("Y-m-d");
	 }
	 if ($temp_end_date > $leav_end_date->format("Y-m-d")) {
	 $temp_end_date = $leav_end_date->format("Y-m-d");
	 }
	 $leav_no_of_days = $CI->leaveDaysCount($temp_start_date, $temp_end_date);
	 
	 $leaveDetailsId = $getYearlyleaveData->id;
	 $usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
	 $newUsedPaidLeave = floatval($usedPaidLeave + floatval($leav_no_of_days));
	 //Update Yearly leaves details
	 $yearlyLeaveData = array(
	 "used_paid_leave" => $newUsedPaidLeave,
	 "updated_date" => date("Y-m-d H:i:s"),
	 );
	 $CI->db->where("id", $leaveDetailsId);
	 if ($CI->db->update('leave_details', $yearlyLeaveData)) {
	 } else {
	 $CI->auth->set_error_message("Something went to wrong in yearly leave details update");
	 $CI->db->trans_rollback();
	 return FALSE;
	 }
	 } else {
	 $CI->auth->set_error_message("User yearly leave details information not found for approve");
	 $CI->db->trans_rollback();
	 return FALSE;
	 }										
	 }
	 } else {
	 //If all leave is on same financial year
	 if($leav_start_date){
	 $getMonth = intval($leav_start_date->format("m"));
	 $getYear = intval($leav_start_date->format("Y"));
	 $getFinancialYear = getFinancialYear($getMonth,$getYear);
	 $startYear = $getFinancialYear['start_year'];
	 $endYear = $getFinancialYear['end_year'];
	 $getYearlyleaveData = get_user_all_leave_data($leav_uacc_id, $startYear, $endYear);
	 if($getYearlyleaveData){
	 $leaveDetailsId = $getYearlyleaveData->id;
	 $usedPaidLeave = floatval($getYearlyleaveData->used_paid_leave);
	 $newUsedPaidLeave = floatval($usedPaidLeave + floatval($leav_no_of_days));
	 //Update Yearly leaves details
	 $yearlyLeaveData = array(
	 "used_paid_leave" => $newUsedPaidLeave,
	 "updated_date" => date("Y-m-d H:i:s"),
	 );
	 $CI->db->where("id", $leaveDetailsId);
	 if ($CI->db->update('leave_details', $yearlyLeaveData)) {
	 } else {
	 $CI->auth->set_error_message("Something went to wrong in yearly leave details update");
	 $CI->db->trans_rollback();
	 return FALSE;
	 }
	 }else{
	 $CI->auth->set_error_message("User yearly leave details information not found for approve");
	 $CI->db->trans_rollback();
	 return FALSE;
	 }
	 }
	 }
	 }
	 } */
	/* if (isset($probation_leave_list) && !empty($probation_leave_list)) { 
	 foreach ($probation_leave_list as $probation_leave_value) {
	 $leav_no_of_days = $probation_leave_value['leav_no_of_days'];
	 $getProbationLeaveData = get_probation_leave($probation_leave_value["leav_uacc_id"]);
	 if($getProbationLeaveData){
	 $leaveDetailsId = $getProbationLeaveData['id'];
	 $getUsedProbationLeave = $getProbationLeaveData['used_probation_leave']; 
	 $newUsedProbationLeave = floatval($getUsedProbationLeave) + floatval($leav_no_of_days);
	 //Update Yearly leaves details
	 $allProbationLeaveData = array(
	 "used_probation_leave" => $newUsedProbationLeave,
	 "updated_date" => date("Y-m-d H:i:s"),
	 );
	 $this->db->where("id", $leaveDetailsId);
	 if ($this->db->update('leave_details', $allProbationLeaveData)) {
	 } else {
	 $this->auth->set_error_message("Something went to wrong in yearly leave details update");
	 $this->db->trans_rollback();
	 return FALSE;
	 }
	 }else {
	 $this->auth->set_error_message("User yearly leave details information not found for approve");
	 $this->db->trans_rollback();
	 return FALSE;
	 }
	 }
	 } */
	}
	else {
		/** Pending leave add as a paid leave from probation leave after confirmation user*/
		$pending_key = array_search("status_pending", array_column($list, 'dev_key'));
		$paid_leave_key = array_search("paid_leave", array_column($leav_primary_type, 'dev_key'));

		$CI->db->select('*');
		$CI->db->from('leave_master');
		$CI->db->where("leav_uacc_id", $uacc_id);
		$CI->db->where("leav_is_delete", FALSE);
		$CI->db->where("leav_status", $list[$pending_key]['key']);
		if ($uacc_ext_confirmation_day <= 10) {
			$CI->db->where('leav_end_date >= ', $uacc_ext_confirmation_date->format('Y-m-01'));
		}
		else {
			$tmp_uacc_ext_confirmation_date = $uacc_ext_confirmation_date->add(new DateInterval('P1M'));
			$CI->db->where('leav_end_date >= ', $tmp_uacc_ext_confirmation_date->format('Y-m-01'));
		}

		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {

			$pending_leave_datas = $sql_query->result_array();
			foreach ($pending_leave_datas as $pending_leave_data) {

				$leave_application_update_paid_type = array(
					"leav_primary_type" => $leav_primary_type[$paid_leave_key]['key'],
					"leav_updated_date" => date("Y-m-d H:i:s"),
				);
				$CI->db->where("leav_id", $pending_leave_data['leav_id']);
				$CI->db->update('leave_master', $leave_application_update_paid_type);
			}
		/**End code */
		}
	}
}

function leave_aftr_confirmation_inConfMonth($user_id = NULL, $leav_start_date = NULL, $leav_end_date = NULL)
{
	$return = '';
	$CI = & get_instance();

	$sql_select = array("t1.uacc_ext_confirmation_date");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts_extrainfo t1');
	$CI->db->where('t1.uacc_id', $user_id);
	$sql_query = $CI->db->get();
	$return_data = $sql_query->result_array();
	$confirmation_date_temp = $return_data[0]['uacc_ext_confirmation_date'];

	$confirmation_date = DateTime::createFromFormat('Y-m-d', $confirmation_date_temp);

	$confirmation_date_m = $confirmation_date->format("m");
	$confirmation_date_Y = $confirmation_date->format("Y");
	$confirmation_date_d = $confirmation_date->format("d");

	if ($confirmation_date_d > 10) {

		$leav_start_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_start_date . " " . "00:00:00");
		$leav_end_date = DateTime::createFromFormat('d-m-Y H:i:s', $leav_end_date . " " . "00:00:00");

		$leav_start_date_m = $leav_start_date->format("m");
		$leav_start_date_Y = $leav_start_date->format("Y");
		$leav_end_date_m = $leav_end_date->format("m");
		$leav_end_date_Y = $leav_end_date->format("Y");

		if (($leav_start_date_m == $confirmation_date_m) && ($leav_start_date_Y == $confirmation_date_Y)) {
			if (($leav_start_date_m == $leav_end_date_m) && ($leav_start_date_Y == $leav_end_date_Y)) {
				$return = 'count_its_as_prob';
			}
			else {
				$return = 'user_cant_add';
			}
		}
	}
	return $return;

}

function get_confirmation_date($user_id = NULL)
{
	$CI = & get_instance();
	$sql_select = array("t1.uacc_ext_confirmation_date");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts_extrainfo t1');
	$CI->db->where('t1.uacc_id', $user_id);
	$result = $CI->db->get()->result_array();
	return $result;
}

function get_designation_list($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$department = array();
	$sql_select = array("t1.desg_id", "t1.desg_name", "t1.desg_code");
	$CI->db->select($sql_select);
	$CI->db->from('user_desg t1');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.desg_id', $id);
	}
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->order_by("t1.desg_name");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$result = $sql_query->result_array();
		foreach ($result as $res) {
			$row['desg_id'] = $res['desg_id'];
			$row['desg_name'] = $res['desg_name'];
			$row['desg_code'] = $res['desg_code'];
			$return_data[] = $row;
		}
	}
	return $return_data;
}

function get_vendor_list($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.id", "t1.first_name", "t1.last_name");
	$CI->db->select($sql_select);
	$CI->db->from('vendor_managements t1');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.id', $id);
	}
	$CI->db->where('t1.is_delete', FALSE);
	//$CI->db->where('t1.status', TRUE);
	$CI->db->order_by('t1.first_name', 'asc');
	$CI->db->order_by('t1.last_name', 'asc');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$result = $sql_query->result_array();
		foreach ($result as $res) {
			$row['id'] = $res['id'];
			$row['first_name'] = $res['first_name'];
			$row['last_name'] = $res['last_name'];
			$return_data[] = $row;
		}
	}
	return $return_data;
}

function get_department_list($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();

	$sql_select = array("t1.dept_id", "t1.dept_name", "t1.dept_time");
	$CI->db->select($sql_select);
	$CI->db->from('user_dept t1');
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->order_by("t1.dept_name", 'asc');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.dept_id', $id);
	}
	$CI->db->order_by("t1.dept_name");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	// foreach ($result as $res) {
	// 	$row['dept_id'] = $res['dept_id'];
	// 	$row['dept_name'] = $res['dept_name'];
	// 	$return_data[] = $row;
	// }
	}
	return $return_data;
}
function get_kra_sheet_details($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$get_details = $details_arr = array();
	$sql_select = array("t1.*", "t2.*", "t3.*");
	$CI->db->select($sql_select);
	$CI->db->group_start();
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->or_where('t2.is_delete', FALSE);
	$CI->db->or_where('t3.is_delete', FALSE);
	$CI->db->group_end();
	if (isset($id) && !is_null($id)) {
		$CI->db->where('t1.kra_sheet_id', $id);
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
				}
				else {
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
function get_kra_sheet_weightage_details($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$get_details = $details_arr = array();
	$sql_select = array("t1.*", "t2.*", "t3.*");
	$CI->db->select($sql_select);
	$CI->db->group_start();
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->or_where('t2.is_delete', FALSE);
	$CI->db->or_where('t3.is_delete', FALSE);
	$CI->db->group_end();
	if (isset($id) && !is_null($id)) {
		$CI->db->where('t1.kra_sheet_id', $id);
	}
	$CI->db->from('kra_master t1');
	$CI->db->join('kra_details t2', 't1.kra_sheet_id = t2.fk_kra_sheet_id', "left");
	$CI->db->join('kra_contents t3', 't2.kra_details_id = t3.fk_kra_details_id', "left");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
		foreach ($return_data as $value) {
			if (isset($value['kra_details_id'])) {
				if (!in_array($value['kra_details_id'], $details_arr)) {
					array_push($details_arr, $value['kra_details_id']);
					$row = array();
					$row['kra_details_id'] = $value['kra_details_id'];
					$row['weightage'] = $value['weightage'];
					if (isset($value['kra_content_id'])) {
						$row['contents'][] = [
							'kra_content_id' => $value['kra_content_id'],
							'weightage_allotment' => $value['weightage_allotment'],
						];
					}
					$get_details[] = $row;
					empty($row);
				}
				else {
					$found_key = array_search($value['kra_details_id'], array_column($get_details, 'kra_details_id'));
					$get_details[$found_key]['contents'][] = [
						'kra_content_id' => $value['kra_content_id'],
						'weightage_allotment' => $value['weightage_allotment'],
					];
				}
			}
		}
		$return_data = $get_details;
	}
	return $return_data;
}
function get_kra_sheet_id_based_on_designation($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t1.desg_id', $id);
	$CI->db->from('kra_master t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function check_kra_sheet_total_weightage($kra_sheet_id = NULL)
{
	$CI = & get_instance();
	$is_success = TRUE;
	$total_weightage = 0;
	$kra_details_id = $return_data = array();

	$sql_select = array("kra_details_id", "weightage", "weightage_allotment");
	$CI->db->select($sql_select);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t1.fk_kra_sheet_id', $kra_sheet_id);
	$CI->db->from('kra_details t1');
	$CI->db->join('kra_contents t2', 't1.kra_details_id = t2.fk_kra_details_id', 'left');
	$sql_query = $CI->db->get();
	//echo $CI->db->last_query();exit;
	if ($sql_query->num_rows() > 0) {
		$result_data = $sql_query->result_array();
		foreach ($result_data as $value) {
			if (!in_array($value['kra_details_id'], $kra_details_id)) {
				array_push($kra_details_id, $value['kra_details_id']);
				$total_weightage += $value['weightage'];
				$return_data[] = array('kra_details_id' => $value['kra_details_id'], 'weightage' => $value['weightage'], 'weightage_allotment' => $value['weightage_allotment']);
			}
			else {
				$found_key = array_search($value['kra_details_id'], array_column($return_data, 'kra_details_id'));
				$return_data[$found_key]['weightage_allotment'] += $value['weightage_allotment'];
			}
		}
		if ($total_weightage < 100) {
			$is_success = FALSE;
		}
		else {
			if (isset($return_data) && !empty($return_data)) {
				foreach ($return_data as $value) {
					if ($value['weightage_allotment'] < 100) {
						$is_success = FALSE;
						break;
					}
				}
			}
		}
	}
	else {
		$is_success = FALSE;
	}
	return $is_success;
}

function get_report_to_uacc($uacc_id = NULL)
{
	$CI = & get_instance();
	$return_data = array();

	$sql_select = array("t1.uacc_id", "t1.uacc_email", "t1.first_name", "t1.last_name");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "inner join");
	$CI->db->where('t1.uacc_active', TRUE);
	if (isset($uacc_id) && !empty($uacc_id)) {
		$CI->db->where('t2.uacc_ext_report_to_uacc_fk', $uacc_id);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}

	return $return_data;
}

function get_user_kra_rating($user_kra_id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($user_kra_id) && !empty($user_kra_id)) {
		$sql_select = array("t1.*");
		$CI->db->select($sql_select);
		$CI->db->from('user_kra_rating t1');
		$CI->db->where('t1.fk_user_kra_id', $user_kra_id);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

function get_all_project_details($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.is_delete', FALSE);
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.project_id', $id);
	}
	$CI->db->from('project_master t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function get_organization_detail()
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.id', 1);
	$CI->db->from('organization t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->row();
	}
	return $return_data;
}

//get organization logo
function getOrganizationLogo()
{
	$CI = & get_instance();
	$returnData = NULL;
	$sql_select = array("t1.organization_logo");
	$CI->db->select($sql_select);
	$CI->db->where('t1.id', 1);
	$CI->db->from('organization t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->row();
		$returnData = $return_data->organization_logo;
	}
	return $returnData;
}

function get_project_grading_details($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.is_delete', FALSE);
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.pg_id', $id);
	}
	$CI->db->from('project_grading t1');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function get_user_grade($user_id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($user_id) && !empty($user_id)) {
		$current_user_id = $user_id;
	}
	else {
		$current_user_id = $CI->auth->get_user_id();
	}

	$is_admin = $CI->auth->is_admin();
	$grade = $CI->config->item('grade');
	$total_grade_points = $grade['default'];
	$total_grade = 1;
	$grade = '';
	if (isset($current_user_id) && !empty($current_user_id)) {
		$sql_select = array("count(*) as total_grade", "sum(grade) as total_grade_points");
		$CI->db->select($sql_select);
		$CI->db->where('is_delete', FALSE);
		$CI->db->where('uacc_id', $current_user_id);
		$CI->db->where('type', 1);
		$CI->db->from('stakeholder_master');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$return_data = $sql_query->result_array();
			$total_grade_points += $return_data[0]['total_grade_points'];
			$total_grade += $return_data[0]['total_grade'];
		}
	}

	$grade_points_avg = round($total_grade_points / $total_grade);

	switch ($grade_points_avg) {
		case 10:
		case 9:
			$grade .= 'A';
			break;
		case 8:
		case 7:
			$grade .= 'B';
			break;
		case 6:
		case 5:
			$grade .= 'C';
			break;
		case 4:
		case 3:
			$grade .= 'D';
			break;
		case 2:
		case 1:
			$grade .= 'E';
			break;
	}
	// if ($is_admin) {
	// 	return '';
	// }
	return $grade;
}

/**This function used for count all hours and pass as all seconds */
function getTotalAverageSeconds(array $times, $present_day = 0)
{
	// array('2018-04-27 08:30','2018-04-28 09:30','2018-04-29 08:45','2018-04-30 09:01');
	$seconds = $average = 0;
	$result = null;
	//get seconds after midnight
	foreach ($times as $dateString) {
		$date = new DateTime($dateString);
		list($datePart) = explode(' ', $dateString);
		$midnight = new DateTime($datePart);
		$seconds += $date->getTimestamp() - $midnight->getTimestamp();
	}
	if (isset($present_day) && $present_day < 1) {
		$present_day = count($times);
	}

	return $seconds;
}
/**End code */

/**Function create for display total hours in time track by passing seconds as a parameter*/
function total_hours_count_with_seconds($seconds)
{
	$hours = floor($seconds / 3600);
	$minutes = floor(($seconds / 60) % 60);
	$seconds = $seconds % 60;
	$hours = sprintf("%02d", $hours);
	$minutes = sprintf("%02d", $minutes);
	return "$hours:$minutes";
}

function getMonthlyAverageTime(array $times, $present_day = 0)
{
	// array('2018-04-27 08:30','2018-04-28 09:30','2018-04-29 08:45','2018-04-30 09:01');
	$seconds = $average = 0;
	$result = null;
	//get seconds after midnight
	foreach ($times as $dateString) {
		$date = new DateTime($dateString);
		list($datePart) = explode(' ', $dateString);
		$midnight = new DateTime($datePart);
		$seconds += $date->getTimestamp() - $midnight->getTimestamp();
	}
	if (isset($present_day) && $present_day < 1) {
		$present_day = count($times);
	}

	if ($seconds > 0) {
		$average = round($seconds / $present_day);
		$hours = floor($average / 3600);
		$average -= ($hours * 3600);
		$minutes = floor($average / 60);
		$average -= floor($minutes * 60);
		$result = new DateInterval("PT{$hours}H{$minutes}M{$average}S");
	}
	else {
		$result = new DateInterval('PT0S');
	}

	return $result->format("%H:%I:%S");
}

function getHoldedSalaryUsingParameter($user_account = NULL, $req_view_month = NULL, $req_view_year = NULL, $status = NULL, $release_m = NULL, $release_y = NULL)
{

	$CI = & get_instance();
	$return_data = array();
	$sql_select = array('t1.uacc_id', "t3.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);

	if (isset($req_view_month) && !is_null($req_view_month)) {
		$CI->db->where('t3.salm_month_id', $req_view_month);
	}
	if (isset($req_view_year) && !is_null($req_view_year)) {
		$CI->db->where('t3.salm_year_id', $req_view_year);
	}
	if (isset($release_m) && !is_null($release_m)) {
		$CI->db->where('t3.salm_release_month_id', $release_m);
	}
	if (isset($release_y) && !is_null($release_y)) {
		$CI->db->where('t3.salm_release_year_id', $release_y);
	}
	if (isset($user_account) && !is_null($user_account)) {
		$CI->db->where('t3.uacc_id', $user_account);
	}
	if (isset($status) && !is_null($status)) {
		$CI->db->where('t3.hold_id', $status);
	}
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "left join");
	$CI->db->join('salary_master t3', 't1.uacc_id = t3.uacc_id', "left join");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}

	return $return_data;
//return $CI->db->last_query();

}

function getHoldedSalaryUsingParameter1($user_account = NULL, $req_view_month = NULL, $req_view_year = NULL, $status = NULL, $release_m = NULL, $release_y = NULL)
{

	$CI = & get_instance();
	$return_data = array();
	$sql_select = array('t1.uacc_id', "t3.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);

	if (isset($req_view_month) && !is_null($req_view_month)) {
		$CI->db->where('t3.salm_month_id', $req_view_month);
	}
	if (isset($req_view_year) && !is_null($req_view_year)) {
		$CI->db->where('t3.salm_year_id', $req_view_year);
	}
	if (isset($release_m) && !is_null($release_m)) {
		$CI->db->where('t3.salm_release_month_id', $release_m);
	}
	if (isset($release_y) && !is_null($release_y)) {
		$CI->db->where('t3.salm_release_year_id', $release_y);
	}
	if (isset($user_account) && !is_null($user_account)) {
		$CI->db->where('t3.uacc_id', $user_account);
	}
	if (isset($status) && !is_null($status)) {
		$CI->db->where('t3.hold_id', $status);
	}
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "left join");
	$CI->db->join('salary_master t3', 't1.uacc_id = t3.uacc_id', "left join");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}

	return $return_data;
//return $CI->db->last_query();

}

function getSalarySlipUsingParameter($user_account = NULL, $req_view_month = NULL, $req_view_year = NULL, $department = NULL, $designation = NULL, $is_active = NULL, $is_block = NULL)
{

	$CI = & get_instance();
	$return_data = array();
	$sql_select = array('t1.uacc_id', "t3.*", "t4.dept_name", "t5.desg_name");
	$CI->db->select($sql_select);
	//$CI->db->where('t1.uacc_active', TRUE);

	if (isset($req_view_month) && !is_null($req_view_month)) {
		$CI->db->where('t3.salm_month_id', $req_view_month);
	}
	if (isset($req_view_year) && !is_null($req_view_year)) {
		$CI->db->where('t3.salm_year_id', $req_view_year);
	}
	if (isset($user_account) && !is_null($user_account)) {
		$CI->db->where('t1.uacc_id', $user_account);
	}
	if (isset($department) && !is_null($department)) {
		$CI->db->where('t4.dept_id', $department);
	}
	if (isset($designation) && !is_null($designation)) {
		$CI->db->where('t5.desg_id', $designation);
	}

	if (isset($is_active) && !empty($is_active) && $is_active == "1") {
		$CI->db->where('t1.uacc_active', TRUE);
	}
	elseif (isset($is_active) && !empty($is_active) && $is_active == "2") {
		$CI->db->where('t1.uacc_active', FALSE);
	}

	if (isset($is_block) && !empty($is_block) && $is_block == "1") {
		$CI->db->where('t1.uacc_suspend', TRUE);
	}
	elseif (isset($is_block) && !empty($is_block) && $is_block == "2") {
		$CI->db->where('t1.uacc_suspend', FALSE);
	}

	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "left join");
	$CI->db->join('salary_master t3', 't1.uacc_id = t3.uacc_id', "left join");
	$CI->db->join('user_dept t4', 't4.dept_id = t2.uacc_ext_dept_id', "left join");
	$CI->db->join('user_desg t5', 't5.desg_id = t2.uacc_ext_designation', "left join");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}

	return $return_data;
//return $CI->db->last_query();

}
/*Get day hours and half day hours for admin setting*/
function getDayHoursSetting()
{
	$CI = & get_instance();
	$CI->db->select('*');
	$CI->db->where('pref_id', 1);
	$CI->db->from('preferences');
	$return_data = $CI->db->get()->row();
	return $return_data;
}

/**
 * Employees shown on one page of a Time Track listing: those with at least one
 * attendance row between $start_date and $end_date (Y-m-d) matching the filters.
 * Returns array('total' => int, 'offset' => int, 'ids' => int[]).
 */
function get_timetrack_user_page($start_date, $end_date, $offset, $user_account = NULL, $department = NULL, $no_break_emp = NULL, $exclude_admin = FALSE, $order_by = array('t1.first_name', 't1.last_name'))
{
	$CI = & get_instance();
	$apply = function () use ($CI, $start_date, $end_date, $user_account, $department, $no_break_emp, $exclude_admin) {
		$CI->db->from('user_accounts t1');
		$CI->db->where('t1.uacc_active', 1);
		if ($exclude_admin) {
			$CI->db->where('t1.is_admin', 0);
		}
		if (!empty($user_account)) {
			$CI->db->where('t1.uacc_id', (int) $user_account);
		}
		$dept_sql = $department !== NULL ? ' AND t3.uacc_ext_dept_id = ' . (int) $department : '';
		$CI->db->where('EXISTS (SELECT 1 FROM user_accounts_extrainfo t3 WHERE t3.uacc_id = t1.uacc_id' . $dept_sql . ')', NULL, FALSE);
		// The date range is read once. A correlated EXISTS per employee walks
		// that employee's whole attendance history and is far slower.
		$day_sql = 'SELECT DISTINCT t2.uacc_id FROM in_out_time t2 WHERE t2.date >= ' . $CI->db->escape($start_date) . ' AND t2.date <= ' . $CI->db->escape($end_date);
		if (!empty($user_account)) {
			$day_sql .= ' AND t2.uacc_id = ' . (int) $user_account;
		}
		if ($no_break_emp) {
			$day_sql .= ' GROUP BY t2.uacc_id, t2.date HAVING COUNT(t2.uacc_id) = 1 AND COUNT(t2.in_time) = 1';
		}
		$CI->db->join('(' . $day_sql . ') d', 'd.uacc_id = t1.uacc_id', 'inner');
	};

	$apply();
	$total = $CI->db->count_all_results();
	$offset = listing_offset($offset, $total);

	$ids = array();
	if ($total > 0) {
		$CI->db->select('t1.uacc_id');
		$apply();
		foreach ($order_by as $column) {
			$CI->db->order_by($column, 'asc', FALSE);
		}
		$CI->db->order_by('t1.uacc_id', 'asc');
		$CI->db->limit(LISTING_PAGE_SIZE, $offset);
		$ids = array_column($CI->db->get()->result_array(), 'uacc_id');
	}
	return array('total' => $total, 'offset' => $offset, 'ids' => $ids);
}

/**
 * One page of the Daily listing, where a record is one employee on one date.
 * Returns array('total' => int, 'offset' => int, 'pairs' => array(array('uacc_id', 'date'))).
 */
function get_timetrack_day_page($start_date, $end_date, $offset, $user_account = NULL, $department = NULL, $no_break_emp = NULL)
{
	$CI = & get_instance();
	$apply = function () use ($CI, $start_date, $end_date, $user_account, $department, $no_break_emp) {
		$CI->db->from('user_accounts t1');
		$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', 'inner');
		$CI->db->where('t1.uacc_active', 1);
		$CI->db->where('t2.date >=', $start_date);
		$CI->db->where('t2.date <=', $end_date);
		if (!empty($user_account)) {
			$CI->db->where('t1.uacc_id', (int) $user_account);
		}
		$dept_sql = $department !== NULL ? ' AND t3.uacc_ext_dept_id = ' . (int) $department : '';
		$CI->db->where('EXISTS (SELECT 1 FROM user_accounts_extrainfo t3 WHERE t3.uacc_id = t1.uacc_id' . $dept_sql . ')', NULL, FALSE);
		$CI->db->group_by(array('t1.first_name', 't1.last_name', 't2.uacc_id', 't2.date'));
		if ($no_break_emp) {
			$CI->db->having('COUNT(t2.uacc_id) = 1', NULL, FALSE);
			$CI->db->having('COUNT(t2.in_time) = 1', NULL, FALSE);
		}
	};

	$CI->db->select('t2.uacc_id');
	$apply();
	$count_sql = $CI->db->get_compiled_select();
	$total = (int) $CI->db->query('SELECT COUNT(*) AS total FROM (' . $count_sql . ') x')->row()->total;
	$offset = listing_offset($offset, $total);

	$pairs = array();
	if ($total > 0) {
		$CI->db->select('t2.uacc_id, t2.date');
		$apply();
		$CI->db->order_by('t1.first_name', 'asc');
		$CI->db->order_by('t1.last_name', 'asc');
		$CI->db->order_by('t2.uacc_id', 'asc');
		$CI->db->order_by('t2.date', 'desc');
		$CI->db->limit(LISTING_PAGE_SIZE, $offset);
		$pairs = $CI->db->get()->result_array();
	}
	return array('total' => $total, 'offset' => $offset, 'pairs' => $pairs);
}

function getMonthlyAverageTimeUsingParameter($user_account = NULL, $req_view_month = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $is_weekend = false, $no_break_emp = NULL, $is_daily = null, $offset = 0, $limit = null, $day_pairs = null)
{
	$CI = & get_instance();

	$working_days = array();
	$workingDaysFromTable = array();
	//if ($is_weekend == true && isset($req_view_month) && !is_null($req_view_month)) {
	if (isset($req_view_month) && !is_null($req_view_month)) {
		$working_days = get_working_days($req_view_month);
		$workingDaysFromTable = get_working_days_from_table($req_view_month);
	}

	//Get Working days
	if (isset($req_view_from_date) && !is_null($req_view_to_date)) {
		$isTimeTrack = TRUE;
		$startingDate = (new DateTime($req_view_from_date))->modify('first day of this month');
		$endingDate = (new DateTime($req_view_to_date))->modify('first day of next month');
		$interval = DateInterval::createFromDateString('1 month');
		$period = new DatePeriod($startingDate, $interval, $endingDate);
		foreach ($period as $key => $values) {
			$getWorkingDate = get_working_days($values->format("m-Y"));
			$getWeekEnd = get_weekend_days($values->format("m-Y"));
			$workingDaysFromTable = get_working_days_from_table($values->format("m-Y"));
			foreach ($getWorkingDate as $key => $value) {
				array_push($working_days, $value);
			}
		}
	}

	/*New code Added*/
	$CI->db->select('average_month_hours, average_day_hours, average_halfday_hours');
	$CI->db->where('pref_id', 1);
	$CI->db->from('preferences');
	$return_data = $CI->db->get()->row();
	$average_hours = $return_data->average_month_hours;
	$average_hours1 = $return_data->average_day_hours;
	$average_hours2 = $return_data->average_halfday_hours;
	/*End*/

	$return_data = array();
	$sql_select = array('t1.hrm_card_id', 't1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
	if ($is_daily == true) {
		$sql_select[] = "(SELECT is_entry_edited FROM add_user_hours WHERE uacc_id = t1.uacc_id AND date = t2.date AND status = 0 AND is_deleted = 0 LIMIT 1) AS is_entry_edited";
	}
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);
	// Restrict to the employee/day pairs of the current page.
	if (!empty($day_pairs)) {
		$pair_sql = array();
		foreach ($day_pairs as $pair) {
			$pair_sql[] = '(' . (int) $pair['uacc_id'] . ',' . $CI->db->escape($pair['date']) . ')';
		}
		$CI->db->where('(t2.uacc_id, t2.date) IN (' . implode(',', $pair_sql) . ')', NULL, FALSE);
	}

	if (isset($req_view_month) && !is_null($req_view_month)) {
		$req_view_month = DateTime::createFromFormat('m-Y', $req_view_month)->format("Y-m-01");
		$start_date = date('Y-m-d', strtotime($req_view_month));
		$end_date = date('Y-m-t', strtotime($req_view_month));
		$CI->db->where('t2.date >=', $start_date);
		$CI->db->where('t2.date <=', $end_date);
	}
	if (isset($user_account) && !is_null($user_account) && !is_array($user_account)) {
		$CI->db->where('t1.uacc_id', $user_account);
	}
	if (isset($user_account) && !is_null($user_account) && is_array($user_account)) {
		$CI->db->where_in('t1.uacc_id', $user_account);
	}
	if (isset($department) && !is_null($department)) {
		$CI->db->where('t3.uacc_ext_dept_id', $department);
	}
	if (isset($req_view_from_date) && !is_null($req_view_from_date)) {
		$req_view_from_date = DateTime::createFromFormat('d-m-Y', $req_view_from_date)->format("Y-m-d");
		$CI->db->where('t2.date >=', $req_view_from_date);
	}
	if (isset($req_view_to_date) && !is_null($req_view_to_date)) {
		$req_view_to_date = DateTime::createFromFormat('d-m-Y', $req_view_to_date)->format("Y-m-d");
		$CI->db->where('t2.date <=', $req_view_to_date);
	}
	// no hardcoded limit
	if (!is_null($limit)) {
    $CI->db->limit((int)$limit, (int)$offset);
}
if ($no_break_emp == true) {
		$CI->db->group_by('t2.date, t2.uacc_id');
		$CI->db->having('COUNT(t2.uacc_id) = 1');
		$CI->db->having('COUNT(t2.in_time) = 1');

	}

	$CI->db->order_by('t1.first_name', 'asc');
	$CI->db->order_by('t1.last_name', 'asc');
	$CI->db->order_by('t1.uacc_id', 'asc');
	$CI->db->order_by('t2.date', 'desc');
	$CI->db->order_by('t2.in_time', 'asc');
	$CI->db->order_by('t2.out_time', 'asc');
	$CI->db->from('user_accounts t1');
	$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
	$CI->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
	$sql_query = $CI->db->get();

	if ($sql_query->num_rows() > 0) {
		$result_data = $sql_query->result_array();
		$attd_data = array();
		$row_index = $user_cache = $dept_cache = $user_dept_time = array();
		if (isset($result_data) && !empty($result_data)) {
			foreach ($result_data as $value) {
				if ($is_weekend == true && !empty($working_days)) {
					if (!in_array($value['date'], $working_days)) {
						continue;
					}
				}
				$passKey = intval(0);
				if (!array_key_exists($value['uacc_id'], $user_cache)) {
					$user_cache[$value['uacc_id']] = get_user_active_list($value['uacc_id']);
				}
				$user_inout_total_id = $user_cache[$value['uacc_id']];
				$userFirstInLastOut = $user_inout_total_id[0]['allow_to_firstin_lastout'];
				$dept_time_flag = $user_inout_total_id[0]['allow_to_show_time'];
				$dept_key = (int) $user_inout_total_id[0]['uacc_ext_dept_id'];
				if (!array_key_exists($dept_key, $dept_cache)) {
					$dept_cache[$dept_key] = get_department_list($dept_key);
				}
				$department_time = $dept_cache[$dept_key];
				$get_dept_time = $department_time[0]['dept_time']; //get the department
				$user_dept_time[$value['uacc_id']] = $get_dept_time;

				if ($userFirstInLastOut == intval(1)) { //Pass user Flage true to calculate this part
					if (isset($row_index[$value['uacc_id']])) {

						$found_key = $row_index[$value['uacc_id']];
						// check uacc_id exists in main array
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							$currentRecordInDate = intval(0);
							$currentRecordOutDate = intval(0);
							$preRecordInDate = intval(0);
							$preRecordOutDate = intval(0);

							if (in_array($value['date'], array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($value['date'], array_column($datas, 'date'));

								if ($found_dt_key !== false) {
									$currentRecordInDate = strtotime($value['in_time']); //get Current date in time record
									$currentRecordOutDate = strtotime($value['out_time']); //get Current date out time record

									$preRecordInDate = strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']); //get previous date in time
									$preRecordOutDate = strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']); //get previous date out time

									//When previous in time is empty then run this condition and check
									if (empty($preRecordInDate)) {
										//When user in time is null before out time entry then run this conditions
										if ($preRecordOutDate < $currentRecordInDate) {
											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];
											$attd_data[$found_key]['date'][$found_dt_key]['status'] = FALSE;
											$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = NULL;
										}
										else {
											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time'] = $value['in_time'];

											$totalTime = (strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']) - strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']));

											$hours = intval($totalTime / 3600);
											$seconds_remain = ($totalTime - ($hours * 3600));

											$minutes = intval($seconds_remain / 60);
											$seconds = ($seconds_remain - ($minutes * 60));

											$in_out_total = date('H:i:s', strtotime("$hours:$minutes:$seconds"));

											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['total_time'] = $in_out_total;
											$attd_data[$found_key]['date'][$found_dt_key]['status'] = TRUE;
											$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
										}
									}
									else {
										//Once user have completed process and after in the entry and not out the entry then showing miss punch
										if (empty($preRecordOutDate)) {
											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time'] = $value['out_time'];
											$totalTime = (strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']) - strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']));

											$hours = intval($totalTime / 3600);
											$seconds_remain = ($totalTime - ($hours * 3600));

											$minutes = intval($seconds_remain / 60);
											$seconds = ($seconds_remain - ($minutes * 60));

											$in_out_total = date('H:i:s', strtotime("$hours:$minutes:$seconds"));

											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['total_time'] = $in_out_total;
											$attd_data[$found_key]['date'][$found_dt_key]['status'] = TRUE;
											$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;

										}
										elseif ($preRecordOutDate < $currentRecordInDate) {
											if (empty($currentRecordOutDate)) {
												//NOTE: only we can remove all past entrys then this issue resolved
												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];
												$attd_data[$found_key]['date'][$found_dt_key]['status'] = FALSE;
												$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = NULL;
											}
											else {

												$countTimeEntry = count($attd_data[$found_key]['date'][$found_dt_key]['in_out']);
												if ($countTimeEntry > 1) {
													//Remove other entrys only first in last out is show
													$attd_data[$found_key]['date'][$found_dt_key]['in_out'] = array_filter($attd_data[$found_key]['date'][$found_dt_key]['in_out'], function ($key) {
														return $key === 0;
													}, ARRAY_FILTER_USE_KEY);
												}

												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time'] = $attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time'];
												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time'] = $value['out_time'];
												$totalTime = (strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']) - strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']));

												$hours = intval($totalTime / 3600);
												$seconds_remain = ($totalTime - ($hours * 3600));

												$minutes = intval($seconds_remain / 60);
												$seconds = ($seconds_remain - ($minutes * 60));

												$in_out_total = date('H:i:s', strtotime("$hours:$minutes:$seconds"));

												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['total_time'] = $in_out_total;
												$attd_data[$found_key]['date'][$found_dt_key]['status'] = TRUE;
												$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
											}
										}
									}
								}
							}
							else {
								// if date is not same then push below array into main array
								$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]];
							}
						}

					}
					else {
						// if uacc_id is not exists then push this array below main array
						$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]]]);
					}
				}
				elseif ($dept_time_flag == 1) {
					if (isset($row_index[$value['uacc_id']])) {
						$found_key = $row_index[$value['uacc_id']];
						// check uacc_id exists in main array
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							if (in_array($value['date'], array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($value['date'], array_column($datas, 'date'));
								if ($found_dt_key !== false) {
									// Added this code if any entry status is 0 then final status is 0 and total time NULL.
									if (empty($value['status'])) {
										$attd_data[$found_key]['date'][$found_dt_key]['status'] = $value['status'];
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = null;
									}
									$is_entry_out_of_timing = FALSE;
									if ($value['is_dept_time'] == 1) {
										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing];
									}
									elseif ($value['out_time'] < $get_dept_time) {
										$is_entry_out_of_timing = TRUE;
										$value['total_time'] = '00:00:00';
										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing];
									}
									elseif ($value['in_time'] < $get_dept_time) {
										$is_entry_out_of_timing = TRUE;
										$actual_In_time = $value['in_time'];
										$total_time_difference = strtotime($get_dept_time) - strtotime($value['in_time']);
										$total_time_hours = floor($total_time_difference / 3600); // Get total hours
										$total_time_minutes = floor(($total_time_difference % 3600) / 60); // Get remaining minutes

										// Format the total time difference
										$total_time_formatted = sprintf("%02d:%02d:%02d", $total_time_hours, $total_time_minutes, '00:00:00');

										// Subtract the total time difference from $value['total_time']
										$value['total_time'] = strtotime($value['total_time']) - strtotime($total_time_formatted);

										$formatted_total_time = gmdate("H:i:s", abs($value['total_time']));

										$value['total_time'] = $formatted_total_time;

										// Update $value['in_time'] with $get_dept_time

										$value['in_time'] = $get_dept_time;

										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $actual_In_time, 'out_time' => $get_dept_time, 'total_time' => '00:00:00', 'is_entry_out_time' => TRUE];

										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => FALSE];

									}
									else {
										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing];
									}

									$total_time = $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'];
									// $total_time_time = $value['in_time'] - $get_dept_time;
									if ($total_time != null) {
										// sum of total_in_out time
										$in_out_total = date('H:i:s', strtotime(sum_of_multiple_time([$total_time, $value['total_time']])));
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
									}
								}
							}
							else {
								$is_entry_out_of_timing = false;
								if ($value['is_dept_time'] == 1) {
									// if date is not same then push below array into main array
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]];
								}
								elseif ($value['out_time'] < $get_dept_time) {
									$is_entry_out_of_timing = true;
									$value['total_time'] = '00:00:00';
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]];

								}
								elseif ($value['in_time'] < $get_dept_time) {
									$actual_In_time = $value['in_time'];
									$total_time_difference = strtotime($get_dept_time) - strtotime($value['in_time']);
									$total_time_hours = floor($total_time_difference / 3600); // Get total hours
									$total_time_minutes = floor(($total_time_difference % 3600) / 60); // Get remaining minutes

									// Format the total time difference
									$total_time_formatted = sprintf("%02d:%02d:%02d", $total_time_hours, $total_time_minutes, '00:00:00');

									// Subtract the total time difference from $value['total_time']
									$value['total_time'] = strtotime($value['total_time']) - strtotime($total_time_formatted);

									$formatted_total_time = gmdate("H:i:s", abs($value['total_time']));

									$value['total_time'] = $formatted_total_time;

									// Update $value['in_time'] with $get_dept_time

									$value['in_time'] = $get_dept_time;

									// if uacc_id is not exists then push this array below main array
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $actual_In_time, 'out_time' => $get_dept_time, 'total_time' => '00:00:00', 'is_entry_out_time' => TRUE], ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => FALSE]]];
								}
								else {
									// if date is not same then push below array into main array
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]];
								}
							}
						}
					}
					else {
						$is_entry_out_of_timing = FALSE;
						if ($value['is_dept_time'] == 1) {
							// if uacc_id is not exists then push this array below main array
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]]]);
						}
						elseif ($value['out_time'] < $get_dept_time) {
							$is_entry_out_of_timing = TRUE;
							$value['total_time'] = '00:00:00';
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]]]);
						}
						elseif ($value['in_time'] < $get_dept_time) {
							$actual_In_time = $value['in_time'];
							$total_time_difference = strtotime($get_dept_time) - strtotime($value['in_time']);
							$total_time_hours = floor($total_time_difference / 3600); // Get total hours
							$total_time_minutes = floor(($total_time_difference % 3600) / 60); // Get remaining minutes

							// Format the total time difference
							$total_time_formatted = sprintf("%02d:%02d:%02d", $total_time_hours, $total_time_minutes, '00:00:00');

							// Subtract the total time difference from $value['total_time']
							$value['total_time'] = strtotime($value['total_time']) - strtotime($total_time_formatted);

							$formatted_total_time = gmdate("H:i:s", abs($value['total_time']));

							$value['total_time'] = $formatted_total_time;

							// Update $value['in_time'] with $get_dept_time

							$value['in_time'] = $get_dept_time;

							// if uacc_id is not exists then push this array below main array
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $actual_In_time, 'out_time' => $get_dept_time, 'total_time' => '00:00:00', 'is_entry_out_time' => true], ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => false]]]]);
						}
						else {
							// if uacc_id is not exists then push this array below main array
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]]]);
						}
					}
				}
				else { //Pass user Flage False to calculate this part
					if (isset($row_index[$value['uacc_id']])) {
						$found_key = $row_index[$value['uacc_id']];
						// check uacc_id exists in main array
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							if (in_array($value['date'], array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($value['date'], array_column($datas, 'date'));
								if ($found_dt_key !== false) {

									// Added this code if any entry status is 0 then final status is 0 and total time NULL.
									if (empty($value['status'])) {
										$attd_data[$found_key]['date'][$found_dt_key]['status'] = $value['status'];
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = NULL;
									}

									$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];

									$total_time = $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'];
									if ($total_time != null) {
										// sum of total_in_out time
										$in_out_total = date('H:i:s', strtotime(sum_of_multiple_time([$total_time, $value['total_time']])));
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
									}
								}
							}
							else {
								// if date is not same then push below array into main array
								$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]];
							}
						}
					}
					else {
						// if uacc_id is not exists then push this array below main array
						$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'is_entry_edited' => (isset($value['is_entry_edited']) ? $value['is_entry_edited'] : 0), 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]]]);
					}
				}
				if (!isset($row_index[$value['uacc_id']]) && !empty($attd_data)) {
					end($attd_data);
					if ($attd_data[key($attd_data)]['uacc_id'] == $value['uacc_id']) {
						$row_index[$value['uacc_id']] = key($attd_data);
					}
				}
			}
		}
		if (isset($attd_data) && !empty($attd_data)) {
			$return_data['daily'] = $attd_data;
			$return_data['dept_time'] = $user_dept_time;
			$holiday_cache = $saturday_cache = array();

			$dataArrayVal = array();
			foreach ($attd_data as $attd) {
				$in_out_avg = array();
				$user_inout_total_id = array();
				$userFirstInLastOut = intval(0);
				$present_day = 0;
				$in_out_total_avg = "00:00";
				$uacc_id = $attd['uacc_id'];
				if (isset($attd['date']) && !empty($attd['date'])) {
					foreach ($attd['date'] as $date) {
						if (!empty($date['in_out_total']) && $date['status'] == 1) {
							if (!in_array($date['date'], $working_days)) { //Only working days hours count in monthly average
								continue;
							}
							//check from working master table, if working day flag same as regular day then count montly average else not count hours in monthly hours
							if (in_array($date['date'], $workingDaysFromTable)) {
								if (!array_key_exists($date['date'], $saturday_cache)) {
									$saturday_cache[$date['date']] = getWorkingDaysFromTable($date['date']);
								}
								$dayAsLastSaturday = $saturday_cache[$date['date']];
								if ($dayAsLastSaturday) {
									continue;
								}
							}

							if (!array_key_exists($date['date'], $holiday_cache)) {
								$holiday_cache[$date['date']] = holidays_hours_not_count($date['date']);
							}
							if ($holiday_cache[$date['date']]) { //If date as holiday then not count hours in average and all hours
								if (last_saturday_check_month($date['date'])) { //If saturday is not last saturday than continue
									$in_out_avg[] = $date['date'] . ' ' . $date['in_out_total'];
									if (strtotime($date['in_out_total']) > strtotime($average_hours)) {
										$present_day += 1;
									}
									else if (strtotime($date['in_out_total']) >= strtotime($average_hours1)) {
										$present_day += 1;
									}
									else if (strtotime($date['in_out_total']) < strtotime($average_hours1) && strtotime($date['in_out_total']) >= strtotime($average_hours2)) {
										$present_day += 0.5;
									}
									else if (strtotime($date['in_out_total']) < strtotime($average_hours2)) {
										$present_day += 0;
									}
								} //End condition for last saturday check	
							} //End condition for holiday hours not count	
						}
						else {
							$in_out_avg[] = $date['date'] . ' 00:00:00';
						//$present_day += 1;
						}
					}
				}
				if (!empty($in_out_avg)) {
					$avg_hrs = getMonthlyAverageTime($in_out_avg, $present_day);
					$avg_seconds = getTotalAverageSeconds($in_out_avg, $present_day);
					$return_data['monthly'][$uacc_id] = [
						"user_name" => $attd['user_name'],
						"present_day" => $present_day,
						"average_hours" => $avg_hrs,
						"total_seconds" => $avg_seconds,
						"get_dept_time" => $user_dept_time[$uacc_id]
					];
				}
			}
		}
	}
	return $return_data;
}

/** get ESIC salary Flage */
function get_user_salary_flage($uacc_id = NULL)
{
	$CI = & get_instance();
	$return_data = 0;
	$sql_select = array('is_esic_emp');
	$CI->db->select($sql_select);
	$CI->db->where('is_delete', FALSE);
	if (!empty($uacc_id)) {
		$CI->db->where('uacc_id', $uacc_id);
	}
	$CI->db->from('user_account_salary');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$dataResult = $sql_query->row();
		$return_data = $dataResult->is_esic_emp;
	}
	return $return_data;

}

/**This function is use for if holidays hours not count for salary generation and make it holidays */
/**If find holidays then return false */
function holidays_hours_not_count($date = NULL)
{
	$CI = & get_instance();
	$return_data = true;

	$sql_select = array('hldm_date', 'hldm_title', 'hldm_message');
	$CI->db->select($sql_select);
	$CI->db->where('hldm_is_active', TRUE);
	if (!empty($date)) {
		$CI->db->where('hldm_date', $date);
	}
	$CI->db->from('holiday_master');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = false;
	}
	return $return_data;
}

/** this function is used for check last saturday of Month */
/** If saturday is last then return false otherwise return true */
function last_saturday_check_month($date)
{
	$return_data = TRUE;
	$start_time = new DateTime($date . "00:00:00");

	if (intval($start_time->format('w')) === intval(6)) {
		$last_saturday = intval(date('d', strtotime("last sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));

		if ((intval($start_time->format('d')) === $last_saturday)) {
			$return_data = FALSE;
		}
	}
	return $return_data;
}

function getLastSaturday($year, $month)
{
	// Create a date string for the first day of the next month
	$nextMonth = strtotime("first day of +1 month", strtotime("$year-$month-01"));

	// Get the last day of the current month by subtracting one day from the first day of the next month
	$lastDayOfMonth = strtotime("-1 day", $nextMonth);

	// Find the last Saturday of the month by subtracting the days since the last Saturday
	$lastSaturday = strtotime("last saturday", $lastDayOfMonth);

	return date("Y-m-d", $lastSaturday);
}

/** Return True, If system count last saturday of Month*/
function isLastSaturdayOfMonth($date)
{
	$returnData = FALSE;
	$start_time = new DateTime($date . "00:00:00");
	if (intval($start_time->format('w')) === intval(6)) {
		$last_saturday = intval(date('d', strtotime("last sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
		if ((intval($start_time->format('d')) === $last_saturday)) {
			$returnData = TRUE;
		}
	}
	return $returnData;
}

/**This function is use for salary and count working saturday average for generating salary. this function use for generating salary */
function getMonthlyAverageTimeUsingParameter_salary($user_account = NULL, $req_view_month = NULL, $department = NULL, $req_view_from_date = NULL, $req_view_to_date = NULL, $is_weekend = false)
{
	$CI = & get_instance();
	$working_days = array();
	$workingDaysFromTable = array();
	if ($is_weekend == true && isset($req_view_month) && !is_null($req_view_month)) {
		$working_days = get_working_days($req_view_month);
		$workingDaysFromTable = get_working_days_from_table($req_view_month);
	}

	/*New code Added*/
	$CI->db->select('average_month_hours, average_day_hours, average_halfday_hours');
	$CI->db->where('pref_id', 1);
	$CI->db->from('preferences');
	$return_data = $CI->db->get()->row();
	$average_hours = $return_data->average_month_hours;
	$average_hours1 = $return_data->average_day_hours;
	$average_hours2 = $return_data->average_halfday_hours;
	/*End*/

	$return_data = array();
	$sql_select = array('t1.hrm_card_id', 't1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);
	// /$CI->db->where('t1.hrm_card_id !=', null);

	if (isset($req_view_month) && !is_null($req_view_month)) {
		$req_view_month = DateTime::createFromFormat('m-Y', $req_view_month)->format("Y-m-01");
		$start_date = date('Y-m-d', strtotime($req_view_month));
		$end_date = date('Y-m-t', strtotime($req_view_month));
		$CI->db->where('t2.date >=', $start_date);
		$CI->db->where('t2.date <=', $end_date);
	}
	if (isset($user_account) && !is_null($user_account) && !is_array($user_account)) {
		$CI->db->where('t1.uacc_id', $user_account);
	}
	if (isset($user_account) && !is_null($user_account) && is_array($user_account)) {
		$CI->db->where_in('t1.uacc_id', $user_account);
	}
	if (isset($department) && !is_null($department)) {
		$CI->db->where('t3.uacc_ext_dept_id', $department);
	}
	if (isset($req_view_from_date) && !is_null($req_view_from_date)) {
		$req_view_from_date = DateTime::createFromFormat('d-m-Y', $req_view_from_date)->format("Y-m-d");
		$CI->db->where('t2.date >=', $req_view_from_date);
	}
	if (isset($req_view_to_date) && !is_null($req_view_to_date)) {
		$req_view_to_date = DateTime::createFromFormat('d-m-Y', $req_view_to_date)->format("Y-m-d");
		$CI->db->where('t2.date <=', $req_view_to_date);
	}

	$CI->db->order_by('t1.first_name', 'asc');
	$CI->db->order_by('t1.last_name', 'asc');
	$CI->db->order_by('t2.date', 'desc');
	$CI->db->order_by('t2.in_time', 'asc');
	$CI->db->order_by('t2.out_time', 'asc');
	$CI->db->from('user_accounts t1');
	$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
	$CI->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");

	$sql_query = $CI->db->get();

	if ($sql_query->num_rows() > 0) {
		$result_data = $sql_query->result_array();

		$attd_data = array();
		if (isset($result_data) && !empty($result_data)) {
			foreach ($result_data as $value) {
				if ($is_weekend == true && !empty($working_days)) {
					if (!in_array($value['date'], $working_days)) {
						continue;
					}
				}
				$passKey = intval(0);
				$user_inout_total_id = get_user_active_list($value['uacc_id']);
				$userFirstInLastOut = $user_inout_total_id[0]['allow_to_firstin_lastout'];
				$dept_time_flag = $user_inout_total_id[0]['allow_to_show_time'];
				$department_time = get_department_list($user_inout_total_id[0]['uacc_ext_dept_id']);
				$get_dept_time = $department_time[0]['dept_time']; //get the department
				if ($userFirstInLastOut == intval(1)) { //Pass user Flage true to calculate this part
					if (in_array($value['uacc_id'], array_column($attd_data, 'uacc_id'))) {

						$found_key = array_search($value['uacc_id'], array_column($attd_data, 'uacc_id'));
						// check uacc_id exists in main array
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							$currentRecordInDate = intval(0);
							$currentRecordOutDate = intval(0);
							$preRecordInDate = intval(0);
							$preRecordOutDate = intval(0);

							if (in_array($value['date'], array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($value['date'], array_column($datas, 'date'));

								if ($found_dt_key !== false) {
									$currentRecordInDate = strtotime($value['in_time']); //get Current date in time record
									$currentRecordOutDate = strtotime($value['out_time']); //get Current date out time record

									$preRecordInDate = strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']); //get previous date in time
									$preRecordOutDate = strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']); //get previous date out time

									//When previous in time is empty then run this condition and check
									if (empty($preRecordInDate)) {
										//When user in time is null before out time entry then run this conditions
										if ($preRecordOutDate < $currentRecordInDate) {
											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];
											$attd_data[$found_key]['date'][$found_dt_key]['status'] = FALSE;
											$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = NULL;
										}
										else {
											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time'] = $value['in_time'];

											$totalTime = (strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']) - strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']));

											$hours = intval($totalTime / 3600);
											$seconds_remain = ($totalTime - ($hours * 3600));

											$minutes = intval($seconds_remain / 60);
											$seconds = ($seconds_remain - ($minutes * 60));

											$in_out_total = date('H:i:s', strtotime("$hours:$minutes:$seconds"));

											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['total_time'] = $in_out_total;
											$attd_data[$found_key]['date'][$found_dt_key]['status'] = TRUE;
											$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
										}
									}
									else {
										//Once user have completed process and after in the entry and not out the entry then showing miss punch
										if (empty($preRecordOutDate)) {
											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time'] = $value['out_time'];
											$totalTime = (strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']) - strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']));

											$hours = intval($totalTime / 3600);
											$seconds_remain = ($totalTime - ($hours * 3600));

											$minutes = intval($seconds_remain / 60);
											$seconds = ($seconds_remain - ($minutes * 60));

											$in_out_total = date('H:i:s', strtotime("$hours:$minutes:$seconds"));

											$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['total_time'] = $in_out_total;
											$attd_data[$found_key]['date'][$found_dt_key]['status'] = TRUE;
											$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;

										}
										elseif ($preRecordOutDate < $currentRecordInDate) {
											if (empty($currentRecordOutDate)) {
												//NOTE: only we can remove all past entrys then this issue resolved
												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];
												$attd_data[$found_key]['date'][$found_dt_key]['status'] = FALSE;
												$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = NULL;
											}
											else {

												$countTimeEntry = count($attd_data[$found_key]['date'][$found_dt_key]['in_out']);
												if ($countTimeEntry > 1) {
													//Remove other entrys only first in last out is show
													$attd_data[$found_key]['date'][$found_dt_key]['in_out'] = array_filter($attd_data[$found_key]['date'][$found_dt_key]['in_out'], function ($key) {
														return $key === 0;
													}, ARRAY_FILTER_USE_KEY);
												}

												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time'] = $attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time'];
												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time'] = $value['out_time'];
												$totalTime = (strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['out_time']) - strtotime($attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['in_time']));

												$hours = intval($totalTime / 3600);
												$seconds_remain = ($totalTime - ($hours * 3600));

												$minutes = intval($seconds_remain / 60);
												$seconds = ($seconds_remain - ($minutes * 60));

												$in_out_total = date('H:i:s', strtotime("$hours:$minutes:$seconds"));

												$attd_data[$found_key]['date'][$found_dt_key]['in_out'][$passKey]['total_time'] = $in_out_total;
												$attd_data[$found_key]['date'][$found_dt_key]['status'] = TRUE;
												$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
											}
										}
									}
								}
							}
							else {
								// if date is not same then push below array into main array
								$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]];
							}
						}

					}
					else {
						// if uacc_id is not exists then push this array below main array
						$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]]]);
					}
				}
				elseif ($dept_time_flag == 1) {
					if (in_array($value['uacc_id'], array_column($attd_data, 'uacc_id'))) {
						$found_key = array_search($value['uacc_id'], array_column($attd_data, 'uacc_id'));
						// check uacc_id exists in main array
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							if (in_array($value['date'], array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($value['date'], array_column($datas, 'date'));
								if ($found_dt_key !== false) {
									// Added this code if any entry status is 0 then final status is 0 and total time NULL.
									if (empty($value['status'])) {
										$attd_data[$found_key]['date'][$found_dt_key]['status'] = $value['status'];
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = null;
									}
									$is_entry_out_of_timing = FALSE;
									if ($value['is_dept_time'] == 1) {
										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing];
									}
									elseif ($value['out_time'] < $get_dept_time) {
										$is_entry_out_of_timing = TRUE;
										$value['total_time'] = '00:00:00';
										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing];
									}
									elseif ($value['in_time'] < $get_dept_time) {
										$is_entry_out_of_timing = TRUE;
										$actual_In_time = $value['in_time'];
										$total_time_difference = strtotime($get_dept_time) - strtotime($value['in_time']);
										$total_time_hours = floor($total_time_difference / 3600); // Get total hours
										$total_time_minutes = floor(($total_time_difference % 3600) / 60); // Get remaining minutes

										// Format the total time difference
										$total_time_formatted = sprintf("%02d:%02d:%02d", $total_time_hours, $total_time_minutes, '00:00:00');

										// Subtract the total time difference from $value['total_time']
										$value['total_time'] = strtotime($value['total_time']) - strtotime($total_time_formatted);

										$formatted_total_time = gmdate("H:i:s", abs($value['total_time']));

										$value['total_time'] = $formatted_total_time;

										// Update $value['in_time'] with $get_dept_time

										$value['in_time'] = $get_dept_time;

										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $actual_In_time, 'out_time' => $get_dept_time, 'total_time' => '00:00:00', 'is_entry_out_time' => TRUE];

										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => FALSE];

									}
									else {
										$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing];
									}

									$total_time = $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'];
									// $total_time_time = $value['in_time'] - $get_dept_time;
									if ($total_time != null) {
										// sum of total_in_out time
										$in_out_total = date('H:i:s', strtotime(sum_of_multiple_time([$total_time, $value['total_time']])));
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
									}
								}
							}
							else {
								$is_entry_out_of_timing = false;
								if ($value['is_dept_time'] == 1) {
									// if date is not same then push below array into main array
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]];
								}
								elseif ($value['out_time'] < $get_dept_time) {
									$is_entry_out_of_timing = true;
									$value['total_time'] = '00:00:00';
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]];

								}
								elseif ($value['in_time'] < $get_dept_time) {
									$actual_In_time = $value['in_time'];
									$total_time_difference = strtotime($get_dept_time) - strtotime($value['in_time']);
									$total_time_hours = floor($total_time_difference / 3600); // Get total hours
									$total_time_minutes = floor(($total_time_difference % 3600) / 60); // Get remaining minutes

									// Format the total time difference
									$total_time_formatted = sprintf("%02d:%02d:%02d", $total_time_hours, $total_time_minutes, '00:00:00');

									// Subtract the total time difference from $value['total_time']
									$value['total_time'] = strtotime($value['total_time']) - strtotime($total_time_formatted);

									$formatted_total_time = gmdate("H:i:s", abs($value['total_time']));

									$value['total_time'] = $formatted_total_time;

									// Update $value['in_time'] with $get_dept_time

									$value['in_time'] = $get_dept_time;

									// if uacc_id is not exists then push this array below main array
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $actual_In_time, 'out_time' => $get_dept_time, 'total_time' => '00:00:00', 'is_entry_out_time' => TRUE], ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => FALSE]]];
								}
								else {
									// if date is not same then push below array into main array
									$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]];
								}
							}
						}
					}
					else {
						$is_entry_out_of_timing = FALSE;
						if ($value['is_dept_time'] == 1) {
							// if uacc_id is not exists then push this array below main array
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]]]);
						}
						elseif ($value['out_time'] < $get_dept_time) {
							$is_entry_out_of_timing = TRUE;
							$value['total_time'] = '00:00:00';
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]]]);
						}
						elseif ($value['in_time'] < $get_dept_time) {
							$actual_In_time = $value['in_time'];
							$total_time_difference = strtotime($get_dept_time) - strtotime($value['in_time']);
							$total_time_hours = floor($total_time_difference / 3600); // Get total hours
							$total_time_minutes = floor(($total_time_difference % 3600) / 60); // Get remaining minutes

							// Format the total time difference
							$total_time_formatted = sprintf("%02d:%02d:%02d", $total_time_hours, $total_time_minutes, '00:00:00');

							// Subtract the total time difference from $value['total_time']
							$value['total_time'] = strtotime($value['total_time']) - strtotime($total_time_formatted);

							$formatted_total_time = gmdate("H:i:s", abs($value['total_time']));

							$value['total_time'] = $formatted_total_time;

							// Update $value['in_time'] with $get_dept_time

							$value['in_time'] = $get_dept_time;

							// if uacc_id is not exists then push this array below main array
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $actual_In_time, 'out_time' => $get_dept_time, 'total_time' => '00:00:00', 'is_entry_out_time' => true], ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => false]]]]);
						}
						else {
							// if uacc_id is not exists then push this array below main array
							$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time'], 'is_entry_out_time' => $is_entry_out_of_timing]]]]);
						}
					}
				}
				else { //Pass user Flage False to calculate this part
					if (in_array($value['uacc_id'], array_column($attd_data, 'uacc_id'))) {
						$found_key = array_search($value['uacc_id'], array_column($attd_data, 'uacc_id'));
						// check uacc_id exists in main array
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							if (in_array($value['date'], array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($value['date'], array_column($datas, 'date'));
								if ($found_dt_key !== false) {
									$attd_data[$found_key]['date'][$found_dt_key]['in_out'][] = ['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];

									$total_time = $attd_data[$found_key]['date'][$found_dt_key]['in_out_total'];
									if ($total_time != null) {
										// sum of total_in_out time
										$in_out_total = date('H:i:s', strtotime(sum_of_multiple_time([$total_time, $value['total_time']])));
										$attd_data[$found_key]['date'][$found_dt_key]['in_out_total'] = $in_out_total;
									}
								}
							}
							else {
								// if date is not same then push below array into main array
								$attd_data[$found_key]['date'][] = ['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]];
							}
						}
					}
					else {
						// if uacc_id is not exists then push this array below main array
						$attd_data[] = array('uacc_id' => $value['uacc_id'], 'user_name' => $value['user_name'], 'date' => [['date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['date' => $value['date'], 'in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]]]);
					}
				}
			}
		}

		if (isset($attd_data) && !empty($attd_data)) {
			$return_data['daily'] = $attd_data;
			foreach ($attd_data as $attd) {
				$in_out_avg = array();
				$present_day = 0;
				$present_day_avg = 0;
				$in_out_total_avg = "00:00";
				$uacc_id = $attd['uacc_id'];
				if (isset($attd['date']) && !empty($attd['date'])) {
					foreach ($attd['date'] as $date) {
						$dayAsLastSaturday = FALSE;
						if (!empty($date['in_out_total']) && $date['status'] == 1) {
							if (holidays_hours_not_count($date['date'])) { //If on date is holiday then not count hours and day for salary creation
								if (in_array($date['date'], $workingDaysFromTable)) {
									$dayAsLastSaturday = getWorkingDaysFromTable($date['date']);
								}
								//Check if last saturday of the month or working day work as last saturday
								if (isLastSaturdayOfMonth($date['date']) || $dayAsLastSaturday) {
									if (strtotime($date['in_out_total']) > strtotime($average_hours)) {
										$present_day_avg -= 1;
									}
									else if (strtotime($date['in_out_total']) >= strtotime($average_hours1)) {
										$present_day_avg -= 1;
									}
									else if (strtotime($date['in_out_total']) < strtotime($average_hours1) && strtotime($date['in_out_total']) >= strtotime($average_hours2)) {
										$present_day_avg -= 0.5;
									}
									else if (strtotime($date['in_out_total']) < strtotime($average_hours2)) {
										$present_day_avg -= 0;
									}
								}
								else {
									$in_out_avg[] = $date['date'] . ' ' . $date['in_out_total'];
								}

								if (strtotime($date['in_out_total']) > strtotime($average_hours)) {
									$present_day += 1;
									$present_day_avg += 1;
								}
								else if (strtotime($date['in_out_total']) >= strtotime($average_hours1)) {
									$present_day += 1;
									$present_day_avg += 1;
								}
								else if (strtotime($date['in_out_total']) < strtotime($average_hours1) && strtotime($date['in_out_total']) >= strtotime($average_hours2)) {
									$present_day += 0.5;
									$present_day_avg += 0.5;
								}
								else if (strtotime($date['in_out_total']) < strtotime($average_hours2)) {
									$present_day += 0;
									$present_day_avg += 0;
								}
							}
						}
						else {
							$in_out_avg[] = $date['date'] . ' 00:00:00';
						//$present_day += 1;
						}
					}
				}

				if (!empty($in_out_avg)) {
					//$avg_hrs = getMonthlyAverageTime($in_out_avg, $present_day);
					//$avg_hrs = getMonthlyAverageTime($in_out_avg, $present_day_avg);//this line pass
					$total_hours = getTotalAverageSeconds($in_out_avg, $present_day_avg);
					$average = $total_hours / $present_day_avg;
					$avg_hrs = total_hours_count_with_seconds($average);
					$avg_seconds = getTotalAverageSeconds($in_out_avg, $present_day);

					$return_data['monthly'][$uacc_id] = [
						"uacc_id" => $uacc_id,
						"user_name" => $attd['user_name'],
						"present_day" => $present_day,
						"average_hours" => $avg_hrs,
						"total_seconds" => $avg_seconds,
					];
				}
			}
		}
	}
	return $return_data;
}

function addLessHoursLeave($data = array(), $month = NULL, $year = NULL, $timesheet_leave = NULL)
{
	$CI = & get_instance();
	$setting_average_hours = getDayHoursSetting();
	$average_day_hours = $setting_average_hours->average_day_hours;
	$average_halfday_hours = $setting_average_hours->average_halfday_hours;
	$app_settings_9 = $CI->config->item("app_settings_9");
	$is_intern = $app_settings_9[2]['key'];

	if (!empty($data)) {
		$CI = & get_instance();
		foreach ($data as $key => $value) {
			$month_year = $month . "-" . $year;

			removeSystemLeave($value['uacc_id'], $value['date'], $month, $year);

			$get_leave_data = array();
			$get_leave_data = get_month_leave_detail($value['uacc_id'], $month_year);
			$key = array_search($value['date'] . " 00:00:00", array_column($get_leave_data, 'leav_start_date'));

			$user_data = get_user_profile($value['uacc_id']);
			$leave_primary_type = LEAVE_PRIMARY_TYPE_PROBATION;
			if ($user_data['uacc_ext_confirmation_date'] != '' && $user_data['uacc_ext_confirmation_date'] != NULL) {
				$confirmation_date = DateTime::createFromFormat('Y-m-d H:i:s', $user_data['uacc_ext_confirmation_date'] . " 00:00:00");
				$genrate_date = DateTime::createFromFormat('Y-m-d H:i:s', $year . '-' . $month . '-10' . " 00:00:00");
				if ($confirmation_date <= $genrate_date) {
					$leave_primary_type = LEAVE_PRIMARY_TYPE_PAID;
				}
			}
			else if ($user_data['uacc_ext_join_status'] == $is_intern && $user_data['uacc_ext_probation_date'] == '') {
				$leave_primary_type = LEAVE_PRIMARY_TYPE_INTERNSHIP;
			}

			$leav_uacc_id = $value['uacc_id'];
			$leave_d = DateTime::createFromFormat('Y-m-d', $value['date']);
			$leav_date = $value['date'];
			$leav_type_system = 2;
			$list = $CI->config->item("app_settings_7");
			$approve_key = array_search("status_approve", array_column($list, 'dev_key'));

			$setting_average_hours = getDayHoursSetting();
			$average_day_hours = $setting_average_hours->average_day_hours;
			$average_halfday_hours = $setting_average_hours->average_halfday_hours;
			$getRequestedMonth = date("m-Y", strtotime($leav_date));
			$getWorkingDays = get_working_days($getRequestedMonth);

			if (in_array($leav_date, $getWorkingDays)) { //check leave add for working days
				if (holidays_hours_not_count($leav_date)) { //if leave date from holiday master table then not add custom leave
					if ($value['in_out_total'] < $average_halfday_hours) {
						if ($key !== FALSE) {
							if ($get_leave_data[$key]['leav_type'] == 2) {
								//Add half leave
								$leav_type = 2;
								if ($leave_primary_type == 2) {
									$leav_reason = "Half day paid leave added by " . $CI->config->item('system_name') . " as there is less then " . $average_halfday_hours . " hours recorded for " . $leave_d->format("j M, Y");
								}
								elseif ($leave_primary_type == 3) {
									$leav_reason = "Half day probation leave added by " . $CI->config->item('system_name') . " as there is less then " . $average_halfday_hours . " hours recorded for " . $leave_d->format("j M, Y");
								}
								else {
									$leav_reason = "Half day internship leave added by " . $CI->config->item('system_name') . " as there is less then " . $average_halfday_hours . " hours recorded for " . $leave_d->format("j M, Y");
								}
								$leav_no_of_days = '0.5';
								$leav_status = $list[$approve_key]['key'];
								$leave = addcustomleave($leav_uacc_id, $leav_reason, $leav_date, $leav_type, $leave_primary_type, $leav_no_of_days, $leav_status, $leav_type_system);
							}
						}
						else {
							//full leave
							$leav_type = 1;
							if ($leave_primary_type == 2) {
								$leav_reason = "Paid leave is added by " . $CI->config->item('system_name') . " as there is less then " . $average_halfday_hours . " hours recorded for " . $leave_d->format("j M, Y");
							}
							elseif ($leave_primary_type == 3) {
								$leav_reason = "Probation leave added by " . $CI->config->item('system_name') . " as there is less then " . $average_halfday_hours . " hours recorded for " . $leave_d->format("j M, Y");
							}
							else {
								$leav_reason = "Internship leave added by " . $CI->config->item('system_name') . " as there is less then " . $average_halfday_hours . " hours recorded for " . $leave_d->format("j M, Y");
							}
							$leav_no_of_days = '1';
							$leav_status = $list[$approve_key]['key'];
							$leave = addcustomleave($leav_uacc_id, $leav_reason, $leav_date, $leav_type, $leave_primary_type, $leav_no_of_days, $leav_status, $leav_type_system);
						}
					}
					else {
						if ($key === FALSE) {
							//add half leave
							$leav_type = 2;
							if ($leave_primary_type == 2) {
								$leav_reason = "Half day paid leave is added by " . $CI->config->item('system_name') . " as there is less then " . $average_day_hours . " hours recorded for " . $leave_d->format("j M, Y");
							}
							elseif ($leave_primary_type == 3) {
								$leav_reason = "Half day probation leave is added by " . $CI->config->item('system_name') . " as there is less then " . $average_day_hours . " hours recorded for " . $leave_d->format("j M, Y");
							}
							else {
								$leav_reason = "Half day internship leave is added by " . $CI->config->item('system_name') . " as there is less then " . $average_day_hours . " hours recorded for " . $leave_d->format("j M, Y");
							}
							$leav_no_of_days = '0.5';
							$leav_status = $list[$approve_key]['key'];
							$leave = addcustomleave($leav_uacc_id, $leav_reason, $leav_date, $leav_type, $leave_primary_type, $leav_no_of_days, $leav_status, $leav_type_system);
						}
					}
				} //End if condition check with if leave has not in holiday table
			} //End condition for working days
		}
		return TRUE;
	}

	return FALSE;
}

// function addLwpLeave($user_id = NULL, $get_time_by_month_dt = NULL, $start_date = NULL, $end_date = NULL){
// 	$CI = &get_instance();
// 	$return_data = true;
// 	$holiday_list = array();
// 	$leave_date_list = array();
// 	$in_out_date = array();
// 	$get_leave_apply_data = array();
// 	$working_days_list = array();
// 	$get_holiday = array();
// 	$list_working_days = array();

// 	$working_days_list = get_working_days($get_time_by_month_dt);
// 	$get_holiday = get_holiday_list($start_date, $end_date);

// 	foreach ($get_holiday as $key => $holiday) {
// 		$holiday_list[] = $holiday['hldm_date']; 
// 	}
// 	$list_working_days = array_diff($working_days_list, $holiday_list);//Get only working days, not count holiday

// 	//query for get in-out days list
// 	$sql_select = array('t1.hrm_card_id', 't1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
// 	$CI->db->select($sql_select);
// 	$CI->db->where('t1.uacc_active', TRUE);
// 	$CI->db->where('t2.date >=', $start_date);
// 	$CI->db->where('t2.date <=', $end_date);
// 	$CI->db->where('t1.uacc_id', $user_id);
// 	$CI->db->from('user_accounts t1');
// 	$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
// 	$CI->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
// 	$sql_query = $CI->db->get();

// 	if ($sql_query->num_rows() > 0) {
// 		$in_out_data = $sql_query->result_array();

// 		if(!empty($in_out_data)){
// 			foreach ($in_out_data as $key => $inout) {
// 				$in_out_date[] = $inout['date'];		
// 			}

// 			//get absent date of user
// 			$in_out_absent_date = array_diff($list_working_days, $in_out_date);//get day list that not punching by user

// 			//Get leave List that user have apply for leave
// 			$get_leave_apply_data = getUserLeaveList($user_id, $start_date, $end_date);
// 			if(!empty($get_leave_apply_data)){
// 				$leave_date_list = [];
// 				foreach ($get_leave_apply_data as $key => $leave_data) {
// 					$st_date = $leave_data['leav_start_date'];
// 					$startDate = new DateTime($st_date);
// 					$leav_start_date = $startDate->format('Y-m-d');

// 					$en_date = $leave_data['leav_end_date'];
// 					$endDate = new DateTime($en_date);
// 					$leav_end_date = $endDate->format('Y-m-d');

// 					if($leav_start_date == $leav_end_date){
// 						$leave_date_list[] = $leav_start_date;
// 					}else{
// 						$get_range_date = getDatesFromRange($leav_start_date, $leav_end_date);
// 						foreach ($get_range_date as $key => $value) {
// 							array_push($leave_date_list, $value);
// 						}
// 					}
// 				}
// 			}

// 			//get day that not apply leave and that date count as LWP.
// 			$LWP_day_list = array_diff($in_out_absent_date, $leave_date_list);

// 			//remove LWP leave before insert
// 			removeLWPLeave($user_id, $start_date, $end_date); /** Just Comment this function open */

// 			if(!empty($LWP_day_list)){//check lwp leave is not empty
// 				foreach ($LWP_day_list as $key => $lwp_list) {
// 					$date = date_create($lwp_list);
// 					$reason_date = date_format($date,"j M, Y");
// 					$lwp_leave_data = array(
// 						"leav_primary_type" => LEAVE_PRIMARY_TYPE_LWP,
// 						"leav_type" => 1,
// 						'leav_reason' => "LWP leave added by ".$CI->config->item('system_name')." for ".$reason_date,
// 						'leav_no_of_days' => 1,
// 						'leav_start_date' => $lwp_list,
// 						'leav_end_date' => $lwp_list,
// 						"leav_uacc_id" => $user_id,
// 						"leav_status" => LEAVE_STATUS_APPROVE,
// 						"leav_type_system" => 0,
// 						"leav_created_by" => $CI->auth->get_user_id(),
// 						"leav_updated_by" => $CI->auth->get_user_id(),
// 						"leav_created_date" => date("Y-m-d H:i:s"),
// 						"leav_updated_date" => date("Y-m-d H:i:s"),
// 						"leav_is_delete" => FALSE,
// 					);
// 					$lwp_leave_add = $CI->db->insert("leave_master", $lwp_leave_data);
// 				}
// 			}	
// 		}
// 	}
// 	return $return_data;
// }

function addLwpLeave($user_id = NULL, $get_time_by_month_dt = NULL, $start_date = NULL, $end_date = NULL)
{
	$CI = & get_instance();
	$return_data = true;
	$holiday_list = array();
	$leave_date_list = array();
	$in_out_date = array();
	$get_leave_apply_data = array();
	$working_days_list = array();
	$get_holiday = array();
	$list_working_days = array();

	$working_days_list = get_working_days($get_time_by_month_dt);
	$get_holiday = get_holiday_list($start_date, $end_date);
	$setting_average_hours = getDayHoursSetting();
	$average_day_hours = $setting_average_hours->average_day_hours;
	$average_halfday_hours = $setting_average_hours->average_halfday_hours;

	foreach ($get_holiday as $key => $holiday) {
		$holiday_list[] = $holiday['hldm_date'];
	}
	$list_working_days = array_diff($working_days_list, $holiday_list); //Get only working days, not count holiday

	//query for get in-out days list
	$sql_select = array('t1.hrm_card_id', 't1.uacc_id', "CONCAT_WS(' ',first_name,last_name)  AS user_name", "t2.*");
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t2.date >=', $start_date);
	$CI->db->where('t2.date <=', $end_date);
	$CI->db->where('t1.uacc_id', $user_id);
	$CI->db->from('user_accounts t1');
	$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
	$CI->db->join('user_accounts_extrainfo t3', 't1.uacc_id = t3.uacc_id', "inner join");
	$sql_query = $CI->db->get();

	if ($sql_query->num_rows() > 0) {
		$in_out_data = $sql_query->result_array();

		if (!empty($in_out_data)) {
			foreach ($in_out_data as $key => $inout) {
				$in_out_date[] = $inout['date'];
			}

			//get absent date of user
			$in_out_absent_date = array_diff($list_working_days, $in_out_date); //get day list that not punching by user

			//Get leave List that user have apply for leave
			$get_leave_apply_data = getUserLeaveList($user_id, $start_date, $end_date);
			if (!empty($get_leave_apply_data)) {
				$leave_date_list = [];
				$half_day_leave_date_list = [];
				$half_day_dates = [];
				$list = $CI->config->item("app_settings_14");
				$system_leave = array_search("system_leave", array_column($list, 'dev_key'));
				$leav_system_type = $list[$system_leave]['key'];
				// echo "<pre>";
				// print_r($in_out_absent_date);
				// die;
				foreach ($get_leave_apply_data as $key => $leave_data) {
					$st_date = $leave_data['leav_start_date'];
					$startDate = new DateTime($st_date);
					$leav_start_date = $startDate->format('Y-m-d');

					$en_date = $leave_data['leav_end_date'];
					$endDate = new DateTime($en_date);
					$leav_end_date = $endDate->format('Y-m-d');
					if ($leave_data["leav_type"] == 2 && $leave_data["leav_primary_type"] != $leav_system_type) {
						if (in_array($leav_start_date, $half_day_dates)) {
							$index = array_search($leav_start_date, $half_day_leave_date_list);
							if ($index !== false) {
								unset($half_day_leave_date_list[$index]);
								$half_day_leave_date_list = array_values($half_day_leave_date_list);
							}
						}
						else {
							$half_day_dates[] = $leav_start_date;
							$half_day_leave_date_list[] = $leav_start_date;
						}
					}

					if ($leav_start_date == $leav_end_date) {
						if ($leave_data["leav_primary_type"] == $leav_system_type) {
							continue;
						}
						else {
							$leave_date_list[] = $leav_start_date;
						}
					}
					else {
						$get_range_date = getDatesFromRange($leav_start_date, $leav_end_date);
						foreach ($get_range_date as $key => $value) {
							array_push($leave_date_list, $value);
						}
					}
				}
			}
			// echo "<pre>";
			// print_r($leave_date_list);
			// die;
			//get day that not apply leave and that date count as LWP.
			$LWP_day_list = array_diff($in_out_absent_date, $leave_date_list);
			$half_LWP_list = array_intersect($in_out_absent_date, $half_day_leave_date_list);

			//remove LWP leave before insert
			removeLWPLeave($user_id, $start_date, $end_date); /** Just Comment this function open */

			if (!empty($LWP_day_list)) { //check lwp leave is not empty
				foreach ($LWP_day_list as $key => $lwp_list) {
					$date = date_create($lwp_list);
					$reason_date = date_format($date, "j M, Y");
					$lwp_leave_data = array(
						"leav_primary_type" => LEAVE_PRIMARY_TYPE_LWP,
						"leav_type" => 1,
						'leav_reason' => "LWP leave added by " . $CI->config->item('system_name') . " as there is no time track record for " . $reason_date,
						'leav_no_of_days' => 1,
						'leav_start_date' => $lwp_list,
						'leav_end_date' => $lwp_list,
						"leav_uacc_id" => $user_id,
						"leav_status" => LEAVE_STATUS_APPROVE,
						"leav_type_system" => 0,
						"leav_created_by" => $CI->auth->get_user_id(),
						"leav_updated_by" => $CI->auth->get_user_id(),
						"leav_created_date" => date("Y-m-d H:i:s"),
						"leav_updated_date" => date("Y-m-d H:i:s"),
						"leav_ip_address" => $CI->input->ip_address(),
						"leav_is_delete" => FALSE,
					);
					$lwp_leave_add = $CI->db->insert("leave_master", $lwp_leave_data);
				}
			}
			if (!empty($half_LWP_list)) {
				foreach ($half_LWP_list as $key => $lwp_list) {
					$date = date_create($lwp_list);
					$reason_date = date_format($date, "j M, Y");
					$lwp_leave_data = array(
						"leav_primary_type" => LEAVE_PRIMARY_TYPE_LWP,
						"leav_type" => 2,
						'leav_reason' => "Half day LWP leave added by " . $CI->config->item('system_name') . " as there is less then " . $average_day_hours . " hours for " . $reason_date,
						'leav_no_of_days' => 0.5,
						'leav_start_date' => $lwp_list,
						'leav_end_date' => $lwp_list,
						"leav_uacc_id" => $user_id,
						"leav_status" => LEAVE_STATUS_APPROVE,
						"leav_type_system" => 0,
						"leav_created_by" => $CI->auth->get_user_id(),
						"leav_updated_by" => $CI->auth->get_user_id(),
						"leav_created_date" => date("Y-m-d H:i:s"),
						"leav_updated_date" => date("Y-m-d H:i:s"),
						"leav_ip_address" => $CI->input->ip_address(),
						"leav_is_delete" => FALSE,
					);
					$lwp_leave_add = $CI->db->insert("leave_master", $lwp_leave_data);
				}

			}
		}
	}
	return $return_data;
}
//Get user leave list paid, sick, probation leave which leave user have apply
function getUserLeaveList($uacc_id = NULL, $leave_start_date = NULL, $leave_end_date = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$CI->db->select('*');
	$CI->db->from('leave_master');
	$CI->db->where('leav_uacc_id', $uacc_id);
	$CI->db->where('leav_status', LEAVE_STATUS_APPROVE);
	$CI->db->where('leav_is_delete', FALSE);
	$CI->db->where_not_in('leav_primary_type', LEAVE_PRIMARY_TYPE_LWP);
	//$CI->db->where('leav_type_system', 0);

	// $CI->db->group_start();
	// $CI->db->where('leav_primary_type', LEAVE_PRIMARY_TYPE_SICK);
	// $CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_PAID);
	// $CI->db->or_where('leav_primary_type', LEAVE_PRIMARY_TYPE_PROBATION);
	// $CI->db->group_end();

	$CI->db->group_start();

	$CI->db->group_start();
	$CI->db->where('leav_start_date >=', $leave_start_date);
	$CI->db->where('leav_start_date <=', $leave_end_date);
	$CI->db->group_end();

	$CI->db->or_group_start();
	$CI->db->where('leav_end_date >=', $leave_start_date);
	$CI->db->where('leav_end_date <=', $leave_end_date);
	$CI->db->group_end();

	$CI->db->group_end();
	$sql_query = $CI->db->get();

	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

//remove lwp leave before insert
function removeLWPLeave($uacc_id = NULL, $start_date = NULL, $end_date = NULL)
{
	$CI = & get_instance();
	$CI->db->where('leav_primary_type', LEAVE_PRIMARY_TYPE_LWP);
	$CI->db->where('leav_uacc_id', $uacc_id);
	$CI->db->where('is_not_lwp', intval(0));
	$CI->db->group_start();

	$CI->db->group_start();
	$CI->db->where('leav_start_date >=', $start_date);
	$CI->db->where('leav_start_date <=', $end_date);
	$CI->db->group_end();

	$CI->db->or_group_start();
	$CI->db->where('leav_end_date >=', $start_date);
	$CI->db->where('leav_end_date <=', $end_date);
	$CI->db->group_end();

	$CI->db->group_end();

	$CI->db->delete('leave_master');
}

//remove lwp Birthday/Anniversary leave before insert
function removeBirthLwp($uacc_id = NULL, $generate_m = NULL, $generate_y = NULL)
{
	$CI = & get_instance();
	$CI->db->where('leav_primary_type', LEAVE_PRIMARY_TYPE_LWP);
	$CI->db->where('leav_uacc_id', $uacc_id);
	$CI->db->where('is_not_lwp', intval(1));
	$where = '((year(leav_start_date) = ' . $generate_y . ' and month(leav_start_date) = ' . $generate_m . ') or (year(leav_end_date) = ' . $generate_y . ' and month(leav_end_date) = ' . $generate_m . '))';
	$CI->db->where($where);
	$CI->db->delete('leave_master');
}

// Function to get all the dates in given range 
function getDatesFromRange($start, $end, $format = 'Y-m-d')
{
	$array = array();
	$interval = new DateInterval('P1D');
	$realEnd = new DateTime($end);
	$realEnd->add($interval);
	$period = new DatePeriod(new DateTime($start), $interval, $realEnd);

	// Use loop to store date into array 
	foreach ($period as $date) {
		$array[] = $date->format($format);
	}
	// Return the array elements 
	return $array;
}

function removeSystemLeave($uacc_id, $date, $month, $year)
{
	$CI = & get_instance();
	$CI->db->where('leav_type_system', 2);
	$CI->db->where('leav_uacc_id', $uacc_id);
	//$CI->db->where('MONTH(leav_start_date)', $month);
	//$CI->db->where('YEAR(leav_start_date)', $year);
	$CI->db->where('DATE(leav_start_date)', $date);
	$CI->db->from('leave_master');
	$previous_leave = $CI->db->get()->result_array();
	if (isset($previous_leave) && !empty($previous_leave)) {
		foreach ($previous_leave as $previous_leave_data) {
			$leav_start_date = DateTime::createFromFormat('Y-m-d H:i:s', $previous_leave_data['leav_start_date']);
			$leav_end_date = DateTime::createFromFormat('Y-m-d H:i:s', $previous_leave_data['leav_end_date']);
			$leav_primary_type = $previous_leave_data['leav_primary_type'];
			$leav_no_of_days = $previous_leave_data['leav_no_of_days'];

			// Update quater with system leave
			$list = $CI->config->item("app_settings_7");
			$foud_key = array_search("status_approve", array_column($list, 'dev_key'));
			// Delete system leave
			$CI->db->where('leav_id', $previous_leave_data['leav_id']);
			$CI->db->delete('leave_master');
		}
	}
}
function addcustomleave($leav_uacc_id = NULL, $leav_reason = NULL, $leav_date = NULL, $leav_type = NULL, $leave_primary_type = NULL, $leav_no_of_days = NULL, $leav_status = NULL, $leav_type_system = NULL)
{
	$leav_start_date = DateTime::createFromFormat('Y-m-d', $leav_date);
	$leave_add = NULL;
	$CI = & get_instance();

	if ($leav_type == 1) {
		$leav_no_of_days = 1;
	}
	else {
		$leav_no_of_days = 0.5;
	}

	$user_data = array(
		"leav_primary_type" => $leave_primary_type,
		"leav_type" => $leav_type,
		'leav_reason' => $leav_reason,
		'leav_no_of_days' => $leav_no_of_days,
		'leav_start_date' => $leav_date,
		'leav_end_date' => $leav_date,
		"leav_uacc_id" => $leav_uacc_id,
		"leav_status" => $leav_status,
		"leav_type_system" => 2,
		"leav_created_by" => $CI->auth->get_user_id(),
		"leav_updated_by" => $CI->auth->get_user_id(),
		"leav_created_date" => date("Y-m-d H:i:s"),
		"leav_updated_date" => date("Y-m-d H:i:s"),
		"leav_ip_address" => $CI->input->ip_address(),
		"leav_is_delete" => FALSE,
	);

	$leave_add = $CI->db->insert("leave_master", $user_data);
	if ($leave_add) {
		return true;
	}
	return false;
}

function sum_of_multiple_time($times) {
	// array('04:00:00','05:00:00','04:45:30','05:01:10');
	$total_seconds = 0;
	// loop through all the times
	foreach ($times as $time) {
		if ($time != '') {
			$parts = explode(':', $time);
			$hour   = isset($parts[0]) ? (int)$parts[0] : 0;
			$minute = isset($parts[1]) ? (int)$parts[1] : 0;
			$second = isset($parts[2]) ? (int)$parts[2] : 0;
			$total_seconds += ($hour * 3600) + ($minute * 60) + $second;
		}
	}

	$hours   = floor($total_seconds / 3600);
	$total_seconds %= 3600;
	$minutes = floor($total_seconds / 60);
	$seconds = $total_seconds % 60;

	// returns the time formatted as HH:MM:SS
	return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
}

function get_user_based_on_department_or_designation($dept_id = NULL, $desg_id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name", "t1.middle_name", "t1.uacc_email", "t1.uacc_username", "t1.uacc_date_added");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', "left");
	if (isset($dept_id) && !empty($dept_id)) {
		$CI->db->where("t2.uacc_ext_dept_id", $dept_id);
	}
	if (isset($desg_id) && !empty($desg_id)) {
		$CI->db->where("t2.uacc_ext_designation", $desg_id);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function getLessMinutes($user_time)
{
	$CI = & get_instance();
	//$avg_hours = $CI->config->item("average_hours");
	/*New code added*/
	$CI->db->select('average_month_hours');
	$CI->db->where('pref_id', 1);
	$CI->db->from('preferences');
	$return_data = $CI->db->get()->row();
	$avg_hours = $return_data->average_month_hours;
	/*End code*/
	$date = date('Y-m-d');
	// $avg_dt_hour = new DateTime($date . $avg_hours);
	// $user_hour_dt = new DateTime($date . $user_time);

	$user_time = explode(':', $user_time);
	$avg_hours = explode(':', $avg_hours); // 08:45 min
	$user_time = ($user_time[0] * 60) + ($user_time[1]) + ($user_time[2] / 60);
	$avg_hours = ($avg_hours[0] * 60) + ($avg_hours[1]) + ($avg_hours[2] / 60);
	$cut_leave = 0;
	$leave = 0;
	$avg_hours2 = $avg_hours - 15; // 08:30 min
	$avg_hours3 = $avg_hours - 60; // 07:45 min
	if ($user_time < $avg_hours) {
		if (($user_time < $avg_hours) && ($user_time >= $avg_hours2)) {
			$cut_leave = 0.5; // For half day cut
		}
		else {
			for ($i = $avg_hours2; $i >= 0; $i -= 15) {
				if ($user_time >= $i) {

					if ($user_time <= $avg_hours3) {
						$cut_leave = $leave;
						break;
					}
					else {
						$less_hour = $i;
						$cut_leave = $leave + 0.5;
						break;
					}

				}

				$leave++;
			}
		}
	}
	return $cut_leave;

}
function get_employee_present_days($user_account = NULL, $req_view_month = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array('t1.uacc_id', 't2.date');
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t1.hrm_card_id !=', null);

	if (isset($req_view_month) && !is_null($req_view_month)) {
		$req_view_month = DateTime::createFromFormat('m-Y', $req_view_month)->format("Y-m-01");
		$start_date = date('Y-m-d', strtotime($req_view_month));
		$end_date = date('Y-m-t', strtotime($req_view_month));
		$CI->db->where('t2.date >=', $start_date);
		$CI->db->where('t2.date <=', $end_date);
	}
	if (isset($user_account) && !is_null($user_account)) {
		$CI->db->where('t1.uacc_id', $user_account);
	}

	$CI->db->order_by('t2.uacc_id', 'asc');
	$CI->db->order_by('t2.date', 'asc');
	$CI->db->group_by('t2.date');
	$CI->db->group_by('t2.uacc_id');
	$CI->db->from('user_accounts t1');
	$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");

	$sql_query = $CI->db->get();

	if ($sql_query->num_rows() > 0) {
		$result_data = $sql_query->result_array();
		foreach ($result_data as $data) {
			if (array_key_exists($data['uacc_id'], $return_data)) {
				$return_data[$data['uacc_id']]++;
			}
			else {
				$return_data[$data['uacc_id']] = 1;
			}
		}
	}
	return $return_data;
}

function cand_as_emp_exists($id = NULL)
{
	$is_success = FALSE;

	$result = array();
	$CI = & get_instance();

	$sql_select = array("*");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts');

	$CI->db->where('uacc_cand_id', $id);

	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$is_success = TRUE;
	}
	return $is_success;
}

// function forgotCardRequestAllowed($user_account = NULL, $type = NULL, $date = NULL) {
// 	$CI = &get_instance();
// 	$total_allowed = 0;
// 	if (isset($date) && !is_null($date)) {
// 		//$date = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d');
// 		$req_view_month = date('Y-m-01', strtotime($date));
// 	} else {
// 		$req_view_month = date('Y-m-01');
// 	}

// 	$CI->db->select('*');
// 	$CI->db->where('uacc_id', $user_account);

// 	$start_date = date('Y-m-d', strtotime($req_view_month));
// 	$end_date = date('Y-m-t', strtotime($req_view_month));
// 	$CI->db->where('date >=', $start_date);
// 	$CI->db->where('date <=', $end_date);
// 	$CI->db->group_by('date');
// 	if (isset($type) && !is_null($type)) {
// 		$CI->db->where('type', $type);
// 	}

// 	$CI->db->from('inout_forgot_mispunch');
// 	$sql_query = $CI->db->get();

// 	$used_requests = 0;
// 	if(!empty($sql_query)) {
// 		$total_allowed = $sql_query->num_rows();
// 	}

// 	$preference = get_preference_setting();
// 	if (isset($type) && !is_null($type)) {
// 		if ($type == '1') {
// 			$total_allowed = $preference['forgot_card_requests'];
// 		} else {
// 			$total_allowed = $preference['miss_puch_requests'];
// 		}
// 	}
// 	$left_requests = $total_allowed - $used_requests;
// 	if ($left_requests > 0) {
// 		return $left_requests;
// 	} else {
// 		return 0;
// 	}
// }
function forgotCardRequestAllowed($user_account = NULL, $type = NULL, $date = NULL)
{
	$CI = & get_instance();
	$total_allowed = 0;
	if (isset($date) && !is_null($date)) {
		//$date = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d');
		$req_view_month = date('Y-m-01', strtotime($date));
	}
	else {
		$req_view_month = date('Y-m-01');
	}

	$CI->db->select('*');
	$CI->db->where('uacc_id', $user_account);

	$start_date = date('Y-m-d', strtotime($req_view_month));
	$end_date = date('Y-m-t', strtotime($req_view_month));
	$CI->db->where('date >=', $start_date);
	$CI->db->where('date <=', $end_date);
	$CI->db->group_by('date');
	if (isset($type) && !is_null($type)) {
		$CI->db->where('type', $type);
	}

	$CI->db->from('inout_forgot_mispunch');
	$sql_query = $CI->db->get();

	$used_requests = 0;
	if (!empty($sql_query)) {
		if ($sql_query->num_rows() > 0) {
			$used_requests = $sql_query->num_rows();
		}
	}

	$preference = get_preference_setting();
	if (isset($type) && !is_null($type)) {
		if ($type == '1') {
			$total_allowed = $preference['forgot_card_requests'];
		}
		else {
			$total_allowed = $preference['miss_puch_requests'];
		}
	}
	$left_requests = $total_allowed - $used_requests;
	if ($left_requests > 0) {
		return $left_requests;
	}
	else {
		return 0;
	}
}

function getMisspunchRequestInfo($user_account = NULL, $date = NULL)
{
	$CI = & get_instance();
	$request_added = NULL;
	$return_value = FALSE;

	$CI->db->select('*');
	$CI->db->where('uacc_id', $user_account);

	$start_date = date('Y-m-d', strtotime($date));
	$CI->db->where('date', $start_date);
	$CI->db->where('type', 2);

	$CI->db->from('inout_forgot_mispunch');
	$sql_query = $CI->db->get();

	$request_added = $sql_query->num_rows();

	if ($request_added) {
		$return_value = TRUE;
	}
	return $return_value;
}

/**
 * On login time check ip allow or not
 */
function ip_check($ip = NULL)
{
	$is_success = FALSE;
	$result = array();
	$CI = & get_instance();

	if (allow_access_from_anyIP()) {
		$is_success = TRUE;
		return $is_success;
	}
	$sql_select = array("id");
	$CI->db->select($sql_select);
	$CI->db->where('IP_address', $ip);
	$CI->db->from('IP_address');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$is_success = TRUE;
	}
	else {
		/*For check if admin user or allow to access any IP then return TRUE*/
		if (isset($_POST['log_username']) && !empty($_POST['log_username'])) {
			$username = $_POST['log_username'];
			$sql_select = array("t1.uacc_id");
			$CI->db->select($sql_select);

			$CI->db->group_start();
			$CI->db->where('t1.is_admin', TRUE);
			$CI->db->or_where('t2.allow_to_access_from_any_ip', TRUE);
			$CI->db->group_end();

			$CI->db->group_start();
			$CI->db->where('t1.uacc_email', $username);
			$CI->db->or_where('t1.uacc_username', $username);
			$CI->db->group_end();

			$CI->db->from('user_accounts t1');
			$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', 'LEFT');
			$sql_record = $CI->db->get();
			if ($sql_record->num_rows() > 0) {
				$is_success = TRUE;
			}
		}
	}
	/*End admin user or allow to access any IP code*/
	//$is_success = TRUE;
	return $is_success;
}

/**
 * if any ip allow to access is TRUE then return true else FALSE
 */
function allow_access_from_anyIP()
{
	$is_success = FALSE;
	$CI = & get_instance();
	$CI->db->select('t1.pref_id');
	$CI->db->from('preferences t1');
	$CI->db->where('t1.any_ip_allowed_access', TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$is_success = TRUE;
	}
	return $is_success;
}

function get_quarter_data($req_quarter_title = NULL, $req_uacc_id = NULL)
{
	$return_data = array();
	$CI = & get_instance();
	//$req_quarter_title = $this->input->get("quarter_title", TRUE);
	//$req_uacc_id = $this->input->get("uacc_id", TRUE);
	$req_quarter_title = explode("-", $req_quarter_title);
	$app_settings_8 = $CI->config->item("app_settings_8");

	foreach ($app_settings_8 as $app_s8_key => $app_s8_value) {
		switch (intval($app_s8_value["DB_KEY"])) {
			case 1:
			case 2:
			case 3:
				$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email");
				$CI->db->select($sql_select);
				$where = array(
					"t1.leaq_uacc_fk" => $req_uacc_id,
					"t1.leaq_quarter" => $app_s8_value["DB_KEY"],
					"t1.leaq_year" => $req_quarter_title[0],
				);
				$CI->db->from('leave_quarter t1');
				$CI->db->join('user_accounts t2', 't1.leaq_uacc_fk = t2.uacc_id', "inner");
				$CI->db->where($where);
				$return_data[] = $CI->db->get()->row_array();
				break;
			case 4:
				$sql_select = array("t1.*", "t2.uacc_id", "t2.first_name", "t2.last_name", "t2.uacc_email");
				$CI->db->select($sql_select);
				$where = array(
					"t1.leaq_uacc_fk" => $req_uacc_id,
					"t1.leaq_quarter" => $app_s8_value["DB_KEY"],
					"t1.leaq_year" => $req_quarter_title[1],
				);
				$CI->db->from('leave_quarter t1');
				$CI->db->join('user_accounts t2', 't1.leaq_uacc_fk = t2.uacc_id', "inner");
				$CI->db->where($where);
				$return_data[] = $CI->db->get()->row_array();
				break;
		}
	}
	return $return_data;
}

function get_cron_code()
{
	$CI = & get_instance();
	$return_data = array();
	$CI->db->select('cron_code');
	$CI->db->where('pref_id', 1);
	$CI->db->from('preferences');
	$return_data = $CI->db->get()->row();
	return $return_data;

}

function get_weekend_days($month = null)
{
	$CI = & get_instance();
	$temp_req_view_month = DateTime::createFromFormat('m-Y', $month);
	$temp_start_time = $temp_req_view_month->format("Y-m-01");
	$temp_end_time = $temp_req_view_month->format("Y-m-t");

	$start_time = new DateTime($temp_start_time . "00:00:00");
	$end_time = new DateTime($temp_end_time . " 23:59:59");
	//$first = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y")))); /* first and third sat off */
	//$third = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));

	/**All satruday off expect last saturday of month start code*/
	$first = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$second = intval(date('d', strtotime("second sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$third = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fourth = intval(date('d', strtotime("fourth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fifth = intval(date('d', strtotime("fifth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	/**End code*/

	$weekend = [];

	for ($i = $start_time; $i <= $end_time; $i->add(new DateInterval('P1D'))) {
		if (intval($i->format('w')) === intval(0)) {
			$weekend[] = $i->format('Y-m-d');
		}
		if (intval($i->format('w')) === intval(6)) {
			if ((intval($i->format('d')) === $first) || (intval($i->format('d')) === $second) || (intval($i->format('d')) === $third)) {
				$weekend[] = $i->format('Y-m-d');
			}

			/**check condition if fifth saturday of month then make holiday for fourth saturday */
			if ((intval($i->format('d')) === $fifth)) {
				$fifth_sat_date = $i->format('Y-m-d');
				$fourth_sat = date('Y-m-d', strtotime('-7 days', strtotime($fifth_sat_date)));
				$weekend[] = $fourth_sat;
			}
		/**End condition*/
		}
	}
	return $weekend;
}

// 24-08-18
function get_month_leave_detail($id = NULL, $month = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	if (isset($month) && !empty($month)) {
		$temp_start_date = DateTime::createFromFormat('m-Y', $month);
		$temp_end_date = DateTime::createFromFormat('m-Y', $month);
	}
	else {
		$temp_start_date = new DateTime();
		$temp_end_date = new DateTime();
	}
	if (isset($id) && !empty($id)) {
		$CI->db->select('*');
		$CI->db->from('leave_master');
		if (is_array($id)) {
			$CI->db->where_in('leav_uacc_id', $id);
		}
		else {
			$CI->db->where('leav_uacc_id', $id);
		}
		$CI->db->where('leav_status', LEAVE_STATUS_APPROVE);
		$CI->db->group_start();
		$CI->db->where('leav_type_system', 0);
		$CI->db->or_where('leav_type_system', 2);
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
			$return_data = $sql_query->result_array();
		}
	}
	return $return_data;
}

/**Get total saturday of specific month by passing month and year */
function total_saturdays_month($month, $year)
{
	$saturdays = 0;
	$total_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
	for ($i = 1; $i <= $total_days; $i++)
		if (date('N', strtotime($year . '-' . $month . '-' . $i)) == 6)
			$saturdays++;
	return $saturdays;
}

function get_working_days($month = null)
{
	$CI = & get_instance();
	$CI->load->driver('cache');

	$cache_key = 'working_days_' . ($month ?: date('m-Y'));
	$cached_data = $CI->cache->file->get($cache_key);
	if ($cached_data !== FALSE) {
		return $cached_data;
	}

	$temp_req_view_month = DateTime::createFromFormat('m-Y', $month);
	$temp_start_time = $temp_req_view_month->format("Y-m-01");
	$temp_end_time = $temp_req_view_month->format("Y-m-t");

	$return_data = get_working_days_from_table($month);

	$start_time = new DateTime($temp_start_time . "00:00:00");
	$end_time = new DateTime($temp_end_time . " 23:59:59");
	/* $first = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	 $third = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y")))); */

	/**All satruday off expect last saturday of month start code*/
	$first = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$second = intval(date('d', strtotime("second sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$third = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fourth = intval(date('d', strtotime("fourth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fifth = intval(date('d', strtotime("fifth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	/**End code*/

	$selected_month = $temp_req_view_month->format("m");
	$selected_year = $temp_req_view_month->format("Y");

	/**Count total saturday in specific month */
	$count_month_saturday = total_saturdays_month($selected_month, $selected_year);
	/**End code */

	$weekend = [];

	for ($i = $start_time; $i <= $end_time; $i->add(new DateInterval('P1D'))) {
		if (intval($i->format('w')) === intval(0) || (intval($i->format('w')) === intval(6) && ((intval($i->format('d')) === $first) || (intval($i->format('d')) === $second) || (intval($i->format('d')) === $third)))) {
			if (isset($return_data) && !empty($return_data)) {
				// if (($key = array_search($i->format('Y-m-d'), array_column($return_data, 'wd_date'))) !== false) {
				if (in_array($i->format('Y-m-d'), $return_data)) {
					$weekend[] = $i->format('Y-m-d');
				}
			}
		}
		else if ($count_month_saturday == 5 && intval($i->format('w')) === intval(6) && (intval($i->format('d')) === $fourth)) { // else if condition check if fifth saturday then fourth saturday is off
			if (isset($return_data) && !empty($return_data)) {
				if (in_array($i->format('Y-m-d'), $return_data)) {
					$weekend[] = $i->format('Y-m-d');
				}
			}
		}
		else {
			$weekend[] = $i->format('Y-m-d');
		}
	}
	$CI->cache->file->save($cache_key, $weekend, 86400);
	return $weekend;
}

/**This function is used for display all saturday off in time track */
function get_working_days_timeTrack($month = null)
{
	$CI = & get_instance();
	$temp_req_view_month = DateTime::createFromFormat('m-Y', $month);
	$temp_start_time = $temp_req_view_month->format("Y-m-01");
	$temp_end_time = $temp_req_view_month->format("Y-m-t");

	$return_data = get_working_days_from_table($month);

	$start_time = new DateTime($temp_start_time . "00:00:00");
	$end_time = new DateTime($temp_end_time . " 23:59:59");

	/**All satruday off expect last saturday of month start code*/
	$first = intval(date('d', strtotime("first sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$second = intval(date('d', strtotime("second sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$third = intval(date('d', strtotime("third sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fourth = intval(date('d', strtotime("fourth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$fifth = intval(date('d', strtotime("fifth sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	/**End code*/

	$weekend = [];

	for ($i = $start_time; $i <= $end_time; $i->add(new DateInterval('P1D'))) {
		if (intval($i->format('w')) === intval(0) || (intval($i->format('w')) === intval(6) && ((intval($i->format('d')) === $first) || (intval($i->format('d')) === $second) || (intval($i->format('d')) === $third) || (intval($i->format('d')) === $fourth) || (intval($i->format('d')) === $fifth)))) {
			if (isset($return_data) && !empty($return_data)) {
				if (in_array($i->format('Y-m-d'), $return_data)) {
					$weekend[] = $i->format('Y-m-d');
				}
			}
		}
		else {
			$weekend[] = $i->format('Y-m-d');
		}
	}
	return $weekend;
}
/**
 * Working days calculation for the actual and ideal costing view
 */
function calculateWorkingDaysPerMonth($startYear = NULL, $endYear = NULL)
{
	$CI = & get_instance();
	$CI->load->database();
	$is_success = FALSE;
	$workingDaysPerMonth = [];
	$CI->db->trans_start();
	// Loop through each year and each month
	for ($year = $startYear; $year <= $endYear; $year++) {
		// Handle April to December of the start year and full end year
		for ($month = ($year == $startYear ? 4 : 1); $month <= 12; $month++) {
			if ($year == $endYear && $month > 3)
				break; // Skip months after March in the end year
			$formattedMonth = sprintf('%02d-%d', $month, $year);
			$workingDays = count(get_working_days_timeTrack($formattedMonth));
			$workingDaysPerMonth[$formattedMonth] = $workingDays;

			// Prepare and insert the data into the database
			$data = [
				'month_id' => $month,
				'year_id' => $year,
				'total_working_days' => $workingDays,
				'created_by' => $CI->auth->get_user_id(),
				'created_date' => date('Y-m-d H:i:s'),
				'updated_date' => date('Y-m-d H:i:s'),
				'is_delete' => 0
			];
			$CI->db->insert('monthly_working_days', $data);
		}
	}
	if ($CI->db->trans_status() === FALSE) {
		$CI->db->trans_rollback();
		$is_success = false;
	}
	else {
		$CI->db->trans_commit();
		$is_success = TRUE;
	}

	return $is_success;
}


function get_working_days_from_table($month = null)
{
	$CI = & get_instance();
	$return_data = array();
	$CI->db->select('wd_date');

	if (isset($month) && !empty($month)) {
		$temp_req_view_month = DateTime::createFromFormat('m-Y', $month);
		$temp_start_time = $temp_req_view_month->format("Y-m-01");
		$temp_end_time = $temp_req_view_month->format("Y-m-t");
		$CI->db->where('wd_date >=', $temp_start_time);
		$CI->db->where('wd_date <=', $temp_end_time);
	}

	$CI->db->from('working_day_master');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$result = $sql_query->result_array();
		foreach ($result as $value) {
			$return_data[] = $value['wd_date'];
		}
	}
	return $return_data;
}

//Get Working Days from table
function getWorkingDaysFromTable($date)
{
	$CI = & get_instance();
	$return_data = intval(0);
	if (isset($date) && !empty($date)) {
		$CI->db->select('is_same_last_saturday');
		$CI->db->from('working_day_master');
		$CI->db->where('wd_date', $date);
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$getData = $sql_query->row();
			$return_data = $getData->is_same_last_saturday;
		}
	}
	return $return_data;
}

function get_employee_present_day_hours($user_account = NULL, $req_date = NULL)
{
	$CI = & get_instance();
	$return_data = $attd_data = array();
	$sql_select = array('t1.uacc_id', 't2.*');
	$CI->db->select($sql_select);
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t1.hrm_card_id !=', null);

	if (isset($req_date) && !is_null($req_date)) {
		$req_date = DateTime::createFromFormat('d-m-Y', $req_date);
		$CI->db->where('t2.date', $req_date->format("Y-m-d"));
	}
	if (isset($user_account) && !is_null($user_account)) {
		$CI->db->where('t1.uacc_id', $user_account);
	}
	$CI->db->order_by('t2.uacc_id', 'asc');
	$CI->db->order_by('t2.date', 'asc');
	$CI->db->from('user_accounts t1');
	$CI->db->join('in_out_time t2', 't1.uacc_id = t2.uacc_id', "left join");
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$result_data = $sql_query->result_array();
		foreach ($result_data as $value) {
			if (in_array($value['date'], $attd_data)) {
				$attd_data['in_out'][] = ['in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']];
				$total_time = $attd_data['in_out_total'];
				if ($total_time != null) {
					$in_out_total = date('H:i:s', strtotime(sum_of_multiple_time([$total_time, $value['total_time']])));
					$attd_data['in_out_total'] = $in_out_total;
				}
			}
			else {
				$attd_data = array('uacc_id' => $value['uacc_id'], 'date' => $value['date'], 'status' => $value['status'], 'in_out_total' => $value['total_time'], 'in_out' => [['in_time' => $value['in_time'], 'out_time' => $value['out_time'], 'total_time' => $value['total_time']]]);
			}

		}
		$return_data = $attd_data;
	}
	return $return_data;
}

function get_apply_for_list($id = NULL)
{
	$CI = & get_instance();
	$return_data = array();
	$sql_select = array("t1.car_id", "t1.car_name");
	$CI->db->select($sql_select);
	$CI->db->from('user_career t1');
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->where('t1.car_is_open', TRUE);
	if (isset($id) && !is_null($id)) {
		$CI->db->where('t1.car_id', $id);
	}
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

//Get date of last saturday
function get_last_saturday_date($month = null)
{
	$return_data = FALSE;
	$CI = & get_instance();
	$temp_req_view_month = DateTime::createFromFormat('m-Y', $month);
	$temp_start_time = $temp_req_view_month->format("Y-m-01");
	$temp_end_time = $temp_req_view_month->format("Y-m-t");

	$start_time = new DateTime($temp_start_time . "00:00:00");
	$end_time = new DateTime($temp_end_time . " 23:59:59");

	$last_sat = intval(date('d', strtotime("last sat of " . $start_time->format("F") . " " . $start_time->format("Y"))));
	$last_sat_date = $temp_req_view_month->format("Y-m-" . $last_sat);

	$sql_select = array('hldm_date');
	$CI->db->select($sql_select);
	$CI->db->where('hldm_date', $last_sat_date);
	$CI->db->where('hldm_is_active', TRUE);
	$CI->db->from('holiday_master');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = TRUE;
	}
	return $return_data;
}

//Get admin id 
function get_admin_id()
{
	$return_data = 0;
	$CI = & get_instance();
	$sql_select = array('uacc_id');
	$CI->db->where('is_admin', TRUE);
	$CI->db->from('user_accounts');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$admin_data = $sql_query->row();
		$return_data = $admin_data->uacc_id;
	}
	return $return_data;
}

//Get Employee Reporting User
function getEmpReportingUser($id = NULL)
{
	$return_data = "";
	$CI = & get_instance();
	$sql_select = array('t1.uacc_id', 't1.first_name', 't1.last_name');
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_ext_report_to_uacc_fk', 'inner join');
	$CI->db->where("t2.uacc_id", $id);
	$sql_result_set = $CI->db->get();
	if ($sql_result_set->num_rows() > 0) {
		$return_data = $sql_result_set->row();
	}
	return $return_data;
}

/**
 * Get User Active list with not apply Resignation
 */
function get_user_active_no_resignation($id = NULL)
{
	$CI = & get_instance();
	$sql_select = array("t1.uacc_id", "t1.first_name", "t1.last_name");
	$CI->db->select($sql_select);
	$CI->db->from('user_accounts t1');
	$CI->db->join('user_accounts_extrainfo t2', 't1.uacc_id = t2.uacc_id', 'inner join');
	$CI->db->where('t1.uacc_active', TRUE);
	$CI->db->where('t2.uacc_ext_resignation_date', NULL);
	$CI->db->order_by('t1.first_name', 'asc');
	$CI->db->order_by('t1.last_name', 'asc');
	if (isset($id) && !empty($id)) {
		$CI->db->where('t1.uacc_id', $id);
	}
	$result = $CI->db->get()->result_array();
	return $result;
}

/**
 *Get Resignation reason list 
 */
function get_resignation_reasons_list()
{
	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.id", "t1.title");
	$CI->db->select($sql_select);
	$CI->db->from('resignation_reasons t1');
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->order_by('t1.title', 'asc');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

/** 
 *Get Resignation Sub reason list 
 */
function get_resignation_sub_reasons_list($reason_id = NULL)
{
	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.id", "t1.title", "t1.resign_reason_id");
	$CI->db->select($sql_select);
	$CI->db->from('resignation_sub_reasons t1');
	if (isset($reason_id) && !empty($reason_id)) {
		$CI->db->where('t1.resign_reason_id', $reason_id);
	}
	$CI->db->where('t1.status', TRUE);
	$CI->db->where('t1.is_delete', FALSE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

/**
 * Get resignation user leave count, Take leave after Resignation apply
 */
function get_resignation_user_leave($uacc_id = NULL, $get_leave_list = NULL)
{
	$return_data = "";
	$CI = & get_instance();
	$list = $CI->config->item("app_settings_14");
	$notice_leave_key = array_search("notice_leave", array_column($list, 'dev_key'));
	$notice_leave = $list[$notice_leave_key]['key'];
	$lwp_leave_key = array_search("lwp_leave", array_column($list, 'dev_key'));
	$lwp_leave = $list[$lwp_leave_key]['key'];
	$leave_key_array = array($notice_leave, $lwp_leave);

	//Get Leave status
	$status_list = $CI->config->item("app_settings_7");
	$status_reject_key = array_search("status_reject", array_column($status_list, 'dev_key'));
	$reject_leave_status = $status_list[$status_reject_key]['key'];

	if ($uacc_id) {
		$sql_select = array("t1.uacc_ext_resignation_date");
		$CI->db->select($sql_select);
		$CI->db->from('user_accounts_extrainfo t1');
		$CI->db->where('t1.uacc_id', $uacc_id);
		$sql_result_set = $CI->db->get();
		if ($sql_result_set->num_rows() > 0) {
			$result_data = $sql_result_set->row();
			$resignation_date = $result_data->uacc_ext_resignation_date;
			if ($resignation_date) {
				if ($get_leave_list) {
					$sql_select_data = array("d1.*");
				}
				else {
					$sql_select_data = array("SUM(d1.leav_no_of_days) AS total_leave");
				}
				$CI->db->select($sql_select_data);
				$CI->db->from('leave_master d1');
				$CI->db->where('d1.leav_uacc_id ', $uacc_id);
				$CI->db->where('d1.leav_start_date >= ', $resignation_date);
				//$CI->db->where_in('d1.leav_primary_type', $leave_key_array);
				$CI->db->where('d1.leav_status != ', $reject_leave_status);
				$CI->db->where('d1.leav_is_delete ', FALSE);
				if ($get_leave_list) {
					$return_data = $CI->db->get()->result_array();
				}
				else {
					$return_data = $CI->db->get()->row();
				}
				return $return_data;
			}
		}
	}
	return $return_data;
}

//Create Folder name for upload s3 file of Candidate-web applicant resume, candidate result generate form folder name
function create_candidate_s3_folder($first_name = NULL, $last_name = NULL, $pre_pand_folder)
{
	$return_data = "";
	if (!empty($first_name) && !empty($last_name)) {
		$get_folder_name = $pre_pand_folder . $first_name . '-' . $last_name . "-" . date('YmdHi');
	}
	elseif (!empty($first_name) && empty($last_name)) {
		$get_folder_name = $pre_pand_folder . $first_name . "-" . date('YmdHi');
	}
	$make_folder_name = trim(strtolower(str_replace(' ', '', $get_folder_name)));
	$folder_name = rtrim($make_folder_name, '/') . '/';
	$return_data = $folder_name;
	return $return_data;
}

//Create file name for upload s3 file candidate resume, exam result
function create_candidate_s3_file($first_name = NULL, $last_name = NULL, $file_extension = NULL, $parameter = NULL)
{
	$return_data = "";
	if (!empty($first_name) && !empty($last_name)) {
		$get_s3_file = $first_name . '-' . $last_name . '-' . $parameter . "." . $file_extension;
	}
	elseif (!empty($first_name) && empty($last_name)) {
		$get_s3_file = $first_name . '-' . $parameter . "." . $file_extension;
	}
	$s3_file = trim(strtolower(str_replace(' ', '', $get_s3_file)));
	$return_data = $s3_file;
	return $return_data;
}

//Calculate total sum of timesheet time log
function calculate_total_timesheet_time($time1, $time2)
{
	$times = array($time1, $time2);
	$seconds = 0;
	foreach ($times as $time) {
		list($hour, $minute, $second) = explode(':', $time);
		$seconds += $hour * 3600;
		$seconds += $minute * 60;
		$seconds += $second;
	}
	$hours = floor($seconds / 3600);
	$seconds -= $hours * 3600;
	$minutes = floor($seconds / 60);
	$seconds -= $minutes * 60;
	// return "{$hours}:{$minutes}:{$seconds}";
	return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
}

//get timesheet total daily hours
function getTimesheetAvgHours($req_view_month = NULL)
{
	$return_data = array();
	if (isset($req_view_month) && !empty($req_view_month)) {
		$CI = & get_instance();
		$sql_select = array('t1.uacc_id', 't1.logged_date', 't1.logged_hours as timesheet_hours');
		$CI->db->select($sql_select);
		$req_view_month = DateTime::createFromFormat('m-Y', $req_view_month)->format("Y-m-01");
		$start_date = date('Y-m-d', strtotime($req_view_month));
		$end_date = date('Y-m-t', strtotime($req_view_month));
		$CI->db->where('t1.logged_date >=', $start_date);
		$CI->db->where('t1.logged_date <=', $end_date);
		$CI->db->where('t1.logged_hours IS NOT NULL', NULL, FALSE);
		$CI->db->where_not_in('t1.approved_out_office', [2, 3]);
		$CI->db->where('t1.status', TRUE);
		$CI->db->where('t1.is_delete', FALSE);
		$CI->db->from('task_timesheets t1');
		$sql_query = $CI->db->get();
		if ($sql_query->num_rows() > 0) {
			$timesheet_hours_list = $sql_query->result_array();
			if ($timesheet_hours_list) {
				foreach ($timesheet_hours_list as $value) {
					$uacc_id = $logged_date = $found_t_key = $total_timesheet_hours = $timesheet_hours = NULL;

					$uacc_id = $value['uacc_id'];
					$logged_date = $value['logged_date'];
					$timesheet_hours = $value['timesheet_hours'];

					if (in_array($uacc_id, array_column($attd_data, 'uacc_id'))) {
						$found_key = array_search($uacc_id, array_column($attd_data, 'uacc_id'));
						if ($found_key !== false) {
							$datas = $attd_data[$found_key]['date'];
							if (in_array($logged_date, array_column($datas, 'date'))) {
								// if date exists in main array then push in out time in this date
								$found_dt_key = array_search($logged_date, array_column($datas, 'date'));
								if ($found_dt_key !== false) {
									$attd_data[$found_key]['date'][$found_dt_key]['total_hours'][] = ['date' => $logged_date, 'total_time' => $timesheet_hours];

									$total_time = $attd_data[$found_key]['date'][$found_dt_key]['total_timesheet_hours'];
									if ($total_time != null) {
										// sum of total_in_out time
										$in_out_total = date('H:i:s', strtotime(calculate_total_timesheet_time($total_time, $timesheet_hours)));
										$attd_data[$found_key]['date'][$found_dt_key]['total_timesheet_hours'] = $in_out_total;
									}
								}
							}
							else {
								$attd_data[$found_key]['date'][] = ['date' => $logged_date, 'total_timesheet_hours' => $timesheet_hours, 'total_hours' => [['date' => $logged_date, 'total_time' => $timesheet_hours]]];
							}
						}
					}
					else {
						$attd_data[] = array('uacc_id' => $uacc_id, 'date' => [['date' => $logged_date, 'total_timesheet_hours' => $timesheet_hours, 'total_hours' => [['date' => $logged_date, 'total_time' => $timesheet_hours]]]]);
					}
				}
				$return_data['daily'] = $attd_data;
			}
		}
	}
	return $return_data;
}

//if timesheet hours is more then office hours then make half day leave
function addMoreTimesheetHrsLeave($data = array(), $month = NULL, $year = NULL)
{
	if (!empty($data)) {
		$CI = & get_instance();
		$month_year = $month . "-" . $year;
		foreach ($data as $key => $value) {
			removeSystemLeave($value['uacc_id'], $value['date'], $month, $year);
			$get_leave_data = array();
			$get_leave_data = get_month_leave_detail($value['uacc_id'], $month_year);
			$key = array_search($value['date'] . " 00:00:00", array_column($get_leave_data, 'leav_start_date'));

			$user_data = get_user_profile($value['uacc_id']);
			$leave_primary_type = LEAVE_PRIMARY_TYPE_PROBATION;
			if ($user_data['uacc_ext_confirmation_date'] != '' && $user_data['uacc_ext_confirmation_date'] != NULL) {
				$confirmation_date = DateTime::createFromFormat('Y-m-d H:i:s', $user_data['uacc_ext_confirmation_date'] . " 00:00:00");
				$genrate_date = DateTime::createFromFormat('Y-m-d H:i:s', $year . '-' . $month . '-10' . " 00:00:00");
				if ($confirmation_date <= $genrate_date) {
					$leave_primary_type = LEAVE_PRIMARY_TYPE_PAID;
				}
			}
			$leav_uacc_id = $value['uacc_id'];
			$leave_d = DateTime::createFromFormat('Y-m-d', $value['date']);
			$leav_date = $value['date'];
			$leav_type_system = 2;
			$list = $CI->config->item("app_settings_7");
			$approve_key = array_search("status_approve", array_column($list, 'dev_key'));

			//if date is on holidays then not allow to add leave on holidays
			if (holidays_hours_not_count($leav_date)) {
				//Add half leave
				$leav_type = 2;
				$leav_reason = "This half day leave is added by system because there is less office hours then timesheet hours for " . $leave_d->format("j M, Y");
				$leav_no_of_days = '0.5';
				$leav_status = $list[$approve_key]['key'];
				$leave = addcustomleave($leav_uacc_id, $leav_reason, $leav_date, $leav_type, $leave_primary_type, $leav_no_of_days, $leav_status, $leav_type_system);
			} //End if condition check with if leave has not in holiday table
		}
		return TRUE;
	}
	return FALSE;
}

/*** Count total working Days */
function countTotalWorkingDays($getDate)
{
	$calWorkingDays = 0;
	$holiday_list = [];
	$diff_holidays_data = 0;
	$month = date("m-Y", strtotime($getDate));
	$year = date("Y", strtotime($getDate));
	$startMonthDate = date('Y-m-01', strtotime($getDate));
	$endMonthDate = date('Y-m-t', strtotime($getDate));
	$workingDaysList = get_working_days($month);
	$calWorkingDays = count($workingDaysList);
	$weekend = get_weekend_days($month);
	$get_holiday = get_holiday_list($startMonthDate, $endMonthDate);
	if ($get_holiday) {
		foreach ($get_holiday as $key => $holiday) {
			$holiday_list[] = $holiday['hldm_date'];
		}
		$diff_holidays_data = array_diff($holiday_list, $weekend);
		$total_count_holidays_data = count($diff_holidays_data);
		$calWorkingDays = floatval(floatval($calWorkingDays) - floatval($total_count_holidays_data));
	}
	return $calWorkingDays;
}
/** Get Total count of skill of specific user */
function countUserSkill($session_user_id = NULL)
{
	$totalUserSkillCount = 0;
	if (!empty($session_user_id)) {
		$CI = & get_instance();
		$CI->db->select('uacc_id');
		$CI->db->where('uacc_id', $session_user_id);
		$CI->db->where('is_delete', FALSE);
		$query = $CI->db->get('skill_user_masters');
		$totalUserSkillCount = $query->num_rows();
	}
	return $totalUserSkillCount;
}

/**Is skill matrix valid or not */
function isSkillValid($uaccId)
{
	$returnData = FALSE;
	if ($uaccId) {
		$userSkillCount = countUserSkill($uaccId);
		$getPreferenceData = get_preference_setting();
		$skillRequiredNo = $getPreferenceData['required_skill'];
		if ($skillRequiredNo <= $userSkillCount) {
			$returnData = TRUE;
		}
	}
	return $returnData;
}
/** End Skill Matrix */


/** Get user assigned assets */
function assignedAssets($userId = NULL, $is_resign = NULL)
{
	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.*", "t2.id as asset_id", "t2.unique_code");
	$CI->db->select($sql_select);
	$CI->db->from('assets_user_masters t1');
	$CI->db->join('assets_manage_masters t2', 't1.ass_id = t2.id', 'left');
	$CI->db->where('t1.uacc_id', $userId);

	if (isset($is_resign) && !empty($is_resign)) {
		$CI->db->where('t1.is_active_resign', TRUE);
	}
	else {
		$CI->db->where('t1.is_delete', FALSE);
	}
	
	$sql_query = $CI->db->get();
	
// echo "<pre>";
// 	print_r($CI->db->last_query());
// 	die;
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}


function get_salary_credited_data($month = NULL, $year = NULL)
{

	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('salary_credited t1');
	$CI->db->where('t1.month', $month);
	$CI->db->where('t1.year', $year);
	$CI->db->where('t1.is_credited', TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function get_leave_days_sum($user_id, $start_date, $end_date)
{
	$CI = & get_instance();
	$CI->db->select_sum('leav_no_of_days');
	$CI->db->where('leav_uacc_id', $user_id);
	$CI->db->where('leav_start_date >= ', $start_date);
	$CI->db->where('leav_start_date <= ', $end_date);
	$query = $CI->db->get('leave_master');

	if ($query->num_rows() > 0) {
		$result = $query->row();
		return $result->leav_no_of_days;
	}
	else {
		return 0;
	}
}

function get_half_day_leaves($user_id, $selected_month)
{

	$CI = & get_instance();
	$CI->db->select('leav_start_date, leav_end_date');
	$CI->db->from('leave_master');
	$CI->db->where('leav_uacc_id', $user_id);
	$CI->db->where('leav_no_of_days', '0.5');
	$CI->db->where_in('leav_status', array(LEAVE_STATUS_PENDING, LEAVE_STATUS_APPROVE));
	$CI->db->where('leav_is_delete', FALSE);
	$query = $CI->db->get();

	$half_day_leaves = array();
	if ($query->num_rows() > 0) {
		foreach ($query->result_array() as $row) {
			$half_day_leaves[] = array(
				'leav_start_date' => $row['leav_start_date'],
				'leav_end_date' => $row['leav_end_date']
			);
		}
	}
	return $half_day_leaves;
}

function getLeaveDates($user_id, $startDate, $endDate)
{
	// Convert the selected month to a date range
	$CI = & get_instance();
	$CI->db->select('leav_start_date');
	$CI->db->select('leav_end_date');
	$CI->db->where('leav_uacc_id', $user_id);
	$CI->db->where('leav_start_date >=', $startDate);
	$CI->db->where('leav_start_date <=', $endDate);
	$CI->db->where_in('leav_status', array(LEAVE_STATUS_PENDING, LEAVE_STATUS_APPROVE));
	$CI->db->where('leav_is_delete', FALSE);
	$query = $CI->db->get('leave_master');

	if ($query->num_rows() > 0) {
		$leaveDates = array();
		foreach ($query->result() as $row) {
			$leaveDates[] = array(
				'leav_start_date' => $row->leav_start_date,
				'leav_end_date' => $row->leav_end_date
			);
		}
		return $leaveDates;
	}
	else {
		return array();
	//  No leave dates found
	}
}

/** Get User All Months Salary data */
function get_user_apraisal_salary_data($uacc_id = NULL)
{
	$return_data = array();
	$CI = & get_instance();
	$sql_select = array("t1.*");
	$CI->db->select($sql_select);
	$CI->db->from('salary_performance_appraisal t1');
	$CI->db->where('t1.spap_uacc_id', $uacc_id);
	$CI->db->where('t1.spap_is_active', TRUE);
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function get_all_salary_class()
{
	$CI = & get_instance();
	$return_data = array();
	$CI->db->select('*');
	$CI->db->where('scls_is_active', TRUE);
	$CI->db->from('salary_classes');
	$sql_query = $CI->db->get();
	if ($sql_query->num_rows() > 0) {
		$return_data = $sql_query->result_array();
	}
	return $return_data;
}

function formatCurrency($amount, $symbol = '$')
{
	return number_format($amount, 2, '.', ',');
}
/**
 * Convert Intern to Probation leave with user probation start 
 */
function leave_convert_intern_to_probation($uacc_ext_probation_date, $uacc_id)
{
	$probation_date = NULL;
	$probation_date = $uacc_ext_probation_date->format('Y-m-d');
	$CI = & get_instance();

	$list = $CI->config->item("app_settings_7");
	$approve_key = array_search("status_approve", array_column($list, 'dev_key'));

	// Fetch internship leaves
	$CI->db->select('*');
	$CI->db->from('leave_master');
	$CI->db->where("leav_uacc_id", $uacc_id);
	$CI->db->where("leav_is_delete", FALSE);
	$CI->db->where("leav_primary_type", LEAVE_PRIMARY_TYPE_INTERNSHIP); // Internship leave type
	$CI->db->where("leav_status", $list[$approve_key]['key']);
	$CI->db->where("MONTH(leav_start_date)", $uacc_ext_probation_date->format('m'));
	$CI->db->where("YEAR(leav_start_date)", $uacc_ext_probation_date->format('Y'));
	$leave_data = $CI->db->get()->result();

	// Convert Intern leave to probation
	foreach ($leave_data as $leave) {
		$leave_start_date = $leave->leav_start_date;
		$leave_end_date = $leave->leav_end_date;

		// Prepare probation leave data (exclude `leav_id`)
		$probation_leave = (array)$leave;
		unset($probation_leave['leav_id']); // Exclude auto-generated ID
		$probation_leave['leav_primary_type'] = LEAVE_PRIMARY_TYPE_PROBATION; // Change type to probation
		$CI->db->insert('leave_master', $probation_leave);
		// Entire leave converts to probation leave
		$CI->db->delete('leave_master', ['leav_id' => $leave->leav_id]); // Remove original leave
	}
}

/* Get the vendor details in the payment sheet module 
 */
function getVendorDetails()
{
	$CI = & get_instance();
	$return_data = NULL;
	$CI->db->select('*');
	$CI->db->from('vendor_managements');
	$CI->db->where('is_delete', FALSE);
	$query = $CI->db->get();

	if ($query->num_rows() > 0) {
		$return_data = $query->result();
	}

	return $return_data;
}

/**
 * Generate the record of the TDS for all active employees
 */

//  function GenerateTDSYear($start_year, $end_year, $user_list) {
//     $CI = &get_instance();
//     $current_user = $CI->load->get_var("current_user");
//     $current_user_id = $current_user["uacc_id"];

//     // Generate financial months only for the financial years in range
//     $financial_months = [];
//     for ($year = $start_year; $year <= $end_year; $year++) {
//         // Financial year runs from April ($year) to March ($year+1)
//         // Add April to December (months 4-12) of the current year
//         for ($month = 4; $month <= 12; $month++) {
//             $financial_months[] = [
//                 'month' => $month,
//                 'year'  => $year,
//             ];
//         }

//         // Add January to March (months 1-3) of the next year
//         // Only if we're not exceeding the end_year
//         if ($year < $end_year) {
//             for ($month = 1; $month <= 3; $month++) {
//                 $financial_months[] = [
//                     'month' => $month,
//                     'year'  => $year + 1,
//                 ];
//             }
//         }
//     }

//     $CI->db->trans_start();

//     try {
//         $insert_batch = [];

//         array_walk($user_list, function ($user) use (&$insert_batch, $financial_months, $current_user_id) {
//             foreach ($financial_months as $fm) {
//                 $insert_batch[] = [
//                     'uacc_id'       => $user['uacc_id'],
//                     'tds_month_id'  => $fm['month'],
//                     'tds_year_id'   => $fm['year'],
//                     'tds_amount'    => 0,
//                     'created_at'    => date('Y-m-d H:i:s'),
//                     'updated_at'    => null,
//                     'deleted_at'    => null,
//                     'created_by'    => $current_user_id,
//                     'updated_by'    => null,
//                     'deleted_by'    => null,
//                     'is_delete'     => 0
//                 ];
//             }
//         });

//         if (!empty($insert_batch)) {
//             $CI->db->insert_batch('tds_deduction', $insert_batch);
//         }

//         $CI->db->trans_complete();

//         if ($CI->db->trans_status() === FALSE) {
//             throw new Exception('Database transaction failed while inserting TDS records.');
//         }

//     } catch (Exception $e) {
//         $CI->db->trans_rollback();
//         log_message('error', $e->getMessage());
//         return false;
//     }

//     return true;
// }
function GenerateTDSYear($start_year, $end_year, $user_list, $user_id)
{
	$CI = & get_instance();
	$current_user = $CI->load->get_var("current_user");
	$current_user_id = $current_user["uacc_id"];

	// Handle null start and end year
	if (empty($start_year) || empty($end_year)) {
		$current_year = date('Y');
		$current_month = date('n'); // numeric month without leading zero

		if ($current_month >= 4) {
			// April to December
			$start_year = $current_year;
			$end_year = $current_year + 1;
		}
		else {
			// January to March
			$start_year = $current_year - 1;
			$end_year = $current_year;
		}
	}

	$financial_months = [];

	for ($month = 4; $month <= 12; $month++) {
		$financial_months[] = ['month' => sprintf('%02d', $month), 'year' => $start_year];
	}
	for ($year = $start_year + 1; $year < $end_year; $year++) {
		for ($month = 1; $month <= 12; $month++) {
			$financial_months[] = ['month' => sprintf('%02d', $month), 'year' => $year];
		}
	}
	for ($month = 1; $month <= 3; $month++) {
		$financial_months[] = ['month' => sprintf('%02d', $month), 'year' => $end_year];
	}

	$CI->db->trans_start();

	try {
		$insert_batch = [];

		if (!empty($user_id)) {
			// Insert only for the provided user_id
			foreach ($financial_months as $fm) {
				$insert_batch[] = [
					'uacc_id' => $user_id,
					'tds_month_id' => $fm['month'],
					'tds_year_id' => $fm['year'],
					'tds_amount' => 0,
					'created_at' => date('Y-m-d H:i:s'),
					'updated_at' => null,
					'deleted_at' => null,
					'created_by' => $current_user_id,
					'updated_by' => null,
					'deleted_by' => null,
					'is_delete' => 0,
					'is_updated' => 0
				];
			}
		}
		else {
			// Insert for all users in the list
			array_walk($user_list, function ($user) use (&$insert_batch, $financial_months, $current_user_id) {
				foreach ($financial_months as $fm) {
					$insert_batch[] = [
						'uacc_id' => $user['uacc_id'],
						'tds_month_id' => $fm['month'],
						'tds_year_id' => $fm['year'],
						'tds_amount' => 0,
						'created_at' => date('Y-m-d H:i:s'),
						'updated_at' => null,
						'deleted_at' => null,
						'created_by' => $current_user_id,
						'updated_by' => null,
						'deleted_by' => null,
						'is_delete' => 0,
						'is_updated' => 0
					];
				}
			});
		}

		if (!empty($insert_batch)) {
			$CI->db->insert_batch('tds_deduction', $insert_batch);
		}

		$CI->db->trans_complete();

		if ($CI->db->trans_status() === FALSE) {
			throw new Exception('Database transaction failed while inserting TDS records.');
		}

	}
	catch (Exception $e) {
		$CI->db->trans_rollback();
		log_message('error', $e->getMessage());
		return false;
	}

	return true;
}


function getTDSDeduction($uacc_id, $generate_y, $generate_m)
{
	$CI = & get_instance();

	// Initialize amounts
	$month_tds_amount = 0;
	$total_tds_amount = 0;

	// 1. Get current month's TDS amount
	$CI->db->select('t1.tds_amount');
	$CI->db->where('t1.tds_month_id', $generate_m);
	$CI->db->where('t1.tds_year_id', $generate_y);
	$CI->db->where('t1.uacc_id', $uacc_id); // Fixed variable name here
	$CI->db->where('t1.is_delete', FALSE);
	$CI->db->from('tds_deduction t1');
	$temp_tds_dedution = $CI->db->get();

	if ($temp_tds_dedution->num_rows() > 0) {
		$calc_tds_deduction = $temp_tds_dedution->row_array();
		$month_tds_amount = $calc_tds_deduction['tds_amount'];
	}

	// 2. Calculate cumulative TDS for the financial year (April to current month)
	$financial_year_start = ($generate_m >= 4) ? $generate_y : $generate_y - 1;
	$financial_year_end = ($generate_m >= 4) ? $generate_y + 1 : $generate_y;

	$CI->db->select_sum('t1.tds_amount');
	$CI->db->where('t1.uacc_id', $uacc_id);
	$CI->db->where('t1.is_delete', FALSE);

	// For months April (4) to December (12) of the current financial year
	if ($generate_m >= 4) {
		$CI->db->where("(t1.tds_year_id = $generate_y AND t1.tds_month_id >= 4 AND t1.tds_month_id <= $generate_m)");
	}
	// For months January (1) to March (3) of the next financial year
	else {
		$CI->db->where("((t1.tds_year_id = $financial_year_start AND t1.tds_month_id >= 4) OR 
                         (t1.tds_year_id = $generate_y AND t1.tds_month_id <= $generate_m))");
	}

	$CI->db->from('tds_deduction t1');
	$yearly_tds_result = $CI->db->get();

	if ($yearly_tds_result->num_rows() > 0) {
		$total_tds_amount = $yearly_tds_result->row()->tds_amount;
	}

	return [
		'month_tds_amount' => $month_tds_amount,
		'total_tds_amount' => $total_tds_amount,
	];
}

function getPaymentSheetStatus($id)
{
	$CI = & get_instance();
	$return_data = NULL;
	$CI->db->select('status');
	$CI->db->where('batch_slug', $id);
	$CI->db->from('payment_sheet_details');
	$return = $CI->db->get();

	if ($return->num_rows() > 0) {
		$return_data = $return->row_array();
	}

	return $return_data;
}

function check_existing_hours($date, $uacc_id)
{
	$CI = & get_instance();

	$date = DateTime::createFromFormat('d-m-Y', $date)->format("Y-m-d");

	$CI->db->select('id');
	$CI->db->from('in_out_time');
	$CI->db->where('uacc_id', $uacc_id);
	$CI->db->where('date', $date);
	$CI->db->where('status', 1);
	$CI->db->where('reference_id IS NULL', null, false);

	$query = $CI->db->get();

	return $query->num_rows() > 0;

}

// Function for checking the validations while editing the leave
function checkLeaveStartDateValidation($leav_start_date_field)
{
	// Convert leave start date (assuming format is d-m-Y)
	$leav_start_date = DateTime::createFromFormat('d-m-Y', $leav_start_date_field);

	if (!$leav_start_date) {
		return array(
			'status' => false,
			'message' => 'Invalid leave start date format.'
		);
	}

	// Get today's date
	$current_date = new DateTime();

	// Calculate difference
	$diff = date_diff($current_date, $leav_start_date, TRUE);
	$days = $diff->format("%a");

	// Get preference setting
	$preference_setting = get_preference_setting();
	$leave_apply_current_gap = $preference_setting['leave_apply_current_gap'];

	if ($days < $leave_apply_current_gap) {
		$message = 'You can edit leave only if it is at least ' . $leave_apply_current_gap . ' days away from today';
		return array(
			'status' => false,
			'message' => $message
		);
	}

	return array(
		'status' => true,
		'message' => 'Valid date'
	);
}

/**
 * For increasing the count of working days in the user_vise_working_days table when approval of 
 * Forgot card 
 * Miss punch 
 * Add user hours manually
 */
function increaseWorkingDays($uacc_id = NULL, $date = NULL)
{
	if (empty($uacc_id) || empty($date)) {
		return false;
	}

	$CI = & get_instance();

	$month = date('m', strtotime($date));
	$year = date('Y', strtotime($date));

	$CI->db->where('uacc_id', $uacc_id);
	$CI->db->where('month', $month);
	$CI->db->where('year', $year);
	$CI->db->set('total_working_days', 'total_working_days + 1', FALSE);
	$CI->db->update('user_vise_working_days');

	return $CI->db->affected_rows();
}

// Generate random uuid for the user accounts while adding user :

function generate_uuid()
{
	return sprintf(
		'%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
		mt_rand(0, 0xffff), mt_rand(0, 0xffff),
		mt_rand(0, 0xffff),
		mt_rand(0, 0x0fff) | 0x4000,
		mt_rand(0, 0x3fff) | 0x8000,
		mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
	);
}

// Generate working days of the joining month of new join user 
function generateWorkingDays($uaccId = NULL, $uuid = NULL)
{
	$CI = & get_instance();

	// Validate inputs
	if (empty($uaccId) || empty($uuid)) {
		return false;
	}

	// Get current date information
	$currentDate = new DateTime();
	$currentMonth = (int)$currentDate->format('m');
	$currentYear = (int)$currentDate->format('Y');
	$currentDay = (int)$currentDate->format('d');

	// Get the last day of current month
	$lastDayOfMonth = (int)$currentDate->format('t');

	// Initialize working days counter
	$totalWorkingDays = 0;

	// Loop through dates from current date to end of month (inclusive)
	for ($day = $currentDay; $day <= $lastDayOfMonth; $day++) {
		$dateString = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $day);
		$dateObj = new DateTime($dateString);
		$dayOfWeek = (int)$dateObj->format('N'); // 1 (Monday) to 7 (Sunday)

		// Skip Saturdays (6) and Sundays (7)
		if ($dayOfWeek == 6 || $dayOfWeek == 7) {
			continue;
		}

		// Check if date is marked as non-working day in working_day_master table
		$isNonWorkingDay = getWorkingDaysFromTable($dateString);
		if ($isNonWorkingDay == 1) {
			continue;
		}

		// Check if date is a holiday
		if (isHoliday($dateString)) {
			continue;
		}

		// If we reach here, it's a working day (including today)
		$totalWorkingDays++;
	}

	// Check if record already exists for this user, month, and year
	$CI->db->select('id');
	$CI->db->from('user_vise_working_days');
	$CI->db->where('uacc_id', $uaccId);
	$CI->db->where('uuid', $uuid);
	$CI->db->where('month', $currentMonth);
	$CI->db->where('year', $currentYear);
	$existingRecord = $CI->db->get();

	if ($existingRecord->num_rows() > 0) {
		// Update existing record
		$recordId = $existingRecord->row()->id;
		$updateData = array(
			'total_working_days' => $totalWorkingDays,
			'updated_at' => date('Y-m-d H:i:s')
		);
		$CI->db->where('id', $recordId);
		$CI->db->update('user_vise_working_days', $updateData);
	}
	else {
		// Insert new record
		$insertData = array(
			'uacc_id' => $uaccId,
			'uuid' => $uuid,
			'month' => $currentMonth,
			'year' => $currentYear,
			'total_working_days' => $totalWorkingDays,
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s')
		);
		$CI->db->insert('user_vise_working_days', $insertData);
	}

	return $totalWorkingDays;
}


// Helper function to check if a date is a holiday
function isHoliday($date)
{
	$CI = & get_instance();

	if (empty($date)) {
		return false;
	}

	$CI->db->select('hldm_id');
	$CI->db->from('holiday_master');
	$CI->db->where('hldm_date', $date);
	$CI->db->where('hldm_is_active', 1);
	$query = $CI->db->get();

	return ($query->num_rows() > 0);
}

// Function for assing default role to new added employee in SDL 
function assignDefaultRole($userUuid)
{
	$CI = & get_instance();

	// 1. Get all default groups
	$groups = $CI->db
		->where('is_default', 1)
		->where('deleted_at', NULL)
		->get('new_groups')
		->result();

	if (!$groups) {
		return false;
	}

	$insertedUuids = [];

	// 2. Insert user into all default groups
	foreach ($groups as $group) {

		$uuid = generate_uuid();

		$data = [
			'uuid' => $uuid,
			'group_uuid' => $group->uuid,
			'user_uuid' => $userUuid,
			'created_at' => date('Y-m-d H:i:s')
		];

		$CI->db->insert('new_group_users', $data);

		$insertedUuids[] = $uuid;
	}

	return $insertedUuids; // returns array of inserted UUIDs
}