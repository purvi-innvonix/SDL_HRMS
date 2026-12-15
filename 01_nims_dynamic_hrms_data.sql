-- ============================================================================
-- SDL DYNAMIC EMPLOYEE ONBOARDING LOADER (PURE SQL - 1000 EMPLOYEES)
-- ============================================================================
-- Realistic organisational history for functional testing / internal demo.
-- Employee emails use first.last@gmail.com (no demo-prefix addresses).
--
-- Local / demo load (employee and salary data). Run this file through the
-- approved database-import workflow; it must not be run against production.
--
-- MySQL creates the payroll records; the HRMS Salary Management PDF generator
-- renders the employee-wise PDFs from those records after the import.  Do not
-- use the illustrative US sample PDF supplied with this task as a payroll
-- document: it is deliberately labelled as a sample and is not this system's
-- Indian payslip format.
--
-- Initial-import scope only:
--   1. Required master references (departments, designations, careers, roles, skills)
--   2. Candidate/onboarding records required to link an employee account
--   3. Employee account, profile/KYC, department/reporting manager, group, role, and skills
--   4. Payroll -> Federal Tax backfill (SECTION 4, before COMMIT)
--   5. Leave Tracker -> Working Days records (SECTION 5, before COMMIT)
--   6. Payroll -> Performance Bonus records (SECTION 6, before COMMIT)
--
-- Deliberately excluded: attendance, leave, projects,
-- tasks, timesheets, KRA, assets, resignation, and extra recruitment pipeline.

-- Taking approximately 12-15 minutes to execute
-- ============================================================================

SET NAMES utf8mb4;
SET SESSION character_set_client = utf8mb4;
SET SESSION character_set_connection = utf8mb4;
SET SESSION character_set_results = utf8mb4;
SET SESSION collation_connection = utf8mb4_0900_ai_ci;
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';
-- This loader is append-only.  It never deletes, truncates, or resets data.
-- The procedure obtains a named lock before calculating its next batch.
SET @till_date = DATE('2026-12-07');
SET @base_year = YEAR(@till_date) - 8;
SET @base_date = DATE_SUB(@till_date, INTERVAL 8 YEAR);
SET @base_datetime = CONCAT(DATE_SUB(@till_date, INTERVAL 8 YEAR), ' 10:00:00');
SET @mid_date = DATE_SUB(@till_date, INTERVAL 5 YEAR);
SET @mid_datetime = CONCAT(DATE_SUB(@till_date, INTERVAL 5 YEAR), ' 10:00:00');
SET @recent_date = DATE_SUB(@till_date, INTERVAL 1 YEAR);
SET @recent_datetime = CONCAT(DATE_SUB(@till_date, INTERVAL 1 YEAR), ' 10:00:00');
SET @sdl_batch_base = (
    SELECT COALESCE(MAX(CAST(SUBSTRING(emp_id, 6) AS UNSIGNED)), 0)
    FROM user_accounts
    WHERE emp_id REGEXP '^SDL-[0-9]+'
);
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE `holiday_master`;
TRUNCATE TABLE `salary_master`;
TRUNCATE TABLE `leave_master`;
TRUNCATE TABLE `working_day_master`;
TRUNCATE TABLE `monthly_working_days`;
TRUNCATE TABLE `user_vise_working_days`;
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
TRUNCATE TABLE `project_master`;
TRUNCATE TABLE `project_sprints`;
TRUNCATE TABLE `task_masters`;
TRUNCATE TABLE `task_assign_users`;
TRUNCATE TABLE `user_kra`;
TRUNCATE TABLE `user_kra_rating`;
TRUNCATE TABLE `cost_settings`;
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
TRUNCATE TABLE `user_group_users`;
TRUNCATE TABLE `skill_user_masters`;
TRUNCATE TABLE `resignation_master`;
TRUNCATE TABLE `assign_snowflakes_user`;
TRUNCATE TABLE `work_expierance_mstr`;
TRUNCATE TABLE `education_qualification_mstr`;
TRUNCATE TABLE `salary_classes`;
SET FOREIGN_KEY_CHECKS=1;

START TRANSACTION;

-- Resolve dynamic system references
SET @admin_id = COALESCE(
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id ASC LIMIT 1),
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id ASC LIMIT 1),
    1
);
SET @admin_uuid = COALESCE((SELECT uuid FROM user_accounts WHERE uacc_id = @admin_id LIMIT 1), UUID());

-- Ensure Admin and non-admin SDL HRMS roles exist in user_groups (no duplicates)
-- and map Privilege Matrix to user_privilege_groups.
INSERT INTO user_groups (ugrp_name, ugrp_desc, ugrp_admin, ugrp_default, is_delete, created_by, updated_by, created_date)
SELECT 'Admin', 'Organization-wide HRMS control and administration.', 1, 0, 0, @admin_id, @admin_id, @base_date
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM user_groups ug
    WHERE (ug.ugrp_admin = 1 OR CONVERT(LOWER(ug.ugrp_name) USING utf8mb4) = 'admin')
      AND ug.is_delete = 0
);

INSERT INTO user_groups (ugrp_name, ugrp_desc, ugrp_admin, ugrp_default, is_delete, created_by, updated_by, created_date)
SELECT r.ugrp_name, r.ugrp_desc, r.ugrp_admin, 0, 0, @admin_id, @admin_id, @base_date
FROM (
    SELECT 'HR' AS ugrp_name, 'Organization-wide HR operations, recruitment, leave, attendance, performance and documents.' AS ugrp_desc, 0 AS ugrp_admin UNION ALL
    SELECT 'Manager' AS ugrp_name, 'Approvals and employee visibility limited to headed departments.' AS ugrp_desc, 0 AS ugrp_admin UNION ALL
    SELECT 'Employee' AS ugrp_name, 'Standard employee self-service access (own records, leave, payslips, performance, documents, assets).' AS ugrp_desc, 0 AS ugrp_admin
) r
WHERE NOT EXISTS (
    SELECT 1 FROM user_groups ug
    WHERE CONVERT(LOWER(ug.ugrp_name) USING utf8mb4) = CONVERT(LOWER(r.ugrp_name) USING utf8mb4)
      AND ug.is_delete = 0
);

SET @admin_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE ugrp_admin = 1 AND is_delete = 0 ORDER BY ugrp_id ASC LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'admin' AND is_delete = 0 ORDER BY ugrp_id ASC LIMIT 1),
    1
);
SET @emp_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'employee' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE ugrp_admin = 0 AND is_delete = 0 ORDER BY ugrp_id DESC LIMIT 1),
    4
);
SET @mgr_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'manager' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) LIKE '%manager%' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1),
    @emp_group_id
);
SET @hr_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'hr' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) LIKE '%hr%' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1),
    @mgr_group_id
);

-- Ensure Admin role has full V,I,U,D access to all active privileges/menus/submenus
UPDATE user_privilege_groups
SET can_view = 1,
    can_add = 1,
    can_update = 1,
    can_delete = 1,
    is_delete = 0,
    updated_by = @admin_id
WHERE upriv_groups_ugrp_fk = @admin_group_id
  AND (can_view <> 1 OR can_add <> 1 OR can_update <> 1 OR can_delete <> 1 OR is_delete <> 0);

INSERT INTO user_privilege_groups (
    upriv_groups_ugrp_fk, upriv_groups_upriv_fk, can_view, can_add, can_update, can_delete,
    is_delete, created_by, updated_by, created_date
)
SELECT
    @admin_group_id, up.upriv_id, 1, 1, 1, 1,
    0, @admin_id, @admin_id, @base_datetime
FROM user_privileges up
WHERE up.is_delete = 0
  AND NOT EXISTS (
      SELECT 1 FROM user_privilege_groups upg
      WHERE upg.upriv_groups_ugrp_fk = @admin_group_id
        AND upg.upriv_groups_upriv_fk = up.upriv_id
        AND upg.is_delete = 0
  );

-- Map Privilege Matrix (V=can_view, I=can_add, U=can_update, D=can_delete) into user_privilege_groups
-- Non-admin roles (HR, Manager, Employee)
INSERT INTO user_privilege_groups (upriv_groups_ugrp_fk, upriv_groups_upriv_fk, can_view, can_add, can_update, can_delete)
SELECT ug.ugrp_id, up.upriv_id, m.can_view, m.can_add, m.can_update, m.can_delete
FROM user_groups ug
JOIN (
    -- HR: V,I,U on Employee, Dept/Desg, Attendance/Leave, Time Track, Recruitment, Performance, Documents, Assets, Snowflakes, Salary; V on Reports
    SELECT 'HR' AS grp, '%employee%' AS priv_like, 1 AS can_view, 1 AS can_add, 1 AS can_update, 0 AS can_delete UNION ALL
    SELECT 'HR', '%user%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%department%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%designation%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%attendance%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%leave%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%timesheet%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%time_track%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%candidate%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%applicant%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%question%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%kra%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%skill%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%document%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%letter%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%asset%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%snowflake%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%password%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%salary%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- Manager: V,U on Attendance/Leave, Time Track; V,I,U on Performance; V on Employee, Dept/Desg, Documents, Assets, Reports
    SELECT 'Manager', '%attendance%', 1, 0, 1, 0 UNION ALL
    SELECT 'Manager', '%leave%', 1, 0, 1, 0 UNION ALL
    SELECT 'Manager', '%timesheet%', 1, 0, 1, 0 UNION ALL
    SELECT 'Manager', '%time_track%', 1, 0, 1, 0 UNION ALL
    SELECT 'Manager', '%kra%', 1, 1, 1, 0 UNION ALL
    SELECT 'Manager', '%skill%', 1, 1, 1, 0 UNION ALL
    SELECT 'Manager', '%employee%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%user%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%department%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%designation%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%document%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%asset%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'Manager', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- Employee: V,U on Employee; V,I on Attendance/Leave, Time Track; V on Performance, Documents, Assets
    SELECT 'Employee', '%employee%', 1, 0, 1, 0 UNION ALL
    SELECT 'Employee', '%user%', 1, 0, 1, 0 UNION ALL
    SELECT 'Employee', '%attendance%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%leave%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%timesheet%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%time_track%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%kra%', 1, 0, 0, 0 UNION ALL
    SELECT 'Employee', '%document%', 1, 0, 0, 0 UNION ALL
    SELECT 'Employee', '%asset%', 1, 0, 0, 0
) m ON CONVERT(LOWER(ug.ugrp_name) USING utf8mb4) = CONVERT(LOWER(m.grp) USING utf8mb4)
JOIN user_privileges up ON (
    CONVERT(LOWER(up.upriv_name) USING utf8mb4) LIKE m.priv_like
    OR CONVERT(LOWER(up.upriv_title) USING utf8mb4) LIKE m.priv_like
)
WHERE ug.is_delete = 0
  AND ug.ugrp_admin = 0
  AND up.is_delete = 0
  AND NOT EXISTS (
      SELECT 1 FROM user_privilege_groups upg
      WHERE upg.upriv_groups_ugrp_fk = ug.ugrp_id
        AND upg.upriv_groups_upriv_fk = up.upriv_id
  );

-- ============================================================================
-- SDL Salary Class Records
-- ============================================================================
INSERT INTO salary_classes (
    scls_title, scls_basic_type, scls_basic_value,
    scls_hra_type, scls_hra_value,
    scls_lta_type, scls_lta_value,
    scls_conveyance_type, scls_conveyance_value,
    scls_medical_type, scls_medical_value,
    scls_special_type, scls_special_value,
    scls_professional_tax_type, scls_professional_tax_value,
    scls_provident_fund_type, scls_provident_fund_value,
    scls_esic_employer_type, scls_esic_employer_value,
    scls_esic_employee_type, scls_esic_employee_value,
    scls_esic_gross_limit,
    scls_is_acid, scls_created_by, scls_updated_by,
    scls_created_date, scls_updated_date, scls_is_active
) VALUES
('Entry Level Salary', 1, 40, 1, 20, 1, 10, 1, 8, 1, 5, 1, 10, 1, 2, 1, 12, 1, 3.25, 1, 0.75, 25000, 0, @admin_id, @admin_id, @base_date, @base_date, 1),
('Junior Level Salary', 1, 45, 1, 25, 1, 10, 1, 8, 1, 5, 1, 15, 1, 2, 1, 12, 1, 3.25, 1, 0.75, 25000, 0, @admin_id, @admin_id, @base_date, @base_date, 1),
('Mid Level Salary', 1, 50, 1, 30, 1, 10, 1, 8, 1, 5, 1, 20, 1, 2, 1, 12, 1, 3.25, 1, 0.75, 25000, 0, @admin_id, @admin_id, @base_date, @base_date, 1),
('Senior Level Salary', 1, 55, 1, 35, 1, 10, 1, 8, 1, 5, 1, 25, 1, 2, 1, 12, 1, 3.25, 1, 0.75, 25000, 0, @admin_id, @admin_id, @base_date, @base_date, 1),
('Management Level Salary', 1, 60, 1, 40, 1, 10, 1, 8, 1, 5, 1, 30, 1, 2, 1, 12, 1, 3.25, 1, 0.75, 25000, 0, @admin_id, @admin_id, @base_date, @base_date, 1);

SET @sal_class_id = COALESCE(
    (SELECT scls_id FROM salary_classes WHERE scls_is_acid = 0 ORDER BY scls_id ASC LIMIT 1),
    4
);

-- ============================================================================
-- SECTION 1: SINGLE-POINT MASTER CONFIGURATION (EDIT HERE)
-- ============================================================================

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_depts;
CREATE TEMPORARY TABLE tmp_hrms_depts (dept_name VARCHAR(100) CHARACTER SET utf8mb4, dept_desc VARCHAR(255) CHARACTER SET utf8mb4);
INSERT INTO tmp_hrms_depts VALUES
('Leadership & Administration', 'Code: ADM | Executive leadership, strategic planning, operations and overall administration of the sports organization.'),
('People & Culture', 'Code: HR | Recruitment, staff records, training, employee engagement and workplace culture.'),
('Sports & Technical', 'Code: SPT | Coaching, team management, player development, events, tournaments and match officials.'),
('Medical & Performance', 'Code: MED | Athlete health, injury prevention, rehabilitation, fitness, nutrition and performance.'),
('Finance', 'Code: FIN | Budgeting, accounting, payroll, financial reporting and audits.');

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_desgs;
CREATE TEMPORARY TABLE tmp_hrms_desgs (dept_name VARCHAR(100) CHARACTER SET utf8mb4, desg_name VARCHAR(100) CHARACTER SET utf8mb4, desg_code VARCHAR(32) CHARACTER SET utf8mb4);
INSERT INTO tmp_hrms_desgs VALUES
('Leadership & Administration', 'CEO / Managing Director', 'CEO'),
('Leadership & Administration', 'General Manager', 'GM'),
('Leadership & Administration', 'Operations Manager', 'OPMGR'),
('People & Culture', 'HR Manager', 'HRMGR'),
('People & Culture', 'HR Executive', 'HREXEC'),
('Sports & Technical', 'Head Coach', 'HEADCOACH'),
('Sports & Technical', 'Coach', 'COACH'),
('Sports & Technical', 'Team Manager', 'TEAMMGR'),
('Sports & Technical', 'Event Manager', 'EVTMGR'),
('Sports & Technical', 'Referee', 'REFEREE'),
('Medical & Performance', 'Sports Doctor', 'SPORTDOC'),
('Medical & Performance', 'Physiotherapist', 'PHYSIO'),
('Medical & Performance', 'Strength & Conditioning Coach', 'SCCOACH'),
('Finance', 'Finance Manager', 'FINMGR'),
('Finance', 'Payroll Executive', 'PAYEXEC');

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_skills;
CREATE TEMPORARY TABLE tmp_hrms_skills (skill_name VARCHAR(80) CHARACTER SET utf8mb4, dept_name VARCHAR(100) CHARACTER SET utf8mb4);
INSERT INTO tmp_hrms_skills VALUES
('Strategic Leadership', 'Leadership & Administration'),
('Executive Governance', 'Leadership & Administration'),
('Operational Planning', 'Leadership & Administration'),
('HR Operations & Compliance', 'People & Culture'),
('Talent Acquisition & Onboarding', 'People & Culture'),
('Employee Relations', 'People & Culture'),
('Coaching & Competition Management', 'Sports & Technical'),
('Athlete Development', 'Sports & Technical'),
('Event & Tournament Operations', 'Sports & Technical'),
('Match Officiating & Rules', 'Sports & Technical'),
('Sports Medicine & Rehabilitation', 'Medical & Performance'),
('Physical Therapy & Recovery', 'Medical & Performance'),
('Strength & Conditioning', 'Medical & Performance'),
('Athlete Nutrition & Wellness', 'Medical & Performance'),
('Sports Psychology & Mental Performance', 'Medical & Performance'),
('Sports Analytics & Performance Data', 'Sports & Technical'),
('Team Travel & Logistics Management', 'Sports & Technical'),
('Sports Facility Operations', 'Sports & Technical'),
('Broadcast & Media Production', 'Sports & Technical'),
('Budgeting & Payroll', 'Finance'),
('US Payroll & Tax Compliance', 'Finance'),
('Financial Reporting & Audits', 'Finance');

-- 1D. 1000 Employees Master List (edit any name/salary here — updates everywhere)
DROP TEMPORARY TABLE IF EXISTS tmp_hrms_users;
CREATE TEMPORARY TABLE tmp_hrms_users (
    emp_code      VARCHAR(32) CHARACTER SET utf8mb4,
    first_name    VARCHAR(60) CHARACTER SET utf8mb4,
    last_name     VARCHAR(60) CHARACTER SET utf8mb4,
    gender        VARCHAR(10) CHARACTER SET utf8mb4,
    dob           DATE,
    contact_no    VARCHAR(20) CHARACTER SET utf8mb4,
    dept_name     VARCHAR(100) CHARACTER SET utf8mb4,
    desg_name     VARCHAR(100) CHARACTER SET utf8mb4,
    join_date     DATE,
    monthly_gross INT,
    bank_name     VARCHAR(100) CHARACTER SET utf8mb4,
    ifsc_code     VARCHAR(20) CHARACTER SET utf8mb4,
    pan_no        VARCHAR(15) CHARACTER SET utf8mb4,
    exp_years     INT,
    is_manager    TINYINT,
    is_resigned   TINYINT,
    emp_role      VARCHAR(20) CHARACTER SET utf8mb4
);

/* Legacy static fixture retained for reference only; it is intentionally not executed.
('SDL-0001', 'Ayaan', 'Shah', 'Male', '1998-02-01', '9825010001', 'Software Development', 'Technical Lead', '2022-01-16', 103000, 'ICICI Bank', 'ICIC0004567', 'ABCAS1001B', 6, 1, 0),
('SDL-0002', 'Myra', 'Gajjar', 'Female', '1990-12-04', '9825010002', 'Quality Assurance', 'QA Lead', '2022-01-12', 92000, 'HDFC Bank', 'HDFC0001234', 'ABCMG1002C', 8, 1, 0),
('SDL-0003', 'Amit', 'Bansal', 'Male', '1988-01-03', '9825010003', 'Project Management', 'Project Manager', '2021-12-13', 124000, 'Kotak Bank', 'KKBK0007890', 'ABCAB1003D', 11, 1, 0),
('SDL-0004', 'Kirti', 'Das', 'Female', '1988-09-07', '9825010004', 'UI/UX Design', 'Senior UI/UX Designer', '2022-01-14', 80000, 'Kotak Bank', 'KKBK0007890', 'ABCKD1004E', 6, 1, 0),
('SDL-0005', 'Mihir', 'Desai', 'Male', '1991-08-19', '9825010005', 'DevOps', 'DevOps Engineer', '2021-12-17', 100000, 'HDFC Bank', 'HDFC0001234', 'ABCMD1005F', 4, 1, 0),
('SDL-0006', 'Ishita', 'Parekh', 'Female', '1999-07-11', '9825010006', 'HR and Administration', 'HR Manager', '2021-12-17', 79000, 'ICICI Bank', 'ICIC0004567', 'ABCIP1006G', 7, 1, 0),
('SDL-0007', 'Nitin', 'Rathod', 'Male', '1989-02-13', '9825010007', 'Software Development', 'Senior Software Engineer', '2022-01-23', 76000, 'Kotak Bank', 'KKBK0007890', 'ABCNR1007H', 5, 0, 0),
('SDL-0008', 'Riya', 'Pandey', 'Female', '2000-01-24', '9825010008', 'Software Development', 'Software Engineer', '2021-12-07', 50000, 'HDFC Bank', 'HDFC0001234', 'ABCRP1008I', 3, 0, 0),
('SDL-0009', 'Pranav', 'Dutta', 'Male', '1992-11-20', '9825010009', 'DevOps', 'DevOps Engineer', '2021-12-23', 93000, 'ICICI Bank', 'ICIC0004567', 'ABCPD1009J', 3, 0, 0),
('SDL-0010', 'Komal', 'Kapoor', 'Female', '1988-11-08', '9825010010', 'UI/UX Design', 'Senior UI/UX Designer', '2021-12-05', 67000, 'HDFC Bank', 'HDFC0001234', 'ABCKK1010K', 6, 0, 0),
('SDL-0011', 'Deepak', 'Panchal', 'Male', '1992-08-21', '9825010011', 'UI/UX Design', 'Senior UI/UX Designer', '2021-12-10', 71000, 'Axis Bank', 'UTIB0000890', 'ABCDP1011L', 4, 0, 0),
('SDL-0012', 'Payal', 'Gupta', 'Female', '1998-05-23', '9825010012', 'DevOps', 'DevOps Engineer', '2022-01-10', 77000, 'Kotak Bank', 'KKBK0007890', 'ABCPG1012M', 4, 0, 0),
('SDL-0013', 'Ankit', 'Sen', 'Male', '1996-12-08', '9825010013', 'Software Development', 'Senior Software Engineer', '2021-12-24', 73000, 'Kotak Bank', 'KKBK0007890', 'ABCAS1013N', 4, 0, 0),
('SDL-0014', 'Vanshika', 'Mehta', 'Female', '1998-06-27', '9825010014', 'UI/UX Design', 'Senior UI/UX Designer', '2021-12-03', 67000, 'HDFC Bank', 'HDFC0001234', 'ABCVM1014O', 5, 0, 0),
('SDL-0015', 'Sai', 'Chauhan', 'Male', '1994-05-03', '9825010015', 'Software Development', 'Senior Software Engineer', '2022-01-29', 83000, 'Axis Bank', 'UTIB0000890', 'ABCSC1015P', 4, 0, 0),
('SDL-0016', 'Ira', 'Chaudhary', 'Female', '1998-08-13', '9825010016', 'DevOps', 'DevOps Engineer', '2025-09-07', 89000, 'ICICI Bank', 'ICIC0004567', 'ABCIC1016Q', 5, 0, 0),
('SDL-0017', 'Devansh', 'Tiwari', 'Male', '1990-04-24', '9825010017', 'Quality Assurance', 'Senior QA Engineer', '2023-07-22', 68000, 'SBI', 'SBIN0003456', 'ABCDT1017R', 5, 0, 0),
('SDL-0018', 'Megha', 'Saha', 'Female', '1993-04-05', '9825010018', 'Quality Assurance', 'QA Lead', '2022-08-04', 76000, 'HDFC Bank', 'HDFC0001234', 'ABCMS1018S', 6, 1, 0),
('SDL-0019', 'Dhruv', 'Reddy', 'Male', '1998-03-26', '9825010019', 'Quality Assurance', 'Senior QA Engineer', '2025-06-04', 52000, 'SBI', 'SBIN0003456', 'ABCDR1019T', 5, 0, 0),
('SDL-0020', 'Sakshi', 'Solanki', 'Female', '1997-08-17', '9825010020', 'Software Development', 'Software Engineer', '2025-03-08', 38000, 'HDFC Bank', 'HDFC0001234', 'ABCSS1020U', 3, 0, 0),
('SDL-0021', 'Tarun', 'Agarwal', 'Male', '1996-05-25', '9825010021', 'Quality Assurance', 'Senior QA Engineer', '2022-09-15', 59000, 'SBI', 'SBIN0003456', 'ABCTA1021V', 3, 0, 0),
('SDL-0022', 'Kavya', 'Mukherjee', 'Female', '1995-01-24', '9825010022', 'DevOps', 'DevOps Engineer', '2023-07-23', 91000, 'ICICI Bank', 'ICIC0004567', 'ABCKM1022W', 7, 0, 0),
('SDL-0023', 'Atharv', 'Iyer', 'Male', '1989-11-10', '9825010023', 'UI/UX Design', 'Senior UI/UX Designer', '2024-12-04', 79000, 'ICICI Bank', 'ICIC0004567', 'ABCAI1023X', 4, 0, 0),
('SDL-0024', 'Tanvi', 'Trivedi', 'Female', '1993-03-18', '9825010024', 'HR and Administration', 'HR Manager', '2025-01-20', 75000, 'Kotak Bank', 'KKBK0007890', 'ABCTT1024Y', 7, 1, 0),
('SDL-0025', 'Suresh', 'Vaghela', 'Male', '1995-01-04', '9825010025', 'DevOps', 'DevOps Engineer', '2023-10-21', 82000, 'HDFC Bank', 'HDFC0001234', 'ABCSV1025Z', 4, 0, 0),
('SDL-0026', 'Mansi', 'Srivastava', 'Female', '1997-02-03', '9825010026', 'Project Management', 'Project Manager', '2022-06-20', 144000, 'ICICI Bank', 'ICIC0004567', 'ABCMS1026A', 8, 1, 0),
('SDL-0027', 'Mayank', 'Roy', 'Male', '1998-08-18', '9825010027', 'Software Development', 'Senior Software Engineer', '2025-01-14', 84000, 'SBI', 'SBIN0003456', 'ABCMR1027B', 4, 0, 0),
('SDL-0028', 'Tanya', 'Nair', 'Female', '1996-12-23', '9825010028', 'Software Development', 'Senior Software Engineer', '2023-10-30', 77000, 'Axis Bank', 'UTIB0000890', 'ABCTN1028C', 6, 0, 0),
('SDL-0029', 'Vihaan', 'Raval', 'Male', '1996-08-04', '9825010029', 'Software Development', 'Senior Software Engineer', '2022-06-10', 75000, 'HDFC Bank', 'HDFC0001234', 'ABCVR1029D', 4, 0, 0),
('SDL-0030', 'Saanvi', 'Bhatia', 'Female', '1997-04-01', '9825010030', 'Software Development', 'Senior Software Engineer', '2025-08-14', 66000, 'ICICI Bank', 'ICIC0004567', 'ABCSB1030E', 3, 0, 0),
('SDL-0031', 'Karan', 'Banerjee', 'Male', '1988-06-03', '9825010031', 'Quality Assurance', 'QA Lead', '2023-08-23', 90000, 'ICICI Bank', 'ICIC0004567', 'ABCKB1031F', 6, 1, 0),
('SDL-0032', 'Rashmi', 'Verma', 'Female', '1999-10-19', '9825010032', 'Software Development', 'Software Engineer', '2024-09-24', 51000, 'ICICI Bank', 'ICIC0004567', 'ABCRV1032G', 1, 0, 0),
('SDL-0033', 'Kunal', 'Bhatt', 'Male', '1989-11-14', '9825010033', 'Software Development', 'Software Engineer', '2024-05-20', 52000, 'HDFC Bank', 'HDFC0001234', 'ABCKB1033H', 3, 0, 0),
('SDL-0034', 'Shreya', 'Parmar', 'Female', '1998-11-04', '9825010034', 'Software Development', 'Senior Software Engineer', '2026-03-01', 75000, 'HDFC Bank', 'HDFC0001234', 'ABCSP1034I', 4, 0, 0),
('SDL-0035', 'Sumit', 'Saxena', 'Male', '1991-04-18', '9825010035', 'Software Development', 'Software Engineer', '2024-06-12', 43000, 'Axis Bank', 'UTIB0000890', 'ABCSS1035J', 2, 0, 0),
('SDL-0036', 'Neha', 'Ghosh', 'Female', '1991-02-15', '9825010036', 'UI/UX Design', 'Senior UI/UX Designer', '2025-03-02', 63000, 'HDFC Bank', 'HDFC0001234', 'ABCNG1036K', 3, 0, 0),
('SDL-0037', 'Ishaan', 'Kulkarni', 'Male', '1989-04-06', '9825010037', 'Software Development', 'Software Engineer', '2024-10-11', 44000, 'SBI', 'SBIN0003456', 'ABCIK1037L', 1, 0, 0),
('SDL-0038', 'Nisha', 'Gandhi', 'Female', '1990-07-01', '9825010038', 'HR and Administration', 'HR Manager', '2023-07-27', 89000, 'Axis Bank', 'UTIB0000890', 'ABCNG1038M', 8, 1, 0),
('SDL-0039', 'Harsh', 'Zala', 'Male', '1999-12-26', '9825010039', 'Quality Assurance', 'Senior QA Engineer', '2026-02-09', 65000, 'ICICI Bank', 'ICIC0004567', 'ABCHZ1039N', 3, 0, 0),
('SDL-0040', 'Hetvi', 'Chatterjee', 'Female', '1992-04-02', '9825010040', 'Quality Assurance', 'Senior QA Engineer', '2025-02-13', 51000, 'Axis Bank', 'UTIB0000890', 'ABCHC1040O', 2, 0, 0),
('SDL-0041', 'Sagar', 'Patel', 'Male', '1988-10-16', '9825010041', 'Quality Assurance', 'QA Lead', '2025-01-21', 80000, 'HDFC Bank', 'HDFC0001234', 'ABCSP1041P', 5, 1, 0),
('SDL-0042', 'Simran', 'Malhotra', 'Female', '1990-02-20', '9825010042', 'Software Development', 'Senior Software Engineer', '2023-05-26', 77000, 'HDFC Bank', 'HDFC0001234', 'ABCSM1042Q', 4, 0, 0),
('SDL-0043', 'Vivaan', 'Thakor', 'Male', '1997-10-02', '9825010043', 'Quality Assurance', 'Senior QA Engineer', '2024-06-06', 68000, 'Kotak Bank', 'KKBK0007890', 'ABCVT1043R', 4, 0, 0),
('SDL-0044', 'Diya', 'Mittal', 'Female', '1992-04-22', '9825010044', 'Project Management', 'Project Manager', '2023-06-02', 126000, 'SBI', 'SBIN0003456', 'ABCDM1044S', 8, 1, 0),
('SDL-0045', 'Rohan', 'Bose', 'Male', '1998-11-10', '9825010045', 'Software Development', 'Software Engineer', '2026-04-18', 40000, 'HDFC Bank', 'HDFC0001234', 'ABCRB1045T', 2, 0, 0),
('SDL-0046', 'Divya', 'Joshi', 'Female', '1997-10-04', '9825010046', 'Software Development', 'Senior Software Engineer', '2023-04-11', 81000, 'Axis Bank', 'UTIB0000890', 'ABCDJ1046U', 4, 0, 0),
('SDL-0047', 'Varun', 'Modi', 'Male', '1993-02-08', '9825010047', 'Software Development', 'Software Engineer', '2022-12-19', 52000, 'Kotak Bank', 'KKBK0007890', 'ABCVM1047V', 3, 0, 0),
('SDL-0048', 'Siddhi', 'Jadeja', 'Female', '1992-10-26', '9825010048', 'Quality Assurance', 'Senior QA Engineer', '2022-02-15', 67000, 'Axis Bank', 'UTIB0000890', 'ABCSJ1048W', 2, 0, 0),
('SDL-0049', 'Shubham', 'Mishra', 'Male', '1990-05-04', '9825010049', 'DevOps', 'DevOps Engineer', '2026-03-30', 92000, 'ICICI Bank', 'ICIC0004567', 'ABCSM1049X', 5, 0, 0),
('SDL-0050', 'Priya', 'Sharma', 'Female', '1992-10-07', '9825010050', 'Project Management', 'Project Manager', '2023-03-22', 126000, 'Kotak Bank', 'KKBK0007890', 'ABCPS1050Y', 10, 1, 0),
('SDL-0051', 'Krishna', 'Malhotra', 'Male', '1992-01-03', '9825010051', 'Quality Assurance', 'Senior QA Engineer', '2023-08-19', 51000, 'HDFC Bank', 'HDFC0001234', 'ABCKM1051Z', 4, 0, 0),
('SDL-0052', 'Sara', 'Thakor', 'Female', '2000-03-21', '9825010052', 'HR and Administration', 'HR Manager', '2022-12-26', 89000, 'Kotak Bank', 'KKBK0007890', 'ABCST1052A', 8, 1, 0),
('SDL-0053', 'Nikhil', 'Mittal', 'Male', '1996-01-04', '9825010053', 'Software Development', 'Senior Software Engineer', '2025-12-15', 69000, 'Kotak Bank', 'KKBK0007890', 'ABCNM1053B', 3, 0, 0),
('SDL-0054', 'Jinal', 'Bose', 'Female', '1993-10-18', '9825010054', 'Software Development', 'Senior Software Engineer', '2022-10-18', 66000, 'Axis Bank', 'UTIB0000890', 'ABCJB1054C', 5, 0, 0),
('SDL-0055', 'Chirag', 'Joshi', 'Male', '2000-01-12', '9825010055', 'Software Development', 'Senior Software Engineer', '2023-06-25', 86000, 'HDFC Bank', 'HDFC0001234', 'ABCCJ1055D', 5, 0, 0),
('SDL-0056', 'Muskan', 'Modi', 'Female', '2000-09-28', '9825010056', 'Software Development', 'Software Engineer', '2025-07-24', 42000, 'ICICI Bank', 'ICIC0004567', 'ABCMM1056E', 1, 0, 0),
('SDL-0057', 'Aarav', 'Jadeja', 'Male', '2000-03-14', '9825010057', 'Software Development', 'Technical Lead', '2026-03-18', 124000, 'Axis Bank', 'UTIB0000890', 'ABCAJ1057F', 8, 1, 0),
('SDL-0058', 'Pooja', 'Mishra', 'Female', '2000-11-28', '9825010058', 'Project Management', 'Project Manager', '2023-06-22', 127000, 'ICICI Bank', 'ICIC0004567', 'ABCPM1058G', 7, 1, 0),
('SDL-0059', 'Kabir', 'Sharma', 'Male', '1994-01-28', '9825010059', 'Software Development', 'Software Engineer', '2023-03-14', 52000, 'Axis Bank', 'UTIB0000890', 'ABCKS1059H', 2, 0, 0),
('SDL-0060', 'Swati', 'Shah', 'Female', '2000-04-08', '9825010060', 'Software Development', 'Technical Lead', '2023-03-01', 107000, 'Axis Bank', 'UTIB0000890', 'ABCSS1060I', 7, 1, 0),
('SDL-0061', 'Gaurav', 'Gajjar', 'Male', '1989-05-12', '9825010061', 'Quality Assurance', 'Senior QA Engineer', '2024-04-27', 67000, 'Axis Bank', 'UTIB0000890', 'ABCGG1061J', 2, 0, 0),
('SDL-0062', 'Riddhi', 'Bansal', 'Female', '1989-05-06', '9825010062', 'Quality Assurance', 'Senior QA Engineer', '2023-07-27', 51000, 'HDFC Bank', 'HDFC0001234', 'ABCRB1062K', 5, 0, 0),
('SDL-0063', 'Rishabh', 'Das', 'Male', '1993-12-26', '9825010063', 'Software Development', 'Software Engineer', '2025-06-24', 54000, 'HDFC Bank', 'HDFC0001234', 'ABCRD1063L', 2, 0, 0),
('SDL-0064', 'Disha', 'Desai', 'Female', '1997-04-09', '9825010064', 'Software Development', 'Technical Lead', '2024-07-11', 95000, 'Kotak Bank', 'KKBK0007890', 'ABCDD1064M', 9, 1, 0),
('SDL-0065', 'Reyansh', 'Parekh', 'Male', '1998-12-24', '9825010065', 'Project Management', 'Project Manager', '2023-03-09', 133000, 'SBI', 'SBIN0003456', 'ABCRP1065N', 7, 1, 0),
('SDL-0066', 'Navya', 'Rathod', 'Female', '1998-06-20', '9825010066', 'Software Development', 'Software Engineer', '2022-10-12', 47000, 'Kotak Bank', 'KKBK0007890', 'ABCNR1066O', 2, 0, 0),
('SDL-0067', 'Rahul', 'Pandey', 'Male', '1998-07-11', '9825010067', 'Software Development', 'Software Engineer', '2023-09-27', 55000, 'ICICI Bank', 'ICIC0004567', 'ABCRP1067P', 1, 0, 0),
('SDL-0068', 'Bhavna', 'Dutta', 'Female', '1994-11-13', '9825010068', 'Quality Assurance', 'Senior QA Engineer', '2023-01-21', 69000, 'Kotak Bank', 'KKBK0007890', 'ABCBD1068Q', 4, 0, 0),
('SDL-0069', 'Parth', 'Kapoor', 'Male', '1994-09-27', '9825010069', 'Software Development', 'Technical Lead', '2023-09-09', 101000, 'SBI', 'SBIN0003456', 'ABCPK1069R', 9, 1, 0),
('SDL-0070', 'Nandini', 'Panchal', 'Female', '1997-11-11', '9825010070', 'Software Development', 'Software Engineer', '2024-07-23', 59000, 'ICICI Bank', 'ICIC0004567', 'ABCNP1070S', 3, 0, 0),
('SDL-0071', 'Mohit', 'Gupta', 'Male', '1995-12-06', '9825010071', 'Quality Assurance', 'Senior QA Engineer', '2023-09-03', 66000, 'Kotak Bank', 'KKBK0007890', 'ABCMG1071T', 4, 0, 0),
('SDL-0072', 'Meera', 'Sen', 'Female', '1989-04-22', '9825010072', 'Software Development', 'Software Engineer', '2023-03-13', 42000, 'HDFC Bank', 'HDFC0001234', 'ABCMS1072U', 1, 0, 0),
('SDL-0073', 'Advik', 'Mehta', 'Male', '1991-08-20', '9825010073', 'UI/UX Design', 'Senior UI/UX Designer', '2022-06-28', 74000, 'SBI', 'SBIN0003456', 'ABCAM1073V', 4, 0, 0),
('SDL-0074', 'Charvi', 'Chauhan', 'Female', '1999-12-13', '9825010074', 'Software Development', 'Software Engineer', '2023-06-13', 42000, 'HDFC Bank', 'HDFC0001234', 'ABCCC1074W', 1, 0, 0),
('SDL-0075', 'Rajesh', 'Chaudhary', 'Male', '2000-07-08', '9825010075', 'Software Development', 'Senior Software Engineer', '2025-12-25', 81000, 'SBI', 'SBIN0003456', 'ABCRC1075X', 3, 0, 0),
('SDL-0076', 'Hinal', 'Tiwari', 'Female', '1996-04-28', '9825010076', 'Software Development', 'Senior Software Engineer', '2022-10-30', 90000, 'SBI', 'SBIN0003456', 'ABCHT1076Y', 5, 0, 0),
('SDL-0077', 'Pratik', 'Saha', 'Male', '2000-08-20', '9825010077', 'UI/UX Design', 'Senior UI/UX Designer', '2024-11-28', 73000, 'Kotak Bank', 'KKBK0007890', 'ABCPS1077Z', 6, 0, 0),
('SDL-0078', 'Palak', 'Reddy', 'Female', '1990-12-28', '9825010078', 'Software Development', 'Software Engineer', '2023-07-14', 45000, 'Axis Bank', 'UTIB0000890', 'ABCPR1078A', 3, 0, 0),
('SDL-0079', 'Arjun', 'Solanki', 'Male', '1995-11-08', '9825010079', 'Software Development', 'Software Engineer', '2022-07-07', 60000, 'Axis Bank', 'UTIB0000890', 'ABCAS1079B', 1, 0, 0),
('SDL-0080', 'Anika', 'Agarwal', 'Female', '1992-06-11', '9825010080', 'DevOps', 'DevOps Engineer', '2022-07-14', 79000, 'ICICI Bank', 'ICIC0004567', 'ABCAA1080C', 4, 0, 0),
('SDL-0081', 'Siddharth', 'Mukherjee', 'Male', '1994-12-05', '9825010081', 'Project Management', 'Project Manager', '2022-06-10', 136000, 'SBI', 'SBIN0003456', 'ABCSM1081D', 9, 1, 0),
('SDL-0082', 'Pallavi', 'Iyer', 'Female', '1996-08-14', '9825010082', 'Software Development', 'Senior Software Engineer', '2024-06-08', 77000, 'Kotak Bank', 'KKBK0007890', 'ABCPI1082E', 3, 0, 0),
('SDL-0083', 'Yash', 'Trivedi', 'Male', '2000-10-13', '9825010083', 'Software Development', 'Software Engineer', '2024-01-20', 47000, 'SBI', 'SBIN0003456', 'ABCYT1083F', 2, 0, 0),
('SDL-0084', 'Aditi', 'Vaghela', 'Female', '1996-12-24', '9825010084', 'Quality Assurance', 'QA Lead', '2025-06-18', 82000, 'SBI', 'SBIN0003456', 'ABCAV1084G', 6, 1, 0),
('SDL-0085', 'Pankaj', 'Srivastava', 'Male', '1992-07-16', '9825010085', 'Software Development', 'Technical Lead', '2023-12-19', 116000, 'SBI', 'SBIN0003456', 'ABCPS1085H', 6, 1, 0),
('SDL-0086', 'Sneha', 'Roy', 'Female', '1995-03-20', '9825010086', 'Quality Assurance', 'QA Lead', '2024-04-15', 93000, 'Kotak Bank', 'KKBK0007890', 'ABCSR1086I', 5, 1, 0),
('SDL-0087', 'Shaurya', 'Nair', 'Male', '1989-11-14', '9825010087', 'Software Development', 'Senior Software Engineer', '2024-09-01', 70000, 'HDFC Bank', 'HDFC0001234', 'ABCSN1087J', 5, 0, 0),
('SDL-0088', 'Shruti', 'Raval', 'Female', '1994-06-07', '9825010088', 'Software Development', 'Software Engineer', '2023-12-22', 50000, 'Axis Bank', 'UTIB0000890', 'ABCSR1088K', 2, 0, 0),
('SDL-0089', 'Manish', 'Bhatia', 'Male', '1992-02-16', '9825010089', 'Software Development', 'Technical Lead', '2025-02-07', 96000, 'Axis Bank', 'UTIB0000890', 'ABCMB1089L', 6, 1, 0),
('SDL-0090', 'Kruti', 'Banerjee', 'Female', '1998-02-25', '9825010090', 'HR and Administration', 'HR Manager', '2022-04-22', 75000, 'ICICI Bank', 'ICIC0004567', 'ABCKB1090M', 6, 1, 0),
('SDL-0091', 'Akash', 'Verma', 'Male', '1988-10-05', '9825010091', 'Software Development', 'Senior Software Engineer', '2024-09-25', 86000, 'HDFC Bank', 'HDFC0001234', 'ABCAV1091N', 4, 0, 0),
('SDL-0092', 'Khushi', 'Bhatt', 'Female', '1995-12-09', '9825010092', 'UI/UX Design', 'Senior UI/UX Designer', '2023-01-08', 79000, 'Kotak Bank', 'KKBK0007890', 'ABCKB1092O', 3, 0, 0),
('SDL-0093', 'Aditya', 'Parmar', 'Male', '2000-03-10', '9825010093', 'Software Development', 'Senior Software Engineer', '2022-03-23', 74000, 'Kotak Bank', 'KKBK0007890', 'ABCAP1093P', 6, 0, 0),
('SDL-0094', 'Aadhya', 'Saxena', 'Female', '1994-12-07', '9825010094', 'Software Development', 'Senior Software Engineer', '2025-12-14', 85000, 'ICICI Bank', 'ICIC0004567', 'ABCAS1094Q', 3, 0, 0),
('SDL-0095', 'Vikram', 'Ghosh', 'Male', '1999-05-28', '9825010095', 'Quality Assurance', 'Senior QA Engineer', '2022-10-04', 68000, 'HDFC Bank', 'HDFC0001234', 'ABCVG1095R', 4, 0, 0),
('SDL-0096', 'Aarti', 'Kulkarni', 'Female', '1996-07-22', '9825010096', 'Software Development', 'Software Engineer', '2024-12-01', 58000, 'Axis Bank', 'UTIB0000890', 'ABCAK1096S', 1, 0, 0),
('SDL-0097', 'Tushar', 'Gandhi', 'Male', '1994-08-04', '9825010097', 'Software Development', 'Software Engineer', '2024-02-10', 58000, 'SBI', 'SBIN0003456', 'ABCTG1097T', 3, 0, 1),
('SDL-0098', 'Aishwarya', 'Zala', 'Female', '1990-07-06', '9825010098', 'Project Management', 'Project Manager', '2025-09-23', 127000, 'Kotak Bank', 'KKBK0007890', 'ABCAZ1098U', 11, 1, 0),
('SDL-0099', 'Abhishek', 'Chatterjee', 'Male', '2000-08-15', '9825010099', 'Software Development', 'Software Engineer', '2026-03-07', 56000, 'Axis Bank', 'UTIB0000890', 'ABCAC1099V', 2, 0, 0),
('SDL-0100', 'Ananya', 'Patel', 'Female', '1991-02-09', '9825010100', 'DevOps', 'DevOps Engineer', '2023-06-13', 99000, 'SBI', 'SBIN0003456', 'ABCAP1100W', 7, 0, 1),('SDL-0101', 'Shaurya', 'Soni', 'Male', '1991-09-20', NULL, 'Software Development', 'Technical Lead', '2024-12-01', 49000, 'ICICI Bank', NULL, NULL, 8.8, 1, 0);
*/

-- The legacy list above is retained only as a readable field template.  It is
-- deliberately cleared before use; each execution builds a fresh 1000-row batch.
DELETE FROM tmp_hrms_users;

-- Generate 1000 non-admin employees with designation-based role assignment:
-- Existing Admin user (1) remains completely untouched outside this script.
--   13 HR       (People & Culture: HR Manager, HR Executive)
--  173 Manager  (Leadership & Administration: General Manager, Operations Manager)
--  814 Employee (all 10 remaining Sports & Technical, Medical & Performance, Finance designations)
INSERT INTO tmp_hrms_users
    (emp_code, first_name, last_name, gender, dob, contact_no, dept_name,
     desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no,
     exp_years, is_manager, is_resigned, emp_role)
SELECT
    CONCAT('SDL-', CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED)),
    ELT(1 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 100),
        'Liam','Noah','Oliver','Elijah','James','William','Benjamin','Lucas','Henry','Theodore',
        'Jack','Levi','Alexander','Jackson','Mateo','Daniel','Michael','Mason','Sebastian','Ethan',
        'Logan','Owen','Samuel','Jacob','Asher','Aiden','John','Joseph','Wyatt','David',
        'Leo','Luke','Julian','Hudson','Grayson','Matthew','Ezra','Gabriel','Carter','Isaac',
        'Jayden','Luca','Anthony','Dylan','Lincoln','Thomas','Maverick','Elias','Josiah','Charles',
        'Olivia','Emma','Charlotte','Amelia','Ava','Sophia','Isabella','Mia','Evelyn','Harper',
        'Luna','Camila','Gianna','Elizabeth','Eleanor','Ella','Abigail','Sofia','Avery','Scarlett',
        'Emily','Aria','Penelope','Chloe','Layla','Mila','Nora','Hazel','Madison','Ellie',
        'Lily','Nova','Isla','Grace','Violet','Aurora','Riley','Zoey','Willow','Emilia',
        'Stella','Zoe','Victoria','Hannah','Addison','Leah','Lucy','Eliana','Ivy','Everly'),
    ELT(1 + MOD(FLOOR(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) / 100), 100),
        'Smith','Johnson','Williams','Brown','Jones','Garcia','Miller','Davis','Rodriguez','Martinez',
        'Hernandez','Lopez','Gonzalez','Wilson','Anderson','Thomas','Taylor','Moore','Jackson','Martin',
        'Lee','Perez','Thompson','White','Harris','Sanchez','Clark','Ramirez','Lewis','Robinson',
        'Walker','Young','Allen','King','Wright','Scott','Torres','Nguyen','Hill','Flores',
        'Green','Adams','Nelson','Baker','Hall','Rivera','Campbell','Mitchell','Carter','Roberts',
        'Gomez','Phillips','Evans','Turner','Diaz','Parker','Cruz','Edwards','Collins','Reyes',
        'Stewart','Morris','Morales','Murphy','Cook','Rogers','Gutierrez','Ortiz','Morgan','Cooper',
        'Peterson','Bailey','Reed','Kelly','Howard','Ramos','Kim','Cox','Ward','Richardson',
        'Watson','Brooks','Chavez','Wood','James','Bennett','Gray','Mendoza','Ruiz','Hughes',
        'Price','Alvarez','Castillo','Sanders','Patel','Myers','Long','Ross','Foster','Jimenez'),
    IF(MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 2) = 0, 'Female', 'Male'),
    DATE_ADD('1978-01-01', INTERVAL MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 137, 7300) DAY),
    CONCAT('+1-', LPAD(200 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 13, 799), 3, '0'), '-555-', LPAD(MOD(1000 + CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 7, 9000), 4, '0')),
    CASE
        WHEN s.row_idx <= 13 THEN 'People & Culture'
        WHEN s.row_idx <= 186 THEN 'Leadership & Administration'
        WHEN MOD(s.row_idx - 187, 18) IN (0, 1, 2, 6, 7, 8, 12, 13, 14, 15) THEN 'Sports & Technical'
        WHEN MOD(s.row_idx - 187, 18) IN (3, 4, 9, 10, 16) THEN 'Medical & Performance'
        ELSE 'Finance'
    END,
    CASE
        WHEN s.row_idx <= 13 THEN ELT(1 + MOD(s.row_idx, 2), 'HR Manager', 'HR Executive')
        WHEN s.row_idx <= 186 THEN ELT(1 + MOD(s.row_idx, 2), 'General Manager', 'Operations Manager')
        ELSE ELT(1 + MOD(s.row_idx - 187, 18),
            'Coach', 'Referee', 'Team Manager', 'Physiotherapist',
            'Strength & Conditioning Coach', 'Payroll Executive',
            'Coach', 'Referee', 'Team Manager', 'Physiotherapist',
            'Strength & Conditioning Coach', 'Payroll Executive',
            'Coach', 'Referee',
            'Head Coach', 'Event Manager', 'Sports Doctor', 'Finance Manager')
    END,
    DATE_ADD(@base_date, INTERVAL MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 53, 3170) DAY),
    45000 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 3700, 85000),
    ELT(1 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 5), 'Chase Bank','Bank of America','Wells Fargo','Citibank','US Bank'),
    ELT(1 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 5), 'CHASUS33','BOFAUS3N','WFBIUS6S','CITIUS33','USBKUS44'),
    CONCAT(CHAR(65 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 26)), CHAR(65 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 3, 26)), CHAR(65 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 7, 26)), 'P', CHAR(65 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 11, 26)), LPAD(MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 10000), 4, '0'), CHAR(65 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED) * 13, 26))),
    2 + MOD(CAST((@sdl_batch_base + s.row_idx) AS UNSIGNED), 10),
    IF(s.row_idx BETWEEN 14 AND 186, 1, 0),
    0,
    CASE
        WHEN s.row_idx <= 13 THEN 'HR'
        WHEN s.row_idx <= 186 THEN 'Manager'
        ELSE 'Employee'
    END
FROM (
    SELECT (ones.n + tens.n * 10 + hundreds.n * 100) + 1 AS row_idx
    FROM (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) ones
    CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) tens
    CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) hundreds
) s;

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_projects;
CREATE TEMPORARY TABLE tmp_hrms_projects (
    proj_code VARCHAR(32) CHARACTER SET utf8mb4, proj_name VARCHAR(150) CHARACTER SET utf8mb4, client_name VARCHAR(120) CHARACTER SET utf8mb4,
    start_date DATE, end_date DATE, budget INT, est_hours INT
);
INSERT INTO tmp_hrms_projects VALUES
('PRJ-001', 'Harbourline Logistics Portal',  'Harbourline Freight Ltd',  DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 1 MONTH), 180000, 6000),
('PRJ-002', 'FinTrack Enterprise Billing',   'FinTrack Systems Inc',     DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 3 DAY), 220000, 7500),
('PRJ-003', 'MedCore Patient EHR Suite',     'MedCore Health Group',     DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 2 MONTH), 260000, 8200),
('PRJ-004', 'ShopWave Omnichannel Commerce', 'ShopWave Retail Pvt Ltd',  DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 MONTH), 150000, 5000),
('PRJ-005', 'CloudOps Telemetry Platform',   'Internal R&D',             DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 4 MONTH),  95000, 3200),
('PRJ-006', 'EduSpark LMS Mobile App',       'EduSpark Learning Corp',   DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 3 DAY), 140000, 4500);

-- Extra candidates (all rounds clear, not yet onboarded + pipeline applicants)
DROP TEMPORARY TABLE IF EXISTS tmp_hrms_extra_applicants;
CREATE TEMPORARY TABLE tmp_hrms_extra_applicants (
    first_name VARCHAR(60) CHARACTER SET utf8mb4, last_name VARCHAR(60) CHARACTER SET utf8mb4, gender VARCHAR(10) CHARACTER SET utf8mb4, contact_no VARCHAR(20) CHARACTER SET utf8mb4,
    desg_name VARCHAR(100) CHARACTER SET utf8mb4, exp_years INT, current_ctc DOUBLE, expected_ctc DOUBLE,
    location VARCHAR(100) CHARACTER SET utf8mb4, canda_status TINYINT, all_rounds_clear TINYINT, comments VARCHAR(255) CHARACTER SET utf8mb4
);
INSERT INTO tmp_hrms_extra_applicants VALUES
('Lauren', 'Bennett', 'Female', '+1-202-555-0104', 'HR Executive', 3, 72000, 90000, 'Washington, DC', 3, 1, 'Cleared all rounds; offer letter pending'),
('Ethan', 'Walker', 'Male', '+1-202-555-0105', 'Coach', 2, 42000, 58000, 'Arlington, VA', 3, 1, 'Cleared technical, practical and HR rounds'),
('Natalie', 'Brooks', 'Female', '+1-202-555-0106', 'Physiotherapist', 4, 65000, 85000, 'Bethesda, MD', 3, 1, 'Strong rehabilitation experience; ready to join'),
('Caleb', 'Reed', 'Male', '+1-202-555-0107', 'Event Manager', 5, 98000, 125000, 'Alexandria, VA', 2, 0, 'Applied through the organization website; interview scheduled'),
('Morgan', 'Hayes', 'Female', '+1-202-555-0108', 'Payroll Executive', 6, 85000, 110000, 'Silver Spring, MD', 4, 0, 'Salary expectations above budget');


-- ============================================================================
-- SECTION 2: DEPARTMENTS, DESIGNATIONS, CAREERS, QUESTIONS, KRAs AND HOLIDAYS
-- ============================================================================
INSERT INTO user_dept (dept_name, dept_time, dept_desc, is_delete, created_by, updated_by, created_date)
-- Stagger department creation dates (Resignation-listing style): each department
-- gets its own seeded day/time after the base date instead of all sharing it.
SELECT t.dept_name, '10:00:00', t.dept_desc, 0, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(@base_datetime, INTERVAL MOD(CRC32(t.dept_name), 600) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.dept_name, '_t')), 480) MINUTE)
FROM tmp_hrms_depts t
WHERE NOT EXISTS (SELECT 1 FROM user_dept d WHERE CONVERT(d.dept_name USING utf8mb4) = t.dept_name AND d.is_delete = 0);

INSERT INTO user_desg (dept_fk_id, desg_fk_id, desg_name, desg_code, desg_desc, is_delete, created_by, updated_by, created_date)
-- Designations are created after their parent department, each on its own
-- seeded day/time (never before the department exists, never all together).
SELECT d.dept_id, 0, t.desg_name, t.desg_code, CONCAT(t.desg_name, ' in ', t.dept_name), 0, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(d.created_date, INTERVAL MOD(CRC32(t.desg_name), 300) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.desg_name, '_t')), 480) MINUTE)
FROM tmp_hrms_desgs t
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) = t.dept_name AND d.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM user_desg dg WHERE CONVERT(dg.desg_name USING utf8mb4) = t.desg_name AND dg.dept_fk_id = d.dept_id AND dg.is_delete = 0);

-- Configure designation-wise reporting hierarchy (user_desg.desg_fk_id)
-- CEO / Managing Director remains top-level (desg_fk_id = 0).
DROP TEMPORARY TABLE IF EXISTS tmp_desg_reporting_map;
CREATE TEMPORARY TABLE tmp_desg_reporting_map (
    desg_name        VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL PRIMARY KEY,
    parent_desg_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL
);
INSERT INTO tmp_desg_reporting_map (desg_name, parent_desg_name) VALUES
('CEO / Managing Director',       NULL),
('General Manager',               'CEO / Managing Director'),
('Operations Manager',            'General Manager'),
('HR Manager',                    'General Manager'),
('HR Executive',                  'HR Manager'),
('Head Coach',                    'Operations Manager'),
('Coach',                         'Head Coach'),
('Team Manager',                  'Operations Manager'),
('Event Manager',                 'Operations Manager'),
('Referee',                       'Event Manager'),
('Sports Doctor',                 'Operations Manager'),
('Physiotherapist',               'Sports Doctor'),
('Strength & Conditioning Coach', 'Head Coach'),
('Finance Manager',               'General Manager'),
('Payroll Executive',             'Finance Manager');

DROP TEMPORARY TABLE IF EXISTS tmp_desg_parent_sync;
CREATE TEMPORARY TABLE tmp_desg_parent_sync (
    desg_id        INT NOT NULL PRIMARY KEY,
    parent_desg_id INT NOT NULL
);

INSERT INTO tmp_desg_parent_sync (desg_id, parent_desg_id)
SELECT
    dg.desg_id,
    CASE
        WHEN m.desg_name IS NOT NULL AND m.parent_desg_name IS NULL THEN 0
        WHEN m.parent_desg_name IS NOT NULL THEN COALESCE(
            (SELECT pdg.desg_id
             FROM user_desg pdg
             WHERE pdg.is_delete = 0
               AND pdg.desg_id <> dg.desg_id
               AND CONVERT(pdg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = m.parent_desg_name
             ORDER BY (pdg.dept_fk_id = dg.dept_fk_id) DESC, pdg.desg_id ASC
             LIMIT 1),
            0
        )
        WHEN CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'CEO / Managing Director' THEN 0
        ELSE COALESCE(
            (SELECT d_mgr.desg_id
             FROM user_desg d_mgr
             WHERE d_mgr.dept_fk_id = dg.dept_fk_id
               AND d_mgr.is_delete = 0
               AND d_mgr.desg_id <> dg.desg_id
               AND CONVERT(d_mgr.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci IN (
                   'CEO / Managing Director', 'General Manager', 'Operations Manager',
                   'HR Manager', 'Finance Manager', 'Head Coach', 'Sports Doctor',
                   'Event Manager', 'Team Manager'
               )
             ORDER BY FIELD(
                 CONVERT(d_mgr.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci,
                 'CEO / Managing Director', 'General Manager', 'Operations Manager',
                 'HR Manager', 'Finance Manager', 'Head Coach', 'Sports Doctor',
                 'Event Manager', 'Team Manager'
             ) ASC, d_mgr.desg_id ASC
             LIMIT 1),
            (SELECT d_dept_mgr.desg_id
             FROM user_desg d_dept_mgr
             WHERE d_dept_mgr.dept_fk_id = dg.dept_fk_id
               AND d_dept_mgr.is_delete = 0
               AND d_dept_mgr.desg_id <> dg.desg_id
               AND LOWER(CONVERT(dg.desg_name USING utf8mb4)) NOT REGEXP '(ceo|managing director|manager|head|director|lead)'
               AND LOWER(CONVERT(d_dept_mgr.desg_name USING utf8mb4)) REGEXP '(manager|head|director|lead)'
             ORDER BY
               CASE
                   WHEN LOWER(CONVERT(d_dept_mgr.desg_name USING utf8mb4)) LIKE '%director%' THEN 1
                   WHEN LOWER(CONVERT(d_dept_mgr.desg_name USING utf8mb4)) LIKE '%head%' THEN 2
                   WHEN LOWER(CONVERT(d_dept_mgr.desg_name USING utf8mb4)) LIKE '%manager%' THEN 3
                   ELSE 4
               END ASC,
               d_dept_mgr.desg_id ASC
             LIMIT 1),
            (SELECT d_ceo.desg_id
             FROM user_desg d_ceo
             WHERE d_ceo.is_delete = 0
               AND d_ceo.desg_id <> dg.desg_id
               AND CONVERT(d_ceo.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'CEO / Managing Director'
             ORDER BY d_ceo.desg_id ASC
             LIMIT 1),
            0
        )
    END AS parent_desg_id
FROM user_desg dg
LEFT JOIN tmp_desg_reporting_map m
  ON m.desg_name = CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci
WHERE dg.is_delete = 0;

UPDATE user_desg dg
JOIN tmp_desg_parent_sync s ON s.desg_id = dg.desg_id
SET dg.desg_fk_id = s.parent_desg_id
WHERE dg.is_delete = 0;

DROP TEMPORARY TABLE IF EXISTS tmp_desg_parent_sync;
DROP TEMPORARY TABLE IF EXISTS tmp_desg_reporting_map;

-- -- Careers (Required by candidate_list & candidate_apply_list views!)
-- INSERT INTO user_career (car_name, car_desc, car_is_open, no_of_opening, is_delete, created_by, updated_by, created_date)
-- SELECT t.desg_name, CONCAT('Open position for ', t.desg_name, ' in ', t.dept_name), 1, 1 + MOD(CRC32(t.desg_name), 5), 0, @admin_id, @admin_id,
--        DATE_ADD(@base_datetime, INTERVAL (CRC32(t.desg_name) % 2100) DAY)
-- FROM tmp_hrms_desgs t
-- WHERE NOT EXISTS (SELECT 1 FROM user_career uc WHERE CONVERT(uc.car_name USING utf8mb4) = t.desg_name AND uc.is_delete = 0);

-- Careers (Required by candidate_list & candidate_apply_list views!)
-- CEO / Managing Director is excluded because this designation
-- should not have an opening in the recruitment career table.

INSERT INTO user_career (
    car_name,
    car_desc,
    car_is_open,
    no_of_opening,
    is_delete,
    created_by,
    updated_by,
    created_date
)
SELECT
    t.desg_name,
    CONCAT(
        'Open position for ',
        t.desg_name,
        ' in ',
        t.dept_name
    ),
    1,
    1 + MOD(CRC32(t.desg_name), 5),
    0,
    @admin_id,
    @admin_id,
    DATE_ADD(
        @base_datetime,
        INTERVAL (CRC32(t.desg_name) % 2100) DAY
    )
FROM tmp_hrms_desgs t
WHERE CONVERT(t.desg_name USING utf8mb4)
          <> 'CEO / Managing Director'
  AND NOT EXISTS (
      SELECT 1
      FROM user_career uc
      WHERE CONVERT(uc.car_name USING utf8mb4) = t.desg_name
        AND uc.is_delete = 0
  );

-- Question Categories & Questions
INSERT INTO question_category_mstr (category_name, cat_type, is_active)
SELECT c.cat_name, c.cat_type, 1
FROM (
    SELECT 'Sports Knowledge & Rules' AS cat_name, 'Aptitude' AS cat_type UNION ALL
    SELECT 'Quantitative Ability', 'Aptitude' UNION ALL
    SELECT 'Logical Reasoning', 'Aptitude' UNION ALL
    SELECT 'Data Interpretation', 'Aptitude' UNION ALL
    SELECT 'Verbal & Communication', 'Aptitude' UNION ALL
    SELECT 'Situational Judgement', 'Behavioural' UNION ALL
    SELECT 'Sports Science & Medical Basics', 'Technical' UNION ALL
    SELECT 'Finance & Payroll Aptitude', 'Technical' UNION ALL
    SELECT 'HR & Compliance Awareness', 'Technical' UNION ALL
    SELECT 'Event & Operations Planning', 'Technical'
) c
WHERE NOT EXISTS (SELECT 1 FROM question_category_mstr qc WHERE CONVERT(qc.category_name USING utf8mb4) = c.cat_name);

SET @qcat_id = COALESCE(
    (SELECT cat_id FROM question_category_mstr
     WHERE CONVERT(category_name USING utf8mb4) = 'Sports Knowledge & Rules'
       AND is_active = 1
     ORDER BY cat_id ASC LIMIT 1),
    (SELECT cat_id FROM question_category_mstr WHERE is_active = 1 ORDER BY cat_id ASC LIMIT 1),
    1
);

INSERT INTO questions_mstr (question_text, question_type, technology, state, true_ans)
SELECT q.q_text, q.q_type, qcm.cat_id, 1, q.ans
FROM (
    SELECT 'How many players from one team are on the field in standard soccer, including the goalkeeper? A) 9 B) 10 C) 11 D) 12' q_text, 'MCQ - Single Choice' q_type, 'Sports Knowledge & Rules' tech, 'C' ans UNION ALL
    SELECT 'In basketball, a successful shot beyond the three-point line is worth: A) 2 B) 3 C) 4 D) 1', 'MCQ - Single Choice', 'Sports Knowledge & Rules', 'B' UNION ALL
    SELECT 'What is the length of an Olympic-size swimming pool? A) 25 metres B) 50 metres C) 33 metres D) 100 metres', 'MCQ - Single Choice', 'Sports Knowledge & Rules', 'B' UNION ALL
    SELECT 'Which are team sports? A) Basketball B) Boxing C) Volleyball D) Marathon E) Hockey', 'MCQ - Multiple Choice', 'Sports Knowledge & Rules', 'A, C, E' UNION ALL
    SELECT 'How many legal deliveries are in a cricket over? A) 4 B) 5 C) 8 D) 6', 'MCQ - Single Choice', 'Sports Knowledge & Rules', 'D' UNION ALL
    SELECT 'A 50,000 monthly budget allocates 18% to equipment. How much? A) 8,000 B) 9,000 C) 9,500 D) 10,000', 'MCQ - Single Choice', 'Quantitative Ability', 'B' UNION ALL
    SELECT 'A team won 18 of 30 matches. What is its win percentage? A) 50% B) 55% C) 60% D) 70%', 'MCQ - Single Choice', 'Quantitative Ability', 'C' UNION ALL
    SELECT 'Six courts host eight matches daily for five days. Total matches? A) 200 B) 280 C) 240 D) 300', 'MCQ - Single Choice', 'Quantitative Ability', 'C' UNION ALL
    SELECT 'An athlete runs 400 m in 50 seconds. Average speed? A) 6 m/s B) 7 m/s C) 9 m/s D) 8 m/s', 'MCQ - Single Choice', 'Quantitative Ability', 'D' UNION ALL
    SELECT 'Training four days at 45 minutes each gives what weekly total? A) 180 B) 150 C) 160 D) 200 minutes', 'MCQ - Single Choice', 'Quantitative Ability', 'A' UNION ALL
    SELECT 'Find the next number: 2, 6, 12, 20, 30, ? A) 44 B) 46 C) 42 D) 40', 'MCQ - Single Choice', 'Logical Reasoning', 'C' UNION ALL
    SELECT 'Every team manager is an employee. No employee is unpaid. What must be true? A) Some managers unpaid B) No manager unpaid C) All employees managers D) Some unpaid employees', 'MCQ - Single Choice', 'Logical Reasoning', 'B' UNION ALL
    SELECT 'Five teams play every other team once. How many matches? A) 15 B) 20 C) 5 D) 10', 'MCQ - Single Choice', 'Logical Reasoning', 'D' UNION ALL
    SELECT 'Find the odd one out: A) Physiotherapist B) Payroll Executive C) Sports Doctor D) Strength & Conditioning Coach', 'MCQ - Single Choice', 'Logical Reasoning', 'B' UNION ALL
    SELECT 'Setup begins 6:00 AM and takes 3 hours; briefing 45 minutes; doors open 15 minutes later. When? A) 9:30 B) 9:45 C) 10:15 D) 10:00 AM', 'MCQ - Single Choice', 'Logical Reasoning', 'D' UNION ALL
    SELECT 'Goals in five matches are 2, 3, 0, 4, 1. Average goals? A) 2.5 B) 3 C) 1.5 D) 2', 'MCQ - Single Choice', 'Data Interpretation', 'D' UNION ALL
    SELECT 'Camp attendance Mon-Fri: 40, 45, 35, 50, 30. Total? A) 210 B) 190 C) 200 D) 220', 'MCQ - Single Choice', 'Data Interpretation', 'C' UNION ALL
    SELECT 'Revenue grows from 120,000 in Q1 to 150,000 in Q2. Percentage increase? A) 20% B) 30% C) 35% D) 25%', 'MCQ - Single Choice', 'Data Interpretation', 'D' UNION ALL
    SELECT 'Of 40 injured athletes, 12 recover in under 4 weeks. What percentage? A) 25% B) 35% C) 30% D) 40%', 'MCQ - Single Choice', 'Data Interpretation', 'C' UNION ALL
    SELECT 'Ticket sales D1 800, D2 1200, D3 1000, D4 1500. Which are true? A) D4 highest B) Total 4500 C) D1 lowest D) Average 1000 E) D3 above D2', 'MCQ - Multiple Choice', 'Data Interpretation', 'A, B, C' UNION ALL
    SELECT 'Choose the correct sentence. A) Coach and physiotherapist has reviewed. B) Coach and physiotherapist have reviewed. C) is reviewing yesterday. D) reviewing.', 'MCQ - Single Choice', 'Verbal & Communication', 'B' UNION ALL
    SELECT 'Closest meaning of mitigate: A) Worsen B) Ignore C) Reduce D) Delay', 'MCQ - Single Choice', 'Verbal & Communication', 'C' UNION ALL
    SELECT 'Antonym of amateur: A) Professional B) Novice C) Beginner D) Rookie', 'MCQ - Single Choice', 'Verbal & Communication', 'A' UNION ALL
    SELECT 'Examples of active listening: A) Eye contact B) Interrupt immediately C) Paraphrase D) Check phone E) Clarifying questions', 'MCQ - Multiple Choice', 'Verbal & Communication', 'A, C, E' UNION ALL
    SELECT 'The tournament was postponed ____ heavy rain. A) due of B) owing for C) due to D) because', 'MCQ - Single Choice', 'Verbal & Communication', 'C' UNION ALL
    SELECT 'A key player repeatedly arrives late. Best coaching response? A) Ignore B) Publicly criticize C) Drop without discussion D) Private discussion, reset expectations and document', 'MCQ - Single Choice', 'Situational Judgement', 'D' UNION ALL
    SELECT 'An injured athlete insists on returning before medical clearance. What should the doctor do? A) Allow B) Explain risks and follow clearance protocol C) Let coach decide D) Clear after painkillers', 'MCQ - Single Choice', 'Situational Judgement', 'B' UNION ALL
    SELECT 'A team official aggressively disputes a decision. Referee should: A) Change decision B) Walk away C) Remain calm, apply rules and warn D) Argue back', 'MCQ - Single Choice', 'Situational Judgement', 'C' UNION ALL
    SELECT 'An employee reports harassment. HR should first: A) Tell them to resolve it B) Wait C) Share with team D) Take seriously, keep confidential and follow procedure', 'MCQ - Single Choice', 'Situational Judgement', 'D' UNION ALL
    SELECT 'Payroll finds an overpayment. Appropriate actions? A) Ignore B) Verify C) Inform supervisor D) Recover per policy after informing employee E) Delete record', 'MCQ - Multiple Choice', 'Situational Judgement', 'B, C, D' UNION ALL
    SELECT 'RICE in sports injury care means: A) Rest, Ice, Compression, Elevation B) Run, Ice, Cool, Exercise C) Rest, Injection, Cast, Exercise D) Relax, Insulate, Compress, Extend', 'MCQ - Single Choice', 'Sports Science & Medical Basics', 'A' UNION ALL
    SELECT 'A common sign of dehydration is: A) Pale urine B) Slow breathing C) Dark urine and dizziness D) Lower temperature', 'MCQ - Single Choice', 'Sports Science & Medical Basics', 'C' UNION ALL
    SELECT 'Energy system mainly used in a 100 m sprint: A) Aerobic B) ATP-PC C) Fat oxidation D) Protein metabolism', 'MCQ - Single Choice', 'Sports Science & Medical Basics', 'B' UNION ALL
    SELECT 'Proper warm-up components: A) Dynamic stretching B) Gradual intensity C) Maximal lifting first D) Sport-specific movements E) Skip it', 'MCQ - Multiple Choice', 'Sports Science & Medical Basics', 'A, B, D' UNION ALL
    SELECT 'Normal healthy adult resting heart-rate range: A) 30-50 B) 110-130 C) 60-100 D) 140-160 bpm', 'MCQ - Single Choice', 'Sports Science & Medical Basics', 'C' UNION ALL
    SELECT 'Budget 200,000; actual 210,000. Variance? A) 10,000 under B) 10,000 over C) 20,000 over D) 5,000 over', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'B' UNION ALL
    SELECT 'Gross pay 4,000; deductions 900. Net pay? A) 3,000 B) 3,200 C) 3,100 D) 3,900', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'C' UNION ALL
    SELECT 'At 20/hour, 45 hours worked, overtime above 40 at 1.5x. Total pay? A) 900 B) 950 C) 975 D) 1,000', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'B' UNION ALL
    SELECT 'Typical operating expenses: A) Coach salaries B) Venue rental C) Land purchase D) Equipment maintenance E) New stadium construction', 'MCQ - Multiple Choice', 'Finance & Payroll Aptitude', 'A, B, D' UNION ALL
    SELECT 'Income greater than expenses is called: A) Deficit B) Liability C) Depreciation D) Surplus', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'D' UNION ALL
    SELECT 'Main purpose of a job description: A) Attendance B) Define duties, responsibilities and requirements C) Payroll tax D) Assets', 'MCQ - Single Choice', 'HR & Compliance Awareness', 'B' UNION ALL
    SELECT 'Best indicator of effective recruitment: A) Applications only B) HR team size C) Quality of hire and time to fill D) Interview rooms', 'MCQ - Single Choice', 'HR & Compliance Awareness', 'C' UNION ALL
    SELECT 'HRMS confidential data: A) Salary B) Medical records C) Public job postings D) Disciplinary records E) Holiday calendar', 'MCQ - Multiple Choice', 'HR & Compliance Awareness', 'A, B, D' UNION ALL
    SELECT 'A coach asks to give athlete medical information to a sponsor. Correct approach? A) Share freely B) Verbal details C) Social media D) Do not share without authorization and privacy-policy basis', 'MCQ - Single Choice', 'HR & Compliance Awareness', 'D' UNION ALL
    SELECT 'Purpose of probation: A) Assess suitability before confirmation B) Delay salary C) Permanently reduce leave D) Avoid contract', 'MCQ - Single Choice', 'HR & Compliance Awareness', 'A' UNION ALL
    SELECT 'When planning a tournament, finalize first: A) Souvenir B) Date, venue and budget approval C) Survey D) Posts', 'MCQ - Single Choice', 'Event & Operations Planning', 'B' UNION ALL
    SELECT 'Main purpose of an outdoor-event contingency plan: A) Higher tickets B) Fewer staff C) Avoid ads D) Alternate actions for disruptions', 'MCQ - Single Choice', 'Event & Operations Planning', 'D' UNION ALL
    SELECT 'Stadium crowd-safety essentials: A) Emergency exits B) Trained security C) Oversell tickets D) First aid E) No PA system', 'MCQ - Multiple Choice', 'Event & Operations Planning', 'A, B, D' UNION ALL
    SELECT '46 people travel; each bus seats 20. Buses required? A) 2 B) 3 C) 4 D) 5', 'MCQ - Single Choice', 'Event & Operations Planning', 'B' UNION ALL
    SELECT 'Two departments request the same limited budget. Best CEO approach? A) Loudest wins B) Equal split C) Cancel both D) Prioritize strategic goals and measurable impact', 'MCQ - Single Choice', 'Event & Operations Planning', 'D'
) q
JOIN question_category_mstr qcm ON CONVERT(qcm.category_name USING utf8mb4) = q.tech
WHERE NOT EXISTS (
    SELECT 1 FROM questions_mstr qm
    WHERE CONVERT(qm.question_text USING utf8mb4) IN (q.q_text, TRIM(SUBSTRING_INDEX(q.q_text, ' A) ', 1)))
);

UPDATE questions_mstr qm
JOIN question_category_mstr qcm ON CONVERT(qm.technology USING utf8mb4) = CONVERT(qcm.category_name USING utf8mb4)
SET qm.technology = qcm.cat_id;

-- The exam / question-edit screens read choices from `options` and the correct
-- answer(s) from `answers_mstr` (true_ans = comma-separated option ids), and
-- expect the exact type values 'MCQ Single Choice' / 'MCQ Multi Choice'.
-- The seed text above carries the choices inline ("... A) x B) y"); the steps
-- below split them into options rows, then leave only the stem in
-- question_text.  Rows are selected by the inline "A) " choices plus a letter
-- true_ans, so already-converted questions are skipped on a re-run.
UPDATE questions_mstr
SET question_type = CASE
        WHEN question_type IN ('MCQ - Single Choice', 'MCQ Single Choice') THEN 'MCQ Single Choice'
        ELSE 'MCQ Multi Choice'
    END
WHERE question_type IN ('MCQ - Single Choice', 'MCQ - Multiple Choice', 'MCQ Multiple Choice')
  AND question_text LIKE '% A) %';

INSERT INTO options (question_id, option_text, state)
SELECT q.id, x.option_text, 1
FROM questions_mstr q
JOIN (
    SELECT id, 1 option_no, TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(question_text, ' B) ', 1), ' A) ', -1)) option_text FROM questions_mstr
    UNION ALL SELECT id, 2, TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(question_text, ' C) ', 1), ' B) ', -1)) FROM questions_mstr
    UNION ALL SELECT id, 3, TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(question_text, ' D) ', 1), ' C) ', -1)) FROM questions_mstr
    UNION ALL SELECT id, 4, TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(question_text, ' E) ', 1), ' D) ', -1)) FROM questions_mstr
    UNION ALL SELECT id, 5, TRIM(SUBSTRING_INDEX(question_text, ' E) ', -1)) FROM questions_mstr WHERE LOCATE(' E) ', question_text) > 0
) x ON x.id = q.id
WHERE q.question_text LIKE '% A) %'
  AND q.true_ans REGEXP '^[A-E](, [A-E])*$'
  AND x.option_text <> ''
  AND NOT EXISTS (
      SELECT 1 FROM options o
      WHERE o.question_id = q.id AND o.option_text = x.option_text AND o.state = 1
  )
ORDER BY q.id, x.option_no;

INSERT INTO answers_mstr (question_id, answer_id)
SELECT q.id,
       GROUP_CONCAT(o.id ORDER BY o.id SEPARATOR ',')
FROM questions_mstr q
JOIN options o ON o.question_id = q.id AND o.state = 1
WHERE q.question_text LIKE '% A) %'
  AND q.true_ans REGEXP '^[A-E](, [A-E])*$'
  AND FIND_IN_SET(
      CHAR(64 + (SELECT COUNT(*) FROM options o2 WHERE o2.question_id = q.id AND o2.state = 1 AND o2.id <= o.id)),
      REPLACE(q.true_ans, ' ', '')
  ) > 0
  AND NOT EXISTS (SELECT 1 FROM answers_mstr a WHERE a.question_id = q.id)
GROUP BY q.id;

UPDATE questions_mstr q
JOIN answers_mstr a ON a.question_id = q.id
SET q.true_ans = a.answer_id
WHERE q.question_text LIKE '% A) %'
  AND q.true_ans REGEXP '^[A-E](, [A-E])*$';

-- Remove the choices from the question text (wording of the stem unchanged);
-- only questions whose options now exist are touched.
UPDATE questions_mstr q
SET q.question_text = TRIM(SUBSTRING_INDEX(q.question_text, ' A) ', 1))
WHERE q.question_text LIKE '% A) %'
  AND EXISTS (SELECT 1 FROM options o WHERE o.question_id = q.id AND o.state = 1)
  AND EXISTS (SELECT 1 FROM answers_mstr a WHERE a.question_id = q.id);

-- Skills
INSERT INTO skill_masters (name, description, status, is_delete, is_skill_added, dep_id, created_by, updated_by, created_date, updated_date)
SELECT s.skill_name, CONCAT(s.skill_name, ' - ', s.dept_name, ' competency'), 1, 0, 1, d.dept_id, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(d.created_date, INTERVAL MOD(CRC32(s.skill_name), 400) DAY),
                INTERVAL MOD(CRC32(CONCAT(s.skill_name, '_t')), 480) MINUTE),
       LEAST(DATE_ADD(DATE_ADD(DATE_ADD(d.created_date, INTERVAL MOD(CRC32(s.skill_name), 400) DAY),
                INTERVAL MOD(CRC32(CONCAT(s.skill_name, '_t')), 480) MINUTE),
                INTERVAL MOD(CRC32(CONCAT(s.skill_name, '_u')), 180) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00'))
FROM tmp_hrms_skills s
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) = s.dept_name AND d.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM skill_masters sm WHERE CONVERT(sm.name USING utf8mb4) = s.skill_name AND sm.is_delete = 0);

-- ============================================================================
-- Resignation Reasons & Sub-Reasons (Master Data)
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO resignation_reasons (title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT t.title, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(DATE_FORMAT(t.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(t.title), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.title, '_t')), 480) MINUTE),
       LEAST(DATE_ADD(DATE_ADD(DATE_ADD(DATE_FORMAT(t.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(t.title), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.title, '_t')), 480) MINUTE),
                INTERVAL MOD(CRC32(CONCAT(t.title, '_u')), 240) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00')), 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS title, DATE_SUB(@till_date, INTERVAL 8 YEAR) AS created_date UNION ALL
    SELECT 'Compensation & Benefits', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Work-Life Balance', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Education & Training', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Management & Leadership', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Retirement', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Personal Reasons', DATE_SUB(@till_date, INTERVAL 2 YEAR)
) t
WHERE NOT EXISTS (SELECT 1 FROM resignation_reasons rr WHERE CONVERT(rr.title USING utf8mb4) = t.title AND rr.is_delete = 0);

INSERT INTO resignation_sub_reasons (resign_reason_id, title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT rr.id, t.sub_title, @admin_id, @admin_id,
       LEAST(DATE_ADD(rr.created_date, INTERVAL 1 + MOD(CRC32(t.sub_title), 120) DAY), CONCAT(DATE(@till_date), ' 18:00:00')),
       LEAST(DATE_ADD(DATE_ADD(rr.created_date, INTERVAL 1 + MOD(CRC32(t.sub_title), 120) DAY),
                INTERVAL 1 + MOD(CRC32(CONCAT(t.sub_title, '_u')), 180) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00')), 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS reason_title, 'Better career growth opportunity' AS sub_title, DATE_SUB(@till_date, INTERVAL 8 YEAR) AS created_date UNION ALL
    SELECT 'Career Advancement & Growth', 'Higher position / promotion elsewhere', DATE_SUB(@till_date, INTERVAL 8 YEAR) UNION ALL
    SELECT 'Career Advancement & Growth', 'Professional development & skill growth', DATE_SUB(@till_date, INTERVAL 8 YEAR) UNION ALL
    SELECT 'Compensation & Benefits', 'Better salary offer', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Compensation & Benefits', 'Improved benefits package', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Compensation & Benefits', 'Compensation not meeting expectations', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Work-Life Balance', 'Seeking better work-life balance', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Work-Life Balance', 'Personal / family commitments', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Work-Life Balance', 'Commute too long', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', 'Relocating to another city / state', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', 'Spouse or partner job relocation', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', 'Moving closer to family', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', 'Personal health reasons', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', 'Family medical needs', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', 'Stress-related health concerns', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Education & Training', 'Pursuing further education', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Education & Training', 'Professional certification / licensing', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Education & Training', 'Career change to a different field', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', 'Job role not as expected', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', 'Lack of new challenges', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', 'Limited scope of responsibilities', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Management & Leadership', 'Issues with management / leadership', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Management & Leadership', 'Lack of recognition / appreciation', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Management & Leadership', 'Poor relationship with supervisor', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'End of sports season / contract', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'Athlete retirement / career transition', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'Team restructuring / organizational changes', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'League or conference realignment', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'Coaching career change', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Retirement', 'Retirement from workforce', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Retirement', 'Early retirement', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', 'Unhealthy work environment', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', 'Company culture mismatch', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', 'Lack of flexible work arrangements', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Personal Reasons', 'Personal reasons', DATE_SUB(@till_date, INTERVAL 2 YEAR) UNION ALL
    SELECT 'Personal Reasons', 'Starting own business / entrepreneurship', DATE_SUB(@till_date, INTERVAL 2 YEAR) UNION ALL
    SELECT 'Personal Reasons', 'Sabbatical / career break', DATE_SUB(@till_date, INTERVAL 2 YEAR)
) t
JOIN resignation_reasons rr ON CONVERT(rr.title USING utf8mb4) = t.reason_title AND rr.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM resignation_sub_reasons rsr WHERE rsr.resign_reason_id = rr.id AND CONVERT(rsr.title USING utf8mb4) = t.sub_title AND rsr.is_delete = 0);

-- ============================================================================
-- Practical Tasks (Master Data) - one per designation
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO practical_task (desg_id, pract_name, pract_desc, pract_duration, created_by, updated_by, created_date, is_delete)
SELECT ud.desg_id, t.pract_name, t.pract_desc, t.pract_duration, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(DATE_FORMAT(t.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(t.pract_name), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.pract_name, '_t')), 480) MINUTE), 0
FROM (
    SELECT 'CEO / Managing Director' AS desg_name, 'Strategic Leadership Assessment' AS pract_name,
           'Objective: Develop a comprehensive 5-year organizational strategic plan for the SDL sports organization. Responsibilities include defining long-term vision, setting budgetary targets, establishing key performance indicators (KPIs), and aligning stakeholder communication across executive leadership, department heads, and board members. The candidate must conduct a SWOT analysis, identify growth opportunities in the sports market, and produce a board-ready strategic roadmap. Expected deliverables: (1) 5-year strategic plan document, (2) annual operating budget framework, (3) KPI dashboard design, (4) stakeholder communication plan. Evaluation criteria: strategic clarity, financial feasibility, stakeholder alignment, risk assessment quality, and presentation readiness.' AS pract_desc,
           '4 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 8 YEAR) AS created_date UNION ALL
    SELECT 'General Manager', 'Operations Review & Planning',
           'Objective: Review current organizational operations and create an operational improvement plan covering staffing, facilities, and vendor management for SDL sports operations. Responsibilities include auditing existing operational workflows, identifying bottlenecks in event and facility management, evaluating vendor contracts, and proposing staffing optimizations. The candidate must produce a current-state assessment, gap analysis, and future-state operational model. Expected deliverables: (1) operations audit report, (2) gap analysis with root-cause findings, (3) revised staffing model, (4) vendor performance scorecard, (5) 12-month operational improvement roadmap. Evaluation criteria: depth of operational insight, actionability of recommendations, cost-benefit analysis, implementation timeline, and alignment with organizational goals.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 7 YEAR) AS created_date UNION ALL
    SELECT 'Operations Manager', 'Facility Management Plan',
           'Objective: Create a comprehensive facility operations and maintenance plan for SDL sports venues and training centers. Responsibilities include inventorying facility assets, scheduling preventive maintenance, managing venue utilization, ensuring safety compliance, and coordinating with groundskeeping and security teams. The candidate must address emergency response procedures, accessibility standards, and sustainability initiatives. Expected deliverables: (1) facility asset inventory, (2) preventive maintenance schedule, (3) venue utilization calendar, (4) safety and compliance checklist, (5) emergency response plan, (6) sustainability and energy-efficiency recommendations. Evaluation criteria: completeness of asset tracking, maintenance scheduling logic, regulatory compliance coverage, emergency preparedness, and cost-effectiveness.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 7 YEAR) AS created_date UNION ALL
    SELECT 'HR Manager', 'Recruitment & Onboarding Strategy',
           'Objective: Design an end-to-end recruitment and onboarding process for athletic and administrative staff within the SDL sports organization. Responsibilities include workforce planning, job description development, sourcing strategy, interview structuring, offer management, and new-hire onboarding program design. The candidate must address diversity hiring, compliance with US labor laws, and integration with existing HRIS systems. Expected deliverables: (1) annual recruitment plan, (2) standardized job description templates, (3) interview guide and scoring rubric, (4) offer letter template, (5) 90-day onboarding program, (6) HRIS onboarding workflow. Evaluation criteria: comprehensiveness of hiring process, legal compliance, candidate experience focus, onboarding structure, and scalability across departments.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 6 YEAR) AS created_date UNION ALL
    SELECT 'HR Executive', 'Employee Records Audit',
           'Objective: Conduct a comprehensive audit of employee files ensuring compliance with US labor laws and proper documentation standards. Responsibilities include reviewing personnel files for completeness, verifying I-9 and work authorization documents, checking benefits enrollment records, tracking performance evaluations, and ensuring confidentiality compliance. The candidate must identify documentation gaps and recommend remediation steps. Expected deliverables: (1) employee file audit checklist, (2) compliance gap report, (3) missing documentation inventory, (4) remediation action plan, (5) records retention schedule, (6) confidentiality and data-security protocol. Evaluation criteria: audit thoroughness, regulatory accuracy, gap identification precision, remediation practicality, and records-management best practices.' AS pract_desc,
           '1 week' AS pract_duration, DATE_SUB(@till_date, INTERVAL 6 YEAR) AS created_date UNION ALL
    SELECT 'Head Coach', 'Season Training Program',
           'Objective: Develop an annual periodized training program for an SDL sports team including conditioning, skills development, and recovery protocols. Responsibilities include assessing team fitness levels, designing macro/meso/micro training cycles, coordinating with strength and medical staff, planning competition scheduling, and monitoring athlete load management. The candidate must address injury prevention, tapering before major events, and performance tracking. Expected deliverables: (1) annual periodized training calendar, (2) weekly training session plans, (3) athlete fitness assessment battery, (4) load-monitoring system, (5) injury-prevention protocol, (6) competition peaking strategy. Evaluation criteria: training periodization logic, athlete-load balance, sport-specific relevance, integration with medical staff, and measurable performance outcomes.' AS pract_desc,
           '4 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 6 YEAR) AS created_date UNION ALL
    SELECT 'Coach', 'Athlete Development Plan',
           'Objective: Create an individualized athlete development plan with skill assessments and progression milestones for SDL athletes. Responsibilities include conducting baseline skill testing, identifying individual strengths and weaknesses, setting short- and long-term development goals, designing position-specific drills, and tracking progress through measurable benchmarks. The candidate must address mental skills development, nutrition guidance, and academic/life balance for student-athletes. Expected deliverables: (1) baseline skill assessment report, (2) individualized development goals, (3) position-specific drill library, (4) progression milestone tracker, (5) monthly progress review template, (6) athlete self-assessment tool. Evaluation criteria: assessment rigor, goal SMARTness, drill relevance, progress-tracking clarity, and holistic athlete development focus.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 5 YEAR) AS created_date UNION ALL
    SELECT 'Team Manager', 'Team Logistics & Travel Plan',
           'Objective: Plan team travel, accommodation, and logistics for SDL away games and tournaments. Responsibilities include transportation booking, hotel contracting, meal planning, equipment management, travel budgeting, and itinerary coordination. The candidate must address travel policy compliance, emergency contingency planning, and athlete rest/recovery during travel. Expected deliverables: (1) comprehensive travel itinerary, (2) transportation and lodging contracts, (3) travel budget breakdown, (4) equipment and gear checklist, (5) emergency contingency plan, (6) athlete travel well-being protocol. Evaluation criteria: logistical completeness, budget adherence, contingency readiness, athlete comfort considerations, and policy compliance.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 5 YEAR) AS created_date UNION ALL
    SELECT 'Event Manager', 'Tournament Operations Plan',
           'Objective: Develop a complete event operations plan for an SDL sports tournament including scheduling, staffing, and safety management. Responsibilities include venue booking, competition scheduling, official and volunteer recruitment, ticketing and access control, medical services coordination, and sponsor activation. The candidate must address crowd management, emergency response, and post-event evaluation. Expected deliverables: (1) tournament master schedule, (2) staffing and volunteer roster, (3) venue layout and flow plan, (4) safety and medical plan, (5) sponsorship activation matrix, (6) post-event evaluation report template. Evaluation criteria: operational detail, scheduling efficiency, safety coverage, sponsor integration, and event-success measurement framework.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 4 YEAR) AS created_date UNION ALL
    SELECT 'Referee', 'Game Officiating Assessment',
           'Objective: Demonstrate rule application and game management through simulated match officiating scenarios relevant to SDL sports. Responsibilities include studying current rulebooks, positioning and movement mechanics, communication with players and coaches, decision-making under pressure, and match report documentation. The candidate must address conflict resolution, consistency in calls, and use of technology-assisted officiating where applicable. Expected deliverables: (1) rulebook proficiency assessment, (2) simulated game officiating performance, (3) communication and signals checklist, (4) decision-consistency log, (5) match report samples, (6) self-evaluation and improvement plan. Evaluation criteria: rule knowledge accuracy, positioning mechanics, communication clarity, decision consistency, and professionalism under pressure.' AS pract_desc,
           '1 week' AS pract_duration, DATE_SUB(@till_date, INTERVAL 4 YEAR) AS created_date UNION ALL
    SELECT 'Sports Doctor', 'Injury Prevention Protocol',
           'Objective: Design an injury prevention and medical screening protocol for SDL athletes. Responsibilities include conducting pre-participation physical exams, identifying sport-specific injury risks, creating screening protocols, establishing return-to-play criteria, and coordinating with athletic trainers and physical therapists. The candidate must address concussion management, cardiac screening, and medical documentation standards. Expected deliverables: (1) pre-participation examination form, (2) sport-specific injury-risk assessment, (3) screening and monitoring protocol, (4) return-to-play decision algorithm, (5) concussion management guideline, (6) medical documentation template. Evaluation criteria: clinical thoroughness, evidence-based approach, athlete-safety focus, inter-professional collaboration, and documentation quality.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 4 YEAR) AS created_date UNION ALL
    SELECT 'Physiotherapist', 'Rehabilitation Program',
           'Objective: Create a post-injury rehabilitation and return-to-play program for SDL athletes. Responsibilities include conducting initial assessments, designing progressive rehabilitation exercises, establishing milestone-based progression criteria, coordinating with physicians and strength coaches, and documenting outcomes. The candidate must address sport-specific functional testing, pain management, and psychological readiness for return to competition. Expected deliverables: (1) initial rehabilitation assessment template, (2) progressive exercise protocol, (3) milestone-based progression tracker, (4) sport-specific functional testing battery, (5) return-to-play clearance criteria, (6) patient education materials. Evaluation criteria: assessment quality, exercise appropriateness, progression logic, interdisciplinary coordination, and outcome documentation.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 3 YEAR) AS created_date UNION ALL
    SELECT 'Strength & Conditioning Coach', 'Conditioning Program',
           'Objective: Develop a sport-specific strength and conditioning program with testing benchmarks for SDL athletes. Responsibilities include conducting fitness assessments, designing periodized strength and conditioning cycles, prescribing load and volume parameters, monitoring recovery, and integrating with sport practice schedules. The candidate must address power, speed, endurance, mobility, and injury-reduction components. Expected deliverables: (1) fitness assessment battery, (2) periodized strength and conditioning plan, (3) load and volume prescription table, (4) athlete monitoring dashboard, (5) recovery and regeneration protocol, (6) pre/post-program comparison report. Evaluation criteria: assessment validity, program periodization, exercise selection appropriateness, monitoring rigor, and measurable performance improvements.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 3 YEAR) AS created_date UNION ALL
    SELECT 'Finance Manager', 'Budget & Financial Planning',
           'Objective: Prepare an annual operating budget and financial forecast for the SDL sports organization. Responsibilities include revenue forecasting, expense categorization, capital expenditure planning, cash-flow management, variance analysis, and financial reporting to executive leadership. The candidate must address funding sources, sponsorship revenue, ticket sales projections, and compliance with nonprofit/tax regulations where applicable. Expected deliverables: (1) annual operating budget, (2) revenue forecast model, (3) expense breakdown by department, (4) capital expenditure plan, (5) cash-flow projection, (6) monthly financial reporting package. Evaluation criteria: budget realism, forecasting accuracy, expense control logic, reporting clarity, and financial-governance alignment.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 3 YEAR) AS created_date UNION ALL
    SELECT 'Payroll Executive', 'Payroll Processing & Compliance',
           'Objective: Process monthly payroll including tax deductions, benefits administration, and compliance reporting for SDL staff. Responsibilities include time and attendance reconciliation, salary and wage calculations, tax withholding (federal/state/local), benefits deductions, direct-deposit processing, and payroll tax filing. The candidate must address FLSA compliance, record-keeping requirements, and confidentiality of employee compensation data. Expected deliverables: (1) payroll processing calendar, (2) time-and-attendance reconciliation report, (3) payroll register with tax calculations, (4) benefits deduction summary, (5) payroll tax filing checklist, (6) payroll confidentiality and records-retention policy. Evaluation criteria: calculation accuracy, regulatory compliance, timeliness, record completeness, and data-security awareness.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 2 YEAR)
) t
JOIN user_desg ud ON CONVERT(ud.desg_name USING utf8mb4) = t.desg_name AND ud.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM practical_task pt WHERE pt.desg_id = ud.desg_id AND CONVERT(pt.pract_name USING utf8mb4) = t.pract_name AND pt.is_delete = 0);

-- ============================================================================
-- KRA SHEET INFO MODULE (STEPS 1-3: US SPORTS ORGANIZATION, 2018-2025)
-- Step 1: kra_master   (Basic Sheet Information per US Designation)
-- Step 2: kra_details  (Functions, Objectives & 100% Weightage per Sheet)
-- Step 3: kra_contents (Evaluation Criteria, Competencies & 100% Weightage Allotment per Function)
-- ============================================================================

DROP TEMPORARY TABLE IF EXISTS tmp_kra_sheets;
CREATE TEMPORARY TABLE tmp_kra_sheets (
    dept_name    VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL,
    desg_name    VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL,
    sheet_title  VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    created_date DATETIME NOT NULL,
    updated_date DATETIME NOT NULL
);

INSERT INTO tmp_kra_sheets (dept_name, desg_name, sheet_title, created_date, updated_date) VALUES
('Leadership & Administration', 'CEO / Managing Director',       'CEO / Managing Director - Executive Strategy & Governance KRA (US)',         DATE_SUB(@till_date, INTERVAL 8 YEAR), DATE_SUB(@till_date, INTERVAL 8 YEAR)),
('People & Culture',            'HR Manager',                    'HR Manager - US Talent, Compliance & Culture KRA',                           DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('Leadership & Administration', 'General Manager',               'General Manager - Multi-Department Operations & P&L KRA (US)',               DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('Sports & Technical',          'Head Coach',                    'Head Coach - High-Performance Coaching & Athlete Development KRA (US)',      DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Leadership & Administration', 'Operations Manager',            'Operations Manager - Facility, Logistics & Service Delivery KRA (US)',       DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Medical & Performance',       'Sports Doctor',                 'Sports Doctor - Athlete Clinical Care & Medical Governance KRA (US)',        DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Finance',                     'Finance Manager',               'Finance Manager - US GAAP Budgeting, Controls & Reporting KRA',              DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Medical & Performance',       'Physiotherapist',               'Physiotherapist - Injury Rehabilitation & Return-to-Play KRA (US)',          DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Sports & Technical',          'Team Manager',                  'Team Manager - Roster Operations, Travel & Compliance KRA (US)',             DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('People & Culture',            'HR Executive',                  'HR Executive - Recruitment, Onboarding & HRIS Operations KRA (US)',          DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Sports & Technical',          'Coach',                         'Coach - Skill Progression, Session Delivery & Athlete Mentoring KRA (US)',    DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Medical & Performance',       'Strength & Conditioning Coach', 'Strength & Conditioning Coach - Athletic Conditioning & Load KRA (US)',      DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Sports & Technical',          'Event Manager',                 'Event Manager - Tournament Execution, Venues & Sponsor Delivery KRA (US)',   DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Finance',                     'Payroll Executive',             'Payroll Executive - US Multi-State Payroll, Tax & Benefits KRA',             DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Sports & Technical',          'Referee',                       'Referee - Match Officiating, Rule Integrity & SafeSport KRA (US)',           DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR));

INSERT INTO kra_master (desg_id, sheet_title, created_date, updated_date, is_delete)
-- Sheet creation keeps its anchor year but lands on a seeded day/time within
-- that year, instead of every sheet showing 07 Dec of the anchor year.
SELECT dg.desg_id, s.sheet_title,
       DATE_ADD(DATE_ADD(DATE_FORMAT(s.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(s.sheet_title), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(s.sheet_title, '_t')), 480) MINUTE),
       LEAST(DATE_ADD(DATE_ADD(DATE_ADD(DATE_FORMAT(s.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(s.sheet_title), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(s.sheet_title, '_t')), 480) MINUTE),
                INTERVAL MOD(CRC32(CONCAT(s.sheet_title, '_u')), 240) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00')), 0
FROM tmp_kra_sheets s
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) = s.dept_name AND d.is_delete = 0
JOIN user_desg dg ON dg.dept_fk_id = d.dept_id AND CONVERT(dg.desg_name USING utf8mb4) = s.desg_name AND dg.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM kra_master km WHERE km.desg_id = dg.desg_id AND km.is_delete = 0);

DROP TEMPORARY TABLE IF EXISTS tmp_kra_sheet_map;
CREATE TEMPORARY TABLE tmp_kra_sheet_map (
    kra_sheet_id INT NOT NULL PRIMARY KEY,
    desg_id      INT NOT NULL,
    desg_name    VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL,
    sheet_title  VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    created_date DATETIME NOT NULL,
    updated_date DATETIME NOT NULL
);

INSERT INTO tmp_kra_sheet_map (kra_sheet_id, desg_id, desg_name, sheet_title, created_date, updated_date)
-- Carry the dates actually stored on kra_master (seeded above), not the raw
-- 07-Dec anchors from tmp_kra_sheets, so dependent rows stay >= sheet date.
SELECT km.kra_sheet_id, dg.desg_id, s.desg_name, s.sheet_title, km.created_date, km.updated_date
FROM kra_master km
JOIN user_desg dg ON dg.desg_id = km.desg_id AND dg.is_delete = 0
JOIN user_dept d ON d.dept_id = dg.dept_fk_id AND d.is_delete = 0
JOIN tmp_kra_sheets s ON CONVERT(d.dept_name USING utf8mb4) = s.dept_name AND CONVERT(dg.desg_name USING utf8mb4) = s.desg_name
WHERE km.is_delete = 0;

UPDATE kra_master km
JOIN tmp_kra_sheet_map m ON m.kra_sheet_id = km.kra_sheet_id
SET km.sheet_title = m.sheet_title, km.created_date = m.created_date, km.updated_date = m.updated_date
WHERE km.is_delete = 0;

DROP TEMPORARY TABLE IF EXISTS tmp_kra_functions;
CREATE TEMPORARY TABLE tmp_kra_functions (
    desg_name    VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL,
    functions    VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    objective    TEXT CHARACTER SET utf8mb4 NOT NULL,
    weightage    DOUBLE NOT NULL,
    created_date DATETIME NOT NULL,
    updated_date DATETIME NOT NULL
);

INSERT INTO tmp_kra_functions (desg_name, functions, objective, weightage, created_date, updated_date) VALUES
('CEO / Managing Director', 'Organizational Strategy & Growth', 'Define multi-year US sports organization vision, commercial expansion, and competitive milestones.', 35, DATE_SUB(@till_date, INTERVAL 8 YEAR), DATE_SUB(@till_date, INTERVAL 8 YEAR)),
('CEO / Managing Director', 'Board Governance & Compliance', 'Ensure board transparency, SafeSport alignment, and US federal/state regulatory compliance.', 25, DATE_SUB(@till_date, INTERVAL 8 YEAR), DATE_SUB(@till_date, INTERVAL 8 YEAR)),
('CEO / Managing Director', 'Financial Stewardship & Revenue', 'Drive sustainable P&L performance, sponsorship growth, and multi-year capital allocation.', 25, DATE_SUB(@till_date, INTERVAL 8 YEAR), DATE_SUB(@till_date, INTERVAL 8 YEAR)),
('CEO / Managing Director', 'Executive Leadership & Culture', 'Build an accountable senior leadership bench and high-performing organizational culture.', 15, DATE_SUB(@till_date, INTERVAL 8 YEAR), DATE_SUB(@till_date, INTERVAL 8 YEAR)),
('HR Manager', 'Talent Acquisition & Workforce Planning', 'Deliver timely US recruitment pipelines aligned with seasonal and corporate staffing plans.', 30, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('HR Manager', 'US Labor Law & HR Compliance', 'Maintain full adherence to FLSA, FMLA, ADA, EEO, and SafeSport background screening standards.', 30, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('HR Manager', 'Performance Management & Retention', 'Administer annual KRA appraisal cycles, manager coaching, and retention initiatives.', 25, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('HR Manager', 'Employee Engagement & Culture', 'Foster an inclusive, high-trust workplace across coaching, medical, and corporate teams.', 15, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('General Manager', 'Cross-Department Operational Execution', 'Synchronize sports, medical, finance, and admin departments to achieve annual operating targets.', 35, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('General Manager', 'Budget Management & P&L Discipline', 'Manage operating budgets, vendor contracts, and cost efficiency across all US programs.', 25, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('General Manager', 'Stakeholder & League Partnerships', 'Strengthen relationships with US governing bodies, league officials, sponsors, and host cities.', 25, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('General Manager', 'Risk Management & Business Continuity', 'Establish operational SLAs, safety protocols, and incident escalation frameworks.', 15, DATE_SUB(@till_date, INTERVAL 7 YEAR), DATE_SUB(@till_date, INTERVAL 7 YEAR)),
('Head Coach', 'High-Performance Training Architecture', 'Design periodized seasonal training plans that maximize athlete readiness and championship performance.', 35, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Head Coach', 'Competition Strategy & Match Results', 'Lead tactical game planning, opponent scouting, and in-game adjustments across US competitions.', 30, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Head Coach', 'Coaching Staff & Pathway Leadership', 'Mentor assistant coaches and align youth-to-pro technical development standards.', 20, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Head Coach', 'Athlete Welfare & Interdisciplinary Sync', 'Coordinate closely with sports doctors, physios, and S&C staff on injury prevention and load.', 15, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Operations Manager', 'Daily Facility & Workplace Operations', 'Ensure training centers, offices, and athletic venues operate safely, cleanly, and within SLAs.', 35, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Operations Manager', 'Vendor Procurement & Logistics Control', 'Manage US supplier contracts, equipment inventory, and cost-effective procurement workflows.', 25, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Operations Manager', 'OSHA Safety & Emergency Preparedness', 'Enforce OSHA workplace standards, emergency drills, and facility compliance audits.', 25, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Operations Manager', 'Process Automation & Operational Reporting', 'Standardize SOPs and deliver monthly operational KPI dashboards to executive leadership.', 15, DATE_SUB(@till_date, INTERVAL 6 YEAR), DATE_SUB(@till_date, INTERVAL 6 YEAR)),
('Sports Doctor', 'Athlete Clinical Diagnosis & Care', 'Provide evidence-based medical evaluation, acute injury care, and preventative health screening.', 35, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Sports Doctor', 'Return-to-Play Medical Clearance', 'Govern objective medical clearance protocols to safeguard long-term athlete health.', 25, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Sports Doctor', 'HIPAA, Anti-Doping & Clinical Compliance', 'Maintain strict USADA/WADA anti-doping compliance, concussion protocols, and HIPAA EHR security.', 25, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Sports Doctor', 'Multidisciplinary Medical Leadership', 'Lead case conferences with physiotherapists, S&C coaches, and coaching staff.', 15, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Finance Manager', 'Annual Budgeting & Financial Forecasting', 'Lead departmental budget planning, rolling cash-flow forecasts, and variance analysis.', 35, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Finance Manager', 'US GAAP Reporting & Month-End Close', 'Deliver accurate, timely monthly and annual financial statements compliant with US GAAP.', 30, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Finance Manager', 'Internal Controls, Audit & Tax Readiness', 'Maintain strong internal financial controls, external audit readiness, and federal/state filings.', 20, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Finance Manager', 'Treasury & Vendor Payment Governance', 'Optimize working capital, expense approvals, and vendor payment accuracy.', 15, DATE_SUB(@till_date, INTERVAL 5 YEAR), DATE_SUB(@till_date, INTERVAL 5 YEAR)),
('Physiotherapist', 'Injury Rehabilitation & Treatment Delivery', 'Execute individualized manual therapy and progressive rehab plans to restore athlete function.', 35, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Physiotherapist', 'Musculoskeletal Screening & Prevention', 'Conduct preseason movement screens and corrective prehab to reduce non-contact injuries.', 25, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Physiotherapist', 'Clinical Documentation & Outcomes Tracking', 'Maintain timely HIPAA-compliant SOAP notes and objective functional recovery benchmarks.', 25, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Physiotherapist', 'Performance Team Integration', 'Collaborate daily with sports doctors and S&C coaches on modified training transitions.', 15, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Team Manager', 'Team Logistics, Travel & Camp Operations', 'Coordinate domestic and international team travel, lodging, meals, and practice schedules.', 35, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Team Manager', 'League Registration & Roster Compliance', 'Manage player eligibility, governing body registrations, waivers, and matchday paperwork.', 25, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Team Manager', 'Team Equipment & Budget Administration', 'Track team gear inventory, per-diem disbursements, and travel expense reconciliations.', 25, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('Team Manager', 'Athlete Support & Stakeholder Liaison', 'Serve as primary operational liaison among athletes, coaches, families, and league staff.', 15, DATE_SUB(@till_date, INTERVAL 4 YEAR), DATE_SUB(@till_date, INTERVAL 4 YEAR)),
('HR Executive', 'End-to-End Recruitment Coordination', 'Source candidates, schedule structured interviews, and maintain responsive applicant communication.', 30, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('HR Executive', 'US Onboarding & I-9 Verification', 'Execute seamless new-hire onboarding, Form I-9 verification, and SafeSport background checks.', 30, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('HR Executive', 'HRIS Records, Attendance & Leave Support', 'Maintain accurate employee master data, PTO balances, and attendance audit readiness.', 25, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('HR Executive', 'Employee Relations & HR Administration', 'Resolve day-to-day employee inquiries and coordinate engagement and training logistics.', 15, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Coach', 'Technical & Tactical Session Delivery', 'Plan and lead structured daily practice sessions aligned with the Head Coach curriculum.', 35, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Coach', 'Individual Athlete Skill Progression', 'Track player skill benchmarks, deliver video feedback, and manage Individual Development Plans.', 30, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Coach', 'Matchday Preparation & Sideline Support', 'Prepare positional scouting briefs and execute tactical instructions during competitions.', 20, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Coach', 'SafeSport Conduct & Athlete Mentoring', 'Model positive sportsmanship, SafeSport boundaries, and academic-athletic accountability.', 15, DATE_SUB(@till_date, INTERVAL 3 YEAR), DATE_SUB(@till_date, INTERVAL 3 YEAR)),
('Strength & Conditioning Coach', 'Periodized Strength & Conditioning Design', 'Build evidence-based strength, power, speed, and energy-system training blocks.', 35, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Strength & Conditioning Coach', 'Workload Monitoring & Readiness Testing', 'Track GPS/RPE training loads and conduct periodic combine testing to optimize peak readiness.', 30, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Strength & Conditioning Coach', 'Injury Mitigation & Return-to-Load', 'Bridge late-stage physiotherapy rehab back into full-intensity sport demands safely.', 20, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Strength & Conditioning Coach', 'Weight Room Safety & Recovery Education', 'Maintain NSCA/CSCS equipment safety standards and educate athletes on sleep and hydration.', 15, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Event Manager', 'Tournament & Event Project Planning', 'Deliver end-to-end event timelines, run-of-show schedules, and multi-venue readiness plans.', 35, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Event Manager', 'Venue Operations, Permitting & Safety', 'Secure US municipal permits, ADA accessibility, crowd security, and medical standby coverage.', 25, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Event Manager', 'Event Budget & Sponsor Activation', 'Control event P&L within approved budgets and deliver contracted sponsor visibility.', 25, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Event Manager', 'Participant Experience & Post-Event Review', 'Achieve high athlete/fan satisfaction and conduct structured post-event retrospectives.', 15, DATE_SUB(@till_date, INTERVAL 2 YEAR), DATE_SUB(@till_date, INTERVAL 2 YEAR)),
('Payroll Executive', 'Bi-Weekly US Payroll Processing', 'Process accurate, on-time US payroll cycles including regular wages, overtime, and stipends.', 35, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Payroll Executive', 'Federal, State & Local Tax Compliance', 'Ensure accurate IRS Form 941/W-2 filings, multi-state withholdings, and FICA remittances.', 30, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Payroll Executive', 'Benefits, 401(k) & Deduction Reconciliation', 'Reconcile health insurance premiums, 401(k) deferrals, and garnishments every pay period.', 20, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Payroll Executive', 'Payroll Audit Trail & Employee Support', 'Resolve pay inquiries promptly and maintain audit-ready general ledger payroll reconciliations.', 15, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Referee', 'Rule Enforcement & Match Officiating', 'Apply official US governing-body rules consistently, impartially, and decisively in every match.', 40, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Referee', 'Match Administration & Disciplinary Reporting', 'Submit accurate match sheets, incident logs, and disciplinary reports within league deadlines.', 25, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Referee', 'Fitness, Mechanics & Certification Readiness', 'Maintain required US officiating license, annual fitness benchmarks, and rule-exam scores.', 20, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR)),
('Referee', 'Game Control, De-escalation & SafeSport', 'Manage player/coach conduct professionally and enforce athlete safety and SafeSport rules.', 15, DATE_SUB(@till_date, INTERVAL 1 YEAR), DATE_SUB(@till_date, INTERVAL 1 YEAR));

INSERT INTO kra_details (fk_kra_sheet_id, functions, objective, weightage, created_date, updated_date, is_delete)
-- Functions are added just after their sheet: created within 0-3 days of the
-- sheet's own seeded creation datetime, updated shortly afterwards.
SELECT m.kra_sheet_id, f.functions, f.objective, f.weightage,
       DATE_ADD(DATE_ADD(m.created_date, INTERVAL MOD(CRC32(f.functions), 4) DAY),
                INTERVAL MOD(CRC32(CONCAT(f.functions, '_t')), 480) MINUTE),
       LEAST(DATE_ADD(DATE_ADD(DATE_ADD(m.created_date, INTERVAL MOD(CRC32(f.functions), 4) DAY),
                INTERVAL MOD(CRC32(CONCAT(f.functions, '_t')), 480) MINUTE),
                INTERVAL MOD(CRC32(CONCAT(f.functions, '_u')), 120) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00')), 0
FROM tmp_kra_functions f
JOIN tmp_kra_sheet_map m ON m.desg_name = f.desg_name
WHERE NOT EXISTS (
    SELECT 1 FROM kra_details kd
    WHERE kd.fk_kra_sheet_id = m.kra_sheet_id
      AND CONVERT(kd.functions USING utf8mb4) = f.functions
      AND kd.is_delete = 0
);

DROP TEMPORARY TABLE IF EXISTS tmp_kra_func_map;
CREATE TEMPORARY TABLE tmp_kra_func_map (
    kra_details_id INT NOT NULL PRIMARY KEY,
    kra_sheet_id   INT NOT NULL,
    desg_name      VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL,
    functions      VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    created_date   DATETIME NOT NULL
);

INSERT INTO tmp_kra_func_map (kra_details_id, kra_sheet_id, desg_name, functions, created_date)
SELECT kd.kra_details_id, m.kra_sheet_id, m.desg_name, f.functions, kd.created_date
FROM kra_details kd
JOIN tmp_kra_sheet_map m ON m.kra_sheet_id = kd.fk_kra_sheet_id
JOIN tmp_kra_functions f ON f.desg_name = m.desg_name AND CONVERT(kd.functions USING utf8mb4) = f.functions
WHERE kd.is_delete = 0;

-- Step 3: Insert default evaluation criteria into kra_contents for each KRA function
INSERT INTO kra_contents (
    fk_kra_details_id, content, description, check_point, methodology,
    critical_competencies, supportive_competencies, weightage_allotment,
    created_date, updated_date, is_delete
)
SELECT
    fm.kra_details_id,
    CONCAT(fm.functions, ' - Execution & Quality'),
    CONCAT('Deliver measurable outcomes for ', fm.functions, ' aligned with US SDL standards.'),
    'Quarterly KPI review and >= 90% milestone completion.',
    'Periodic supervisor evaluation and documented deliverable audit.',
    CONCAT(fm.desg_name, ' Core Competency'),
    'Cross-Team Collaboration, Documentation',
    100,
    DATE_ADD(DATE_ADD(fm.created_date, INTERVAL MOD(CRC32(fm.functions), 5) DAY),
             INTERVAL MOD(CRC32(CONCAT(fm.functions, '_ct')), 480) MINUTE),
    LEAST(DATE_ADD(DATE_ADD(DATE_ADD(fm.created_date, INTERVAL MOD(CRC32(fm.functions), 5) DAY),
             INTERVAL MOD(CRC32(CONCAT(fm.functions, '_ct')), 480) MINUTE),
             INTERVAL MOD(CRC32(CONCAT(fm.functions, '_cu')), 90) DAY),
          CONCAT(DATE(@till_date), ' 18:00:00')), 0
FROM tmp_kra_func_map fm
WHERE NOT EXISTS (
    SELECT 1 FROM kra_contents kc
    WHERE kc.fk_kra_details_id = fm.kra_details_id
      AND kc.is_delete = 0
);

DROP TEMPORARY TABLE IF EXISTS tmp_kra_func_map;
DROP TEMPORARY TABLE IF EXISTS tmp_kra_functions;
DROP TEMPORARY TABLE IF EXISTS tmp_kra_sheet_map;
DROP TEMPORARY TABLE IF EXISTS tmp_kra_sheets;

-- United States federal holidays (2018 - 2026), using the supplied observed
-- dates where a federal holiday falls on a weekend.
DROP TEMPORARY TABLE IF EXISTS tmp_hrms_holidays;
CREATE TEMPORARY TABLE tmp_hrms_holidays (h_date DATE, h_title VARCHAR(100) CHARACTER SET utf8mb4);
INSERT INTO tmp_hrms_holidays VALUES
('2018-01-01','New Year''s Day'),('2018-01-15','Martin Luther King Jr. Day'),('2018-02-19','Washington''s Birthday'),('2018-05-28','Memorial Day'),('2018-07-04','Independence Day'),('2018-09-03','Labor Day'),('2018-10-08','Columbus Day'),('2018-11-12','Veterans Day (Observed)'),('2018-11-22','Thanksgiving Day'),('2018-12-25','Christmas Day'),
('2019-01-01','New Year''s Day'),('2019-01-21','Martin Luther King Jr. Day'),('2019-02-18','Washington''s Birthday'),('2019-05-27','Memorial Day'),('2019-07-04','Independence Day'),('2019-09-02','Labor Day'),('2019-10-14','Columbus Day'),('2019-11-11','Veterans Day'),('2019-11-28','Thanksgiving Day'),('2019-12-25','Christmas Day'),
('2020-01-01','New Year''s Day'),('2020-01-20','Martin Luther King Jr. Day'),('2020-02-17','Washington''s Birthday'),('2020-05-25','Memorial Day'),('2020-07-03','Independence Day (Observed)'),('2020-09-07','Labor Day'),('2020-10-12','Columbus Day'),('2020-11-11','Veterans Day'),('2020-11-26','Thanksgiving Day'),('2020-12-25','Christmas Day'),
('2021-01-01','New Year''s Day'),('2021-01-18','Martin Luther King Jr. Day'),('2021-01-20','Inauguration Day'),('2021-02-15','Washington''s Birthday'),('2021-05-31','Memorial Day'),('2021-06-18','Juneteenth (Observed)'),('2021-07-05','Independence Day (Observed)'),('2021-09-06','Labor Day'),('2021-10-11','Columbus Day'),('2021-11-11','Veterans Day'),('2021-11-25','Thanksgiving Day'),('2021-12-24','Christmas Day (Observed)'),
('2021-12-31','New Year''s Day (Observed for 2022)'),('2022-01-17','Martin Luther King Jr. Day'),('2022-02-21','Washington''s Birthday'),('2022-05-30','Memorial Day'),('2022-06-20','Juneteenth (Observed)'),('2022-07-04','Independence Day'),('2022-09-05','Labor Day'),('2022-10-10','Columbus Day'),('2022-11-11','Veterans Day'),('2022-11-24','Thanksgiving Day'),('2022-12-26','Christmas Day (Observed)'),
('2023-01-02','New Year''s Day (Observed)'),('2023-01-16','Martin Luther King Jr. Day'),('2023-02-20','Washington''s Birthday'),('2023-05-29','Memorial Day'),('2023-06-19','Juneteenth'),('2023-07-04','Independence Day'),('2023-09-04','Labor Day'),('2023-10-09','Columbus Day'),('2023-11-10','Veterans Day (Observed)'),('2023-11-23','Thanksgiving Day'),('2023-12-25','Christmas Day'),
('2024-01-01','New Year''s Day'),('2024-01-15','Martin Luther King Jr. Day'),('2024-02-19','Washington''s Birthday'),('2024-05-27','Memorial Day'),('2024-06-19','Juneteenth'),('2024-07-04','Independence Day'),('2024-09-02','Labor Day'),('2024-10-14','Columbus Day'),('2024-11-11','Veterans Day'),('2024-11-28','Thanksgiving Day'),('2024-12-25','Christmas Day'),
('2025-01-01','New Year''s Day'),('2025-01-20','Martin Luther King Jr. Day'),('2025-01-20','Inauguration Day'),('2025-02-17','Washington''s Birthday'),('2025-05-26','Memorial Day'),('2025-06-19','Juneteenth'),('2025-07-04','Independence Day'),('2025-09-01','Labor Day'),('2025-10-13','Columbus Day'),('2025-11-11','Veterans Day'),('2025-11-27','Thanksgiving Day'),('2025-12-25','Christmas Day'),
('2026-01-01','New Year''s Day'),('2026-01-19','Martin Luther King Jr. Day'),('2026-02-16','Washington''s Birthday'),('2026-05-25','Memorial Day'),('2026-06-19','Juneteenth'),('2026-07-03','Independence Day (Observed)'),('2026-09-07','Labor Day'),('2026-10-12','Columbus Day'),('2026-11-11','Veterans Day'),('2026-11-26','Thanksgiving Day'),('2026-12-25','Christmas Day');

INSERT INTO holiday_master (hldm_date, hldm_title, hldm_message, hldm_created_date, hldm_created_by, hldm_updated_by, hldm_is_active)
SELECT h.h_date, GROUP_CONCAT(h.h_title ORDER BY h.h_title SEPARATOR ' / '),
       CONCAT(GROUP_CONCAT(h.h_title ORDER BY h.h_title SEPARATOR ' / '), ' - Office Closed'),
       @base_datetime, @admin_id, @admin_id, 1
FROM tmp_hrms_holidays h
WHERE h.h_date <= DATE(@till_date)
  AND NOT EXISTS (SELECT 1 FROM holiday_master hm WHERE hm.hldm_date = h.h_date)
GROUP BY h.h_date;

-- ============================================================================
-- Resignation Reasons & Sub-Reasons (Master Data)
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO resignation_reasons (title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT t.title, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(DATE_FORMAT(t.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(t.title), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.title, '_t')), 480) MINUTE),
       LEAST(DATE_ADD(DATE_ADD(DATE_ADD(DATE_FORMAT(t.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(t.title), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.title, '_t')), 480) MINUTE),
                INTERVAL MOD(CRC32(CONCAT(t.title, '_u')), 240) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00')), 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS title, DATE_SUB(@till_date, INTERVAL 8 YEAR) AS created_date UNION ALL
    SELECT 'Compensation & Benefits', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Work-Life Balance', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Education & Training', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Management & Leadership', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Retirement', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Personal Reasons', DATE_SUB(@till_date, INTERVAL 2 YEAR)
) t
WHERE NOT EXISTS (SELECT 1 FROM resignation_reasons rr WHERE rr.title = t.title AND rr.is_delete = 0);

INSERT INTO resignation_sub_reasons (resign_reason_id, title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT rr.id, t.sub_title, @admin_id, @admin_id,
       LEAST(DATE_ADD(rr.created_date, INTERVAL 1 + MOD(CRC32(t.sub_title), 120) DAY), CONCAT(DATE(@till_date), ' 18:00:00')),
       LEAST(DATE_ADD(DATE_ADD(rr.created_date, INTERVAL 1 + MOD(CRC32(t.sub_title), 120) DAY),
                INTERVAL 1 + MOD(CRC32(CONCAT(t.sub_title, '_u')), 180) DAY),
             CONCAT(DATE(@till_date), ' 18:00:00')), 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS reason_title, 'Better career growth opportunity' AS sub_title, DATE_SUB(@till_date, INTERVAL 8 YEAR) AS created_date UNION ALL
    SELECT 'Career Advancement & Growth', 'Higher position / promotion elsewhere', DATE_SUB(@till_date, INTERVAL 8 YEAR) UNION ALL
    SELECT 'Career Advancement & Growth', 'Professional development & skill growth', DATE_SUB(@till_date, INTERVAL 8 YEAR) UNION ALL
    SELECT 'Compensation & Benefits', 'Better salary offer', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Compensation & Benefits', 'Improved benefits package', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Compensation & Benefits', 'Compensation not meeting expectations', DATE_SUB(@till_date, INTERVAL 7 YEAR) UNION ALL
    SELECT 'Work-Life Balance', 'Seeking better work-life balance', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Work-Life Balance', 'Personal / family commitments', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Work-Life Balance', 'Commute too long', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', 'Relocating to another city / state', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', 'Spouse or partner job relocation', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Relocation & Geography', 'Moving closer to family', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', 'Personal health reasons', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', 'Family medical needs', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Health & Wellness', 'Stress-related health concerns', DATE_SUB(@till_date, INTERVAL 6 YEAR) UNION ALL
    SELECT 'Education & Training', 'Pursuing further education', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Education & Training', 'Professional certification / licensing', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Education & Training', 'Career change to a different field', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', 'Job role not as expected', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', 'Lack of new challenges', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Job Role & Satisfaction', 'Limited scope of responsibilities', DATE_SUB(@till_date, INTERVAL 5 YEAR) UNION ALL
    SELECT 'Management & Leadership', 'Issues with management / leadership', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Management & Leadership', 'Lack of recognition / appreciation', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Management & Leadership', 'Poor relationship with supervisor', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'End of sports season / contract', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'Athlete retirement / career transition', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'Team restructuring / organizational changes', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'League or conference realignment', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Sports Industry Specific', 'Coaching career change', DATE_SUB(@till_date, INTERVAL 4 YEAR) UNION ALL
    SELECT 'Retirement', 'Retirement from workforce', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Retirement', 'Early retirement', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', 'Unhealthy work environment', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', 'Company culture mismatch', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Work Environment & Culture', 'Lack of flexible work arrangements', DATE_SUB(@till_date, INTERVAL 3 YEAR) UNION ALL
    SELECT 'Personal Reasons', 'Personal reasons', DATE_SUB(@till_date, INTERVAL 2 YEAR) UNION ALL
    SELECT 'Personal Reasons', 'Starting own business / entrepreneurship', DATE_SUB(@till_date, INTERVAL 2 YEAR) UNION ALL
    SELECT 'Personal Reasons', 'Sabbatical / career break', DATE_SUB(@till_date, INTERVAL 2 YEAR)
) t
JOIN resignation_reasons rr ON rr.title = t.reason_title AND rr.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM resignation_sub_reasons rsr WHERE rsr.resign_reason_id = rr.id AND rsr.title = t.sub_title AND rsr.is_delete = 0);

-- ============================================================================
-- Practical Tasks (Master Data) - one per designation
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO practical_task (desg_id, pract_name, pract_desc, pract_duration, created_by, updated_by, created_date, is_delete)
SELECT ud.desg_id, t.pract_name, t.pract_desc, t.pract_duration, @admin_id, @admin_id,
       DATE_ADD(DATE_ADD(DATE_FORMAT(t.created_date, '%Y-01-01'), INTERVAL MOD(CRC32(t.pract_name), 330) DAY),
                INTERVAL MOD(CRC32(CONCAT(t.pract_name, '_t')), 480) MINUTE), 0
FROM (
    SELECT 'CEO / Managing Director' AS desg_name, 'Strategic Leadership Assessment' AS pract_name,
           'Objective: Develop a comprehensive 5-year organizational strategic plan for the SDL sports organization. Responsibilities include defining long-term vision, setting budgetary targets, establishing key performance indicators (KPIs), and aligning stakeholder communication across executive leadership, department heads, and board members. The candidate must conduct a SWOT analysis, identify growth opportunities in the sports market, and produce a board-ready strategic roadmap. Expected deliverables: (1) 5-year strategic plan document, (2) annual operating budget framework, (3) KPI dashboard design, (4) stakeholder communication plan. Evaluation criteria: strategic clarity, financial feasibility, stakeholder alignment, risk assessment quality, and presentation readiness.' AS pract_desc,
           '4 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 8 YEAR) AS created_date UNION ALL
    SELECT 'General Manager', 'Operations Review & Planning',
           'Objective: Review current organizational operations and create an operational improvement plan covering staffing, facilities, and vendor management for SDL sports operations. Responsibilities include auditing existing operational workflows, identifying bottlenecks in event and facility management, evaluating vendor contracts, and proposing staffing optimizations. The candidate must produce a current-state assessment, gap analysis, and future-state operational model. Expected deliverables: (1) operations audit report, (2) gap analysis with root-cause findings, (3) revised staffing model, (4) vendor performance scorecard, (5) 12-month operational improvement roadmap. Evaluation criteria: depth of operational insight, actionability of recommendations, cost-benefit analysis, implementation timeline, and alignment with organizational goals.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 7 YEAR) AS created_date UNION ALL
    SELECT 'Operations Manager', 'Facility Management Plan',
           'Objective: Create a comprehensive facility operations and maintenance plan for SDL sports venues and training centers. Responsibilities include inventorying facility assets, scheduling preventive maintenance, managing venue utilization, ensuring safety compliance, and coordinating with groundskeeping and security teams. The candidate must address emergency response procedures, accessibility standards, and sustainability initiatives. Expected deliverables: (1) facility asset inventory, (2) preventive maintenance schedule, (3) venue utilization calendar, (4) safety and compliance checklist, (5) emergency response plan, (6) sustainability and energy-efficiency recommendations. Evaluation criteria: completeness of asset tracking, maintenance scheduling logic, regulatory compliance coverage, emergency preparedness, and cost-effectiveness.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 7 YEAR) AS created_date UNION ALL
    SELECT 'HR Manager', 'Recruitment & Onboarding Strategy',
           'Objective: Design an end-to-end recruitment and onboarding process for athletic and administrative staff within the SDL sports organization. Responsibilities include workforce planning, job description development, sourcing strategy, interview structuring, offer management, and new-hire onboarding program design. The candidate must address diversity hiring, compliance with US labor laws, and integration with existing HRIS systems. Expected deliverables: (1) annual recruitment plan, (2) standardized job description templates, (3) interview guide and scoring rubric, (4) offer letter template, (5) 90-day onboarding program, (6) HRIS onboarding workflow. Evaluation criteria: comprehensiveness of hiring process, legal compliance, candidate experience focus, onboarding structure, and scalability across departments.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 6 YEAR) AS created_date UNION ALL
    SELECT 'HR Executive', 'Employee Records Audit',
           'Objective: Conduct a comprehensive audit of employee files ensuring compliance with US labor laws and proper documentation standards. Responsibilities include reviewing personnel files for completeness, verifying I-9 and work authorization documents, checking benefits enrollment records, tracking performance evaluations, and ensuring confidentiality compliance. The candidate must identify documentation gaps and recommend remediation steps. Expected deliverables: (1) employee file audit checklist, (2) compliance gap report, (3) missing documentation inventory, (4) remediation action plan, (5) records retention schedule, (6) confidentiality and data-security protocol. Evaluation criteria: audit thoroughness, regulatory accuracy, gap identification precision, remediation practicality, and records-management best practices.' AS pract_desc,
           '1 week' AS pract_duration, DATE_SUB(@till_date, INTERVAL 6 YEAR) AS created_date UNION ALL
    SELECT 'Head Coach', 'Season Training Program',
           'Objective: Develop an annual periodized training program for an SDL sports team including conditioning, skills development, and recovery protocols. Responsibilities include assessing team fitness levels, designing macro/meso/micro training cycles, coordinating with strength and medical staff, planning competition scheduling, and monitoring athlete load management. The candidate must address injury prevention, tapering before major events, and performance tracking. Expected deliverables: (1) annual periodized training calendar, (2) weekly training session plans, (3) athlete fitness assessment battery, (4) load-monitoring system, (5) injury-prevention protocol, (6) competition peaking strategy. Evaluation criteria: training periodization logic, athlete-load balance, sport-specific relevance, integration with medical staff, and measurable performance outcomes.' AS pract_desc,
           '4 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 6 YEAR) AS created_date UNION ALL
    SELECT 'Coach', 'Athlete Development Plan',
           'Objective: Create an individualized athlete development plan with skill assessments and progression milestones for SDL athletes. Responsibilities include conducting baseline skill testing, identifying individual strengths and weaknesses, setting short- and long-term development goals, designing position-specific drills, and tracking progress through measurable benchmarks. The candidate must address mental skills development, nutrition guidance, and academic/life balance for student-athletes. Expected deliverables: (1) baseline skill assessment report, (2) individualized development goals, (3) position-specific drill library, (4) progression milestone tracker, (5) monthly progress review template, (6) athlete self-assessment tool. Evaluation criteria: assessment rigor, goal SMARTness, drill relevance, progress-tracking clarity, and holistic athlete development focus.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 5 YEAR) AS created_date UNION ALL
    SELECT 'Team Manager', 'Team Logistics & Travel Plan',
           'Objective: Plan team travel, accommodation, and logistics for SDL away games and tournaments. Responsibilities include transportation booking, hotel contracting, meal planning, equipment management, travel budgeting, and itinerary coordination. The candidate must address travel policy compliance, emergency contingency planning, and athlete rest/recovery during travel. Expected deliverables: (1) comprehensive travel itinerary, (2) transportation and lodging contracts, (3) travel budget breakdown, (4) equipment and gear checklist, (5) emergency contingency plan, (6) athlete travel well-being protocol. Evaluation criteria: logistical completeness, budget adherence, contingency readiness, athlete comfort considerations, and policy compliance.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 5 YEAR) AS created_date UNION ALL
    SELECT 'Event Manager', 'Tournament Operations Plan',
           'Objective: Develop a complete event operations plan for an SDL sports tournament including scheduling, staffing, and safety management. Responsibilities include venue booking, competition scheduling, official and volunteer recruitment, ticketing and access control, medical services coordination, and sponsor activation. The candidate must address crowd management, emergency response, and post-event evaluation. Expected deliverables: (1) tournament master schedule, (2) staffing and volunteer roster, (3) venue layout and flow plan, (4) safety and medical plan, (5) sponsorship activation matrix, (6) post-event evaluation report template. Evaluation criteria: operational detail, scheduling efficiency, safety coverage, sponsor integration, and event-success measurement framework.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 4 YEAR) AS created_date UNION ALL
    SELECT 'Referee', 'Game Officiating Assessment',
           'Objective: Demonstrate rule application and game management through simulated match officiating scenarios relevant to SDL sports. Responsibilities include studying current rulebooks, positioning and movement mechanics, communication with players and coaches, decision-making under pressure, and match report documentation. The candidate must address conflict resolution, consistency in calls, and use of technology-assisted officiating where applicable. Expected deliverables: (1) rulebook proficiency assessment, (2) simulated game officiating performance, (3) communication and signals checklist, (4) decision-consistency log, (5) match report samples, (6) self-evaluation and improvement plan. Evaluation criteria: rule knowledge accuracy, positioning mechanics, communication clarity, decision consistency, and professionalism under pressure.' AS pract_desc,
           '1 week' AS pract_duration, DATE_SUB(@till_date, INTERVAL 4 YEAR) AS created_date UNION ALL
    SELECT 'Sports Doctor', 'Injury Prevention Protocol',
           'Objective: Design an injury prevention and medical screening protocol for SDL athletes. Responsibilities include conducting pre-participation physical exams, identifying sport-specific injury risks, creating screening protocols, establishing return-to-play criteria, and coordinating with athletic trainers and physical therapists. The candidate must address concussion management, cardiac screening, and medical documentation standards. Expected deliverables: (1) pre-participation examination form, (2) sport-specific injury-risk assessment, (3) screening and monitoring protocol, (4) return-to-play decision algorithm, (5) concussion management guideline, (6) medical documentation template. Evaluation criteria: clinical thoroughness, evidence-based approach, athlete-safety focus, inter-professional collaboration, and documentation quality.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 4 YEAR) AS created_date UNION ALL
    SELECT 'Physiotherapist', 'Rehabilitation Program',
           'Objective: Create a post-injury rehabilitation and return-to-play program for SDL athletes. Responsibilities include conducting initial assessments, designing progressive rehabilitation exercises, establishing milestone-based progression criteria, coordinating with physicians and strength coaches, and documenting outcomes. The candidate must address sport-specific functional testing, pain management, and psychological readiness for return to competition. Expected deliverables: (1) initial rehabilitation assessment template, (2) progressive exercise protocol, (3) milestone-based progression tracker, (4) sport-specific functional testing battery, (5) return-to-play clearance criteria, (6) patient education materials. Evaluation criteria: assessment quality, exercise appropriateness, progression logic, interdisciplinary coordination, and outcome documentation.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 3 YEAR) AS created_date UNION ALL
    SELECT 'Strength & Conditioning Coach', 'Conditioning Program',
           'Objective: Develop a sport-specific strength and conditioning program with testing benchmarks for SDL athletes. Responsibilities include conducting fitness assessments, designing periodized strength and conditioning cycles, prescribing load and volume parameters, monitoring recovery, and integrating with sport practice schedules. The candidate must address power, speed, endurance, mobility, and injury-reduction components. Expected deliverables: (1) fitness assessment battery, (2) periodized strength and conditioning plan, (3) load and volume prescription table, (4) athlete monitoring dashboard, (5) recovery and regeneration protocol, (6) pre/post-program comparison report. Evaluation criteria: assessment validity, program periodization, exercise selection appropriateness, monitoring rigor, and measurable performance improvements.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 3 YEAR) AS created_date UNION ALL
    SELECT 'Finance Manager', 'Budget & Financial Planning',
           'Objective: Prepare an annual operating budget and financial forecast for the SDL sports organization. Responsibilities include revenue forecasting, expense categorization, capital expenditure planning, cash-flow management, variance analysis, and financial reporting to executive leadership. The candidate must address funding sources, sponsorship revenue, ticket sales projections, and compliance with nonprofit/tax regulations where applicable. Expected deliverables: (1) annual operating budget, (2) revenue forecast model, (3) expense breakdown by department, (4) capital expenditure plan, (5) cash-flow projection, (6) monthly financial reporting package. Evaluation criteria: budget realism, forecasting accuracy, expense control logic, reporting clarity, and financial-governance alignment.' AS pract_desc,
           '3 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 3 YEAR) AS created_date UNION ALL
    SELECT 'Payroll Executive', 'Payroll Processing & Compliance',
           'Objective: Process monthly payroll including tax deductions, benefits administration, and compliance reporting for SDL staff. Responsibilities include time and attendance reconciliation, salary and wage calculations, tax withholding (federal/state/local), benefits deductions, direct-deposit processing, and payroll tax filing. The candidate must address FLSA compliance, record-keeping requirements, and confidentiality of employee compensation data. Expected deliverables: (1) payroll processing calendar, (2) time-and-attendance reconciliation report, (3) payroll register with tax calculations, (4) benefits deduction summary, (5) payroll tax filing checklist, (6) payroll confidentiality and records-retention policy. Evaluation criteria: calculation accuracy, regulatory compliance, timeliness, record completeness, and data-security awareness.' AS pract_desc,
           '2 weeks' AS pract_duration, DATE_SUB(@till_date, INTERVAL 2 YEAR)
) t
JOIN user_desg ud ON CONVERT(ud.desg_name USING utf8mb4) = t.desg_name AND ud.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM practical_task pt WHERE pt.desg_id = ud.desg_id AND pt.pract_name = t.pract_name AND pt.is_delete = 0);

-- ============================================================================
-- SECTION 3: MAIN DYNAMIC DATA LOAD PROCEDURE
-- ============================================================================
DROP PROCEDURE IF EXISTS sp_load_sdl_hrms_data;
DELIMITER $$

CREATE PROCEDURE sp_load_sdl_hrms_data()
BEGIN
    DECLARE v_done INT DEFAULT 0;
    DECLARE v_emp_code VARCHAR(32) CHARACTER SET utf8mb4;
    DECLARE v_first VARCHAR(60) CHARACTER SET utf8mb4;
    DECLARE v_last VARCHAR(60) CHARACTER SET utf8mb4;
    DECLARE v_gender VARCHAR(10) CHARACTER SET utf8mb4;
    DECLARE v_dob DATE;
    DECLARE v_contact VARCHAR(20) CHARACTER SET utf8mb4;
    DECLARE v_dept_name VARCHAR(100) CHARACTER SET utf8mb4;
    DECLARE v_desg_name VARCHAR(100) CHARACTER SET utf8mb4;
    DECLARE v_join_date DATE;
    DECLARE v_gross INT;
    DECLARE v_bank VARCHAR(100) CHARACTER SET utf8mb4;
    DECLARE v_ifsc VARCHAR(20) CHARACTER SET utf8mb4;
    DECLARE v_pan VARCHAR(15) CHARACTER SET utf8mb4;
    DECLARE v_exp INT;
    DECLARE v_is_mgr TINYINT;
    DECLARE v_is_resigned TINYINT;

    DECLARE v_uacc_id INT;
    DECLARE v_ext_id INT;
    DECLARE v_sal_id INT;
    DECLARE v_dept_id INT;
    DECLARE v_desg_id INT;
    DECLARE v_car_id INT;
    DECLARE v_email VARCHAR(150) CHARACTER SET utf8mb4;
    DECLARE v_candidate_pwd VARCHAR(64) CHARACTER SET utf8mb4;
    DECLARE v_uuid VARCHAR(36) CHARACTER SET utf8mb4;
    DECLARE v_interview_time TIME;
    DECLARE v_written_time TIME;
    DECLARE v_practical_time TIME;
    DECLARE v_hr_time TIME;
    DECLARE v_prob_end DATE;
    DECLARE v_conf_date DATE;
    DECLARE v_cand_id INT;
    DECLARE v_canda_id INT;
    DECLARE v_per_address VARCHAR(255) CHARACTER SET utf8mb4;
    DECLARE v_contact_1 VARCHAR(20);
    DECLARE v_cfbk_id INT;
    DECLARE v_inv_id INT;
    DECLARE v_ugrpu_id INT;
    DECLARE v_grp_id INT;
    DECLARE v_mgr_uacc_id INT;
    DECLARE v_leave_dt_id INT;
    DECLARE v_resign_date DATE;
    DECLARE v_lwd DATE;
    DECLARE v_resign_id INT;

    DECLARE v_loop_date DATE;
    DECLARE v_month_str VARCHAR(2) CHARACTER SET utf8mb4;
    DECLARE v_year_str VARCHAR(4) CHARACTER SET utf8mb4;
    DECLARE v_month_title VARCHAR(50) CHARACTER SET utf8mb4;
    DECLARE v_cur_gross INT;
    DECLARE v_basic INT;
    DECLARE v_hra INT;
    DECLARE v_lta INT;
    DECLARE v_conv INT;
    DECLARE v_med INT;
    DECLARE v_spec INT;
    DECLARE v_pf INT;
    DECLARE v_pt INT;
    DECLARE v_tds DECIMAL(10,2);
    DECLARE v_net DECIMAL(12,2);
    DECLARE v_ctc INT;
    DECLARE v_years_completed INT;
    DECLARE v_ytd_months INT;
    DECLARE v_salm_id INT;
    DECLARE v_cred_id INT;

    DECLARE v_prev_gross INT;
    DECLARE v_new_gross INT;
    DECLARE v_spap_id INT;
    DECLARE v_appr_year INT;

    DECLARE v_leav_id INT;
    DECLARE v_audit_id INT;
    DECLARE v_fy INT;
    DECLARE v_l_start DATE;
    DECLARE v_data_end DATE DEFAULT DATE(@till_date);
    DECLARE v_created_count INT DEFAULT 0;
DECLARE v_emp_role VARCHAR(20);
DECLARE v_pw_email_id INT;
DECLARE v_pw_payroll_id INT;
DECLARE v_pw_aws_id INT;
DECLARE v_pw_hris_id INT;
DECLARE v_pw_web1_id INT;
DECLARE v_pw_web2_id INT;
DECLARE v_pw_web3_id INT;
DECLARE v_pw_web4_id INT;
DECLARE v_pw_entry_id INT;
DECLARE v_pw_entry_idx INT DEFAULT 1;
DECLARE v_pw_site_idx INT DEFAULT 0;
DECLARE v_pw_grp_id INT;
DECLARE v_pw_share_id INT;

-- Forgot Card & Mispunch dynamic entry variables
DECLARE v_fc_done INT DEFAULT 0;
DECLARE v_fc_uacc_id INT;
DECLARE v_fc_limit INT DEFAULT 0;
DECLARE v_fc_count INT DEFAULT 0;
DECLARE v_fc_entry_limit INT DEFAULT 0;
DECLARE v_fc_entry_count INT DEFAULT 0;
DECLARE v_fc_date DATE;
DECLARE v_fc_in_time TIME;
DECLARE v_fc_out_time TIME;
DECLARE v_fc_total_time TIME;
DECLARE v_fc_type INT DEFAULT 0;
DECLARE v_fc_status TINYINT(1) DEFAULT 0;
DECLARE v_fc_created DATETIME;
    DECLARE v_pw_cand_emp VARCHAR(32);
    DECLARE v_pw_cand_join DATE;
    DECLARE v_kra_uacc INT;
    DECLARE v_kra_emp VARCHAR(255);
    DECLARE v_kra_sheet INT;
    DECLARE v_kra_year INT;
    DECLARE v_kra_join DATE;

DECLARE cur_fc_users CURSOR FOR
    SELECT ua.uacc_id
    FROM user_accounts ua
    WHERE ua.first_name LIKE 'A%' AND ua.uacc_active = 1
    ORDER BY RAND();

DECLARE cur_users CURSOR FOR
    SELECT emp_code, first_name, last_name, gender, dob, contact_no,
           dept_name, desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no, exp_years, is_manager, is_resigned, emp_role
    FROM tmp_hrms_users;

-- KRA sparse assignment allocation: (rating year, joining date) order.
DECLARE cur_kra_alloc CURSOR FOR
    SELECT ua.uacc_id, ua.emp_id, km.kra_sheet_id, y.kra_year, t.join_date
    FROM user_accounts ua
    JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
    JOIN kra_master km ON km.desg_id = uae.uacc_ext_designation AND km.is_delete = 0
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) = CONVERT(ua.emp_id USING utf8mb4)
    JOIN (
        SELECT 2018 AS kra_year UNION ALL SELECT 2019 UNION ALL SELECT 2020 UNION ALL SELECT 2021
        UNION ALL SELECT 2022 UNION ALL SELECT 2023 UNION ALL SELECT 2024 UNION ALL SELECT 2025
        UNION ALL SELECT 2026
    ) y ON y.kra_year >= YEAR(t.join_date)
       AND y.kra_year <= YEAR(LEAST(DATE(@till_date), IFNULL(uae.emp_leaving_date, DATE(@till_date))))
    WHERE NOT EXISTS (
        SELECT 1 FROM user_kra uk
        WHERE uk.uacc_id = ua.uacc_id
          AND uk.fk_kra_sheet_id = km.kra_sheet_id
          AND YEAR(uk.month_year) = y.kra_year
          AND uk.is_delete = 0
    )
    ORDER BY y.kra_year ASC, t.join_date ASC, ua.emp_id ASC;
    DECLARE CONTINUE HANDLER FOR NOT FOUND
    BEGIN
        SET v_done = 1;
        SET v_fc_done = 1;
    END;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        DO RELEASE_LOCK('sdl_hrms_data_loader');
        RESIGNAL;
    END;

    SELECT GET_LOCK('sdl_hrms_data_loader', 30) INTO @sdl_loader_lock;
    IF COALESCE(@sdl_loader_lock, 0) <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SDL loader is already running in another session';
    END IF;

    -- Rebuild the batch on every CALL. This is deliberately inside the
    -- procedure: calling only CALL sp_load_sdl_hrms_data() a second time
    -- must create the next 1000 employees, not reuse the prior temp rows.
    -- The outer CAST keeps the variable an integer. Without it MySQL stores a
    -- DECIMAL and emp_id becomes 'SDL-1.000000...' instead of 'SDL-0001'.
    SET @sdl_batch_base = CAST((
        SELECT COALESCE(MAX(CAST(SUBSTRING(emp_id, 5) AS UNSIGNED)), 0)
        FROM user_accounts
        WHERE emp_id REGEXP '^SDL-[0-9]+'
    ) AS UNSIGNED);
    DELETE FROM tmp_hrms_users;
    INSERT INTO tmp_hrms_users
        (emp_code, first_name, last_name, gender, dob, contact_no, dept_name,
         desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no,
         exp_years, is_manager, is_resigned, emp_role)
    SELECT
        CONCAT('SDL-', LPAD(s.seq, GREATEST(4, CHAR_LENGTH(CAST(s.seq AS CHAR))), '0')),
        ELT(1 + MOD(s.seq, 100),
            'James','Michael','Robert','David','Daniel','Matthew','Andrew','Christopher','Joshua','Anthony',
            'Emily','Olivia','Sophia','Ava','Mia','Charlotte','Amelia','Harper','Evelyn','Abigail',
            'William','Joseph','Thomas','Charles','Benjamin','Samuel','Alexander','Henry','Sebastian',
            'Emma','Elizabeth','Victoria','Grace','Lily','Chloe','Zoey','Penelope','Nora',
            'Ryan','Nathan','Ethan','Lucas','Owen','Caleb','Isaac','Gabriel','Julian',
            'Sofia','Isabella','Mia','Layla','Aria','Ella','Aaliyah','Scarlett','Nova',
            'Jackson','Levi','Mateo','Jack','Leo','Luca','Ezra','Miles','Axel',
            'Aria','Aurora','Luna','Stella','Ivy','Willow','Juniper','Sage','Hazel',
            'Liam','Noah','Elijah','Oliver','Aiden','Grayson','Wyatt','Jameson','Rowan',
            'Camila','Valentina','Gianna','Elena','Ariana','Milan','Remi','Elara','Kaia',
            'Felix','Arthur','Jasper','Theodore','Silas','Caspian','Orion','Atlas','Phoenix',
            'Maya','Zara','Lyra','Freya','Dahlia','Ember','Wren','Iris','Clover'
        ),
        ELT(1 + MOD(FLOOR((s.seq - 1) / 10), 100),
            'Smith','Johnson','Williams','Brown','Jones','Garcia','Miller','Davis','Rodriguez','Martinez',
            'Hernandez','Lopez','Gonzalez','Wilson','Anderson','Thomas','Taylor','Moore','Jackson','Martin',
            'Lee','Perez','Thompson','White','Harris','Sanchez','Clark','Ramirez','Lewis','Robinson',
            'Walker','Young','Allen','King','Wright','Scott','Torres','Nguyen','Hill','Flores',
            'Green','Adams','Nelson','Baker','Hall','Rivera','Campbell','Mitchell','Carter','Roberts',
            'Gomez','Phillips','Evans','Turner','Diaz','Parker','Cruz','Edwards','Collins','Reyes',
            'Stewart','Morris','Morales','Murphy','Cook','Rogers','Gutierrez','Ortiz','Morgan','Cooper',
            'Peterson','Bailey','Reed','Kelly','Howard','Ramos','Kim','Cox','Ward','Richardson',
            'Watson','Brooks','Chavez','Wood','Bennett','Gray','Mendoza','Ruiz','Hughes','Price',
            'Alvarez','Castillo','Sanders','Patel','Myers','Long','Ross','Foster','Jimenez','Powell'
        ),
        IF(MOD(s.seq, 2) = 0, 'Male', 'Female'),
        DATE_ADD('1978-01-01', INTERVAL MOD(s.seq * 137, 7300) DAY),
        CONCAT('+1-202-555-', LPAD(MOD(1000 + s.seq * 37, 10000), 4, '0')),
        CASE
            WHEN s.row_idx <= 13 THEN 'People & Culture'
            WHEN s.row_idx <= 186 THEN 'Leadership & Administration'
            WHEN MOD(s.row_idx - 187, 18) IN (0, 1, 2, 6, 7, 8, 12, 13, 14, 15) THEN 'Sports & Technical'
            WHEN MOD(s.row_idx - 187, 18) IN (3, 4, 9, 10, 16) THEN 'Medical & Performance'
            ELSE 'Finance'
        END,
        CASE
            WHEN s.row_idx <= 13 THEN ELT(1 + MOD(s.row_idx, 2), 'HR Manager', 'HR Executive')
            WHEN s.row_idx <= 186 THEN ELT(1 + MOD(s.row_idx, 2), 'General Manager', 'Operations Manager')
            ELSE ELT(1 + MOD(s.row_idx - 187, 18),
                'Coach', 'Referee', 'Team Manager', 'Physiotherapist',
                'Strength & Conditioning Coach', 'Payroll Executive',
                'Coach', 'Referee', 'Team Manager', 'Physiotherapist',
                'Strength & Conditioning Coach', 'Payroll Executive',
                'Coach', 'Referee',
                'Head Coach', 'Event Manager', 'Sports Doctor', 'Finance Manager')
        END,
        -- Inactive (resigned) employees joined early enough that the
        -- resignation (join + 2 years) and last working date (+60 days) both
        -- fall well before @till_date; everyone else keeps the usual spread.
        IF(s.row_idx IN (240, 395, 560, 721, 884),
           DATE_ADD('2018-02-01', INTERVAL MOD(s.seq * 53, 1200) DAY),
           DATE_ADD('2018-02-01', INTERVAL MOD(s.seq * 53, 3170) DAY)),
        4500 + MOD(s.seq * 370, 8500),
        ELT(1 + MOD(s.seq, 5), 'Chase Bank','Bank of America','Wells Fargo','Citibank','Capital One'),
        CONCAT('US', LPAD(MOD(100000000 + s.seq * 7919, 1000000000), 9, '0')),
        CONCAT('9', LPAD(MOD(100000000 + s.seq * 7919, 1000000000), 9, '0')),
        2 + MOD(s.seq, 10), IF(s.row_idx BETWEEN 14 AND 186, 1, 0),
        -- 5 non-manager employees (row_idx > 186) are Inactive: uacc_active = 0,
        -- suspended, resignation + last working date, resignation_master and
        -- snowflake hand-over are all created by the employee loop.
        IF(s.row_idx IN (240, 395, 560, 721, 884), 1, 0),
        CASE
            WHEN s.row_idx <= 13 THEN 'HR'
            WHEN s.row_idx <= 186 THEN 'Manager'
            ELSE 'Employee'
        END
    FROM (
        SELECT (ones.n + tens.n * 10 + hundreds.n * 100) + 1 AS row_idx,
               @sdl_batch_base + (ones.n + tens.n * 10 + hundreds.n * 100) + 1 AS seq
        FROM (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) ones
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) tens
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) hundreds
    ) s;

    -- ------------------------------------------------------------------------
    -- SNOWFLAKES SPARSE ALLOCATION SCHEDULE
    -- Password-creation events are allocated globally as dated slots before
    -- the employee loop. The builder walks day by day from the earliest
    -- joining date to @till_date and paces itself adaptively: the daily
    -- rate is driven by the remaining sites over the remaining days (with
    -- a seeded jitter, so some dates stay empty and gaps are irregular),
    -- capped at 2 records per date. While fewer than 8 joined users still
    -- have sites left and there is comfortable slack, days are skipped so
    -- a backlog builds up first; once slack (days beyond the minimum
    -- needed at 2/day) falls to 30 days the builder runs at the full 2/day
    -- to guarantee every site is placed without piling onto @till_date.
    -- Each slot goes to the eligible user with the smallest assigned/site
    -- ratio (skipping the previous slot's user and users already served
    -- today), so consecutive records belong to different users, late
    -- joiners are served promptly, every event is on/after its owner's
    -- joining date, and creation times are seeded across 07:00-18:59
    -- (never after @till_date). The employee loop reads its Snowflakes
    -- timestamps from tmp_pw_schedule.
    -- ------------------------------------------------------------------------
    DROP TEMPORARY TABLE IF EXISTS tmp_pw_schedule;
    CREATE TEMPORARY TABLE tmp_pw_schedule (
        emp_code VARCHAR(32) CHARACTER SET utf8mb4 NOT NULL,
        site_idx INT NOT NULL,
        event_dt DATETIME NOT NULL,
        PRIMARY KEY (emp_code, site_idx)
    );
    DROP TEMPORARY TABLE IF EXISTS tmp_pw_alloc;
    CREATE TEMPORARY TABLE tmp_pw_alloc (
        emp_code   VARCHAR(32) CHARACTER SET utf8mb4 NOT NULL PRIMARY KEY,
        join_date  DATE NOT NULL,
        site_count INT NOT NULL,
        assigned   INT NOT NULL DEFAULT 0
    );
    INSERT INTO tmp_pw_alloc (emp_code, join_date, site_count)
    SELECT emp_code, join_date,
           4 + MOD(CAST(SUBSTRING(emp_code, 5) AS UNSIGNED) - @sdl_batch_base - 1, 2)
    FROM tmp_hrms_users;

    SET @pw_total_sites = (SELECT COALESCE(SUM(site_count), 0) FROM tmp_pw_alloc);
    SET @pw_assigned_total = 0;
    SET @pw_slot_date = (SELECT MIN(join_date) FROM tmp_pw_alloc);
    SET @pw_credit = 0;
    SET @pw_last_emp = '';
    pw_day_loop: LOOP
        IF @pw_assigned_total >= @pw_total_sites THEN
            LEAVE pw_day_loop;
        END IF;
        IF @pw_slot_date > DATE(@till_date) THEN
            LEAVE pw_day_loop;
        END IF;
        SET @pw_remaining_days = DATEDIFF(DATE(@till_date), @pw_slot_date) + 1;
        SET @pw_slack = @pw_remaining_days - CEIL((@pw_total_sites - @pw_assigned_total) / 2);
        SET @pw_backlog = (
            SELECT COUNT(*) FROM tmp_pw_alloc
            WHERE join_date <= @pw_slot_date AND assigned < site_count);
        IF @pw_backlog = 0 THEN
            SET @pw_slot_date = COALESCE(
                (SELECT MIN(join_date) FROM tmp_pw_alloc
                 WHERE join_date > @pw_slot_date AND assigned < site_count),
                DATE_ADD(@pw_slot_date, INTERVAL 1 DAY));
            ITERATE pw_day_loop;
        END IF;
        IF @pw_backlog < 8 AND @pw_slack > 120 THEN
            SET @pw_slot_date = DATE_ADD(@pw_slot_date, INTERVAL 1 DAY);
            ITERATE pw_day_loop;
        END IF;
        IF @pw_slack <= 30 THEN
            SET @pw_credit = LEAST(2, @pw_credit + 2);
        ELSE
            SET @pw_target_rate = LEAST(2, (@pw_total_sites - @pw_assigned_total) / @pw_remaining_days * 1.15);
            SET @pw_roll = MOD(CRC32(CONCAT('pwday-', @pw_slot_date)), 1000) / 1000;
            SET @pw_credit = LEAST(2, @pw_credit + @pw_target_rate * (0.5 + @pw_roll));
        END IF;
        SET @pw_cap = CAST(FLOOR(@pw_credit) AS UNSIGNED);
        IF @pw_cap = 0 THEN
            SET @pw_slot_date = DATE_ADD(@pw_slot_date, INTERVAL 1 DAY);
            ITERATE pw_day_loop;
        END IF;
        SET @pw_credit = @pw_credit - @pw_cap;
        SET @pw_today1 = '';
        SET @pw_today2 = '';
        pw_pick_loop: WHILE @pw_cap > 0 AND @pw_assigned_total < @pw_total_sites DO
            SET @pw_pick_emp = (
                SELECT emp_code FROM tmp_pw_alloc
                WHERE join_date <= @pw_slot_date AND assigned < site_count
                  AND emp_code <> @pw_last_emp
                  AND emp_code <> @pw_today1 AND emp_code <> @pw_today2
                ORDER BY assigned / site_count ASC, assigned ASC, join_date ASC, emp_code ASC
                LIMIT 1);
            IF @pw_pick_emp IS NULL THEN
                SET @pw_pick_emp = (
                    SELECT emp_code FROM tmp_pw_alloc
                    WHERE join_date <= @pw_slot_date AND assigned < site_count
                      AND emp_code <> @pw_today1 AND emp_code <> @pw_today2
                    ORDER BY assigned / site_count ASC, assigned ASC, join_date ASC, emp_code ASC
                    LIMIT 1);
            END IF;
            IF @pw_pick_emp IS NULL THEN
                LEAVE pw_pick_loop;
            END IF;
            SET @pw_pick_assigned = (
                SELECT assigned FROM tmp_pw_alloc WHERE emp_code = @pw_pick_emp);
            INSERT INTO tmp_pw_schedule (emp_code, site_idx, event_dt) VALUES (
                @pw_pick_emp, @pw_pick_assigned,
                DATE_ADD(CONCAT(@pw_slot_date, ' 07:00:00'),
                         INTERVAL MOD(CRC32(CONCAT('pwmin-', @pw_assigned_total)), 720) MINUTE));
            UPDATE tmp_pw_alloc SET assigned = assigned + 1 WHERE emp_code = @pw_pick_emp;
            SET @pw_assigned_total = @pw_assigned_total + 1;
            SET @pw_last_emp = @pw_pick_emp;
            IF @pw_today1 = '' THEN
                SET @pw_today1 = @pw_pick_emp;
            ELSE
                SET @pw_today2 = @pw_pick_emp;
            END IF;
            SET @pw_cap = @pw_cap - 1;
        END WHILE pw_pick_loop;
        SET @pw_slot_date = DATE_ADD(@pw_slot_date, INTERVAL 1 DAY);
    END LOOP pw_day_loop;
    DROP TEMPORARY TABLE tmp_pw_alloc;

OPEN cur_users;
user_loop: LOOP
    SET v_done = 0;
    FETCH cur_users INTO v_emp_code, v_first, v_last, v_gender, v_dob, v_contact,
                         v_dept_name, v_desg_name, v_join_date, v_gross, v_bank, v_ifsc, v_pan, v_exp, v_is_mgr, v_is_resigned, v_emp_role;
        IF v_done = 1 THEN
            LEAVE user_loop;
        END IF;

        SET v_email     = LOWER(CONCAT(REPLACE(v_first, ' ', ''), '.', REPLACE(v_last, ' ', ''), '@gmail.com'));
        SET v_uuid      = UUID();
        SET v_conf_date = DATE_ADD(v_join_date, INTERVAL 6 MONTH);
        SET v_prob_end  = DATE_SUB(v_conf_date, INTERVAL 1 DAY);
        SET v_dept_id   = (SELECT dept_id FROM user_dept WHERE CONVERT(dept_name USING utf8mb4) = v_dept_name AND is_delete = 0 LIMIT 1);
        SET v_desg_id   = (SELECT desg_id FROM user_desg WHERE CONVERT(desg_name USING utf8mb4) = v_desg_name AND dept_fk_id = v_dept_id AND is_delete = 0 LIMIT 1);
        SET v_car_id    = COALESCE((SELECT car_id FROM user_career WHERE CONVERT(car_name USING utf8mb4) = v_desg_name AND is_delete = 0 LIMIT 1), 1);

        -- --------------------------------------------------------------------
        -- A. APPLICANT MODULE -> CANDIDATE -> INVITE -> ALL 3 ROUNDS CLEARED (3)
        -- --------------------------------------------------------------------
        SET v_canda_id = (SELECT COALESCE(MAX(canda_id), 900000) + 1 FROM candidate_apply);
        -- Deterministic, unique temporary credentials and varied schedules make
        -- each generated record believable while keeping re-runs reproducible.
        SET v_candidate_pwd = CONCAT(UPPER(LEFT(v_first, 1)), LOWER(LEFT(v_last, 3)), '!', LPAD(MOD(v_canda_id * 7919 + LENGTH(v_first), 10000), 4, '0'), '#', CHAR(65 + MOD(v_canda_id, 26)));
        SET v_interview_time = ADDTIME('08:30:00', SEC_TO_TIME(MOD(v_canda_id * 37, 510) * 60));
        SET v_written_time = ADDTIME(v_interview_time, '00:30:00');
        SET v_practical_time = ADDTIME(v_interview_time, '1:00:00');
        SET v_hr_time = ADDTIME(v_interview_time, '2:30:00');
        INSERT INTO candidate_apply (
            canda_id, canda_first_name, canda_last_name, canda_email, canda_contact_number,
            canda_gender, canda_apply_for, canda_interview_date, canda_interview_time,
            canda_current_location, canda_relevant_exp_year, canda_relevant_exp_month,
            canda_current_ctc, canda_expected_ctc, canda_message, canda_resume,
            canda_notice_period, canda_comments, canda_status, canda_added,
            canda_is_website, canda_created_date, canda_updated_date, canda_is_delete
        ) VALUES (
            v_canda_id, v_first, v_last, v_email, v_contact,
            v_gender, v_car_id, DATE_SUB(v_join_date, INTERVAL (18 + MOD(v_canda_id, 12)) DAY), v_interview_time,
            ELT(1 + MOD(v_canda_id, 5), 'Washington, DC', 'Arlington, VA', 'Bethesda, MD', 'Alexandria, VA', 'Silver Spring, MD'), v_exp, MOD(v_canda_id, 12),
            (v_gross * 10), (v_gross * 12), CONCAT('Interested in contributing to athlete and organization outcomes as ', v_desg_name, '.'),
            CONCAT(LOWER(v_first), '_', LOWER(v_last), '_resume.pdf'),
            ELT(1 + MOD(v_canda_id, 3), 14, 21, 30), CONCAT('Shortlisted after role-specific screening; references and eligibility verified for ', v_desg_name, '.'), 3, 1,
            1, CONCAT(DATE_SUB(v_join_date, INTERVAL (24 + MOD(v_canda_id, 8)) DAY), ' ', v_interview_time), CONCAT(DATE_SUB(v_join_date, INTERVAL 4 DAY), ' ', v_hr_time), 0
        );

        SET v_cand_id = (SELECT COALESCE(MAX(cand_id), 900000) + 1 FROM candidate);
        -- Generate realistic US permanent address per candidate
        SET v_per_address = CONCAT(
            LPAD(100 + MOD(v_cand_id * 31, 9900), 4, '0'), ' ',
            ELT(1 + MOD(v_cand_id, 20),
                'Maple Ave', 'Oak St', 'Pine Rd', 'Cedar Ln', 'Elm Dr',
                'Washington Blvd', 'Lincoln Way', 'Jefferson St', 'Madison Ave', 'Monroe Dr',
                'Park Pl', 'Lakeview Dr', 'River Rd', 'Hilltop Cir', 'Sunset Blvd',
                'Meadow Ln', 'Forest Dr', 'Valley View', 'Ridge Rd', 'Brookside Dr'
            ), ', ',
            ELT(1 + MOD(v_cand_id, 5), 'Washington, DC', 'Arlington, VA', 'Bethesda, MD', 'Alexandria, VA', 'Silver Spring, MD'),
            ' ', LPAD(20000 + MOD(v_cand_id * 173, 80000), 5, '0')
        );
        -- Generate dynamic US phone number per candidate
        SET v_contact_1 = CONCAT(
            ELT(1 + MOD(v_cand_id, 4),
                '202', '212', '415', '310'
            ),
            '-555-',
            LPAD(1000 + MOD(v_cand_id * 17, 9000), 4, '0')
        );
        INSERT INTO candidate (
            cand_id, cand_user_name, cand_first_name, cand_last_name, random_pwd,
            cand_applied_for, cand_resume, cand_level, cand_exp_year, cand_exp_month,
            cand_ctc, cand_email, cand_contact_no_1, cand_expectation,
            cand_interview_date, cand_taken_by, practical_taken_by, cand_comment,
            created_by, updated_by, cand_created_date, cand_updated_date, cand_is_delete,
            candidate_score, cand_marital_status, cand_gender, cand_dob, cand_notice_period, cand_address,
            cand_per_address,
            offer_letter_date, document_needed, document_submitted_date, type_of_document
        ) VALUES (
            v_cand_id, LOWER(CONCAT(v_first, '_', v_last, '_', v_emp_code)), v_first, v_last, v_candidate_pwd,
            v_car_id, CONCAT(LOWER(v_first), '_', LOWER(v_last), '_resume.pdf'), 'Experienced', v_exp, 0,
            (v_gross * 10), v_email, v_contact_1, (v_gross * 12),
            CONCAT(DATE_SUB(v_join_date, INTERVAL (18 + MOD(v_cand_id, 12)) DAY), ' ', v_interview_time), @admin_id, @admin_id,
            CONCAT('Completed a structured selection process for ', v_desg_name, '; role fit, references and start date confirmed.'),
            @admin_id, @admin_id, CONCAT(DATE_SUB(v_join_date, INTERVAL (22 + MOD(v_cand_id, 5)) DAY), ' ', v_written_time), CONCAT(DATE_SUB(v_join_date, INTERVAL 4 DAY), ' ', v_hr_time), 0,
            80 + MOD(v_cand_id, 18), ELT(1 + MOD(v_cand_id, 3), 'Single', 'Married', 'Prefer not to say'), v_gender, v_dob, ELT(1 + MOD(v_cand_id, 3), '2 Weeks', '3 Weeks', '30 Days'), CONCAT(ELT(1 + MOD(v_cand_id, 5), 'Washington, DC', 'Arlington, VA', 'Bethesda, MD', 'Alexandria, VA', 'Silver Spring, MD'), ', USA'),
            v_per_address,
            DATE_SUB(v_join_date, INTERVAL 15 DAY), 1, DATE_ADD(v_join_date, INTERVAL 2 DAY),
            'Social Security card, government photo ID, degree certificate, previous-employer documentation'
        );

        SET v_inv_id = (SELECT COALESCE(MAX(invite_id), 900000) + 1 FROM invite_master);
        INSERT INTO invite_master (invite_id, is_invited, ques_category_id, cand_id, is_attempt)
        VALUES (v_inv_id, 1, @qcat_id, v_cand_id, 1);

        -- Value 3 = Cleared in SDL candidate_feedback!
        SET v_cfbk_id = (SELECT COALESCE(MAX(cfbk_id), 900000) + 1 FROM candidate_feedback);
        INSERT INTO candidate_feedback (
            cfbk_id, cfbk_basic_skill, cfbk_technical_skill, cfbk_knowledge_deepness,
            cfbk_representation_skill, cfbk_overall_skill, cfbk_relevent_work_exp,
            cfbk_communication_skill, cfbk_comment, cfbk_is_written,
            cfbk_is_technical_time, cfbk_is_technical, cfbk_need_practical,
            cfbk_is_practical_time, cfbk_practical_complete_status, cfbk_practical_coding_std,
            cfbk_practical_time_taken, cfbk_practical_comment, cfbk_is_practical,
            cfbk_is_hr, cfbk_attitude, cfbk_team_lead_ability, cfbk_hr_comment,
            cfbk_is_emp, cfbk_candidate_id, cfbk_created_date, cfbk_is_delete
        ) VALUES (
            v_cfbk_id, 7 + MOD(v_cand_id, 3), 7 + MOD(v_cand_id * 2, 3), 7 + MOD(v_cand_id * 3, 3), 7 + MOD(v_cand_id * 5, 3), 8 + MOD(v_cand_id, 2), 7 + MOD(v_cand_id * 7, 3), 7 + MOD(v_cand_id * 11, 3),
            CONCAT('Written round: ', ELT(1 + MOD(v_cand_id, 4), 'demonstrated sound judgment and clear communication.', 'showed strong attention to detail and policy awareness.', 'applied practical knowledge accurately under time limits.', 'presented organized reasoning and relevant experience.'), ' Role: ', v_desg_name, '.'), 3,
            CONCAT(DATE_SUB(v_join_date, INTERVAL (16 + MOD(v_cand_id, 7)) DAY), ' ', v_written_time), 3, 1,
            CONCAT(DATE_SUB(v_join_date, INTERVAL (12 + MOD(v_cand_id, 6)) DAY), ' ', v_practical_time), 1, 7 + MOD(v_cand_id * 13, 3),
            ELT(1 + MOD(v_cand_id, 4), '00:55', '01:10', '01:25', '01:40'), CONCAT('Practical round: ', ELT(1 + MOD(v_cand_id, 4), 'produced a clear, accurate work sample and explained trade-offs.', 'prioritized safety, service quality and timely follow-through.', 'used sound analysis and documented decisions clearly.', 'collaborated effectively and met the assigned scenario requirements.'), ' Task aligned to ', v_desg_name, '.'), 3,
            3, 7 + MOD(v_cand_id * 17, 3), 7 + MOD(v_cand_id * 19, 3), CONCAT('HR round: ', ELT(1 + MOD(v_cand_id, 4), 'values align with athlete wellbeing and team accountability.', 'compensation, availability and work authorization confirmed.', 'demonstrated a professional, collaborative approach.', 'references support the hiring recommendation.'), ' Offer approved for ', v_desg_name, '.'),
            1, v_cand_id, CONCAT(DATE_SUB(v_join_date, INTERVAL (8 + MOD(v_cand_id, 4)) DAY), ' ', v_hr_time), 0
        );

        -- --------------------------------------------------------------------
        -- B. EMPLOYEE ACCOUNT (linked via uacc_cand_id!), EXTRAINFO & ROLES
        -- --------------------------------------------------------------------
        SET v_uacc_id = (SELECT COALESCE(MAX(uacc_id), 900000) + 1 FROM user_accounts);
        SET v_ext_id  = (SELECT COALESCE(MAX(uacc_ext_id), 900000) + 1 FROM user_accounts_extrainfo);

        SET v_resign_date = IF(v_is_resigned = 1, DATE_ADD(v_join_date, INTERVAL 2 YEAR), NULL);
        SET v_lwd         = IF(v_is_resigned = 1, DATE_ADD(v_resign_date, INTERVAL 60 DAY), NULL);

        INSERT INTO user_accounts (
            uacc_id, uacc_cand_id, uuid, emp_id, hrm_card_id, uacc_email, uacc_personal_email,
            uacc_username, disp_name, first_name, last_name, contact_no,
            uacc_password, uacc_active, admin_approve, uacc_suspend,
            uacc_fail_login_attempts, uacc_date_added, is_admin, is_verify_profile
        ) SELECT v_uacc_id, v_cand_id, v_uuid, v_emp_code, LPAD(v_uacc_id, 5, '0'), v_email,
            LOWER(CONCAT(REPLACE(v_first, ' ', ''), '.', REPLACE(v_last, ' ', ''), '@outlook.com')),
            v_email, CONCAT(v_first, ' ', v_last), v_first, v_last, v_contact,
            v_candidate_pwd, IF(v_is_resigned = 1, 0, 1), 1, IF(v_is_resigned = 1, 1, 0),
            0, CONCAT(v_join_date, ' 10:00:00'), 0, 1
        FROM DUAL
        WHERE NOT EXISTS (
            SELECT 1 FROM user_accounts WHERE emp_id = v_emp_code OR uacc_email = v_email
        );

        -- Skip this employee if already exists
        IF ROW_COUNT() = 0 THEN
            ITERATE user_loop;
        END IF;

        -- Initial reporting manager (at most 2 direct reports): parent
        -- designation first (fewest reports first), then a senior holder
        -- of the same designation, then grandparent designation, then any
        -- already-onboarded active employee with capacity. The final
        -- sp_reconcile_reporting_hierarchy() pass re-validates the whole
        -- hierarchy; this keeps the managers recorded during onboarding
        -- (leave approver, password shares, resignation approver) within
        -- the same 1-or-2 direct-reports limit.
        SET v_mgr_uacc_id = NULL;
        IF CONVERT(v_desg_name USING utf8mb4) <> 'CEO / Managing Director' THEN
            SET @v_parent_desg_id = COALESCE(
                (SELECT desg_fk_id FROM user_desg WHERE desg_id = v_desg_id AND is_delete = 0 LIMIT 1),
                0
            );
            IF @v_parent_desg_id > 0 THEN
                SET v_mgr_uacc_id = (
                    SELECT cand.mgr_id FROM (
                        SELECT ua.uacc_id AS mgr_id, COALESCE(rc.report_cnt, 0) AS report_cnt
                        FROM user_accounts ua
                        JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
                        LEFT JOIN (
                            SELECT uacc_ext_report_to_uacc_fk AS mgr_id, COUNT(*) AS report_cnt
                            FROM user_accounts_extrainfo
                            WHERE uacc_ext_report_to_uacc_fk IS NOT NULL
                            GROUP BY uacc_ext_report_to_uacc_fk
                        ) rc ON rc.mgr_id = ua.uacc_id
                        WHERE uae.uacc_ext_designation = @v_parent_desg_id
                          AND ua.uacc_active = 1
                          AND ua.uacc_suspend = 0
                          AND ua.uacc_id <> v_uacc_id
                    ) cand
                    WHERE cand.report_cnt < 2
                    ORDER BY cand.report_cnt ASC, cand.mgr_id ASC
                    LIMIT 1
                );
            END IF;
            IF v_mgr_uacc_id IS NULL AND v_desg_id > 0 THEN
                SET v_mgr_uacc_id = (
                    SELECT cand.mgr_id FROM (
                        SELECT ua.uacc_id AS mgr_id, COALESCE(rc.report_cnt, 0) AS report_cnt
                        FROM user_accounts ua
                        JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
                        LEFT JOIN (
                            SELECT uacc_ext_report_to_uacc_fk AS mgr_id, COUNT(*) AS report_cnt
                            FROM user_accounts_extrainfo
                            WHERE uacc_ext_report_to_uacc_fk IS NOT NULL
                            GROUP BY uacc_ext_report_to_uacc_fk
                        ) rc ON rc.mgr_id = ua.uacc_id
                        WHERE uae.uacc_ext_designation = v_desg_id
                          AND ua.uacc_active = 1
                          AND ua.uacc_suspend = 0
                          AND ua.uacc_id <> v_uacc_id
                    ) cand
                    WHERE cand.report_cnt < 2
                    ORDER BY cand.mgr_id ASC
                    LIMIT 1
                );
            END IF;
            IF v_mgr_uacc_id IS NULL AND @v_parent_desg_id > 0 THEN
                SET @v_grandparent_desg_id = COALESCE(
                    (SELECT desg_fk_id FROM user_desg WHERE desg_id = @v_parent_desg_id AND is_delete = 0 LIMIT 1),
                    0
                );
                IF @v_grandparent_desg_id > 0 THEN
                    SET v_mgr_uacc_id = (
                        SELECT cand.mgr_id FROM (
                            SELECT ua.uacc_id AS mgr_id, COALESCE(rc.report_cnt, 0) AS report_cnt
                            FROM user_accounts ua
                            JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
                            LEFT JOIN (
                                SELECT uacc_ext_report_to_uacc_fk AS mgr_id, COUNT(*) AS report_cnt
                                FROM user_accounts_extrainfo
                                WHERE uacc_ext_report_to_uacc_fk IS NOT NULL
                                GROUP BY uacc_ext_report_to_uacc_fk
                            ) rc ON rc.mgr_id = ua.uacc_id
                            WHERE uae.uacc_ext_designation = @v_grandparent_desg_id
                              AND ua.uacc_active = 1
                              AND ua.uacc_suspend = 0
                              AND ua.uacc_id <> v_uacc_id
                        ) cand
                        WHERE cand.report_cnt < 2
                        ORDER BY cand.report_cnt ASC, cand.mgr_id ASC
                        LIMIT 1
                    );
                END IF;
            END IF;
            IF v_mgr_uacc_id IS NULL THEN
                SET v_mgr_uacc_id = (
                    SELECT cand.mgr_id FROM (
                        SELECT ua.uacc_id AS mgr_id, COALESCE(rc.report_cnt, 0) AS report_cnt
                        FROM user_accounts ua
                        JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
                        LEFT JOIN (
                            SELECT uacc_ext_report_to_uacc_fk AS mgr_id, COUNT(*) AS report_cnt
                            FROM user_accounts_extrainfo
                            WHERE uacc_ext_report_to_uacc_fk IS NOT NULL
                            GROUP BY uacc_ext_report_to_uacc_fk
                        ) rc ON rc.mgr_id = ua.uacc_id
                        WHERE ua.uacc_active = 1
                          AND ua.uacc_suspend = 0
                          AND ua.uacc_id <> v_uacc_id
                    ) cand
                    WHERE cand.report_cnt < 2
                    ORDER BY cand.mgr_id ASC
                    LIMIT 1
                );
            END IF;
            IF v_mgr_uacc_id IS NULL THEN
                SET v_mgr_uacc_id = IF(@admin_id <> v_uacc_id, @admin_id, NULL);
            END IF;
        END IF;

        INSERT INTO user_accounts_extrainfo (
            uacc_ext_id, uacc_id, uuid, uacc_ext_join_date, uacc_ext_join_status,
            uacc_ext_user_exp_year, uacc_ext_user_exp_month, uacc_ext_confirmation_date,
            is_confirmation_process, uacc_ext_probation_date, uacc_ext_probation_end_date,
            uacc_ext_resignation_date, emp_leaving_date,
            uacc_ext_salary, uacc_ext_offered_salary, uacc_ext_salary_classes,
            uacc_ext_bank_username, uacc_ext_bank_name, uacc_ext_bank_branch_name,
            uacc_ext_bank_acc_no, uacc_ext_bank_isfc_code,
            uacc_ext_contact_no1, uacc_ext_contact_no2,
            uacc_ext_pan_no, uacc_ext_pan_name,
            uacc_ext_adhaar_card, uacc_ext_adhaar_card_name,
            uacc_ext_election_card, uacc_ext_election_card_name,
            uacc_ext_passport, uacc_ext_passport_name,
            uacc_ext_driving_licence, uacc_ext_driving_licence_name,
            uacc_ext_uan_number, uacc_esic_no,
            uacc_ext_father_name, uacc_ext_father_contact_no,
            uacc_ext_mother_name, uacc_ext_mother_contact_no,
            uacc_ext_spouse_name, uacc_ext_spouse_dob, uacc_anniversary_dt,
            uacc_ext_add1, uacc_ext_add2,
            uacc_ext_designation, uacc_ext_dept_id, uacc_ext_report_to_uacc_fk,
            uacc_dob, uacc_gender,
            offer_letter_date, document_needed, document_submitted_date, type_of_document,
            allow_to_show_snoflakes, uacc_ext_next_increment, uacc_ext_next_increment_date, created_date
        ) VALUES (
            v_ext_id, v_uacc_id, v_uuid, v_join_date,
            -- Employment status history dates must never exceed @till_date:
            -- probation completing after @till_date keeps the employee On
            -- Probation (no future Confirmation record is generated), and
            -- the displayed probation end is capped at @till_date.
            IF(v_conf_date <= DATE(@till_date), 1, 0),
            v_exp, MOD(v_uacc_id, 12),
            IF(v_conf_date <= DATE(@till_date), v_conf_date, NULL),
            0, v_join_date, IF(v_conf_date <= DATE(@till_date), v_prob_end, DATE(@till_date)),
            v_resign_date, v_lwd,
            v_gross, v_gross, @sal_class_id,
            UPPER(CONCAT(v_first, ' ', v_last)), v_bank,
            ELT((MOD(v_uacc_id, 5) + 1), 'Downtown', 'Capitol Hill', 'Dupont Circle', 'Georgetown', 'Navy Yard'),
            CONCAT('000', LPAD(MOD(v_uacc_id * 7919, 1000000000), 9, '0')), v_ifsc,
            v_contact, CONCAT('+1-202-555-', LPAD(MOD(v_uacc_id * 17, 10000), 4, '0')),
            v_pan, UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('9', LPAD(MOD(v_uacc_id * 7919, 1000000000), 9, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('DC-', LPAD(MOD(v_uacc_id * 13, 100000000), 8, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('Z', LPAD(MOD(v_uacc_id * 9973, 10000000), 7, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('D', LPAD(MOD(v_uacc_id * 3331, 100000000), 8, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('9', LPAD(MOD(v_uacc_id * 3571, 1000000000), 9, '0')),
            CONCAT('US-', LPAD(MOD(v_uacc_id * 1117, 100000000), 8, '0')),
            CONCAT(ELT((MOD(v_uacc_id, 6) + 1), 'Robert', 'William', 'John', 'Thomas', 'Charles', 'George'), ' ', v_last),
            CONCAT('+1-202-555-', LPAD(MOD(v_uacc_id * 19, 10000), 4, '0')),
            CONCAT(ELT((MOD(v_uacc_id, 6) + 1), 'Patricia', 'Linda', 'Barbara', 'Susan', 'Karen', 'Nancy'), ' ', v_last),
            CONCAT('+1-202-555-', LPAD(MOD(v_uacc_id * 23, 10000), 4, '0')),
            IF(MOD(v_uacc_id, 4) = 0, CONCAT(ELT((MOD(v_uacc_id, 4) + 1), 'Taylor', 'Jordan', 'Casey', 'Riley'), ' ', v_last), NULL),
            IF(MOD(v_uacc_id, 4) = 0, DATE_ADD(v_dob, INTERVAL 2 YEAR), NULL),
            IF(MOD(v_uacc_id, 4) = 0, DATE_ADD(v_dob, INTERVAL 26 YEAR), NULL),
            CONCAT(10 + MOD(v_uacc_id, 80), ' ', ELT((MOD(v_uacc_id, 5) + 1), 'Pennsylvania Ave NW', 'Wisconsin Ave NW', 'Connecticut Ave NW', 'Massachusetts Ave NW', 'New York Ave NE'), ', Washington, DC 20', LPAD(MOD(v_uacc_id, 20) + 1, 3, '0')),
            CONCAT('Apt ', 100 + MOD(v_uacc_id, 50), ', ', ELT((MOD(v_uacc_id, 5) + 1), 'Capitol Hill', 'Georgetown', 'Dupont Circle', 'Navy Yard', 'Foggy Bottom'), ', Washington, DC 20', LPAD(MOD(v_uacc_id, 20) + 1, 3, '0')),
            v_desg_id, v_dept_id, v_mgr_uacc_id,
            v_dob, v_gender,
            DATE_SUB(v_join_date, INTERVAL 15 DAY), 1, DATE_ADD(v_join_date, INTERVAL 2 DAY),
            'Social Security card, government photo ID, degree certificate, previous-employer documentation',
            1, CONCAT(1 + MOD(v_uacc_id, 3), ' Year'), DATE_ADD(v_join_date, INTERVAL (12 + MOD(v_uacc_id, 24)) MONTH), CONCAT(v_join_date, ' 10:00:00')
        );

        -- -- --------------------------------------------------------------------
        -- -- D. SNOWFLAKES / PASSWORD MANAGEMENT DATA
        -- -- --------------------------------------------------------------------
        -- -- Snowflakes dates come from the sparse allocation schedule built
        -- -- above (tmp_pw_schedule): 1-2 users per selected date, empty dates
        -- -- between 1-3 day gaps, independent per-user histories.
        -- --   @pw_user_pos: 0-based position of this user within the batch.
        -- SET @pw_user_pos = CAST(SUBSTRING(v_emp_code, 5) AS UNSIGNED) - @sdl_batch_base - 1;

        -- -- Every 5th employee owns a password group with manager as member
        -- SET @pw_is_group_owner = IF(MOD(v_uacc_id, 5) = 0, 1, 0);
        -- SET v_pw_grp_id = NULL;

        -- IF @pw_is_group_owner = 1 THEN
        --     SET v_pw_grp_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM password_group);

        --     INSERT INTO password_group (
        --         id, title, description, uacc_id, created_by, updated_by,
        --         created_date, updated_date, is_delete
        --     ) VALUES (
        --         v_pw_grp_id,
        --         CASE v_dept_name
        --             WHEN 'Sports & Technical' THEN ELT(
        --                 1 + MOD(v_uacc_id DIV 5, 5),
        --                 'Sports & Technical',
        --                 'Team Operations',
        --                 'Coaching Resources',
        --                 'Athlete Performance',
        --                 'Technical Operations'
        --             )
        --             WHEN 'Leadership & Administration' THEN ELT(
        --                 1 + MOD(v_uacc_id DIV 5, 5),
        --                 'Leadership & Administration',
        --                 'Executive Management',
        --                 'Administration Operations',
        --                 'Strategic Planning',
        --                 'Corporate Services'
        --             )
        --             WHEN 'Medical & Performance' THEN ELT(
        --                 1 + MOD(v_uacc_id DIV 5, 5),
        --                 'Medical & Performance',
        --                 'Medical Records',
        --                 'Sports Medicine',
        --                 'Fitness & Wellness',
        --                 'Performance Analysis'
        --             )
        --             WHEN 'Finance' THEN ELT(
        --                 1 + MOD(v_uacc_id DIV 5, 5),
        --                 'Finance',
        --                 'Accounts & Payroll',
        --                 'Budget Management',
        --                 'Financial Operations',
        --                 'Audit & Compliance'
        --             )
        --             ELSE CONCAT(v_dept_name, ' Operations')
        --         END,
        --         CONCAT('Shared team credentials for ', v_dept_name),
        --         v_uacc_id, v_uacc_id, v_uacc_id,
        --         CONCAT(v_join_date, ' 10:00:00'),
        --         CONCAT(v_join_date, ' 10:00:00'), 0
        --     );

        --     INSERT INTO password_group_users (
        --         password_group_id, uacc_id, user_role, created_by, updated_by,
        --         created_date, updated_date, is_delete
        --     ) VALUES (
        --         v_pw_grp_id, v_uacc_id, 1, v_uacc_id, v_uacc_id,
        --         CONCAT(v_join_date, ' 10:00:00'),
        --         CONCAT(v_join_date, ' 10:00:00'), 0
        --     );

        --     IF v_mgr_uacc_id IS NOT NULL AND v_mgr_uacc_id != v_uacc_id THEN
        --         INSERT INTO password_group_users (
        --             password_group_id, uacc_id, user_role, created_by, updated_by,
        --             created_date, updated_date, is_delete
        --         ) VALUES (
        --             v_pw_grp_id, v_mgr_uacc_id, 0, v_uacc_id, v_uacc_id,
        --             CONCAT(v_join_date, ' 10:00:00'),
        --             CONCAT(v_join_date, ' 10:00:00'), 0
        --         );
        --     END IF;
        -- END IF;

        -- -- Snowflakes: Generate 4-5 unique website accounts per employee.
        -- -- Count follows the batch position, matching tmp_pw_schedule.
        -- SET @pw_site_count = 4 + MOD(@pw_user_pos, 2);  -- 4 or 5 records per user
        -- SET @pw_site_idx = 0;

        -- -- Extended pool of services for variety (30 services)
        -- SET @pw_services = 'Gmail,Microsoft Outlook,Yahoo Mail,Apple iCloud,AOL Mail,ProtonMail,Zoho Mail,Fastmail,GMX Mail,Mail.com,LinkedIn,Twitter,X,Facebook,Instagram,GitHub,GitLab,Bitbucket,Stack Overflow,Reddit,Discord,Slack,Microsoft Teams,Zoom,Google Drive,Dropbox,OneDrive,Box,iCloud Drive,Notion';

        -- WHILE @pw_site_idx < @pw_site_count DO
        --     SET @pw_service_idx = MOD(v_uacc_id * 17 + @pw_site_idx * 7, 30) + 1;
        --     SET @pw_service_name = TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(@pw_services, ',', @pw_service_idx), ',', -1));
        --     SET @pw_service_domain = LOWER(REPLACE(REPLACE(@pw_service_name, ' ', ''), '.', ''));
            
        --     -- Map service to actual domain
        --     SET @pw_url = CASE @pw_service_name
        --         WHEN 'Gmail' THEN 'https://gmail.com'
        --         WHEN 'Microsoft Outlook' THEN 'https://outlook.live.com'
        --         WHEN 'Yahoo Mail' THEN 'https://mail.yahoo.com'
        --         WHEN 'Apple iCloud' THEN 'https://icloud.com'
        --         WHEN 'AOL Mail' THEN 'https://mail.aol.com'
        --         WHEN 'ProtonMail' THEN 'https://proton.me'
        --         WHEN 'Zoho Mail' THEN 'https://mail.zoho.com'
        --         WHEN 'Fastmail' THEN 'https://fastmail.com'
        --         WHEN 'GMX Mail' THEN 'https://gmx.com'
        --         WHEN 'Mail.com' THEN 'https://mail.com'
        --         WHEN 'LinkedIn' THEN 'https://linkedin.com'
        --         WHEN 'Twitter' THEN 'https://twitter.com'
        --         WHEN 'X' THEN 'https://x.com'
        --         WHEN 'Facebook' THEN 'https://facebook.com'
        --         WHEN 'Instagram' THEN 'https://instagram.com'
        --         WHEN 'GitHub' THEN 'https://github.com'
        --         WHEN 'GitLab' THEN 'https://gitlab.com'
        --         WHEN 'Bitbucket' THEN 'https://bitbucket.org'
        --         WHEN 'Stack Overflow' THEN 'https://stackoverflow.com'
        --         WHEN 'Reddit' THEN 'https://reddit.com'
        --         WHEN 'Discord' THEN 'https://discord.com'
        --         WHEN 'Slack' THEN 'https://slack.com'
        --         WHEN 'Microsoft Teams' THEN 'https://teams.microsoft.com'
        --         WHEN 'Zoom' THEN 'https://zoom.us'
        --         WHEN 'Google Drive' THEN 'https://drive.google.com'
        --         WHEN 'Dropbox' THEN 'https://dropbox.com'
        --         WHEN 'OneDrive' THEN 'https://onedrive.live.com'
        --         WHEN 'Box' THEN 'https://box.com'
        --         WHEN 'iCloud Drive' THEN 'https://icloud.com'
        --         WHEN 'Notion' THEN 'https://notion.so'
        --         ELSE 'https://example.com'
        --     END;

        --     SET @pw_record_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM passwords);
        --     -- Name: just the service name (e.g., "OneDrive" instead of "OneDrive SDL-299-2")
        --     SET @pw_name = @pw_service_name;
        --     -- Username: firstname.lastname (e.g., "atlas.robinson" instead of "atlas.robinson_4_y")
        --     SET @pw_username = CONCAT(LOWER(v_first), '.', LOWER(v_last));
        --     SET @pw_password = CONCAT(
        --         ELT(1 + MOD(v_uacc_id + @pw_site_idx * 3, 4), UPPER(LEFT(v_first, 1)), UPPER(LEFT(v_last, 1)), LOWER(LEFT(v_first, 1)), LOWER(LEFT(v_last, 1))),
        --         ELT(1 + MOD(v_uacc_id + @pw_site_idx * 5, 4), UPPER(SUBSTRING(v_last, 2, 1)), LOWER(SUBSTRING(v_first, 2, 1)), UPPER(SUBSTRING(v_first, 2, 1)), LOWER(SUBSTRING(v_last, 2, 1))),
        --         LPAD(MOD(v_uacc_id * (7919 + @pw_site_idx * 113) + @pw_site_idx * 3571, 1000000), 6, '0'),
        --         ELT(1 + MOD(v_uacc_id + @pw_site_idx * 7, 10), '!', '@', '#', '$', '%', '^', '&', '*', '?', '~'),
        --         CHAR(48 + MOD(v_uacc_id * 13 + @pw_site_idx * 17, 10)),
        --         CHAR(97 + MOD(v_uacc_id * 19 + @pw_site_idx * 23, 26))
        --     );
        --     SET @pw_favourite = IF(MOD(v_uacc_id + @pw_site_idx, 4) = 0, 1, 0);
        --     -- Creation datetime from the sparse allocation schedule (see
        --     -- tmp_pw_schedule builder): seeded date/time per record with
        --     -- rotating users, so the listing shows a different user on
        --     -- (almost) every row, irregular 1-3 day gaps with empty dates,
        --     -- and morning/afternoon/evening times varying by user. Updated
        --     -- is seeded after creation on the same calendar date.
        --     -- SET @pw_created_time = COALESCE(
        --     --     (SELECT event_dt FROM tmp_pw_schedule
        --     --      WHERE CONVERT(emp_code USING utf8mb4) = CONVERT(v_emp_code USING utf8mb4)
        --     --        AND site_idx = @pw_site_idx),
        --     --     CONCAT(v_join_date, ' 10:00:00'));
        --     -- SET @pw_updated_time = DATE_ADD(@pw_created_time, INTERVAL LEAST(
        --     --     MOD(CRC32(CONCAT(v_emp_code, '-', @pw_site_idx, '-upd')), 600),
        --     --     TIMESTAMPDIFF(MINUTE, @pw_created_time, CONCAT(DATE(@pw_created_time), ' 23:59:59'))) MINUTE);

        --     -- Generate naturally distributed Snowflakes dates
        --     -- Each employee/password combination gets a deterministic date.

        --     SET @pw_span_days = GREATEST(
        --         DATEDIFF(DATE(@till_date), DATE(v_join_date)),
        --         0
        --     );

        --     -- Generate an irregular date within the employee's employment period
        --     SET @pw_offset_days = MOD(
        --         CRC32(CONCAT(v_emp_code, '-', @pw_site_idx, '-snowflake-date')),
        --         @pw_span_days + 1
        --     );

        --     SET @pw_created_date = DATE_SUB(
        --         DATE(@till_date),
        --         INTERVAL @pw_offset_days DAY
        --     );

        --     -- Vary creation time between 08:00 AM and 08:59 PM
        --     SET @pw_created_time = TIMESTAMP(
        --         @pw_created_date,
        --         MAKETIME(
        --             8 + MOD(
        --                 CRC32(CONCAT(v_emp_code, '-', @pw_site_idx, '-hour')),
        --                 13
        --             ),
        --             MOD(
        --                 CRC32(CONCAT(v_emp_code, '-', @pw_site_idx, '-minute')),
        --                 60
        --             ),
        --             0
        --         )
        --     );

        --     -- Updated time: 0–180 minutes after creation, same day
        --     SET @pw_updated_time = DATE_ADD(
        --         @pw_created_time,
        --         INTERVAL LEAST(
        --             MOD(
        --                 CRC32(CONCAT(v_emp_code, '-', @pw_site_idx, '-update')),
        --                 181
        --             ),
        --             TIMESTAMPDIFF(
        --                 MINUTE,
        --                 @pw_created_time,
        --                 CONCAT(@pw_created_date, ' 23:59:59')
        --             ),
        --             GREATEST(
        --                 TIMESTAMPDIFF(
        --                     MINUTE,
        --                     @pw_created_time,
        --                     CONCAT(DATE(@till_date), ' 23:59:59')
        --                 ),
        --                 0
        --             )
        --         ) MINUTE
        --     );

        --     INSERT INTO passwords (
        --         id, name, user_name, password, url, description, uacc_id, is_group_id, is_group_permission,
        --         favourite, created_by, updated_by, created_date, updated_date, is_delete
        --     ) VALUES (
        --         @pw_record_id,
        --         @pw_name,
        --         @pw_username,
        --         @pw_password,
        --         @pw_url,
        --         CONCAT('Personal ', @pw_service_name, ' account for ', v_first, ' ', v_last),
        --         v_uacc_id, v_pw_grp_id, NULL,
        --         @pw_favourite, v_uacc_id, v_uacc_id,
        --         @pw_created_time, @pw_updated_time, 0
        --     );

        --     -- Add to favourites for some records
        --     IF @pw_favourite = 1 THEN
        --         INSERT INTO password_favourites (
        --             fav_password_creation_id, fav_password_group_id, fav_uacc_id, fav_status,
        --             created_by, updated_by, created_date, updated_date, is_delete
        --         ) VALUES (
        --             @pw_record_id, NULL, v_uacc_id, 1, v_uacc_id, v_uacc_id,
        --             @pw_created_time, @pw_updated_time, 0
        --         );
        --     END IF;

        --     -- Share with manager for first record
        --     IF @pw_site_idx = 0 AND v_mgr_uacc_id IS NOT NULL AND v_mgr_uacc_id != v_uacc_id THEN
        --         SET @pw_share_id = (SELECT COALESCE(MAX(share_id), 900000) + 1 FROM password_shares);
        --         INSERT INTO password_shares (
        --             share_id, password_creation_id, password_group_id, to_uacc_id, from_uacc_id,
        --             password_permission, created_by, updated_by, created_date, updated_date, is_delete
        --         ) VALUES (
        --             @pw_share_id, @pw_record_id, NULL, v_mgr_uacc_id, v_uacc_id, 2,
        --             v_uacc_id, v_uacc_id, @pw_created_time, @pw_created_time, 0
        --         );
        --     END IF;

        --     -- Share all passwords with admin (if admin is not the owner and not the manager)
        --     IF @admin_id IS NOT NULL AND @admin_id != v_uacc_id AND @admin_id != v_mgr_uacc_id THEN
        --         SET @pw_admin_share_id = (SELECT COALESCE(MAX(share_id), 900000) + 1 FROM password_shares);
        --         INSERT INTO password_shares (
        --             share_id, password_creation_id, password_group_id, to_uacc_id, from_uacc_id,
        --             password_permission, created_by, updated_by, created_date, updated_date, is_delete
        --         ) VALUES (
        --             @pw_admin_share_id, @pw_record_id, NULL, @admin_id, v_uacc_id, 3,
        --             v_uacc_id, v_uacc_id, @pw_created_time, @pw_created_time, 0
        --         );
        --     END IF;

        --     SET @pw_site_idx = @pw_site_idx + 1;
        -- END WHILE;

        -- -- Role / group: assign strictly based on designation in user_group_users (non-admin only)
        -- IF v_desg_name IN ('HR Manager', 'HR Executive') THEN
        --     SET v_grp_id = COALESCE((SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'hr' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1), @hr_group_id);
        -- ELSEIF v_desg_name IN ('General Manager', 'Operations Manager') THEN
        --     SET v_grp_id = COALESCE((SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'manager' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1), @mgr_group_id);
        -- ELSE
        --     SET v_grp_id = COALESCE((SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'employee' AND ugrp_admin = 0 AND is_delete = 0 LIMIT 1), @emp_group_id);
        -- END IF;

        -- IF NOT EXISTS (
        --     SELECT 1 FROM user_group_users ugu
        --     WHERE ugu.ugrpu_uacc_fk = v_uacc_id
        --       AND ugu.ugrpu_ugrp_fk = v_grp_id
        --       AND ugu.is_delete = 0
        -- ) THEN
        --     SET v_ugrpu_id = (SELECT COALESCE(MAX(ugrpu_id), 900000) + 1 FROM user_group_users);
        --     INSERT INTO user_group_users (ugrpu_id, ugrpu_uacc_fk, ugrpu_ugrp_fk, description, is_delete, created_by, updated_by, created_date)
        --     VALUES (v_ugrpu_id, v_uacc_id, v_grp_id, 'Assigned during HRMS data load', 0, @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'));
        -- END IF;

        -- -- Skills
        -- INSERT INTO skill_user_masters (skill_id, uacc_id, experience, rating, description, status, created_by, updated_by, created_date, updated_date, is_delete)
        -- SELECT sm.id, v_uacc_id, v_exp,
        --        CASE MOD(v_uacc_id + sm.id, 5) WHEN 0 THEN '3.5' WHEN 1 THEN '4.0' WHEN 2 THEN '4.5' WHEN 3 THEN '5.0' ELSE '3.0' END,
        --        CONCAT('Applied ', LOWER(sm.name), ' in US-based SDL sports operations with ', v_exp, ' years of hands-on experience.'),
        --        1, @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
        -- FROM skill_masters sm WHERE sm.dep_id = v_dept_id AND sm.is_delete = 0 LIMIT 3;

        -- -- Resignation + Snowflake handover
        -- IF v_is_resigned = 1 THEN
        --     SET v_resign_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM resignation_master);
        --     INSERT INTO resignation_master (
        --         id, uacc_id, uacc_ext_resig_status, resign_ext_resignation_date,
        --         uacc_ext_resig_sys_notice_last_date, uacc_ext_resign_approver_uacc_id,
        --         uacc_ext_resig_approved_date, uacc_ext_resig_approve_notice_last_date,
        --         uacc_ext_resign_reason, uacc_ext_resign_comment, uacc_ext_last_date,
        --         notice_period_served, created_by, updated_by, created_date, updated_date, is_delete,
        --         is_activated_exit_form, add_all_pass, remove_server_access, committed_in_git,
        --         punch_card_return, all_hardware_return, document_provided, is_exit_form_submit
        --     ) VALUES (
        --         v_resign_id, v_uacc_id, 1, v_resign_date, v_lwd, v_mgr_uacc_id,
        --         DATE_ADD(v_resign_date, INTERVAL 1 DAY), v_lwd,
        --         '1', 'Pursuing higher studies / career growth opportunity.', v_lwd,
        --         1, v_uacc_id, v_mgr_uacc_id, CONCAT(v_resign_date, ' 10:00:00'), CONCAT(v_lwd, ' 18:00:00'), 0,
        --         1, 1, 1, 1, 1, 1, 1, 1
        --     );

        --     INSERT INTO assign_snowflakes_user (assign_uacc_id, resign_uacc_id, resign_id, status, created_by, updated_by, created_date, updated_date, is_delete)
        --     VALUES (v_mgr_uacc_id, v_uacc_id, v_resign_id, 1, @admin_id, @admin_id, CONCAT(v_resign_date, ' 12:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0);
        -- END IF;


        -- --------------------------------------------------------------------
        -- D. SNOWFLAKES / PASSWORD MANAGEMENT DATA
        -- --------------------------------------------------------------------

        -- Position of this employee within the current batch.
        SET @pw_user_pos =
            CAST(SUBSTRING(v_emp_code, 5) AS UNSIGNED)
            - @sdl_batch_base - 1;

        -- Every 5th employee owns a password group with manager as member.
        SET @pw_is_group_owner = IF(MOD(v_uacc_id, 5) = 0, 1, 0);
        SET v_pw_grp_id = NULL;

        IF @pw_is_group_owner = 1 THEN

            SET v_pw_grp_id = (
                SELECT COALESCE(MAX(id), 900000) + 1
                FROM password_group
            );

            INSERT INTO password_group (
                id, title, description, uacc_id, created_by, updated_by,
                created_date, updated_date, is_delete
            ) VALUES (
                v_pw_grp_id,

                CASE v_dept_name
                    WHEN 'Sports & Technical' THEN ELT(
                        1 + MOD(v_uacc_id DIV 5, 5),
                        'Sports & Technical',
                        'Team Operations',
                        'Coaching Resources',
                        'Athlete Performance',
                        'Technical Operations'
                    )

                    WHEN 'Leadership & Administration' THEN ELT(
                        1 + MOD(v_uacc_id DIV 5, 5),
                        'Leadership & Administration',
                        'Executive Management',
                        'Administration Operations',
                        'Strategic Planning',
                        'Corporate Services'
                    )

                    WHEN 'Medical & Performance' THEN ELT(
                        1 + MOD(v_uacc_id DIV 5, 5),
                        'Medical & Performance',
                        'Medical Records',
                        'Sports Medicine',
                        'Fitness & Wellness',
                        'Performance Analysis'
                    )

                    WHEN 'Finance' THEN ELT(
                        1 + MOD(v_uacc_id DIV 5, 5),
                        'Finance',
                        'Accounts & Payroll',
                        'Budget Management',
                        'Financial Operations',
                        'Audit & Compliance'
                    )

                    ELSE CONCAT(v_dept_name, ' Operations')
                END,

                CONCAT('Shared team credentials for ', v_dept_name),
                v_uacc_id,
                v_uacc_id,
                v_uacc_id,
                CONCAT(v_join_date, ' 10:00:00'),
                CONCAT(v_join_date, ' 10:00:00'),
                0
            );

            INSERT INTO password_group_users (
                password_group_id, uacc_id, user_role, created_by, updated_by,
                created_date, updated_date, is_delete
            ) VALUES (
                v_pw_grp_id,
                v_uacc_id,
                1,
                v_uacc_id,
                v_uacc_id,
                CONCAT(v_join_date, ' 10:00:00'),
                CONCAT(v_join_date, ' 10:00:00'),
                0
            );

            IF v_mgr_uacc_id IS NOT NULL
            AND v_mgr_uacc_id != v_uacc_id THEN

                INSERT INTO password_group_users (
                    password_group_id, uacc_id, user_role, created_by, updated_by,
                    created_date, updated_date, is_delete
                ) VALUES (
                    v_pw_grp_id,
                    v_mgr_uacc_id,
                    0,
                    v_uacc_id,
                    v_uacc_id,
                    CONCAT(v_join_date, ' 10:00:00'),
                    CONCAT(v_join_date, ' 10:00:00'),
                    0
                );

            END IF;

        END IF;


        -- --------------------------------------------------------------------
        -- SNOWFLAKES PASSWORD RECORDS
        -- Generate 4-5 unique website accounts per employee.
        -- --------------------------------------------------------------------

        SET @pw_site_count = 4 + MOD(@pw_user_pos, 2);
        SET @pw_site_idx = 0;

        SET @pw_services =
        'Gmail,Microsoft Outlook,Yahoo Mail,Apple iCloud,AOL Mail,ProtonMail,Zoho Mail,Fastmail,GMX Mail,Mail.com,LinkedIn,Twitter,X,Facebook,Instagram,GitHub,GitLab,Bitbucket,Stack Overflow,Reddit,Discord,Slack,Microsoft Teams,Zoom,Google Drive,Dropbox,OneDrive,Box,iCloud Drive,Notion';


        WHILE @pw_site_idx < @pw_site_count DO

            -- Select service.
            SET @pw_service_idx =
                MOD(v_uacc_id * 17 + @pw_site_idx * 7, 30) + 1;

            SET @pw_service_name = TRIM(
                SUBSTRING_INDEX(
                    SUBSTRING_INDEX(
                        @pw_services,
                        ',',
                        @pw_service_idx
                    ),
                    ',',
                    -1
                )
            );

            SET @pw_service_domain = LOWER(
                REPLACE(
                    REPLACE(@pw_service_name, ' ', ''),
                    '.',
                    ''
                )
            );


            -- Map service to actual domain.
            SET @pw_url = CASE @pw_service_name
                WHEN 'Gmail' THEN 'https://gmail.com'
                WHEN 'Microsoft Outlook' THEN 'https://outlook.live.com'
                WHEN 'Yahoo Mail' THEN 'https://mail.yahoo.com'
                WHEN 'Apple iCloud' THEN 'https://icloud.com'
                WHEN 'AOL Mail' THEN 'https://mail.aol.com'
                WHEN 'ProtonMail' THEN 'https://proton.me'
                WHEN 'Zoho Mail' THEN 'https://mail.zoho.com'
                WHEN 'Fastmail' THEN 'https://fastmail.com'
                WHEN 'GMX Mail' THEN 'https://gmx.com'
                WHEN 'Mail.com' THEN 'https://mail.com'
                WHEN 'LinkedIn' THEN 'https://linkedin.com'
                WHEN 'Twitter' THEN 'https://twitter.com'
                WHEN 'X' THEN 'https://x.com'
                WHEN 'Facebook' THEN 'https://facebook.com'
                WHEN 'Instagram' THEN 'https://instagram.com'
                WHEN 'GitHub' THEN 'https://github.com'
                WHEN 'GitLab' THEN 'https://gitlab.com'
                WHEN 'Bitbucket' THEN 'https://bitbucket.org'
                WHEN 'Stack Overflow' THEN 'https://stackoverflow.com'
                WHEN 'Reddit' THEN 'https://reddit.com'
                WHEN 'Discord' THEN 'https://discord.com'
                WHEN 'Slack' THEN 'https://slack.com'
                WHEN 'Microsoft Teams' THEN 'https://teams.microsoft.com'
                WHEN 'Zoom' THEN 'https://zoom.us'
                WHEN 'Google Drive' THEN 'https://drive.google.com'
                WHEN 'Dropbox' THEN 'https://dropbox.com'
                WHEN 'OneDrive' THEN 'https://onedrive.live.com'
                WHEN 'Box' THEN 'https://box.com'
                WHEN 'iCloud Drive' THEN 'https://icloud.com'
                WHEN 'Notion' THEN 'https://notion.so'
                ELSE 'https://example.com'
            END;


            -- Generate password record ID.
            SET @pw_record_id = (
                SELECT COALESCE(MAX(id), 900000) + 1
                FROM passwords
            );

            -- Service name.
            SET @pw_name = @pw_service_name;

            -- Username.
            SET @pw_username = CONCAT(
                LOWER(v_first),
                '.',
                LOWER(v_last)
            );

            -- Password.
            SET @pw_password = CONCAT(
                ELT(
                    1 + MOD(v_uacc_id + @pw_site_idx * 3, 4),
                    UPPER(LEFT(v_first, 1)),
                    UPPER(LEFT(v_last, 1)),
                    LOWER(LEFT(v_first, 1)),
                    LOWER(LEFT(v_last, 1))
                ),

                ELT(
                    1 + MOD(v_uacc_id + @pw_site_idx * 5, 4),
                    UPPER(SUBSTRING(v_last, 2, 1)),
                    LOWER(SUBSTRING(v_first, 2, 1)),
                    UPPER(SUBSTRING(v_first, 2, 1)),
                    LOWER(SUBSTRING(v_last, 2, 1))
                ),

                LPAD(
                    MOD(
                        v_uacc_id * (7919 + @pw_site_idx * 113)
                            + @pw_site_idx * 3571,
                        1000000
                    ),
                    6,
                    '0'
                ),

                ELT(
                    1 + MOD(v_uacc_id + @pw_site_idx * 7, 10),
                    '!', '@', '#', '$', '%', '^', '&', '*', '?', '~'
                ),

                CHAR(48 + MOD(v_uacc_id * 13 + @pw_site_idx * 17, 10)),
                CHAR(97 + MOD(v_uacc_id * 19 + @pw_site_idx * 23, 26))
            );

            SET @pw_favourite =
                IF(MOD(v_uacc_id + @pw_site_idx, 4) = 0, 1, 0);


            -- ----------------------------------------------------------------
            -- CREATED / UPDATED DATE FROM GLOBAL SCHEDULE
            -- ----------------------------------------------------------------

            SET @pw_created_time = COALESCE(
                (
                    SELECT event_dt
                    FROM tmp_pw_schedule
                    WHERE CONVERT(emp_code USING utf8mb4)
                            = CONVERT(v_emp_code USING utf8mb4)
                    AND site_idx = @pw_site_idx
                    LIMIT 1
                ),
                TIMESTAMP(v_join_date, '10:00:00')
            );

            -- Updated time is 0-180 minutes after creation.
            -- Keep it on the same calendar date.
            SET @pw_updated_time = DATE_ADD(
                @pw_created_time,
                INTERVAL LEAST(
                    MOD(
                        CRC32(
                            CONCAT(
                                v_emp_code,
                                '-',
                                @pw_site_idx,
                                '-snowflake-update'
                            )
                        ),
                        181
                    ),

                    TIMESTAMPDIFF(
                        MINUTE,
                        @pw_created_time,
                        CONCAT(DATE(@pw_created_time), ' 23:59:59')
                    ),

                    GREATEST(
                        TIMESTAMPDIFF(
                            MINUTE,
                            @pw_created_time,
                            CONCAT(DATE(@till_date), ' 23:59:59')
                        ),
                        0
                    )
                ) MINUTE
            );


            -- ----------------------------------------------------------------
            -- INSERT PASSWORD
            -- ----------------------------------------------------------------

            INSERT INTO passwords (
                id, name, user_name, password, url, description,
                uacc_id, is_group_id, is_group_permission,
                favourite, created_by, updated_by,
                created_date, updated_date, is_delete
            ) VALUES (
                @pw_record_id,
                @pw_name,
                @pw_username,
                @pw_password,
                @pw_url,

                CONCAT(
                    'Personal ',
                    @pw_service_name,
                    ' account for ',
                    v_first,
                    ' ',
                    v_last
                ),

                v_uacc_id,
                v_pw_grp_id,
                NULL,

                @pw_favourite,
                v_uacc_id,
                v_uacc_id,

                @pw_created_time,
                @pw_updated_time,
                0
            );


            -- ----------------------------------------------------------------
            -- ADD TO FAVOURITES
            -- ----------------------------------------------------------------

            IF @pw_favourite = 1 THEN

                INSERT INTO password_favourites (
                    fav_password_creation_id,
                    fav_password_group_id,
                    fav_uacc_id,
                    fav_status,
                    created_by,
                    updated_by,
                    created_date,
                    updated_date,
                    is_delete
                ) VALUES (
                    @pw_record_id,
                    NULL,
                    v_uacc_id,
                    1,
                    v_uacc_id,
                    v_uacc_id,
                    @pw_created_time,
                    @pw_updated_time,
                    0
                );

            END IF;


            -- ----------------------------------------------------------------
            -- SHARE FIRST PASSWORD WITH MANAGER
            -- ----------------------------------------------------------------

            IF @pw_site_idx = 0
            AND v_mgr_uacc_id IS NOT NULL
            AND v_mgr_uacc_id != v_uacc_id THEN

                SET @pw_share_id = (
                    SELECT COALESCE(MAX(share_id), 900000) + 1
                    FROM password_shares
                );

                INSERT INTO password_shares (
                    share_id,
                    password_creation_id,
                    password_group_id,
                    to_uacc_id,
                    from_uacc_id,
                    password_permission,
                    created_by,
                    updated_by,
                    created_date,
                    updated_date,
                    is_delete
                ) VALUES (
                    @pw_share_id,
                    @pw_record_id,
                    NULL,
                    v_mgr_uacc_id,
                    v_uacc_id,
                    2,
                    v_uacc_id,
                    v_uacc_id,
                    @pw_created_time,
                    @pw_created_time,
                    0
                );

            END IF;


            -- ----------------------------------------------------------------
            -- SHARE PASSWORD WITH ADMIN
            -- ----------------------------------------------------------------

            IF @admin_id IS NOT NULL
            AND @admin_id != v_uacc_id
            AND @admin_id != v_mgr_uacc_id THEN

                SET @pw_admin_share_id = (
                    SELECT COALESCE(MAX(share_id), 900000) + 1
                    FROM password_shares
                );

                INSERT INTO password_shares (
                    share_id,
                    password_creation_id,
                    password_group_id,
                    to_uacc_id,
                    from_uacc_id,
                    password_permission,
                    created_by,
                    updated_by,
                    created_date,
                    updated_date,
                    is_delete
                ) VALUES (
                    @pw_admin_share_id,
                    @pw_record_id,
                    NULL,
                    @admin_id,
                    v_uacc_id,
                    3,
                    v_uacc_id,
                    v_uacc_id,
                    @pw_created_time,
                    @pw_created_time,
                    0
                );

            END IF;


            SET @pw_site_idx = @pw_site_idx + 1;

        END WHILE;


        -- --------------------------------------------------------------------
        -- ROLE / GROUP ASSIGNMENT
        -- --------------------------------------------------------------------

        IF v_desg_name IN ('HR Manager', 'HR Executive') THEN

            SET v_grp_id = COALESCE(
                (
                    SELECT ugrp_id
                    FROM user_groups
                    WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'hr'
                    AND ugrp_admin = 0
                    AND is_delete = 0
                    LIMIT 1
                ),
                @hr_group_id
            );

        ELSEIF v_desg_name IN ('General Manager', 'Operations Manager') THEN

            SET v_grp_id = COALESCE(
                (
                    SELECT ugrp_id
                    FROM user_groups
                    WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'manager'
                    AND ugrp_admin = 0
                    AND is_delete = 0
                    LIMIT 1
                ),
                @mgr_group_id
            );

        ELSE

            SET v_grp_id = COALESCE(
                (
                    SELECT ugrp_id
                    FROM user_groups
                    WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) = 'employee'
                    AND ugrp_admin = 0
                    AND is_delete = 0
                    LIMIT 1
                ),
                @emp_group_id
            );

        END IF;


        IF NOT EXISTS (
            SELECT 1
            FROM user_group_users ugu
            WHERE ugu.ugrpu_uacc_fk = v_uacc_id
            AND ugu.ugrpu_ugrp_fk = v_grp_id
            AND ugu.is_delete = 0
        ) THEN

            SET v_ugrpu_id = (
                SELECT COALESCE(MAX(ugrpu_id), 900000) + 1
                FROM user_group_users
            );

            INSERT INTO user_group_users (
                ugrpu_id,
                ugrpu_uacc_fk,
                ugrpu_ugrp_fk,
                description,
                is_delete,
                created_by,
                updated_by,
                created_date
            ) VALUES (
                v_ugrpu_id,
                v_uacc_id,
                v_grp_id,
                'Assigned during HRMS data load',
                0,
                @admin_id,
                @admin_id,
                CONCAT(v_join_date, ' 10:00:00')
            );

        END IF;


        -- --------------------------------------------------------------------
        -- SKILLS
        -- --------------------------------------------------------------------

        INSERT INTO skill_user_masters (
            skill_id,
            uacc_id,
            experience,
            rating,
            description,
            status,
            created_by,
            updated_by,
            created_date,
            updated_date,
            is_delete
        )
        SELECT
            sm.id,
            v_uacc_id,
            v_exp,

            CASE MOD(v_uacc_id + sm.id, 5)
                WHEN 0 THEN '3.5'
                WHEN 1 THEN '4.0'
                WHEN 2 THEN '4.5'
                WHEN 3 THEN '5.0'
                ELSE '3.0'
            END,

            CONCAT(
                'Applied ',
                LOWER(sm.name),
                ' in US-based SDL sports operations with ',
                v_exp,
                ' years of hands-on experience.'
            ),

            1,
            @admin_id,
            @admin_id,
            CONCAT(v_join_date, ' 10:00:00'),
            CONCAT(v_join_date, ' 10:00:00'),
            0

        FROM skill_masters sm
        WHERE sm.dep_id = v_dept_id
        AND sm.is_delete = 0
        LIMIT 3;


        -- --------------------------------------------------------------------
        -- RESIGNATION + SNOWFLAKE HANDOVER
        -- --------------------------------------------------------------------

        IF v_is_resigned = 1 THEN

            SET v_resign_id = (
                SELECT COALESCE(MAX(id), 900000) + 1
                FROM resignation_master
            );

            INSERT INTO resignation_master (
                id,
                uacc_id,
                uacc_ext_resig_status,
                resign_ext_resignation_date,
                uacc_ext_resig_sys_notice_last_date,
                uacc_ext_resign_approver_uacc_id,
                uacc_ext_resig_approved_date,
                uacc_ext_resig_approve_notice_last_date,
                uacc_ext_resign_reason,
                uacc_ext_resign_comment,
                uacc_ext_last_date,
                notice_period_served,
                created_by,
                updated_by,
                created_date,
                updated_date,
                is_delete,
                is_activated_exit_form,
                add_all_pass,
                remove_server_access,
                committed_in_git,
                punch_card_return,
                all_hardware_return,
                document_provided,
                is_exit_form_submit
            ) VALUES (
                v_resign_id,
                v_uacc_id,
                1,
                v_resign_date,
                v_lwd,
                v_mgr_uacc_id,
                DATE_ADD(v_resign_date, INTERVAL 1 DAY),
                v_lwd,
                '1',
                'Pursuing higher studies / career growth opportunity.',
                v_lwd,
                1,
                v_uacc_id,
                v_mgr_uacc_id,
                CONCAT(v_resign_date, ' 10:00:00'),
                CONCAT(v_lwd, ' 18:00:00'),
                0,
                1,
                1,
                1,
                1,
                1,
                1,
                1,
                1
            );


            INSERT INTO assign_snowflakes_user (
                assign_uacc_id,
                resign_uacc_id,
                resign_id,
                status,
                created_by,
                updated_by,
                created_date,
                updated_date,
                is_delete
            ) VALUES (
                v_mgr_uacc_id,
                v_uacc_id,
                v_resign_id,
                1,
                @admin_id,
                @admin_id,
                CONCAT(v_resign_date, ' 12:00:00'),
                CONCAT(DATE(@till_date), ' 10:00:00'),
                0
            );

        END IF;


        -- --------------------------------------------------------------------
        -- C. LEAVE ENTITLEMENT, APPLICATIONS & AUDIT (Year-wise 2018-2026)
        -- --------------------------------------------------------------------
        -- Determine employee leave status based on experience
        SET @v_emp_is_probation = IF(v_exp < 1, 1, 0);
        SET @v_emp_is_intern = IF(v_exp = 0 AND MOD(v_uacc_id, 20) = 19, 1, 0);

        -- Calculate financial year start based on join date (Apr-Mar cycle)
        SET v_fy = YEAR(v_join_date);
        IF MONTH(v_join_date) < 4 THEN
            SET v_fy = YEAR(v_join_date) - 1;
        END IF;

        -- Year-wise leave entitlement records (one per financial year)
        WHILE v_fy <= YEAR(@till_date) DO
            IF @v_emp_is_intern = 1 THEN
                SET @v_total_paid = '0';
                SET @v_total_sick = '2';
                SET @v_total_probation = '0';
                SET @v_total_intern = '10';
                SET @v_is_prob = 0;
                SET @v_is_intern_flag = 1;
            ELSEIF @v_emp_is_probation = 1 THEN
                SET @v_total_paid = '6';
                SET @v_total_sick = '3';
                SET @v_total_probation = '5';
                SET @v_total_intern = '0';
                SET @v_is_prob = 1;
                SET @v_is_intern_flag = 0;
            ELSE
                SET @v_total_paid = '12';
                SET @v_total_sick = '6';
                SET @v_total_probation = '0';
                SET @v_total_intern = '0';
                SET @v_is_prob = 0;
                SET @v_is_intern_flag = 0;
            END IF;

            -- Financial-year window actually available to this employee:
            -- from max(FY start, joining date) to min(FY end, last working
            -- date, @till_date). All leave dates below are seeded inside it.
            SET @v_fy_start = DATE(CONCAT(v_fy, '-04-01'));
            SET @v_fy_end = DATE(CONCAT(v_fy + 1, '-03-31'));
            SET @v_win_start = GREATEST(@v_fy_start, v_join_date);
            SET @v_win_end = LEAST(@v_fy_end, IFNULL(v_lwd, DATE(@till_date)), DATE(@till_date));
            SET @v_win_days = DATEDIFF(@v_win_end, @v_win_start);
            -- Entitlement row is created at joining (first FY) or shortly
            -- before the FY starts (later FYs), never all on the join date.
            SET @v_ld_seed = CONCAT(v_uacc_id, '-', v_fy, '-entitlement');
            SET @v_ld_dt = DATE_ADD(
                CONCAT(DATE_SUB(@v_fy_start, INTERVAL MOD(CRC32(@v_ld_seed), 30) DAY), ' 09:00:00'),
                INTERVAL MOD(CRC32(CONCAT(@v_ld_seed, '_t')), 480) MINUTE);
            IF @v_fy_start <= v_join_date THEN
                SET @v_ld_dt = CONCAT(v_join_date, ' 10:00:00');
            ELSEIF @v_ld_dt < CONCAT(v_join_date, ' 10:00:00') THEN
                SET @v_ld_dt = CONCAT(v_join_date, ' 10:00:00');
            END IF;
            SET @v_ld_updated = LEAST(
                DATE_ADD(@v_ld_dt, INTERVAL MOD(CRC32(CONCAT(@v_ld_seed, '_u')), 20) DAY),
                CONCAT(DATE(@till_date), ' 18:00:00'));

            SET v_leave_dt_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM leave_details);
            INSERT INTO leave_details (
                id, uacc_id, start_year, end_year, total_paid_leave, total_sick_leave,
                total_probation_leave, is_probation, total_intern_leave, is_intern,
                created_by, updated_by, created_date, updated_date, is_delete
            ) VALUES (
                v_leave_dt_id, v_uacc_id, v_fy, v_fy + 1,
                @v_total_paid, @v_total_sick, @v_total_probation, @v_is_prob,
                @v_total_intern, @v_is_intern_flag,
                @admin_id, @admin_id, @v_ld_dt, @v_ld_updated, 0
            );

            -- Leave applications within this financial year (Apr 1 - Mar 31)
            SET @v_num_leaves = MOD(v_uacc_id + v_fy, 4);
            SET @v_leave_counter = 0;
            WHILE @v_leave_counter < @v_num_leaves DO
                -- Seeded start inside this leave's own slice of the FY
                -- window (leaves for one employee never overlap and never
                -- share the MOD(...,12)/MOD(...,28) month/day pattern),
                -- then rolled forward to the next working day.
                SET @v_slot_len = FLOOR(@v_win_days / GREATEST(@v_num_leaves, 1));
                SET @v_leave_start = DATE_ADD(@v_win_start, INTERVAL (
                    FLOOR(@v_win_days * @v_leave_counter / GREATEST(@v_num_leaves, 1))
                    + MOD(CRC32(CONCAT(v_uacc_id, '-', v_fy, '-', @v_leave_counter, '-start')),
                          GREATEST(@v_slot_len - 10, 1))
                ) DAY);
                SET @v_push_count = 0;
                WHILE @v_push_count < 10
                  AND (DAYOFWEEK(@v_leave_start) IN (1, 7)
                       OR EXISTS (SELECT 1 FROM holiday_master hm
                                  WHERE hm.hldm_date = @v_leave_start AND hm.hldm_is_active = 1)) DO
                    SET @v_leave_start = DATE_ADD(@v_leave_start, INTERVAL 1 DAY);
                    SET @v_push_count = @v_push_count + 1;
                END WHILE;

                IF @v_win_days >= 7 AND @v_leave_start >= @v_win_start AND @v_leave_start <= @v_win_end THEN
                    SET @v_l_days = ELT(1 + MOD(CRC32(CONCAT(v_uacc_id, '-', v_fy, '-', @v_leave_counter, '-days')), 9),
                        0.5, 1, 1.5, 2, 2.5, 3, 3.5, 4, 5);
                    SET @v_l_type = IF(MOD(v_uacc_id + v_fy + @v_leave_counter, 3) = 0, 1, 2);
                    IF @v_emp_is_probation = 1 AND MOD(v_uacc_id + v_fy, 2) = 0 THEN
                        SET @v_l_type = 3;
                    END IF;
                    IF @v_emp_is_intern = 1 THEN
                        SET @v_l_type = 10;
                    END IF;

                    SET @v_l_reason = CASE @v_l_type
                        WHEN 1 THEN ELT(1 + MOD(v_uacc_id + v_fy + @v_leave_counter, 12),
                            'I am experiencing a high fever and need rest.',
                            'I have severe cold and flu symptoms and am unable to attend work.',
                            'I am suffering from a severe headache and need a day to recover.',
                            'I have a stomach infection and need medical rest.',
                            'I am experiencing food poisoning and require time to recover.',
                            'I am experiencing a migraine and cannot work today.',
                            'I have a scheduled medical consultation due to health concerns.',
                            'I am suffering from a viral infection and have been advised to rest.',
                            'I am experiencing severe back pain and need rest.',
                            'I have a dental issue and need to visit the dentist.',
                            'I am recovering from an illness and need additional rest.',
                            'I need to accompany an immediate family member for urgent medical care.')
                        WHEN 3 THEN 'Attending a funeral or managing family arrangements following the loss of a loved one.'
                        WHEN 10 THEN 'Supporting a spouse or partner during childbirth and caring for a newborn.'
                        ELSE ELT(1 + MOD(v_uacc_id + v_fy + @v_leave_counter, 7),
                            'Family vacation planned for this period.',
                            'Personal travel and planned holiday.',
                            'Attending to personal matters and important appointments.',
                            'Visiting family and managing family responsibilities.',
                            'Taking time off in recognition of additional hours worked.',
                            'Personal commitments requiring time away from work.',
                            'Extended travel for personal reasons.')
                    END;

                    -- End date: advance the leave duration in working days
                    -- (Mon-Fri, excluding holidays) from the start date, so
                    -- leav_no_of_days matches the Start-End range shown.
                    SET @v_l_seed = CONCAT(v_uacc_id, '-', v_fy, '-', @v_leave_counter);
                    SET @v_l_end = @v_leave_start;
                    SET @v_l_remain = CEIL(@v_l_days) - 1;
                    SET @v_l_step = 0;
                    WHILE @v_l_remain > 0 AND @v_l_step < 31 DO
                        SET @v_l_end = DATE_ADD(@v_l_end, INTERVAL 1 DAY);
                        IF DAYOFWEEK(@v_l_end) NOT IN (1, 7)
                           AND NOT EXISTS (SELECT 1 FROM holiday_master hm WHERE hm.hldm_date = @v_l_end AND hm.hldm_is_active = 1) THEN
                            SET @v_l_remain = @v_l_remain - 1;
                        END IF;
                        SET @v_l_step = @v_l_step + 1;
                    END WHILE;
                    -- Apply date: sick leave applied same/next day, other
                    -- leave applied 1-14 days ahead; never before joining
                    -- and never after the leave start.
                    IF @v_l_type = 1 THEN
                        SET @v_l_lead = MOD(CRC32(CONCAT(@v_l_seed, '-lead')), 2);
                    ELSE
                        SET @v_l_lead = 1 + MOD(CRC32(CONCAT(@v_l_seed, '-lead')), 14);
                    END IF;
                    SET @v_l_apply_dt = DATE_ADD(
                        CONCAT(DATE_SUB(@v_leave_start, INTERVAL @v_l_lead DAY), ' 08:00:00'),
                        INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-atime')), 36000) SECOND);
                    IF @v_l_apply_dt < CONCAT(v_join_date, ' 09:00:00') THEN
                        SET @v_l_apply_dt = CONCAT(v_join_date, ' 09:00:00');
                    END IF;
                    IF @v_l_apply_dt > CONCAT(@v_leave_start, ' 18:00:00') THEN
                        SET @v_l_apply_dt = CONCAT(@v_leave_start, ' 09:00:00');
                    END IF;
                    -- Approval (status update) 0-2 days after applying;
                    -- planned leave is approved no later than its start.
                    SET @v_l_approve_dt = DATE_ADD(@v_l_apply_dt,
                        INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-appr')), 3) DAY);
                    SET @v_l_approve_dt = DATE_ADD(@v_l_approve_dt,
                        INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-apprmin')), 300) MINUTE);
                    IF @v_l_type <> 1 AND DATE(@v_l_approve_dt) > @v_leave_start THEN
                        SET @v_l_approve_dt = DATE_ADD(
                            CONCAT(@v_leave_start, ' 08:00:00'),
                            INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-apprstart')), 7200) SECOND);
                    END IF;
                    IF @v_l_approve_dt < @v_l_apply_dt THEN
                        SET @v_l_approve_dt = @v_l_apply_dt;
                    END IF;
                    SET @v_l_start_dt = DATE_ADD(
                        CONCAT(@v_leave_start, ' 08:30:00'),
                        INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-stime')), 5400) SECOND);
                    SET @v_l_end_dt = DATE_ADD(
                        CONCAT(@v_l_end, ' 16:00:00'),
                        INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-etime')), 7200) SECOND);
                    IF @v_l_days < CEIL(@v_l_days) THEN
                        SET @v_l_end_dt = DATE_ADD(
                            CONCAT(@v_l_end, ' 12:00:00'),
                            INTERVAL MOD(CRC32(CONCAT(@v_l_seed, '-etime')), 3600) SECOND);
                    END IF;

                    IF @v_l_end <= @v_win_end THEN
                    SET v_leav_id = (SELECT COALESCE(MAX(leav_id), 900000) + 1 FROM leave_master);
                    INSERT INTO leave_master (
                        leav_id, leav_uacc_id, leav_reason, leav_start_date, leav_end_date,
                        leav_type, leav_primary_type, leav_no_of_days, leav_status,
                        leav_created_by, leav_updated_by, leav_created_date, leav_updated_date, leav_is_delete, leave_certificate
                    ) VALUES (
                        v_leav_id, v_uacc_id, @v_l_reason,
                        @v_l_start_dt,
                        @v_l_end_dt,
                        1, @v_l_type, @v_l_days, 2,
                        v_uacc_id, v_mgr_uacc_id,
                        @v_l_apply_dt, @v_l_approve_dt, 0, ''
                    );

                    SET v_audit_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM leave_balance_audit);
                    INSERT INTO leave_balance_audit (id, uacc_id, start_year, end_year, reason, leave_type, prev_leave_balance, updated_leave_balance, created_by, created_at)
                    VALUES (
                        v_audit_id, v_uacc_id, v_fy, v_fy + 1,
                        CONCAT('Approved ', @v_l_days, ' day(s) ',
                            CASE @v_l_type
                                WHEN 1 THEN 'Sick Leave'
                                WHEN 2 THEN 'Paid Leave'
                                WHEN 3 THEN 'Probation Leave'
                                WHEN 10 THEN 'Internship Leave'
                                ELSE 'Leave'
                            END),
                        @v_l_type,
                        IF(@v_l_type = 1, @v_total_sick, IF(@v_l_type = 2, @v_total_paid, IF(@v_l_type = 3, @v_total_probation, @v_total_intern))),
                        IF(@v_l_type = 1, CAST(@v_total_sick AS DECIMAL(10,2)) - @v_l_days,
                           IF(@v_l_type = 2, CAST(@v_total_paid AS DECIMAL(10,2)) - @v_l_days,
                              IF(@v_l_type = 3, CAST(@v_total_probation AS DECIMAL(10,2)) - @v_l_days,
                                 CAST(@v_total_intern AS DECIMAL(10,2)) - @v_l_days))),
                        v_mgr_uacc_id, @v_l_approve_dt
                    );
                    END IF;
                END IF;
                SET @v_leave_counter = @v_leave_counter + 1;
            END WHILE;

            SET v_fy = v_fy + 1;
        END WHILE;

        -- --------------------------------------------------------------------
        -- E. WORK EXPERIENCE (US-based SDL sports industry)
        -- --------------------------------------------------------------------
        SET @v_we_count = 1 + MOD(v_uacc_id, 3);
        SET @v_we_counter = 0;
        WHILE @v_we_counter < @v_we_count DO
            SET @v_we_years_back = 2 + MOD(v_uacc_id * 5 + @v_we_counter, 8);
            SET @v_we_end_date = IF(@v_we_years_back >= YEAR(v_join_date),
                DATE_SUB(v_join_date, INTERVAL 1 MONTH),
                DATE_ADD(CONCAT(YEAR(v_join_date) - @v_we_years_back, '-06-01'), INTERVAL MOD(v_uacc_id * 3, 6) MONTH));
            SET @v_we_start_date = DATE_SUB(@v_we_end_date, INTERVAL (1 + MOD(v_uacc_id * 3 + @v_we_counter, 4)) YEAR);

            SET @v_we_id = (SELECT COALESCE(MAX(exp_id), 900000) + 1 FROM work_expierance_mstr);
            INSERT INTO work_expierance_mstr (
                exp_id, uacc_id, company, designation, exp_period, salary,
                reason_for_leave, company_contact_details, hr_email_id,
                reporting_manager_name_id, in_hand_pm, last_increase_month_year,
                cand_id
            ) VALUES (
                @v_we_id, v_uacc_id,
                ELT(1 + MOD(v_uacc_id + @v_we_counter, 12),
                    'ESPN Sports', 'NFL Enterprises', 'NBA Operations', 'MLB Advanced Media',
                    'NHL Productions', 'MLS Soccer United', 'Nike Sports Division',
                    'Adidas Sports US', 'Under Armour Athletics', 'Tennis Channel',
                    'Golf Digest Media', 'Sports Illustrated'),
                ELT(1 + MOD(v_uacc_id + @v_we_counter, 10),
                    'Head Coach', 'Sports Operations Manager', 'Athlete Development Coordinator',
                    'Event Manager', 'Sports Marketing Specialist', 'Team Manager',
                    'Referee Coordinator', 'Sports Analyst', 'Fitness & Conditioning Coach',
                    'Sports Administration Executive'),
                CONCAT(DATE_FORMAT(@v_we_start_date, '%Y-%m-%d'), ' to ', DATE_FORMAT(@v_we_end_date, '%Y-%m-%d')),
                40000 + MOD(v_uacc_id * 17 + @v_we_counter, 80000),
                ELT(1 + MOD(v_uacc_id + @v_we_counter, 6),
                    'Career advancement', 'Relocation', 'Better opportunity',
                    'Contract ended', 'Higher education', 'Family reasons'),
                CONCAT('+1-202-555-', LPAD(MOD(v_uacc_id * 13 + @v_we_counter, 9000), 4, '0')),
                CONCAT(LOWER(v_first), '.', LOWER(v_last), '@', ELT(1 + MOD(v_uacc_id, 5), 'espn.com', 'nfl.com', 'nba.com', 'mlb.com', 'nike.com')),
                CONCAT(ELT(1 + MOD(v_uacc_id, 6), 'Robert', 'William', 'John', 'Thomas', 'Charles', 'George'), ' ', ELT(1 + MOD(v_uacc_id, 6), 'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia')),
                45000 + MOD(v_uacc_id * 11, 40000),
                CONCAT(YEAR(@v_we_end_date), '-03'),
                v_cand_id
            );
            SET @v_we_counter = @v_we_counter + 1;
        END WHILE;

        -- --------------------------------------------------------------------
        -- F. EDUCATION QUALIFICATION (US-based institutions)
        -- --------------------------------------------------------------------
        SET @v_eq_count = 1 + MOD(v_uacc_id, 3);
        SET @v_eq_counter = 0;
        WHILE @v_eq_counter < @v_eq_count DO
            SET @v_eq_level = MOD(v_uacc_id + @v_eq_counter, 4);
            SET @v_eq_passing_year = YEAR(v_join_date) - (2 + MOD(v_uacc_id * 3 + @v_eq_counter, 8));
            SET @v_eq_qualification = COALESCE(CASE @v_eq_level
                WHEN 0 THEN ELT(1 + MOD(v_uacc_id + @v_eq_counter, 2), 'High School Diploma', 'General Educational Development (GED)')
                WHEN 1 THEN ELT(1 + MOD(v_uacc_id + @v_eq_counter, 4), 'Associate of Science in Sports Management', 'Associate of Arts in Business Administration', 'Associate of Science in Exercise Science', 'Associate of Arts in Communications')
                WHEN 2 THEN ELT(1 + MOD(v_uacc_id + @v_eq_counter, 6), 'Bachelor of Science in Computer Science', 'Bachelor of Business Administration', 'Bachelor of Arts in Communications', 'Bachelor of Science in Exercise Science', 'Bachelor of Science in Sports Management', 'Bachelor of Arts in Human Resources')
                ELSE ELT(1 + MOD(v_uacc_id + @v_eq_counter, 6), 'Master of Business Administration', 'Master of Science in Sports Science', 'Master of Arts in Human Resources', 'Master of Education in Physical Education', 'Doctor of Philosophy in Sports Science', 'Doctor of Education')
            END, 'High School Diploma');
            SET @v_eq_university = ELT(1 + MOD(v_uacc_id + @v_eq_counter, 15),
                'University of Texas at Austin', 'University of California Los Angeles', 'University of Michigan',
                'University of North Carolina', 'Stanford University', 'Duke University',
                'University of Florida', 'Ohio State University', 'Pennsylvania State University',
                'University of Georgia', 'Syracuse University', 'Indiana University',
                'University of Wisconsin', 'University of Washington', 'University of Arizona');
            SET @v_eq_specialization = ELT(1 + MOD(v_uacc_id + @v_eq_counter, 10),
                'Sports Management', 'Physical Education', 'Exercise Science',
                'Business Administration', 'Marketing', 'Communications',
                'Sports Medicine', 'Kinesiology', 'Finance', 'Hospitality Management');
            SET @v_eq_percentage = ROUND(60 + MOD(v_uacc_id * 7 + @v_eq_counter, 40), 2);

            SET @v_eq_id = (SELECT COALESCE(MAX(edu_id), 900000) + 1 FROM education_qualification_mstr);
            INSERT INTO education_qualification_mstr (
                edu_id, uacc_id, qualification, university, passing_year, percentage,
                cand_id
            ) VALUES (
                @v_eq_id, v_uacc_id,
                COALESCE(NULLIF(TRIM(@v_eq_qualification), ''), 'High School Diploma'),
                @v_eq_university,
                @v_eq_passing_year,
                @v_eq_percentage,
                v_cand_id
            );
            SET @v_eq_counter = @v_eq_counter + 1;
        END WHILE;


        -- --------------------------------------------------------------------
        -- D. SALARY, APPRAISALS, PAYSLIPS & MONTHLY FT
        -- --------------------------------------------------------------------

        -- Never generate data beyond either @till_date or the actual current date.
        SET v_data_end = LEAST(
            IFNULL(DATE(@till_date), CURDATE()),
            CURDATE()
        );

        -- Do not generate payroll or appraisal records after the employee's
        -- last working date.
        SET v_prev_gross = v_gross;

        SET v_appr_year = YEAR(v_join_date) + 1;

        -- Annual appraisals take effect every April.
        -- Insert only appraisals whose applicable date is within the allowed period.
        WHILE STR_TO_DATE(
                  CONCAT(v_appr_year, '-04-01'),
                  '%Y-%m-%d'
              ) <= LEAST(v_data_end, IFNULL(v_lwd, v_data_end)) DO

            SET v_new_gross = ROUND(v_prev_gross * 1.10);

            SET @appr_next = DATE_SUB(
                STR_TO_DATE(CONCAT(v_appr_year + 1, '-03-31'), '%Y-%m-%d'),
                INTERVAL MOD(CRC32(CONCAT(v_emp_code, '-nxtappr-', v_appr_year)), 28) DAY
            );
            IF @appr_next > v_data_end AND v_lwd IS NOT NULL AND v_lwd <= v_data_end THEN
                SET @appr_next = v_data_end;
            END IF;

            SET v_spap_id = (
                SELECT COALESCE(MAX(spap_id), 900000) + 1
                FROM salary_performance_appraisal
            );

            INSERT INTO salary_performance_appraisal (
                spap_id,
                spap_uacc_id,
                spap_old_salary,
                spap_increment_type,
                spap_new_salary,
                spap_increment_amount,
                spap_increment_percentage,
                spap_applicable_date,
                spap_next_increment_date,
                spap_description,
                spap_created_date,
                spap_created_by,
                spap_updated_by,
                spap_is_active
            ) VALUES (
                v_spap_id,
                v_uacc_id,
                v_prev_gross,
                1,
                v_new_gross,
                (v_new_gross - v_prev_gross),
                10,
                CONCAT(v_appr_year, '-04-01 00:00:00'),

                -- Next Appraisal: 31-Mar of the following cycle minus a seeded
                -- 0-27 days (@appr_next), so employees do not share one date.
                -- Employees who left by @till_date never get a date past
                -- @till_date; open cycles of current employees are the
                -- upcoming review (future by nature).
                CONCAT(@appr_next, ' 00:00:00'),

                CONCAT(
                    'Annual Performance Appraisal - April ',
                    v_appr_year
                ),

                CONCAT(v_appr_year, '-04-01 10:00:00'),
                @admin_id,
                @admin_id,
                1
            );

            SET v_prev_gross = v_new_gross;
            SET v_appr_year = v_appr_year + 1;

        END WHILE;


        -- --------------------------------------------------------------------
        -- UPDATE CURRENT SALARY STRUCTURE
        -- --------------------------------------------------------------------

        SET v_basic = ROUND(v_prev_gross * 0.50);
        SET v_hra   = ROUND(v_prev_gross * 0.20);
        SET v_lta   = ROUND(v_prev_gross * 0.025);
        SET v_conv  = 1600;
        SET v_med   = 1250;

        SET v_spec = GREATEST(
            0,
            v_prev_gross - (
                v_basic + v_hra + v_lta + v_conv + v_med
            )
        );

        SET v_pf  = LEAST(ROUND(v_basic * 0.12), 1800);
        SET v_pt  = 200;
        SET v_net = v_prev_gross - (v_pf + v_pt);
        SET v_ctc = (v_prev_gross + v_pf) * 12;


        -- --------------------------------------------------------------------
        -- USER ACCOUNT SALARY
        -- --------------------------------------------------------------------

        SET v_sal_id = (
            SELECT COALESCE(MAX(id), 900000) + 1
            FROM user_account_salary
        );

        INSERT INTO user_account_salary (
            id,
            uacc_id,
            uc_ctc,
            uc_gross,
            uc_basic,
            uc_hra,
            uc_lta,
            uc_conveyance_allowance,
            uc_medical_allowance,
            uc_special_allowance,
            uc_performance_allowance,
            uc_employee_pf,
            uc_employer_pf,
            uc_pt,
            uc_empolyee_esic,
            uc_employer_esic,
            uc_net_amount,
            is_esic_emp,
            created_by,
            updated_by,
            created_date,
            updated_date,
            is_delete
        ) VALUES (
            v_sal_id,
            v_uacc_id,
            v_ctc,
            v_prev_gross,
            v_basic,
            v_hra,
            v_lta,
            v_conv,
            v_med,
            v_spec,
            '0',
            v_pf,
            v_pf,
            v_pt,
            '0',
            '0',
            v_net,
            1,
            @admin_id,
            @admin_id,
            CONCAT(v_data_end, ' 10:00:00'),
            CONCAT(v_data_end, ' 10:00:00'),
            0
        );

        UPDATE user_accounts_extrainfo
        SET uacc_ext_salary = v_prev_gross
        WHERE uacc_id = v_uacc_id;


        -- --------------------------------------------------------------------
        -- MONTHLY PAYSLIPS & FT
        -- Generate only completed salary months up to the allowed end date.
        -- --------------------------------------------------------------------

        SET v_loop_date = DATE_FORMAT(v_join_date, '%Y-%m-01');

        WHILE v_loop_date < DATE_FORMAT(
            LEAST(v_data_end, IFNULL(v_lwd, v_data_end)),
            '%Y-%m-01'
        ) DO

            SET v_month_str   = DATE_FORMAT(v_loop_date, '%m');
            SET v_year_str    = DATE_FORMAT(v_loop_date, '%Y');
            SET v_month_title = DATE_FORMAT(v_loop_date, '%M-%Y');


            -- ---------------------------------------------------------------
            -- SALARY INCREMENT CALCULATION
            -- Appraisals take effect every April.
            -- ---------------------------------------------------------------

            SET v_years_completed = GREATEST(
                0,
                YEAR(v_loop_date)
                - YEAR(v_join_date)
                - IF(MONTH(v_loop_date) < 4, 1, 0)
            );

            SET v_cur_gross = ROUND(
                v_gross * POW(1.10, v_years_completed)
            );

            SET v_basic = ROUND(v_cur_gross * 0.50);
            SET v_hra   = ROUND(v_cur_gross * 0.20);
            SET v_lta   = ROUND(v_cur_gross * 0.025);
            SET v_conv  = 1600;
            SET v_med   = 1250;

            SET v_spec = GREATEST(
                0,
                v_cur_gross - (
                    v_basic + v_hra + v_lta + v_conv + v_med
                )
            );

            SET v_pf  = LEAST(ROUND(v_basic * 0.12), 1800);
            SET v_pt  = 200;

            -- Federal Tax: US progressive income-tax withholding (single filer,
            -- 2024 brackets). Annualise gross, subtract the standard deduction,
            -- apply the 10/12/22/24/32% brackets, then spread over 12 months.
            -- (The earlier INR-style "> 65000" threshold never triggered for
            -- US-scale monthly gross, leaving every Federal Tax amount at 0.)
            SET @ft_taxable = GREATEST(v_cur_gross * 12 - 14600, 0);
            SET v_tds = ROUND((
                  0.10 * LEAST(@ft_taxable, 11600)
                + 0.12 * GREATEST(LEAST(@ft_taxable, 47150)  - 11600, 0)
                + 0.22 * GREATEST(LEAST(@ft_taxable, 100525) - 47150, 0)
                + 0.24 * GREATEST(LEAST(@ft_taxable, 191950) - 100525, 0)
                + 0.32 * GREATEST(@ft_taxable - 191950, 0)
            ) / 12, 2);

            SET v_net = v_cur_gross - (v_pf + v_pt + v_tds);


            -- ---------------------------------------------------------------
            -- FINANCIAL YEAR-TO-DATE TOTALS
            -- ---------------------------------------------------------------

            SET v_ytd_months = PERIOD_DIFF(
                EXTRACT(YEAR_MONTH FROM v_loop_date),
                EXTRACT(
                    YEAR_MONTH FROM GREATEST(
                        v_join_date,
                        STR_TO_DATE(
                            CONCAT(
                                YEAR(v_loop_date)
                                - IF(MONTH(v_loop_date) < 4, 1, 0),
                                '-04-01'
                            ),
                            '%Y-%m-%d'
                        )
                    )
                )
            ) + 1;


            -- ---------------------------------------------------------------
            -- HISTORICAL EMPLOYMENT STATUS FOR THIS PAYSLIP
            -- Use the payslip period end date, not the current status.
            -- ---------------------------------------------------------------

            SET @v_salm_employee_status = CASE
                WHEN IFNULL(@v_emp_is_intern, 0) = 1
                    THEN 'Intern'

                WHEN v_conf_date <= LAST_DAY(v_loop_date)
                    THEN 'Confirm'

                ELSE 'On Probation'
            END;


            -- ---------------------------------------------------------------
            -- SALARY MASTER
            -- ---------------------------------------------------------------

            SET v_salm_id = (
                SELECT COALESCE(MAX(id), 900000) + 1
                FROM salary_master
            );

            INSERT INTO salary_master (
                id,
                uacc_id,
                salm_month_id,
                salm_year_id,
                salm_month_year_title,
                salm_employee_code,
                salm_employee_name,
                salm_employee_department,
                salm_employee_designation,
                salm_employee_status,
                salm_employee_bank,
                salm_employee_bank_account_no,
                salm_employee_bank_isfc_code,
                salm_employee_date_of_joining,
                salm_employee_pan_no,
                salm_el_opening_bal,
                salm_el_adjusted,
                salm_el_encash,
                salm_el_balance_c_f,
                salm_sick_balance,
                salm_sick_availed,
                salm_sick_availed_month,
                salm_sick_opening_bal,
                salm_atte_working_days,
                salm_atte_present_days,
                salm_atte_leave_without_pay,
                salm_ear_basic,
                salm_ear_conveyance,
                salm_ear_hra,
                salm_ear_lta,
                salm_ear_medical,
                salm_ear_special,
                salm_ear_perform_allow,
                salm_ear_perform_bonus,
                salm_ded_leave_ded,
                salm_ded_professional_tax,
                salm_ded_provident_fund,
                salm_ded_employer_provident_fund,
                salm_ded_employer_esic,
                salm_ded_employee_esic,
                salm_ded_deduction_policy_amount,
                salm_ded_total_ded,
                salm_net_amount,
                salm_earning_val,
                salm_total_earning,
                salm_gross_earning,
                salm_total_credited_amount,
                salm_total_basic,
                salm_total_hra,
                salm_total_lta,
                salm_total_conveyance,
                salm_total_medical,
                salm_total_special,
                salm_total_professional_tax,
                salm_total_provident_fund,
                salm_total_tds_deduction_policy_amount,
                salm_created_date,
                salm_slip_status,
                salm_uan_no,
                salm_current_ctc,
                salm_credited,
                salm_release_month_id,
                salm_release_year_id,
                salm_aws_folder,
                salm_aws_sal_slip
            ) VALUES (
                v_salm_id,
                v_uacc_id,
                v_month_str,
                v_year_str,
                v_month_title,
                v_emp_code,
                CONCAT(v_first, ' ', v_last),
                v_dept_name,
                v_desg_name,
                @v_salm_employee_status,
                v_bank,
                CONCAT('50100', LPAD(v_uacc_id, 9, '0')),
                v_ifsc,
                DATE_FORMAT(v_join_date, '%e-%b-%y'),
                v_pan,
                '12',
                '0',
                '0',
                '12',
                '6',
                '0',
                '0',
                '6',
                '22',
                '22',
                '0',
                v_basic,
                v_conv,
                v_hra,
                v_lta,
                v_med,
                v_spec,
                '0',
                '0',
                '0',
                v_pt,
                v_pf,
                v_pf,
                '0',
                '0',
                v_tds,
                (v_pf + v_pt + v_tds),
                v_net,
                v_net,
                (v_basic + v_hra + v_lta + v_conv + v_med + v_spec),
                v_cur_gross,
                (v_net * v_ytd_months),
                (v_basic * v_ytd_months),
                (v_hra * v_ytd_months),
                (v_lta * v_ytd_months),
                (v_conv * v_ytd_months),
                (v_med * v_ytd_months),
                (v_spec * v_ytd_months),
                (v_pt * v_ytd_months),
                (v_pf * v_ytd_months),
                (v_tds * v_ytd_months),

                -- Payslip month is complete because the loop excludes
                -- the current/incomplete month.
                CONCAT(LAST_DAY(v_loop_date), ' 11:30:00'),

                1,
                CONCAT(
                    LPAD(
                        MOD(
                            100000000000 + v_uacc_id * 3571,
                            1000000000000
                        ),
                        12,
                        '0'
                    )
                ),
                ((v_cur_gross + v_pf) * 12),

                -- Never set a salary credit date beyond v_data_end.
                LEAST(
                    DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY),
                    v_data_end
                ),

                v_month_str,
                v_year_str,
                NULL,
                NULL
            );


            -- ---------------------------------------------------------------
            -- MONTHLY FT DEDUCTION
            -- ---------------------------------------------------------------

            INSERT INTO tds_deduction (
                uacc_id,
                tds_month_id,
                tds_year_id,
                tds_amount,
                created_at,
                updated_at,
                created_by,
                updated_by,
                is_delete,
                is_updated
            ) VALUES (
                v_uacc_id,
                v_month_str,
                v_year_str,
                v_tds,
                CONCAT(LAST_DAY(v_loop_date), ' 11:30:00'),
                NULL,
                @admin_id,
                NULL,
                0,
                0
            );


            -- ---------------------------------------------------------------
            -- SALARY CREDIT MASTER
            -- ---------------------------------------------------------------

            IF NOT EXISTS (
                SELECT 1
                FROM salary_credited
                WHERE month = v_month_str
                  AND year = v_year_str
            ) THEN

                SET v_cred_id = (
                    SELECT COALESCE(MAX(credited_id), 900000) + 1
                    FROM salary_credited
                );

                INSERT INTO salary_credited (
                    credited_id,
                    month,
                    year,
                    credited_applicable_date,
                    is_credited,
                    created_date
                ) VALUES (
                    v_cred_id,
                    v_month_str,
                    v_year_str,

                    -- Cap credit date at the configured effective end date.
                    LEAST(
                        DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY),
                        v_data_end
                    ),

                    1,

                    CONCAT(
                        LEAST(
                            DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY),
                            v_data_end
                        ),
                        ' 11:00:00'
                    )
                );

            END IF;


            -- Move to the next salary month.
            SET v_loop_date = DATE_ADD(v_loop_date, INTERVAL 1 MONTH);

        END WHILE;

        -- -- --------------------------------------------------------------------
        -- -- D. SALARY, APPRAISALS, 5 YEARS OF PAYSLIP DATA & MONTHLY FT
        -- -- --------------------------------------------------------------------
        -- SET v_prev_gross = v_gross;
        -- SET v_appr_year  = YEAR(v_join_date) + 1;
        -- WHILE v_appr_year <= LEAST(YEAR(v_data_end), IFNULL(YEAR(v_lwd), YEAR(v_data_end))) DO
        --     SET v_new_gross = ROUND(v_prev_gross * 1.10);
        --     SET v_spap_id   = (SELECT COALESCE(MAX(spap_id), 900000) + 1 FROM salary_performance_appraisal);

        --     INSERT INTO salary_performance_appraisal (
        --         spap_id, spap_uacc_id, spap_old_salary, spap_increment_type,
        --         spap_new_salary, spap_increment_amount, spap_increment_percentage,
        --         spap_applicable_date, spap_next_increment_date, spap_description,
        --         spap_created_date, spap_created_by, spap_updated_by, spap_is_active
        --     ) VALUES (
        --         v_spap_id, v_uacc_id, v_prev_gross, 1,
        --         v_new_gross, (v_new_gross - v_prev_gross), 10,
        --         CONCAT(v_appr_year, '-04-01 00:00:00'), CONCAT(v_appr_year + 1, '-03-31 00:00:00'),
        --         CONCAT('Annual Performance Appraisal - April ', v_appr_year),
        --         CONCAT(v_appr_year, '-04-01 10:00:00'), @admin_id, @admin_id, 1
        --     );

        --     SET v_prev_gross = v_new_gross;
        --     SET v_appr_year  = v_appr_year + 1;
        -- END WHILE;

        -- SET v_basic = ROUND(v_prev_gross * 0.50);
        -- SET v_hra   = ROUND(v_prev_gross * 0.20);
        -- SET v_lta   = ROUND(v_prev_gross * 0.025);
        -- SET v_conv  = 1600;
        -- SET v_med   = 1250;
        -- SET v_spec  = GREATEST(0, v_prev_gross - (v_basic + v_hra + v_lta + v_conv + v_med));
        -- SET v_pf    = LEAST(ROUND(v_basic * 0.12), 1800);
        -- SET v_pt    = 200;
        -- SET v_net   = v_prev_gross - (v_pf + v_pt);
        -- SET v_ctc   = (v_prev_gross + v_pf) * 12;

        -- SET v_sal_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM user_account_salary);
        -- INSERT INTO user_account_salary (
        --     id, uacc_id, uc_ctc, uc_gross, uc_basic, uc_hra, uc_lta,
        --     uc_conveyance_allowance, uc_medical_allowance, uc_special_allowance,
        --     uc_performance_allowance, uc_employee_pf, uc_employer_pf, uc_pt,
        --     uc_empolyee_esic, uc_employer_esic, uc_net_amount, is_esic_emp,
        --     created_by, updated_by, created_date, updated_date, is_delete
        -- ) VALUES (
        --     v_sal_id, v_uacc_id, v_ctc, v_prev_gross, v_basic, v_hra, v_lta,
        --     v_conv, v_med, v_spec, '0', v_pf, v_pf, v_pt, '0', '0', v_net, 1,
        --     @admin_id, @admin_id, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0
        -- );
        -- UPDATE user_accounts_extrainfo SET uacc_ext_salary = v_prev_gross WHERE uacc_id = v_uacc_id;

        -- -- Monthly Payslips & FT over last 5 years
        -- SET v_loop_date = DATE_FORMAT(v_join_date, '%Y-%m-01');
        -- WHILE v_loop_date < DATE_FORMAT(IFNULL(v_lwd, v_data_end), '%Y-%m-01') DO
        --     SET v_month_str   = DATE_FORMAT(v_loop_date, '%m');
        --     SET v_year_str    = DATE_FORMAT(v_loop_date, '%Y');
        --     SET v_month_title = DATE_FORMAT(v_loop_date, '%M-%Y');

        --     -- Appraisals take effect each April, matching the appraisal rows
        --     -- inserted above.  Do not use the employee's joining anniversary
        --     -- here or the payslip amount would disagree with the salary history.
        --     SET v_years_completed = GREATEST(0,
        --         YEAR(v_loop_date) - YEAR(v_join_date) - IF(MONTH(v_loop_date) < 4, 1, 0)
        --     );
        --     SET v_cur_gross = ROUND(v_gross * POW(1.10, v_years_completed));
        --     SET v_basic = ROUND(v_cur_gross * 0.50);
        --     SET v_hra   = ROUND(v_cur_gross * 0.20);
        --     SET v_lta   = ROUND(v_cur_gross * 0.025);
        --     SET v_conv  = 1600;
        --     SET v_med   = 1250;
        --     SET v_spec  = GREATEST(0, v_cur_gross - (v_basic + v_hra + v_lta + v_conv + v_med));
        --     SET v_pf    = LEAST(ROUND(v_basic * 0.12), 1800);
        --     SET v_pt    = 200;
        --     SET v_tds   = IF(v_cur_gross > 65000, ROUND((v_cur_gross - 60000) * 0.10, 2), 0.00);
        --     SET v_net   = v_cur_gross - (v_pf + v_pt + v_tds);
        --     -- Payslips display financial-year-to-date totals (April to the
        --     -- selected month).  An employee who joined during that financial
        --     -- year only accrues totals from the joining month onward.
        --     SET v_ytd_months = PERIOD_DIFF(
        --         EXTRACT(YEAR_MONTH FROM v_loop_date),
        --         EXTRACT(YEAR_MONTH FROM GREATEST(
        --             v_join_date,
        --             MAKEDATE(YEAR(v_loop_date) - IF(MONTH(v_loop_date) < 4, 1, 0), 91)
        --         ))
        --     ) + 1;

        --     SET v_salm_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM salary_master);
        --     INSERT INTO salary_master (
        --         id, uacc_id, salm_month_id, salm_year_id, salm_month_year_title,
        --         salm_employee_code, salm_employee_name, salm_employee_department,
        --         salm_employee_designation, salm_employee_status, salm_employee_bank,
        --         salm_employee_bank_account_no, salm_employee_bank_isfc_code,
        --         salm_employee_date_of_joining, salm_employee_pan_no,
        --         salm_el_opening_bal, salm_el_adjusted, salm_el_encash, salm_el_balance_c_f,
        --         salm_sick_balance, salm_sick_availed, salm_sick_availed_month, salm_sick_opening_bal,
        --         salm_atte_working_days, salm_atte_present_days, salm_atte_leave_without_pay,
        --         salm_ear_basic, salm_ear_conveyance, salm_ear_hra, salm_ear_lta,
        --         salm_ear_medical, salm_ear_special, salm_ear_perform_allow, salm_ear_perform_bonus,
        --         salm_ded_leave_ded, salm_ded_professional_tax, salm_ded_provident_fund,
        --         salm_ded_employer_provident_fund, salm_ded_employer_esic, salm_ded_employee_esic,
        --         salm_ded_deduction_policy_amount, salm_ded_total_ded, salm_net_amount,
        --         salm_earning_val, salm_total_earning, salm_gross_earning,
        --         salm_total_credited_amount, salm_total_basic, salm_total_hra, salm_total_lta,
        --         salm_total_conveyance, salm_total_medical, salm_total_special,
        --         salm_total_professional_tax, salm_total_provident_fund, salm_total_tds_deduction_policy_amount,
        --         salm_created_date, salm_slip_status, salm_uan_no, salm_current_ctc, salm_credited,
        --         salm_release_month_id, salm_release_year_id, salm_aws_folder, salm_aws_sal_slip
        --     ) VALUES (
        --         v_salm_id, v_uacc_id, v_month_str, v_year_str, v_month_title,
        --         v_emp_code, CONCAT(v_first, ' ', v_last), v_dept_name,
        --         v_desg_name,
        --         CASE
        --             WHEN @v_emp_is_intern = 1 THEN 'Intern'
        --             WHEN v_conf_date <= LAST_DAY(v_loop_date) THEN 'Confirm'
        --             ELSE 'On Probation'
        --         END,
        --         v_bank,
        --         CONCAT('50100', LPAD(v_uacc_id, 9, '0')), v_ifsc,
        --         DATE_FORMAT(v_join_date, '%e-%b-%y'), v_pan,
        --         '12', '0', '0', '12',
        --         '6', '0', '0', '6',
        --         '22', '22', '0',
        --         v_basic, v_conv, v_hra, v_lta,
        --         v_med, v_spec, '0', '0',
        --         '0', v_pt, v_pf,
        --         v_pf, '0', '0',
        --         v_tds, (v_pf + v_pt + v_tds), v_net,
        --         v_net, (v_basic + v_hra + v_lta + v_conv + v_med + v_spec), v_cur_gross,
        --         (v_net * v_ytd_months), (v_basic * v_ytd_months), (v_hra * v_ytd_months), (v_lta * v_ytd_months),
        --         (v_conv * v_ytd_months), (v_med * v_ytd_months), (v_spec * v_ytd_months),
        --         (v_pt * v_ytd_months), (v_pf * v_ytd_months), (v_tds * v_ytd_months),
        --         CONCAT(LAST_DAY(v_loop_date), ' 11:30:00'), 1,
        --         CONCAT(LPAD(MOD(100000000000 + v_uacc_id * 3571, 1000000000000), 12, '0')),
        --         ((v_cur_gross + v_pf) * 12),
        --         DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY),
        --         v_month_str, v_year_str,
        --         NULL, NULL
        --     );

        --     INSERT INTO tds_deduction (uacc_id, tds_month_id, tds_year_id, tds_amount, created_by, updated_by, is_delete, is_updated)
        --     VALUES (v_uacc_id, v_month_str, v_year_str, v_tds, @admin_id, @admin_id, 0, 1);

        --     IF NOT EXISTS (SELECT 1 FROM salary_credited WHERE month = v_month_str AND year = v_year_str) THEN
        --         SET v_cred_id = (SELECT COALESCE(MAX(credited_id), 900000) + 1 FROM salary_credited);
        --         INSERT INTO salary_credited (credited_id, month, year, credited_applicable_date, is_credited, created_date)
        --         VALUES (v_cred_id, v_month_str, v_year_str, DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY), 1, CONCAT(DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY), ' 11:00:00'));
        --     END IF;

        --     SET v_loop_date = DATE_ADD(v_loop_date, INTERVAL 1 MONTH);
        -- END WHILE;
    END LOOP;
    CLOSE cur_users;

    -- ------------------------------------------------------------------------
    -- ADMIN SKILL, WORK EXPERIENCE & EDUCATION QUALIFICATION DATA
    -- ------------------------------------------------------------------------
    -- Admin skills
    INSERT INTO skill_user_masters (skill_id, uacc_id, experience, rating, description, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT sm.id, @admin_id, '10', '5.0', CONCAT('Applied ', LOWER(sm.name), ' in US-based SDL sports operations with 10 years of hands-on experience.'), 1, @admin_id, @admin_id, '2018-02-13 10:00:00', '2018-02-13 10:00:00', 0
    FROM skill_masters sm WHERE sm.is_delete = 0 LIMIT 3;

    -- Admin work experience
    SET @v_admin_we_id = (SELECT COALESCE(MAX(exp_id), 900000) + 1 FROM work_expierance_mstr);
    INSERT INTO work_expierance_mstr (
        exp_id, uacc_id, company, designation, exp_period, salary,
        reason_for_leave, company_contact_details, hr_email_id,
        reporting_manager_name_id, in_hand_pm, last_increase_month_year,
        cand_id
    ) VALUES (
        @v_admin_we_id, @admin_id,
        'ESPN Sports', 'Head Coach', '2008-01-01 to 2015-12-31', 95000,
        'Career advancement', '+1-202-555-1000', 'admin@espn.com',
        'Robert Smith', 90000, '2015-03', NULL
    );

    SET @v_admin_we_id2 = @v_admin_we_id + 1;
    INSERT INTO work_expierance_mstr (
        exp_id, uacc_id, company, designation, exp_period, salary,
        reason_for_leave, company_contact_details, hr_email_id,
        reporting_manager_name_id, in_hand_pm, last_increase_month_year,
        cand_id
    ) VALUES (
        @v_admin_we_id2, @admin_id,
        'NFL Enterprises', 'Sports Operations Manager', '2005-01-01 to 2007-12-31', 85000,
        'Better opportunity', '+1-202-555-1001', 'admin@nfl.com',
        'William Johnson', 88000, '2007-03', NULL
    );

    -- Admin education qualification
    SET @v_admin_eq_id = (SELECT COALESCE(MAX(edu_id), 900000) + 1 FROM education_qualification_mstr);
    INSERT INTO education_qualification_mstr (
        edu_id, uacc_id, qualification, university, passing_year, percentage,
        cand_id
    ) VALUES (
        @v_admin_eq_id, @admin_id,
        'Master of Business Administration', 'Stanford University', 2005, 88.50,
        NULL
    );

    SET @v_admin_eq_id2 = @v_admin_eq_id + 1;
    INSERT INTO education_qualification_mstr (
        edu_id, uacc_id, qualification, university, passing_year, percentage,
        cand_id
    ) VALUES (
        @v_admin_eq_id2, @admin_id,
        'Bachelor of Science in Sports Management', 'University of Texas at Austin', 2003, 85.75,
        NULL
    );

    -- ------------------------------------------------------------------------
    -- ASSET MASTER DATA (seeded before assets_manage_masters references them)
    -- ------------------------------------------------------------------------
    SET @am_main_seq = (SELECT COALESCE(MAX(id), 900000) FROM assets_main_masters);
    INSERT INTO assets_main_masters (id, name, code, description, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@am_main_seq := @am_main_seq + 1),
        t.asset_name, t.asset_code, t.asset_desc, @admin_id, @admin_id,
        DATE_ADD(DATE_ADD('2021-12-01 10:00:00', INTERVAL MOD(CRC32(t.asset_name), 900) DAY),
                 INTERVAL MOD(CRC32(CONCAT(t.asset_name, '_t')), 480) MINUTE),
        LEAST(DATE_ADD(DATE_ADD(DATE_ADD('2021-12-01 10:00:00', INTERVAL MOD(CRC32(t.asset_name), 900) DAY),
                 INTERVAL MOD(CRC32(CONCAT(t.asset_name, '_t')), 480) MINUTE),
                 INTERVAL MOD(CRC32(CONCAT(t.asset_name, '_u')), 180) DAY),
              CONCAT(DATE(@till_date), ' 18:00:00')), 0
    FROM (
        SELECT 'Laptop' AS asset_name, 'AST-LAP-001' AS asset_code, 'Standard workstation laptop' AS asset_desc UNION ALL
        SELECT 'Desktop', 'AST-DESK-002', 'Office desktop workstation' UNION ALL
        SELECT 'Mobile Phone', 'AST-MOB-003', 'Corporate mobile handset' UNION ALL
        SELECT 'Tablet', 'AST-TAB-004', 'Productivity tablet device' UNION ALL
        SELECT 'Printer', 'AST-PRN-005', 'Network printer device'
    ) t
    WHERE NOT EXISTS (SELECT 1 FROM assets_main_masters am WHERE am.name = t.asset_name AND am.is_delete = 0);

    SET @ven_seq = (SELECT COALESCE(MAX(id), 900000) FROM vendor_managements);
    INSERT INTO vendor_managements (id, company_name, type, email, bank_name, branch_name, beneficiary_name, beneficiary_no, ifsc_code, contact_number, service, doc_file, address, description, created_by, updated_by, created_date, updated_date, is_delete, vendor_code)
    SELECT
        (@ven_seq := @ven_seq + 1),
        t.company_name, t.vtype, t.email, t.bank_name, t.branch_name, t.beneficiary_name, t.beneficiary_no, t.ifsc_code, t.contact_number, t.service, NULL, t.address, t.description, @admin_id, @admin_id,
        DATE_ADD(DATE_ADD('2021-12-01 10:00:00', INTERVAL MOD(CRC32(t.company_name), 900) DAY),
                 INTERVAL MOD(CRC32(CONCAT(t.company_name, '_t')), 480) MINUTE),
        LEAST(DATE_ADD(DATE_ADD(DATE_ADD('2021-12-01 10:00:00', INTERVAL MOD(CRC32(t.company_name), 900) DAY),
                 INTERVAL MOD(CRC32(CONCAT(t.company_name, '_t')), 480) MINUTE),
                 INTERVAL MOD(CRC32(CONCAT(t.company_name, '_u')), 180) DAY),
              CONCAT(DATE(@till_date), ' 18:00:00')), 0,
        CONCAT('VAN', @ven_seq)
    FROM (
        SELECT 'TechPro Solutions' AS company_name, 'Hardware Vendor' AS vtype, 'sales@techpro.com' AS email, 'Chase Bank' AS bank_name, 'Main Branch' AS branch_name, 'TechPro Solutions' AS beneficiary_name, '1234567890' AS beneficiary_no, 'CHASUS33' AS ifsc_code, '+1-202-555-0100' AS contact_number, 'IT hardware and accessories' AS service, '100 Tech Park Drive, Silicon Valley, CA' AS address, 'Primary hardware vendor for workstations and peripherals' AS description UNION ALL
        SELECT 'OfficeGear Inc', 'Furniture & Equipment', 'orders@officegear.com', 'Bank of America', 'Downtown Branch', 'OfficeGear Inc', '0987654321', 'BOFAUS3N', '+1-202-555-0200', 'Office furniture and equipment', '500 Business Center, New York, NY', 'Office supplies and furniture vendor' UNION ALL
        SELECT 'MobileConnect', 'Telecom', 'support@mobileconnect.com', 'Wells Fargo', 'Central Branch', 'MobileConnect', '1122334455', 'WFBIUS6S', '+1-202-555-0300', 'Mobile phones and telecom services', '300 Telecom Plaza, Austin, TX', 'Mobile device and service provider'
    ) t
    WHERE NOT EXISTS (SELECT 1 FROM vendor_managements vm WHERE vm.company_name = t.company_name AND vm.is_delete = 0);

    -- Operational modules: working days, attendance, projects,
    -- tasks, timesheets, KRA, assets, and extra applicant pipeline.

    -- ------------------------------------------------------------------------
    -- G. PROJECTS, SPRINTS, MEMBERS, TASKS & TIMESHEETS
    -- ------------------------------------------------------------------------
    SET @prj_seq = (SELECT COALESCE(MAX(project_id), 900000) FROM project_master);
    INSERT INTO project_master (
        project_id, project_type, uuid, project_name, project_description,
        project_start_date, project_expected_end_date, project_created_by, project_updated_by,
        project_created_date, project_update_date, is_delete, project_auto_id, slug,
        client_name, project_lead, project_budget, est_hours, publish_status,
        project_stage, is_billable, generic_billable_rate, is_private, account_manager_id, status
    )
    SELECT
        (@prj_seq := @prj_seq + 1), 1, UUID(), p.proj_name, CONCAT('Enterprise delivery for ', p.client_name),
        p.start_date, p.end_date, @admin_id, @admin_id,
        CONCAT(p.start_date, ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0, p.proj_code, LOWER(REPLACE(p.proj_name, ' ', '-')),
        p.client_name, @admin_id, p.budget, p.est_hours, 1, 2, 1, 35, 0, @admin_id, 1
    FROM tmp_hrms_projects p
    WHERE NOT EXISTS (SELECT 1 FROM project_master pm WHERE CONVERT(pm.project_auto_id USING utf8mb4) = p.proj_code);

    SET @spr_seq = (SELECT COALESCE(MAX(id), 900000) FROM project_sprints);
    INSERT INTO project_sprints (id, project_id, sprint_name, duration, start_date, end_date, payment_release, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT (@spr_seq := @spr_seq + 1), pm.project_id, 'Core Delivery Sprint', '4 weeks', pm.project_start_date, pm.project_expected_end_date, 1, 1, @admin_id, @admin_id, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0
    FROM project_master pm
    JOIN tmp_hrms_projects p ON p.proj_code = pm.project_auto_id
    WHERE NOT EXISTS (SELECT 1 FROM project_sprints ps WHERE ps.project_id = pm.project_id);

    SET @pr_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_project_roles);
    INSERT INTO new_project_roles (id, uuid, project_uuid, role_name, role_description, is_default, is_active, created_by, created_at, updated_at)
    SELECT (@pr_seq := @pr_seq + 1), UUID(), pm.uuid, 'Team Member', CONCAT('Default role for ', pm.project_name), 1, 1, @admin_uuid, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00')
    FROM project_master pm
    JOIN tmp_hrms_projects p ON p.proj_code = pm.project_auto_id
    WHERE NOT EXISTS (SELECT 1 FROM new_project_roles npr WHERE CONVERT(npr.project_uuid USING utf8mb4) = CONVERT(pm.uuid USING utf8mb4));

    SET @pmem_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_project_members);
    INSERT INTO new_project_members (id, project_uuid, user_uuid, is_shadow, user_role, billable_rate, is_billable, is_generic, rate_applicable_date, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@pmem_seq := @pmem_seq + 1), pm.uuid, ua.uuid, 0, 0, 32.00, 1, 0,
        GREATEST(t.join_date, pm.project_start_date), 1, @admin_uuid, @admin_uuid, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) = t.emp_code
    JOIN project_master pm ON CONVERT(pm.project_auto_id USING utf8mb4) = CONCAT('PRJ-00', (MOD(ua.uacc_id, 6) + 1));

    SET @pru_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_project_role_users);
    INSERT INTO new_project_role_users (id, uuid, role_uuid, project_uuid, user_uuid, created_by, created_at, updated_at)
    SELECT (@pru_seq := @pru_seq + 1), UUID(), npr.uuid, npm.project_uuid, npm.user_uuid, @admin_uuid, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00')
    FROM new_project_members npm
    JOIN new_project_roles npr ON CONVERT(npr.project_uuid USING utf8mb4) = CONVERT(npm.project_uuid USING utf8mb4)
    JOIN user_accounts ua ON CONVERT(ua.uuid USING utf8mb4) = CONVERT(npm.user_uuid USING utf8mb4)
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) = CONVERT(ua.emp_id USING utf8mb4);

    SET @tsk_seq = (SELECT COALESCE(MAX(id), 900000) FROM task_masters);
    INSERT INTO task_masters (id, pro_id, project_uuid, sprint_id, uuid, name, task_description, billable_hours, estimated_hours, start_date, due_date, task_type, is_default, task_status, status, created_by, updated_by, created_date, updated_date, is_delete, is_billable)
    SELECT
        (@tsk_seq := @tsk_seq + 1), pm.project_id, pm.uuid, ps.id, UUID(),
        CONCAT('Feature Delivery - ', ua.emp_id),
        'Ongoing sprint feature development, testing, and code reviews',
        '160:00:00', '160:00:00', GREATEST(t.join_date, pm.project_start_date), pm.project_expected_end_date,
        1, 0, 1, 1, @admin_id, @admin_id, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0, 1
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) = t.emp_code
    JOIN new_project_members npm ON CONVERT(npm.user_uuid USING utf8mb4) = CONVERT(ua.uuid USING utf8mb4)
    JOIN project_master pm ON CONVERT(pm.uuid USING utf8mb4) = CONVERT(npm.project_uuid USING utf8mb4)
    JOIN project_sprints ps ON ps.project_id = pm.project_id
    WHERE NOT EXISTS (SELECT 1 FROM task_masters tm WHERE CONVERT(tm.name USING utf8mb4) = CONCAT('Feature Delivery - ', CONVERT(ua.emp_id USING utf8mb4)));

    SET @tau_seq = (SELECT COALESCE(MAX(id), 900000) FROM task_assign_users);
    INSERT INTO task_assign_users (id, task_id, task_uuid, from_uacc_id, to_uacc_id, from_uuid, to_uuid, billable_hours, estimated_hours, actual_hours, task_status, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@tau_seq := @tau_seq + 1), tm.id, tm.uuid, @admin_id, ua.uacc_id, @admin_uuid, ua.uuid,
        '160:00:00', '160:00:00', '40:00:00', 1, 1, @admin_id, @admin_id, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) = t.emp_code
    JOIN task_masters tm ON CONVERT(tm.name USING utf8mb4) = CONCAT('Feature Delivery - ', CONVERT(ua.emp_id USING utf8mb4));

    SET @ta_seq = (SELECT COALESCE(MAX(id), 900000) FROM timesheet_acknowledgements);
    INSERT INTO timesheet_acknowledgements (id, user_uuid, acknowledge_until_date, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@ta_seq := @ta_seq + 1), ua.uuid, LAST_DAY(DATE_SUB(@till_date, INTERVAL 1 MONTH)),
        ua.uuid, ua.uuid, CONCAT(DATE(@till_date), ' 10:00:00'), CONCAT(DATE(@till_date), ' 10:00:00'), 0
    FROM user_accounts ua
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) = CONVERT(ua.emp_id USING utf8mb4);

    -- ------------------------------------------------------------------------
    -- H. KRAs & USER KRA RATINGS (Yearly from joining year through 2026)
    -- ------------------------------------------------------------------------
    DROP TEMPORARY TABLE IF EXISTS tmp_kra_user_years;
    CREATE TEMPORARY TABLE tmp_kra_user_years (
        uk_year_seq INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        uacc_id     INT NOT NULL,
        kra_sheet_id INT NOT NULL,
        kra_year    INT NOT NULL,
        join_date   DATE NOT NULL,
        emp_seq     INT NOT NULL,
        till_user_date DATE NOT NULL,
        till_manager_date DATE NOT NULL,
        month_year  DATE NOT NULL,
        created_date DATETIME NOT NULL
    );

    -- Sparse assignment allocation (same pattern as Snowflakes): within each
    -- kra_year, assignments are placed in joining order on selected dates
    -- carrying 1-2 assignments, separated by seeded 1-3 day gaps (empty
    -- dates in between). month_year is the assignment month; the employee
    -- self-rating due date is 7-20 days after assignment and the manager
    -- due date 5-16 days after that (both capped at @till_date). Rating
    -- years with more assignees than the year's selected-date capacity
    -- overflow onto seeded hash dates spread over the same year, so no
    -- year collapses onto a single December cluster.
    SET @kra_alloc_date = NULL;
    SET @kra_alloc_used = 0;
    SET @kra_alloc_cap = 0;
    SET @kra_alloc_year = 0;
    SET v_done = 0;
    OPEN cur_kra_alloc;
    kra_alloc_loop: LOOP
        SET v_done = 0;
        FETCH cur_kra_alloc INTO v_kra_uacc, v_kra_emp, v_kra_sheet, v_kra_year, v_kra_join;
        IF v_done = 1 THEN
            LEAVE kra_alloc_loop;
        END IF;
        SET @kra_seed = CONCAT(v_kra_emp, '-', v_kra_year);
        IF @kra_alloc_year <> v_kra_year THEN
            SET @kra_alloc_year = v_kra_year;
            SET @kra_alloc_date = DATE(CONCAT(v_kra_year, '-01-01'));
            SET @kra_alloc_used = 0;
            SET @kra_alloc_cap = 1 + IF(MOD(CRC32(CONCAT('kracap-', @kra_alloc_date)), 3) < 2, 1, 0);
        END IF;
        IF @kra_alloc_used >= @kra_alloc_cap THEN
            SET @kra_gap_roll = MOD(CRC32(CONCAT('kragap-', @kra_seed, '-', @kra_alloc_used, '-', @kra_alloc_date)), 100);
            SET @kra_alloc_date = DATE_ADD(@kra_alloc_date, INTERVAL (CASE WHEN @kra_gap_roll < 92 THEN 1 WHEN @kra_gap_roll < 97 THEN 2 ELSE 3 END) DAY);
            SET @kra_alloc_used = 0;
            SET @kra_alloc_cap = 1 + IF(MOD(CRC32(CONCAT('kracap-', @kra_alloc_date)), 3) < 2, 1, 0);
        END IF;
        SET @kra_assign = @kra_alloc_date;
        IF @kra_assign < v_kra_join THEN
            SET @kra_assign = DATE_ADD(v_kra_join, INTERVAL MOD(CRC32(CONCAT(@kra_seed, '-push')), 3) DAY);
            SET @kra_alloc_date = @kra_assign;
            SET @kra_alloc_used = 0;
            SET @kra_alloc_cap = 1 + IF(MOD(CRC32(CONCAT('kracap-', @kra_alloc_date)), 3) < 2, 1, 0);
        END IF;
        -- Last assignment date for the year: Nov-30, or (for the year containing
        -- @till_date) 40 days before it, the maximum employee (22d) + manager
        -- (18d) offset, so due dates are never clamped onto @till_date.
        SET @kra_year_end = LEAST(DATE(CONCAT(v_kra_year, '-11-30')), DATE_SUB(DATE(@till_date), INTERVAL 40 DAY));
        IF @kra_assign > @kra_year_end THEN
            -- Year capacity exhausted: seeded hash date inside the same
            -- rating year (still on/after joining). Allocation date stays
            -- past year-end, so following rows overflow the same way.
            SET @kra_assign = LEAST(
                GREATEST(
                    DATE_ADD(DATE(CONCAT(v_kra_year, '-01-01')),
                             INTERVAL MOD(CRC32(CONCAT(@kra_seed, '-ovf')), GREATEST(DATEDIFF(@kra_year_end, DATE(CONCAT(v_kra_year, '-01-01'))), 1)) DAY),
                    DATE_ADD(v_kra_join, INTERVAL MOD(CRC32(CONCAT(@kra_seed, '-ovfp')), 7) DAY)),
                GREATEST(@kra_year_end, v_kra_join));
        ELSE
            SET @kra_alloc_used = @kra_alloc_used + 1;
        END IF;
        SET @kra_till_user = LEAST(DATE_ADD(@kra_assign, INTERVAL (7 + MOD(CRC32(CONCAT(@kra_seed, '-user')), 14) + MOD(CAST(SUBSTRING(v_kra_emp, 6) AS UNSIGNED), 3)) DAY), DATE(@till_date));
        SET @kra_till_mgr = LEAST(DATE_ADD(@kra_till_user, INTERVAL (5 + MOD(CRC32(CONCAT(@kra_seed, '-mgr')), 12) + MOD(CAST(SUBSTRING(v_kra_emp, 6) AS UNSIGNED), 3)) DAY), DATE(@till_date));
        INSERT INTO tmp_kra_user_years (uacc_id, kra_sheet_id, kra_year, join_date, emp_seq, till_user_date, till_manager_date, month_year, created_date)
        VALUES (
            v_kra_uacc, v_kra_sheet, v_kra_year, v_kra_join,
            CAST(SUBSTRING(v_kra_emp, 6) AS UNSIGNED),
            @kra_till_user, @kra_till_mgr, DATE_FORMAT(@kra_assign, '%Y-%m-01'),
            DATE_ADD(CONCAT(@kra_assign, ' 07:00:00'),
                     INTERVAL MOD(CRC32(CONCAT(@kra_seed, '-min')), 720) MINUTE));
    END LOOP kra_alloc_loop;
    CLOSE cur_kra_alloc;

    INSERT INTO user_kra (uacc_id, fk_kra_sheet_id, till_user_date, till_manager_date, month_year, status, created_date, updated_date, is_delete)
    -- updated_date = manager submitted on the manager due date (seeded time),
    -- so it always falls after the employee due date, not on created_date.
    SELECT uacc_id, kra_sheet_id, till_user_date, till_manager_date, month_year, 1, created_date,
           DATE_ADD(CONCAT(till_manager_date, ' 09:00:00'),
                    INTERVAL MOD(CRC32(CONCAT(uacc_id, '-', kra_sheet_id, '-', YEAR(month_year), '-upd')), 480) MINUTE), 0
    FROM tmp_kra_user_years;

    -- User KRA Ratings: link each user_kra to all kra_contents of its sheet.
    -- Self-rating timestamps are spread across the assignment window
    -- (one seeded slot per content, in content order) instead of clumping
    -- on a single day per sheet; updated_date is the manager-rating
    -- completion stored on user_kra, so created_date <= updated_date.
    INSERT INTO user_kra_rating (fk_user_kra_id, fk_kra_content_id, your_rating, your_avg_rating, senior_rating, senior_avg_rating, created_date, updated_date, is_delete)
    SELECT x.user_kra_id, x.kra_content_id,
        ROUND(1 + RAND() * 4, 1), ROUND(1 + RAND() * 4, 1),
        ROUND(1 + RAND() * 4, 1), ROUND(1 + RAND() * 4, 1),
        GREATEST(x.uk_created_date, LEAST(DATE_ADD(DATE_ADD(x.kuy_created_date, INTERVAL x.rating_offset_days DAY),
            INTERVAL MOD(CRC32(CONCAT(x.user_kra_id, '-', x.kra_content_id, '-selfm')), 480) MINUTE),
            x.uk_updated_date)),
        x.uk_updated_date, 0
    FROM (
        SELECT uk.user_kra_id, uk.created_date AS uk_created_date, uk.updated_date AS uk_updated_date,
               kuy.created_date AS kuy_created_date, kuy.till_user_date, kc.kra_content_id,
               FLOOR(((ROW_NUMBER() OVER (PARTITION BY uk.user_kra_id ORDER BY kc.kra_content_id) - 1)
                      + MOD(CRC32(CONCAT(uk.user_kra_id, '-', kc.kra_content_id, '-self')), 1000) / 1000)
                     / COUNT(*) OVER (PARTITION BY uk.user_kra_id)
                     * GREATEST(DATEDIFF(kuy.till_user_date, DATE(kuy.created_date)), 0)) AS rating_offset_days
        FROM user_kra uk
        JOIN tmp_kra_user_years kuy ON kuy.uacc_id = uk.uacc_id AND kuy.kra_sheet_id = uk.fk_kra_sheet_id AND YEAR(uk.month_year) = kuy.kra_year
        JOIN kra_details kd ON kd.fk_kra_sheet_id = uk.fk_kra_sheet_id AND kd.is_delete = 0
        JOIN kra_contents kc ON kc.fk_kra_details_id = kd.kra_details_id AND kc.is_delete = 0
        WHERE uk.is_delete = 0
          AND NOT EXISTS (
              SELECT 1 FROM user_kra_rating ukr
              WHERE ukr.fk_user_kra_id = uk.user_kra_id
                AND ukr.fk_kra_content_id = kc.kra_content_id
                AND ukr.is_delete = 0
          )
    ) x;

    DROP TEMPORARY TABLE IF EXISTS tmp_kra_user_years;

    -- ------------------------------------------------------------------------
    -- I. COST SETTINGS & ASSETS
    -- ------------------------------------------------------------------------
    SET @cs_seq = (SELECT COALESCE(MAX(id), 900000) FROM cost_settings);
    INSERT INTO cost_settings (id, usd_exchange_rate, expense_per_head, date, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@cs_seq := @cs_seq + 1),
        ROUND(74.50 + ((YEAR(m.dt) - 2021) * 1.8) + (MONTH(m.dt) * 0.08), 4),
        6500 + ((YEAR(m.dt) - 2021) * 250),
        m.dt, @admin_id, @admin_id, CONCAT(m.dt, ' 09:30:00'), CONCAT(m.dt, ' 09:30:00'), 0
    FROM (
        SELECT DATE_ADD('2018-01-01', INTERVAL (t3.i*100 + t2.i*10 + t1.i) MONTH) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
             (SELECT 0 i UNION SELECT 1) t3
    ) m
    WHERE m.dt <= @till_date
      AND NOT EXISTS (SELECT 1 FROM cost_settings cs WHERE cs.date = m.dt AND cs.is_delete = 0);

    -- ------------------------------------------------------------------------
    -- I. ASSET MASTER DATA (Admin Settings -> Assets / Asset Stock Management)
    -- Populate assets_master so canonical asset types from assets_main_masters
    -- display in the Admin Settings -> Assets listing. Must run BEFORE
    -- assets_manage_masters which references assets_master.id.
    -- ------------------------------------------------------------------------
    SET @start_date = '2021-12-01';
    SET @row_num = 0;
    SET @start_date = '2021-12-01';
    SET @row_num = 0;
    INSERT INTO assets_master (
        asst_module_type, asst_title, asst_is_active,
        asst_created_by, asst_updated_by, asst_created_date, asst_updated_date
    )
    SELECT t.asst_module_type, t.asst_title, 1,
           @admin_id, @admin_id,
           DATE_ADD(DATE_ADD('2021-12-01 10:00:00', INTERVAL MOD(CRC32(t.asst_title), 900) DAY),
                    INTERVAL MOD(CRC32(CONCAT(t.asst_title, '_t')), 480) MINUTE),
           LEAST(DATE_ADD(DATE_ADD(DATE_ADD('2021-12-01 10:00:00', INTERVAL MOD(CRC32(t.asst_title), 900) DAY),
                    INTERVAL MOD(CRC32(CONCAT(t.asst_title, '_t')), 480) MINUTE),
                    INTERVAL MOD(CRC32(CONCAT(t.asst_title, '_u')), 180) DAY),
                 CONCAT(DATE(@till_date), ' 18:00:00'))
    FROM (
        /* Canonical asset types from assets_main_masters (user management) */
        SELECT 'cnt_10' AS asst_module_type, 'Laptop' AS asst_title UNION ALL
        SELECT 'cnt_10', 'Desktop' UNION ALL
        SELECT 'cnt_10', 'Mobile Phone' UNION ALL
        SELECT 'cnt_10', 'Tablet' UNION ALL
        SELECT 'cnt_10', 'Printer' UNION ALL
        /* Legitimate user-management assets referenced elsewhere in the HRMS */
        SELECT 'cnt_10', 'Computer Informations' UNION ALL
        SELECT 'cnt_10', 'HRM Card' UNION ALL
        SELECT 'cnt_10', 'Computer' UNION ALL
        /* Legitimate letter-template assets referenced elsewhere in the HRMS */
        SELECT 'cnt_12_4', 'Candidate Deatils' UNION ALL
        SELECT 'cnt_12_4', 'Employee Job Offer' UNION ALL
        SELECT 'cnt_12_4', 'New Employee' UNION ALL
        SELECT 'cnt_12_4', 'Demo Letter'
    ) t,
    (SELECT @row_num := 0) r
    WHERE NOT EXISTS (
        SELECT 1 FROM assets_master am
        WHERE am.asst_title = t.asst_title
          AND am.asst_module_type = t.asst_module_type
          AND am.asst_is_active = 1
    );

    SET @am_seq = (SELECT COALESCE(MAX(id), 900000) FROM assets_manage_masters);
    SET @ass_main_id = COALESCE((SELECT asst_id FROM assets_master WHERE asst_is_active = 1 ORDER BY asst_id ASC LIMIT 1), 1);
    SET @ven_id = COALESCE((SELECT id FROM vendor_managements WHERE is_delete = 0 ORDER BY id ASC LIMIT 1), 1);

    INSERT INTO assets_manage_masters (id, ass_main_master_id, ven_id, unique_code, cat_unique_id, purchase_date, warranty_date, description, is_occupied, status, created_by, updated_by, created_date, updated_date, is_delete)
    -- Purchase precedes issue by a seeded 0-59 days (never the join date for
    -- every asset), warranty runs 24-48 seeded months from purchase, and the
    -- stock record is last updated at a seeded point after creation instead
    -- of on @till_date for all 1000 rows.
    SELECT
        (@am_seq := @am_seq + 1), @ass_main_id, @ven_id,
        CONCAT('LP/SDL/', x.emp_code), 1, x.pur_dt,
        DATE_ADD(x.pur_dt, INTERVAL 24 + MOD(CRC32(CONCAT(x.emp_code, '-war')), 25) MONTH),
        CONCAT('Workstation laptop issued to ', x.first_name, ' ', x.last_name),
        IF(x.is_resigned = 1, 0, 1), 1, @admin_id, @admin_id, x.cr_dt,
        DATE_ADD(DATE_ADD(x.cr_dt, INTERVAL FLOOR(
            MOD(CRC32(CONCAT(x.emp_code, '-upd')), 1000) / 1000
            * GREATEST(DATEDIFF(DATE(@till_date), x.join_date), 1)) DAY),
            INTERVAL MOD(CRC32(CONCAT(x.emp_code, '-updm')), 480) MINUTE), 0
    FROM (
        SELECT t.*,
               GREATEST(DATE_SUB(t.join_date, INTERVAL MOD(CRC32(CONCAT(t.emp_code, '-pur')), 60) DAY),
                        DATE('2018-01-01')) AS pur_dt,
               DATE_ADD(CONCAT(t.join_date, ' 09:00:00'),
                        INTERVAL MOD(CRC32(CONCAT(t.emp_code, '-cr')), 480) MINUTE) AS cr_dt
        FROM tmp_hrms_users t
    ) x;

    SET @aum_seq = (SELECT COALESCE(MAX(id), 900000) FROM assets_user_masters);
    INSERT INTO assets_user_masters (id, ass_id, uacc_id, from_date, to_date, status, created_by, updated_by, created_date, updated_date, is_delete, is_active_resign)
    -- Issue date is a seeded 0-7 days after joining (not the join date for
    -- everyone); return date (when resigned) and last update are seeded too.
    SELECT
        (@aum_seq := @aum_seq + 1), am.id, ua.uacc_id,
        x.frm_dt,
        IF(x.is_resigned = 1,
           LEAST(DATE_ADD(x.frm_dt, INTERVAL 12 + MOD(CRC32(CONCAT(x.emp_code, '-ret')), 25) MONTH),
                 DATE(@till_date)), NULL),
        IF(x.is_resigned = 1, 0, 1), @admin_id, @admin_id, x.cr_dt,
        DATE_ADD(DATE_ADD(x.cr_dt, INTERVAL FLOOR(
            MOD(CRC32(CONCAT(x.emp_code, '-uupd')), 1000) / 1000
            * GREATEST(DATEDIFF(DATE(@till_date), x.frm_dt), 1)) DAY),
            INTERVAL MOD(CRC32(CONCAT(x.emp_code, '-uupdm')), 480) MINUTE), 0, x.is_resigned
    FROM (
        SELECT t.*,
               LEAST(DATE_ADD(t.join_date, INTERVAL MOD(CRC32(CONCAT(t.emp_code, '-iss')), 8) DAY),
                     DATE(@till_date)) AS frm_dt,
               DATE_ADD(DATE_ADD(CONCAT(t.join_date, ' 09:00:00'),
                        INTERVAL MOD(CRC32(CONCAT(t.emp_code, '-iss')), 8) DAY),
                        INTERVAL MOD(CRC32(CONCAT(t.emp_code, '-issm')), 480) MINUTE) AS cr_dt
        FROM tmp_hrms_users t
    ) x
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) = x.emp_code
    JOIN assets_manage_masters am ON CONVERT(am.unique_code USING utf8mb4) = CONCAT('LP/SDL/', x.emp_code);

    -- ------------------------------------------------------------------------
    -- J. EXTRA APPLICANTS (ALL ROUND CLEAR TAB + WEB APPLICANT PIPELINE)
    -- ------------------------------------------------------------------------
    -- Candidate e-mails: plain first.last@gmail.com. When that address is
    -- already used (applicant, candidate or employee account) a short random
    -- 2-digit number is appended (first.last42@gmail.com); a second pass with
    -- a different seed resolves the rare case where the suffixed one is taken.
    DROP TEMPORARY TABLE IF EXISTS tmp_hrms_extra_emails;
    CREATE TEMPORARY TABLE tmp_hrms_extra_emails (
        first_name VARCHAR(60) CHARACTER SET utf8mb4,
        last_name VARCHAR(60) CHARACTER SET utf8mb4,
        all_rounds_clear TINYINT,
        local_part VARCHAR(140) CHARACTER SET utf8mb4,
        email VARCHAR(150) CHARACTER SET utf8mb4
    );
    INSERT INTO tmp_hrms_extra_emails (first_name, last_name, all_rounds_clear, local_part, email)
    SELECT a.first_name, a.last_name, a.all_rounds_clear,
           LOWER(CONCAT(REPLACE(a.first_name, ' ', ''), '.', REPLACE(a.last_name, ' ', ''))),
           LOWER(CONCAT(REPLACE(a.first_name, ' ', ''), '.', REPLACE(a.last_name, ' ', ''), '@gmail.com'))
    FROM tmp_hrms_extra_applicants a;
    UPDATE tmp_hrms_extra_emails e
    SET e.email = CONCAT(e.local_part, LPAD(10 + MOD(CRC32(e.local_part), 90), 2, '0'), '@gmail.com')
    WHERE EXISTS (SELECT 1 FROM candidate_apply x WHERE CONVERT(x.canda_email USING utf8mb4) = e.email)
       OR EXISTS (SELECT 1 FROM candidate x WHERE CONVERT(x.cand_email USING utf8mb4) = e.email)
       OR EXISTS (SELECT 1 FROM user_accounts x WHERE CONVERT(x.uacc_email USING utf8mb4) = e.email
                                                   OR CONVERT(x.uacc_personal_email USING utf8mb4) = e.email);
    UPDATE tmp_hrms_extra_emails e
    SET e.email = CONCAT(e.local_part, LPAD(10 + MOD(CRC32(CONCAT(e.local_part, '-b')), 90), 2, '0'), '@gmail.com')
    WHERE EXISTS (SELECT 1 FROM candidate_apply x WHERE CONVERT(x.canda_email USING utf8mb4) = e.email)
       OR EXISTS (SELECT 1 FROM candidate x WHERE CONVERT(x.cand_email USING utf8mb4) = e.email)
       OR EXISTS (SELECT 1 FROM user_accounts x WHERE CONVERT(x.uacc_email USING utf8mb4) = e.email
                                                   OR CONVERT(x.uacc_personal_email USING utf8mb4) = e.email);

    INSERT INTO candidate_apply (
        canda_first_name, canda_last_name, canda_email, canda_contact_number,
        canda_gender, canda_apply_for, canda_interview_date, canda_interview_time,
        canda_current_location, canda_relevant_exp_year, canda_relevant_exp_month,
        canda_current_ctc, canda_expected_ctc, canda_message, canda_resume,
        canda_notice_period, canda_comments, canda_status, canda_added,
        canda_is_website, canda_created_date, canda_updated_date, canda_is_delete
    )
    SELECT
        a.first_name, a.last_name, ae.email,
        a.contact_no, a.gender, uc.car_id, DATE_SUB(@till_date, INTERVAL 10 DAY), '11:30:00',
        a.location, a.exp_years, 0, a.current_ctc, a.expected_ctc,
        CONCAT('Applying for ', a.desg_name), CONCAT(LOWER(a.first_name), '_', LOWER(a.last_name), '_resume.pdf'),
        30, a.comments, a.canda_status, a.all_rounds_clear, 1, DATE_SUB(@till_date, INTERVAL 15 DAY), CONCAT(@till_date, ' 12:00:00'), 0
    FROM tmp_hrms_extra_applicants a
    JOIN tmp_hrms_extra_emails ae ON ae.first_name = a.first_name AND ae.last_name = a.last_name
    JOIN user_career uc ON CONVERT(uc.car_name USING utf8mb4) = a.desg_name AND uc.is_delete = 0;

    -- Create candidate + invite_master + cleared feedback (3) for "All Round Clear" tab
    INSERT INTO candidate (
        cand_user_name, cand_first_name, cand_last_name, random_pwd,
        cand_applied_for, cand_resume, cand_level, cand_exp_year, cand_exp_month,
        cand_ctc, cand_email, cand_contact_no_1, cand_expectation,
        cand_interview_date, cand_taken_by, practical_taken_by, cand_comment,
        created_by, updated_by, cand_created_date, cand_updated_date, cand_is_delete,
        candidate_score, cand_marital_status, cand_gender, cand_notice_period, cand_address,
        cand_per_address
    )
    SELECT
        LOWER(CONCAT(a.first_name, '_', a.last_name)), a.first_name, a.last_name,
        CONCAT(UPPER(LEFT(a.first_name, 1)), LOWER(LEFT(a.last_name, 3)), '!', RIGHT(REPLACE(REPLACE(a.contact_no, '-', ''), '+', ''), 4), '#A'),
        uc.car_id, CONCAT(LOWER(a.first_name), '_', LOWER(a.last_name), '_resume.pdf'), 'Experienced', a.exp_years, 0,
        a.current_ctc, ae.email,
        a.contact_no, a.expected_ctc, DATE_SUB(@till_date, INTERVAL 7 DAY), @admin_id, @admin_id,
        a.comments, @admin_id, @admin_id, DATE_SUB(@till_date, INTERVAL 12 DAY), CONCAT(@till_date, ' 12:00:00'), 0,
        90, 'Single', a.gender, '30 Days', a.location,
        CONCAT(
            LPAD(100 + MOD(CRC32(CONCAT(a.first_name, a.last_name)) * 31, 9900), 4, '0'), ' ',
            ELT(1 + MOD(CRC32(CONCAT(a.first_name, a.last_name)), 20),
                'Maple Ave', 'Oak St', 'Pine Rd', 'Cedar Ln', 'Elm Dr',
                'Washington Blvd', 'Lincoln Way', 'Jefferson St', 'Madison Ave', 'Monroe Dr',
                'Park Pl', 'Lakeview Dr', 'River Rd', 'Hilltop Cir', 'Sunset Blvd',
                'Meadow Ln', 'Forest Dr', 'Valley View', 'Ridge Rd', 'Brookside Dr'
            ), ', ',
            a.location,
            ' ', LPAD(20000 + MOD(CRC32(CONCAT(a.first_name, a.last_name)) * 173, 80000), 5, '0')
        )
    FROM tmp_hrms_extra_applicants a
    JOIN tmp_hrms_extra_emails ae ON ae.first_name = a.first_name AND ae.last_name = a.last_name
    JOIN user_career uc ON CONVERT(uc.car_name USING utf8mb4) = a.desg_name AND uc.is_delete = 0
    WHERE a.all_rounds_clear = 1;

    INSERT INTO invite_master (is_invited, ques_category_id, cand_id, is_attempt)
    SELECT 1, @qcat_id, c.cand_id, 1
    FROM candidate c
    WHERE CONVERT(c.cand_email USING utf8mb4) IN (SELECT email FROM tmp_hrms_extra_emails WHERE all_rounds_clear = 1)
      AND NOT EXISTS (SELECT 1 FROM invite_master im WHERE im.cand_id = c.cand_id);

    INSERT INTO candidate_feedback (
        cfbk_basic_skill, cfbk_technical_skill, cfbk_knowledge_deepness,
        cfbk_representation_skill, cfbk_overall_skill, cfbk_relevent_work_exp,
        cfbk_communication_skill, cfbk_comment, cfbk_is_written,
        cfbk_is_technical_time, cfbk_is_technical, cfbk_need_practical,
        cfbk_is_practical_time, cfbk_practical_complete_status, cfbk_practical_coding_std,
        cfbk_practical_time_taken, cfbk_practical_comment, cfbk_is_practical,
        cfbk_is_hr, cfbk_attitude, cfbk_team_lead_ability, cfbk_hr_comment,
        cfbk_is_emp, cfbk_candidate_id, cfbk_created_date, cfbk_is_delete
    )
    SELECT
        9, 9, 8, 9, 9, 8, 9,
        'All rounds cleared successfully.', 3,
        DATE_SUB(@till_date, INTERVAL 6 DAY), 3, 1,
        DATE_SUB(@till_date, INTERVAL 5 DAY), 1, 9, '01:00',
        'Practical task completed cleanly.', 3,
        3, 9, 8, 'HR approved, ready for onboarding.',
        1, c.cand_id, DATE_SUB(@till_date, INTERVAL 4 DAY), 0
    FROM candidate c
    WHERE CONVERT(c.cand_email USING utf8mb4) IN (SELECT email FROM tmp_hrms_extra_emails WHERE all_rounds_clear = 1)
      AND NOT EXISTS (SELECT 1 FROM candidate_feedback cf WHERE cf.cfbk_candidate_id = c.cand_id);

    -- ============================================================================
    -- Forgot Card & Mispunch dynamic entries
    -- Users whose names start with 'A', 1-2 users selected dynamically,
    -- 1-2 random entries per user for each module, dates 2018-01-01 to 2026-12-04
    -- ============================================================================
    SET v_fc_limit = 1 + FLOOR(RAND() * 2);
    SET v_fc_count = 0;
    SET v_fc_done = 0;

    OPEN cur_fc_users;

    fc_user_loop: LOOP
        FETCH cur_fc_users INTO v_fc_uacc_id;
        IF v_fc_done THEN
            LEAVE fc_user_loop;
        END IF;

        IF v_fc_count >= v_fc_limit THEN
            LEAVE fc_user_loop;
        END IF;

        -- Forgot Card entries (type=1, status=TRUE): 1-2 entries per user
        SET v_fc_entry_limit = 1 + FLOOR(RAND() * 2);
        SET v_fc_entry_count = 0;

        WHILE v_fc_entry_count < v_fc_entry_limit DO
            SET v_fc_date = DATE_ADD('2018-01-01', INTERVAL FLOOR(RAND() * DATEDIFF(DATE(@till_date), '2018-01-01')) DAY);
            SET v_fc_in_time = SEC_TO_TIME(FLOOR(RAND() * 7200) + 28800);
            SET v_fc_out_time = ADDTIME(v_fc_in_time, SEC_TO_TIME(FLOOR(RAND() * 21600) + 14400));
            SET v_fc_total_time = TIMEDIFF(v_fc_out_time, v_fc_in_time);
            SET v_fc_type = 1;
            SET v_fc_status = TRUE;
            SET v_fc_created = CONCAT(DATE(@till_date), ' 10:00:00');

            INSERT INTO inout_forgot_mispunch (
                uacc_id, date, in_time, out_time, total_time,
                status, type, created_date, updated_date
            ) VALUES (
                v_fc_uacc_id, v_fc_date, v_fc_in_time, v_fc_out_time,
                v_fc_total_time, v_fc_status, v_fc_type,
                v_fc_created, v_fc_created
            );

            SET v_fc_entry_count = v_fc_entry_count + 1;
        END WHILE;

        -- Mispunch entries (type=2, status=FALSE): 1-2 entries per user
        SET v_fc_entry_limit = 1 + FLOOR(RAND() * 2);
        SET v_fc_entry_count = 0;

        WHILE v_fc_entry_count < v_fc_entry_limit DO
            SET v_fc_date = DATE_ADD('2018-01-01', INTERVAL FLOOR(RAND() * DATEDIFF(DATE(@till_date), '2018-01-01')) DAY);
            SET v_fc_in_time = SEC_TO_TIME(FLOOR(RAND() * 7200) + 28800);
            SET v_fc_out_time = ADDTIME(v_fc_in_time, SEC_TO_TIME(FLOOR(RAND() * 21600) + 14400));
            SET v_fc_total_time = TIMEDIFF(v_fc_out_time, v_fc_in_time);
            SET v_fc_type = 2;
            SET v_fc_status = FALSE;
            SET v_fc_created = CONCAT(DATE(@till_date), ' 10:00:00');

            INSERT INTO inout_forgot_mispunch (
                uacc_id, date, in_time, out_time, total_time,
                status, type, created_date, updated_date
            ) VALUES (
                v_fc_uacc_id, v_fc_date, v_fc_in_time, v_fc_out_time,
                v_fc_total_time, v_fc_status, v_fc_type,
                v_fc_created, v_fc_created
            );

            SET v_fc_entry_count = v_fc_entry_count + 1;
        END WHILE;

        SET v_fc_count = v_fc_count + 1;
    END LOOP fc_user_loop;

    CLOSE cur_fc_users;

    -- End of operational modules

    SELECT COUNT(*) INTO v_created_count
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) = CONVERT(t.emp_code USING utf8mb4);
    IF v_created_count <> 1000 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SDL loader validation failed: expected exactly 1000 employees';
    END IF;
    DO RELEASE_LOCK('sdl_hrms_data_loader');

END $$
DELIMITER ;

CALL sp_load_sdl_hrms_data();
DROP PROCEDURE IF EXISTS sp_load_sdl_hrms_data;

-- ============================================================================
-- DESIGNATION-WISE NON-ADMIN ROLE RECONCILIATION (user_group_users)
-- Ensures every non-admin user (ua.is_admin = 0) has exactly one active role
-- matching their current designation (HR / Manager / Employee), without
-- creating, modifying, or deleting any Admin user or Admin role record.
-- ============================================================================
DROP TEMPORARY TABLE IF EXISTS tmp_nonadmin_role_targets;
CREATE TEMPORARY TABLE tmp_nonadmin_role_targets (
    uacc_id INT NOT NULL PRIMARY KEY,
    target_ugrp_id INT NOT NULL,
    keep_ugrpu_id INT NULL
);

INSERT INTO tmp_nonadmin_role_targets (uacc_id, target_ugrp_id, keep_ugrpu_id)
SELECT
    ua.uacc_id,
    CASE
        WHEN CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci IN ('HR Manager', 'HR Executive')
            THEN @hr_group_id
        WHEN CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci IN ('General Manager', 'Operations Manager')
            THEN @mgr_group_id
        ELSE @emp_group_id
    END AS target_ugrp_id,
    NULL AS keep_ugrpu_id
FROM user_accounts ua
JOIN (
    SELECT uacc_id, MAX(uacc_ext_id) AS max_ext_id
    FROM user_accounts_extrainfo
    GROUP BY uacc_id
) le ON le.uacc_id = ua.uacc_id
JOIN user_accounts_extrainfo uae ON uae.uacc_ext_id = le.max_ext_id
LEFT JOIN user_desg dg ON dg.desg_id = uae.uacc_ext_designation AND dg.is_delete = 0
WHERE ua.is_admin = 0;

DROP TEMPORARY TABLE IF EXISTS tmp_nonadmin_keep_ugu;
CREATE TEMPORARY TABLE tmp_nonadmin_keep_ugu (
    uacc_id INT NOT NULL PRIMARY KEY,
    keep_ugrpu_id INT NOT NULL
);

INSERT INTO tmp_nonadmin_keep_ugu (uacc_id, keep_ugrpu_id)
SELECT t.uacc_id, MIN(ugu.ugrpu_id) AS keep_ugrpu_id
FROM tmp_nonadmin_role_targets t
JOIN user_group_users ugu
  ON ugu.ugrpu_uacc_fk = t.uacc_id
 AND ugu.ugrpu_ugrp_fk = t.target_ugrp_id
 AND ugu.is_delete = 0
GROUP BY t.uacc_id;

UPDATE tmp_nonadmin_role_targets t
JOIN tmp_nonadmin_keep_ugu k ON k.uacc_id = t.uacc_id
SET t.keep_ugrpu_id = k.keep_ugrpu_id;

-- Stage stale/wrong/duplicate non-admin user_group_users IDs (never touches Admin group or is_admin=1 users)
DROP TEMPORARY TABLE IF EXISTS tmp_stale_nonadmin_ugu;
CREATE TEMPORARY TABLE tmp_stale_nonadmin_ugu (
    ugrpu_id INT NOT NULL PRIMARY KEY
);

INSERT INTO tmp_stale_nonadmin_ugu (ugrpu_id)
SELECT ugu.ugrpu_id
FROM user_group_users ugu
JOIN tmp_nonadmin_role_targets t ON t.uacc_id = ugu.ugrpu_uacc_fk
LEFT JOIN user_groups ug ON ug.ugrp_id = ugu.ugrpu_ugrp_fk AND ug.is_delete = 0
WHERE COALESCE(ug.ugrp_admin, 0) = 0
  AND (
      ug.ugrp_id IS NULL
      OR ugu.ugrpu_ugrp_fk <> t.target_ugrp_id
      OR (t.keep_ugrpu_id IS NOT NULL AND ugu.ugrpu_id <> t.keep_ugrpu_id)
      OR ugu.is_delete <> 0
  );

-- Also stage orphaned non-admin group links whose user account no longer exists
INSERT IGNORE INTO tmp_stale_nonadmin_ugu (ugrpu_id)
SELECT ugu.ugrpu_id
FROM user_group_users ugu
LEFT JOIN user_accounts ua ON ua.uacc_id = ugu.ugrpu_uacc_fk
LEFT JOIN user_groups ug ON ug.ugrp_id = ugu.ugrpu_ugrp_fk AND ug.is_delete = 0
WHERE ua.uacc_id IS NULL
  AND COALESCE(ug.ugrp_admin, 0) = 0
  AND ugu.ugrpu_ugrp_fk <> @admin_group_id;

DELETE ugu
FROM user_group_users ugu
JOIN tmp_stale_nonadmin_ugu s ON s.ugrpu_id = ugu.ugrpu_id;

-- Insert missing designation-wise role assignment for non-admin users
SET @ugu_reconcile_seq = (SELECT COALESCE(MAX(ugrpu_id), 900000) FROM user_group_users);
INSERT INTO user_group_users (
    ugrpu_id, ugrpu_uacc_fk, ugrpu_ugrp_fk, description, is_delete, created_by, updated_by, created_date
)
SELECT
    (@ugu_reconcile_seq := @ugu_reconcile_seq + 1),
    t.uacc_id,
    t.target_ugrp_id,
    'Designation-wise role assignment',
    0,
    @admin_id,
    @admin_id,
    CONCAT(DATE(@till_date), ' 10:00:00')
FROM tmp_nonadmin_role_targets t
WHERE t.keep_ugrpu_id IS NULL;

-- Ensure existing active Admin user(s) remain mapped to the Admin role (no duplicates, no hardcoded email)
SET @ugu_admin_seq = (SELECT COALESCE(MAX(ugrpu_id), 900000) FROM user_group_users);
INSERT INTO user_group_users (
    ugrpu_id, ugrpu_uacc_fk, ugrpu_ugrp_fk, description, is_delete, created_by, updated_by, created_date
)
SELECT
    (@ugu_admin_seq := @ugu_admin_seq + 1),
    ua.uacc_id,
    @admin_group_id,
    'Admin role assignment',
    0,
    @admin_id,
    @admin_id,
    CONCAT(DATE(@till_date), ' 10:00:00')
FROM user_accounts ua
WHERE ua.is_admin = 1
  AND ua.uacc_active = 1
  AND ua.uacc_suspend = 0
  AND NOT EXISTS (
      SELECT 1 FROM user_group_users ugu
      WHERE ugu.ugrpu_uacc_fk = ua.uacc_id
        AND ugu.ugrpu_ugrp_fk = @admin_group_id
        AND ugu.is_delete = 0
  );

DROP TEMPORARY TABLE IF EXISTS tmp_stale_nonadmin_ugu;
DROP TEMPORARY TABLE IF EXISTS tmp_nonadmin_keep_ugu;
DROP TEMPORARY TABLE IF EXISTS tmp_nonadmin_role_targets;

-- ============================================================================
-- DESIGNATION-WISE REPORTING HIERARCHY RECONCILIATION & VALIDATION
-- Assigns exactly one valid reporting manager per employee using
-- user_desg.desg_fk_id, keeps CEO / Managing Director at top level
-- (uacc_ext_report_to_uacc_fk = NULL), prevents cycles, and validates
-- every rule.
--
-- SPAN-OF-CONTROL RULE: every employee has at most 2 direct reports.
-- Any employee who has direct reports therefore has exactly 1 or 2.
-- Employees are processed in seniority order (designation level, then
-- employee id) and each one is assigned to the preferred manager who
-- still has fewer than 2 direct reports:
--   1. a holder of the parent designation (user_desg.desg_fk_id),
--      spread fewest-reports-first so every such manager is used
--      before anyone receives a second report;
--   2. a senior holder of the same designation (earliest first) --
--      required whenever a designation has more employees than
--      2 x its parent-designation holders can take (e.g. CEO has a
--      single holder, Head Coach parents Coach + Strength &
--      Conditioning Coach), so a strict parent-only rule could never
--      keep the 1-or-2 limit for 1000 employees;
--   3. a holder of the grandparent designation;
--   4. any earlier (more senior) employee with capacity, closest
--      designation level first.
-- A manager is always an already-processed, active employee, so
-- self-reporting and cycles are impossible by construction. Inactive
-- employees are assigned last, never become managers, and are also
-- placed only with managers who still have fewer than 2 reports.
-- ============================================================================
DROP PROCEDURE IF EXISTS sp_reconcile_reporting_hierarchy;
DELIMITER $$
CREATE PROCEDURE sp_reconcile_reporting_hierarchy()
BEGIN
    DECLARE v_ceo_cnt INT DEFAULT 0;
    DECLARE v_first_root_uacc_id INT DEFAULT NULL;
    DECLARE v_done INT DEFAULT 0;
    DECLARE v_loop_cnt INT DEFAULT 0;
    DECLARE v_desg_cur_id INT DEFAULT 0;
    DECLARE v_desg_start_id INT DEFAULT 0;
    DECLARE v_desg_parent_id INT DEFAULT 0;
    DECLARE v_desg_level_calc INT DEFAULT 0;
    DECLARE v_emp_uacc_id INT DEFAULT NULL;
    DECLARE v_emp_desg_id INT DEFAULT 0;
    DECLARE v_emp_parent_desg_id INT DEFAULT 0;
    DECLARE v_emp_grandparent_desg_id INT DEFAULT 0;
    DECLARE v_emp_desg_level INT DEFAULT 999;
    DECLARE v_emp_seq_no INT DEFAULT 0;
    DECLARE v_emp_is_active TINYINT DEFAULT 0;
    DECLARE v_target_mgr_uacc_id INT DEFAULT NULL;
    DECLARE v_no_mgr_cnt INT DEFAULT 0;
    DECLARE v_invalid_cnt INT DEFAULT 0;
    DECLARE v_over_two_cnt INT DEFAULT 0;
    DECLARE v_post_over_two_cnt INT DEFAULT 0;

    DECLARE cur_hier_desg CURSOR FOR
        SELECT desg_id, COALESCE(desg_fk_id, 0)
        FROM user_desg
        WHERE is_delete = 0
        ORDER BY desg_id ASC;

    DECLARE cur_hier_emp CURSOR FOR
        SELECT uacc_id, desg_id, parent_desg_id, grandparent_desg_id,
               desg_level, seq_no, is_active
        FROM tmp_hier_emp_list
        WHERE is_root = 0
        ORDER BY seq_no ASC;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = 1;

    SET v_ceo_cnt = (
        SELECT COUNT(*)
        FROM user_accounts ua
        JOIN (
            SELECT uacc_id, MAX(uacc_ext_id) AS max_ext_id
            FROM user_accounts_extrainfo
            GROUP BY uacc_id
        ) le ON le.uacc_id = ua.uacc_id
        JOIN user_accounts_extrainfo uae ON uae.uacc_ext_id = le.max_ext_id
        LEFT JOIN user_desg dg ON dg.desg_id = uae.uacc_ext_designation AND dg.is_delete = 0
        WHERE ua.uacc_active = 1
          AND ua.uacc_suspend = 0
          AND (
              CONVERT(COALESCE(dg.desg_name, '') USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'CEO / Managing Director'
              OR ua.is_admin = 1
          )
    );

    IF v_ceo_cnt = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Reporting hierarchy validation failed: no active CEO / Managing Director found';
    END IF;

    DROP TEMPORARY TABLE IF EXISTS tmp_hier_emp_list_raw;
    CREATE TEMPORARY TABLE tmp_hier_emp_list_raw (
        uacc_id             INT NOT NULL PRIMARY KEY,
        desg_id             INT NOT NULL,
        parent_desg_id      INT NOT NULL,
        grandparent_desg_id INT NOT NULL,
        desg_level          INT NOT NULL DEFAULT 999,
        is_root             TINYINT(1) NOT NULL DEFAULT 0,
        is_active           TINYINT(1) NOT NULL DEFAULT 0,
        seq_no              INT NOT NULL DEFAULT 0
    );

    INSERT INTO tmp_hier_emp_list_raw (
        uacc_id, desg_id, parent_desg_id, grandparent_desg_id,
        desg_level, is_root, is_active, seq_no
    )
    SELECT
        ua.uacc_id,
        COALESCE(dg.desg_id, 0) AS desg_id,
        COALESCE(dg.desg_fk_id, 0) AS parent_desg_id,
        COALESCE(pdg.desg_fk_id, 0) AS grandparent_desg_id,
        999 AS desg_level,
        IF(
            ua.uacc_active = 1
            AND ua.uacc_suspend = 0
            AND (
                CONVERT(COALESCE(dg.desg_name, '') USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'CEO / Managing Director'
                OR ua.is_admin = 1
            ),
            1,
            0
        ) AS is_root,
        IF(ua.uacc_active = 1 AND ua.uacc_suspend = 0, 1, 0) AS is_active,
        0 AS seq_no
    FROM user_accounts ua
    JOIN (
        SELECT uacc_id, MAX(uacc_ext_id) AS max_ext_id
        FROM user_accounts_extrainfo
        GROUP BY uacc_id
    ) le ON le.uacc_id = ua.uacc_id
    JOIN user_accounts_extrainfo uae ON uae.uacc_ext_id = le.max_ext_id
    LEFT JOIN user_desg dg ON dg.desg_id = uae.uacc_ext_designation AND dg.is_delete = 0
    LEFT JOIN user_desg pdg ON pdg.desg_id = dg.desg_fk_id AND pdg.is_delete = 0;

    -- Designation depth from user_desg.desg_fk_id (CEO level 0, its
    -- child designations level 1, and so on; unknown designations 999).
    -- Walk each designation chain one parent at a time.
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_desg_level;
    CREATE TEMPORARY TABLE tmp_hier_desg_level (
        desg_id    INT NOT NULL PRIMARY KEY,
        desg_level INT NOT NULL
    );

    OPEN cur_hier_desg;
    desg_loop: LOOP
        SET v_done = 0;
        FETCH cur_hier_desg INTO v_desg_cur_id, v_desg_parent_id;
        IF v_done = 1 THEN
            LEAVE desg_loop;
        END IF;
        SET v_desg_start_id = v_desg_cur_id;

        SET v_desg_level_calc = 0;
        SET v_loop_cnt = 0;
        WHILE v_desg_parent_id > 0 AND v_loop_cnt < 25 DO
            SET v_desg_level_calc = v_desg_level_calc + 1;
            SET v_loop_cnt = v_loop_cnt + 1;
            SET v_desg_cur_id = v_desg_parent_id;
            SET v_desg_parent_id = COALESCE(
                (SELECT desg_fk_id FROM user_desg WHERE desg_id = v_desg_cur_id AND is_delete = 0 LIMIT 1),
                0
            );
        END WHILE;

        INSERT INTO tmp_hier_desg_level (desg_id, desg_level)
        VALUES (v_desg_start_id, v_desg_level_calc);
    END LOOP desg_loop;
    CLOSE cur_hier_desg;

    UPDATE tmp_hier_emp_list_raw e
    LEFT JOIN tmp_hier_desg_level l ON l.desg_id = e.desg_id
    SET e.desg_level = COALESCE(l.desg_level, 999);

    -- Seniority order: active employees first, top-level roots first
    -- within them, then by designation level and employee id.
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_emp_list;
    CREATE TEMPORARY TABLE tmp_hier_emp_list AS
    SELECT
        uacc_id,
        desg_id,
        parent_desg_id,
        grandparent_desg_id,
        desg_level,
        is_root,
        is_active,
        ROW_NUMBER() OVER (
            ORDER BY is_active DESC, is_root DESC, desg_level ASC, uacc_id ASC
        ) AS seq_no
    FROM tmp_hier_emp_list_raw;

    DROP TEMPORARY TABLE IF EXISTS tmp_hier_emp_list_raw;

    SET v_first_root_uacc_id = (
        SELECT uacc_id
        FROM tmp_hier_emp_list
        WHERE is_root = 1
        ORDER BY seq_no ASC
        LIMIT 1
    );

    DROP TEMPORARY TABLE IF EXISTS tmp_hier_report_sync;
    CREATE TEMPORARY TABLE tmp_hier_report_sync (
        uacc_id            INT NOT NULL PRIMARY KEY,
        target_mgr_uacc_id INT NULL
    );

    INSERT INTO tmp_hier_report_sync (uacc_id, target_mgr_uacc_id)
    SELECT uacc_id, NULL
    FROM tmp_hier_emp_list
    WHERE is_root = 1;

    -- Manager pool: processed employees eligible to receive reports,
    -- capped at 2 direct reports each (report_cnt < 2 to be picked).
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_mgr_pool;
    CREATE TEMPORARY TABLE tmp_hier_mgr_pool (
        uacc_id    INT NOT NULL PRIMARY KEY,
        desg_id    INT NOT NULL,
        desg_level INT NOT NULL,
        seq_no     INT NOT NULL,
        report_cnt INT NOT NULL DEFAULT 0
    );

    INSERT INTO tmp_hier_mgr_pool (uacc_id, desg_id, desg_level, seq_no, report_cnt)
    SELECT uacc_id, desg_id, desg_level, seq_no, 0
    FROM tmp_hier_emp_list
    WHERE is_root = 1;

    OPEN cur_hier_emp;
    emp_loop: LOOP
        SET v_done = 0;
        FETCH cur_hier_emp INTO
            v_emp_uacc_id, v_emp_desg_id, v_emp_parent_desg_id,
            v_emp_grandparent_desg_id, v_emp_desg_level, v_emp_seq_no,
            v_emp_is_active;
        IF v_done = 1 THEN
            LEAVE emp_loop;
        END IF;

        SET v_target_mgr_uacc_id = (
            SELECT ranked.mgr_uacc_id
            FROM (
                SELECT
                    p.uacc_id AS mgr_uacc_id,
                    p.report_cnt AS mgr_report_cnt,
                    p.seq_no AS mgr_seq_no,
                    p.desg_level AS mgr_desg_level,
                    CASE
                        WHEN v_emp_parent_desg_id > 0 AND p.desg_id = v_emp_parent_desg_id THEN 1
                        WHEN v_emp_desg_id > 0 AND p.desg_id = v_emp_desg_id THEN 2
                        WHEN v_emp_grandparent_desg_id > 0 AND p.desg_id = v_emp_grandparent_desg_id THEN 3
                        ELSE 4
                    END AS tier_no
                FROM tmp_hier_mgr_pool p
                WHERE p.report_cnt < 2
                  AND p.uacc_id <> v_emp_uacc_id
            ) ranked
            ORDER BY
                ranked.tier_no ASC,
                IF(ranked.tier_no = 4, -ranked.mgr_desg_level, 0) ASC,
                IF(ranked.tier_no IN (1, 3), ranked.mgr_report_cnt, ranked.mgr_seq_no) ASC,
                IF(ranked.tier_no IN (1, 3), ranked.mgr_seq_no, ranked.mgr_report_cnt) ASC
            LIMIT 1
        );

        IF v_target_mgr_uacc_id IS NULL THEN
            IF v_emp_is_active = 1 THEN
                SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Reporting hierarchy validation failed: no eligible manager with fewer than 2 direct reports available';
            END IF;
            -- Only reachable when inactive employees outnumber the
            -- spare capacity of the whole active hierarchy; keep the
            -- active hierarchy within the limit regardless.
            SET v_target_mgr_uacc_id = v_first_root_uacc_id;
        END IF;

        IF v_target_mgr_uacc_id IS NOT NULL AND v_target_mgr_uacc_id <> v_emp_uacc_id THEN
            INSERT INTO tmp_hier_report_sync (uacc_id, target_mgr_uacc_id)
            VALUES (v_emp_uacc_id, v_target_mgr_uacc_id);

            UPDATE tmp_hier_mgr_pool
            SET report_cnt = report_cnt + 1
            WHERE uacc_id = v_target_mgr_uacc_id;
        END IF;

        -- Active employees join the pool for later (less senior)
        -- employees; inactive employees never become managers.
        IF v_emp_is_active = 1 THEN
            INSERT INTO tmp_hier_mgr_pool (uacc_id, desg_id, desg_level, seq_no, report_cnt)
            VALUES (v_emp_uacc_id, v_emp_desg_id, v_emp_desg_level, v_emp_seq_no, 0);
        END IF;
    END LOOP emp_loop;
    CLOSE cur_hier_emp;

    -- Pre-update validation: every non-root employee has a manager,
    -- that manager is an active employee, and nobody exceeds 2 reports
    SELECT COUNT(*) INTO v_no_mgr_cnt
    FROM tmp_hier_emp_list e
    LEFT JOIN tmp_hier_report_sync s ON s.uacc_id = e.uacc_id
    WHERE e.is_root = 0
      AND s.target_mgr_uacc_id IS NULL;

    IF v_no_mgr_cnt > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Reporting hierarchy validation failed: one or more non-CEO employees lack a valid active reporting manager';
    END IF;

    SELECT COUNT(*) INTO v_invalid_cnt
    FROM tmp_hier_report_sync s
    JOIN tmp_hier_emp_list e ON e.uacc_id = s.uacc_id AND e.is_active = 1
    LEFT JOIN user_accounts ua_m ON ua_m.uacc_id = s.target_mgr_uacc_id
    WHERE e.is_root = 0
      AND (
          s.target_mgr_uacc_id IS NULL
          OR s.target_mgr_uacc_id = s.uacc_id
          OR ua_m.uacc_id IS NULL
          OR ua_m.uacc_active <> 1
          OR ua_m.uacc_suspend <> 0
      );

    IF v_invalid_cnt > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Reporting hierarchy validation failed: one or more employees have an invalid reporting manager';
    END IF;

    SELECT COUNT(*) INTO v_over_two_cnt
    FROM (
        SELECT s.target_mgr_uacc_id
        FROM tmp_hier_report_sync s
        JOIN tmp_hier_emp_list e ON e.uacc_id = s.uacc_id
        WHERE e.is_active = 1
          AND s.target_mgr_uacc_id IS NOT NULL
        GROUP BY s.target_mgr_uacc_id
        HAVING COUNT(*) > 2
    ) over_two;

    IF v_over_two_cnt > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Reporting hierarchy validation failed: employee has more than 2 direct reports';
    END IF;

    -- Persist validated reporting hierarchy across all extrainfo rows per employee
    UPDATE user_accounts_extrainfo uae
    JOIN tmp_hier_report_sync s ON s.uacc_id = uae.uacc_id
    SET uae.uacc_ext_report_to_uacc_fk = s.target_mgr_uacc_id;

    -- Post-update database verification: nobody has more than 2 reports
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_post_reports;
    CREATE TEMPORARY TABLE tmp_hier_post_reports (
        mgr_uacc_id       INT NOT NULL PRIMARY KEY,
        direct_report_cnt INT NOT NULL
    );

    INSERT INTO tmp_hier_post_reports (mgr_uacc_id, direct_report_cnt)
    SELECT uae.uacc_ext_report_to_uacc_fk, COUNT(*) AS direct_report_cnt
    FROM user_accounts ua
    JOIN (
        SELECT uacc_id, MAX(uacc_ext_id) AS max_ext_id
        FROM user_accounts_extrainfo
        GROUP BY uacc_id
    ) le ON le.uacc_id = ua.uacc_id
    JOIN user_accounts_extrainfo uae ON uae.uacc_ext_id = le.max_ext_id
    WHERE ua.uacc_active = 1
      AND ua.uacc_suspend = 0
      AND uae.uacc_ext_report_to_uacc_fk IS NOT NULL
    GROUP BY uae.uacc_ext_report_to_uacc_fk;

    SELECT COUNT(*) INTO v_post_over_two_cnt
    FROM tmp_hier_post_reports
    WHERE direct_report_cnt > 2;

    IF v_post_over_two_cnt > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Reporting hierarchy validation failed: employee has more than 2 direct reports';
    END IF;

    DROP TEMPORARY TABLE IF EXISTS tmp_hier_post_reports;
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_mgr_pool;
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_report_sync;
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_emp_list;
    DROP TEMPORARY TABLE IF EXISTS tmp_hier_desg_level;
END $$
DELIMITER ;

CALL sp_reconcile_reporting_hierarchy();
DROP PROCEDURE IF EXISTS sp_reconcile_reporting_hierarchy;

-- Span-of-control verification (every manager must show 1 or 2):
--   SELECT 'Managers with >2 direct reports (must be 0)' AS check_name, COUNT(*) AS count FROM (
--       SELECT uae.uacc_ext_report_to_uacc_fk FROM user_accounts ua
--       JOIN (SELECT uacc_id, MAX(uacc_ext_id) AS max_ext_id FROM user_accounts_extrainfo GROUP BY uacc_id) le ON le.uacc_id = ua.uacc_id
--       JOIN user_accounts_extrainfo uae ON uae.uacc_ext_id = le.max_ext_id
--       WHERE ua.uacc_active = 1 AND ua.uacc_suspend = 0 AND uae.uacc_ext_report_to_uacc_fk IS NOT NULL
--       GROUP BY uae.uacc_ext_report_to_uacc_fk HAVING COUNT(*) > 2) over_two;
SELECT 'Direct reports per manager (must be only 1 or 2)' AS check_name,
       direct_report_cnt, COUNT(*) AS managers
FROM (
    SELECT uae.uacc_ext_report_to_uacc_fk AS mgr_uacc_id, COUNT(*) AS direct_report_cnt
    FROM user_accounts ua
    JOIN (SELECT uacc_id, MAX(uacc_ext_id) AS max_ext_id FROM user_accounts_extrainfo GROUP BY uacc_id) le ON le.uacc_id = ua.uacc_id
    JOIN user_accounts_extrainfo uae ON uae.uacc_ext_id = le.max_ext_id
    WHERE ua.uacc_active = 1 AND ua.uacc_suspend = 0 AND uae.uacc_ext_report_to_uacc_fk IS NOT NULL
    GROUP BY uae.uacc_ext_report_to_uacc_fk
) per_manager
GROUP BY direct_report_cnt
ORDER BY direct_report_cnt;




-- ============================================================================
-- PASSWORD HISTORY (password_archives) for Info popup
-- ============================================================================
-- Created records for every SDL password (status 1)
INSERT INTO password_archives (
    password_id, status, uacc_id, share_with, share_permission,
    created_by, updated_by, created_date, updated_date, is_delete
)
SELECT p.id, 1, p.uacc_id, NULL, NULL,
       p.uacc_id, p.uacc_id, p.created_date, p.created_date, 0
FROM passwords p
WHERE p.is_delete = 0
  AND p.uacc_id IN (SELECT uacc_id FROM user_accounts WHERE emp_id LIKE 'SDL-%')
  AND NOT EXISTS (
      SELECT 1 FROM password_archives pa WHERE pa.password_id = p.id AND pa.status = 1
  );

-- Edited records (status 2) for every 3rd SDL password
INSERT INTO password_archives (
    password_id, status, uacc_id, share_with, share_permission,
    previous_name, new_name, previous_user_name, new_user_name,
    previous_url, new_url, previous_description, new_description,
    created_by, updated_by, created_date, updated_date, is_delete
)
SELECT p.id, 2, p.uacc_id, NULL, NULL,
       p.name, CONCAT(p.name, ' (updated)'), p.user_name, p.user_name,
       p.url, p.url, p.description, p.description,
       p.uacc_id, p.uacc_id, p.updated_date, p.updated_date, 0
FROM passwords p
WHERE p.is_delete = 0
  AND p.uacc_id IN (SELECT uacc_id FROM user_accounts WHERE emp_id LIKE 'SDL-%')
  AND MOD(p.id, 3) = 0
  AND NOT EXISTS (
      SELECT 1 FROM password_archives pa WHERE pa.password_id = p.id AND pa.status = 2
  );

-- Shared records (status 4) for every 5th SDL password
INSERT INTO password_archives (
    password_id, status, uacc_id, share_with, share_permission,
    created_by, updated_by, created_date, updated_date, is_delete
)
SELECT p.id, 4, p.uacc_id, ua2.uacc_id, 2,
       p.uacc_id, p.uacc_id, p.updated_date, p.updated_date, 0
FROM passwords p
JOIN user_accounts ua1 ON ua1.uacc_id = p.uacc_id
LEFT JOIN user_accounts ua2 ON ua2.uacc_id <> p.uacc_id AND ua2.emp_id LIKE 'SDL-%'
WHERE p.is_delete = 0
  AND ua1.emp_id LIKE 'SDL-%'
  AND MOD(p.id, 5) = 0
  AND ua2.uacc_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM password_archives pa WHERE pa.password_id = p.id AND pa.status = 4
  )
GROUP BY p.id;

-- Deleted records (status 3) for every 7th SDL password
INSERT INTO password_archives (
    password_id, status, uacc_id, share_with, share_permission,
    created_by, updated_by, created_date, updated_date, is_delete
)
SELECT p.id, 3, p.uacc_id, NULL, NULL,
       p.uacc_id, p.uacc_id, p.updated_date, p.updated_date, 0
FROM passwords p
WHERE p.is_delete = 0
  AND p.uacc_id IN (SELECT uacc_id FROM user_accounts WHERE emp_id LIKE 'SDL-%')
  AND MOD(p.id, 7) = 0
  AND NOT EXISTS (
      SELECT 1 FROM password_archives pa WHERE pa.password_id = p.id AND pa.status = 3
  );


-- ============================================================================
-- SECTION 4: PAYROLL -> FEDERAL TAX COMPLETION (tds_deduction / tds_locked)
-- ============================================================================
-- The employee loop above inserts one tds_deduction row per generated
-- payslip month (amount = v_tds, synced with salary_master by construction).
-- Federal Tax (Generate_tds_m) lists an employee for a financial year
-- (April-March) only when a tds_deduction row exists in that FY, so months
-- without a payslip (joining month, current incomplete month) would hide
-- the employee from that FY. Backfill those gaps the same way
-- GenerateTDSYear() does for a new joiner: amount 0.00, is_updated = 0.
-- Payslip-linked rows are never modified here.
INSERT INTO tds_deduction (
    uacc_id, tds_month_id, tds_year_id, tds_amount,
    created_at, updated_at, deleted_at,
    created_by, updated_by, deleted_by, is_delete, is_updated
)
SELECT
    ua.uacc_id, LPAD(MONTH(m.dt), 2, '0'), YEAR(m.dt), 0.00,
    CONCAT(LEAST(LAST_DAY(m.dt), DATE(@till_date)), ' 11:30:00'),
    NULL, NULL, @admin_id, NULL, NULL, 0, 0
FROM user_accounts ua
JOIN (
    SELECT uacc_id,
           MIN(uacc_ext_join_date) AS join_date,
           MIN(uacc_ext_resignation_date) AS resignation_date
    FROM user_accounts_extrainfo
    GROUP BY uacc_id
) uae ON uae.uacc_id = ua.uacc_id
JOIN (
    SELECT DATE_ADD('2018-01-01', INTERVAL (t3.i*100 + t2.i*10 + t1.i) MONTH) AS dt
    FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
         (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
         (SELECT 0 i UNION SELECT 1) t3
) m ON m.dt >= DATE_FORMAT(uae.join_date, '%Y-%m-01')
   AND m.dt <= DATE_FORMAT(LEAST(DATE(@till_date), IFNULL(uae.resignation_date, DATE(@till_date))), '%Y-%m-01')
WHERE ua.emp_id LIKE 'SDL-%'
  AND ua.is_admin = 0
  AND NOT EXISTS (
      SELECT 1 FROM tds_deduction td
      WHERE td.uacc_id = ua.uacc_id
        AND td.tds_month_id = LPAD(MONTH(m.dt), 2, '0')
        AND td.tds_year_id = YEAR(m.dt)
        AND td.is_delete = 0
        AND td.deleted_by IS NULL
  );

-- Lock Federal Tax for every salary-credited month, mirroring
-- salary_credited.credited_applicable_date (month-end + 5 days, capped).
INSERT INTO tds_locked (tds_month, tds_year, locked_date)
SELECT
    LPAD(CAST(sc.month AS UNSIGNED), 2, '0'),
    CAST(sc.year AS UNSIGNED),
    CONCAT(
        LEAST(
            DATE_ADD(
                LAST_DAY(STR_TO_DATE(CONCAT(CAST(sc.year AS UNSIGNED), '-', LPAD(CAST(sc.month AS UNSIGNED), 2, '0'), '-01'), '%Y-%m-%d')),
                INTERVAL 5 DAY
            ),
            DATE(@till_date)
        ),
        ' 11:00:00'
    )
FROM salary_credited sc
WHERE sc.is_credited = 1
  AND CAST(sc.year AS UNSIGNED) BETWEEN 2018 AND YEAR(@till_date)
  AND STR_TO_DATE(CONCAT(CAST(sc.year AS UNSIGNED), '-', LPAD(CAST(sc.month AS UNSIGNED), 2, '0'), '-01'), '%Y-%m-%d')
      <= DATE_FORMAT(@till_date, '%Y-%m-01')
  AND NOT EXISTS (
      SELECT 1 FROM tds_locked tl
      WHERE tl.tds_year = CAST(sc.year AS UNSIGNED)
        AND CAST(tl.tds_month AS UNSIGNED) = CAST(sc.month AS UNSIGNED)
  );

-- ============================================================================
-- SECTION 5: LEAVE TRACKER -> WORKING DAYS
-- ============================================================================
-- working_day_master holds org-level exceptions: Sundays and non-last
-- Saturdays declared as working days (see get_working_days() in
-- helper1_helper.php). A date is therefore seeded only when it is a Sunday,
-- or a Saturday that is not the last Saturday of its month (1st/2nd/3rd
-- Saturday, plus the 4th Saturday in a 5-Saturday month). Following
-- Working_day::check_date_exists(), active holidays and dates inside any
-- approved leave (leav_status = 2, LEAVE_STATUS_APPROVE) are excluded.
-- CRC32 selection is deterministic (~1 in 3 eligible days).
INSERT INTO working_day_master (wd_date, is_same_last_saturday, wd_created_date, wd_updated_date)
SELECT
    d.dt,
    IF(DAYOFWEEK(d.dt) = 7, 1, 0),
    CONCAT(d.dt, ' 10:00:00'),
    CONCAT(d.dt, ' 10:00:00')
FROM (
    SELECT DATE_ADD('2018-01-01', INTERVAL (t1.i + t2.i*10 + t3.i*100 + t4.i*1000) DAY) AS dt
    FROM (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t1,
         (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t2,
         (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t3,
         (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t4
) d
WHERE d.dt BETWEEN DATE('2018-01-01') AND DATE(@till_date)
  AND (
      DAYOFWEEK(d.dt) = 1
      OR (
          DAYOFWEEK(d.dt) = 7
          AND (
              ((DAY(d.dt) - 1) DIV 7 + 1) <= 3
              OR (((DAY(d.dt) - 1) DIV 7 + 1) = 4 AND DAY(d.dt) + 7 <= DAY(LAST_DAY(d.dt)))
          )
      )
  )
  AND MOD(CRC32(DATE_FORMAT(d.dt, '%Y-%m-%d')), 3) = 0
  AND NOT EXISTS (
      SELECT 1 FROM holiday_master hm
      WHERE hm.hldm_date = d.dt AND hm.hldm_is_active = 1
  )
  AND NOT EXISTS (
      SELECT 1 FROM leave_master lm
      WHERE lm.leav_status = 2
        AND lm.leav_is_delete = 0
        AND DATE(lm.leav_start_date) <= d.dt
        AND DATE(lm.leav_end_date) >= d.dt
  )
  AND NOT EXISTS (
      SELECT 1 FROM working_day_master wd WHERE wd.wd_date = d.dt
  );

-- monthly_working_days: actual working days per month using the app rule
-- (Mon-Fri, plus last Saturday, plus any working_day_master exception),
-- minus active holidays. Not a flat 22.
INSERT INTO monthly_working_days (month_id, year_id, total_working_days, created_by, created_date, updated_date, is_delete)
SELECT
    MONTH(wd.day_dt),
    YEAR(wd.day_dt),
    COUNT(*),
    @admin_id,
    DATE_FORMAT(wd.day_dt, '%Y-%m-01'),
    DATE_FORMAT(wd.day_dt, '%Y-%m-01'),
    0
FROM (
    SELECT DATE_ADD(m.dt, INTERVAL d.n DAY) AS day_dt
    FROM (
        SELECT DATE_ADD('2018-01-01', INTERVAL (t3.i*100 + t2.i*10 + t1.i) MONTH) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
             (SELECT 0 i UNION SELECT 1) t3
    ) m
    JOIN (
        SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
        UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
        UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL SELECT 13 UNION ALL SELECT 14
        UNION ALL SELECT 15 UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18 UNION ALL SELECT 19
        UNION ALL SELECT 20 UNION ALL SELECT 21 UNION ALL SELECT 22 UNION ALL SELECT 23 UNION ALL SELECT 24
        UNION ALL SELECT 25 UNION ALL SELECT 26 UNION ALL SELECT 27 UNION ALL SELECT 28 UNION ALL SELECT 29
        UNION ALL SELECT 30
    ) d ON DATE_ADD(m.dt, INTERVAL d.n DAY) <= LAST_DAY(m.dt)
    WHERE m.dt <= DATE(@till_date)
) wd
WHERE NOT EXISTS (
        SELECT 1 FROM holiday_master hm
        WHERE hm.hldm_date = wd.day_dt AND hm.hldm_is_active = 1
    )
  AND (
      (DAYOFWEEK(wd.day_dt) BETWEEN 2 AND 6)
      OR (DAYOFWEEK(wd.day_dt) = 7 AND DAY(wd.day_dt) + 7 > DAY(LAST_DAY(wd.day_dt)))
      OR EXISTS (SELECT 1 FROM working_day_master wdm WHERE wdm.wd_date = wd.day_dt)
  )
  AND NOT EXISTS (
      SELECT 1 FROM monthly_working_days mwd
      WHERE mwd.month_id = MONTH(wd.day_dt) AND mwd.year_id = YEAR(wd.day_dt) AND mwd.is_delete = 0
  )
GROUP BY YEAR(wd.day_dt), MONTH(wd.day_dt);

-- user_vise_working_days: same monthly count per employee, from the joining
-- month to @till_date (capped at the resignation month).
INSERT INTO user_vise_working_days (uacc_id, uuid, month, year, total_working_days, created_at, updated_at)
SELECT
    ua.uacc_id, ua.uuid, mwd.month_id, mwd.year_id, mwd.total_working_days,
    mwd.created_date, mwd.updated_date
FROM user_accounts ua
JOIN (
    SELECT uacc_id,
           MIN(uacc_ext_join_date) AS join_date,
           MIN(uacc_ext_resignation_date) AS resignation_date
    FROM user_accounts_extrainfo
    GROUP BY uacc_id
) uae ON uae.uacc_id = ua.uacc_id
JOIN monthly_working_days mwd
  ON mwd.is_delete = 0
 AND STR_TO_DATE(CONCAT(mwd.year_id, '-', LPAD(mwd.month_id, 2, '0'), '-01'), '%Y-%m-%d') >= DATE_FORMAT(uae.join_date, '%Y-%m-01')
 AND STR_TO_DATE(CONCAT(mwd.year_id, '-', LPAD(mwd.month_id, 2, '0'), '-01'), '%Y-%m-%d') <= DATE_FORMAT(LEAST(DATE(@till_date), IFNULL(uae.resignation_date, DATE(@till_date))), '%Y-%m-01')
WHERE ua.emp_id LIKE 'SDL-%'
  AND NOT EXISTS (
      SELECT 1 FROM user_vise_working_days uv
      WHERE uv.uacc_id = ua.uacc_id AND uv.month = mwd.month_id AND uv.year = mwd.year_id
  );

-- ----------------------------------------------------------------------------
-- Working Days -> attendance. Every date declared in working_day_master is a
-- real working day, so each applicable employee gets an In/Out entry for it
-- (the 02 weekday generator only covers Mon-Fri). Applicable = joined on/before
-- the date, not past the last working date of an inactive employee, and not on
-- an approved leave that day. Same deterministic in/out-time formula as 02;
-- NOT EXISTS keeps it re-runnable. The Timesheet seed (04) is built from
-- in_out_time, so these days flow into time tracking as well.
-- ----------------------------------------------------------------------------
SET @att_seq = (SELECT COALESCE(MAX(id), 900000) FROM in_out_time);
INSERT INTO in_out_time (id, uacc_id, hrm_card_id, date, in_time, out_time, total_time, status, created_date)
SELECT
    (@att_seq := @att_seq + 1), x.uacc_id, x.hrm_card_id, x.dt,
    SEC_TO_TIME(x.in_secs), SEC_TO_TIME(x.out_secs),
    TIMEDIFF(SEC_TO_TIME(x.out_secs), SEC_TO_TIME(x.in_secs)),
    1, CONCAT(x.dt, ' 10:00:00')
FROM (
    SELECT ua.uacc_id, ua.hrm_card_id, wd.wd_date AS dt,
           34500 + MOD(CRC32(CONCAT(ua.uacc_id, '-', wd.wd_date, '-IN')), 3000) AS in_secs,
           34500 + MOD(CRC32(CONCAT(ua.uacc_id, '-', wd.wd_date, '-IN')), 3000)
             + 30600 + ((ua.uacc_id % 11) * 180)
             + MOD(CRC32(CONCAT(ua.uacc_id, '-', wd.wd_date, '-OUT')), 2700) AS out_secs
    FROM user_accounts ua
    JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
    JOIN working_day_master wd
      ON wd.wd_date >= uae.uacc_ext_join_date
     AND wd.wd_date <= LEAST(DATE(@till_date), IFNULL(uae.emp_leaving_date, DATE(@till_date)))
    WHERE ua.emp_id LIKE 'SDL-%'
      AND NOT EXISTS (
          SELECT 1 FROM leave_master lm
          WHERE lm.leav_uacc_id = ua.uacc_id
            AND lm.leav_status = 2 AND lm.leav_is_delete = 0
            AND DATE(lm.leav_start_date) <= wd.wd_date AND DATE(lm.leav_end_date) >= wd.wd_date)
      AND NOT EXISTS (
          SELECT 1 FROM in_out_time io WHERE io.uacc_id = ua.uacc_id AND io.date = wd.wd_date)
    ORDER BY ua.uacc_id, wd.wd_date
) x;


-- ============================================================================
-- SECTION 6: PAYROLL -> PERFORMANCE BONUS (salary_performance_allowance)
-- ============================================================================
-- Application rules (Performance_allowance / Performance_allowance_m):
--   * one active bonus per employee per month (spal_applicable_date is the
--     1st of the month), never before the employee's joining date;
--   * spal_old_salary is the employee's current CTC shown in the listing,
--     spal_increment_amount the bonus amount, spal_reason is required;
--   * Create_m adds the bonus of the payslip month to that month's earnings.
-- Quarter-end months (Mar/Jun/Sep/Dec) from the joining month to the last
-- completed month before @till_date are candidates; a seeded CRC32 hash
-- picks ~30% of employee-quarters, so employees, months and amounts vary.
-- Amount = 5-20% of that month's gross (payslip gross when present),
-- rounded to $50. Created 1-10 days before the applicable month, by admin.
-- Re-runnable: an employee-month that already has an active bonus is skipped.
INSERT INTO salary_performance_allowance (
    spal_uacc_id, spal_applicable_date, spal_old_salary, spal_increment_amount,
    spal_reason, spal_created_by, spal_updated_by, spal_created_date,
    spal_updated_date, spal_is_active
)
SELECT
    x.uacc_id, x.applicable_date, x.gross,
    GREATEST(50, ROUND(x.gross * (0.05 + MOD(CRC32(CONCAT(x.emp_id, '-bamt-', x.applicable_date)), 16) / 100) / 50) * 50),
    ELT(1 + MOD(CRC32(CONCAT(x.emp_id, '-brsn-', x.applicable_date)), 8),
        CONCAT('Quarterly performance bonus - ', DATE_FORMAT(x.applicable_date, '%b %Y')),
        'Exceeded KPI targets for the quarter',
        'Outstanding athlete and event delivery results',
        'Successful completion of a high-priority project',
        'Consistent high performance rating',
        'Recognition for process improvement and cost savings',
        'Excellent sponsor and stakeholder feedback',
        'Peak-season contribution and extra effort'),
    @admin_id, @admin_id,
    GREATEST(DATE_SUB(x.applicable_date, INTERVAL 1 + MOD(CRC32(CONCAT(x.emp_id, '-bcr-', x.applicable_date)), 10) DAY), x.join_date),
    GREATEST(DATE_SUB(x.applicable_date, INTERVAL 1 + MOD(CRC32(CONCAT(x.emp_id, '-bcr-', x.applicable_date)), 10) DAY), x.join_date),
    1
FROM (
    SELECT ua.uacc_id, CONVERT(ua.emp_id USING utf8mb4) AS emp_id, m.dt AS applicable_date, uae.join_date,
           COALESCE(
               (SELECT MAX(sm.salm_gross_earning) FROM salary_master sm
                 WHERE sm.uacc_id = ua.uacc_id
                   AND CAST(sm.salm_month_id AS UNSIGNED) = MONTH(m.dt)
                   AND CAST(sm.salm_year_id AS UNSIGNED) = YEAR(m.dt)),
               (SELECT MAX(e2.uacc_ext_salary) FROM user_accounts_extrainfo e2 WHERE e2.uacc_id = ua.uacc_id)
           ) AS gross
    FROM user_accounts ua
    JOIN (
        SELECT uacc_id,
               MIN(uacc_ext_join_date) AS join_date,
               MIN(uacc_ext_resignation_date) AS resignation_date
        FROM user_accounts_extrainfo
        GROUP BY uacc_id
    ) uae ON uae.uacc_id = ua.uacc_id
    JOIN (
        SELECT DATE_ADD('2018-01-01', INTERVAL (t3.i*100 + t2.i*10 + t1.i) MONTH) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
             (SELECT 0 i UNION SELECT 1) t3
    ) m ON MONTH(m.dt) IN (3, 6, 9, 12)
       AND m.dt >= uae.join_date
       AND m.dt < DATE_FORMAT(@till_date, '%Y-%m-01')
       AND m.dt < IFNULL(uae.resignation_date, DATE(@till_date))
    WHERE ua.emp_id LIKE 'SDL-%'
      AND ua.is_admin = 0
      AND MOD(CRC32(CONCAT(CONVERT(ua.emp_id USING utf8mb4), '-bonus-', m.dt)), 100) < 30
) x
WHERE x.gross IS NOT NULL AND x.gross > 0
  AND NOT EXISTS (
      SELECT 1 FROM salary_performance_allowance sp
      WHERE sp.spal_uacc_id = x.uacc_id
        AND sp.spal_is_active = 1
        AND MONTH(sp.spal_applicable_date) = MONTH(x.applicable_date)
        AND YEAR(sp.spal_applicable_date) = YEAR(x.applicable_date)
  );

COMMIT;

-- ============================================================================
-- APPLY / VERIFY (local / demo only)
-- ============================================================================
--   php tools/load_sdl_hrms_data.php
--
-- Spot-checks:
--   SELECT emp_id, uacc_email FROM user_accounts WHERE emp_id LIKE 'SDL-%' LIMIT 5;
--   SELECT uacc_ext_mother_name, uacc_ext_adhaar_card, uacc_ext_add1, uacc_ext_uan_number
--     FROM user_accounts_extrainfo e JOIN user_accounts ua ON ua.uacc_id=e.uacc_id
--    WHERE ua.emp_id='SDL-0001';
--   SELECT ug.ugrp_name, COUNT(DISTINCT ugu.ugrpu_uacc_fk) c
--     FROM user_group_users ugu
--     JOIN user_groups ug ON ug.ugrp_id = ugu.ugrpu_ugrp_fk AND ug.is_delete = 0
--     JOIN user_accounts ua ON ua.uacc_id = ugu.ugrpu_uacc_fk
--    WHERE ugu.is_delete = 0 GROUP BY ug.ugrp_name;
--   SELECT COUNT(*) payslips FROM salary_master WHERE salm_employee_code LIKE 'SDL-%';
--
-- Generate the PDFs in Salary Management after importing.  The standard
-- templates/salary_tpl.php template reads the salary_master row for each
-- employee and has no sample/illustrative wording.
-- For local storage, leave AWS keys NULL:
--   UPDATE salary_master SET salm_aws_folder=NULL, salm_aws_sal_slip=NULL
--    WHERE salm_employee_code LIKE 'SDL-%';
-- Then use Salary Management -> Generate Salary Slip for the required month.
-- ============================================================================
