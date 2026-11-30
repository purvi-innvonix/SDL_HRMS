
ALTER TABLE `inout_forgot_mispunch` CHANGE `type` `type` TINYINT(4) NULL DEFAULT NULL COMMENT '2- Misspunch, 1- forgot card';

--

ALTER TABLE `preferences` ADD `quarter_year_limit` INT(11) NULL DEFAULT '5';

--

ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_uan_number` VARCHAR(255) NULL DEFAULT NULL AFTER `uacc_ext_deduction_bonus_month`;

--

ALTER TABLE `salary_master` ADD `salm_uan_no` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_slip_status`;

--

ALTER TABLE `salary_master` ADD `salm_current_ctc` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_uan_no`;

---


/*-------------------------- Uploaded on Pre-Live: 2018-06-21, 8.00 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-06-21, 8.00 PM --------------------*/





ALTER TABLE `preferences` ADD `leave_restrict_after_date` INT(11) NULL AFTER `quarter_year_limit`;

/*-------------------------- Uploaded on Pre-Live: 2018-06-22, 7.15 PM --------------------*/




ALTER TABLE `salary_master` ADD `salm_credited` DATE NULL DEFAULT NULL AFTER `salm_current_ctc`;

/*-------------------------- Uploaded on Pre-Live: 2018-06-27, 7.20 PM --------------------*/



ALTER TABLE `user_accounts` ADD `is_admin` INT(11) NULL DEFAULT '0';

/*-------------------------- Uploaded on Pre-Live: 2018-06-29, 3.46 PM --------------------*/


/*-------------------------- Uploaded on Live: 2018-07-02, 2.00 PM PM --------------------*/




INSERT INTO `email_template` (`emat_id`, `emat_email_type`, `emat_email_title`, `emat_email_subject`, `emat_email_message`, `emat_created_date`, `emat_updated_date`, `emat_created_by`, `emat_updated_by`, `emat_is_active`) VALUES
(4, 4, NULL, 'Password Recovery', 0x3c703e48656c6c6f207b66697273745f6e616d657d207b6c6173745f6e616d657d2c3c2f703e0d0a3c703e596f752061726520726563656976696e67207468697320656d61696c206265636175736520776520726563656976656420612070617373776f7264207265736574207265717565737420666f7220796f7572206163636f756e742e3c2f703e0d0a3c68322069643d226d6365746f635f316368696e626867653122207374796c653d22746578742d616c69676e3a2063656e7465723b223e3c61207374796c653d226261636b67726f756e642d636f6c6f723a20233334393362333b20636f6c6f723a20236666666666663b20626f726465722d636f6c6f723a20233334393342333b20646973706c61793a20696e6c696e652d626c6f636b3b206d617267696e2d626f74746f6d3a20303b20666f6e742d7765696768743a206e6f726d616c3b20746578742d616c69676e3a2063656e7465723b20766572746963616c2d616c69676e3a206d6964646c653b20746f7563682d616374696f6e3a206d616e6970756c6174696f6e3b20637572736f723a20706f696e7465723b206261636b67726f756e642d696d6167653a206e6f6e653b20626f726465723a2031707820736f6c6964207472616e73706172656e743b2077686974652d73706163653a206e6f777261703b2070616464696e673a2037707820313270783b20666f6e742d73697a653a20323070783b206c696e652d6865696768743a20312e353338343631363b20626f726465722d7261646975733a203370783b20746578742d6465636f726174696f6e3a206e6f6e653b2220687265663d227b666f72676f7474656e5f70617373776f72645f746f6b656e7d22207461726765743d225f626c616e6b222072656c3d226e6f6f70656e6572206e6f7265666572726572223e526573657420596f75722050617373776f72643c2f613e3c2f68323e0d0a3c703e496620796f7520646964206e6f74207265717565737420612070617373776f72642072657365742c206e6f206675727468657220616374696f6e2069732072657175697265642e3c2f703e0d0a3c703e5468616e6b732c3c6272202f3e496e6e766f6e697820546563686e6f6c6f676965733c2f703e, '2018-07-04 17:42:33', '2018-07-05 05:38:03', 89, 89, 1),
(5, 5, NULL, 'Account Activation', 0x3c68332069643d226d6365746f635f316368696e3871336d30223e526567697374726174696f6e205375636365737366756c3c2f68333e0d0a3c6469763e44656172207b756163635f656d61696c7d2057656c636f6d6520746f20496e6e766f6e697820546563686e6f6c6f676965732e20596f752068617665206265656e207375636365737366756c6c7920726567697374657265642e20436c69636b2074686520666f6c6c6f77696e6720746f20616374697661746520796f7572206163636f756e742e3c2f6469763e0d0a3c6469763e266e6273703b3c2f6469763e0d0a3c68322069643d226d6365746f635f316368696e626867653122207374796c653d22746578742d616c69676e3a2063656e7465723b223e3c61207374796c653d226261636b67726f756e642d636f6c6f723a20233334393362333b20636f6c6f723a20236666666666663b20626f726465722d636f6c6f723a20233334393342333b20646973706c61793a20696e6c696e652d626c6f636b3b206d617267696e2d626f74746f6d3a20303b20666f6e742d7765696768743a206e6f726d616c3b20746578742d616c69676e3a2063656e7465723b20766572746963616c2d616c69676e3a206d6964646c653b20746f7563682d616374696f6e3a206d616e6970756c6174696f6e3b20637572736f723a20706f696e7465723b206261636b67726f756e642d696d6167653a206e6f6e653b20626f726465723a2031707820736f6c6964207472616e73706172656e743b2077686974652d73706163653a206e6f777261703b2070616464696e673a2037707820313270783b20666f6e742d73697a653a20323070783b206c696e652d6865696768743a20312e353338343631363b20626f726465722d7261646975733a203370783b20746578742d6465636f726174696f6e3a206e6f6e653b2220687265663d227b61637469766174696f6e5f6c696e6b7d22207461726765743d225f626c616e6b222072656c3d226e6f6f70656e6572206e6f7265666572726572223e416374697661746520596f7572204163636f756e743c2f613e3c2f68323e, '2018-07-04 18:03:32', '2018-07-04 13:35:25', 89, 89, 1);

/*-------------------------- Uploaded on Pre-Live: 2018-07-04, 11.50 AM --------------------*/

CREATE TABLE IF NOT EXISTS `organization` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) DEFAULT NULL,
  `street_line_1` varchar(255) DEFAULT NULL,
  `street_line_2` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `organization_logo` varchar(255) DEFAULT NULL,
  `organization_website` varchar(255) DEFAULT NULL,
  `contact_number` varchar(255) DEFAULT NULL,
  `primary_email` varchar(255) DEFAULT NULL,
  `account_email` varchar(255) DEFAULT NULL,
  `pan_card` varchar(255) DEFAULT NULL,
  `gst_number` varchar(255) DEFAULT NULL,
  `service_tax_number` varchar(255) DEFAULT NULL,
  `organization_bank_name` varchar(255) DEFAULT NULL,
  `organization_bank_branch` varchar(255) DEFAULT NULL,
  `organization_account_number` varchar(255) DEFAULT NULL,
  `organization_ifsc_code` varchar(255) DEFAULT NULL,
  `organization_swift_code` varchar(255) DEFAULT NULL,
  `hr_email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


INSERT INTO `organization` (`id`, `company_name`, `street_line_1`, `street_line_2`, `city`, `state`, `pin_code`, `organization_logo`, `organization_website`, `contact_number`, `primary_email`, `account_email`, `pan_card`, `gst_number`, `service_tax_number`, `organization_bank_name`, `organization_bank_branch`, `organization_account_number`, `organization_ifsc_code`, `organization_swift_code`, `hr_email`) VALUES (NULL, 'Innvonix Technologies LLP', '610, Venus Amedeus', 'Jodhpur Char Rasta', 'Ahmedabad', 'Gujarat', '380015', '884b25f3d45ea3343bcac83800744b27.png', 'www.innvonix.com', '07096499910', 'admin@innvonix.com', 'bank@innvonix.com', 'AAAPL1234C', '123456789 RT 0001', 'BEEPS6956NSD001', 'SBI', 'akhbarnagar', 'NWBK 6016 1331 9268 19', 'UTIB0SKNS01', 'CTBAAU2S', 'hr@innvonix.com');

/*-------------------------- Uploaded on Pre-Live: 2018-07-06, 05.56 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-07-09, 5.00 PM --------------------*/



ALTER TABLE `preferences` ADD `cron_code` VARCHAR(255) NULL AFTER `leave_restrict_after_date`;
UPDATE `preferences` SET `cron_code` = 'innvonix' WHERE `preferences`.`pref_id` = 1;
/*-------------------------- Uploaded on Pre-Live: 2018-07-12, 03.45 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-07-13, 6.00 PM --------------------*/




CREATE TABLE IF NOT EXISTS `in_out_time_archive` (   `id` int(11) NOT NULL AUTO_INCREMENT,   `uacc_id` int(11) DEFAULT NULL COMMENT 'user_account table id',   `hrm_card_id` varchar(255) DEFAULT NULL,   `date` date DEFAULT NULL,   `in_time` time DEFAULT NULL,   `out_time` time DEFAULT NULL,   `total_time` time DEFAULT NULL,   `status` tinyint(4) DEFAULT NULL,   `created_date` datetime DEFAULT NULL,   `updated_date` datetime DEFAULT NULL,   PRIMARY KEY (`id`) ) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `user_privileges` ( `upriv_name`, `upriv_desc`, `upriv_title`, `upriv_parent_id`, `is_delete`, `created_by`, `updated_by`, `created_date`, `updated_date`) VALUES
( '_dashboard_management_', 'Dashboard', 'Dashboard', 0, 0, 171, NULL, '2018-07-14 12:39:36', '2018-07-14 07:09:36');

INSERT INTO `user_privileges` ( `upriv_name`, `upriv_desc`, `upriv_title`, `upriv_parent_id`, `is_delete`, `created_by`, `updated_by`, `created_date`, `updated_date`) VALUES
( '_leave_list_', 'Leave List', 'Leave List', 40, 0, 171, NULL, '2018-07-14 12:39:36', '2018-07-14 07:09:36');


CREATE OR REPLACE VIEW leave_list as 
SELECT `t1`.*, `t2`.`uacc_id` as `leav_apply_by_id`, CONCAT_WS(" ", `t2`.`first_name`, `t2`.`last_name`) AS `full_name`,

CASE
    WHEN leav_primary_type = 1 THEN "sick leave"
    WHEN leav_primary_type = 2 THEN "paid leave"
    WHEN leav_primary_type = 3 THEN "probation leave"
    ELSE ""
END as leav_primary_type_name,

CASE
    WHEN leav_type = 1 THEN "full day leave"
    WHEN leav_type = 2 THEN "half day leave"
    ELSE ""
END as leav_day_type


FROM `leave_master` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`leav_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`leav_is_delete` = 0 AND `t2`.`uacc_active` = 1 AND `t1`.`leav_primary_type` != 4

/*-------------------------- Uploaded on Pre-Live: 2018-07-19, 13.50 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-07-20, 6.00 PM --------------------*/


ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_bank_username` VARCHAR(255) NULL DEFAULT NULL AFTER `uacc_ext_next_increment`;

/*-------------------------- Uploaded on Pre-Live: 2018-08-07, 13.33 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-08-11, 13.33 PM     --------------------*/


ALTER TABLE `preferences` ADD `leave_apply_current_gap` INT(11) NULL DEFAULT NULL AFTER `cron_code`;
ALTER TABLE `salary_master` ADD `hold_id` INT NULL DEFAULT NULL AFTER `salm_credited`;

/*-------------------------- Uploaded on Pre-Live: 2018-08-18, 20.13 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-08-17, 13.33 PM     --------------------*/




ALTER TABLE `salary_master` ADD `salm_release_month_id` VARCHAR(11) NULL DEFAULT NULL AFTER `hold_id`, ADD `salm_release_year_id` VARCHAR(11) NULL DEFAULT NULL AFTER `salm_release_month_id`;
--
UPDATE `preferences` SET `leave_apply_current_gap` = '4';
--

CREATE OR REPLACE VIEW leave_list as 
SELECT `t1`.*, `t2`.`uacc_id` as `leav_apply_by_id`, CONCAT_WS(" ", `t2`.`first_name`, `t2`.`last_name`) AS `full_name`,

CASE
    WHEN leav_primary_type = 1 THEN "sick leave"
    WHEN leav_primary_type = 2 THEN "paid leave"
    WHEN leav_primary_type = 3 THEN "probation leave"
    WHEN leav_primary_type = 5 THEN "composition leave"
    ELSE ""
END as leav_primary_type_name,

CASE
    WHEN leav_type = 1 THEN "full day leave"
    WHEN leav_type = 2 THEN "half day leave"
    ELSE ""
END as leav_day_type

FROM `leave_master` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`leav_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`leav_is_delete` = 0 AND `t2`.`uacc_active` = 1 AND `t1`.`leav_primary_type` != 4;

--



INSERT INTO `user_privileges` ( `upriv_name`, `upriv_desc`, `upriv_title`, `upriv_parent_id`, `is_delete`, `created_by`, `updated_by`, `created_date`, `updated_date`) VALUES
( '_salary_release_management_', 'Salary Release', 'Salary Release', 42, 0, 89, NULL, '2018-07-14 12:39:36', '2018-07-14 07:09:36');

/*-------------------------- Uploaded on Pre-Live: 2018-08-23, 11.15 AM --------------------*/


ALTER TABLE `preferences` ADD `goal_setting_status` TINYINT NOT NULL DEFAULT '0' AFTER `leave_apply_current_gap`;

/*-------------------------- Uploaded on Pre-Live: 2018-08-23, 20.00 PM --------------------*/


CREATE TABLE `working_day_master` (
  `wd_id` int(11) NOT NULL,
  `wd_date` date DEFAULT NULL,
  `wd_created_date` datetime DEFAULT NULL,
  `wd_updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
ALTER TABLE `working_day_master`
  ADD PRIMARY KEY (`wd_id`);
ALTER TABLE `working_day_master`
  MODIFY `wd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--

INSERT INTO `user_privileges` ( `upriv_name`, `upriv_desc`, `upriv_title`, `upriv_parent_id`, `is_delete`, `created_by`, `updated_by`, `created_date`, `updated_date`) VALUES
( '_working_day_management_', 'Working Day', 'Working Day', 40, 0, 89, NULL, '2018-08-31 00:00:00', '2018-08-31 00:00:00');

--


ALTER TABLE `leave_master` CHANGE `leav_id` `leav_id` INT(11) NOT NULL AUTO_INCREMENT, CHANGE `leav_uacc_id` `leav_uacc_id` INT(11) NULL DEFAULT NULL, CHANGE `leav_reason` `leav_reason` TEXT CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL, CHANGE `leav_start_date` `leav_start_date` DATETIME NULL DEFAULT NULL, CHANGE `leav_end_date` `leav_end_date` DATETIME NULL DEFAULT NULL, CHANGE `leav_type` `leav_type` INT(11) NULL DEFAULT NULL COMMENT '1-Full Day,2-Half Day', CHANGE `leav_primary_type` `leav_primary_type` INT(11) NULL DEFAULT NULL COMMENT '1-sick_leave,2-paid_leave,3-probation_leave,4-system_leave,5-comp_leave', CHANGE `leav_no_of_days` `leav_no_of_days` FLOAT NULL DEFAULT NULL, CHANGE `leav_status` `leav_status` INT(11) NULL DEFAULT NULL COMMENT '1-pending,2-approve,3-reject', CHANGE `leav_type_system` `leav_type_system` INT(2) NULL DEFAULT '0' COMMENT 'Leave added by system', CHANGE `leav_created_by` `leav_created_by` INT(11) NULL DEFAULT NULL, CHANGE `leav_updated_by` `leav_updated_by` INT(11) NULL DEFAULT NULL, CHANGE `leav_created_date` `leav_created_date` DATETIME NULL DEFAULT NULL, CHANGE `leav_updated_date` `leav_updated_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, CHANGE `leav_is_delete` `leav_is_delete` TINYINT(1) NULL DEFAULT '0';

/*-------------------------- Uploaded on Pre-Live: 2018-08-30, 17.00 PM --------------------*/


ALTER TABLE `salary_master` ADD `salm_late_join_deduction` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_release_year_id`;

--

CREATE OR REPLACE VIEW leave_list as 
SELECT `t1`.*, `t2`.`uacc_id` as `leav_apply_by_id`, CONCAT_WS(" ", `t2`.`first_name`, `t2`.`last_name`) AS `full_name`,

CASE
    WHEN leav_primary_type = 1 THEN "sick leave"
    WHEN leav_primary_type = 2 THEN "paid leave"
    WHEN leav_primary_type = 3 THEN "probation leave"
    WHEN leav_primary_type = 5 THEN "compensatory leave"
    ELSE ""
END as leav_primary_type_name,

CASE
    WHEN leav_type = 1 THEN "full day leave"
    WHEN leav_type = 2 THEN "half day leave"
    ELSE ""
END as leav_day_type


FROM `leave_master` `t1` INNER JOIN `user_accounts` `t2` ON `t1`.`leav_uacc_id` = `t2`.`uacc_id` WHERE `t1`.`leav_is_delete` = 0 AND `t2`.`uacc_active` = 1 AND `t1`.`leav_primary_type` != 4


/*-------------------------- Uploaded on Pre-Live: 2018-09-06, 12.19 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-09-06, 6.00 PM     --------------------*/

ALTER TABLE `user_career` ADD `no_of_opening` INT(11) NOT NULL DEFAULT '0' AFTER `car_is_open`;

/*-------------------------- Uploaded on Pre-Live: 2018-09-06, 18.50 PM --------------------*/


ALTER TABLE `leave_master` ADD `leav_present_date` DATE NULL AFTER `leav_type_system`;

--

CREATE TABLE IF NOT EXISTS `candidate_apply` (
  `canda_id` int(11) NOT NULL AUTO_INCREMENT,
  `canda_first_name` varchar(255) NOT NULL,
  `canda_last_name` varchar(255) NOT NULL,
  `canda_email` varchar(255) NOT NULL,
  `canda_contact_number` varchar(15) NOT NULL,
  `canda_apply_for` int(11) NOT NULL,
  `canda_interview_date` date NOT NULL,
  `canda_interview_time` time NOT NULL,
  `canda_created_date` datetime NOT NULL,
  `canda_updated_date` datetime NOT NULL,
  `canda_is_delete` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`canda_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--

ALTER TABLE `candidate_apply` ADD `canda_status` TINYINT NOT NULL DEFAULT '0' AFTER `canda_interview_time`;

--

ALTER TABLE `candidate_apply` ADD `canda_cv` VARCHAR(255) NULL AFTER `canda_interview_time`;

--

ALTER TABLE `candidate` ADD `cand_middle_name` VARCHAR(255) NULL AFTER `cand_first_name`;

--

ALTER TABLE `candidate` ADD `past_job_challenging` TEXT NULL AFTER `quiz_test`, ADD `professional_challenge` TEXT NULL AFTER `past_job_challenging`, ADD `strength` TEXT NULL AFTER `professional_challenge`, ADD `weaknesses` TEXT NULL AFTER `strength`, ADD `good_fit_position` TEXT NULL AFTER `weaknesses`;

--

ALTER TABLE `work_expierance_mstr` ADD `in_hand_pm` DOUBLE NULL AFTER `reason_for_leave`, ADD `last_increase_month_year` VARCHAR(255) NULL AFTER `in_hand_pm`;

/*-------------------------- Uploaded on Pre-Live: 2018-09-18, 18.55 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-09-19, 6.00 PM     --------------------*/ 

DROP TABLE IF EXISTS `candidate_apply`;

--

