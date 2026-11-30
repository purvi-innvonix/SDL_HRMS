CREATE TABLE `cost_settings` (
  `id` int NOT NULL,
  `usd_exchange_rate` float DEFAULT NULL,
  `expense_per_head` float DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `cost_settings`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `cost_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--------
CREATE TABLE `leave_deduction_log` (
  `id` int NOT NULL,
  `uacc_id` int NOT NULL,
  `logged_date` date NOT NULL,
  `message` varchar(100) NOT NULL,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` timestamp NOT NULL,
  `updated_date` timestamp NOT NULL,
  `is_delete` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `leave_deduction_log`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `leave_deduction_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--------
CREATE TABLE `project_crs` (
  `id` int NOT NULL,
  `pro_id` int NOT NULL COMMENT 'project id',
  `name` varchar(255) NOT NULL,
  `approved_date` date DEFAULT NULL,
  `expected_end_date` date DEFAULT NULL,
  `budget` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1-Active,0-Inactive',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `project_crs`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `project_crs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

-----
CREATE TABLE `project_cr_documents` (
  `id` int NOT NULL,
  `cr_id` int NOT NULL,
  `pro_id` int NOT NULL COMMENT 'project id',
  `doc_name` varchar(255) NOT NULL,
  `loc_path` text,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `project_cr_documents`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `project_cr_documents`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

-----

CREATE TABLE `project_members` (
  `id` int NOT NULL,
  `pro_id` int NOT NULL,
  `uacc_id` int NOT NULL,
  `user_role` tinyint(1) DEFAULT NULL COMMENT '0-member,1-project leader',
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0-Inactive,1-Active',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `project_members`
  ADD PRIMARY KEY (`id`);

  ALTER TABLE `project_members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

------

 CREATE TABLE `project_milestone` (
  `milestone_id` int NOT NULL,
  `project_id` int NOT NULL,
  `milestone_name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `milestone_duration` int NOT NULL,
  `payment_release` tinyint(1) DEFAULT '0',
  `status` tinyint(1) DEFAULT '1',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `project_milestone`
  ADD PRIMARY KEY (`milestone_id`);

ALTER TABLE `project_milestone`
  MODIFY `milestone_id` int NOT NULL AUTO_INCREMENT;

--------

CREATE TABLE `project_sprints` (
  `id` int NOT NULL,
  `project_id` int NOT NULL COMMENT 'project id',
  `milestone_id` int DEFAULT NULL,
  `sprint_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `duration` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `payment_release` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `project_sprints`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `project_sprints`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
-----

CREATE TABLE `project_user_role_master` (
  `id` int NOT NULL,
  `pro_id` int NOT NULL COMMENT 'Master Project Id',
  `to_uacc_id` int NOT NULL COMMENT 'Taken Permission User Id',
  `from_uacc_id` int NOT NULL COMMENT 'Given Permission User Id',
  `is_view` tinyint(1) DEFAULT NULL COMMENT 'View Permission',
  `is_insert` tinyint(1) DEFAULT NULL COMMENT 'Insert Permission',
  `is_update` tinyint(1) DEFAULT NULL COMMENT 'Update Permission',
  `is_delete` tinyint(1) DEFAULT NULL COMMENT 'Delete Permission',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 - Deleted, 0 - Not Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `project_user_role_master`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `project_user_role_master`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

----

CREATE TABLE `task_assign_users` (
  `id` int NOT NULL,
  `task_id` int NOT NULL,
  `from_uacc_id` int NOT NULL,
  `to_uacc_id` int NOT NULL,
  `billable_hours` time DEFAULT NULL,
  `estimated_hours` time DEFAULT NULL,
  `actual_hours` time DEFAULT NULL,
  `task_status` tinyint(1) NOT NULL COMMENT '1-completed, 2-in progress, 3-pending',
  `status` tinyint(1) DEFAULT NULL COMMENT '0-Inactive, 1-Active',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `task_assign_users`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `task_assign_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

---
CREATE TABLE `task_masters` (
  `id` int NOT NULL,
  `pro_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `billable_hours` time DEFAULT NULL,
  `estimated_hours` time DEFAULT NULL,
  `start_date` date NOT NULL,
  `due_date` date NOT NULL,
  `task_type` tinyint(1) DEFAULT '0' COMMENT '0-normal, 1-change request',
  `cr_id` int DEFAULT NULL,
  `task_status` tinyint(1) NOT NULL COMMENT '1-completed, 2-in progress, 3-pending',
  `status` tinyint(1) DEFAULT '1' COMMENT '0-Inactive, 1-Active',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `task_masters`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `task_masters`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

---
CREATE TABLE `task_timesheets` (
  `id` int NOT NULL,
  `pro_id` int NOT NULL,
  `task_id` int NOT NULL,
  `uacc_id` int NOT NULL,
  `sprint_id` int NOT NULL,
  `description` text,
  `logged_date` date NOT NULL,
  `logged_hours` time DEFAULT NULL,
  `start_task_hours` time DEFAULT NULL,
  `end_task_hours` time DEFAULT NULL,
  `out_office` tinyint DEFAULT NULL,
  `approved_out_office` tinyint DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL COMMENT '0-Inactive, 1-Active',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `task_timesheets`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `task_timesheets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

------
ALTER TABLE `document_masters` ADD `is_folder` TINYINT(1) NULL DEFAULT '0' AFTER `uacc_id`;

-------
ALTER TABLE `incidents` ADD `project_id` INT NULL DEFAULT NULL AFTER `inci_id`;

------
ALTER TABLE `incidents` ADD `created_by` INT NULL DEFAULT NULL AFTER `type`, ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`;

-----
ALTER TABLE `preferences` ADD `max_deviation` FLOAT NULL AFTER `region`, ADD `logged_hrs_days` FLOAT NULL AFTER `max_deviation`, ADD `deviation_0_to_5` FLOAT NULL AFTER `logged_hrs_days`, ADD `deviation_5_to_10` FLOAT NULL AFTER `deviation_0_to_5`, ADD `devation_more_then_10` FLOAT NULL AFTER `deviation_5_to_10`;

ALTER TABLE `preferences` ADD `timesheet_log_current_gap` INT NULL AFTER `leave_apply_current_gap`;

UPDATE `preferences` SET `max_deviation` = '5', `logged_hrs_days` = '15', `deviation_0_to_5` = '0', `deviation_5_to_10` = '1', `devation_more_then_10` = '2', `pref_updated_date` = NULL, `timesheet_log_current_gap` = '5' WHERE `preferences`.`pref_id` = 1;
------
ALTER TABLE `stakeholder_master` ADD `created_by` INT NULL DEFAULT NULL AFTER `type`, ADD `updated_by` INT NULL DEFAULT NULL AFTER `created_by`;
-----
ALTER TABLE `user_letters` ADD `is_new_doc_letter` TINYINT(1) NULL DEFAULT NULL AFTER `status`, ADD `new_letter_key` VARCHAR(50) NULL DEFAULT NULL AFTER `is_new_doc_letter`;

------- project master ----------

ALTER TABLE `project_master` ADD `project_auto_id` VARCHAR(255) NULL DEFAULT NULL AFTER `project_id`;

ALTER TABLE `project_master` ADD `slug` VARCHAR(255) NULL DEFAULT NULL AFTER `project_name`;


ALTER TABLE `project_master` ADD `client_name` VARCHAR(255) NULL DEFAULT NULL AFTER `project_expected_end_date`, ADD `project_lead` VARCHAR(255) NULL DEFAULT NULL AFTER `client_name`, ADD `project_budget` VARCHAR(255) NULL DEFAULT NULL AFTER `project_lead`, ADD `publish_status` TINYINT(1) NULL DEFAULT NULL COMMENT '1-Private,0-Public' AFTER `project_budget`, ADD `is_billable` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '0-No, 1-Yes' AFTER `publish_status`, ADD `cr_hour_rate` VARCHAR(50) NULL DEFAULT NULL AFTER `is_billable`, ADD `warranty_period` VARCHAR(50) NULL DEFAULT NULL AFTER `cr_hour_rate`, ADD `uat_period` VARCHAR(50) NULL DEFAULT NULL AFTER `warranty_period`, ADD `account_manager_id` INT NULL DEFAULT NULL AFTER `uat_period`, ADD `status` TINYINT(1) NULL DEFAULT NULL COMMENT '1-Active, 0-Archive' AFTER `account_manager_id`;

ALTER TABLE `project_master` ADD `project_margin` FLOAT(15) NULL DEFAULT NULL AFTER `project_budget`;

ALTER TABLE `project_master` ADD `project_stage` ENUM('green','orange','red','amber') NOT NULL DEFAULT 'green' AFTER `publish_status`;
--------

ALTER TABLE `project_master`
ADD `margin_up_to_thirty` FLOAT NULL DEFAULT NULL AFTER `project_margin`,
ADD `margin_up_to_twenty` FLOAT NULL DEFAULT NULL AFTER `margin_up_to_thirty`,
ADD `margin_up_to_ten` FLOAT NULL DEFAULT NULL AFTER `margin_up_to_twenty`,
ADD `margin_over` FLOAT NULL DEFAULT 100 AFTER `margin_up_to_ten`;

---------------
ALTER TABLE `task_masters` ADD `sprint_id` INT NULL DEFAULT NULL AFTER `pro_id`;
---------
ALTER TABLE `preferences` ADD `margin_up_to_thirty` FLOAT NULL DEFAULT NULL AFTER `allow_pms_leave_deduction`, ADD `margin_up_to_twenty` FLOAT NULL DEFAULT NULL AFTER `margin_up_to_thirty`, ADD `margin_up_to_ten` FLOAT NULL DEFAULT NULL AFTER `margin_up_to_twenty`, ADD `margin_over` FLOAT NULL DEFAULT NULL AFTER `margin_up_to_ten`;
-----------