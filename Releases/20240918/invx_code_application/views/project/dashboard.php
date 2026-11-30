<?php
// Created By: Chetan Kukadiya
// Date: 20-04-2018
// echo "hi";exit;

$cnt_settings = array();
$is_cnt_settings = FALSE;
$is_success = false;
$isAllowEdit = $isAllowDelete = false;

$post_link = NULL;
$put_link = NULL;
$delete_link = NULL;
$profile_link = NULL;
// get user Role and Privileges
$user_role =  $this->auth->get_user_groups($this->auth->get_user_id());
$is_admin = $this->auth->is_admin();
if (isset($output_data, $output_data["cnt_settings"]) && !empty($output_data["cnt_settings"])) {
	$cnt_settings = $output_data["cnt_settings"];
	$cnt = $cnt_settings["cnt"];
	$cnt_child = $cnt_settings["cnt_child"];
	$cnt_key = $cnt_settings["cnt_key"];
	$child = $cnt_settings["child"];
	$is_cnt_settings = TRUE;
    //change request permission
}
?>
<?php
?>
<!-- page header -->
<div class="page-header page-header-default">
    <div class="page-header-content">
        <div class="page-title">
            <h3 class="project_head">
                <span class="text-semibold">
                    Dashboard
                </span>
            </h3>
            <a class="heading-elements-toggle"><i class="icon-more"></i></a>
        </div>
    </div>
</div>
<!-- Ajax Alert -->
<div class="ajax-alert"></div>

<!-- page start content -->
<!-- <div class="page-content"> -->

<?php if ($is_admin && $this->auth->is_privileged($cnt["privilege_key"], $this->load->get_var("can_add"))) {?>
     <div class="admin_dashboard">
     <?php $this->load->view('project/admin_dashboard', compact(''));?>
     </div>
     <?php
    }
     ?>
     <?php if ($user_role[IS_MANAGER]['ugrp_id'] == IS_MANAGER) {?>
        <div class="manager_dashboard">
            <?php $this->load->view('project/manager_dashboard', compact('output_data'));?>
         </div>
        <?php
    } elseif ($user_role[IS_USER]['ugrp_id'] == IS_USER) {?>
        <div class="employee_dashboard">
            <?php $this->load->view('project/employee_dashboard', compact(''));?>
        </div>
        <?php
    }
     ?>
<!-- </div> -->