CREATE TABLE IF NOT EXISTS `candidate_apply` (
  `canda_id` int(11) NOT NULL AUTO_INCREMENT,
  `canda_first_name` varchar(255) DEFAULT NULL,
  `canda_last_name` varchar(255) DEFAULT NULL,
  `canda_email` varchar(255) DEFAULT NULL,
  `canda_contact_number` varchar(15) DEFAULT NULL,
  `canda_apply_for` int(11) DEFAULT NULL,
  `canda_interview_date` date DEFAULT NULL,
  `canda_interview_time` time DEFAULT NULL,
  `canda_current_location` varchar(255) DEFAULT NULL,
  `canda_relevant_exp_year` int(11) DEFAULT NULL,
  `canda_relevant_exp_month` int(11) DEFAULT NULL,
  `canda_message` text,
  `canda_linkedin_profile` text,
  `canda_github_profile` text,
  `canda_resume` varchar(255) DEFAULT NULL,
  `canda_status` tinyint(4) NOT NULL DEFAULT '0',
  `canda_created_date` datetime DEFAULT NULL,
  `canda_updated_date` datetime DEFAULT NULL,
  `canda_is_delete` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`canda_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*-------------------------- Uploaded on Pre-Live: 2018-09-22, 02.10 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-10-08, 1.30 PM     --------------------*/ 


ALTER TABLE `candidate_apply` ADD `canda_comments` TEXT NULL AFTER `canda_resume`;

-- 

ALTER TABLE `candidate_apply` ADD `canda_added` TINYINT NOT NULL DEFAULT '0' COMMENT '0 - Not added, 1 - Added' AFTER `canda_status`;

--

ALTER TABLE `candidate_apply` CHANGE `canda_status` `canda_status` TINYINT(4) NOT NULL DEFAULT '1' COMMENT '1 - Resume received - Website, 2 - Resume received, 3 - Interested, 4 - Not Interested, 5 - No answer, call latter, 6 - Not looking for change, 7 - Relocation Issue';

--

ALTER TABLE `candidate_apply` ADD `canda_current_ctc` DOUBLE NULL AFTER `canda_relevant_exp_month`, ADD `canda_expected_ctc` DOUBLE NULL AFTER `canda_current_ctc`;

--

DROP TABLE IF EXISTS `candidate_apply_archive`;

--

CREATE TABLE IF NOT EXISTS `candidate_apply_archive` (
  `canda_id` int(11) NOT NULL AUTO_INCREMENT,
  `canda_first_name` varchar(255) DEFAULT NULL,
  `canda_last_name` varchar(255) DEFAULT NULL,
  `canda_email` varchar(255) DEFAULT NULL,
  `canda_contact_number` varchar(15) DEFAULT NULL,
  `canda_apply_for` int(11) DEFAULT NULL,
  `canda_interview_date` date DEFAULT NULL,
  `canda_interview_time` time DEFAULT NULL,
  `canda_current_location` varchar(255) DEFAULT NULL,
  `canda_relevant_exp_year` int(11) DEFAULT NULL,
  `canda_relevant_exp_month` int(11) DEFAULT NULL,
  `canda_current_ctc` double DEFAULT NULL,
  `canda_expected_ctc` double DEFAULT NULL,
  `canda_message` text,
  `canda_linkedin_profile` text,
  `canda_github_profile` text,
  `canda_resume` varchar(255) DEFAULT NULL,
  `canda_comments` text,
  `canda_status` tinyint(4) NOT NULL DEFAULT '1' COMMENT '1 - Resume received - Website, 2 - Resume received, 3 - Interested, 4 - Not Interested, 5 - No answer, call latter, 6 - Not looking for change, 7 - Relocation Issue',
  `canda_added` tinyint(4) NOT NULL DEFAULT '0' COMMENT '0 - Not added, 1 - Added',
  `canda_created_date` datetime DEFAULT NULL,
  `canda_updated_date` datetime DEFAULT NULL,
  `canda_is_delete` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`canda_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--

ALTER TABLE `candidate_apply` ADD `canda_is_website` TINYINT NULL DEFAULT '1' COMMENT '0 - From Nims, 1 - From Website' AFTER `canda_added`;

--

ALTER TABLE `candidate_apply_archive` ADD `canda_is_website` TINYINT NULL DEFAULT '1' COMMENT '0 - From Nims, 1 - From Website' AFTER `canda_added` ;
--
CREATE OR REPLACE VIEW `leave_list`  AS  select `t1`.`leav_id` AS `leav_id`,`t1`.`leav_uacc_id` AS `leav_uacc_id`,`t1`.`leav_reason` AS `leav_reason`,`t1`.`leav_start_date` AS `leav_start_date`,`t1`.`leav_end_date` AS `leav_end_date`,`t1`.`leav_type` AS `leav_type`,`t1`.`leav_primary_type` AS `leav_primary_type`,`t1`.`leav_no_of_days` AS `leav_no_of_days`,`t1`.`leav_status` AS `leav_status`,`t1`.`leav_type_system` AS `leav_type_system`,`t1`.`leav_present_date` AS `leav_present_date`,`t1`.`leav_created_by` AS `leav_created_by`,`t1`.`leav_updated_by` AS `leav_updated_by`,`t1`.`leav_created_date` AS `leav_created_date`,`t1`.`leav_updated_date` AS `leav_updated_date`,`t1`.`leav_is_delete` AS `leav_is_delete`,`t2`.`uacc_id` AS `leav_apply_by_id`,concat_ws(' ',`t2`.`first_name`,`t2`.`last_name`) AS `full_name`,(case when (`t1`.`leav_primary_type` = 1) then 'sick leave' when (`t1`.`leav_primary_type` = 2) then 'paid leave' when (`t1`.`leav_primary_type` = 3) then 'probation leave' when (`t1`.`leav_primary_type` = 4) then 'less hours leave' when (`t1`.`leav_primary_type` = 5) then 'compensatory leave' else '' end) AS `leav_primary_type_name`,(case when (`t1`.`leav_type` = 1) then 'full day leave' when (`t1`.`leav_type` = 2) then 'half day leave' else '' end) AS `leav_day_type` from (`leave_master` `t1` join `user_accounts` `t2` on((`t1`.`leav_uacc_id` = `t2`.`uacc_id`))) where ((`t1`.`leav_is_delete` = 0) and (`t2`.`uacc_active` = 1)) ;

/*-------------------------- Uploaded on Pre-Live: 2018-10-27, 01.45 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-11-27, 1.30 PM     --------------------*/ 

ALTER TABLE `candidate` ADD `cand_gender` VARCHAR(6) NULL AFTER `cand_marital_status`;

ALTER TABLE `candidate_apply` ADD `canda_gender` VARCHAR(10) NULL AFTER `canda_contact_number`;

ALTER TABLE `candidate_apply` ADD `canda_notice_period` TINYINT NULL AFTER `canda_resume`;

/*-------------------------- Uploaded on Pre-Live: 2018-12-11, 03.34 PM --------------------*/
/*-------------------------- Uploaded on Live: 2018-12-27, 03.34 PM --------------------*/



ALTER TABLE `work_expierance_mstr` CHANGE `company` `company` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL, CHANGE `designation` `designation` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL, CHANGE `exp_period` `exp_period` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL, CHANGE `salary` `salary` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL, CHANGE `reason_for_leave` `reason_for_leave` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL;
/*-------------------------- Uploaded on Pre-Live: 2019-02-01, 12.10 PM --------------------*/
/*-------------------------- Uploaded on Live: 2019-02-14, 03.34 PM --------------------*/



ALTER TABLE `candidate` ADD `json_candidate_result` TEXT NULL AFTER `good_fit_position`;

--

CREATE TABLE IF NOT EXISTS `practical_task` (
  `pract_id` smallint(5) NOT NULL,
  `desg_id` int(11) DEFAULT NULL,
  `pract_name` varchar(100) DEFAULT NULL,
  `pract_desc` text,
  `pract_duration` varchar(30) DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
ALTER TABLE `practical_task`
  ADD PRIMARY KEY (`pract_id`);
  ALTER TABLE `practical_task`
  MODIFY `pract_id` smallint(5) NOT NULL AUTO_INCREMENT;
/*-------------------------- Uploaded on Pre-Live: 2019-07-24, 17.15 PM --------------------*/



ALTER TABLE `candidate_feedback` ADD `cfbk_need_practical` INT(1) NULL DEFAULT '0' AFTER `cfbk_is_technical`;

--

ALTER TABLE `candidate_feedback` ADD `cfbk_is_practical_task` INT(5) NULL AFTER `cfbk_is_practical_time`;

--

ALTER TABLE `candidate_feedback` ADD `cfbk_practical_complete_status` INT(11) NULL AFTER `cfbk_is_practical_task`, ADD `cfbk_practical_coding_std` INT(11) NULL AFTER `cfbk_practical_complete_status`, ADD `cfbk_practical_time_taken` VARCHAR(11) NULL AFTER `cfbk_practical_coding_std`, ADD `cfbk_practical_comment` TEXT NULL AFTER `cfbk_practical_time_taken`;

--

ALTER TABLE `candidate_feedback` ADD `cfbk_attitude` INT(11) NULL AFTER `cfbk_is_hr`, ADD `cfbk_team_lead_ability` INT(11) NULL AFTER `cfbk_attitude`, ADD `cfbk_hr_comment` TEXT NULL AFTER `cfbk_team_lead_ability`;
/*-------------------------- Uploaded on Pre-Live: 2019-07-30, 13.45 PM --------------------*/



CREATE OR REPLACE VIEW candidate_list as 
SELECT `t1`.`cand_id`,`t1`.`cand_first_name`,`t1`.`cand_middle_name`,`t1`.`cand_last_name`,`t1`.`cand_email`,`t1`.`cand_contact_no_1`,`t1`.`cand_contact_no_2`,`t1`.`start_or_end`, `t1`.`cand_applied_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`cand_user_name`,`t1`.`random_pwd`,`t4`.`uacc_id` as `cand_taken_by_id`,`t4`.`first_name` as `cand_taken_by_first_name`, `t4`.`last_name` as `cand_taken_by_last_name`, `t2`.`cfbk_candidate_id`, `t2`.`cfbk_is_written`, `t2`.`cfbk_is_technical`, `t2`.`cfbk_is_practical`, `t2`.`cfbk_is_hr`,`t1`.`cand_interview_date`,`t1`.`cand_created_date`, CONCAT_WS(".", t1.cand_exp_year, t1.cand_exp_month) AS `interview_time_experience`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month) - 12 )

  ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year), (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month))
END AS current_experience

FROM `candidate` `t1` JOIN `candidate_feedback` `t2` ON `t1`.`cand_id` = `t2`.`cfbk_candidate_id` JOIN `user_career` `t3` ON `t1`.`cand_applied_for` = `t3`.`car_id` JOIN `user_accounts` `t4` ON `t1`.`cand_taken_by` = `t4`.`uacc_id` WHERE `t1`.`cand_is_delete` = 0 AND `t3`.`is_delete` = 0 AND `t4`.`uacc_active` = 1 ORDER BY `t1`.`cand_created_date` DESC
/*-------------------------- Uploaded on Pre-Live: 2019-08-14, 16.20 PM --------------------*/



ALTER TABLE `salary_performance_allowance` ADD `spal_reason` TEXT NULL AFTER `spal_increment_amount`;

--

CREATE TABLE IF NOT EXISTS `email_type` (
  `email_type_id` int(11) NOT NULL,
  `email_type_title` varchar(255) DEFAULT NULL,
  `email_type_key` varchar(255) DEFAULT NULL,
  `allow_multiple_templates` tinyint(1) DEFAULT '0',
  `email_type_is_active` tinyint(11) NOT NULL DEFAULT '1',
  `email_type_created_date` datetime DEFAULT NULL,
  `email_type_updated_date` timestamp NULL DEFAULT NULL,
  `email_type_created_by` int(11) DEFAULT NULL,
  `email_type_updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
ALTER TABLE `email_type`
  ADD PRIMARY KEY (`email_type_id`);
  ALTER TABLE `email_type`
  MODIFY `email_type_id` int(11) NOT NULL AUTO_INCREMENT;

--

INSERT INTO `email_type` (`email_type_id`, `email_type_title`, `email_type_key`, `allow_multiple_templates`, `email_type_is_active`, `email_type_created_date`, `email_type_updated_date`, `email_type_created_by`, `email_type_updated_by`) VALUES
(1, 'leave application request', 'leave_application_request', 0, 1, '2019-08-21 10:32:36', '2019-10-09 15:28:46', 171, 171),
(2, 'leave application approve', 'leave_application_approve', 0, 1, '2019-08-21 10:32:44', '2019-10-09 15:27:52', 171, 171),
(3, 'leave application reject', 'leave_application_reject', 0, 1, '2019-08-21 10:32:51', '2019-10-09 15:28:11', 171, 171),
(4, 'forgot password', 'forgot_password', 0, 1, '2019-08-21 10:32:59', '2019-10-09 15:25:52', 171, 171),
(5, 'account activation', 'account_activation', 0, 1, '2019-08-21 10:33:06', '2019-10-09 15:25:25', 171, 171),
(6, 'candidate email', 'candidate_email', 1, 1, '2019-08-22 18:53:09', '2019-10-09 15:13:01', 171, 171);

--

CREATE TABLE IF NOT EXISTS `candidate_email_send` (
  `can_email_send_id` int(11) NOT NULL,
  `email_temp_id` int(11) DEFAULT NULL,
  `email_can_id` int(11) DEFAULT NULL,
  `email_send_status` int(1) DEFAULT '0',
  `created_date` timestamp NULL DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
ALTER TABLE `candidate_email_send`
  ADD PRIMARY KEY (`can_email_send_id`);
  ALTER TABLE `candidate_email_send`
  MODIFY `can_email_send_id` int(11) NOT NULL AUTO_INCREMENT;
/*-------------------------- Uploaded on Pre-Live: 2019-08-20, 11.23 AM --------------------*/



ALTER TABLE `preferences` ADD `average_month_hours` TIME NULL AFTER `forgot_card_requests`, ADD `average_day_hours` TIME NULL AFTER `average_month_hours`, ADD `average_halfday_hours` TIME NULL AFTER `average_day_hours`;
--

ALTER TABLE `user_accounts` ADD `is_verify_profile` INT(11) NULL DEFAULT '0' AFTER `is_admin`;
/*-------------------------- Uploaded on Pre-Live: 2019-09-02, 12.50 PM --------------------*/



ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_election_card` VARCHAR(255) NULL AFTER `uacc_ext_uan_number`, ADD `uacc_ext_father_name` VARCHAR(255) NULL AFTER `uacc_ext_election_card`, ADD `uacc_ext_father_contact_no` VARCHAR(20) NULL AFTER `uacc_ext_father_name`, ADD `uacc_ext_mother_name` VARCHAR(255) NULL AFTER `uacc_ext_father_contact_no`, ADD `uacc_ext_mother_contact_no` VARCHAR(20) NULL AFTER `uacc_ext_mother_name`, ADD `uacc_ext_spouse_name` VARCHAR(255) NULL AFTER `uacc_ext_mother_contact_no`, ADD `uacc_ext_spouse_dob` DATE NULL AFTER `uacc_ext_spouse_name`;

--

CREATE OR REPLACE VIEW candidate_apply_list as 
SELECT `t1`.`canda_id`,`t1`.`canda_first_name`,`t1`.`canda_last_name`,`t1`.`canda_email`,`t1`.`canda_contact_number`, `t1`.`canda_apply_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`canda_interview_date`,`t1`.`canda_interview_time`,`t1`.`canda_current_location`,`t1`.`canda_created_date`,`t1`.`canda_status`,`t1`.`canda_added`,`t1`.`canda_is_website`,`t1`.`canda_is_delete`, `t1`.`canda_current_ctc`, `t1`.`canda_expected_ctc`, `t1`.`canda_relevant_exp_year`,`t1`.`canda_relevant_exp_month`, CONCAT_WS(".", t1.canda_relevant_exp_year, t1.canda_relevant_exp_month) AS `interview_time_experience`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.canda_created_date, now()) + t1.canda_relevant_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month) - 12 )

    ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.canda_interview_date, now()) + t1.canda_relevant_exp_year), (TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month))
END AS current_experience

FROM `candidate_apply` `t1` JOIN `user_career` `t3` ON `t1`.`canda_apply_for` = `t3`.`car_id`  WHERE   `t1`.`canda_is_delete` = 0  ORDER BY `t1`.`canda_created_date` DESC

--

CREATE TABLE IF NOT EXISTS `candidate_web_email_send` (
  `can_web_email_send_id` int(11) NOT NULL,
  `email_temp_id` int(11) DEFAULT NULL,
  `email_can_id` int(11) DEFAULT NULL,
  `email_send_status` int(1) DEFAULT '0',
  `created_date` timestamp NULL DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
ALTER TABLE `candidate_web_email_send`
  ADD PRIMARY KEY (`can_web_email_send_id`);
ALTER TABLE `candidate_web_email_send`
  MODIFY `can_web_email_send_id` int(11) NOT NULL AUTO_INCREMENT;
/*-------------------------- Uploaded on Pre-Live: 2019-09-06, 16.25 PM --------------------*/ 


UPDATE `user_accounts` SET `is_verify_profile` = 1  

--

UPDATE `preferences` SET `average_month_hours` = '08:45:00',  `average_day_hours` = '07:00:00', `average_halfday_hours` = '04:30:00';
/*-------------------------- Uploaded on Pre-Live: 2019-10-08, 16.30 PM --------------------*/

--

ALTER TABLE `salary_performance_appraisal` ADD `is_edit` TINYINT(1) NULL DEFAULT '0' AFTER `spap_next_increment_date`;

--


CREATE TABLE IF NOT EXISTS `salary_credited` (
  `credited_id` int(11) NOT NULL,
  `month` varchar(255) DEFAULT NULL,
  `year` varchar(255) DEFAULT NULL,
  `credited_applicable_date` varchar(255) DEFAULT NULL,
  `is_credited` tinyint(1) DEFAULT NULL,
  `created_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
ALTER TABLE `salary_credited`
  ADD PRIMARY KEY (`credited_id`);
ALTER TABLE `salary_credited`
  MODIFY `credited_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--

INSERT INTO `salary_credited` (`credited_id`, `month`, `year`, `credited_applicable_date`, `is_credited`, `created_date`) VALUES
(1, '09', '2019', '2019-09-01 00:00:00', 1, '2019-10-17 15:14:58');
/*-------------------------- Uploaded on Pre-Live: 2019-10-17, 14.54 PM --------------------*/  
/*-------------------------- Uploaded on Live: 2019-10-24, 03.34 PM --------------------*/



--

ALTER TABLE `work_expierance_mstr`  ADD `company_contact_details` VARCHAR(255) NULL  AFTER `reason_for_leave`,  ADD `hr_email_id` VARCHAR(255) NULL  AFTER `company_contact_details`,  ADD `reporting_manager_name_id` VARCHAR(255) NULL  AFTER `hr_email_id`;

--

ALTER TABLE `user_accounts_extrainfo`  ADD `uacc_ext_user_exp_year` INT(11) NULL DEFAULT '0'  AFTER `uacc_ext_join_status`,  ADD `uacc_ext_user_exp_month` INT(11) NULL DEFAULT '0'  AFTER `uacc_ext_user_exp_year`;

--

CREATE OR REPLACE VIEW user_account_view as 
SELECT `t1`.`uacc_id`,`t1`.`emp_id`,`t1`.`uacc_email`,`t1`.`first_name`,`t1`.`last_name`,`t2`.`uacc_ext_id`,`t2`.`uacc_id` as `user_ex_uacc_id`, `t2`.`uacc_ext_user_exp_year`,`t2`.`uacc_ext_user_exp_month`,`t2`.`uacc_ext_join_date`, CONCAT_WS(".", t2.uacc_ext_user_exp_year, t2.uacc_ext_user_exp_month) AS `joining_time_experience`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t2.uacc_ext_join_date, now() ) % 12 +  t2.uacc_ext_user_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t2.uacc_ext_join_date, now()) + t2.uacc_ext_user_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t2.uacc_ext_join_date, now() ) % 12 +  t2.uacc_ext_user_exp_month) - 12 )

  ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t2.uacc_ext_join_date, now()) + t2.uacc_ext_user_exp_year), (TIMESTAMPDIFF( MONTH, t2.uacc_ext_join_date, now() ) % 12 +  t2.uacc_ext_user_exp_month))
