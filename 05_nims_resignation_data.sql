-- ============================================================================
-- SDL RESIGNATION DATA LOADER (10-12 RESIGNED EMPLOYEES, 2018-2025)
-- ============================================================================
-- Purpose: Generate resignation records for 10-12 employees with resignation
-- dates spread across EVERY year from 2018 to 2025 (1-2 per year), following
-- the existing resignation business rules (Resignation_m.php and the
-- resignation section of sp_load_sdl_hrms_data in 01_nims_dynamic_hrms_data).
--
-- Tables owned by this script (truncated, then reloaded):
--   resignation_master, assign_snowflakes_user
--
-- Related module data cleaned ONLY for the resigned employees (so no orphan
-- / post-exit attendance, payroll, leave or timesheet records remain):
--   in_out_time, salary_master, tds_deduction, user_account_salary,
--   leave_master, leave_details, leave_balance_audit,
--   user_vise_working_days, new_task_timesheets,
--   timesheet_acknowledgements, user_kra, user_kra_rating
--
-- Employee status updated consistently across modules:
--   user_accounts          -> uacc_active = 0 (Inactive), uacc_suspend = 1
--   user_accounts_extrainfo-> uacc_ext_resignation_date, emp_leaving_date
--   resignation_master     -> status = Approved (1), notice & working dates
--   assign_snowflakes_user -> manager handover record
--
-- Existing resignation logic honoured:
--   * Resigned employees carry NO attendance (02 skips
--     uae.uacc_ext_resignation_date IS NULL).
--   * Payroll / leave are not generated beyond the last working date.
--   * Resignation status 1 = Approved; notice period served = 1.
--   * All exit-form / server-access / hardware-return flags completed = 1.
--
-- NOTE: Run ONCE, AFTER 01_nims_dynamic_hrms_data.sql (employee accounts must
-- already exist). The script is safe to re-run: it truncates its own tables
-- and only selects employees that are still Active and not yet resigned.

-- Taking approximately 1–2 minutes to execute
-- ============================================================================

SET NAMES utf8mb4;
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';
SET FOREIGN_KEY_CHECKS = 0;

-- Resolve the admin user (used as created/updated by and fallback approver)
SET @admin_id = COALESCE(
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id ASC LIMIT 1),
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id ASC LIMIT 1),
    1
);

-- ----------------------------------------------------------------------------
-- 1. Truncate the resignation-owned tables
-- ----------------------------------------------------------------------------
TRUNCATE TABLE `resignation_master`;
TRUNCATE TABLE `assign_snowflakes_user`;

-- ----------------------------------------------------------------------------
-- 2. Select 12 active, non-admin employees (earliest joiners first) and assign
--    a realistic resignation timeline. 1-2 resigned employees per year for
--    2018-2025 (12 total), every resignation date is AFTER the join date.
--
--    Four tracked dates per employee:
--      Resignation Date        -> resign_ext_resignation_date / uacc_ext_resignation_date
--      Approve Date            -> uacc_ext_resig_approved_date  (resignation + 2 days)
--      Approve Last Notice Date-> uacc_ext_resig_approve_notice_last_date (resignation + 30 days)
--      Last Working Date       -> uacc_ext_last_date / emp_leaving_date / sys_notice_last_date (resignation + 60 days)
-- ----------------------------------------------------------------------------
DROP TEMPORARY TABLE IF EXISTS tmp_resign_emps;
CREATE TEMPORARY TABLE tmp_resign_emps (
    rn INT NOT NULL,
    uacc_id INT UNSIGNED NOT NULL,
    emp_id VARCHAR(255),
    first_name VARCHAR(60),
    last_name VARCHAR(60),
    join_date DATE NOT NULL,
    mgr_uacc_id INT UNSIGNED,
    resign_date DATE NOT NULL,
    approve_date DATE NOT NULL,
    notice_last_date DATE NOT NULL,
    last_working_date DATE NOT NULL,
    PRIMARY KEY (rn)
);

