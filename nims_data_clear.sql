-- ============================================================================
-- SDL DATA CLEAR SCRIPT
-- ============================================================================
-- Purpose: Clear all user data except admin accounts and related content
-- Safety: Preserves admin users (is_admin = 1) and their roles/privileges
-- ============================================================================

SET NAMES utf8mb4;

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================================
-- 1. DELETE NON-ADMIN USER ACCOUNTS AND RELATED DATA
-- ============================================================================

-- Delete from user_accounts_extrainfo for non-admin users
DELETE FROM user_accounts_extrainfo
WHERE uacc_id IN (
    SELECT uacc_id FROM user_accounts WHERE is_admin = 0
);

-- Delete from user_accounts for non-admin users
DELETE FROM user_accounts WHERE is_admin = 0;

-- ============================================================================
-- 2. DELETE EMPLOYEE-RELATED DATA (except admin)
-- ============================================================================

-- Delete salary master records (non-admin)
DELETE FROM salary_master
WHERE uacc_id IN (
    SELECT uacc_id FROM user_accounts WHERE is_admin = 0
);

-- Delete attendance records (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM attendance
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- Delete leave records (non-admin)
DELETE FROM leave_master
WHERE leav_uacc_id IN (
    SELECT uacc_id FROM user_accounts WHERE is_admin = 0
);

-- Delete timesheet records (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM timesheet
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 3. DELETE PROJECT/TASK DATA (non-admin)
-- ============================================================================

-- Delete task assignments (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM task_assignments
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- Delete projects created by non-admin users - TABLE MAY NOT EXIST
-- DELETE FROM projects
-- WHERE created_by IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 4. DELETE RECRUITMENT DATA (non-admin)
-- ============================================================================

-- Delete job applications (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM job_applications
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- Delete recruitment records created by non-admin - TABLE MAY NOT EXIST
-- DELETE FROM recruitment
-- WHERE created_by IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 5. DELETE ASSET DATA (non-admin)
-- ============================================================================

-- Delete asset assignments (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM asset_assignments
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- Delete assets created by non-admin - TABLE MAY NOT EXIST
-- DELETE FROM assets
-- WHERE created_by IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 6. DELETE FILES/DOCUMENTS (non-admin)
-- ============================================================================

-- Delete document records created by non-admin - TABLE MAY NOT EXIST
-- DELETE FROM documents
-- WHERE uploaded_by IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 7. DELETE RESIGNATION DATA (non-admin)
-- ============================================================================

-- Delete resignation records (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM resignation
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 8. DELETE TRAINING DATA (non-admin)
-- ============================================================================

-- Delete training enrollments (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM training_enrollments
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 9. DELETE PERFORMANCE DATA (non-admin)
-- ============================================================================

-- Delete performance reviews (non-admin) - TABLE MAY NOT EXIST
-- DELETE FROM performance_reviews
-- WHERE uacc_id IN (
--     SELECT uacc_id FROM user_accounts WHERE is_admin = 0
-- );

-- ============================================================================
-- 10. DELETE DEPARTMENTS AND DESIGNATIONS (non-admin created)
-- ============================================================================

-- Note: This is optional - uncomment if you want to clear departments/designations
-- DELETE FROM user_desg WHERE created_by IN (SELECT uacc_id FROM user_accounts WHERE is_admin = 0);
-- DELETE FROM user_dept WHERE created_by IN (SELECT uacc_id FROM user_accounts WHERE is_admin = 0);

-- ============================================================================
-- 11. DELETE CUSTOM ROLES (non-admin created)
-- ============================================================================

-- Delete custom roles created by non-admin users
DELETE FROM new_roles
WHERE created_by IN (
    SELECT uacc_id FROM user_accounts WHERE is_admin = 0
);

-- Delete custom groups created by non-admin users
DELETE FROM user_groups
WHERE created_by IN (
    SELECT uacc_id FROM user_accounts WHERE is_admin = 0
)
AND ugrp_admin = 0; -- Only delete non-admin groups

-- ============================================================================
-- 12. CLEANUP ORPHANED RECORDS
-- ============================================================================

-- Delete orphaned privilege group entries
DELETE FROM user_privilege_groups
WHERE upriv_groups_ugrp_fk NOT IN (SELECT ugrp_id FROM user_groups WHERE is_delete = 0);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- VALIDATION QUERIES
-- ============================================================================

-- Count remaining users (should only be admin)
SELECT 'Remaining users' AS check_name, COUNT(*) AS count
FROM user_accounts WHERE is_admin = 1;

-- Count deleted users
-- ============================================================================
-- PERFORMANCE INDEXES (Time Track / Hourly Report)
-- ============================================================================
-- CREATE INDEX idx_in_out_time_uacc_date ON in_out_time (uacc_id, date);
-- CREATE INDEX idx_in_out_time_date ON in_out_time (date);
-- CREATE INDEX idx_leave_master_uacc_dates ON leave_master (leav_uacc_id, leav_start_date, leav_end_date);
-- CREATE INDEX idx_salary_master_month_year ON salary_master (salm_month_id, salm_year_id);
-- CREATE INDEX idx_user_accounts_active ON user_accounts (uacc_active);

SET FOREIGN_KEY_CHECKS = 1;

TRUNCATE TABLE `in_out_time`;

TRUNCATE TABLE `holiday_master`;

TRUNCATE TABLE `salary_master`;

TRUNCATE TABLE `leave_master`;

TRUNCATE TABLE `working_day_master`;

TRUNCATE TABLE `user_dept`;

TRUNCATE TABLE `user_desg`;
TRUNCATE TABLE `candidate_apply`;
TRUNCATE TABLE `salary_performance_appraisal`;
TRUNCATE TABLE `salary_performance_allowance`;
TRUNCATE TABLE `candidate_feedback`;

TRUNCATE TABLE `questions_mstr`;

TRUNCATE TABLE `question_category_mstr`;


TRUNCATE TABLE `user_privilege_groups`;
TRUNCATE TABLE `user_groups`;
TRUNCATE TABLE `skill_masters`;
TRUNCATE TABLE `user_career`;
TRUNCATE TABLE `leave_details`;
TRUNCATE TABLE `leave_balance_audit`;
TRUNCATE TABLE `new_task_timesheets`;
TRUNCATE TABLE `timesheet_acknowledgements`;

-- ============================================================================
-- 13. TRUNCATE ALL TABLES POPULATED BY nims_dynamic_hrms_data.sql
-- ============================================================================
SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE `options`;
TRUNCATE TABLE `answers_mstr`;
TRUNCATE TABLE `resignation_reasons`;
TRUNCATE TABLE `resignation_sub_reasons`;
TRUNCATE TABLE `practical_task`;
TRUNCATE TABLE `kra_master`;
TRUNCATE TABLE `kra_details`;
TRUNCATE TABLE `kra_contents`;
TRUNCATE TABLE `candidate`;
TRUNCATE TABLE `invite_master`;
TRUNCATE TABLE `user_account_salary`;
TRUNCATE TABLE `tds_deduction`;
TRUNCATE TABLE `tds_locked`;
TRUNCATE TABLE `salary_credited`;
TRUNCATE TABLE `monthly_working_days`;
TRUNCATE TABLE `user_vise_working_days`;
TRUNCATE TABLE `project_master`;
TRUNCATE TABLE `project_sprints`;
TRUNCATE TABLE `task_masters`;
TRUNCATE TABLE `task_assign_users`;
TRUNCATE TABLE `user_kra`;
TRUNCATE TABLE `user_kra_rating`;
TRUNCATE TABLE `cost_settings`;
-- Tables populated for Admin Settings -> Assets (assets_master) and its related child tables
TRUNCATE TABLE `assets_stock_master`;
TRUNCATE TABLE `assets_attribute_master`;
TRUNCATE TABLE `assets_master`;
TRUNCATE TABLE `assets_user_masters`;
TRUNCATE TABLE `assets_manage_masters`;
TRUNCATE TABLE `assets_main_masters`;
TRUNCATE TABLE `vendor_managements`;
TRUNCATE TABLE `password_group`;
TRUNCATE TABLE `password_group_users`;
TRUNCATE TABLE `passwords`;
TRUNCATE TABLE `password_favourites`;
TRUNCATE TABLE `password_shares`;
-- TRUNCATE TABLE `user_group_users`;
TRUNCATE TABLE `skill_user_masters`;
TRUNCATE TABLE `resignation_master`;
TRUNCATE TABLE `assign_snowflakes_user`;
TRUNCATE TABLE `work_expierance_mstr`;
TRUNCATE TABLE `education_qualification_mstr`;
TRUNCATE TABLE `salary_classes`;

--  Records with ugrpu_ugrp_fk = 1 will remain untouched. All other records will be deleted. The table structure will remain unchanged.
DELETE FROM user_group_users
WHERE ugrpu_ugrp_fk <> 1
   OR ugrpu_ugrp_fk IS NULL;



UPDATE `user_accounts` SET `uacc_email` = 'sdladmin@gmail.com', `uacc_username` = 'sdladmin@gmail.com', `first_name` = 'SDL' WHERE `user_accounts`.`uacc_id` = 171;

UPDATE `preferences` SET `SMTP_from_name` = 'SDL', `smtp_reply_mail` = 'sdlsmtp@gmail.com', `SMTP_username` = 'sdlsmtp@gmail.com', `SMTP_password` = 'sdegipcgujyjchrklmtg', `access_key` = 'HTIAJMLRC2MPKAUXH42A', `secret_key` = '63L2PQ3hbHHHwlOb9gVplbAgSMxqw+vZ0s2Ed8mO', `bucket_name` = 'sdl-buc', `cron_code` = 'sdl' WHERE `preferences`.`pref_id` = 1;

UPDATE `organization` SET `company_name` = 'SDL', `street_line_1` = '2624 Kitsap Ct', `street_line_2` = 'Floor 2', `city` = 'Santa Clara', `state` = 'California', `pin_code` = '95051', `organization_website` = 'www.sdlinfo.com', `primary_email` = 'test@sdlinfo.com', `account_email` = 'sdlinfok@gmail.com', `pan_card` = 'ARAPL1234C', `service_tax_number` = 'EPSGTE56NSD001', `organization_bank_name` = 'BOA', `organization_bank_branch` = 'Citibank', `hr_email` = 'sdlhr@gmail.com', `hr_name` = 'Olivia Bennett', `hr_contact_no` = '+1 (202) 555-0101' , `organization_logo` = 'sdl_logo.png' WHERE `organization`.`id` = 1;

UPDATE `user_accounts_extrainfo` SET `uacc_ext_bank_username` = 'SDL ADMIN', `uacc_ext_bank_name` = 'Capital One Bank', `uacc_ext_bank_isfc_code` = 'CISS6059668', `uacc_ext_contact_no1` = '6955487421', `uacc_ext_designation` = '1' WHERE `user_accounts_extrainfo`.`uacc_ext_id` = 81;

ALTER TABLE `candidate` CHANGE `cand_contact_no_1` `cand_contact_no_1` VARCHAR(255) NULL DEFAULT NULL;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- VALIDATION QUERIES