END AS current_experience

FROM `user_accounts` `t1` JOIN `user_accounts_extrainfo` `t2` ON `t1`.`uacc_id` = `t2`.`uacc_id`  ORDER BY `t1`.`uacc_id` DESC

/*-------------------------- Uploaded on Pre-Live: 2019-12-06, 18.06 PM --------------------*/ 

--

ALTER TABLE `candidate`  ADD `offer_letter_date` DATE NULL  AFTER `good_fit_position`,  ADD `document_needed` INT(11) NULL  AFTER `offer_letter_date`,  ADD `document_submitted_date` DATE NULL  AFTER `document_needed`,  ADD `type_of_document` TEXT NULL  AFTER `document_submitted_date`;

--

ALTER TABLE `user_accounts_extrainfo`  ADD `offer_letter_date` DATE NULL  AFTER `uacc_ext_spouse_dob`,  ADD `document_needed` INT(11) NULL  AFTER `offer_letter_date`,  ADD `document_submitted_date` DATE NULL  AFTER `document_needed`,  ADD `type_of_document` TEXT NULL  AFTER `document_submitted_date`;

--

CREATE OR REPLACE VIEW candidate_apply_list as 
SELECT `t1`.`canda_id`,`t1`.`canda_first_name`,`t1`.`canda_last_name`,`t1`.`canda_email`,`t1`.`canda_contact_number`, `t1`.`canda_apply_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`canda_interview_date`,`t1`.`canda_interview_time`, `t1`.`canda_notice_period`,`t1`.`canda_current_location`,`t1`.`canda_created_date`,`t1`.`canda_status`,`t1`.`canda_added`,`t1`.`canda_is_website`,`t1`.`canda_is_delete`, `t1`.`canda_current_ctc`, `t1`.`canda_expected_ctc`, `t1`.`canda_relevant_exp_year`,`t1`.`canda_relevant_exp_month`,  `t1`.`canda_gender`, `t1`.`canda_linkedin_profile`, `t1`.`canda_github_profile`, `t1`.`canda_comments`, `t1`.`canda_message`, CONCAT_WS(".", t1.canda_relevant_exp_year, t1.canda_relevant_exp_month) AS `interview_time_experience`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.canda_created_date, now()) + t1.canda_relevant_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month) - 12 )

    ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.canda_created_date, now()) + t1.canda_relevant_exp_year), (TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month))
END AS current_experience

FROM `candidate_apply` `t1` JOIN `user_career` `t3` ON `t1`.`canda_apply_for` = `t3`.`car_id`  WHERE   `t1`.`canda_is_delete` = 0  ORDER BY `t1`.`canda_created_date` DESC

--

CREATE OR REPLACE VIEW candidate_list as 
SELECT `t1`.`cand_id`,`t1`.`cand_first_name`,`t1`.`cand_middle_name`,`t1`.`cand_last_name`,`t1`.`cand_email`,`t1`.`cand_contact_no_1`,`t1`.`cand_contact_no_2`,`t1`.`start_or_end`, `t1`.`cand_applied_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`cand_user_name`,`t1`.`random_pwd`,`t4`.`uacc_id` as `cand_taken_by_id`,`t4`.`first_name` as `cand_taken_by_first_name`, `t4`.`last_name` as `cand_taken_by_last_name`, `t2`.`cfbk_candidate_id`, `t2`.`cfbk_is_written`, `t2`.`cfbk_is_technical`, `t2`.`cfbk_is_practical`, `t2`.`cfbk_is_hr`,`t1`.`cand_interview_date`,`t1`.`cand_created_date`, CONCAT_WS(".", t1.cand_exp_year, t1.cand_exp_month) AS `interview_time_experience`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month) - 12 )

  ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year), (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month))
END AS current_experience

FROM `candidate` `t1` JOIN `candidate_feedback` `t2` ON `t1`.`cand_id` = `t2`.`cfbk_candidate_id` JOIN `user_career` `t3` ON `t1`.`cand_applied_for` = `t3`.`car_id` JOIN `user_accounts` `t4` ON `t1`.`cand_taken_by` = `t4`.`uacc_id` WHERE `t1`.`cand_is_delete` = 0 AND `t3`.`is_delete` = 0 AND `t4`.`uacc_active` = 1 ORDER BY `t1`.`cand_created_date` DESC

/*-------------------------- Uploaded on Pre-Live: 2019-12-06, 18.06 PM --------------------*/


ALTER TABLE `education_qualification_mstr` CHANGE `cand_id` `cand_id` INT(11) NULL DEFAULT NULL, CHANGE `uacc_id` `uacc_id` INT(11) NULL DEFAULT NULL, CHANGE `qualification` `qualification` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, CHANGE `university` `university` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, CHANGE `passing_year` `passing_year` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL, CHANGE `percentage` `percentage` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL;

--

ALTER TABLE `work_expierance_mstr` CHANGE `cand_id` `cand_id` INT(11) NULL DEFAULT NULL;

--

ALTER TABLE `preferences` ADD `seminar_link_status` TINYINT(4) NOT NULL DEFAULT '0' AFTER `goal_setting_status`;
/*-------------------------- Uploaded on Pre-Live: 2020-01-03, 18.06 PM --------------------*/
/*-------------------------- Uploaded on Live: 2020-01-03, 07.55 PM --------------------*/


--
ALTER TABLE `user_accounts_extrainfo` ADD `emp_leaving_date` DATE NULL AFTER `uacc_ext_resignation_date`;
/*-------------------------- Uploaded on Pre-Live: 2020-03-05, 18.06 PM --------------------*/
/*-------------------------- Uploaded on Live: 2020-03-09, 12.15 PM --------------------*/


--
ALTER TABLE `salary_master` ADD `salm_sick_availed_month` VARCHAR(255) NULL DEFAULT '0' AFTER `salm_sick_availed`, ADD `salm_sick_opening_bal` VARCHAR(255) NULL DEFAULT '0' AFTER `salm_sick_availed_month`;
/*-------------------------- Uploaded on Pre-Live: 2020-05-09, 10.30 AM --------------------*/


--
CREATE TABLE `passwords` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `user_name` varchar(255) NOT NULL,
    `password` varchar(255) NOT NULL,
    `url` text NOT NULL,
    `description` text DEFAULT NULL,
    `uacc_id` int(11) DEFAULT NULL COMMENT 'user id of password creation user',
    `is_group_id` int(11) DEFAULT NULL COMMENT 'group id when create new password by group',
    `is_group_permission` tinyint(4) DEFAULT NULL COMMENT '2- view, 3-edit',
    `favourite` tinyint(4) NOT NULL DEFAULT 0,
    `created_by` int(11) NOT NULL,
    `updated_by` int(11) NOT NULL,
    `created_date` datetime NOT NULL,
    `updated_date` datetime NOT NULL,
    `is_delete` tinyint(4) DEFAULT 0,
    PRIMARY KEY (`id`)
  ) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
CREATE TABLE `password_archives` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `password_id` int(11) NOT NULL,
    `uacc_id` int(11) NOT NULL,
    `is_group_id` int(11) DEFAULT NULL COMMENT ' group id when create new password by group ',
    `previous_name` varchar(255) DEFAULT NULL,
    `previous_user_name` varchar(255) DEFAULT NULL,
    `previous_password` varchar(255) DEFAULT NULL,
    `previous_url` text DEFAULT NULL,
    `previous_description` text DEFAULT NULL,
    `previous_group_permission` tinyint(4) DEFAULT NULL COMMENT '2- view, 3-edit ',
    `new_name` varchar(255) DEFAULT NULL,
    `new_user_name` varchar(255) DEFAULT NULL,
    `new_password` varchar(255) DEFAULT NULL,
    `new_url` text DEFAULT NULL,
    `new_description` text DEFAULT NULL,
    `new_group_permission` tinyint(4) DEFAULT NULL COMMENT '2- view, 3-edit ',
    `status` tinyint(4) NOT NULL COMMENT '1-Create, 2-Edit, 3-Delete, 4-Share',
    `created_by` int(11) NOT NULL,
    `updated_by` int(11) NOT NULL,
    `share_with` int(11) DEFAULT NULL COMMENT 'user id that share password with this user',
    `share_permission` tinyint(4) DEFAULT NULL COMMENT '1- view, 2- edit',
    `created_date` datetime DEFAULT NULL,
    `updated_date` datetime DEFAULT NULL,
    `is_delete` tinyint(4) DEFAULT 0,
    PRIMARY KEY (`id`)
  ) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
CREATE TABLE `password_favourites` (
    `favo_id` int(11) NOT NULL AUTO_INCREMENT,
    `fav_password_creation_id` int(11) DEFAULT NULL,
    `fav_password_group_id` int(11) DEFAULT NULL,
    `fav_uacc_id` int(11) DEFAULT NULL,
    `fav_status` tinyint(4) NOT NULL DEFAULT 2,
    `created_by` int(11) DEFAULT NULL,
    `updated_by` int(11) DEFAULT NULL,
    `created_date` datetime DEFAULT NULL,
    `updated_date` datetime DEFAULT NULL,
    `is_delete` tinyint(4) DEFAULT 0,
    PRIMARY KEY (`favo_id`)
  ) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
CREATE TABLE `password_group` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `description` text DEFAULT NULL,
    `uacc_id` int(11) DEFAULT NULL,
    `created_by` int(11) NOT NULL,
    `updated_by` int(11) NOT NULL,
    `created_date` datetime NOT NULL,
    `updated_date` datetime NOT NULL,
    `is_delete` tinyint(4) DEFAULT 0,
    PRIMARY KEY (`id`)
  ) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
CREATE TABLE `password_group_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `password_group_id` int(11) NOT NULL,
  `uacc_id` int(11) NOT NULL,
  `user_role` tinyint(1) DEFAULT 0 COMMENT '1-owner, 0-group member',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
CREATE TABLE `password_send_emails` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `password_id` int(11) DEFAULT NULL,
  `email_temp_id` int(11) DEFAULT NULL,
  `is_group_id` int(11) DEFAULT NULL COMMENT 'for group create-edit',
  `from_uacc_id` int(11) DEFAULT NULL,
  `to_uacc_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
CREATE TABLE `password_shares` (
  `share_id` int(11) NOT NULL AUTO_INCREMENT,
  `password_creation_id` int(11) NOT NULL,
  `password_group_id` int(11) DEFAULT NULL,
  `to_uacc_id` int(11) DEFAULT NULL,
  `from_uacc_id` int(11) DEFAULT NULL,
  `password_permission` tinyint(4) DEFAULT NULL COMMENT '1- owner, 2- view, 3-edit',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`share_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `allow_to_show_snoflakes` BOOLEAN NOT NULL DEFAULT TRUE AFTER `type_of_document`;
/*-------------------------- Uploaded on Pre-Live: 2020-06-19, 06.15 PM --------------------*/


--
ALTER TABLE `leave_master` CHANGE `leav_primary_type` `leav_primary_type` INT(11) NULL DEFAULT NULL COMMENT '1-sick_leave,2-paid_leave,3-probation_leave,4-system_leave,5-comp_leave,6-lwp_leave';
--

---
only add this line, path: `leave_list` -> structure -> edit view
--
when `t1`.`leav_primary_type` = 6 then 'LWP Leave'
--

--- No need to add this query ---------------
select `t1`.`leav_id` AS `leav_id`,`t1`.`leav_uacc_id` AS `leav_uacc_id`,`t1`.`leav_reason` AS `leav_reason`,`t1`.`leav_start_date` AS `leav_start_date`,`t1`.`leav_end_date` AS `leav_end_date`,`t1`.`leav_type` AS `leav_type`,`t1`.`leav_primary_type` AS `leav_primary_type`,`t1`.`leav_no_of_days` AS `leav_no_of_days`,`t1`.`leav_status` AS `leav_status`,`t1`.`leav_type_system` AS `leav_type_system`,`t1`.`leav_present_date` AS `leav_present_date`,`t1`.`leav_created_by` AS `leav_created_by`,`t1`.`leav_updated_by` AS `leav_updated_by`,`t1`.`leav_created_date` AS `leav_created_date`,`t1`.`leav_updated_date` AS `leav_updated_date`,`t1`.`leav_is_delete` AS `leav_is_delete`,`t2`.`uacc_id` AS `leav_apply_by_id`,concat_ws(' ',`t2`.`first_name`,`t2`.`last_name`) AS `full_name`,case when `t1`.`leav_primary_type` = 1 then 'Sick Leave' when `t1`.`leav_primary_type` = 2 then 'Paid Leave' when `t1`.`leav_primary_type` = 3 then 'Probation Leave' when `t1`.`leav_primary_type` = 6 then 'LWP Leave' else '' end AS `leav_primary_type_name`,case when `t1`.`leav_type` = 1 then 'full day leave' when `t1`.`leav_type` = 2 then 'half day leave' else '' end AS `leav_day_type` from (`innvon5_innvonix_prelive`.`leave_master` `t1` join `innvon5_innvonix_prelive`.`user_accounts` `t2` on(`t1`.`leav_uacc_id` = `t2`.`uacc_id`)) where `t1`.`leav_is_delete` = 0 and `t2`.`uacc_active` = 1 and `t1`.`leav_primary_type` <> 4
--------------

--
ALTER TABLE `preferences` ADD `performance_year_limit` INT(11) NULL DEFAULT '2' AFTER `quarter_year_limit`;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `emp_leaving_reason` VARCHAR(255) NULL AFTER `emp_leaving_date`;
/*-------------------------- Uploaded on Pre-Live: 2020-06-19, 06.47 PM --------------------*/
-------------------------- Uploaded on Live: 2020-06-19, 09.00 PM  ----------------------------------



--
ALTER TABLE `candidate`  ADD `doc_return_after` TINYINT(1) NULL COMMENT '0-On Probation Completion, 1-Any Date '  AFTER `type_of_document`,  ADD `doc_return_date` DATE NULL  AFTER `doc_return_after`;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `doc_return_after` TINYINT(1) NULL COMMENT '0-On Probation Completion, 1-Any Date' AFTER `type_of_document`, ADD `doc_return_date` DATE NULL AFTER `doc_return_after`;
--

--
ALTER TABLE `salary_performance_appraisal` ADD `spap_description` TEXT NULL AFTER `spap_next_increment_date`;
--

--
ALTER TABLE `preferences` ADD `any_ip_allowed_access` TINYINT(1) NULL DEFAULT '0' AFTER `seminar_link_status`;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `allow_to_access_from_any_ip` TINYINT(1) NOT NULL DEFAULT '0' AFTER `allow_to_show_snoflakes`;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_next_increment_date` DATE NULL AFTER `uacc_ext_next_increment`;
--
/*-------------------------- Uploaded on Pre-Live: 2020-07-17, 02.30 PM --------------------*/
---------------------------- Uploaded on Live: 2020-07-17, 04.22 PM  ----------------------------------


CREATE TABLE `password_archive_shares` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `archive_id` int(11) NOT NULL,
  `to_group_id` int(11) DEFAULT NULL,
  `to_uacc_id` int(11) DEFAULT NULL,
  `from_uacc_id` int(11) NOT NULL,
  `password_permission` tinyint(1) NOT NULL COMMENT '1-owner,2-view,3-edit',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*-------------------------- Uploaded on Pre-Live: 2020-08-28, 11.40 AM --------------------*/
---------------------------- Uploaded on Live: 2020-09-09, 12.00 PM  ----------------------------------



	--
	ALTER TABLE `user_accounts_extrainfo` ADD `committed_doc_return_date` DATE NULL AFTER `doc_return_after`;
	--

	--
	ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_offered_salary` VARCHAR(255) NULL AFTER `uacc_ext_spouse_dob`;
	--

	--
	ALTER TABLE `user_accounts_extrainfo` ADD `offer_note` TEXT NULL AFTER `doc_return_date`;
	--

	--
	ALTER TABLE `user_groups` ADD `ugrp_default` TINYINT(1) NOT NULL DEFAULT '0' AFTER `ugrp_admin`;
	--

	--
	ALTER TABLE `candidate` ADD `offered_salary` VARCHAR(255) NULL AFTER `good_fit_position`;
	--

	--
	ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_probation_date` DATE NULL AFTER `uacc_ext_confirmation_date`;
	--

	--
	ALTER TABLE `user_accounts_extrainfo` ADD `final_good_bye` TINYINT(1) NULL AFTER `allow_to_access_from_any_ip`;
	--

	--
	ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_resig_approve_notice_last_date` DATE NULL AFTER `final_good_bye`;
	--

	--
	ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_adhaar_card_name` VARCHAR(255) NULL AFTER `uacc_ext_passport`, ADD `uacc_ext_pan_name` VARCHAR(255) NULL AFTER `uacc_ext_adhaar_card_name`, ADD `uacc_ext_driving_licence_name` VARCHAR(255) NULL AFTER `uacc_ext_pan_name`, ADD `uacc_ext_passport_name` VARCHAR(255) NULL AFTER `uacc_ext_driving_licence_name`, ADD `uacc_ext_election_card_name` VARCHAR(255) NULL AFTER `uacc_ext_passport_name`;
	--

	--
	ALTER TABLE `leave_master` CHANGE `leav_primary_type` `leav_primary_type` INT(11) NULL DEFAULT NULL COMMENT '1-sick_leave,2-paid_leave,3-probation_leave,4-system_leave,5-comp_leave,6-lwp_leave,7-notice_leave';
	--

--
CREATE TABLE `resignation_master` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uacc_id` int(11) DEFAULT NULL,
  `uacc_ext_resig_status` tinyint(1) DEFAULT NULL COMMENT '1-Approved,2-Reject,3-Applied,4-Withdrawal,5-Left Without Notice',
  `resign_ext_resignation_date` date DEFAULT NULL,
  `uacc_ext_resig_sys_notice_last_date` date DEFAULT NULL,
  `uacc_ext_resign_approver_uacc_id` int(11) DEFAULT NULL COMMENT 'Resignation Approve-Reject id',
  `uacc_ext_resig_approved_date` date DEFAULT NULL,
  `uacc_ext_resig_approve_notice_last_date` date DEFAULT NULL,
  `uacc_ext_resign_reason` int(11) DEFAULT NULL,
  `uacc_ext_resign_comment` text DEFAULT NULL,
  `uacc_ext_withdraw_date` date DEFAULT NULL,
  `uacc_ext_withdraw_comment` text DEFAULT NULL,
  `uacc_ext_approve_reject_comment` text DEFAULT NULL,
  `stop_coming_date` date DEFAULT NULL,
  `uacc_ext_without_notice_comment` text DEFAULT NULL,
  `add_all_pass` tinyint(1) DEFAULT NULL,
  `add_all_pass_date` date DEFAULT NULL,
  `add_all_pass_message` text DEFAULT NULL,
  `remove_server_access` tinyint(1) DEFAULT NULL,
  `remove_server_access_date` date DEFAULT NULL,
  `remove_server_access_message` text DEFAULT NULL,
  `committed_in_git` tinyint(1) DEFAULT NULL,
  `committed_in_git_date` date DEFAULT NULL,
  `committed_in_git_message` text DEFAULT NULL,
  `punch_card_return` tinyint(1) DEFAULT NULL,
  `punch_card_return_date` date DEFAULT NULL,
  `punch_card_return_message` text DEFAULT NULL,
  `all_hardware_return` tinyint(1) DEFAULT NULL,
  `all_hardware_return_date` date DEFAULT NULL,
  `all_hardware_return_message` text DEFAULT NULL,
  `leave_taken` tinyint(1) DEFAULT NULL,
  `final_leave_no_days` float DEFAULT NULL,
  `extended_notice_period_date` date DEFAULT NULL,
  `notice_period_served` tinyint(1) DEFAULT NULL,
  `uacc_ext_last_date` date DEFAULT NULL,
  `document_provided` tinyint(1) DEFAULT NULL,
  `document_list` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
CREATE OR REPLACE VIEW candidate_list as 
SELECT `t1`.`cand_id`,`t1`.`cand_first_name`,`t1`.`cand_middle_name`,`t1`.`cand_last_name`,`t1`.`cand_email`,`t1`.`cand_contact_no_1`,`t1`.`cand_contact_no_2`,`t1`.`start_or_end`, `t1`.`cand_applied_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`cand_user_name`,`t1`.`random_pwd`,`t4`.`uacc_id` as `cand_taken_by_id`,`t4`.`first_name` as `cand_taken_by_first_name`, `t4`.`last_name` as `cand_taken_by_last_name`, `t2`.`cfbk_candidate_id`, `t2`.`cfbk_is_written`, `t2`.`cfbk_is_technical`, `t2`.`cfbk_is_practical`, `t2`.`cfbk_is_hr`,`t1`.`cand_interview_date`,`t1`.`cand_created_date`, CONCAT_WS(".", t1.cand_exp_year, t1.cand_exp_month) AS `interview_time_experience`, `t5`.`uacc_cand_id` AS `candidate_as_employee`, `t6`.`uacc_ext_join_date`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month) - 12 )

  ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year), (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month))