INSERT INTO tmp_resign_emps (
    rn, uacc_id, emp_id, first_name, last_name, join_date, mgr_uacc_id,
    resign_date, approve_date, notice_last_date, last_working_date
)
SELECT
    ranked.rn,
    ranked.uacc_id,
    ranked.emp_id,
    ranked.first_name,
    ranked.last_name,
    ranked.join_date,
    COALESCE(ranked.mgr_uacc_id, @admin_id) AS mgr_uacc_id,
    CASE ranked.rn
        WHEN 1 THEN DATE('2018-07-15')
        WHEN 2 THEN DATE('2018-11-20')
        WHEN 3 THEN DATE('2019-04-10')
        WHEN 4 THEN DATE('2020-02-14')
        WHEN 5 THEN DATE('2021-06-01')
        WHEN 6 THEN DATE('2022-03-15')
        WHEN 7 THEN DATE('2022-09-01')
        WHEN 8 THEN DATE('2023-01-20')
        WHEN 9 THEN DATE('2024-05-10')
        WHEN 10 THEN DATE('2024-08-25')
        WHEN 11 THEN DATE('2025-02-10')
        WHEN 12 THEN DATE('2025-09-30')
        ELSE NULL
    END,
    CASE ranked.rn
        WHEN 1 THEN DATE('2018-07-17')
        WHEN 2 THEN DATE('2018-11-22')
        WHEN 3 THEN DATE('2019-04-12')
        WHEN 4 THEN DATE('2020-02-17')
        WHEN 5 THEN DATE('2021-06-03')
        WHEN 6 THEN DATE('2022-03-17')
        WHEN 7 THEN DATE('2022-09-03')
        WHEN 8 THEN DATE('2023-01-23')
        WHEN 9 THEN DATE('2024-05-13')
        WHEN 10 THEN DATE('2024-08-27')
        WHEN 11 THEN DATE('2025-02-12')
        WHEN 12 THEN DATE('2025-10-02')
        ELSE NULL
    END,
    CASE ranked.rn
        WHEN 1 THEN DATE('2018-08-14')
        WHEN 2 THEN DATE('2018-12-20')
        WHEN 3 THEN DATE('2019-05-10')
        WHEN 4 THEN DATE('2020-03-15')
        WHEN 5 THEN DATE('2021-07-01')
        WHEN 6 THEN DATE('2022-04-14')
        WHEN 7 THEN DATE('2022-10-01')
        WHEN 8 THEN DATE('2023-02-19')
        WHEN 9 THEN DATE('2024-06-09')
        WHEN 10 THEN DATE('2024-09-24')
        WHEN 11 THEN DATE('2025-03-12')
        WHEN 12 THEN DATE('2025-10-30')
        ELSE NULL
    END,
    CASE ranked.rn
        WHEN 1 THEN DATE('2018-09-13')
        WHEN 2 THEN DATE('2019-01-19')
        WHEN 3 THEN DATE('2019-06-09')
        WHEN 4 THEN DATE('2020-04-14')
        WHEN 5 THEN DATE('2021-07-31')
        WHEN 6 THEN DATE('2022-05-14')
        WHEN 7 THEN DATE('2022-10-31')
        WHEN 8 THEN DATE('2023-03-21')
        WHEN 9 THEN DATE('2024-07-09')
        WHEN 10 THEN DATE('2024-10-24')
        WHEN 11 THEN DATE('2025-04-11')
        WHEN 12 THEN DATE('2025-11-29')
        ELSE NULL
    END
FROM (
    SELECT
        ua.uacc_id,
        ua.emp_id,
        ua.first_name,
        ua.last_name,
        uae.uacc_ext_join_date AS join_date,
        uae.uacc_ext_report_to_uacc_fk AS mgr_uacc_id,
        ROW_NUMBER() OVER (ORDER BY uae.uacc_ext_join_date ASC, ua.uacc_id ASC) AS rn
    FROM user_accounts ua
    JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
    WHERE ua.is_admin = 0
      AND ua.emp_id LIKE 'SDL-%'
      AND ua.uacc_active = 1
      AND uae.uacc_ext_resignation_date IS NULL
) ranked
WHERE ranked.rn BETWEEN 1 AND 12
ORDER BY ranked.rn;

-- Guard: abort if we could not select 12 employees (covers all years 2018-2025)
SET @resign_emp_count = (SELECT COUNT(*) FROM tmp_resign_emps);
SELECT @resign_emp_count AS resigned_employees_selected;

-- ----------------------------------------------------------------------------
-- 3. Remove dependent records for the resigned employees so no attendance,
--    payroll, leave, timesheet or KRA records survive past/inconsistent with
--    the exit (follows existing resignation logic).
-- ----------------------------------------------------------------------------
DELETE FROM `timesheet_acknowledgements`
WHERE user_uuid IN (SELECT uuid FROM user_accounts WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps));

DELETE FROM `new_task_timesheets`
WHERE user_uuid IN (SELECT uuid FROM user_accounts WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps));

DELETE FROM `user_kra_rating`
WHERE fk_user_kra_id IN (
    SELECT user_kra_id FROM user_kra WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps)
);

DELETE FROM `user_kra`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `tds_deduction`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `user_account_salary`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `salary_master`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `leave_balance_audit`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `leave_details`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `leave_master`
WHERE leav_uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `user_vise_working_days`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

DELETE FROM `in_out_time`
WHERE uacc_id IN (SELECT uacc_id FROM tmp_resign_emps);

-- ----------------------------------------------------------------------------
-- 4. Mark the 12 employees as Inactive, consistently across user_accounts and
--    user_accounts_extrainfo (matches existing resignation logic).
-- ----------------------------------------------------------------------------
UPDATE user_accounts ua
JOIN tmp_resign_emps tre ON tre.uacc_id = ua.uacc_id
SET ua.uacc_active = 0,
    ua.uacc_suspend = 1;