END AS current_experience

FROM `candidate` `t1` 
JOIN `candidate_feedback` `t2` ON `t1`.`cand_id` = `t2`.`cfbk_candidate_id` 
JOIN `user_career` `t3` ON `t1`.`cand_applied_for` = `t3`.`car_id` 
JOIN `user_accounts` `t4` ON `t1`.`cand_taken_by` = `t4`.`uacc_id`
LEFT JOIN `user_accounts` `t5` ON `t1`.`cand_id` = `t5`.`uacc_cand_id`
LEFT JOIN `user_accounts_extrainfo` `t6` ON `t5`.`uacc_id` = `t6`.`uacc_id`
WHERE `t1`.`cand_is_delete` = 0 
ORDER BY `t1`.`cand_created_date` DESC
--
-------------------------- Uploaded on Pre-Live: 2020-10-26, 05.50 PM --------------------
-------------------------- Uploaded on Live: 2020-10-26, 06.45 PM --------------------



--
ALTER TABLE `preferences` ADD `notice_period` TINYINT(4) NOT NULL DEFAULT '2' AFTER `goal_setting_status`;
--
-------------------------- Uploaded on Pre-Live: 2020-11-04, 05.20 PM --------------------
-------------------------- Uploaded on Live: 2020-11-04, 06.30 PM --------------------


--
ALTER TABLE `candidate` ADD `cand_resume` VARCHAR(255) NULL AFTER `cand_applied_for`;
--

--
CREATE OR REPLACE VIEW candidate_list as 
SELECT `t1`.`cand_id`,`t1`.`cand_first_name`,`t1`.`cand_middle_name`,`t1`.`cand_last_name`,`t1`.`cand_email`,`t1`.`cand_contact_no_1`,`t1`.`cand_contact_no_2`,`t1`.`start_or_end`, `t1`.`cand_resume`, `t1`.`cand_aws_folder`, `t1`.`cand_result`, `t1`.`cand_applied_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`cand_user_name`,`t1`.`random_pwd`,`t4`.`uacc_id` as `cand_taken_by_id`,`t4`.`first_name` as `cand_taken_by_first_name`, `t4`.`last_name` as `cand_taken_by_last_name`, `t2`.`cfbk_candidate_id`, `t2`.`cfbk_is_written`, `t2`.`cfbk_is_technical`, `t2`.`cfbk_is_practical`, `t2`.`cfbk_is_hr`,`t1`.`cand_interview_date`,`t1`.`cand_created_date`, CONCAT_WS(".", t1.cand_exp_year, t1.cand_exp_month) AS `interview_time_experience`, `t5`.`uacc_cand_id` AS `candidate_as_employee`, `t6`.`uacc_ext_join_date`, `t7`.`is_attempt`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month) - 12 )

  ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year), (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month))
END AS current_experience

FROM `candidate` `t1` 
JOIN `candidate_feedback` `t2` ON `t1`.`cand_id` = `t2`.`cfbk_candidate_id` 
JOIN `user_career` `t3` ON `t1`.`cand_applied_for` = `t3`.`car_id` 
JOIN `user_accounts` `t4` ON `t1`.`cand_taken_by` = `t4`.`uacc_id`
LEFT JOIN `user_accounts` `t5` ON `t1`.`cand_id` = `t5`.`uacc_cand_id`
LEFT JOIN `user_accounts_extrainfo` `t6` ON `t5`.`uacc_id` = `t6`.`uacc_id`
JOIN `invite_master` `t7` ON `t1`.`cand_id` = `t7`.`cand_id`
WHERE `t1`.`cand_is_delete` = 0 
ORDER BY `t1`.`cand_created_date` DESC
--

--
CREATE OR REPLACE VIEW candidate_apply_list as 
SELECT `t1`.`canda_id`,`t1`.`canda_first_name`,`t1`.`canda_last_name`,`t1`.`canda_email`,`t1`.`canda_contact_number`, `t1`.`canda_apply_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`canda_interview_date`,`t1`.`canda_interview_time`, `t1`.`canda_notice_period`,`t1`.`canda_current_location`, `t1`.`canda_resume`, `t1`.`canda_aws_folder`, `t1`.`canda_created_date`,`t1`.`canda_status`,`t1`.`canda_added`,`t1`.`canda_is_website`,`t1`.`canda_is_delete`, `t1`.`canda_current_ctc`, `t1`.`canda_expected_ctc`, `t1`.`canda_relevant_exp_year`,`t1`.`canda_relevant_exp_month`,  `t1`.`canda_gender`, `t1`.`canda_linkedin_profile`, `t1`.`canda_github_profile`, `t1`.`canda_comments`, `t1`.`canda_message`, CONCAT_WS(".", t1.canda_relevant_exp_year, t1.canda_relevant_exp_month) AS `interview_time_experience`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.canda_created_date, now()) + t1.canda_relevant_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month) - 12 )

    ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.canda_created_date, now()) + t1.canda_relevant_exp_year), (TIMESTAMPDIFF( MONTH, t1.canda_created_date, now() ) % 12 +  t1.canda_relevant_exp_month))
END AS current_experience

FROM `candidate_apply` `t1` JOIN `user_career` `t3` ON `t1`.`canda_apply_for` = `t3`.`car_id`  WHERE   `t1`.`canda_is_delete` = 0  ORDER BY `t1`.`canda_created_date` DESC
--

--
ALTER TABLE `candidate` ADD `practical_taken_by` INT(11) NULL DEFAULT NULL COMMENT 'practical taken by' AFTER `cand_taken_by`;
--

--
ALTER TABLE `candidate` ADD `cand_result` VARCHAR(255) NULL COMMENT 'pdf result path' AFTER `cand_resume`;
--

--
ALTER TABLE `candidate_apply` ADD `canda_aws_folder` VARCHAR(255) NULL COMMENT 's3 bucket folder name' AFTER `canda_resume`;
--

--
ALTER TABLE `candidate` ADD `cand_aws_folder` VARCHAR(255) NULL COMMENT 's3 bucket folder name' AFTER `cand_resume`;
--

-------------------------- Uploaded on Pre-Live: 2020-11-26, 11.25 AM --------------------
-------------------------- Uploaded on Live: 2020-11-26, 07.45 PM  ----------------------------------


--
ALTER TABLE `preferences` ADD `access_key` VARCHAR(255) NULL COMMENT 'AWS access key' AFTER `SMTP_password`, ADD `secret_key` VARCHAR(255) NULL COMMENT 'AWS secret key' AFTER `access_key`, ADD `bucket_name` VARCHAR(255) NULL COMMENT 'AWS bucket name' AFTER `secret_key`, ADD `region` VARCHAR(255) NULL COMMENT 'AWS region' AFTER `bucket_name`;
--
-------------------------- Uploaded on Pre-Live: 2020-11-28, 07.10 PM --------------------
-------------------------- Uploaded on Live: 2020-11-28, 07.45 PM  ----------------------------------


--
ALTER TABLE `salary_classes` ADD `scls_hra_type` INT(11) NULL DEFAULT NULL AFTER `scls_basic_value`, ADD `scls_hra_value` FLOAT NULL DEFAULT NULL AFTER `scls_hra_type`, ADD `scls_lta_type` INT(11) NULL DEFAULT NULL AFTER `scls_hra_value`, ADD `scls_lta_value` FLOAT NULL DEFAULT NULL AFTER `scls_lta_type`;
--

--
ALTER TABLE `salary_master` ADD `salm_ear_hra` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_ear_conveyance`, ADD `salm_ear_lta` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_ear_hra`;
--

--
ALTER TABLE `salary_master` CHANGE `salm_ear_perform_allow` `salm_ear_perform_bonus` VARCHAR(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
--

--
ALTER TABLE `salary_master` CHANGE `salm_ear_variable` `salm_ear_perform_allow` VARCHAR(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
--

--
ALTER TABLE `salary_master`  ADD `salm_total_basic` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_credited_amount`,  ADD `salm_total_hra` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_basic`,  ADD `salm_total_lta` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_hra`,  ADD `salm_total_conveyance` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_lta`,  ADD `salm_total_medical` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_conveyance`,  ADD `salm_total_special` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_medical`,  ADD `salm_total_perform_allow` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_special`,  ADD `salm_total_perform_bonus` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_perform_allow`,  ADD `salm_total_deduction_credit` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_perform_bonus`,  ADD `salm_total_encash_amount` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_deduction_credit`,  ADD `salm_total_professional_tax` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_encash_amount`,  ADD `salm_total_provident_fund` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_professional_tax`,  ADD `salm_total_leave_ded` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_provident_fund`,  ADD `salm_total_tds_deduction_policy_amount` VARCHAR(255) NULL DEFAULT '0'  AFTER `salm_total_leave_ded`;
--
-------------------------- Uploaded on Pre-Live: 2021-01-21, 04.40 PM --------------------
-------------------------- Uploaded on Live: 2021-01-21, 07.45 PM  ----------------------------------

--
UPDATE `candidate` SET `cand_aws_folder` = CONCAT('applicants/',cand_aws_folder);
--

--
UPDATE `candidate_apply` SET `canda_aws_folder` = CONCAT('applicants/',canda_aws_folder);
--

--
ALTER TABLE `user_accounts` ADD `uacc_aws_folder` VARCHAR(255) NULL COMMENT 'aws folder' AFTER `is_verify_profile`;
--

--
CREATE TABLE `letter_temp_manages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `message` longblob DEFAULT NULL,
  `letter_type` int(11) NOT NULL COMMENT 'letter type id',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
ALTER TABLE `candidate` ADD `can_joining_date` DATE NULL COMMENT 'preferred joining date as employee' AFTER `offer_letter_date`;
--

--
ALTER TABLE `candidate` ADD `cand_offer_letter` VARCHAR(255) NULL COMMENT 'candidate offer letter' AFTER `cand_result`;
--

--
ALTER TABLE `user_accounts` ADD `uacc_offer_letter` VARCHAR(255) NULL COMMENT 'employee offer letter' AFTER `uacc_result`;
--

--
ALTER TABLE `candidate` ADD `offer_letter_template` TINYINT(3) NULL COMMENT 'Offer letter templates' AFTER `offer_letter_date`;
--

--
CREATE TABLE `letter_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `front_end_text` varchar(255) DEFAULT NULL,
  `letter_type_key` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_user_view` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'user can view',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
ALTER TABLE `candidate` ADD `offered_salary_class` INT(11) NULL COMMENT 'offer salary class' AFTER `offered_salary`;
--

--
CREATE TABLE `user_letters` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `uacc_id` int(11) DEFAULT NULL COMMENT 'user id',
  `cand_id` int(11) DEFAULT NULL COMMENT 'candidate id',
  `letter_type_id` int(11) DEFAULT NULL COMMENT 'letter type id',
  `letter_type_key` varchar(255) DEFAULT NULL COMMENT 'letter type key',
  `letter_temp_id` int(11) DEFAULT NULL COMMENT 'letter template id',
  `reference_no` varchar(255) DEFAULT NULL COMMENT 'doc reference no',
  `doc_name` varchar(255) NOT NULL COMMENT 'document name',
  `is_user_view` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0- can''t view, 1-can view ',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0- inactive, 1-Active',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
ALTER TABLE `candidate` ADD `offered_dept_id` INT(11) NULL COMMENT 'department id' AFTER `offered_designation`;
--

--
ALTER TABLE `candidate` ADD `cand_offer_letter_image` VARCHAR(255) NULL COMMENT 'offer letter with header and footer' AFTER `cand_offer_letter`;
--

--
ALTER TABLE `candidate` ADD `offered_designation` INT(11) NULL COMMENT 'candidate designation' AFTER `offered_dept_id`;
--

--
ALTER TABLE `organization` ADD `ceo_stamp_sign` VARCHAR(255) NULL COMMENT 'ceo stamp signature' AFTER `organization_logo`, ADD `hr_stamp_sign` VARCHAR(255) NULL COMMENT 'hr stamp signature' AFTER `ceo_stamp_sign`;
--

--
CREATE OR REPLACE VIEW candidate_list as 
SELECT `t1`.`cand_id`,`t1`.`cand_first_name`,`t1`.`cand_middle_name`,`t1`.`cand_last_name`,`t1`.`cand_email`,`t1`.`cand_contact_no_1`,`t1`.`cand_contact_no_2`,`t1`.`start_or_end`, `t1`.`cand_resume`, `t1`.`cand_aws_folder`, `t1`.`cand_result`, `t1`.`cand_offer_letter`, `t1`.`cand_offer_letter_image`, `t1`.`cand_applied_for`,`t3`.`car_id`,`t3`.`car_name`,`t1`.`cand_user_name`,`t1`.`random_pwd`,`t4`.`uacc_id` as `cand_taken_by_id`,`t4`.`first_name` as `cand_taken_by_first_name`, `t4`.`last_name` as `cand_taken_by_last_name`, `t2`.`cfbk_candidate_id`, `t2`.`cfbk_is_written`, `t2`.`cfbk_is_technical`, `t2`.`cfbk_is_practical`, `t2`.`cfbk_is_hr`,`t1`.`cand_interview_date`,`t1`.`cand_created_date`, CONCAT_WS(".", t1.cand_exp_year, t1.cand_exp_month) AS `interview_time_experience`, `t5`.`uacc_cand_id` AS `candidate_as_employee`, `t6`.`uacc_ext_join_date`, `t7`.`is_attempt`,

CASE 
    WHEN TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month > 11  THEN  

    CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year) + 1 , (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month) - 12 )

  ELSE CONCAT_WS(".", (TIMESTAMPDIFF( YEAR, t1.cand_created_date, now()) + t1.cand_exp_year), (TIMESTAMPDIFF( MONTH, t1.cand_created_date, now() ) % 12 +  t1.cand_exp_month))
END AS current_experience
FROM `candidate` `t1` 
JOIN `candidate_feedback` `t2` ON `t1`.`cand_id` = `t2`.`cfbk_candidate_id` 
JOIN `user_career` `t3` ON `t1`.`cand_applied_for` = `t3`.`car_id` 
JOIN `user_accounts` `t4` ON `t1`.`cand_taken_by` = `t4`.`uacc_id`
LEFT JOIN `user_accounts` `t5` ON `t1`.`cand_id` = `t5`.`uacc_cand_id`
LEFT JOIN `user_accounts_extrainfo` `t6` ON `t5`.`uacc_id` = `t6`.`uacc_id`
JOIN `invite_master` `t7` ON `t1`.`cand_id` = `t7`.`cand_id`
WHERE `t1`.`cand_is_delete` = 0 
ORDER BY `t1`.`cand_created_date` DESC
--
-------------------------- Uploaded on Pre-Live: 2021-03-04, 03.45 PM --------------------
-------------------------- Uploaded on Live: 2021-03-04, 04.45 PM --------------------

--
ALTER TABLE `user_letters` ADD `is_letter_type` TINYINT(1) NULL COMMENT '0-letterhead, 1-print pdf letter' AFTER `doc_name`;
--

--
ALTER TABLE `organization` ADD `hr_name` VARCHAR(255) NULL AFTER `hr_email`, ADD `hr_designation` INT(11) NULL AFTER `hr_name`, ADD `hr_contact_no` VARCHAR(255) NULL AFTER `hr_designation`;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_designation_list` TEXT NULL COMMENT 'designation list' AFTER `uacc_ext_resig_approve_notice_last_date`;
--

--
ALTER TABLE `salary_performance_appraisal` ADD `spap_app_letter_temp_id` INT(11) NULL AFTER `spap_next_increment_date`, ADD `spap_app_letter_id` INT(11) NULL AFTER `spap_app_letter_temp_id`, ADD `spap_app_letterhead_id` INT(11) NULL AFTER `spap_app_letter_id`;
--

--
ALTER TABLE `user_letters` ADD `uniq_letter_id` VARCHAR(150) NULL DEFAULT NULL AFTER `cand_id`;
--
-------------------------- Uploaded on Pre-Live: 2021-03-26, 02.37 PM --------------------
-------------------------- Uploaded on Live: 2021-03-26, 04.45 PM --------------------


--
ALTER TABLE `user_accounts_extrainfo` ADD `uacc_ext_probation_end_date` DATE NULL DEFAULT NULL AFTER `uacc_ext_probation_date`, ADD `uacc_ext_start_training_date` DATE NULL DEFAULT NULL AFTER `uacc_ext_probation_end_date`, ADD `uacc_ext_end_training_date` DATE NULL DEFAULT NULL AFTER `uacc_ext_start_training_date`;
--

--
UPDATE `user_accounts_extrainfo` SET `uacc_ext_probation_date` = `uacc_ext_join_date`, `uacc_ext_probation_end_date` = DATE_SUB(`uacc_ext_confirmation_date`, INTERVAL 1 DAY) WHERE `uacc_ext_join_status`= 1
--
-------------------------- Uploaded on Pre-Live: 2021-04-01, 01.20 PM --------------------
-------------------------- Uploaded on Live: 2021-04-01, 04.45 PM --------------------

--
CREATE TABLE `resignation_reasons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
CREATE TABLE `resignation_sub_reasons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resign_reason_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
ALTER TABLE `resignation_master` CHANGE `uacc_ext_resign_reason` `uacc_ext_resign_reason` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;
--

--
ALTER TABLE `resignation_master` ADD `uacc_ext_resign_sub_reasons` TEXT NULL AFTER `uacc_ext_resign_reason`;
--

--
ALTER TABLE `resignation_master` ADD `is_exit_form_submit` TINYINT(1) NULL AFTER `document_list`, ADD `organization_treat` TEXT NULL AFTER `is_exit_form_submit`, ADD `rejoin_organization` TEXT NULL AFTER `organization_treat`, ADD `regarding_appreciation` TEXT NULL AFTER `rejoin_organization`, ADD `rate_challenges_satisfaction_job` TINYINT(1) NULL AFTER `regarding_appreciation`, ADD `rate_challenges_satisfaction_job_reason` TEXT NULL AFTER `rate_challenges_satisfaction_job`, ADD `rate_authority_commensurate` TINYINT(1) NULL AFTER `rate_challenges_satisfaction_job_reason`, ADD `rate_authority_commensurate_reason` TEXT NULL AFTER `rate_authority_commensurate`, ADD `rate_recognition_respect` TINYINT(1) NULL AFTER `rate_authority_commensurate_reason`, ADD `rate_recognition_respect_reason` TEXT NULL AFTER `rate_recognition_respect`, ADD `rate_opportunity_growth` TINYINT(1) NULL AFTER `rate_recognition_respect_reason`, ADD `rate_opportunity_growth_reason` TEXT NULL AFTER `rate_opportunity_growth`, ADD `rate_compensation_to_job` TINYINT(1) NULL AFTER `rate_opportunity_growth_reason`, ADD `rate_compensation_to_job_reason` TEXT NULL AFTER `rate_compensation_to_job`, ADD `rate_quality_superior` TINYINT(1) NULL AFTER `rate_compensation_to_job_reason`, ADD `rate_quality_superior_reason` TEXT NULL AFTER `rate_quality_superior`, ADD `rate_employee_welfare` TINYINT NULL AFTER `rate_quality_superior_reason`, ADD `rate_employee_welfare_reason` TEXT NULL AFTER `rate_employee_welfare`, ADD `rate_training_policy` TINYINT(1) NULL AFTER `rate_employee_welfare_reason`, ADD `rate_training_policy_reason` TEXT NULL AFTER `rate_training_policy`, ADD `rate_emp_decision_making` TINYINT(1) NULL AFTER `rate_training_policy_reason`, ADD `rate_emp_decision_making_reason` TEXT NULL AFTER `rate_emp_decision_making`, ADD `organization_culture` TINYINT(1) NULL AFTER `rate_emp_decision_making_reason`, ADD `organization_culture_reason` TEXT NULL AFTER `organization_culture`, ADD `openness_trust` TINYINT(1) NULL AFTER `organization_culture_reason`, ADD `openness_trust_reason` TEXT NULL AFTER `openness_trust`, ADD `working_conditions` TINYINT(1) NULL AFTER `openness_trust_reason`, ADD `working_conditions_reason` TEXT NULL AFTER `working_conditions`, ADD `communication_process` TINYINT(1) NULL AFTER `working_conditions_reason`, ADD `communication_process_reason` TEXT NULL AFTER `communication_process`, ADD `team_work` TINYINT(1) NULL AFTER `communication_process_reason`, ADD `team_work_reason` TEXT NULL AFTER `team_work`, ADD `hr_personal_policies` TINYINT(1) NULL AFTER `team_work_reason`, ADD `hr_personal_policies_reason` TEXT NULL AFTER `hr_personal_policies`, ADD `freedom_work_creatively` TINYINT(1) NULL AFTER `hr_personal_policies_reason`, ADD `freedom_work_creatively_reason` TEXT NULL AFTER `freedom_work_creatively`, ADD `emp_encourage_respo` TINYINT(1) NULL AFTER `freedom_work_creatively_reason`, ADD `emp_encourage_respo_reason` TEXT NULL AFTER `emp_encourage_respo`, ADD `support_from_peers` TINYINT(1) NULL AFTER `emp_encourage_respo_reason`, ADD `support_from_peers_reason` TEXT NULL AFTER `support_from_peers`;
--

--
ALTER TABLE `resignation_master` ADD `is_activated_exit_form` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '1-Activated, 0-Not activated' AFTER `document_list`;
--

--
ALTER TABLE `resignation_master` ADD `exit_form_name` VARCHAR(255) NULL AFTER `document_list`;
--

--
INSERT INTO `resignation_reasons` (`id`, `title`, `status`, `created_by`, `updated_by`, `created_date`, `updated_date`, `is_delete`) VALUES
(1, 'Better opportunity in Technical / Career / Growth', 1, 171, 171, '2021-04-07 14:57:35', '2021-04-07 14:58:47', 0),
(2, 'Compensation & Benefits', 1, 171, 171, '2021-04-07 15:00:51', '2021-04-07 15:00:51', 0),
(3, 'Personal Reasons', 1, 171, 171, '2021-04-08 10:53:24', '2021-04-08 10:53:24', 0),
(4, 'HR & Admin Policies', 1, 171, 171, '2021-04-08 10:59:54', '2021-04-08 10:59:54', 0),
(5, 'Job Related', 1, 171, 171, '2021-04-08 11:02:31', '2021-04-08 11:02:31', 0);
--

--
INSERT INTO `resignation_sub_reasons` (`id`, `resign_reason_id`, `title`, `status`, `created_by`, `updated_by`, `created_date`, `updated_date`, `is_delete`) VALUES
(1, 1, 'Higher job responsibilities in the next job', 1, 171, 171, '2021-04-07 14:59:20', '2021-04-07 14:59:20', 0),
(2, 1, 'Better prospects in the next job', 1, 171, 171, '2021-04-07 14:59:44', '2021-04-07 14:59:44', 0),
(3, 1, 'No perceived growth in the present job', 1, 171, 171, '2021-04-07 15:00:11', '2021-04-07 15:00:11', 0),
(4, 1, 'Lack of personal growth', 1, 171, 171, '2021-04-07 15:00:28', '2021-04-07 15:00:28', 0),
(5, 2, 'Low Salary', 1, 171, 171, '2021-04-07 15:01:10', '2021-04-07 15:01:10', 0),
(6, 2, 'Perks not adequate', 1, 171, 171, '2021-04-08 10:53:08', '2021-04-08 10:53:08', 0),
(7, 3, 'Higher Studies', 1, 171, 171, '2021-04-08 10:53:48', '2021-04-08 10:53:48', 0),
(8, 3, 'Marriage', 1, 171, 171, '2021-04-08 10:53:56', '2021-04-08 10:53:56', 0),
(9, 3, 'Health Problem', 1, 171, 171, '2021-04-08 10:54:13', '2021-04-08 10:54:13', 0),
(10, 3, 'Unable to adjust', 1, 171, 171, '2021-04-08 10:54:25', '2021-04-08 10:54:25', 0),
(11, 3, 'Old age', 1, 171, 171, '2021-04-08 10:54:34', '2021-04-08 10:54:34', 0),
(12, 3, 'Leaving country', 1, 171, 171, '2021-04-08 10:54:42', '2021-04-08 10:54:42', 0),
(13, 4, 'Promotion scheme is not good', 1, 171, 171, '2021-04-08 11:00:19', '2021-04-08 11:00:19', 0),
(14, 4, 'Last increment was not satisfactory', 1, 171, 171, '2021-04-08 11:00:44', '2021-04-08 11:00:44', 0),
(15, 4, 'Organisation n culture', 1, 171, 171, '2021-04-08 11:01:17', '2021-04-08 11:01:17', 0),
(16, 4, 'Working conditions', 1, 171, 171, '2021-04-08 11:01:30', '2021-04-08 11:01:30', 0),
(17, 4, 'Job location', 1, 171, 171, '2021-04-08 11:01:40', '2021-04-08 11:01:40', 0),
(18, 5, 'Lack of challenges', 1, 171, 171, '2021-04-08 11:02:46', '2021-04-08 11:02:46', 0),
(19, 5, 'Lack of job satisfaction', 1, 171, 171, '2021-04-08 11:03:02', '2021-04-08 11:03:02', 0),
(20, 5, 'High pressure at work', 1, 171, 171, '2021-04-08 11:03:33', '2021-04-08 11:03:33', 0),
(21, 5, 'No work', 1, 171, 171, '2021-04-08 11:03:41', '2021-04-08 11:03:41', 0),
(22, 5, 'Under utilized  potentials', 1, 171, 171, '2021-04-08 11:04:25', '2021-04-08 11:04:25', 0),
(23, 5, 'Working hours', 1, 171, 171, '2021-04-08 11:04:38', '2021-04-08 11:04:38', 0),
(24, 5, 'Superior does not cooperate', 1, 171, 171, '2021-04-08 11:05:00', '2021-04-08 11:05:00', 0);
--
-------------------------- Uploaded on Pre-Live: 2021-04-22, 11.20 AM --------------------
-------------------------- Uploaded on Live: 2021-06-07, 12.15 PM --------------------


--
ALTER TABLE `salary_performance_appraisal` ADD `spap_app_letter_date` DATE NULL AFTER `spap_app_letter_temp_id`;
--

--
ALTER TABLE `user_letters` ADD `letter_current_date` DATE NULL AFTER `is_user_view`;
--

--
UPDATE `user_letters` SET `letter_current_date` = DATE(`updated_date`)
--

--
ALTER TABLE `candidate` ADD `letter_current_date` DATE NULL AFTER `offer_letter_date`;
--

--
UPDATE `candidate` SET `letter_current_date` = DATE(`cand_updated_date`)
--

--
ALTER TABLE `salary_master` ADD `salm_aws_folder` VARCHAR(255) NULL AFTER `salm_late_join_deduction`, ADD `salm_aws_sal_slip` VARCHAR(255) NULL AFTER `salm_aws_folder`;
--

-------------------------- Uploaded on Pre-Live: 2021-06-07, 02.55 PM --------------------
-------------------------- Uploaded on Live: 2021-06-08, 12.15 PM --------------------


--
ALTER TABLE `salary_master` ADD `salm_ded_employer_provident_fund` VARCHAR(255) NULL AFTER `salm_ded_provident_fund`;

--
ALTER TABLE `salary_master` ADD `salm_gross_earning` VARCHAR(255) NULL AFTER `salm_total_earning`;
--

--
UPDATE `salary_master` SET `salm_ded_employer_provident_fund` = `salm_ded_provident_fund`;
--

--
ALTER TABLE `salary_classes` ADD `scls_esic_employer_type` INT NULL DEFAULT NULL AFTER `scls_provident_fund_value`, ADD `scls_esic_employer_value` FLOAT NULL DEFAULT NULL AFTER `scls_esic_employer_type`, ADD `scls_esic_employee_type` INT NULL DEFAULT NULL AFTER `scls_esic_employer_value`, ADD `scls_esic_employee_value` FLOAT NULL DEFAULT NULL AFTER `scls_esic_employee_type`, ADD `scls_esic_gross_limit` VARCHAR(255) NULL DEFAULT NULL AFTER `scls_esic_employee_value`;
--

--
ALTER TABLE `salary_master` ADD `salm_ded_employer_esic` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_ded_employer_provident_fund`, ADD `salm_ded_employee_esic` VARCHAR(255) NULL DEFAULT NULL AFTER `salm_ded_employer_esic`;
--

--
ALTER TABLE `salary_master` ADD `salm_total_employer_esic_ded` VARCHAR(255) NOT NULL DEFAULT '0' AFTER `salm_total_leave_ded`, ADD `salm_total_employee_esic_ded` VARCHAR(255) NOT NULL DEFAULT '0' AFTER `salm_total_employer_esic_ded`;
--

--
CREATE TABLE `vendor_managements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_number` text NOT NULL,
  `service` text NOT NULL,
  `doc_file` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
--
-------------------------- Uploaded on Pre-Live: 2021-08-09, 12.50 PM --------------------
-------------------------- Uploaded on Live: 2021-08-10, 01.15 PM --------------------

--
ALTER TABLE `salary_master` ADD `salm_earning_val` VARCHAR(255) NULL AFTER `salm_net_amount`;
--

--
ALTER TABLE `user_accounts_extrainfo` ADD `uacc_esic_no` VARCHAR(30) NULL AFTER `uacc_ext_uan_number`;
--

--
ALTER TABLE `working_day_master` ADD `is_same_last_saturday` TINYINT(1) NOT NULL DEFAULT '0' AFTER `wd_date`;
--
-------------------------- Uploaded on Pre-Live: 2021-10-06, 10.30 AM --------------------
-------------------------- Uploaded on Live: 2021-10-06, 01.15 PM --------------------

--
CREATE TABLE `document_masters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pro_id` int(11) DEFAULT NULL,
  `cr_id` int(11) DEFAULT NULL COMMENT 'change request id',
  `name` varchar(255) NOT NULL COMMENT 'folder or document name',
  `slug` varchar(255) DEFAULT NULL,
  `path` text NOT NULL,
  `type` tinyint(1) NOT NULL COMMENT '0-Folder, 1-File',
  `other_doc` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1-Other Document',
  `is_all_user` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=To share all users',
  `uacc_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;
--

--
CREATE TABLE `document_shares` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `doc_id` int(11) DEFAULT NULL,
  `ref_doc_id` int(11) NOT NULL COMMENT 'document id',
  `to_uacc_id` int(11) DEFAULT NULL,
  `from_uacc_id` int(11) DEFAULT NULL,
  `doc_permission` tinyint(1) DEFAULT NULL COMMENT '1- owner, 2- view, 3-edit, 4-insert',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;
--

--
CREATE TABLE `document_favourites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pro_id` int(11) NOT NULL,
  `uacc_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0-Unfavourite, 1-Favourite',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;
--

--
CREATE TABLE `user_account_salary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uacc_id` int(11) NOT NULL,
  `uc_ctc` varchar(255) DEFAULT NULL,
  `uc_gross` varchar(255) DEFAULT NULL,
  `uc_basic` varchar(255) DEFAULT NULL,
  `uc_hra` varchar(255) DEFAULT NULL,
  `uc_lta` varchar(255) DEFAULT NULL,
  `uc_conveyance_allowance` varchar(255) DEFAULT NULL,
  `uc_medical_allowance` varchar(255) DEFAULT NULL,
  `uc_special_allowance` varchar(255) DEFAULT NULL,
  `uc_performance_allowance` varchar(255) DEFAULT NULL,
  `uc_employee_pf` varchar(255) DEFAULT NULL,
  `uc_employer_pf` varchar(255) DEFAULT NULL,
  `uc_pt` varchar(255) DEFAULT NULL,
  `uc_empolyee_esic` varchar(255) DEFAULT NULL,
  `uc_employer_esic` varchar(255) DEFAULT NULL,
  `uc_net_amount` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--
-------------------------- Uploaded on Pre-Live: 2021-10-12, 18.50 PM --------------------
-------------------------- Uploaded on Live: 2021-10-12, 8.50 PM --------------------

--
CREATE TABLE `assets_manage_masters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ass_main_master_id` int(11) NOT NULL COMMENT 'asset main id',
  `ven_id` int(11) NOT NULL COMMENT 'vendor id',
  `unique_code` varchar(255) NOT NULL,
  `warranty_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `is_occupied` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
--

--
 CREATE TABLE `assets_user_masters` ( 
 `id` INT(11) NOT NULL AUTO_INCREMENT , 
 `ass_id` INT(11) NOT NULL COMMENT 'asset id' ,
 `uacc_id` INT(11) NOT NULL COMMENT 'user id' ,
 `from_date` DATE NULL DEFAULT NULL ,
 `to_date` DATE NULL DEFAULT NULL ,
 `status` TINYINT(1) NOT NULL DEFAULT '1' ,
 `created_by` INT(11) NOT NULL , 
 `updated_by` INT(11) NOT NULL , 
 `created_date` DATETIME NULL DEFAULT NULL ,
 `updated_date` DATETIME NULL DEFAULT NULL ,
 `is_delete` TINYINT(1) NOT NULL DEFAULT '0' ,
 PRIMARY KEY (`id`)
 ) ENGINE=InnoDB DEFAULT CHARSET=latin1;
 --

 --
 CREATE TABLE `assets_main_masters` ( 
`id` INT(11) NOT NULL AUTO_INCREMENT , 
`name` VARCHAR(255) NOT NULL ,
`code` VARCHAR(255) NOT NULL ,
`description` TEXT NULL DEFAULT NULL ,
`status` TINYINT(1) NOT NULL DEFAULT '1' ,
`created_by` INT(11) NOT NULL ,
`updated_by` INT(11) NOT NULL ,
`created_date` DATETIME NULL DEFAULT NULL ,
`updated_date` DATETIME NULL DEFAULT NULL ,
`is_delete` TINYINT(1) NOT NULL DEFAULT '0' ,
PRIMARY KEY (`id`)
) ENGINE = InnoDB;
--
-------------------------- Uploaded on Pre-Live: 2021-10-12, 20.50 PM --------------------
-------------------------- Uploaded on Live: 2021-10-12, 20.50 PM --------------------

CREATE TABLE `leave_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uacc_id` int(11) NOT NULL COMMENT 'user id',
  `start_year` year(4) DEFAULT NULL COMMENT 'Financial Start Year',
  `end_year` year(4) DEFAULT NULL COMMENT 'Financial End Year',
  `total_paid_leave` varchar(4) DEFAULT NULL,
  `total_sick_leave` varchar(4) DEFAULT NULL,
  `total_probation_leave` varchar(4) DEFAULT NULL,
  `is_probation` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0-Not Deleted, 1-Deleted' ,
PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
CREATE TABLE `leave_preferences` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `month` int(5) NOT NULL,
  `paid_leave_before` varchar(10) NOT NULL COMMENT '1-15 Confirmation Dates',
  `paid_leave_after` varchar(10) NOT NULL COMMENT '15-30/31 Confirmation Dates',
  `sick_leave_before` varchar(10) NOT NULL COMMENT '1-15 Confirmation Dates',
  `sick_leave_after` varchar(10) NOT NULL COMMENT '15-30/31 Confirmation Dates',
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL COMMENT '0-Not Deleted, 1-Deleted' ,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
--

--
INSERT INTO leave_preferences (id, month, paid_leave_before, paid_leave_after, sick_leave_before, sick_leave_after, created_by, updated_by, created_date, updated_date,is_delete) VALUES
(1, 04, 12, 11, 6, 5.5, 1, 1, now(), now(), 0),
(2, 05, 11, 10, 5.5, 5, 1, 1, now(), now(), 0),
(3, 06, 10, 9, 5, 4.5, 1, 1, now(), now(), 0),
(4, 07, 9,  8, 4.5, 4, 1, 1, now(), now(), 0),
(5, 08, 8,  7, 4, 3.5, 1, 1, now(), now(), 0),
(6, 09, 7,  6, 3.5, 3, 1, 1, now(), now(), 0),
(7, 10, 6,  5, 3, 2.5, 1, 1, now(), now(), 0),
(8, 11, 5,  4, 2.5, 2, 1, 1, now(), now(), 0),
(9, 12, 4,  3, 2, 1.5, 1, 1, now(), now(), 0),
(10,01, 3,  2, 1.5, 1, 1, 1, now(), now(), 0),
(11,02, 2,  1, 1, 0.5, 1, 1, now(), now(), 0),
(12,03, 1,  0, 0.5, 0, 1, 1, now(), now(), 0); 
--

-------------------------- Uploaded on Pre-Live: 2021-10-29, 16.26 PM --------------------

ALTER TABLE `user_accounts_extrainfo` ADD `uacc_anniversary_dt` DATE NULL DEFAULT NULL AFTER `uacc_ext_spouse_dob`;

---

ALTER TABLE `preferences` ADD `birthday_leave` VARCHAR(11) NULL DEFAULT NULL AFTER `any_ip_allowed_access`, ADD `anniversary_leave` VARCHAR(11) NULL DEFAULT NULL AFTER `birthday_leave`;

----
--Inserted manually data in this two fields.
----

ALTER TABLE `leave_master` CHANGE `leav_primary_type` `leav_primary_type` INT(11) NULL DEFAULT NULL COMMENT '1-sick_leave,2-paid_leave,3-probation_leave,4-system_leave,5-comp_leave,6-lwp_leave,7-notice_leave,8-birthday_leave,9-anniversary_leave';

----

ALTER TABLE `salary_master` ADD `salm_birth_balance` VARCHAR(50) NULL DEFAULT '0 ' AFTER `salm_sick_opening_bal`, ADD `salm_birth_availed` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_birth_balance`, ADD `salm_birth_availed_month` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_birth_availed`, ADD `salm_birth_opening_bal` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_birth_availed_month`, ADD `salm_anni_balance` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_birth_opening_bal`, ADD `salm_anni_availed` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_anni_balance`, ADD `salm_anni_availed_month` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_anni_availed`, ADD `salm_anni_opening_bal` VARCHAR(50) NULL DEFAULT '0' AFTER `salm_anni_availed_month`;

---

ALTER TABLE `leave_master` ADD `is_not_lwp` TINYINT(1) NULL DEFAULT '0' AFTER `leav_no_of_days`;

---

CREATE TABLE `assign_snowflakes_user` (
`id` INT(11) NOT NULL AUTO_INCREMENT ,
`assign_uacc_id` INT(11) NOT NULL COMMENT 'Assign User Id' ,
`resign_uacc_id` INT(11) NOT NULL COMMENT 'Resign User Id' ,
`resign_id` INT(11) NOT NULL COMMENT 'Resignation id' ,
`status` TINYINT(1) NOT NULL DEFAULT '1' COMMENT '0 Inactive 1 Active' ,
`created_by` INT(11) NOT NULL , `updated_by` INT(11) NOT NULL ,
`created_date` DATETIME NULL DEFAULT NULL ,
`updated_date` DATETIME NULL DEFAULT NULL ,
`is_delete` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '1 Deleted 0 Not Deleted' ,
 PRIMARY KEY (`id`)
 ) ENGINE = InnoDB;

 ---

ALTER TABLE `user_accounts_extrainfo` ADD `allow_to_firstin_lastout` TINYINT(1) NOT NULL DEFAULT '0' AFTER `allow_to_access_from_any_ip`;


-------------------------- Uploaded on Live: 2021-12-20, 19.29 PM -------------------------------------

CREATE TABLE `skill_masters` (
  `id` int NOT NULL AUTO_INCREMENT,
  `dep_id` int NOT NULL COMMENT 'department id',
  `name` varchar(255) NOT NULL,
  `description` text,
  `is_skill_added` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_date` datetime NOT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-----