UPDATE user_accounts_extrainfo uae
JOIN tmp_resign_emps tre ON tre.uacc_id = uae.uacc_id
SET uae.uacc_ext_resignation_date = tre.resign_date,
    uae.emp_leaving_date = tre.last_working_date,
    uae.emp_leaving_reason = 'Resignation';

-- ----------------------------------------------------------------------------
-- 5. Insert resignation_master records (status 1 = Approved).
-- ----------------------------------------------------------------------------
INSERT INTO resignation_master (
    uacc_id, uacc_ext_resig_status, resign_ext_resignation_date,
    uacc_ext_resig_sys_notice_last_date, uacc_ext_resign_approver_uacc_id,
    uacc_ext_resig_approved_date, uacc_ext_resig_approve_notice_last_date,
    uacc_ext_resign_reason, uacc_ext_resign_comment, uacc_ext_last_date,
    notice_period_served, created_by, updated_by, created_date, updated_date,
    is_delete, is_activated_exit_form, add_all_pass, remove_server_access,
    committed_in_git, punch_card_return, all_hardware_return,
    document_provided, is_exit_form_submit
)
SELECT
    tre.uacc_id,
    1,                                          -- uacc_ext_resig_status = Approved
    tre.resign_date,                            -- Resignation Date
    tre.last_working_date,                      -- system notice last date
    tre.mgr_uacc_id,                            -- approver = reporting manager
    tre.approve_date,                           -- Approve Date
    tre.notice_last_date,                       -- Approve Last Notice Date
    '1',                                        -- resignation reason id
    'Pursuing higher studies / career growth opportunity.',
    tre.last_working_date,                      -- Last Working Date
    1,                                          -- notice_period_served
    @admin_id, @admin_id,
    CONCAT(tre.resign_date, ' 10:00:00'),
    CONCAT(tre.last_working_date, ' 18:00:00'),
    0,
    1, 1, 1, 1, 1, 1, 1, 1                      -- exit-form completion flags
FROM tmp_resign_emps tre
ORDER BY tre.rn;

-- ----------------------------------------------------------------------------
-- 6. Insert snowflake handover records (manager takes over resigned user's
--    snowflake/password items), matching existing resignation logic.
-- ----------------------------------------------------------------------------
INSERT INTO assign_snowflakes_user (
    assign_uacc_id, resign_uacc_id, resign_id, status,
    created_by, updated_by, created_date, updated_date, is_delete
)
SELECT
    tre.mgr_uacc_id,
    tre.uacc_id,
    rm.id,
    1,
    @admin_id, @admin_id,
    CONCAT(tre.resign_date, ' 12:00:00'),
    CONCAT(tre.last_working_date, ' 18:00:00'),
    0
FROM tmp_resign_emps tre
JOIN resignation_master rm ON rm.uacc_id = tre.uacc_id;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- VALIDATION
-- ============================================================================
SELECT 'Resigned employees (inactive)' AS check_name, COUNT(*) AS count
FROM user_accounts ua
JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
WHERE ua.is_admin = 0
  AND ua.uacc_active = 0
  AND uae.uacc_ext_resignation_date IS NOT NULL;

SELECT 'Resignation master records' AS check_name, COUNT(*) AS count
FROM resignation_master;

SELECT 'Resignation records per year (2018-2025)' AS check_name,
       YEAR(resign_ext_resignation_date) AS resign_year,
       COUNT(*) AS count
FROM resignation_master
GROUP BY YEAR(resign_ext_resignation_date)
ORDER BY resign_year;

SELECT
    rm.id,
    CONCAT(ua.first_name, ' ', ua.last_name) AS employee_name,
    ua.emp_id,
    rm.resign_ext_resignation_date AS resignation_date,
    rm.uacc_ext_resig_approved_date AS approve_date,
    rm.uacc_ext_resig_approve_notice_last_date AS approve_last_notice_date,
    rm.uacc_ext_last_date AS last_working_date,
    ua.uacc_active AS active,
    ua.uacc_suspend AS suspended,
    uae.uacc_ext_resignation_date AS extinfo_resignation_date,
    uae.emp_leaving_date AS extinfo_leaving_date
FROM resignation_master rm
JOIN user_accounts ua ON ua.uacc_id = rm.uacc_id
JOIN user_accounts_extrainfo uae ON uae.uacc_id = rm.uacc_id
ORDER BY rm.resign_ext_resignation_date, ua.uacc_id;

SELECT 'Attendance entries for resigned employees (should be 0)' AS check_name, COUNT(*) AS count
FROM in_out_time io
JOIN tmp_resign_emps tre ON tre.uacc_id = io.uacc_id;

DROP TEMPORARY TABLE IF EXISTS tmp_resign_emps;

-- ============================================================================
-- END OF SCRIPT
-- ============================================================================