CREATE TABLE `skill_user_masters` (
  `id` int NOT NULL AUTO_INCREMENT,
  `skill_id` int NOT NULL COMMENT 'skill id',
  `uacc_id` int NOT NULL COMMENT 'user id',
  `experience` varchar(10) NOT NULL,
  `rating` varchar(10) NOT NULL,
  `description` text,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `deleted_date` datetime DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-----

ALTER TABLE `preferences` ADD `required_skill` TINYINT(4) NOT NULL DEFAULT '3' AFTER `notice_period`;

-------------------------- Uploaded on Pre-Live: 2021-10-29, 16.26 PM --------------------
-------------------------- Uploaded on Live: 2022-02-21, 03.30 PM -------------------------------------


ALTER TABLE `user_account_salary` ADD `is_esic_emp` TINYINT NOT NULL DEFAULT '1' COMMENT '1 - Not ESIC , 2 - ESIC' AFTER `uc_net_amount`;

-------------------------- Uploaded on prelive: 2022-03-01, 19.29 PM -------------------------------------
-------------------------- Uploaded on Live: 2022-03-09, 03.30 PM -------------------------------------

ALTER TABLE `user_accounts_extrainfo` ADD `uacc_gender` VARCHAR(6) NOT NULL AFTER `uacc_anniversary_dt`;

------

ALTER TABLE `candidate` ADD `vmonth` INT(11) NULL AFTER `doc_return_date`, ADD `vyear` INT(11) NULL AFTER `vmonth`;

------

ALTER TABLE `user_accounts_extrainfo` ADD `vmonth` INT(11) NULL AFTER `offer_note`, ADD `vyear` INT(11) NULL AFTER `vmonth`;

-------------------------- Uploaded on prelive: 2022-04-11, 18:32 -------------------------------------
-------------------------- Uploaded on Live: 2022-04-13, 18:32 -------------------------------------

ALTER TABLE `assets_manage_masters` ADD `purchase_date` DATE NULL AFTER `unique_code`;

-----

ALTER TABLE `assets_manage_masters` ADD `cat_unique_id` INT(11) NULL AFTER `unique_code`;

-----

ALTER TABLE `vendor_managements` ADD `vendor_code` VARCHAR(50) NULL AFTER `description`;

------

ALTER TABLE `assets_manage_masters` ADD `deleted_reason` TEXT NULL AFTER `is_occupied`;

-------------------------- Uploaded on prelive: 2022-04-29, 18:32 -------------------------------------
-------------------------- Uploaded on Live: 2022-04-29, 19:15 -------------------------------------

ALTER TABLE `assets_user_masters` ADD `is_active_resign` TINYINT(1) NOT NULL DEFAULT '0' COMMENT ' 0 - Not resign time activated, 1 - resign time activated' AFTER `is_delete`;

-------------------------- Uploaded on prelive: 2023-01-10, 18:32 -------------------------------------
-------------------------- Uploaded on Live: 2023-04-20, 19:15 -------------------------------------

CREATE TABLE punch_machine_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token_id VARCHAR(255) NOT NULL,
    date DATE NOT NULL
);
--

INSERT INTO `punch_machine_tokens` (`id`, `token_id`, `date`) VALUES(1, "innvonix", '2023-06-07')

-------------------------- Uploaded on prelive: 2023-06-12, 18:32 -------------------------------------
-------------------------- Uploaded on Live: 2023-06-14, 18:32 -------------------------------------

ALTER TABLE `user_privileges` ADD `view_info` VARCHAR(255) NULL DEFAULT NULL AFTER `upriv_parent_id`, ADD `update_info` VARCHAR(255) NULL DEFAULT NULL AFTER `view_info`, ADD `insert_info` VARCHAR(255) NULL DEFAULT NULL AFTER `update_info`, ADD `delete_info` VARCHAR(255) NULL DEFAULT NULL AFTER `insert_info`;

UPDATE `user_privileges` SET `view_info` = NULL, `update_info` = NULL, `insert_info` = NULL, `delete_info` = NULL;

-------------------------- Uploaded on prelive: 2023-10-09, 18:32 -------------------------------------
-------------------------- Uploaded on Live: 2023-11-01, 18:32 -------------------------------------

ALTER TABLE `candidate` ADD INDEX `idx_cand_user_name` (`cand_user_name`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_first_name` (`cand_first_name`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_middle_name` (`cand_middle_name`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_last_name` (`cand_last_name`);
ALTER TABLE `candidate` ADD INDEX `idx_random_pwd` (`random_pwd`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_resume` (`cand_resume`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_aws_folder` (`cand_aws_folder`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_interview_date` (`cand_interview_date`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_email` (`cand_email`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_applied_for` (`cand_applied_for`);
ALTER TABLE `candidate` ADD INDEX `idx_cand_taken_by` (`cand_taken_by`);

ALTER TABLE `invite_master` ADD UNIQUE `idx_cand_id` (`cand_id`);

ALTER TABLE `candidate_feedback` ADD UNIQUE `idx_cfbk_candidate_id` (`cfbk_candidate_id`);

ALTER TABLE `user_accounts` ADD UNIQUE `idx_uacc_cand_id` (`uacc_cand_id`);
ALTER TABLE `user_accounts` ADD INDEX `idx_uacc_active` (`uacc_active`);

ALTER TABLE `password_favourites` ADD INDEX `idx_fav_password_creation_id` (`fav_password_creation_id`);
ALTER TABLE `password_favourites` ADD INDEX `idx_fav_uacc_id` (`fav_uacc_id`);
ALTER TABLE `password_favourites` ADD INDEX `idx_fav_password_group_id` (`fav_password_group_id`);

ALTER TABLE `passwords` ADD INDEX `idx_uacc_id` (`uacc_id`);
ALTER TABLE `passwords` ADD INDEX `idx_is_group_id` (`is_group_id`);
ALTER TABLE `passwords` ADD INDEX `idx_created_by` (`created_by`);
ALTER TABLE `passwords` ADD INDEX `idx_updated_by` (`updated_by`);
ALTER TABLE `passwords` ADD INDEX `idx_is_delete` (`is_delete`);

ALTER TABLE `password_group_users` ADD INDEX `idx_password_group_id` (`password_group_id`);
ALTER TABLE `password_group_users` ADD INDEX `idx_uacc_id` (`uacc_id`);

ALTER TABLE `password_group` ADD INDEX `idx_created_by` (`created_by`);
ALTER TABLE `password_group` ADD INDEX `idx_uacc_id` (`uacc_id`);

ALTER TABLE `password_shares` ADD INDEX `idx_password_creation_id` (`password_creation_id`);
ALTER TABLE `password_shares` ADD INDEX `idx_to_uacc_id` (`to_uacc_id`);
ALTER TABLE `password_shares` ADD INDEX `idx_password_group_id` (`password_group_id`);
ALTER TABLE `password_shares` ADD INDEX `idx_from_uacc_id` (`from_uacc_id`);

ALTER TABLE `user_accounts_extrainfo` ADD INDEX `idx_uacc_id` (`uacc_id`);
ALTER TABLE `user_accounts_extrainfo` ADD INDEX `idx_uacc_ext_dept_id` (`uacc_ext_dept_id`);
ALTER TABLE `user_accounts_extrainfo` ADD UNIQUE `idx_uacc_ext_designation` (`uacc_ext_designation`);


-------------------------- Uploaded on prelive: 2024-04-08, 10:32 -------------------------------------
-------------------------- Uploaded on Live: 2024-04-17, 18:32 -------------------------------------
ALTER TABLE `user_dept` ADD `dept_time` TIME NULL DEFAULT NULL AFTER `dept_name`;
UPDATE `user_dept` SET `dept_time` = '09:00:00';
ALTER TABLE `in_out_time` ADD `is_dept_time` TINYINT NULL DEFAULT '0' AFTER `status`;
ALTER TABLE `leave_master` ADD `add_on_leave` tinyint(0) NULL AFTER `leav_present_date`;

-------
NOTE: Need to check in Live:

ALTER TABLE `user_privileges` ADD `view_info` VARCHAR(255) NULL DEFAULT NULL AFTER `upriv_parent_id`, ADD `update_info` VARCHAR(255) NULL DEFAULT NULL AFTER `view_info`, ADD `insert_info` VARCHAR(255) NULL DEFAULT NULL AFTER `update_info`, ADD `delete_info` VARCHAR(255) NULL DEFAULT NULL AFTER `insert_info`;

UPDATE `user_privileges` SET `view_info` = NULL, `update_info` = NULL, `insert_info` = NULL, `delete_info` = NULL;

-------------------------- Uploaded on prelive: 2024-05-13, 16:32 -------------------------------------
-------------------------- Uploaded on Live: 2024-04-17, 18:32 -------------------------------------


-------------------------- Uploaded on prelive: 2024-08-08, 16:32 -------------------------------------
CREATE TABLE `monthly_working_days` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `month_id` int NOT NULL,
  `year_id` int NOT NULL,
  `total_working_days` int NOT NULL,
  `created_by` int NOT NULL,
  `created_date` timestamp NOT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_date` timestamp NOT NULL,
  `is_delete` int NOT NULL
);

INSERT INTO `monthly_working_days` (`id`, `month_id`, `year_id`, `total_working_days`, `created_by`, `created_date`, `updated_date`, `is_delete`) VALUES
(1,	4,	2024,	22,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(2,	5,	2024,	23,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(3,	6,	2024,	20,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(4,	7,	2024,	23,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(5,	8,	2024,	24,	171,	'2024-08-06 13:07:49',	'2024-07-16 09:56:28',	0),
(6,	9,	2024,	21,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(7,	10,	2024,	23,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(8,	11,	2024,	21,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(9,	12,	2024,	22,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(10,	1,	2025,	23,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(11,	2,	2025,	20,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0),
(12,	3,	2025,	21,	171,	'2024-07-16 09:56:28',	'2024-07-16 09:56:28',	0);

ALTER TABLE `task_timesheets`
ADD `actual_cost` float NULL AFTER `approved_out_office`,
ADD `ideal_cost` float NULL AFTER `actual_cost`,
ADD `emp_actual_cost` float NULL AFTER `ideal_cost`,
ADD `emp_ideal_cost` float NULL AFTER `emp_actual_cost`;

ALTER TABLE `project_master` ADD `project_completed_status` TINYINT NOT NULL DEFAULT '0' COMMENT '0 Actvie 1 InActvie' AFTER `status`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `project_ideal_actual_cost` AS select `t2`.`project_id` AS `project_id`,`t2`.`project_budget` AS `project_budget`,`t2`.`project_completed_status` AS `project_status`,cast(ifnull(sum(`t1`.`actual_cost`),0) as decimal(10,2)) AS `total_actual_cost`,cast(ifnull(sum(`t1`.`ideal_cost`),0) as decimal(10,2)) AS `total_ideal_cost`,ifnull((cast(`t2`.`project_budget` as decimal(10,2)) - cast(sum(`t1`.`actual_cost`) as decimal(10,2))),0) AS `project_profit`,ifnull((cast(((cast(`t2`.`project_budget` as decimal(10,2)) - cast(sum(`t1`.`actual_cost`) as decimal(10,2))) / cast(`t2`.`project_budget` as decimal(10,2))) as decimal(10,2)) * 100),0) AS `project_total_margin` from (`project_master` `t2` left join `task_timesheets` `t1` on((`t1`.`pro_id` = `t2`.`project_id`))) group by `t2`.`project_id`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `user_ideal_actual_cost_raw_data` AS select `t1`.`uacc_id` AS `uacc_id`,`t2`.`spap_new_salary` AS `monthly_salary`,`t3`.`expense_per_head` AS `oh`,`t3`.`usd_exchange_rate` AS `usd_exchange_rate`,(sum(time_to_sec(`t4`.`total_time`)) / 3600) AS `total_punch_hours`,`t5`.`total_working_days` AS `total_working_days`,(select sum(`t6`.`leav_no_of_days`) from `leave_master` `t6` where ((`t1`.`uacc_id` = `t6`.`leav_uacc_id`) and (`t6`.`leav_start_date` >= date_format(curdate(),'%Y-%m-01')) and (`t6`.`leav_end_date` < date_format((curdate() + interval 1 month),'%Y-%m-01')) and (`t6`.`leav_primary_type` in (1,2,3,8,9)) and (`t6`.`leav_status` = 2))) AS `leave_count`,(time_to_sec(`t7`.`average_month_hours`) / 3600) AS `avg_month_hours` from (((((`user_accounts` `t1` left join `salary_performance_appraisal` `t2` on(((`t1`.`uacc_id` = `t2`.`spap_uacc_id`) and (`t2`.`spap_applicable_date` <= now()) and (`t2`.`spap_next_increment_date` >= now())))) left join `cost_settings` `t3` on((`t3`.`date` = date_format(curdate(),'%Y-%m-01')))) left join `in_out_time` `t4` on(((`t1`.`uacc_id` = `t4`.`uacc_id`) and (`t4`.`date` >= date_format(curdate(),'%Y-%m-01')) and (`t4`.`date` < date_format((curdate() + interval 1 month),'%Y-%m-01'))))) left join `monthly_working_days` `t5` on(((`t5`.`month_id` = month(curdate())) and (`t5`.`year_id` = year(curdate()))))) left join `preferences` `t7` on((`t7`.`pref_id` <> 0))) where (`t1`.`uacc_active` = 1) group by `t1`.`uacc_id`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `user_ideal_actual_cost` AS select `t1`.`uacc_id` AS `uacc_id`,cast(((cast(ifnull(`t1`.`monthly_salary`,0) as decimal(10,2)) + cast(ifnull(`t1`.`oh`,0) as decimal(10,2))) / (cast(`t1`.`total_punch_hours` as decimal(10,2)) * `t1`.`usd_exchange_rate`)) as decimal(10,2)) AS `actual_hourly_rate`,cast(((cast(ifnull(`t1`.`monthly_salary`,0) as decimal(10,2)) + cast(ifnull(`t1`.`oh`,0) as decimal(10,2))) / (((cast(`t1`.`total_working_days` as decimal(10,2)) - cast(ifnull(`t1`.`leave_count`,0) as decimal(10,2))) * cast(`t1`.`avg_month_hours` as decimal(10,2))) * `t1`.`usd_exchange_rate`)) as decimal(10,2)) AS `ideal_hourly_rate` from `user_ideal_actual_cost_raw_data` `t1`;

ALTER TABLE `inout_forgot_mispunch`
ADD `approved_by` int NULL AFTER `type`,
ADD `created_by` int NULL AFTER `approved_by`,
ADD `is_delete` tinyint NULL;

---- Only for the verification purpose
ALTER TABLE `task_timesheets` ADD `out_office` TINYINT NULL DEFAULT NULL AFTER `end_task_hours`;
ALTER TABLE `task_timesheets` ADD `approved_out_office` TINYINT NOT NULL DEFAULT '1' AFTER `out_office`;

-------------------------- Uploaded on Live: 2024-09-26, 16:32 -------------------------------------
-------------------------- Uploaded on prelive: 2024-10-16, 16:32 -------------------------------------
SET SESSION innodb_strict_mode=0;
ALTER TABLE `user_accounts_extrainfo` ADD `is_confirmation_process` INT NOT NULL AFTER `uacc_ext_confirmation_date`;

CREATE TABLE `confirmation_questions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `answer` varchar(225) NOT NULL,
  `is_confirmation` tinyint(1) DEFAULT '0',
  `is_extension` tinyint(1) DEFAULT '0',
  `to_uaccid` int DEFAULT NULL,
  `reporting_manager_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
);

ALTER TABLE `project_master` ADD `est_hours` INT NOT NULL AFTER `project_budget`;

-------------------------- Uploaded on prelive: 2024-10-16, 16:32 -------------------------------------
--------------------------Uploaded in Live 2024-10-18  11.20 ----------------------------------------

ALTER TABLE `leave_details` ADD `total_intern_leave` VARCHAR(4) NOT NULL AFTER `is_probation`, ADD `is_intern` TINYINT NOT NULL AFTER `total_intern_leave`;

-------------------------- Uploaded on prelive: 2024-11-18, 12:20 -------------------------------------
--------------------------Uploaded in Live 2024-11-19  1.20 PM ----------------------------------------
SET SESSION innodb_strict_mode=0;
ALTER TABLE `user_accounts_extrainfo` ADD `allow_pms_leave_deduction` TINYINT(1) NOT NULL DEFAULT '0' AFTER `allow_to_show_time`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `user_ideal_actual_cost_raw_data` AS 
SELECT 
    `t1`.`uacc_id` AS `uacc_id`,
    `t2`.`spap_new_salary` AS `monthly_salary`,
    (SELECT `expense_per_head` 
     FROM `cost_settings` 
     WHERE `date` <= CURDATE() 
     ORDER BY `date` DESC LIMIT 1) AS `oh`,
    (SELECT `usd_exchange_rate` 
     FROM `cost_settings` 
     WHERE `date` <= CURDATE() 
     ORDER BY `date` DESC LIMIT 1) AS `usd_exchange_rate`,
    (SUM(TIME_TO_SEC(`t4`.`total_time`)) / 3600) AS `total_punch_hours`,
    `t5`.`total_working_days` AS `total_working_days`,
    (SELECT SUM(`t6`.`leav_no_of_days`) 
     FROM `leave_master` `t6` 
     WHERE 
        `t1`.`uacc_id` = `t6`.`leav_uacc_id` 
        AND `t6`.`leav_start_date` >= DATE_FORMAT(CURDATE(), '%Y-%m-01') 
        AND `t6`.`leav_end_date` < DATE_FORMAT((CURDATE() + INTERVAL 1 MONTH), '%Y-%m-01') 
        AND `t6`.`leav_primary_type` IN (1,2,3,8,9) 
        AND `t6`.`leav_status` = 2
    ) AS `leave_count`,
    (TIME_TO_SEC(`t7`.`average_month_hours`) / 3600) AS `avg_month_hours`
FROM 
    `user_accounts` `t1`
    LEFT JOIN `salary_performance_appraisal` `t2` 
        ON `t1`.`uacc_id` = `t2`.`spap_uacc_id` 
        AND `t2`.`spap_applicable_date` <= NOW() 
        AND `t2`.`spap_next_increment_date` >= NOW()
    LEFT JOIN `in_out_time` `t4` 
        ON `t1`.`uacc_id` = `t4`.`uacc_id` 
        AND `t4`.`date` >= DATE_FORMAT(CURDATE(), '%Y-%m-01') 
        AND `t4`.`date` < DATE_FORMAT((CURDATE() + INTERVAL 1 MONTH), '%Y-%m-01')
    LEFT JOIN `monthly_working_days` `t5` 
        ON `t5`.`month_id` = MONTH(CURDATE()) 
        AND `t5`.`year_id` = YEAR(CURDATE())
    LEFT JOIN `preferences` `t7` 
        ON `t7`.`pref_id` <> 0
WHERE 
    `t1`.`uacc_active` = 1
GROUP BY 
    `t1`.`uacc_id`;




CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `user_ideal_actual_cost` AS 
SELECT 
    `t1`.`uacc_id` AS `uacc_id`,
    CAST(
        (
            (CAST(IFNULL(`t1`.`monthly_salary`, 0) AS DECIMAL(10,2)) 
             + CAST(IFNULL(`t1`.`oh`, 0) AS DECIMAL(10,2))) 
            / 
            (CAST(`t1`.`total_punch_hours` AS DECIMAL(10,2)) 
             * 
             (SELECT `usd_exchange_rate` 
              FROM `cost_settings` 
              WHERE `date` <= CURDATE() 
              ORDER BY `date` DESC LIMIT 1))
        ) 
        AS DECIMAL(10,2)
    ) AS `actual_hourly_rate`,
    CAST(
        (
            (CAST(IFNULL(`t1`.`monthly_salary`, 0) AS DECIMAL(10,2)) 
             + CAST(IFNULL(`t1`.`oh`, 0) AS DECIMAL(10,2))) 
            / 
            (
                ((CAST(`t1`.`total_working_days` AS DECIMAL(10,2)) 
                  - CAST(IFNULL(`t1`.`leave_count`, 0) AS DECIMAL(10,2))) 
                 * CAST(`t1`.`avg_month_hours` AS DECIMAL(10,2))) 
                * 
                (SELECT `usd_exchange_rate` 
                 FROM `cost_settings` 
                 WHERE `date` <= CURDATE() 
                 ORDER BY `date` DESC LIMIT 1)
            )
        ) 
        AS DECIMAL(10,2)
    ) AS `ideal_hourly_rate`
FROM 
    `user_ideal_actual_cost_raw_data` `t1`;

-------------------------- Uploaded on prelive: 2024-11-27, 16:32 -------------------------------------
--------------------------Uploaded in Live 2024-12-03  5.20 PM ----------------------------------------

ALTER TABLE `confirmation_questions` CHANGE `answer` `answer` TEXT NOT NULL

-------------------------- Uploaded on prelive: 2025-01-06, 16:32 -------------------------------------
--------------------------Uploaded in Live 2025-01-23  5.20 PM ----------------------------------------


CREATE TABLE payment_sheet_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    debit_account VARCHAR(50) NOT NULL,
    beneficiary_account_number VARCHAR(30) NOT NULL,
    beneficiary_name VARCHAR(100) NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    payment_type CHAR(1) DEFAULT 'N', 
    payment_date DATE NOT NULL,
    ifsc_code VARCHAR(11) NOT NULL,
    beneficiary_mobile_no VARCHAR(15), 
    beneficiary_email_id VARCHAR(100),
    remarks TEXT,
    invoice_number VARCHAR(50),
    status TINYINT NOT NULL, -- removed CHECK constraint
    s3_bucket_path TEXT, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by VARCHAR(50),
    updated_by VARCHAR(50),
    is_deleted TINYINT(1) DEFAULT 0 -- instead of BOOLEAN
);

ALTER TABLE payment_sheet_details ADD COLUMN batch_slug VARCHAR(255) AFTER id;

ALTER TABLE payment_sheet_details ADD COLUMN vendor_id INT NULL AFTER ifsc_code, ADD COLUMN contact_name VARCHAR(255) NULL AFTER vendor_id;

ALTER TABLE `vendor_managements` ADD COLUMN `beneficiary_name` VARCHAR(100) NOT NULL AFTER `email`, ADD COLUMN `beneficiary_no` VARCHAR(30) NOT NULL AFTER `beneficiary_name`, ADD COLUMN `ifsc_code` VARCHAR(11) NOT NULL AFTER `beneficiary_no`;

-------------------------- Uploaded on prelive: 2025-05-14, 05:00 --------------------------------------------------------------
--------------------------Uploaded in Live 2025-05-15  5.20 PM ----------------------------------------

CREATE TABLE tds_deduction (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uacc_id INT NOT NULL,
    tds_month_id INT NOT NULL,
    tds_year_id INT NOT NULL,
    tds_amount DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    created_by INT,
    updated_by INT,
    deleted_by INT,
    is_delete BOOLEAN DEFAULT FALSE
);

ALTER TABLE salary_master ADD COLUMN salm_tds_ded VARCHAR(255) NOT NULL DEFAULT '0' AFTER salm_total_leave_ded;
ALTER TABLE salary_master ADD COLUMN salm_total_tds_ded VARCHAR(255) NOT NULL DEFAULT '0' AFTER salm_tds_ded;

ALTER TABLE tds_deduction MODIFY COLUMN tds_month_id VARCHAR(20);

-------------------------- Uploaded on prelive: 2025-06-02, 15:00 --------------------------------------------------------------
--------------------------Uploaded in Live 2025-06-03 1.30 PM PM ----------------------------------------
 ALTER TABLE payment_sheet_details 
ADD COLUMN paid_date DATE AFTER payment_date;

ALTER TABLE payment_sheet_details
MODIFY COLUMN status INT NOT NULL;

ALTER TABLE payment_sheet_details
ADD COLUMN total_amount DECIMAL(15,2) NOT NULL AFTER amount;

-------------------------- Uploaded on prelive: 2025-06-02, 15:00 --------------------------------------------------------------

ALTER TABLE tds_deduction
ADD COLUMN is_updated INT DEFAULT 0;

ALTER TABLE `vendor_managements` ADD COLUMN `bank_name` VARCHAR(100) NOT NULL AFTER `email`, ADD COLUMN `branch_name` VARCHAR(100) NOT NULL AFTER `bank_name`;

--------------------------Uploaded in PreLive 2025-06-10  07.00 PM ----------------------------------------
--------------------------Uploaded in Live 2025-06-11  4.00 PM ----------------------------------------


CREATE TABLE `add_user_hours` (
  `id` int NOT NULL,
  `uacc_id` int DEFAULT NULL COMMENT 'user_account table id',
  `hrm_card_id` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `first_in_time` time DEFAULT NULL,
  `last_out_time` time DEFAULT NULL,
  `total_time` time DEFAULT NULL,
  `status` tinyint DEFAULT NULL,
  `added_by` int DEFAULT NULL,
  `approved_by` int DEFAULT NULL,
  `approved_date` datetime DEFAULT NULL,
  `rejected_by` int DEFAULT NULL,
  `rejected_date` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL
);

ALTER TABLE in_out_time
ADD COLUMN `reference_id` int DEFAULT NULL;

--------------------------Uploaded in PreLive 2025-07-21  04.00 PM ----------------------------------------
--------------------------Uploaded in Live 2025-08-05  4.00 PM ----------------------------------------

CREATE TABLE `tds_locked`
(
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tds_month` VARCHAR(3) NOT NULL,
    `tds_year` INT NOT NULL, 
    `locked_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--------------------------Uploaded in PreLive 2025-09-09  03.00 PM ----------------------------------------
--------------------------Uploaded in Live 2025-09-09  4.15 PM ------------------------------------------

ALTER TABLE add_user_hours
    ADD COLUMN is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    ADD COLUMN is_monthly_req TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `salary_performance_allowance` 
ADD INDEX `idx_spal_applicable_date` (`spal_applicable_date`);

ALTER TABLE `tds_deduction` 
ADD INDEX `idx_tds_deduction_month_year_uacc` (`tds_year_id`, `tds_month_id`, `uacc_id`);

ALTER TABLE `user_accounts` 
ADD INDEX `idx_user_accounts_active_uacc` (`uacc_active`, `uacc_id`);

--------------------------Uploaded in PreLive 2025-09-23  01.00 PM ----------------------------------------
--------------------------Uploaded in Live 2025-09-24  4.15 PM ------------------------------------------

ALTER TABLE `payment_sheet_details` ADD `payment_year` INT NULL DEFAULT NULL AFTER `payment_date`;
ALTER TABLE `payment_sheet_details` ADD `parent_clone_name` VARCHAR(100) NULL AFTER `beneficiary_name`;

--------------------------Uploaded in PreLive 2025-11-12  09:41 PM ----------------------------------------
--------------------------Uploaded in Live 2025-11-18  4.15 PM ------------------------------------------

ALTER TABLE user_accounts	ADD COLUMN uacc_jwt_access_token TEXT NULL, ADD COLUMN uacc_jwt_token_expiry DATETIME NULL;

ALTER TABLE add_user_hours ADD COLUMN `is_entry_edited` int DEFAULT NULL;

TRUNCATE TABLE ci_sessions;

-- SQL script for generating user vise working days of current month :

-- Single-time script to generate working days from 1st to last day of current month
-- for all active employees

INSERT INTO user_vise_working_days (uacc_id, uuid, month, year, total_working_days, created_at, updated_at)
SELECT 
    ua.uacc_id,
    ua.uuid,
    MONTH(CURDATE()) as month,
    YEAR(CURDATE()) as year,
    (
        SELECT COUNT(DISTINCT d.date_val)
        FROM (
            SELECT DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL n DAY) as date_val
            FROM (
                SELECT 0 as n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 
                UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 
                UNION SELECT 10 UNION SELECT 11 UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 
                UNION SELECT 15 UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19 
                UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23 UNION SELECT 24 
                UNION SELECT 25 UNION SELECT 26 UNION SELECT 27 UNION SELECT 28 UNION SELECT 29 
                UNION SELECT 30
            ) numbers
            WHERE DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL n DAY) <= LAST_DAY(CURDATE())
        ) d
        WHERE DAYOFWEEK(d.date_val) NOT IN (1, 7) -- Exclude Sunday(1) and Saturday(7)
        AND NOT EXISTS (
            SELECT 1 FROM working_day_master wdm 
            WHERE wdm.wd_date = d.date_val 
            AND wdm.is_same_last_saturday = 1
        )
        AND NOT EXISTS (
            SELECT 1 FROM holiday_master hm 
            WHERE hm.hldm_date = d.date_val 
            AND hm.hldm_is_active = 1
        )
    ) as total_working_days,
    NOW() as created_at,
    NOW() as updated_at
FROM user_accounts ua
WHERE ua.uacc_active = 1
AND ua.uacc_suspend = 0
ON DUPLICATE KEY UPDATE 
    total_working_days = VALUES(total_working_days),
    updated_at = NOW();
    
--------------------------Uploaded in PreLive 2026-01-16  08:00 PM ----------------------------------------
--------------------------Uploaded in Live 2026-01-24  4.15 PM ------------------------------------------

TRUNCATE TABLE user_vise_working_days;

INSERT INTO user_vise_working_days (uacc_id, uuid, month, year, total_working_days, created_at, updated_at)
SELECT 
    ua.uacc_id,
    ua.uuid,
    MONTH(CURDATE()) as month,
    YEAR(CURDATE()) as year,
    (
        SELECT COUNT(DISTINCT d.date_val)
        FROM (
            SELECT DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL n DAY) as date_val
            FROM (
                SELECT 0 as n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 
                UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 
                UNION SELECT 10 UNION SELECT 11 UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 
                UNION SELECT 15 UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19 
                UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23 UNION SELECT 24 
                UNION SELECT 25 UNION SELECT 26 UNION SELECT 27 UNION SELECT 28 UNION SELECT 29 
                UNION SELECT 30
            ) numbers
            WHERE DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL n DAY) <= LAST_DAY(CURDATE())
        ) d
        WHERE DAYOFWEEK(d.date_val) NOT IN (1, 7) -- Exclude Sunday(1) and Saturday(7)
        AND NOT EXISTS (
            SELECT 1 FROM working_day_master wdm 
            WHERE wdm.wd_date = d.date_val 
            AND wdm.is_same_last_saturday = 1
        )
        AND NOT EXISTS (
            SELECT 1 FROM holiday_master hm 
            WHERE hm.hldm_date = d.date_val 
            AND hm.hldm_is_active = 1
        )
    ) as total_working_days,
    NOW() as created_at,
    NOW() as updated_at
FROM user_accounts ua
WHERE ua.uacc_active = 1
AND ua.uacc_suspend = 0
ON DUPLICATE KEY UPDATE 
    total_working_days = VALUES(total_working_days),
    updated_at = NOW();
    
--------------------------Uploaded in PreLive 2026-02-20  11:00 PM ----------------------------------------
--------------------------Uploaded in Live 2026-02-20  4.15 PM ------------------------------------------

ALTER TABLE `leave_master` 
ADD `leav_is_pattern_detected` TINYINT(1) NOT NULL DEFAULT '0' 
AFTER `add_on_leave`;

ALTER TABLE `leave_master` 
ADD COLUMN `leave_certificate` VARCHAR(255) NULL DEFAULT NULL AFTER `leav_is_pattern_detected`;

--------------------------Uploaded in PreLive 2026-03-18  07:00 PM ----------------------------------------
--------------------------Uploaded in Live 2026-03-19  4.15 PM ------------------------------------------


INSERT INTO email_type (
    email_type_title,
    email_type_key,
    allow_multiple_templates,
    is_visible_pms,
    email_type_is_active,
    email_type_created_date,
    email_type_created_by
)
VALUES
(
    'Document Share Email',
    'document_share_email',
    0,
    0,
    1,
    NOW(),
    (SELECT uacc_id FROM user_accounts WHERE is_admin = 1 LIMIT 1)
),
(
    'New hardware assigned',
    'new_hardware_assigned',
    0,
    0,
    1,
    NOW(),
    (SELECT uacc_id FROM user_accounts WHERE is_admin = 1 LIMIT 1)
);


 
INSERT INTO email_template (
    emat_email_type,
    emat_email_title,
    emat_email_subject,
    emat_email_description,
    emat_email_message,
    emat_created_date,
    emat_created_by,
    emat_is_active
)
VALUES (
    (SELECT email_type_id 
     FROM email_type 
     WHERE email_type_key = 'document_share_email' 
     LIMIT 1),
    NULL,
    'New Document shared',
    'Document Share Notification Email',
    '<!-- Email Template for Document Share Notification -->
<table border="0" width="100%" cellspacing="0" cellpadding="0">
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>
        <table border="0" width="100%" cellspacing="0" cellpadding="0">
          <tbody>
            <tr>
              <td class="specbundle">
                <div class="contentEditableContainer contentTextEditable">
                  <div class="contentEditableContainer contentTextEditable">
                    <div class="contentEditableContainer contentTextEditable">
                      <div class="contentEditable" style="text-align: left;">
                        <div class="content">
                          <p>Hello,</p>
                          <br />
                          <p>
                            A new document <strong>{doc_name}</strong> has been shared with you by 
                            <strong>{shared_user}</strong>.
                          </p>
                          <p>
                            You can find this document under the 
                            <strong>{folder_name}</strong> folder in the Ndocs system.
                          </p>
                          <p>
                            Please log in to the system to access the document.
                          </p>
                          <br />
                          <p>
                            If you have any questions, feel free to reach out.
                          </p>
                          <br />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table>
<p>&nbsp;</p>',
    NOW(),
    (SELECT uacc_id 
     FROM user_accounts 
     WHERE is_admin = 1 
     LIMIT 1),
    1
);

 
INSERT INTO email_template (
    emat_email_type,
    emat_email_title,
    emat_email_subject,
    emat_email_description,
    emat_email_message,
    emat_created_date,
    emat_created_by,
    emat_is_active
)
VALUES (
    (SELECT email_type_id 
     FROM email_type 
     WHERE email_type_key = 'new_hardware_assigned' 
     LIMIT 1),
    NULL,
    'New HardWare Assigned',
    'New HardWare Assigned',
    '<table border="0" width="100%" cellspacing="0" cellpadding="0">
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>
        <table border="0" width="100%" cellspacing="0" cellpadding="0">
          <tbody>
            <tr>
              <td class="specbundle">
                <div class="contentEditableContainer contentTextEditable">
                  <div class="contentEditableContainer contentTextEditable">
                    <div class="contentEditableContainer contentTextEditable">
                      <div class="contentEditable" style="text-align: left;">
                        <div class="content">
                          <h2 style="color: #333; font-size: 24px; margin-top: 0; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px;">New Hardware Assignment</h2>
                          <p style="font-size: 16px; margin-bottom: 20px;">Dear <strong>{employee_name}</strong>,</p>
                          <p>We are pleased to inform you that you have been assigned new hardware equipment to enhance your productivity and support your work at <strong>{company_name}</strong>. The following items will be provided to you:</p>
                          
                          <div class="hardware-list" style="background-color: #f9f9f9; padding: 25px; border-left: 4px solid #333; margin: 25px 0; border-radius: 4px;">
                              {hardware_items}
                          </div>

                          <div class="terms" style="font-size: 14px; color: #444; background: #fffdf0; padding: 20px; border: 1px solid #ffeaa7; border-radius: 6px; margin-top: 25px;">
                              <strong style="display: block; margin-bottom: 10px; color: #333;">Terms and Conditions:</strong>
                              <ul style="margin: 0; padding-left: 20px;">
                                  <li style="margin-bottom: 8px;">The hardware items remain the property of {company_name} and are to be used solely for work-related purposes.</li>
                                  <li style="margin-bottom: 8px;">You are responsible for the safekeeping and proper usage of the assigned hardware. Any loss, theft, or damage must be reported immediately to the IT department.</li>
                                  <li style="margin-bottom: 8px;">The hardware should not be shared or lent to anyone without explicit permission from the IT department.</li>
                                  <li style="margin-bottom: 8px;">In case of any technical issues or hardware malfunctions, please promptly reach out to the IT department for assistance.</li>
                              </ul>
                          </div>

                          <p style="margin-top: 25px;">If you have any questions or require further clarification, please do not hesitate to reach out to the HR department. We hope that the new hardware will enable you to perform your duties efficiently and effectively.</p>
                          
                          <p>Thank you for your cooperation.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table>

<p>&nbsp;</p>',
    NOW(),
    (SELECT uacc_id 
     FROM user_accounts 
     WHERE is_admin = 1 
     LIMIT 1),
    1
);
 
 
--------------------------Uploaded in PreLive 2026-04-01  11.00 AM ----------------------------------------
--------------------------Uploaded in Live 2026-04-02  4.15 PM ------------------------------------------


ALTER TABLE add_user_hours
ADD COLUMN is_entry_edited_reason TEXT NULL
AFTER total_time;

ALTER TABLE user_privileges
MODIFY view_info TEXT,
MODIFY insert_info TEXT,
MODIFY update_info TEXT,
MODIFY delete_info TEXT;


UPDATE user_privileges SET view_info = 'Default View (No view permission required):
Users can access the main dashboard, which displays:
Leaves widget (showing all users reporting to the logged-in user)
Current job openings
Upcoming birthdays
<br>

View Permission Enabled:
Users can access the full main dashboard, including everything in the Default View plus:
Probation or year-completed status', insert_info = 'user can see the main dashboard.', update_info = 'user can see the main dashboard.', delete_info = 'user can see the main dashboard.' WHERE upriv_name = '_dashboard_management_';

UPDATE user_privileges SET view_info = 'user can view all employee lists showing username, email, full name, designation, user role, join date, and active/inactive status, but cannot edit any entries.

', insert_info = 'user can add new employee and generate Excel export sheets.', update_info = 'user can update other user profiles but cannot change the active or inactive status.', delete_info = 'user can delete other users.' WHERE upriv_name = '_user_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Applicant Track module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_candidate_management_';
UPDATE user_privileges SET view_info = 'User can view applicant feedback list details—including applicant name, contact details, applied position, level, assigned to, interview date—and associated feedback files.

', insert_info = 'User can view applicant feedback list details—including applicant name, contact details, applied position, level, assigned to, interview date—and associated feedback files.
', update_info = 'User can add feedback for technical/practical round for applicant that assigned by admin ', delete_info = 'This permission is not applicable' WHERE upriv_name = '_candidate_feedback_';
UPDATE user_privileges SET view_info = 'User can view applicant lists (full name, contact details, applied position, experience, credentials, round status, interview date, HR name), resumes, and results.', insert_info = 'User can add new exams, add new web applicants, and send mail/static emails.', update_info = 'User can update the applicant''s information', delete_info = 'User can delete the Applicant' WHERE upriv_name = '_child_candidate_management_';
UPDATE user_privileges SET view_info = 'User can view question lists (category, type, description) and filter by question category.', insert_info = 'User can add new question according to question category ', update_info = 'User can update the questions', delete_info = 'user can delete the Questions' WHERE upriv_name = '_question_creation_management_';
UPDATE user_privileges SET view_info = 'User can view question category lists (question category and status).', insert_info = 'User can add new question category', update_info = 'User can edit the question category', delete_info = 'user can delete the Question category' WHERE upriv_name = '_question_category_management_';
UPDATE user_privileges SET view_info = 'Users can view the web applicant list, access detailed applicant information (full name, contact details, position applied for, application date, experience, interview date, status, and resume), and can apply filters to refine the list.', insert_info = 'User can add new web applicants and send emails.

', update_info = 'User can update web applicant information', delete_info = 'user can delete the web applicant' WHERE upriv_name = '_web_applicant_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Leave Tracker module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_leave_management_';
UPDATE user_privileges SET view_info = 'Users can view, add, and edit their own leave requests, as well as view their leave balance. Reporting managers can review and approve or reject leave requests.', insert_info = 'User can add other employees leave.', update_info = 'User can approve and reject all users leave', delete_info = 'This permission is not applicable' WHERE upriv_name = '_leave_application_management_';
UPDATE user_privileges SET view_info = 'User can view the Holiday list', insert_info = 'User can add new Holiday', update_info = 'User can update the Holiday', delete_info = 'User can delete the Holiday' WHERE upriv_name = '_holiday_management_';
UPDATE user_privileges SET view_info = 'User can view the leave list of own.', insert_info = 'This permission is not applicable', update_info = 'User can view all user leaves with filters (includeing user account filter)', delete_info = 'This permission is not applicable' WHERE upriv_name = '_leave_list_';
UPDATE user_privileges SET view_info = 'User can view the list of working days', insert_info = 'user can add new working day', update_info = 'User can update the working days', delete_info = 'user can delete the working day' WHERE upriv_name = '_working_day_management_';
UPDATE user_privileges SET view_info = 'User can view the leave balance of the all users.', insert_info = 'user can add/generate new leave quarter', update_info = 'User can see all user''s leave balance & Can update the leave balance of all users', delete_info = 'This permission is not applicable' WHERE upriv_name = '_leave_page_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Payroll module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_salary_management_';
UPDATE user_privileges SET view_info = 'User can view the Financial year list', insert_info = 'User can add new financial year', update_info = 'User can update financial year', delete_info = 'User can delete Financial Year' WHERE upriv_name = '_administrative_tds_management_';
UPDATE user_privileges SET view_info = 'User can view salary creation page & can view own salary information', insert_info = 'User can create salary ', update_info = 'user can edit Salary information', delete_info = 'This permission is not applicable' WHERE upriv_name = '_salary_creation_management_';
UPDATE user_privileges SET view_info = '-Admin rights', insert_info = '-Admin rights', update_info = '-Admin rights', delete_info = '-Admin rights' WHERE upriv_name = '_performance_appraisal_management_';
UPDATE user_privileges SET view_info = 'User can view only his/her performance bonus', insert_info = 'user can add new performance bonus of any users', update_info = '- User can edit his/her own performance bonus', delete_info = 'User can Delete the performance Bonus' WHERE upriv_name = '_performance_allowance_management_';
UPDATE user_privileges SET view_info = 'User can view the Salary class list', insert_info = 'User can add new Salary class', update_info = 'User can update salary class', delete_info = 'User can Delete the Salary class' WHERE upriv_name = '_salary_classes_management_';
UPDATE user_privileges SET view_info = 'User can view the performance allowance list', insert_info = 'User can pay performance allowances', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_deduction_credit_management_';
UPDATE user_privileges SET view_info = 'User can view his/her own salary slip', insert_info = 'This permission is not applicable ', update_info = 'User can view all employees salary slip', delete_info = 'This permission is not applicable' WHERE upriv_name = '_salary_view_management_';
UPDATE user_privileges SET view_info = 'User can view the list of employee whose salary is holded & release employee salary  ', insert_info = 'User can view the list of employee whose salary is holded & release employee salary  ', update_info = 'User can view the list of employee filter whose salary is holded & release employee salary  ', delete_info = 'User can view the list of employee whose salary is holded & release employee salary  ' WHERE upriv_name = '_salary_release_management_';
UPDATE user_privileges SET view_info = 'User can view the generated payment sheet list', insert_info = 'User can add new payment sheet ', update_info = 'User can update payment Excel Sheet', delete_info = 'User can delete the payment excel sheet' WHERE upriv_name = '_payment_sheet_management_';
UPDATE user_privileges SET view_info = 'User can view the TDS for all user', insert_info = 'user can add the TDS amount for user & access the export excel sheet', update_info = 'User Can update TDS Amount for all user & Access the export excel sheet', delete_info = 'This permission is not applicable' WHERE upriv_name = '_generate_tds_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Admin Setting module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_administrative_management_';
UPDATE user_privileges SET view_info = '-Admin rights', insert_info = '-Admin rights', update_info = '-Admin rights', delete_info = '-Admin rights' WHERE upriv_name = '_privilege_management_';
UPDATE user_privileges SET view_info = '-Admin rights', insert_info = '-Admin rights', update_info = '-Admin rights', delete_info = '-Admin rights' WHERE upriv_name = '_group_management_';
UPDATE user_privileges SET view_info = 'User can view list of email types & its templates', insert_info = 'User can add new email template in email type module(This is only for developers)', update_info = 'User can update email types & its templates', delete_info = 'User can delete email types & its email templates.' WHERE upriv_name = '_email_template_management_';
UPDATE user_privileges SET view_info = 'User can view the letter template list', insert_info = 'User can add the new letter template', update_info = 'User can update the letter template', delete_info = 'User can delete letter template' WHERE upriv_name = '_letter_template_management_';
UPDATE user_privileges SET view_info = 'User can view the Preference details & cannot edit the details.', insert_info = 'This permission is not applicable', update_info = 'User can update the preference details', delete_info = 'This permission is not applicable' WHERE upriv_name = '_preference_management_';
UPDATE user_privileges SET view_info = 'User can view the Email types list', insert_info = 'User can add new Email Type', update_info = 'User can update Email type', delete_info = 'User can delete Email type' WHERE upriv_name = '_email_type_management_';
UPDATE user_privileges SET view_info = 'Gives the view permission to access the letter setting module', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_letter_setting_management_';
UPDATE user_privileges SET view_info = 'User can view the letter type list inside the letter setting module', insert_info = 'User can add new letter type inside the letter setting module', update_info = 'User can update letter type inside the letter setting module', delete_info = 'User can delete letter type insdie the letter setting module' WHERE upriv_name = '_letter_type_management_';
UPDATE user_privileges SET view_info = 'user can view the list of letter templates under the Letter Type section in the Letter Settings module.', insert_info = 'User can add new letter template under the Letter Type section in the Letter Settings module.', update_info = 'User can update letter template under the Letter Type section in the Letter Settings module.', delete_info = 'User can delete letter templateunder the Letter Type section in the Letter Settings module.' WHERE upriv_name = '_letter_temp_management_';
UPDATE user_privileges SET view_info = 'User can view the assets list ', insert_info = 'User can add the new assets.', update_info = 'user can update the existing assets information', delete_info = 'user can delete the assets .' WHERE upriv_name = '_administrative_assets_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the KRAs module.', insert_info = 'This permission is not applicable.', update_info = 'This permission is not applicable.', delete_info = 'This permission is not applicable.' WHERE upriv_name = '_kra_management_';
UPDATE user_privileges SET view_info = 'User can view the list of sheet info
', insert_info = 'User can add new sheet info', update_info = 'User can update the existing goal sheet info', delete_info = 'User can delete the goal sheet' WHERE upriv_name = '_kra_sheet_management_';
UPDATE user_privileges SET view_info = 'User can view list of assign sheet for rating of all employee', insert_info = 'User can assign sheet for rating to employee', update_info = 'User can update rating', delete_info = 'User can delete Assigned sheet for rating' WHERE upriv_name = '_kra_rating_management_';
UPDATE user_privileges SET view_info = 'user can view his/ her user rating information and can view under reporting user rating', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_kra_user_rating_management_';
UPDATE user_privileges SET view_info = 'User can view his/her own goal setting', insert_info = 'User can add goal settings', update_info = 'Users can set, view, and edit goals for all employees. However, they are not permitted to set, edit, or delete their own goals.', delete_info = 'Users with insert permission can delete goals of junior employees. Users with update permission can delete goals of all employees. However, users are not permitted to delete their own goals.' WHERE upriv_name = '_goal_setting_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Masters module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_master_management_';
UPDATE user_privileges SET view_info = 'User can view list of all the departments', insert_info = 'User can add new department', update_info = 'User can update department', delete_info = 'User can delete the department' WHERE upriv_name = '_department_management_';
UPDATE user_privileges SET view_info = 'User can View the opening list and opening status', insert_info = 'User can Add new openings', update_info = 'User can Edit existing openings', delete_info = 'User can delete the Openings' WHERE upriv_name = '_opening_management_';
UPDATE user_privileges SET view_info = 'User can view the designation list', insert_info = 'User can add new Designation', update_info = 'User can edit designation', delete_info = 'User can delete the Designation' WHERE upriv_name = '_designation_management_';
UPDATE user_privileges SET view_info = 'User can View the Tax deducted at source list', insert_info = 'User can add new Tax deducted at source', update_info = 'User can edit Tax deducted at source', delete_info = 'User can delete the Tax deducted at source' WHERE upriv_name = '_tds_management_';
UPDATE user_privileges SET view_info = 'User can view the the Letter list', insert_info = 'User can Add New letter information', update_info = 'User can Edit letter information', delete_info = 'User can Delete letter information' WHERE upriv_name = '_letter_management_';
UPDATE user_privileges SET view_info = 'User can view the practical Task', insert_info = 'User can Add new practical task', update_info = 'User can Edit Practical Task', delete_info = 'User can Delete practical task' WHERE upriv_name = '_practical_task_management_';
UPDATE user_privileges SET view_info = 'User can view the vendor list', insert_info = 'User can add new vendor', update_info = 'User can Update vendor management', delete_info = 'User can Delete Vendor ' WHERE upriv_name = '_vendor_management_';
UPDATE user_privileges SET view_info = 'User can able to View Resignation Reason list', insert_info = 'User can add new Resignation reason', update_info = 'User can update Resignation Reason & can add/edit the new sub reason ', delete_info = 'User can Delete Resignation  & Sub Resignation Reason' WHERE upriv_name = '_resign_reason_management_';
UPDATE user_privileges SET view_info = 'User can able to see asset list  & Download the Assets Code Pdf', insert_info = 'Users can add assets, manage master assets, assign assets to users, and download asset code PDFs.', update_info = 'user can update assets information', delete_info = 'Users can delete assets and activate assigned assets.' WHERE upriv_name = '_assets_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the I Grade module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_i_grade_management_';
UPDATE user_privileges SET view_info = 'user can view the list of incidents ', insert_info = 'user can add new incident and give ratings to the user ', update_info = 'Users can update incidents and user ratings, and add stakeholders while editing incidents.', delete_info = 'User can Delete the Incidents' WHERE upriv_name = '_incidents_management_';
UPDATE user_privileges SET view_info = 'user can view the list of stakeholders inside update incidents', insert_info = 'user can add the new stakeholders inside update incidents', update_info = 'User can update stakeholders within incidents.', delete_info = 'user can delete the stakeholders inside update incidents' WHERE upriv_name = '_stakeholder_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Time Track module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_time_track_management_';
UPDATE user_privileges SET view_info = 'Users can view their own time tracking records and add forgot card requests.', insert_info = 'Users can view their own time tracking records, as well as all users’ daily and monthly time tracking data. They can submit forgot card requests, access processed data.', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_in_out_time_management_';
UPDATE user_privileges SET view_info = 'User can see forgot card, mispunch list', insert_info = 'Users can add bulk timesheets, submit forgot card and mispunch requests on behalf of other users, and export timesheets for other users.', update_info = 'Users can approve other employees’ forgot card and mispunch requests, view all users’ requests, and apply filters for forgot card and mispunch records. Users are not permitted to approve their own requests', delete_info = 'If user have insert rights then able to delete the request' WHERE upriv_name = '_forgot_cad_miss_punch_';
UPDATE user_privileges SET view_info = 'User can see own hourly report', insert_info = 'This permission is not applicable', update_info = 'User can see all user''s hourly report', delete_info = 'This permission is not applicable' WHERE upriv_name = '_time_track_calender_';
UPDATE user_privileges SET view_info = ' User Can view the time track request list', insert_info = 'Users can add time tracking requests for any user; however, they are not permitted to add requests for themselves.', update_info = 'User Can update the time track request  .', delete_info = 'If user have insert rights then able to delete the request' WHERE upriv_name = '_approve_time_track_';
UPDATE user_privileges SET view_info = 'user can view the employee salary information under the employee edit module ', insert_info = 'This permission is not applicable', update_info = 'User can update the employee salary information under the employee edit module', delete_info = 'This permission is not applicable' WHERE upriv_name = '_employee_salary_information_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Snowflakes module.', insert_info = 'This permission is not applicable.', update_info = 'This permission is not applicable.', delete_info = 'This permission is not applicable.' WHERE upriv_name = '_snowflakes_management_';
UPDATE user_privileges SET view_info = 'Users can view all passwords and share passwords', insert_info = 'User can add passwords', update_info = 'User can update created password', delete_info = 'User can delete the created password' WHERE upriv_name = '_snowflakes_password_management_';
UPDATE user_privileges SET view_info = 'Users can view the group list, filter it by group name, and share passwords.', insert_info = 'User can create group', update_info = 'User can edit created group', delete_info = 'User can Delete the password from group ' WHERE upriv_name = '_snowflakes_group_management_';
UPDATE user_privileges SET view_info = 'User can view all groups in which  the user is involved under the ''All Passwords'' tab.', insert_info = 'user can view all groups in which the user is involved under the ''All Passwords'' tab.', update_info = 'Users can view all groups they are part of under the ‘All Passwords’ tab and edit groups by adding or removing members.', delete_info = 'This permission is not applicable.' WHERE upriv_name = '_snowflakes_all_groups_management_';
UPDATE user_privileges SET view_info = 'User can view the all password tab inside the snowflakes page ', insert_info = 'If the user has insert permission, they can create a password for another user within the Create Snowflakes dialog.', update_info = 'User can update the password inside the all password in  snowflakes page ', delete_info = 'User can delete the password inside the all password in  snowflakes page ' WHERE upriv_name = '_snowflakes_all_passwords_management_';
UPDATE user_privileges SET view_info = 'Grants view permission to access the Document management module.', insert_info = 'This permission is not applicable', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_documents_management_';
UPDATE user_privileges SET view_info = 'User can see NDocs list', insert_info = 'user can add the Ndocs ', update_info = 'User can update the own created Ndocs', delete_info = 'This permission is not applicable
-If admin then access it' WHERE upriv_name = '_ndocs_management_';
UPDATE user_privileges SET view_info = 'Users can see employee documents in profile under employee edit module', insert_info = 'Users can add employee documents in profile under employee edit module', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_employee_document_information_';
UPDATE user_privileges SET view_info = 'Users can view the skill matrix of all the employees', insert_info = 'Users can add the skills ', update_info = 'Users can edit the skills inside Add skills Button', delete_info = 'Users can delete the skills inside Add skills Button' WHERE upriv_name = '_skill_matrix_management_';
UPDATE user_privileges SET view_info = 'Users can view the asset information under the employee details module of an particular employee', insert_info = 'Users can add the asset information under the employee details module of an particular employee', update_info = 'This permission is not applicable', delete_info = 'This permission is not applicable' WHERE upriv_name = '_employee_assets_information_';
UPDATE user_privileges SET view_info = 'Users can view the skill matrix of a particular employee under the employee details module ', insert_info = 'Users can add the skill of a particular employee under the employee details module ', update_info = 'Users can edit the skill of a particular employee under the employee details module ', delete_info = 'Users can delete the skill of a particular employee under the employee details module ' WHERE upriv_name = '_employee_skills_information_';
UPDATE user_privileges SET view_info = 'User can view the status of the employee inside employee module', insert_info = 'User can view the status of the employee', update_info = 'User can Update the status of the employee', delete_info = 'This permission is not applicable.' WHERE upriv_name = '_employee_active_inactive_information_';
UPDATE user_privileges SET view_info = 'User can see the resignation list', insert_info = 'This permission is not applicable', update_info = 'Users can add records for laid-off employees and employees who left without serving the notice period', delete_info = 'This permission is not applicable' WHERE upriv_name = '_resignation_management_';

--------------------------Uploaded in PreLive 2026-04-13  07.00 PM ----------------------------------------
--------------------------Uploaded in Live 2026-04-15  07.00 PM ----------------------------------------

CREATE TABLE leave_balance_audit (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,

    uacc_id INT UNSIGNED NOT NULL,

    start_year YEAR NOT NULL,
    end_year YEAR NOT NULL,

    reason TEXT NOT NULL,

    leave_type TINYINT NOT NULL COMMENT '
        1 = Sick Leave,
        2 = Paid Leave,
        3 = Probation Leave,
        10 = Internship Leave',

    prev_leave_balance DECIMAL(10,2) NOT NULL,
    updated_leave_balance DECIMAL(10,2) NOT NULL,

    created_by INT UNSIGNED NOT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id)
);

ALTER TABLE salary_classes ADD COLUMN scls_is_acid TINYINT(1) DEFAULT 0 AFTER scls_is_active;

--------------------------Uploaded in PreLive 2026-06-23  11.00 AM ----------------------------------------
--------------------------Uploaded in Live 2026-06-24  03.00 PM ----------------------------------------

CREATE TABLE `document_activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `document_id` int NOT NULL COMMENT 'The file or folder on which the action occurred',
  `parent_document_id` int NOT NULL COMMENT 'Folder whose History dialog displays the event',
  `action` enum('created', 'renamed', 'deleted', 'moved') NOT NULL COMMENT 'Document activity type',
  `item_name` varchar(255) NOT NULL,
  `old_item_name` varchar(255) DEFAULT NULL COMMENT 'Previous file or folder name for a rename event',
  `item_type` varchar(20) NOT NULL,
  `source_path` text DEFAULT NULL COMMENT 'Original parent path for a move event',
  `destination_path` text DEFAULT NULL COMMENT 'New parent path for a move event',
  `performed_by` int NOT NULL,
  `target_uacc_id` int DEFAULT NULL COMMENT 'Member added, removed, or whose permission changed',
  `target_permission` enum('owner', 'can_read', 'can_update', 'can_insert') DEFAULT NULL COMMENT 'Permission granted to the affected member',
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_document_id_created_date` (`parent_document_id`, `created_date`),
  KEY `document_id` (`document_id`),
  KEY `target_uacc_id` (`target_uacc_id`)
);

--------------------------Uploaded in PreLive 2026-10-14 11.00 AM ----------------------------------------
--------------------------Uploaded in Live 2026-06-27  05.00 PM ----------------------------------------

ALTER TABLE `leave_master`
ADD COLUMN `leav_delete_reason` TEXT NULL AFTER `leav_is_delete`,
ADD COLUMN `leav_ip_address` VARCHAR(45) NULL DEFAULT NULL AFTER `leav_updated_by`;

--------------------------Uploaded in PreLive 2026-11-24 05.00 PM ----------------------------------------
--------------------------Uploaded in Live 2026-06-27  05.00 PM ----------------------------------------
