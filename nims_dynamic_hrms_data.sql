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
--
-- Deliberately excluded: attendance, working days, leave, projects,
-- tasks, timesheets, KRA, assets, resignation, and extra recruitment pipeline.
-- ============================================================================

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET SESSION character_set_client = utf8mb4;
SET SESSION character_set_connection = utf8mb4;
SET SESSION character_set_results = utf8mb4;
SET SESSION collation_connection = utf8mb4_unicode_ci;
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';
-- This loader is append-only.  It never deletes, truncates, or resets data.
-- The procedure obtains a named lock before calculating its next batch.
SET @sdl_data_end = DATE('2025-12-31');
SET @sdl_batch_base = (
    SELECT COALESCE(MAX(CAST(SUBSTRING(emp_id, 6) AS UNSIGNED)), 0)
    FROM user_accounts
    WHERE emp_id REGEXP '^SDL-[0-9]+$'
);
START TRANSACTION;

-- Resolve dynamic system references
SET @admin_id = COALESCE(
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id ASC LIMIT 1),
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id ASC LIMIT 1),
    1
);
SET @admin_uuid = COALESCE((SELECT uuid FROM user_accounts WHERE uacc_id = @admin_id LIMIT 1), UUID());

-- Ensure SDL HRMS roles exist in user_groups and map Privilege Matrix to user_privilege_groups.
INSERT INTO user_groups (ugrp_name, ugrp_desc, ugrp_admin, is_delete)
SELECT r.ugrp_name, r.ugrp_desc, r.ugrp_admin, 0
FROM (
    SELECT 'Primary HRMS Admin' AS ugrp_name, 'Organization-wide HRMS control, including admins, roles and settings.' AS ugrp_desc, 1 AS ugrp_admin UNION ALL
    SELECT 'HRMS Admin', 'Organization-wide settings, master-data and employee management.', 1 UNION ALL
    SELECT 'HR Manager', 'Organization-wide HR operations, recruitment, leave, attendance, performance and documents.', 0 UNION ALL
    SELECT 'HR Executive', 'Day-to-day HR operations without delete, salary, or setup access.', 0 UNION ALL
    SELECT 'Payroll Manager', 'Organization-wide payroll, payslips, deductions and payroll reporting.', 0 UNION ALL
    SELECT 'Department Head', 'Approvals and employee visibility limited to headed departments.', 0 UNION ALL
    SELECT 'HRMS Auditor', 'Read-only access to authorized organization records and reports.', 0 UNION ALL
    SELECT 'Employee', 'Standard employee self-service access (own records, leave, payslips, performance, documents, assets).', 0
) r
WHERE NOT EXISTS (
    SELECT 1 FROM user_groups ug
    WHERE CONVERT(LOWER(ug.ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(LOWER(r.ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci
      AND ug.is_delete = 0
);

SET @emp_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'employee' AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE ugrp_admin = 0 AND is_delete = 0 ORDER BY ugrp_id ASC LIMIT 1),
    6
);
SET @mgr_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'department head' AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE '%manager%' AND is_delete = 0 LIMIT 1),
    @emp_group_id
);
SET @hr_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'hr manager' AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE '%hr%' AND is_delete = 0 LIMIT 1),
    @mgr_group_id
);

-- Map Privilege Matrix (V=can_view, I=can_add, U=can_update, D=can_delete) into user_privilege_groups
INSERT INTO user_privilege_groups (upriv_groups_ugrp_fk, upriv_groups_upriv_fk, can_view, can_add, can_update, can_delete)
SELECT ug.ugrp_id, up.upriv_id, m.can_view, m.can_add, m.can_update, m.can_delete
FROM user_groups ug
JOIN (
    -- Primary HRMS Admin & HRMS Admin: full V,I,U,D on all modules (V only on Reports & Dashboard)
    SELECT 'Primary HRMS Admin' AS grp, '%' AS priv_like, 1 AS can_view, 1 AS can_add, 1 AS can_update, 1 AS can_delete UNION ALL
    SELECT 'HRMS Admin', '%', 1, 1, 1, 1 UNION ALL

    -- HR Manager: V,I,U on Employee, Dept/Desg, Attendance/Leave, Recruitment, Performance, Documents, Assets; V on Reports
    SELECT 'HR Manager', '%employee%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%user%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%department%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%designation%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%attendance%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%leave%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%timesheet%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%candidate%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%applicant%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%question%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%kra%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%skill%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%document%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%letter%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%asset%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Manager', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR Manager', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- HR Executive: V,I,U on Employee, Attendance/Leave, Recruitment, Documents; V on Dept/Desg, Performance, Assets, Reports
    SELECT 'HR Executive', '%employee%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%user%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%department%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR Executive', '%designation%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR Executive', '%attendance%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%leave%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%timesheet%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%candidate%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%applicant%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%document%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%letter%', 1, 1, 1, 0 UNION ALL
    SELECT 'HR Executive', '%kra%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR Executive', '%asset%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR Executive', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'HR Executive', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- Payroll Manager: V,I,U on Payroll/Salary; V on Employee, Attendance/Leave, Reports
    SELECT 'Payroll Manager', '%salary%', 1, 1, 1, 0 UNION ALL
    SELECT 'Payroll Manager', '%payroll%', 1, 1, 1, 0 UNION ALL
    SELECT 'Payroll Manager', '%employee%', 1, 0, 0, 0 UNION ALL
    SELECT 'Payroll Manager', '%user%', 1, 0, 0, 0 UNION ALL
    SELECT 'Payroll Manager', '%attendance%', 1, 0, 0, 0 UNION ALL
    SELECT 'Payroll Manager', '%leave%', 1, 0, 0, 0 UNION ALL
    SELECT 'Payroll Manager', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'Payroll Manager', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- Department Head: V,U on Attendance/Leave; V,I,U on Performance; V on Employee, Dept/Desg, Documents, Assets, Reports
    SELECT 'Department Head', '%attendance%', 1, 0, 1, 0 UNION ALL
    SELECT 'Department Head', '%leave%', 1, 0, 1, 0 UNION ALL
    SELECT 'Department Head', '%timesheet%', 1, 0, 1, 0 UNION ALL
    SELECT 'Department Head', '%kra%', 1, 1, 1, 0 UNION ALL
    SELECT 'Department Head', '%skill%', 1, 1, 1, 0 UNION ALL
    SELECT 'Department Head', '%employee%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%user%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%department%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%designation%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%document%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%asset%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'Department Head', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- HRMS Auditor: V (read-only) on all modules except Settings/Roles
    SELECT 'HRMS Auditor', '%employee%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%user%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%department%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%designation%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%attendance%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%leave%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%salary%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%payroll%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%candidate%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%kra%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%document%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%asset%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%report%', 1, 0, 0, 0 UNION ALL
    SELECT 'HRMS Auditor', '%dashboard%', 1, 0, 0, 0 UNION ALL

    -- Employee: V,U on Employee; V,I on Attendance/Leave; V on Salary, Performance, Documents, Assets
    SELECT 'Employee', '%employee%', 1, 0, 1, 0 UNION ALL
    SELECT 'Employee', '%user%', 1, 0, 1, 0 UNION ALL
    SELECT 'Employee', '%attendance%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%leave%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%timesheet%', 1, 1, 0, 0 UNION ALL
    SELECT 'Employee', '%salary%', 1, 0, 0, 0 UNION ALL
    SELECT 'Employee', '%kra%', 1, 0, 0, 0 UNION ALL
    SELECT 'Employee', '%document%', 1, 0, 0, 0 UNION ALL
    SELECT 'Employee', '%asset%', 1, 0, 0, 0
) m ON CONVERT(LOWER(ug.ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(LOWER(m.grp) USING utf8mb4) COLLATE utf8mb4_unicode_ci
JOIN user_privileges up ON (
    CONVERT(LOWER(up.upriv_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE m.priv_like
    OR CONVERT(LOWER(up.upriv_title) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE m.priv_like
)
WHERE ug.is_delete = 0
  AND up.is_delete = 0
  AND NOT EXISTS (
      SELECT 1 FROM user_privilege_groups upg
      WHERE upg.upriv_groups_ugrp_fk = ug.ugrp_id
        AND upg.upriv_groups_upriv_fk = up.upriv_id
  );
INSERT INTO new_roles (uuid, role_name, role_description, is_active, is_default, created_by, created_at, updated_at)
SELECT UUID(), 'Employee', 'Standard employee access', 1, 0, @admin_uuid, NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'employee' AND deleted_at IS NULL);

INSERT INTO new_roles (uuid, role_name, role_description, is_active, is_default, created_by, created_at, updated_at)
SELECT UUID(), 'Manager', 'People manager access', 1, 0, @admin_uuid, NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'manager' AND deleted_at IS NULL);

INSERT INTO new_roles (uuid, role_name, role_description, is_active, is_default, created_by, created_at, updated_at)
SELECT UUID(), 'HR', 'Human resources access', 1, 0, @admin_uuid, NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'hr' AND deleted_at IS NULL);

INSERT INTO new_roles (uuid, role_name, role_description, is_active, is_default, created_by, created_at, updated_at)
SELECT UUID(), 'Team Lead', 'Delivery team lead access', 1, 0, @admin_uuid, NOW(), NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci IN ('team lead', 'teamlead') AND deleted_at IS NULL);

INSERT INTO new_roles (uuid, role_name, role_description, is_active, is_default, created_by, created_at, updated_at)
SELECT UUID(), r.role_name, r.role_description, 1, r.is_default, @admin_uuid, NOW(), NOW()
FROM (
    SELECT 'Primary HRMS Admin' role_name, 'Organization-wide HRMS control, including admins, roles and settings.' role_description, 0 is_default UNION ALL
    SELECT 'HRMS Admin', 'Organization-wide settings, master-data and employee management.', 0 UNION ALL
    SELECT 'HR Manager', 'Organization-wide HR operations, recruitment, leave, attendance, performance and documents.', 1 UNION ALL
    SELECT 'HR Executive', 'Day-to-day HR operations without delete, salary, or setup access.', 1 UNION ALL
    SELECT 'Payroll Manager', 'Organization-wide payroll, payslips, deductions and payroll reporting.', 1 UNION ALL
    SELECT 'Department Head', 'Approvals and employee visibility limited to headed departments.', 1 UNION ALL
    SELECT 'HRMS Auditor', 'Read-only access to authorized organization records and reports.', 1
) r
WHERE NOT EXISTS (
    SELECT 1 FROM new_roles nr
    WHERE CONVERT(LOWER(nr.role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(LOWER(r.role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci
      AND nr.deleted_at IS NULL
);

SET @emp_role_uuid = COALESCE(
    (SELECT uuid FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'employee' AND deleted_at IS NULL ORDER BY id ASC LIMIT 1),
    (SELECT uuid FROM new_roles WHERE is_active = 1 AND deleted_at IS NULL ORDER BY id ASC LIMIT 1)
);
SET @mgr_role_uuid = COALESCE(
    (SELECT uuid FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'manager' AND deleted_at IS NULL ORDER BY id ASC LIMIT 1),
    @emp_role_uuid
);
SET @hr_role_uuid = COALESCE(
    (SELECT uuid FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'hr' AND deleted_at IS NULL ORDER BY id ASC LIMIT 1),
    @mgr_role_uuid
);
SET @lead_role_uuid = COALESCE(
    (SELECT uuid FROM new_roles WHERE CONVERT(LOWER(role_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci IN ('team lead', 'teamlead') AND deleted_at IS NULL ORDER BY id ASC LIMIT 1),
    @mgr_role_uuid
);
SET @sal_class_id = COALESCE(
    (SELECT scls_id FROM salary_classes WHERE scls_is_acid = 0 ORDER BY scls_id ASC LIMIT 1),
    4
);

-- ============================================================================
-- SECTION 1: SINGLE-POINT MASTER CONFIGURATION (EDIT HERE)
-- ============================================================================

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_depts;
CREATE TEMPORARY TABLE tmp_hrms_depts (dept_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, dept_desc VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
INSERT INTO tmp_hrms_depts VALUES
('Leadership & Administration', 'Code: ADM | Executive leadership, strategic planning, operations and overall administration of the sports organization.'),
('People & Culture', 'Code: HR | Recruitment, staff records, training, employee engagement and workplace culture.'),
('Sports & Technical', 'Code: SPT | Coaching, team management, player development, events, tournaments and match officials.'),
('Medical & Performance', 'Code: MED | Athlete health, injury prevention, rehabilitation, fitness, nutrition and performance.'),
('Finance', 'Code: FIN | Budgeting, accounting, payroll, financial reporting and audits.');

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_desgs;
CREATE TEMPORARY TABLE tmp_hrms_desgs (dept_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, desg_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, desg_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
INSERT INTO tmp_hrms_desgs VALUES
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
CREATE TEMPORARY TABLE tmp_hrms_skills (skill_name VARCHAR(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, dept_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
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
    emp_code      VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    first_name    VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    last_name     VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    gender        VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    dob           DATE,
    contact_no    VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    dept_name     VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    desg_name     VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    join_date     DATE,
    monthly_gross INT,
    bank_name     VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    ifsc_code     VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    pan_no        VARCHAR(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    exp_years     INT,
    is_manager    TINYINT,
    is_resigned   TINYINT,
    emp_role      VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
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

-- Generate 1000 employees with controlled role distribution:
-- 10-11 HR (People & Culture: HR Manager, HR Executive)
-- 200 Managers (Leadership & Administration: General Manager, Operations Manager)
-- 789-790 Employees (all other departments/designations)
INSERT INTO tmp_hrms_users
    (emp_code, first_name, last_name, gender, dob, contact_no, dept_name,
     desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no,
     exp_years, is_manager, is_resigned, emp_role)
    -- HR ROLE: 11 records (People & Culture department)
    SELECT
        CONCAT('SDL-', LPAD(CAST(s.seq AS UNSIGNED), GREATEST(4, CHAR_LENGTH(CAST(CAST(s.seq AS UNSIGNED) AS CHAR))), '0')),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 100),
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
        ELT(1 + MOD(FLOOR(CAST(s.seq AS UNSIGNED) / 100), 100),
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
        IF(MOD(CAST(s.seq AS UNSIGNED), 2) = 0, 'Female', 'Male'),
        DATE_ADD('1978-01-01', INTERVAL MOD(CAST(s.seq AS UNSIGNED) * 137, 7300) DAY),
        CONCAT('+1-', LPAD(200 + MOD(CAST(s.seq AS UNSIGNED) * 13, 799), 3, '0'), '-555-', LPAD(MOD(1000 + CAST(s.seq AS UNSIGNED) * 7, 9000), 4, '0')),
        'People & Culture',
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 2), 'HR Manager','HR Executive'),
        DATE_ADD('2018-02-01', INTERVAL MOD(CAST(s.seq AS UNSIGNED) * 53, 2860) DAY),
        45000 + MOD(CAST(s.seq AS UNSIGNED) * 3700, 85000),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'Chase Bank','Bank of America','Wells Fargo','Citibank','US Bank'),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'CHASUS33','BOFAUS3N','WFBIUS6S','CITIUS33','USBKUS44'),
        CONCAT(CHAR(65 + MOD(CAST(s.seq AS UNSIGNED), 26)), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 3, 26)), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 7, 26)), 'P', CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 11, 26)), LPAD(MOD(CAST(s.seq AS UNSIGNED), 10000), 4, '0'), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 13, 26))),
        2 + MOD(CAST(s.seq AS UNSIGNED), 10),
        0,
        0,
        'HR'
    FROM (
        SELECT @sdl_batch_base + n AS seq
        FROM (
            SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
            UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
            UNION ALL SELECT 10
        ) t
    ) s

    UNION ALL

    -- MANAGER ROLE: 200 records (Leadership & Administration department)
    SELECT
        CONCAT('SDL-', LPAD(CAST(s.seq AS UNSIGNED), GREATEST(4, CHAR_LENGTH(CAST(CAST(s.seq AS UNSIGNED) AS CHAR))), '0')),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 100),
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
        ELT(1 + MOD(FLOOR(CAST(s.seq AS UNSIGNED) / 100), 100),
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
        IF(MOD(CAST(s.seq AS UNSIGNED), 2) = 0, 'Female', 'Male'),
        DATE_ADD('1978-01-01', INTERVAL MOD(CAST(s.seq AS UNSIGNED) * 137, 7300) DAY),
        CONCAT('+1-', LPAD(200 + MOD(CAST(s.seq AS UNSIGNED) * 13, 799), 3, '0'), '-555-', LPAD(MOD(1000 + CAST(s.seq AS UNSIGNED) * 7, 9000), 4, '0')),
        'Leadership & Administration',
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 2), 'General Manager','Operations Manager'),
        DATE_ADD('2018-02-01', INTERVAL MOD(CAST(s.seq AS UNSIGNED) * 53, 2860) DAY),
        45000 + MOD(CAST(s.seq AS UNSIGNED) * 3700, 85000),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'Chase Bank','Bank of America','Wells Fargo','Citibank','US Bank'),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'CHASUS33','BOFAUS3N','WFBIUS6S','CITIUS33','USBKUS44'),
        CONCAT(CHAR(65 + MOD(CAST(s.seq AS UNSIGNED), 26)), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 3, 26)), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 7, 26)), 'P', CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 11, 26)), LPAD(MOD(CAST(s.seq AS UNSIGNED), 10000), 4, '0'), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 13, 26))),
        2 + MOD(CAST(s.seq AS UNSIGNED), 10),
        1,
        0,
        'Manager'
    FROM (
        SELECT @sdl_batch_base + 11 + n AS seq
        FROM (
            SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
            UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15 UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18 UNION ALL SELECT 19
            UNION ALL SELECT 20 UNION ALL SELECT 21 UNION ALL SELECT 22 UNION ALL SELECT 23 UNION ALL SELECT 24 UNION ALL SELECT 25 UNION ALL SELECT 26 UNION ALL SELECT 27 UNION ALL SELECT 28 UNION ALL SELECT 29
            UNION ALL SELECT 30 UNION ALL SELECT 31 UNION ALL SELECT 32 UNION ALL SELECT 33 UNION ALL SELECT 34 UNION ALL SELECT 35 UNION ALL SELECT 36 UNION ALL SELECT 37 UNION ALL SELECT 38 UNION ALL SELECT 39
            UNION ALL SELECT 40 UNION ALL SELECT 41 UNION ALL SELECT 42 UNION ALL SELECT 43 UNION ALL SELECT 44 UNION ALL SELECT 45 UNION ALL SELECT 46 UNION ALL SELECT 47 UNION ALL SELECT 48 UNION ALL SELECT 49
            UNION ALL SELECT 50 UNION ALL SELECT 51 UNION ALL SELECT 52 UNION ALL SELECT 53 UNION ALL SELECT 54 UNION ALL SELECT 55 UNION ALL SELECT 56 UNION ALL SELECT 57 UNION ALL SELECT 58 UNION ALL SELECT 59
            UNION ALL SELECT 60 UNION ALL SELECT 61 UNION ALL SELECT 62 UNION ALL SELECT 63 UNION ALL SELECT 64 UNION ALL SELECT 65 UNION ALL SELECT 66 UNION ALL SELECT 67 UNION ALL SELECT 68 UNION ALL SELECT 69
            UNION ALL SELECT 70 UNION ALL SELECT 71 UNION ALL SELECT 72 UNION ALL SELECT 73 UNION ALL SELECT 74 UNION ALL SELECT 75 UNION ALL SELECT 76 UNION ALL SELECT 77 UNION ALL SELECT 78 UNION ALL SELECT 79
            UNION ALL SELECT 80 UNION ALL SELECT 81 UNION ALL SELECT 82 UNION ALL SELECT 83 UNION ALL SELECT 84 UNION ALL SELECT 85 UNION ALL SELECT 86 UNION ALL SELECT 87 UNION ALL SELECT 88 UNION ALL SELECT 89
            UNION ALL SELECT 90 UNION ALL SELECT 91 UNION ALL SELECT 92 UNION ALL SELECT 93 UNION ALL SELECT 94 UNION ALL SELECT 95 UNION ALL SELECT 96 UNION ALL SELECT 97 UNION ALL SELECT 98 UNION ALL SELECT 99
            UNION ALL SELECT 100 UNION ALL SELECT 101 UNION ALL SELECT 102 UNION ALL SELECT 103 UNION ALL SELECT 104 UNION ALL SELECT 105 UNION ALL SELECT 106 UNION ALL SELECT 107 UNION ALL SELECT 108 UNION ALL SELECT 109
            UNION ALL SELECT 110 UNION ALL SELECT 111 UNION ALL SELECT 112 UNION ALL SELECT 113 UNION ALL SELECT 114 UNION ALL SELECT 115 UNION ALL SELECT 116 UNION ALL SELECT 117 UNION ALL SELECT 118 UNION ALL SELECT 119
            UNION ALL SELECT 120 UNION ALL SELECT 121 UNION ALL SELECT 122 UNION ALL SELECT 123 UNION ALL SELECT 124 UNION ALL SELECT 125 UNION ALL SELECT 126 UNION ALL SELECT 127 UNION ALL SELECT 128 UNION ALL SELECT 129
            UNION ALL SELECT 130 UNION ALL SELECT 131 UNION ALL SELECT 132 UNION ALL SELECT 133 UNION ALL SELECT 134 UNION ALL SELECT 135 UNION ALL SELECT 136 UNION ALL SELECT 137 UNION ALL SELECT 138 UNION ALL SELECT 139
            UNION ALL SELECT 140 UNION ALL SELECT 141 UNION ALL SELECT 142 UNION ALL SELECT 143 UNION ALL SELECT 144 UNION ALL SELECT 145 UNION ALL SELECT 146 UNION ALL SELECT 147 UNION ALL SELECT 148 UNION ALL SELECT 149
            UNION ALL SELECT 150 UNION ALL SELECT 151 UNION ALL SELECT 152 UNION ALL SELECT 153 UNION ALL SELECT 154 UNION ALL SELECT 155 UNION ALL SELECT 156 UNION ALL SELECT 157 UNION ALL SELECT 158 UNION ALL SELECT 159
            UNION ALL SELECT 160 UNION ALL SELECT 161 UNION ALL SELECT 162 UNION ALL SELECT 163 UNION ALL SELECT 164 UNION ALL SELECT 165 UNION ALL SELECT 166 UNION ALL SELECT 167 UNION ALL SELECT 168 UNION ALL SELECT 169
            UNION ALL SELECT 170 UNION ALL SELECT 171 UNION ALL SELECT 172 UNION ALL SELECT 173 UNION ALL SELECT 174 UNION ALL SELECT 175 UNION ALL SELECT 176 UNION ALL SELECT 177 UNION ALL SELECT 178 UNION ALL SELECT 179
            UNION ALL SELECT 180 UNION ALL SELECT 181 UNION ALL SELECT 182 UNION ALL SELECT 183 UNION ALL SELECT 184 UNION ALL SELECT 185 UNION ALL SELECT 186 UNION ALL SELECT 187 UNION ALL SELECT 188 UNION ALL SELECT 189
            UNION ALL SELECT 190 UNION ALL SELECT 191 UNION ALL SELECT 192 UNION ALL SELECT 193 UNION ALL SELECT 194 UNION ALL SELECT 195 UNION ALL SELECT 196 UNION ALL SELECT 197 UNION ALL SELECT 198 UNION ALL SELECT 199
        ) t
    ) s

    UNION ALL

    -- EMPLOYEE ROLE: 789 records (all other departments/designations)
    SELECT
        CONCAT('SDL-', LPAD(CAST(s.seq AS UNSIGNED), GREATEST(4, CHAR_LENGTH(CAST(CAST(s.seq AS UNSIGNED) AS CHAR))), '0')),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 100),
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
        ELT(1 + MOD(FLOOR(CAST(s.seq AS UNSIGNED) / 100), 100),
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
        IF(MOD(CAST(s.seq AS UNSIGNED), 2) = 0, 'Female', 'Male'),
        DATE_ADD('1978-01-01', INTERVAL MOD(CAST(s.seq AS UNSIGNED) * 137, 7300) DAY),
        CONCAT('+1-', LPAD(200 + MOD(CAST(s.seq AS UNSIGNED) * 13, 799), 3, '0'), '-555-', LPAD(MOD(1000 + CAST(s.seq AS UNSIGNED) * 7, 9000), 4, '0')),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 3), 'Sports & Technical','Medical & Performance','Finance'),
        CASE MOD(CAST(s.seq AS UNSIGNED), 3)
            WHEN 0 THEN ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'Head Coach','Coach','Team Manager','Event Manager','Referee')
            WHEN 1 THEN ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 3), 'Sports Doctor','Physiotherapist','Strength & Conditioning Coach')
            ELSE ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 2), 'Finance Manager','Payroll Executive')
        END,
        DATE_ADD('2018-02-01', INTERVAL MOD(CAST(s.seq AS UNSIGNED) * 53, 2860) DAY),
        45000 + MOD(CAST(s.seq AS UNSIGNED) * 3700, 85000),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'Chase Bank','Bank of America','Wells Fargo','Citibank','US Bank'),
        ELT(1 + MOD(CAST(s.seq AS UNSIGNED), 5), 'CHASUS33','BOFAUS3N','WFBIUS6S','CITIUS33','USBKUS44'),
        CONCAT(CHAR(65 + MOD(CAST(s.seq AS UNSIGNED), 26)), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 3, 26)), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 7, 26)), 'P', CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 11, 26)), LPAD(MOD(CAST(s.seq AS UNSIGNED), 10000), 4, '0'), CHAR(65 + MOD(CAST(s.seq AS UNSIGNED) * 13, 26))),
        2 + MOD(CAST(s.seq AS UNSIGNED), 10),
        0,
        0,
        'Employee'
    FROM (
        SELECT @sdl_batch_base + 211 + (ones.n + tens.n * 10 + hundreds.n * 100) AS seq
        FROM (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) ones
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) tens
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7) hundreds
    ) s;

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_projects;
CREATE TEMPORARY TABLE tmp_hrms_projects (
    proj_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, proj_name VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, client_name VARCHAR(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    start_date DATE, end_date DATE, budget INT, est_hours INT
);
INSERT INTO tmp_hrms_projects VALUES
('PRJ-001', 'Harbourline Logistics Portal',  'Harbourline Freight Ltd',  '2021-12-01', '2025-11-30', 180000, 6000),
('PRJ-002', 'FinTrack Enterprise Billing',   'FinTrack Systems Inc',     '2022-03-01', '2025-12-15', 220000, 7500),
('PRJ-003', 'MedCore Patient EHR Suite',     'MedCore Health Group',     '2022-07-01', '2025-10-31', 260000, 8200),
('PRJ-004', 'ShopWave Omnichannel Commerce', 'ShopWave Retail Pvt Ltd',  '2023-01-15', '2025-09-30', 150000, 5000),
('PRJ-005', 'CloudOps Telemetry Platform',   'Internal R&D',             '2023-06-01', '2025-08-31',  95000, 3200),
('PRJ-006', 'EduSpark LMS Mobile App',       'EduSpark Learning Corp',   '2024-02-01', '2025-12-31', 140000, 4500);

-- Extra candidates (all rounds clear, not yet onboarded + pipeline applicants)
DROP TEMPORARY TABLE IF EXISTS tmp_hrms_extra_applicants;
CREATE TEMPORARY TABLE tmp_hrms_extra_applicants (
    first_name VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, last_name VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, gender VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, contact_no VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    desg_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, exp_years INT, current_ctc DOUBLE, expected_ctc DOUBLE,
    location VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, canda_status TINYINT, all_rounds_clear TINYINT, comments VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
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
SELECT t.dept_name, '10:00:00', t.dept_desc, 0, @admin_id, @admin_id, '2021-11-30 10:00:00'
FROM tmp_hrms_depts t
WHERE NOT EXISTS (SELECT 1 FROM user_dept d WHERE CONVERT(d.dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.dept_name AND d.is_delete = 0);

INSERT INTO user_desg (dept_fk_id, desg_fk_id, desg_name, desg_code, desg_desc, is_delete, created_by, updated_by, created_date)
SELECT d.dept_id, 0, t.desg_name, t.desg_code, CONCAT(t.desg_name, ' in ', t.dept_name), 0, @admin_id, @admin_id, '2021-11-30 10:05:00'
FROM tmp_hrms_desgs t
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.dept_name AND d.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM user_desg dg WHERE CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.desg_name AND dg.dept_fk_id = d.dept_id AND dg.is_delete = 0);

-- Careers (Required by candidate_list & candidate_apply_list views!)
INSERT INTO user_career (car_name, car_desc, car_is_open, no_of_opening, is_delete, created_by, updated_by, created_date)
SELECT t.desg_name, CONCAT('Open position for ', t.desg_name, ' in ', t.dept_name), 1, 5, 0, @admin_id, @admin_id,
       DATE_ADD('2019-01-15 10:00:00', INTERVAL (CRC32(t.desg_name) % 2100) DAY)
FROM tmp_hrms_desgs t
WHERE NOT EXISTS (SELECT 1 FROM user_career uc WHERE CONVERT(uc.car_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.desg_name AND uc.is_delete = 0);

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
WHERE NOT EXISTS (SELECT 1 FROM question_category_mstr qc WHERE CONVERT(qc.category_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = c.cat_name);

SET @qcat_id = COALESCE(
    (SELECT cat_id FROM question_category_mstr
     WHERE CONVERT(category_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'Sports Knowledge & Rules'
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
    SELECT 'A $50,000 monthly budget allocates 18% to equipment. How much? A) $8,000 B) $9,000 C) $9,500 D) $10,000', 'MCQ - Single Choice', 'Quantitative Ability', 'B' UNION ALL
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
    SELECT 'Revenue grows from $120,000 in Q1 to $150,000 in Q2. Percentage increase? A) 20% B) 30% C) 35% D) 25%', 'MCQ - Single Choice', 'Data Interpretation', 'D' UNION ALL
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
    SELECT 'Budget $200,000; actual $210,000. Variance? A) $10,000 under B) $10,000 over C) $20,000 over D) $5,000 over', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'B' UNION ALL
    SELECT 'Gross pay $4,000; deductions $900. Net pay? A) $3,000 B) $3,200 C) $3,100 D) $3,900', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'C' UNION ALL
    SELECT 'At $20/hour, 45 hours worked, overtime above 40 at 1.5x. Total pay? A) $900 B) $950 C) $975 D) $1,000', 'MCQ - Single Choice', 'Finance & Payroll Aptitude', 'B' UNION ALL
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
JOIN question_category_mstr qcm ON CONVERT(qcm.category_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = q.tech
WHERE NOT EXISTS (SELECT 1 FROM questions_mstr qm WHERE CONVERT(qm.question_text USING utf8mb4) COLLATE utf8mb4_unicode_ci = q.q_text);

UPDATE questions_mstr qm
JOIN question_category_mstr qcm ON CONVERT(qm.technology USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(qcm.category_name USING utf8mb4) COLLATE utf8mb4_unicode_ci
SET qm.technology = qcm.cat_id;

-- The legacy exam UI reads choices from options and expects these exact type
-- values.  The prompt retains the choices for backwards-compatible reporting,
-- while the rows below make every choice selectable in the exam screen.
UPDATE questions_mstr
SET question_type = REPLACE(question_type, 'MCQ - ', 'MCQ ')
WHERE technology IN (
    'Sports Knowledge & Rules', 'Quantitative Ability', 'Logical Reasoning',
    'Data Interpretation', 'Verbal & Communication', 'Situational Judgement',
    'Sports Science & Medical Basics', 'Finance & Payroll Aptitude',
    'HR & Compliance Awareness', 'Event & Operations Planning'
) AND question_type IN ('MCQ - Single Choice', 'MCQ - Multiple Choice');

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
WHERE q.technology IN (
    'Sports Knowledge & Rules', 'Quantitative Ability', 'Logical Reasoning',
    'Data Interpretation', 'Verbal & Communication', 'Situational Judgement',
    'Sports Science & Medical Basics', 'Finance & Payroll Aptitude',
    'HR & Compliance Awareness', 'Event & Operations Planning'
)
  AND q.true_ans REGEXP '^[A-E](, [A-E])*$'
  AND x.option_text <> ''
  AND NOT EXISTS (
      SELECT 1 FROM options o
      WHERE o.question_id = q.id AND o.option_text = x.option_text AND o.state = 1
  );

INSERT INTO answers_mstr (question_id, answer_id)
SELECT q.id,
       GROUP_CONCAT(o.id ORDER BY o.id SEPARATOR ',')
FROM questions_mstr q
JOIN options o ON o.question_id = q.id AND o.state = 1
WHERE q.technology IN (
    'Sports Knowledge & Rules', 'Quantitative Ability', 'Logical Reasoning',
    'Data Interpretation', 'Verbal & Communication', 'Situational Judgement',
    'Sports Science & Medical Basics', 'Finance & Payroll Aptitude',
    'HR & Compliance Awareness', 'Event & Operations Planning'
)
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
WHERE q.technology IN (
    'Sports Knowledge & Rules', 'Quantitative Ability', 'Logical Reasoning',
    'Data Interpretation', 'Verbal & Communication', 'Situational Judgement',
    'Sports Science & Medical Basics', 'Finance & Payroll Aptitude',
    'HR & Compliance Awareness', 'Event & Operations Planning'
)
  AND q.true_ans REGEXP '^[A-E](, [A-E])*$';

-- Skills
INSERT INTO skill_masters (name, description, status, is_delete, is_skill_added, dep_id, created_by, updated_by, created_date, updated_date)
SELECT s.skill_name, CONCAT(s.skill_name, ' - ', s.dept_name, ' competency'), 1, 0, 1, d.dept_id, @admin_id, @admin_id, '2021-11-30 10:00:00', '2021-11-30 10:00:00'
FROM tmp_hrms_skills s
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.dept_name AND d.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM skill_masters sm WHERE CONVERT(sm.name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.skill_name AND sm.is_delete = 0);

-- ============================================================================
-- Resignation Reasons & Sub-Reasons (Master Data)
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO resignation_reasons (title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT t.title, @admin_id, @admin_id, t.created_date, t.created_date, 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS title, '2018-03-15 09:00:00' AS created_date UNION ALL
    SELECT 'Compensation & Benefits', '2018-07-22 10:00:00' UNION ALL
    SELECT 'Work-Life Balance', '2019-01-10 11:00:00' UNION ALL
    SELECT 'Relocation & Geography', '2019-06-05 12:00:00' UNION ALL
    SELECT 'Health & Wellness', '2019-11-30 13:00:00' UNION ALL
    SELECT 'Education & Training', '2020-04-15 14:00:00' UNION ALL
    SELECT 'Job Role & Satisfaction', '2020-09-20 15:00:00' UNION ALL
    SELECT 'Management & Leadership', '2021-02-10 16:00:00' UNION ALL
    SELECT 'Sports Industry Specific', '2021-08-05 17:00:00' UNION ALL
    SELECT 'Retirement', '2022-01-20 09:00:00' UNION ALL
    SELECT 'Work Environment & Culture', '2022-07-15 10:00:00' UNION ALL
    SELECT 'Personal Reasons', '2023-03-10 11:00:00'
) t
WHERE NOT EXISTS (SELECT 1 FROM resignation_reasons rr WHERE CONVERT(rr.title USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.title AND rr.is_delete = 0);

INSERT INTO resignation_sub_reasons (resign_reason_id, title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT rr.id, t.sub_title, @admin_id, @admin_id, t.created_date, t.created_date, 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS reason_title, 'Better career growth opportunity' AS sub_title, '2018-03-16 09:15:00' AS created_date UNION ALL
    SELECT 'Career Advancement & Growth', 'Higher position / promotion elsewhere', '2018-03-17 09:30:00' UNION ALL
    SELECT 'Career Advancement & Growth', 'Professional development & skill growth', '2018-03-18 09:45:00' UNION ALL
    SELECT 'Compensation & Benefits', 'Better salary offer', '2018-07-23 10:15:00' UNION ALL
    SELECT 'Compensation & Benefits', 'Improved benefits package', '2018-07-24 10:30:00' UNION ALL
    SELECT 'Compensation & Benefits', 'Compensation not meeting expectations', '2018-07-25 10:45:00' UNION ALL
    SELECT 'Work-Life Balance', 'Seeking better work-life balance', '2019-01-11 11:15:00' UNION ALL
    SELECT 'Work-Life Balance', 'Personal / family commitments', '2019-01-12 11:30:00' UNION ALL
    SELECT 'Work-Life Balance', 'Commute too long', '2019-01-13 11:45:00' UNION ALL
    SELECT 'Relocation & Geography', 'Relocating to another city / state', '2019-06-06 12:15:00' UNION ALL
    SELECT 'Relocation & Geography', 'Spouse or partner job relocation', '2019-06-07 12:30:00' UNION ALL
    SELECT 'Relocation & Geography', 'Moving closer to family', '2019-06-08 12:45:00' UNION ALL
    SELECT 'Health & Wellness', 'Personal health reasons', '2019-12-01 13:15:00' UNION ALL
    SELECT 'Health & Wellness', 'Family medical needs', '2019-12-02 13:30:00' UNION ALL
    SELECT 'Health & Wellness', 'Stress-related health concerns', '2019-12-03 13:45:00' UNION ALL
    SELECT 'Education & Training', 'Pursuing further education', '2020-04-16 14:15:00' UNION ALL
    SELECT 'Education & Training', 'Professional certification / licensing', '2020-04-17 14:30:00' UNION ALL
    SELECT 'Education & Training', 'Career change to a different field', '2020-04-18 14:45:00' UNION ALL
    SELECT 'Job Role & Satisfaction', 'Job role not as expected', '2020-09-21 15:15:00' UNION ALL
    SELECT 'Job Role & Satisfaction', 'Lack of new challenges', '2020-09-22 15:30:00' UNION ALL
    SELECT 'Job Role & Satisfaction', 'Limited scope of responsibilities', '2020-09-23 15:45:00' UNION ALL
    SELECT 'Management & Leadership', 'Issues with management / leadership', '2021-02-11 16:15:00' UNION ALL
    SELECT 'Management & Leadership', 'Lack of recognition / appreciation', '2021-02-12 16:30:00' UNION ALL
    SELECT 'Management & Leadership', 'Poor relationship with supervisor', '2021-02-13 16:45:00' UNION ALL
    SELECT 'Sports Industry Specific', 'End of sports season / contract', '2021-08-06 17:15:00' UNION ALL
    SELECT 'Sports Industry Specific', 'Athlete retirement / career transition', '2021-08-07 17:30:00' UNION ALL
    SELECT 'Sports Industry Specific', 'Team restructuring / organizational changes', '2021-08-08 17:45:00' UNION ALL
    SELECT 'Sports Industry Specific', 'League or conference realignment', '2021-08-09 18:00:00' UNION ALL
    SELECT 'Sports Industry Specific', 'Coaching career change', '2021-08-10 18:15:00' UNION ALL
    SELECT 'Retirement', 'Retirement from workforce', '2022-01-21 09:15:00' UNION ALL
    SELECT 'Retirement', 'Early retirement', '2022-01-22 09:30:00' UNION ALL
    SELECT 'Work Environment & Culture', 'Unhealthy work environment', '2022-07-16 10:15:00' UNION ALL
    SELECT 'Work Environment & Culture', 'Company culture mismatch', '2022-07-17 10:30:00' UNION ALL
    SELECT 'Work Environment & Culture', 'Lack of flexible work arrangements', '2022-07-18 10:45:00' UNION ALL
    SELECT 'Personal Reasons', 'Personal reasons', '2023-03-11 11:15:00' UNION ALL
    SELECT 'Personal Reasons', 'Starting own business / entrepreneurship', '2023-03-12 11:30:00' UNION ALL
    SELECT 'Personal Reasons', 'Sabbatical / career break', '2023-03-13 11:45:00'
) t
JOIN resignation_reasons rr ON CONVERT(rr.title USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.reason_title AND rr.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM resignation_sub_reasons rsr WHERE rsr.resign_reason_id = rr.id AND CONVERT(rsr.title USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.sub_title AND rsr.is_delete = 0);

-- ============================================================================
-- Practical Tasks (Master Data) - one per designation
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO practical_task (desg_id, pract_name, pract_desc, pract_duration, created_by, updated_by, created_date, is_delete)
SELECT ud.desg_id, t.pract_name, t.pract_desc, t.pract_duration, @admin_id, @admin_id, t.created_date, 0
FROM (
    SELECT 'CEO / Managing Director' AS desg_name, 'Strategic Leadership Assessment' AS pract_name,
           'Objective: Develop a comprehensive 5-year organizational strategic plan for the SDL sports organization. Responsibilities include defining long-term vision, setting budgetary targets, establishing key performance indicators (KPIs), and aligning stakeholder communication across executive leadership, department heads, and board members. The candidate must conduct a SWOT analysis, identify growth opportunities in the sports market, and produce a board-ready strategic roadmap. Expected deliverables: (1) 5-year strategic plan document, (2) annual operating budget framework, (3) KPI dashboard design, (4) stakeholder communication plan. Evaluation criteria: strategic clarity, financial feasibility, stakeholder alignment, risk assessment quality, and presentation readiness.' AS pract_desc,
           '4 weeks' AS pract_duration, '2018-05-10 09:00:00' AS created_date UNION ALL
    SELECT 'General Manager', 'Operations Review & Planning',
           'Objective: Review current organizational operations and create an operational improvement plan covering staffing, facilities, and vendor management for SDL sports operations. Responsibilities include auditing existing operational workflows, identifying bottlenecks in event and facility management, evaluating vendor contracts, and proposing staffing optimizations. The candidate must produce a current-state assessment, gap analysis, and future-state operational model. Expected deliverables: (1) operations audit report, (2) gap analysis with root-cause findings, (3) revised staffing model, (4) vendor performance scorecard, (5) 12-month operational improvement roadmap. Evaluation criteria: depth of operational insight, actionability of recommendations, cost-benefit analysis, implementation timeline, and alignment with organizational goals.' AS pract_desc,
           '3 weeks' AS pract_duration, '2018-08-14 10:00:00' AS created_date UNION ALL
    SELECT 'Operations Manager', 'Facility Management Plan',
           'Objective: Create a comprehensive facility operations and maintenance plan for SDL sports venues and training centers. Responsibilities include inventorying facility assets, scheduling preventive maintenance, managing venue utilization, ensuring safety compliance, and coordinating with groundskeeping and security teams. The candidate must address emergency response procedures, accessibility standards, and sustainability initiatives. Expected deliverables: (1) facility asset inventory, (2) preventive maintenance schedule, (3) venue utilization calendar, (4) safety and compliance checklist, (5) emergency response plan, (6) sustainability and energy-efficiency recommendations. Evaluation criteria: completeness of asset tracking, maintenance scheduling logic, regulatory compliance coverage, emergency preparedness, and cost-effectiveness.' AS pract_desc,
           '3 weeks' AS pract_duration, '2019-02-20 11:00:00' AS created_date UNION ALL
    SELECT 'HR Manager', 'Recruitment & Onboarding Strategy',
           'Objective: Design an end-to-end recruitment and onboarding process for athletic and administrative staff within the SDL sports organization. Responsibilities include workforce planning, job description development, sourcing strategy, interview structuring, offer management, and new-hire onboarding program design. The candidate must address diversity hiring, compliance with US labor laws, and integration with existing HRIS systems. Expected deliverables: (1) annual recruitment plan, (2) standardized job description templates, (3) interview guide and scoring rubric, (4) offer letter template, (5) 90-day onboarding program, (6) HRIS onboarding workflow. Evaluation criteria: comprehensiveness of hiring process, legal compliance, candidate experience focus, onboarding structure, and scalability across departments.' AS pract_desc,
           '2 weeks' AS pract_duration, '2019-09-05 12:00:00' AS created_date UNION ALL
    SELECT 'HR Executive', 'Employee Records Audit',
           'Objective: Conduct a comprehensive audit of employee files ensuring compliance with US labor laws and proper documentation standards. Responsibilities include reviewing personnel files for completeness, verifying I-9 and work authorization documents, checking benefits enrollment records, tracking performance evaluations, and ensuring confidentiality compliance. The candidate must identify documentation gaps and recommend remediation steps. Expected deliverables: (1) employee file audit checklist, (2) compliance gap report, (3) missing documentation inventory, (4) remediation action plan, (5) records retention schedule, (6) confidentiality and data-security protocol. Evaluation criteria: audit thoroughness, regulatory accuracy, gap identification precision, remediation practicality, and records-management best practices.' AS pract_desc,
           '1 week' AS pract_duration, '2020-01-15 13:00:00' AS created_date UNION ALL
    SELECT 'Head Coach', 'Season Training Program',
           'Objective: Develop an annual periodized training program for an SDL sports team including conditioning, skills development, and recovery protocols. Responsibilities include assessing team fitness levels, designing macro/meso/micro training cycles, coordinating with strength and medical staff, planning competition scheduling, and monitoring athlete load management. The candidate must address injury prevention, tapering before major events, and performance tracking. Expected deliverables: (1) annual periodized training calendar, (2) weekly training session plans, (3) athlete fitness assessment battery, (4) load-monitoring system, (5) injury-prevention protocol, (6) competition peaking strategy. Evaluation criteria: training periodization logic, athlete-load balance, sport-specific relevance, integration with medical staff, and measurable performance outcomes.' AS pract_desc,
           '4 weeks' AS pract_duration, '2020-06-25 14:00:00' AS created_date UNION ALL
    SELECT 'Coach', 'Athlete Development Plan',
           'Objective: Create an individualized athlete development plan with skill assessments and progression milestones for SDL athletes. Responsibilities include conducting baseline skill testing, identifying individual strengths and weaknesses, setting short- and long-term development goals, designing position-specific drills, and tracking progress through measurable benchmarks. The candidate must address mental skills development, nutrition guidance, and academic/life balance for student-athletes. Expected deliverables: (1) baseline skill assessment report, (2) individualized development goals, (3) position-specific drill library, (4) progression milestone tracker, (5) monthly progress review template, (6) athlete self-assessment tool. Evaluation criteria: assessment rigor, goal SMARTness, drill relevance, progress-tracking clarity, and holistic athlete development focus.' AS pract_desc,
           '2 weeks' AS pract_duration, '2020-12-10 15:00:00' AS created_date UNION ALL
    SELECT 'Team Manager', 'Team Logistics & Travel Plan',
           'Objective: Plan team travel, accommodation, and logistics for SDL away games and tournaments. Responsibilities include transportation booking, hotel contracting, meal planning, equipment management, travel budgeting, and itinerary coordination. The candidate must address travel policy compliance, emergency contingency planning, and athlete rest/recovery during travel. Expected deliverables: (1) comprehensive travel itinerary, (2) transportation and lodging contracts, (3) travel budget breakdown, (4) equipment and gear checklist, (5) emergency contingency plan, (6) athlete travel well-being protocol. Evaluation criteria: logistical completeness, budget adherence, contingency readiness, athlete comfort considerations, and policy compliance.' AS pract_desc,
           '2 weeks' AS pract_duration, '2021-03-30 16:00:00' AS created_date UNION ALL
    SELECT 'Event Manager', 'Tournament Operations Plan',
           'Objective: Develop a complete event operations plan for an SDL sports tournament including scheduling, staffing, and safety management. Responsibilities include venue booking, competition scheduling, official and volunteer recruitment, ticketing and access control, medical services coordination, and sponsor activation. The candidate must address crowd management, emergency response, and post-event evaluation. Expected deliverables: (1) tournament master schedule, (2) staffing and volunteer roster, (3) venue layout and flow plan, (4) safety and medical plan, (5) sponsorship activation matrix, (6) post-event evaluation report template. Evaluation criteria: operational detail, scheduling efficiency, safety coverage, sponsor integration, and event-success measurement framework.' AS pract_desc,
           '3 weeks' AS pract_duration, '2021-08-18 09:15:00' AS created_date UNION ALL
    SELECT 'Referee', 'Game Officiating Assessment',
           'Objective: Demonstrate rule application and game management through simulated match officiating scenarios relevant to SDL sports. Responsibilities include studying current rulebooks, positioning and movement mechanics, communication with players and coaches, decision-making under pressure, and match report documentation. The candidate must address conflict resolution, consistency in calls, and use of technology-assisted officiating where applicable. Expected deliverables: (1) rulebook proficiency assessment, (2) simulated game officiating performance, (3) communication and signals checklist, (4) decision-consistency log, (5) match report samples, (6) self-evaluation and improvement plan. Evaluation criteria: rule knowledge accuracy, positioning mechanics, communication clarity, decision consistency, and professionalism under pressure.' AS pract_desc,
           '1 week' AS pract_duration, '2022-01-28 10:15:00' AS created_date UNION ALL
    SELECT 'Sports Doctor', 'Injury Prevention Protocol',
           'Objective: Design an injury prevention and medical screening protocol for SDL athletes. Responsibilities include conducting pre-participation physical exams, identifying sport-specific injury risks, creating screening protocols, establishing return-to-play criteria, and coordinating with athletic trainers and physical therapists. The candidate must address concussion management, cardiac screening, and medical documentation standards. Expected deliverables: (1) pre-participation examination form, (2) sport-specific injury-risk assessment, (3) screening and monitoring protocol, (4) return-to-play decision algorithm, (5) concussion management guideline, (6) medical documentation template. Evaluation criteria: clinical thoroughness, evidence-based approach, athlete-safety focus, inter-professional collaboration, and documentation quality.' AS pract_desc,
           '3 weeks' AS pract_duration, '2022-06-15 11:15:00' AS created_date UNION ALL
    SELECT 'Physiotherapist', 'Rehabilitation Program',
           'Objective: Create a post-injury rehabilitation and return-to-play program for SDL athletes. Responsibilities include conducting initial assessments, designing progressive rehabilitation exercises, establishing milestone-based progression criteria, coordinating with physicians and strength coaches, and documenting outcomes. The candidate must address sport-specific functional testing, pain management, and psychological readiness for return to competition. Expected deliverables: (1) initial rehabilitation assessment template, (2) progressive exercise protocol, (3) milestone-based progression tracker, (4) sport-specific functional testing battery, (5) return-to-play clearance criteria, (6) patient education materials. Evaluation criteria: assessment quality, exercise appropriateness, progression logic, interdisciplinary coordination, and outcome documentation.' AS pract_desc,
           '3 weeks' AS pract_duration, '2022-10-05 12:15:00' AS created_date UNION ALL
    SELECT 'Strength & Conditioning Coach', 'Conditioning Program',
           'Objective: Develop a sport-specific strength and conditioning program with testing benchmarks for SDL athletes. Responsibilities include conducting fitness assessments, designing periodized strength and conditioning cycles, prescribing load and volume parameters, monitoring recovery, and integrating with sport practice schedules. The candidate must address power, speed, endurance, mobility, and injury-reduction components. Expected deliverables: (1) fitness assessment battery, (2) periodized strength and conditioning plan, (3) load and volume prescription table, (4) athlete monitoring dashboard, (5) recovery and regeneration protocol, (6) pre/post-program comparison report. Evaluation criteria: assessment validity, program periodization, exercise selection appropriateness, monitoring rigor, and measurable performance improvements.' AS pract_desc,
           '2 weeks' AS pract_duration, '2023-02-14 13:15:00' AS created_date UNION ALL
    SELECT 'Finance Manager', 'Budget & Financial Planning',
           'Objective: Prepare an annual operating budget and financial forecast for the SDL sports organization. Responsibilities include revenue forecasting, expense categorization, capital expenditure planning, cash-flow management, variance analysis, and financial reporting to executive leadership. The candidate must address funding sources, sponsorship revenue, ticket sales projections, and compliance with nonprofit/tax regulations where applicable. Expected deliverables: (1) annual operating budget, (2) revenue forecast model, (3) expense breakdown by department, (4) capital expenditure plan, (5) cash-flow projection, (6) monthly financial reporting package. Evaluation criteria: budget realism, forecasting accuracy, expense control logic, reporting clarity, and financial-governance alignment.' AS pract_desc,
           '3 weeks' AS pract_duration, '2023-07-22 14:15:00' AS created_date UNION ALL
    SELECT 'Payroll Executive', 'Payroll Processing & Compliance',
           'Objective: Process monthly payroll including tax deductions, benefits administration, and compliance reporting for SDL staff. Responsibilities include time and attendance reconciliation, salary and wage calculations, tax withholding (federal/state/local), benefits deductions, direct-deposit processing, and payroll tax filing. The candidate must address FLSA compliance, record-keeping requirements, and confidentiality of employee compensation data. Expected deliverables: (1) payroll processing calendar, (2) time-and-attendance reconciliation report, (3) payroll register with tax calculations, (4) benefits deduction summary, (5) payroll tax filing checklist, (6) payroll confidentiality and records-retention policy. Evaluation criteria: calculation accuracy, regulatory compliance, timeliness, record completeness, and data-security awareness.' AS pract_desc,
           '2 weeks' AS pract_duration, '2023-11-30 15:15:00'
) t
JOIN user_desg ud ON CONVERT(ud.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.desg_name AND ud.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM practical_task pt WHERE pt.desg_id = ud.desg_id AND CONVERT(pt.pract_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.pract_name AND pt.is_delete = 0);

-- ============================================================================
-- KRA SHEET INFO MODULE (STEPS 1-3: US SPORTS ORGANIZATION, 2018-2025)
-- Step 1: kra_master   (Basic Sheet Information per US Designation)
-- Step 2: kra_details  (Functions, Objectives & 100% Weightage per Sheet)
-- Step 3: kra_contents (Evaluation Criteria, Competencies & 100% Weightage Allotment per Function)
-- ============================================================================

DROP TEMPORARY TABLE IF EXISTS tmp_kra_sheets;
CREATE TEMPORARY TABLE tmp_kra_sheets (
    dept_name    VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    desg_name    VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    sheet_title  VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    created_date DATETIME NOT NULL,
    updated_date DATETIME NOT NULL
);

INSERT INTO tmp_kra_sheets (dept_name, desg_name, sheet_title, created_date, updated_date) VALUES
('Leadership & Administration', 'CEO / Managing Director',       'CEO / Managing Director - Executive Strategy & Governance KRA (US)',         '2018-02-12 09:30:00', '2018-02-20 15:00:00'),
('People & Culture',            'HR Manager',                    'HR Manager - US Talent, Compliance & Culture KRA',                           '2018-05-14 10:00:00', '2018-05-22 14:30:00'),
('Leadership & Administration', 'General Manager',               'General Manager - Multi-Department Operations & P&L KRA (US)',               '2019-03-18 09:45:00', '2019-03-25 16:00:00'),
('Sports & Technical',          'Head Coach',                    'Head Coach - High-Performance Coaching & Athlete Development KRA (US)',      '2019-07-22 10:15:00', '2019-07-30 15:30:00'),
('Leadership & Administration', 'Operations Manager',            'Operations Manager - Facility, Logistics & Service Delivery KRA (US)',       '2020-02-10 09:30:00', '2020-02-18 14:15:00'),
('Medical & Performance',       'Sports Doctor',                 'Sports Doctor - Athlete Clinical Care & Medical Governance KRA (US)',        '2020-09-14 11:00:00', '2020-09-21 16:45:00'),
('Finance',                     'Finance Manager',               'Finance Manager - US GAAP Budgeting, Controls & Reporting KRA',              '2021-01-19 09:30:00', '2021-01-27 15:20:00'),
('Medical & Performance',       'Physiotherapist',               'Physiotherapist - Injury Rehabilitation & Return-to-Play KRA (US)',          '2021-06-21 10:30:00', '2021-06-29 14:40:00'),
('Sports & Technical',          'Team Manager',                  'Team Manager - Roster Operations, Travel & Compliance KRA (US)',             '2022-04-11 09:30:00', '2022-04-19 15:10:00'),
('People & Culture',            'HR Executive',                  'HR Executive - Recruitment, Onboarding & HRIS Operations KRA (US)',          '2022-10-17 10:00:00', '2022-10-24 16:00:00'),
('Sports & Technical',          'Coach',                         'Coach - Skill Progression, Session Delivery & Athlete Mentoring KRA (US)',    '2023-03-13 09:30:00', '2023-03-20 14:50:00'),
('Medical & Performance',       'Strength & Conditioning Coach', 'Strength & Conditioning Coach - Athletic Conditioning & Load KRA (US)',      '2023-08-21 10:15:00', '2023-08-29 15:45:00'),
('Sports & Technical',          'Event Manager',                 'Event Manager - Tournament Execution, Venues & Sponsor Delivery KRA (US)',   '2024-02-12 09:30:00', '2024-02-19 16:15:00'),
('Finance',                     'Payroll Executive',             'Payroll Executive - US Multi-State Payroll, Tax & Benefits KRA',             '2024-09-16 10:00:00', '2024-09-24 15:30:00'),
('Sports & Technical',          'Referee',                       'Referee - Match Officiating, Rule Integrity & SafeSport KRA (US)',           '2025-04-14 09:30:00', '2025-04-22 14:30:00');

INSERT INTO kra_master (desg_id, sheet_title, created_date, updated_date, is_delete)
SELECT dg.desg_id, s.sheet_title, s.created_date, s.updated_date, 0
FROM tmp_kra_sheets s
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.dept_name AND d.is_delete = 0
JOIN user_desg dg ON dg.dept_fk_id = d.dept_id AND CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.desg_name AND dg.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM kra_master km WHERE km.desg_id = dg.desg_id AND km.is_delete = 0);

DROP TEMPORARY TABLE IF EXISTS tmp_kra_sheet_map;
CREATE TEMPORARY TABLE tmp_kra_sheet_map (
    kra_sheet_id INT NOT NULL PRIMARY KEY,
    desg_id      INT NOT NULL,
    desg_name    VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    sheet_title  VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    created_date DATETIME NOT NULL,
    updated_date DATETIME NOT NULL
);

INSERT INTO tmp_kra_sheet_map (kra_sheet_id, desg_id, desg_name, sheet_title, created_date, updated_date)
SELECT km.kra_sheet_id, dg.desg_id, s.desg_name, s.sheet_title, s.created_date, s.updated_date
FROM kra_master km
JOIN user_desg dg ON dg.desg_id = km.desg_id AND dg.is_delete = 0
JOIN user_dept d ON d.dept_id = dg.dept_fk_id AND d.is_delete = 0
JOIN tmp_kra_sheets s ON CONVERT(d.dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.dept_name AND CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.desg_name
WHERE km.is_delete = 0;

UPDATE kra_master km
JOIN tmp_kra_sheet_map m ON m.kra_sheet_id = km.kra_sheet_id
SET km.sheet_title = m.sheet_title, km.created_date = m.created_date, km.updated_date = m.updated_date
WHERE km.is_delete = 0;

DROP TEMPORARY TABLE IF EXISTS tmp_kra_functions;
CREATE TEMPORARY TABLE tmp_kra_functions (
    desg_name    VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    functions    VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    objective    TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    weightage    DOUBLE NOT NULL,
    created_date DATETIME NOT NULL,
    updated_date DATETIME NOT NULL
);

INSERT INTO tmp_kra_functions (desg_name, functions, objective, weightage, created_date, updated_date) VALUES
('CEO / Managing Director', 'Organizational Strategy & Growth', 'Define multi-year US sports organization vision, commercial expansion, and competitive milestones.', 35, '2018-02-12 09:40:00', '2018-02-20 15:00:00'),
('CEO / Managing Director', 'Board Governance & Compliance', 'Ensure board transparency, SafeSport alignment, and US federal/state regulatory compliance.', 25, '2018-02-12 09:42:00', '2018-02-20 15:00:00'),
('CEO / Managing Director', 'Financial Stewardship & Revenue', 'Drive sustainable P&L performance, sponsorship growth, and multi-year capital allocation.', 25, '2018-02-12 09:44:00', '2018-02-20 15:00:00'),
('CEO / Managing Director', 'Executive Leadership & Culture', 'Build an accountable senior leadership bench and high-performing organizational culture.', 15, '2018-02-12 09:46:00', '2018-02-20 15:00:00'),
('HR Manager', 'Talent Acquisition & Workforce Planning', 'Deliver timely US recruitment pipelines aligned with seasonal and corporate staffing plans.', 30, '2018-05-14 10:10:00', '2018-05-22 14:30:00'),
('HR Manager', 'US Labor Law & HR Compliance', 'Maintain full adherence to FLSA, FMLA, ADA, EEO, and SafeSport background screening standards.', 30, '2018-05-14 10:12:00', '2018-05-22 14:30:00'),
('HR Manager', 'Performance Management & Retention', 'Administer annual KRA appraisal cycles, manager coaching, and retention initiatives.', 25, '2018-05-14 10:14:00', '2018-05-22 14:30:00'),
('HR Manager', 'Employee Engagement & Culture', 'Foster an inclusive, high-trust workplace across coaching, medical, and corporate teams.', 15, '2018-05-14 10:16:00', '2018-05-22 14:30:00'),
('General Manager', 'Cross-Department Operational Execution', 'Synchronize sports, medical, finance, and admin departments to achieve annual operating targets.', 35, '2019-03-18 09:50:00', '2019-03-25 16:00:00'),
('General Manager', 'Budget Management & P&L Discipline', 'Manage operating budgets, vendor contracts, and cost efficiency across all US programs.', 25, '2019-03-18 09:52:00', '2019-03-25 16:00:00'),
('General Manager', 'Stakeholder & League Partnerships', 'Strengthen relationships with US governing bodies, league officials, sponsors, and host cities.', 25, '2019-03-18 09:54:00', '2019-03-25 16:00:00'),
('General Manager', 'Risk Management & Business Continuity', 'Establish operational SLAs, safety protocols, and incident escalation frameworks.', 15, '2019-03-18 09:56:00', '2019-03-25 16:00:00'),
('Head Coach', 'High-Performance Training Architecture', 'Design periodized seasonal training plans that maximize athlete readiness and championship performance.', 35, '2019-07-22 10:20:00', '2019-07-30 15:30:00'),
('Head Coach', 'Competition Strategy & Match Results', 'Lead tactical game planning, opponent scouting, and in-game adjustments across US competitions.', 30, '2019-07-22 10:22:00', '2019-07-30 15:30:00'),
('Head Coach', 'Coaching Staff & Pathway Leadership', 'Mentor assistant coaches and align youth-to-pro technical development standards.', 20, '2019-07-22 10:24:00', '2019-07-30 15:30:00'),
('Head Coach', 'Athlete Welfare & Interdisciplinary Sync', 'Coordinate closely with sports doctors, physios, and S&C staff on injury prevention and load.', 15, '2019-07-22 10:26:00', '2019-07-30 15:30:00'),
('Operations Manager', 'Daily Facility & Workplace Operations', 'Ensure training centers, offices, and athletic venues operate safely, cleanly, and within SLAs.', 35, '2020-02-10 09:40:00', '2020-02-18 14:15:00'),
('Operations Manager', 'Vendor Procurement & Logistics Control', 'Manage US supplier contracts, equipment inventory, and cost-effective procurement workflows.', 25, '2020-02-10 09:42:00', '2020-02-18 14:15:00'),
('Operations Manager', 'OSHA Safety & Emergency Preparedness', 'Enforce OSHA workplace standards, emergency drills, and facility compliance audits.', 25, '2020-02-10 09:44:00', '2020-02-18 14:15:00'),
('Operations Manager', 'Process Automation & Operational Reporting', 'Standardize SOPs and deliver monthly operational KPI dashboards to executive leadership.', 15, '2020-02-10 09:46:00', '2020-02-18 14:15:00'),
('Sports Doctor', 'Athlete Clinical Diagnosis & Care', 'Provide evidence-based medical evaluation, acute injury care, and preventative health screening.', 35, '2020-09-14 11:10:00', '2020-09-21 16:45:00'),
('Sports Doctor', 'Return-to-Play Medical Clearance', 'Govern objective medical clearance protocols to safeguard long-term athlete health.', 25, '2020-09-14 11:12:00', '2020-09-21 16:45:00'),
('Sports Doctor', 'HIPAA, Anti-Doping & Clinical Compliance', 'Maintain strict USADA/WADA anti-doping compliance, concussion protocols, and HIPAA EHR security.', 25, '2020-09-14 11:14:00', '2020-09-21 16:45:00'),
('Sports Doctor', 'Multidisciplinary Medical Leadership', 'Lead case conferences with physiotherapists, S&C coaches, and coaching staff.', 15, '2020-09-14 11:16:00', '2020-09-21 16:45:00'),
('Finance Manager', 'Annual Budgeting & Financial Forecasting', 'Lead departmental budget planning, rolling cash-flow forecasts, and variance analysis.', 35, '2021-01-19 09:40:00', '2021-01-27 15:20:00'),
('Finance Manager', 'US GAAP Reporting & Month-End Close', 'Deliver accurate, timely monthly and annual financial statements compliant with US GAAP.', 30, '2021-01-19 09:42:00', '2021-01-27 15:20:00'),
('Finance Manager', 'Internal Controls, Audit & Tax Readiness', 'Maintain strong internal financial controls, external audit readiness, and federal/state filings.', 20, '2021-01-19 09:44:00', '2021-01-27 15:20:00'),
('Finance Manager', 'Treasury & Vendor Payment Governance', 'Optimize working capital, expense approvals, and vendor payment accuracy.', 15, '2021-01-19 09:46:00', '2021-01-27 15:20:00'),
('Physiotherapist', 'Injury Rehabilitation & Treatment Delivery', 'Execute individualized manual therapy and progressive rehab plans to restore athlete function.', 35, '2021-06-21 10:40:00', '2021-06-29 14:40:00'),
('Physiotherapist', 'Musculoskeletal Screening & Prevention', 'Conduct preseason movement screens and corrective prehab to reduce non-contact injuries.', 25, '2021-06-21 10:42:00', '2021-06-29 14:40:00'),
('Physiotherapist', 'Clinical Documentation & Outcomes Tracking', 'Maintain timely HIPAA-compliant SOAP notes and objective functional recovery benchmarks.', 25, '2021-06-21 10:44:00', '2021-06-29 14:40:00'),
('Physiotherapist', 'Performance Team Integration', 'Collaborate daily with sports doctors and S&C coaches on modified training transitions.', 15, '2021-06-21 10:46:00', '2021-06-29 14:40:00'),
('Team Manager', 'Team Logistics, Travel & Camp Operations', 'Coordinate domestic and international team travel, lodging, meals, and practice schedules.', 35, '2022-04-11 09:40:00', '2022-04-19 15:10:00'),
('Team Manager', 'League Registration & Roster Compliance', 'Manage player eligibility, governing body registrations, waivers, and matchday paperwork.', 25, '2022-04-11 09:42:00', '2022-04-19 15:10:00'),
('Team Manager', 'Team Equipment & Budget Administration', 'Track team gear inventory, per-diem disbursements, and travel expense reconciliations.', 25, '2022-04-11 09:44:00', '2022-04-19 15:10:00'),
('Team Manager', 'Athlete Support & Stakeholder Liaison', 'Serve as primary operational liaison among athletes, coaches, families, and league staff.', 15, '2022-04-11 09:46:00', '2022-04-19 15:10:00'),
('HR Executive', 'End-to-End Recruitment Coordination', 'Source candidates, schedule structured interviews, and maintain responsive applicant communication.', 30, '2022-10-17 10:10:00', '2022-10-24 16:00:00'),
('HR Executive', 'US Onboarding & I-9 Verification', 'Execute seamless new-hire onboarding, Form I-9 verification, and SafeSport background checks.', 30, '2022-10-17 10:12:00', '2022-10-24 16:00:00'),
('HR Executive', 'HRIS Records, Attendance & Leave Support', 'Maintain accurate employee master data, PTO balances, and attendance audit readiness.', 25, '2022-10-17 10:14:00', '2022-10-24 16:00:00'),
('HR Executive', 'Employee Relations & HR Administration', 'Resolve day-to-day employee inquiries and coordinate engagement and training logistics.', 15, '2022-10-17 10:16:00', '2022-10-24 16:00:00'),
('Coach', 'Technical & Tactical Session Delivery', 'Plan and lead structured daily practice sessions aligned with the Head Coach curriculum.', 35, '2023-03-13 09:40:00', '2023-03-20 14:50:00'),
('Coach', 'Individual Athlete Skill Progression', 'Track player skill benchmarks, deliver video feedback, and manage Individual Development Plans.', 30, '2023-03-13 09:42:00', '2023-03-20 14:50:00'),
('Coach', 'Matchday Preparation & Sideline Support', 'Prepare positional scouting briefs and execute tactical instructions during competitions.', 20, '2023-03-13 09:44:00', '2023-03-20 14:50:00'),
('Coach', 'SafeSport Conduct & Athlete Mentoring', 'Model positive sportsmanship, SafeSport boundaries, and academic-athletic accountability.', 15, '2023-03-13 09:46:00', '2023-03-20 14:50:00'),
('Strength & Conditioning Coach', 'Periodized Strength & Conditioning Design', 'Build evidence-based strength, power, speed, and energy-system training blocks.', 35, '2023-08-21 10:25:00', '2023-08-29 15:45:00'),
('Strength & Conditioning Coach', 'Workload Monitoring & Readiness Testing', 'Track GPS/RPE training loads and conduct periodic combine testing to optimize peak readiness.', 30, '2023-08-21 10:27:00', '2023-08-29 15:45:00'),
('Strength & Conditioning Coach', 'Injury Mitigation & Return-to-Load', 'Bridge late-stage physiotherapy rehab back into full-intensity sport demands safely.', 20, '2023-08-21 10:29:00', '2023-08-29 15:45:00'),
('Strength & Conditioning Coach', 'Weight Room Safety & Recovery Education', 'Maintain NSCA/CSCS equipment safety standards and educate athletes on sleep and hydration.', 15, '2023-08-21 10:31:00', '2023-08-29 15:45:00'),
('Event Manager', 'Tournament & Event Project Planning', 'Deliver end-to-end event timelines, run-of-show schedules, and multi-venue readiness plans.', 35, '2024-02-12 09:40:00', '2024-02-19 16:15:00'),
('Event Manager', 'Venue Operations, Permitting & Safety', 'Secure US municipal permits, ADA accessibility, crowd security, and medical standby coverage.', 25, '2024-02-12 09:42:00', '2024-02-19 16:15:00'),
('Event Manager', 'Event Budget & Sponsor Activation', 'Control event P&L within approved budgets and deliver contracted sponsor visibility.', 25, '2024-02-12 09:44:00', '2024-02-19 16:15:00'),
('Event Manager', 'Participant Experience & Post-Event Review', 'Achieve high athlete/fan satisfaction and conduct structured post-event retrospectives.', 15, '2024-02-12 09:46:00', '2024-02-19 16:15:00'),
('Payroll Executive', 'Bi-Weekly US Payroll Processing', 'Process accurate, on-time US payroll cycles including regular wages, overtime, and stipends.', 35, '2024-09-16 10:10:00', '2024-09-24 15:30:00'),
('Payroll Executive', 'Federal, State & Local Tax Compliance', 'Ensure accurate IRS Form 941/W-2 filings, multi-state withholdings, and FICA remittances.', 30, '2024-09-16 10:12:00', '2024-09-24 15:30:00'),
('Payroll Executive', 'Benefits, 401(k) & Deduction Reconciliation', 'Reconcile health insurance premiums, 401(k) deferrals, and garnishments every pay period.', 20, '2024-09-16 10:14:00', '2024-09-24 15:30:00'),
('Payroll Executive', 'Payroll Audit Trail & Employee Support', 'Resolve pay inquiries promptly and maintain audit-ready general ledger payroll reconciliations.', 15, '2024-09-16 10:16:00', '2024-09-24 15:30:00'),
('Referee', 'Rule Enforcement & Match Officiating', 'Apply official US governing-body rules consistently, impartially, and decisively in every match.', 40, '2025-04-14 09:40:00', '2025-04-22 14:30:00'),
('Referee', 'Match Administration & Disciplinary Reporting', 'Submit accurate match sheets, incident logs, and disciplinary reports within league deadlines.', 25, '2025-04-14 09:42:00', '2025-04-22 14:30:00'),
('Referee', 'Fitness, Mechanics & Certification Readiness', 'Maintain required US officiating license, annual fitness benchmarks, and rule-exam scores.', 20, '2025-04-14 09:44:00', '2025-04-22 14:30:00'),
('Referee', 'Game Control, De-escalation & SafeSport', 'Manage player/coach conduct professionally and enforce athlete safety and SafeSport rules.', 15, '2025-04-14 09:46:00', '2025-04-22 14:30:00');

INSERT INTO kra_details (fk_kra_sheet_id, functions, objective, weightage, created_date, updated_date, is_delete)
SELECT m.kra_sheet_id, f.functions, f.objective, f.weightage, f.created_date, f.updated_date, 0
FROM tmp_kra_functions f
JOIN tmp_kra_sheet_map m ON m.desg_name = f.desg_name
WHERE NOT EXISTS (
    SELECT 1 FROM kra_details kd
    WHERE kd.fk_kra_sheet_id = m.kra_sheet_id
      AND CONVERT(kd.functions USING utf8mb4) COLLATE utf8mb4_unicode_ci = f.functions
      AND kd.is_delete = 0
);

DROP TEMPORARY TABLE IF EXISTS tmp_kra_func_map;
CREATE TEMPORARY TABLE tmp_kra_func_map (
    kra_details_id INT NOT NULL PRIMARY KEY,
    kra_sheet_id   INT NOT NULL,
    desg_name      VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    functions      VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
);

INSERT INTO tmp_kra_func_map (kra_details_id, kra_sheet_id, desg_name, functions)
SELECT kd.kra_details_id, m.kra_sheet_id, m.desg_name, f.functions
FROM kra_details kd
JOIN tmp_kra_sheet_map m ON m.kra_sheet_id = kd.fk_kra_sheet_id
JOIN tmp_kra_functions f ON f.desg_name = m.desg_name AND CONVERT(kd.functions USING utf8mb4) COLLATE utf8mb4_unicode_ci = f.functions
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
    NOW(), NOW(), 0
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
CREATE TEMPORARY TABLE tmp_hrms_holidays (h_date DATE, h_title VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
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
       '2021-12-01 10:00:00', @admin_id, @admin_id, 1
FROM tmp_hrms_holidays h
WHERE NOT EXISTS (SELECT 1 FROM holiday_master hm WHERE hm.hldm_date = h.h_date)
GROUP BY h.h_date;

-- ============================================================================
-- Resignation Reasons & Sub-Reasons (Master Data)
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO resignation_reasons (title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT t.title, @admin_id, @admin_id, t.created_date, t.created_date, 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS title, '2018-03-15 09:00:00' AS created_date UNION ALL
    SELECT 'Compensation & Benefits', '2018-07-22 10:00:00' UNION ALL
    SELECT 'Work-Life Balance', '2019-01-10 11:00:00' UNION ALL
    SELECT 'Relocation & Geography', '2019-06-05 12:00:00' UNION ALL
    SELECT 'Health & Wellness', '2019-11-30 13:00:00' UNION ALL
    SELECT 'Education & Training', '2020-04-15 14:00:00' UNION ALL
    SELECT 'Job Role & Satisfaction', '2020-09-20 15:00:00' UNION ALL
    SELECT 'Management & Leadership', '2021-02-10 16:00:00' UNION ALL
    SELECT 'Sports Industry Specific', '2021-08-05 17:00:00' UNION ALL
    SELECT 'Retirement', '2022-01-20 09:00:00' UNION ALL
    SELECT 'Work Environment & Culture', '2022-07-15 10:00:00' UNION ALL
    SELECT 'Personal Reasons', '2023-03-10 11:00:00'
) t
WHERE NOT EXISTS (SELECT 1 FROM resignation_reasons rr WHERE rr.title = t.title AND rr.is_delete = 0);

INSERT INTO resignation_sub_reasons (resign_reason_id, title, created_by, updated_by, created_date, updated_date, is_delete, status)
SELECT rr.id, t.sub_title, @admin_id, @admin_id, t.created_date, t.created_date, 0, 1
FROM (
    SELECT 'Career Advancement & Growth' AS reason_title, 'Better career growth opportunity' AS sub_title, '2018-03-16 09:15:00' AS created_date UNION ALL
    SELECT 'Career Advancement & Growth', 'Higher position / promotion elsewhere', '2018-03-17 09:30:00' UNION ALL
    SELECT 'Career Advancement & Growth', 'Professional development & skill growth', '2018-03-18 09:45:00' UNION ALL
    SELECT 'Compensation & Benefits', 'Better salary offer', '2018-07-23 10:15:00' UNION ALL
    SELECT 'Compensation & Benefits', 'Improved benefits package', '2018-07-24 10:30:00' UNION ALL
    SELECT 'Compensation & Benefits', 'Compensation not meeting expectations', '2018-07-25 10:45:00' UNION ALL
    SELECT 'Work-Life Balance', 'Seeking better work-life balance', '2019-01-11 11:15:00' UNION ALL
    SELECT 'Work-Life Balance', 'Personal / family commitments', '2019-01-12 11:30:00' UNION ALL
    SELECT 'Work-Life Balance', 'Commute too long', '2019-01-13 11:45:00' UNION ALL
    SELECT 'Relocation & Geography', 'Relocating to another city / state', '2019-06-06 12:15:00' UNION ALL
    SELECT 'Relocation & Geography', 'Spouse or partner job relocation', '2019-06-07 12:30:00' UNION ALL
    SELECT 'Relocation & Geography', 'Moving closer to family', '2019-06-08 12:45:00' UNION ALL
    SELECT 'Health & Wellness', 'Personal health reasons', '2019-12-01 13:15:00' UNION ALL
    SELECT 'Health & Wellness', 'Family medical needs', '2019-12-02 13:30:00' UNION ALL
    SELECT 'Health & Wellness', 'Stress-related health concerns', '2019-12-03 13:45:00' UNION ALL
    SELECT 'Education & Training', 'Pursuing further education', '2020-04-16 14:15:00' UNION ALL
    SELECT 'Education & Training', 'Professional certification / licensing', '2020-04-17 14:30:00' UNION ALL
    SELECT 'Education & Training', 'Career change to a different field', '2020-04-18 14:45:00' UNION ALL
    SELECT 'Job Role & Satisfaction', 'Job role not as expected', '2020-09-21 15:15:00' UNION ALL
    SELECT 'Job Role & Satisfaction', 'Lack of new challenges', '2020-09-22 15:30:00' UNION ALL
    SELECT 'Job Role & Satisfaction', 'Limited scope of responsibilities', '2020-09-23 15:45:00' UNION ALL
    SELECT 'Management & Leadership', 'Issues with management / leadership', '2021-02-11 16:15:00' UNION ALL
    SELECT 'Management & Leadership', 'Lack of recognition / appreciation', '2021-02-12 16:30:00' UNION ALL
    SELECT 'Management & Leadership', 'Poor relationship with supervisor', '2021-02-13 16:45:00' UNION ALL
    SELECT 'Sports Industry Specific', 'End of sports season / contract', '2021-08-06 17:15:00' UNION ALL
    SELECT 'Sports Industry Specific', 'Athlete retirement / career transition', '2021-08-07 17:30:00' UNION ALL
    SELECT 'Sports Industry Specific', 'Team restructuring / organizational changes', '2021-08-08 17:45:00' UNION ALL
    SELECT 'Sports Industry Specific', 'League or conference realignment', '2021-08-09 18:00:00' UNION ALL
    SELECT 'Sports Industry Specific', 'Coaching career change', '2021-08-10 18:15:00' UNION ALL
    SELECT 'Retirement', 'Retirement from workforce', '2022-01-21 09:15:00' UNION ALL
    SELECT 'Retirement', 'Early retirement', '2022-01-22 09:30:00' UNION ALL
    SELECT 'Work Environment & Culture', 'Unhealthy work environment', '2022-07-16 10:15:00' UNION ALL
    SELECT 'Work Environment & Culture', 'Company culture mismatch', '2022-07-17 10:30:00' UNION ALL
    SELECT 'Work Environment & Culture', 'Lack of flexible work arrangements', '2022-07-18 10:45:00' UNION ALL
    SELECT 'Personal Reasons', 'Personal reasons', '2023-03-11 11:15:00' UNION ALL
    SELECT 'Personal Reasons', 'Starting own business / entrepreneurship', '2023-03-12 11:30:00' UNION ALL
    SELECT 'Personal Reasons', 'Sabbatical / career break', '2023-03-13 11:45:00'
) t
JOIN resignation_reasons rr ON rr.title = t.reason_title AND rr.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM resignation_sub_reasons rsr WHERE rsr.resign_reason_id = rr.id AND rsr.title = t.sub_title AND rsr.is_delete = 0);

-- ============================================================================
-- Practical Tasks (Master Data) - one per designation
-- US employment and SDL sports industry terminology
-- ============================================================================
INSERT INTO practical_task (desg_id, pract_name, pract_desc, pract_duration, created_by, updated_by, created_date, is_delete)
SELECT ud.desg_id, t.pract_name, t.pract_desc, t.pract_duration, @admin_id, @admin_id, t.created_date, 0
FROM (
    SELECT 'CEO / Managing Director' AS desg_name, 'Strategic Leadership Assessment' AS pract_name,
           'Objective: Develop a comprehensive 5-year organizational strategic plan for the SDL sports organization. Responsibilities include defining long-term vision, setting budgetary targets, establishing key performance indicators (KPIs), and aligning stakeholder communication across executive leadership, department heads, and board members. The candidate must conduct a SWOT analysis, identify growth opportunities in the sports market, and produce a board-ready strategic roadmap. Expected deliverables: (1) 5-year strategic plan document, (2) annual operating budget framework, (3) KPI dashboard design, (4) stakeholder communication plan. Evaluation criteria: strategic clarity, financial feasibility, stakeholder alignment, risk assessment quality, and presentation readiness.' AS pract_desc,
           '4 weeks' AS pract_duration, '2018-05-10 09:00:00' AS created_date UNION ALL
    SELECT 'General Manager', 'Operations Review & Planning',
           'Objective: Review current organizational operations and create an operational improvement plan covering staffing, facilities, and vendor management for SDL sports operations. Responsibilities include auditing existing operational workflows, identifying bottlenecks in event and facility management, evaluating vendor contracts, and proposing staffing optimizations. The candidate must produce a current-state assessment, gap analysis, and future-state operational model. Expected deliverables: (1) operations audit report, (2) gap analysis with root-cause findings, (3) revised staffing model, (4) vendor performance scorecard, (5) 12-month operational improvement roadmap. Evaluation criteria: depth of operational insight, actionability of recommendations, cost-benefit analysis, implementation timeline, and alignment with organizational goals.' AS pract_desc,
           '3 weeks' AS pract_duration, '2018-08-14 10:00:00' AS created_date UNION ALL
    SELECT 'Operations Manager', 'Facility Management Plan',
           'Objective: Create a comprehensive facility operations and maintenance plan for SDL sports venues and training centers. Responsibilities include inventorying facility assets, scheduling preventive maintenance, managing venue utilization, ensuring safety compliance, and coordinating with groundskeeping and security teams. The candidate must address emergency response procedures, accessibility standards, and sustainability initiatives. Expected deliverables: (1) facility asset inventory, (2) preventive maintenance schedule, (3) venue utilization calendar, (4) safety and compliance checklist, (5) emergency response plan, (6) sustainability and energy-efficiency recommendations. Evaluation criteria: completeness of asset tracking, maintenance scheduling logic, regulatory compliance coverage, emergency preparedness, and cost-effectiveness.' AS pract_desc,
           '3 weeks' AS pract_duration, '2019-02-20 11:00:00' AS created_date UNION ALL
    SELECT 'HR Manager', 'Recruitment & Onboarding Strategy',
           'Objective: Design an end-to-end recruitment and onboarding process for athletic and administrative staff within the SDL sports organization. Responsibilities include workforce planning, job description development, sourcing strategy, interview structuring, offer management, and new-hire onboarding program design. The candidate must address diversity hiring, compliance with US labor laws, and integration with existing HRIS systems. Expected deliverables: (1) annual recruitment plan, (2) standardized job description templates, (3) interview guide and scoring rubric, (4) offer letter template, (5) 90-day onboarding program, (6) HRIS onboarding workflow. Evaluation criteria: comprehensiveness of hiring process, legal compliance, candidate experience focus, onboarding structure, and scalability across departments.' AS pract_desc,
           '2 weeks' AS pract_duration, '2019-09-05 12:00:00' AS created_date UNION ALL
    SELECT 'HR Executive', 'Employee Records Audit',
           'Objective: Conduct a comprehensive audit of employee files ensuring compliance with US labor laws and proper documentation standards. Responsibilities include reviewing personnel files for completeness, verifying I-9 and work authorization documents, checking benefits enrollment records, tracking performance evaluations, and ensuring confidentiality compliance. The candidate must identify documentation gaps and recommend remediation steps. Expected deliverables: (1) employee file audit checklist, (2) compliance gap report, (3) missing documentation inventory, (4) remediation action plan, (5) records retention schedule, (6) confidentiality and data-security protocol. Evaluation criteria: audit thoroughness, regulatory accuracy, gap identification precision, remediation practicality, and records-management best practices.' AS pract_desc,
           '1 week' AS pract_duration, '2020-01-15 13:00:00' AS created_date UNION ALL
    SELECT 'Head Coach', 'Season Training Program',
           'Objective: Develop an annual periodized training program for an SDL sports team including conditioning, skills development, and recovery protocols. Responsibilities include assessing team fitness levels, designing macro/meso/micro training cycles, coordinating with strength and medical staff, planning competition scheduling, and monitoring athlete load management. The candidate must address injury prevention, tapering before major events, and performance tracking. Expected deliverables: (1) annual periodized training calendar, (2) weekly training session plans, (3) athlete fitness assessment battery, (4) load-monitoring system, (5) injury-prevention protocol, (6) competition peaking strategy. Evaluation criteria: training periodization logic, athlete-load balance, sport-specific relevance, integration with medical staff, and measurable performance outcomes.' AS pract_desc,
           '4 weeks' AS pract_duration, '2020-06-25 14:00:00' AS created_date UNION ALL
    SELECT 'Coach', 'Athlete Development Plan',
           'Objective: Create an individualized athlete development plan with skill assessments and progression milestones for SDL athletes. Responsibilities include conducting baseline skill testing, identifying individual strengths and weaknesses, setting short- and long-term development goals, designing position-specific drills, and tracking progress through measurable benchmarks. The candidate must address mental skills development, nutrition guidance, and academic/life balance for student-athletes. Expected deliverables: (1) baseline skill assessment report, (2) individualized development goals, (3) position-specific drill library, (4) progression milestone tracker, (5) monthly progress review template, (6) athlete self-assessment tool. Evaluation criteria: assessment rigor, goal SMARTness, drill relevance, progress-tracking clarity, and holistic athlete development focus.' AS pract_desc,
           '2 weeks' AS pract_duration, '2020-12-10 15:00:00' AS created_date UNION ALL
    SELECT 'Team Manager', 'Team Logistics & Travel Plan',
           'Objective: Plan team travel, accommodation, and logistics for SDL away games and tournaments. Responsibilities include transportation booking, hotel contracting, meal planning, equipment management, travel budgeting, and itinerary coordination. The candidate must address travel policy compliance, emergency contingency planning, and athlete rest/recovery during travel. Expected deliverables: (1) comprehensive travel itinerary, (2) transportation and lodging contracts, (3) travel budget breakdown, (4) equipment and gear checklist, (5) emergency contingency plan, (6) athlete travel well-being protocol. Evaluation criteria: logistical completeness, budget adherence, contingency readiness, athlete comfort considerations, and policy compliance.' AS pract_desc,
           '2 weeks' AS pract_duration, '2021-03-30 16:00:00' AS created_date UNION ALL
    SELECT 'Event Manager', 'Tournament Operations Plan',
           'Objective: Develop a complete event operations plan for an SDL sports tournament including scheduling, staffing, and safety management. Responsibilities include venue booking, competition scheduling, official and volunteer recruitment, ticketing and access control, medical services coordination, and sponsor activation. The candidate must address crowd management, emergency response, and post-event evaluation. Expected deliverables: (1) tournament master schedule, (2) staffing and volunteer roster, (3) venue layout and flow plan, (4) safety and medical plan, (5) sponsorship activation matrix, (6) post-event evaluation report template. Evaluation criteria: operational detail, scheduling efficiency, safety coverage, sponsor integration, and event-success measurement framework.' AS pract_desc,
           '3 weeks' AS pract_duration, '2021-08-18 09:15:00' AS created_date UNION ALL
    SELECT 'Referee', 'Game Officiating Assessment',
           'Objective: Demonstrate rule application and game management through simulated match officiating scenarios relevant to SDL sports. Responsibilities include studying current rulebooks, positioning and movement mechanics, communication with players and coaches, decision-making under pressure, and match report documentation. The candidate must address conflict resolution, consistency in calls, and use of technology-assisted officiating where applicable. Expected deliverables: (1) rulebook proficiency assessment, (2) simulated game officiating performance, (3) communication and signals checklist, (4) decision-consistency log, (5) match report samples, (6) self-evaluation and improvement plan. Evaluation criteria: rule knowledge accuracy, positioning mechanics, communication clarity, decision consistency, and professionalism under pressure.' AS pract_desc,
           '1 week' AS pract_duration, '2022-01-28 10:15:00' AS created_date UNION ALL
    SELECT 'Sports Doctor', 'Injury Prevention Protocol',
           'Objective: Design an injury prevention and medical screening protocol for SDL athletes. Responsibilities include conducting pre-participation physical exams, identifying sport-specific injury risks, creating screening protocols, establishing return-to-play criteria, and coordinating with athletic trainers and physical therapists. The candidate must address concussion management, cardiac screening, and medical documentation standards. Expected deliverables: (1) pre-participation examination form, (2) sport-specific injury-risk assessment, (3) screening and monitoring protocol, (4) return-to-play decision algorithm, (5) concussion management guideline, (6) medical documentation template. Evaluation criteria: clinical thoroughness, evidence-based approach, athlete-safety focus, inter-professional collaboration, and documentation quality.' AS pract_desc,
           '3 weeks' AS pract_duration, '2022-06-15 11:15:00' AS created_date UNION ALL
    SELECT 'Physiotherapist', 'Rehabilitation Program',
           'Objective: Create a post-injury rehabilitation and return-to-play program for SDL athletes. Responsibilities include conducting initial assessments, designing progressive rehabilitation exercises, establishing milestone-based progression criteria, coordinating with physicians and strength coaches, and documenting outcomes. The candidate must address sport-specific functional testing, pain management, and psychological readiness for return to competition. Expected deliverables: (1) initial rehabilitation assessment template, (2) progressive exercise protocol, (3) milestone-based progression tracker, (4) sport-specific functional testing battery, (5) return-to-play clearance criteria, (6) patient education materials. Evaluation criteria: assessment quality, exercise appropriateness, progression logic, interdisciplinary coordination, and outcome documentation.' AS pract_desc,
           '3 weeks' AS pract_duration, '2022-10-05 12:15:00' AS created_date UNION ALL
    SELECT 'Strength & Conditioning Coach', 'Conditioning Program',
           'Objective: Develop a sport-specific strength and conditioning program with testing benchmarks for SDL athletes. Responsibilities include conducting fitness assessments, designing periodized strength and conditioning cycles, prescribing load and volume parameters, monitoring recovery, and integrating with sport practice schedules. The candidate must address power, speed, endurance, mobility, and injury-reduction components. Expected deliverables: (1) fitness assessment battery, (2) periodized strength and conditioning plan, (3) load and volume prescription table, (4) athlete monitoring dashboard, (5) recovery and regeneration protocol, (6) pre/post-program comparison report. Evaluation criteria: assessment validity, program periodization, exercise selection appropriateness, monitoring rigor, and measurable performance improvements.' AS pract_desc,
           '2 weeks' AS pract_duration, '2023-02-14 13:15:00' AS created_date UNION ALL
    SELECT 'Finance Manager', 'Budget & Financial Planning',
           'Objective: Prepare an annual operating budget and financial forecast for the SDL sports organization. Responsibilities include revenue forecasting, expense categorization, capital expenditure planning, cash-flow management, variance analysis, and financial reporting to executive leadership. The candidate must address funding sources, sponsorship revenue, ticket sales projections, and compliance with nonprofit/tax regulations where applicable. Expected deliverables: (1) annual operating budget, (2) revenue forecast model, (3) expense breakdown by department, (4) capital expenditure plan, (5) cash-flow projection, (6) monthly financial reporting package. Evaluation criteria: budget realism, forecasting accuracy, expense control logic, reporting clarity, and financial-governance alignment.' AS pract_desc,
           '3 weeks' AS pract_duration, '2023-07-22 14:15:00' AS created_date UNION ALL
    SELECT 'Payroll Executive', 'Payroll Processing & Compliance',
           'Objective: Process monthly payroll including tax deductions, benefits administration, and compliance reporting for SDL staff. Responsibilities include time and attendance reconciliation, salary and wage calculations, tax withholding (federal/state/local), benefits deductions, direct-deposit processing, and payroll tax filing. The candidate must address FLSA compliance, record-keeping requirements, and confidentiality of employee compensation data. Expected deliverables: (1) payroll processing calendar, (2) time-and-attendance reconciliation report, (3) payroll register with tax calculations, (4) benefits deduction summary, (5) payroll tax filing checklist, (6) payroll confidentiality and records-retention policy. Evaluation criteria: calculation accuracy, regulatory compliance, timeliness, record completeness, and data-security awareness.' AS pract_desc,
           '2 weeks' AS pract_duration, '2023-11-30 15:15:00'
) t
JOIN user_desg ud ON CONVERT(ud.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.desg_name AND ud.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM practical_task pt WHERE pt.desg_id = ud.desg_id AND pt.pract_name = t.pract_name AND pt.is_delete = 0);

-- ============================================================================
-- SECTION 3: MAIN DYNAMIC DATA LOAD PROCEDURE
-- ============================================================================
DROP PROCEDURE IF EXISTS sp_load_sdl_hrms_data;
DELIMITER $$

CREATE PROCEDURE sp_load_sdl_hrms_data()
BEGIN
    DECLARE v_done INT DEFAULT 0;
    DECLARE v_emp_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_first VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_last VARCHAR(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_gender VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_dob DATE;
    DECLARE v_contact VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_dept_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_desg_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_join_date DATE;
    DECLARE v_gross INT;
    DECLARE v_bank VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_ifsc VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_pan VARCHAR(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_exp INT;
    DECLARE v_is_mgr TINYINT;
    DECLARE v_is_resigned TINYINT;

    DECLARE v_uacc_id INT;
    DECLARE v_ext_id INT;
    DECLARE v_sal_id INT;
    DECLARE v_dept_id INT;
    DECLARE v_desg_id INT;
    DECLARE v_car_id INT;
    DECLARE v_email VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_candidate_pwd VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_uuid VARCHAR(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_interview_time TIME;
    DECLARE v_written_time TIME;
    DECLARE v_practical_time TIME;
    DECLARE v_hr_time TIME;
    DECLARE v_prob_end DATE;
    DECLARE v_conf_date DATE;
    DECLARE v_cand_id INT;
    DECLARE v_canda_id INT;
    DECLARE v_cfbk_id INT;
    DECLARE v_inv_id INT;
    DECLARE v_ugrpu_id INT;
    DECLARE v_role_uid INT;
    DECLARE v_grp_id INT;
    DECLARE v_role_uuid VARCHAR(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_mgr_uacc_id INT;
    DECLARE v_leave_dt_id INT;
    DECLARE v_resign_date DATE;
    DECLARE v_lwd DATE;
    DECLARE v_resign_id INT;

    DECLARE v_loop_date DATE;
    DECLARE v_month_str VARCHAR(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_year_str VARCHAR(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE v_month_title VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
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
    DECLARE v_data_end DATE DEFAULT '2025-12-31';
    DECLARE v_created_count INT DEFAULT 0;
DECLARE v_emp_role VARCHAR(20);
DECLARE v_pw_email_id INT;
DECLARE v_pw_payroll_id INT;
DECLARE v_pw_aws_id INT;
DECLARE v_pw_hris_id INT;
DECLARE v_pw_grp_id INT;
DECLARE v_pw_share_id INT;

DECLARE cur_users CURSOR FOR
    SELECT emp_code, first_name, last_name, gender, dob, contact_no,
           dept_name, desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no, exp_years, is_manager, is_resigned, emp_role
    FROM tmp_hrms_users;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = 1;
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
    SET @sdl_batch_base = (
        SELECT COALESCE(MAX(CAST(SUBSTRING(emp_id, 6) AS UNSIGNED)), 0)
        FROM user_accounts
        WHERE emp_id REGEXP '^SDL-[0-9]+$'
    );
    DELETE FROM tmp_hrms_users;
    INSERT INTO tmp_hrms_users
        (emp_code, first_name, last_name, gender, dob, contact_no, dept_name,
         desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no,
         exp_years, is_manager, is_resigned)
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
        ELT(1 + MOD(s.seq, 5), 'Leadership & Administration','People & Culture','Sports & Technical','Medical & Performance','Finance'),
        CASE MOD(s.seq, 5)
            WHEN 0 THEN ELT(1 + MOD(s.seq, 3), 'CEO / Managing Director','General Manager','Operations Manager')
            WHEN 1 THEN ELT(1 + MOD(s.seq, 2), 'HR Manager','HR Executive')
            WHEN 2 THEN ELT(1 + MOD(s.seq, 5), 'Head Coach','Coach','Team Manager','Event Manager','Referee')
            WHEN 3 THEN ELT(1 + MOD(s.seq, 3), 'Sports Doctor','Physiotherapist','Strength & Conditioning Coach')
            ELSE ELT(1 + MOD(s.seq, 2), 'Finance Manager','Payroll Executive')
        END,
        DATE_ADD('2018-02-01', INTERVAL MOD(s.seq * 53, 2860) DAY),
        4500 + MOD(s.seq * 370, 8500),
        ELT(1 + MOD(s.seq, 5), 'Chase Bank','Bank of America','Wells Fargo','Citibank','Capital One'),
        CONCAT('US', LPAD(MOD(100000000 + s.seq * 7919, 1000000000), 9, '0')),
        CONCAT('9', LPAD(MOD(100000000 + s.seq * 7919, 1000000000), 9, '0')),
        2 + MOD(s.seq, 10), IF(MOD(s.seq, 9) = 0, 1, 0), 0
    FROM (
        SELECT @sdl_batch_base + (ones.n + tens.n * 10 + hundreds.n * 100) + 1 AS seq
        FROM (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) ones
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) tens
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) hundreds
    ) s;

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
        SET v_dept_id   = (SELECT dept_id FROM user_dept WHERE CONVERT(dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = v_dept_name AND is_delete = 0 LIMIT 1);
        SET v_desg_id   = (SELECT desg_id FROM user_desg WHERE CONVERT(desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = v_desg_name AND dept_fk_id = v_dept_id AND is_delete = 0 LIMIT 1);
        SET v_car_id    = COALESCE((SELECT car_id FROM user_career WHERE CONVERT(car_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = v_desg_name AND is_delete = 0 LIMIT 1), 1);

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
        INSERT INTO candidate (
            cand_id, cand_user_name, cand_first_name, cand_last_name, random_pwd,
            cand_applied_for, cand_resume, cand_level, cand_exp_year, cand_exp_month,
            cand_ctc, cand_email, cand_contact_no_1, cand_expectation,
            cand_interview_date, cand_taken_by, practical_taken_by, cand_comment,
            created_by, updated_by, cand_created_date, cand_updated_date, cand_is_delete,
            candidate_score, cand_marital_status, cand_gender, cand_dob, cand_notice_period, cand_address,
            offer_letter_date, document_needed, document_submitted_date, type_of_document
        ) VALUES (
            v_cand_id, LOWER(CONCAT(v_first, '_', v_last, '_', v_emp_code)), v_first, v_last, v_candidate_pwd,
            v_car_id, CONCAT(LOWER(v_first), '_', LOWER(v_last), '_resume.pdf'), 'Experienced', v_exp, 0,
            (v_gross * 10), v_email, v_contact, (v_gross * 12),
            CONCAT(DATE_SUB(v_join_date, INTERVAL (18 + MOD(v_cand_id, 12)) DAY), ' ', v_interview_time), @admin_id, @admin_id,
            CONCAT('Completed a structured selection process for ', v_desg_name, '; role fit, references and start date confirmed.'),
            @admin_id, @admin_id, CONCAT(DATE_SUB(v_join_date, INTERVAL (22 + MOD(v_cand_id, 5)) DAY), ' ', v_written_time), CONCAT(DATE_SUB(v_join_date, INTERVAL 4 DAY), ' ', v_hr_time), 0,
            80 + MOD(v_cand_id, 18), ELT(1 + MOD(v_cand_id, 3), 'Single', 'Married', 'Prefer not to say'), v_gender, v_dob, ELT(1 + MOD(v_cand_id, 3), '2 Weeks', '3 Weeks', '30 Days'), CONCAT(ELT(1 + MOD(v_cand_id, 5), 'Washington, DC', 'Arlington, VA', 'Bethesda, MD', 'Alexandria, VA', 'Silver Spring, MD'), ', USA'),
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

        SET v_mgr_uacc_id = COALESCE(
            (SELECT ua.uacc_id FROM user_accounts ua
             JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
             WHERE uae.uacc_ext_dept_id = v_dept_id AND ua.uacc_id != v_uacc_id
             ORDER BY ua.uacc_id ASC LIMIT 1),
            @admin_id
        );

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
            allow_to_show_snoflakes, created_date
        ) VALUES (
            v_ext_id, v_uacc_id, v_uuid, v_join_date, 1,
            v_exp, MOD(v_uacc_id, 12), v_conf_date,
            0, v_join_date, v_prob_end,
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
            1, CONCAT(v_join_date, ' 10:00:00')
        );

        -- --------------------------------------------------------------------
        -- D. SNOWFLAKES / PASSWORD MANAGEMENT DATA
        -- --------------------------------------------------------------------
        -- Every 5th employee owns a password group with manager as member
        SET @pw_is_group_owner = IF(MOD(v_uacc_id, 5) = 0, 1, 0);
        SET v_pw_grp_id = NULL;
        IF @pw_is_group_owner = 1 THEN
            SET v_pw_grp_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM password_group);
            INSERT INTO password_group (
                id, title, description, uacc_id, created_by, updated_by,
                created_date, updated_date, is_delete
            ) VALUES (
                v_pw_grp_id, CONCAT(v_dept_name, ' Vault'), CONCAT('Shared team credentials for ', v_dept_name),
                v_uacc_id, v_uacc_id, v_uacc_id,
                CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
            );
            INSERT INTO password_group_users (
                password_group_id, uacc_id, user_role, created_by, updated_by,
                created_date, updated_date, is_delete
            ) VALUES (
                v_pw_grp_id, v_uacc_id, 1, v_uacc_id, v_uacc_id,
                CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
            );
            IF v_mgr_uacc_id IS NOT NULL AND v_mgr_uacc_id != v_uacc_id THEN
                INSERT INTO password_group_users (
                    password_group_id, uacc_id, user_role, created_by, updated_by,
                    created_date, updated_date, is_delete
                ) VALUES (
                    v_pw_grp_id, v_mgr_uacc_id, 0, v_uacc_id, v_uacc_id,
                    CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
                );
            END IF;
        END IF;

        -- Password 1: Work Email (owned by employee)
        SET v_pw_email_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM passwords);
        INSERT INTO passwords (
            id, name, user_name, password, url, description, uacc_id, is_group_id, is_group_permission,
            favourite, created_by, updated_by, created_date, updated_date, is_delete
        ) VALUES (
            v_pw_email_id, CONCAT(v_first, ' Work Email'), v_email,
            CONCAT(UPPER(LEFT(v_first, 1)), LOWER(SUBSTRING(v_last, 1, 4)), LPAD(MOD(v_uacc_id * 7919, 1000000), 6, '0'), ELT(1 + MOD(v_uacc_id, 8), '!', '@', '#', '$', '%', '^', '&', '*'), CHAR(48 + MOD(v_uacc_id * 13, 10))),
            'https://outlook.office.com', 'Corporate Microsoft 365 email account',
            v_uacc_id, v_pw_grp_id, NULL,
            IF(MOD(v_uacc_id, 3) = 0, 1, 0), v_uacc_id, v_uacc_id,
            CONCAT(v_join_date, ' 09:00:00'), CONCAT(v_join_date, ' 09:05:00'), 0
        );

        -- Password 2: Payroll Portal
        SET v_pw_payroll_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM passwords);
        INSERT INTO passwords (
            id, name, user_name, password, url, description, uacc_id, is_group_id, is_group_permission,
            favourite, created_by, updated_by, created_date, updated_date, is_delete
        ) VALUES (
            v_pw_payroll_id, 'Payroll Portal', LOWER(CONCAT(v_first, '.', v_last)),
            CONCAT(UPPER(LEFT(v_last, 1)), LOWER(SUBSTRING(v_first, 1, 4)), LPAD(MOD(v_uacc_id * 3571, 1000000), 6, '0'), ELT(1 + MOD(v_uacc_id + 1, 8), '!', '@', '#', '$', '%', '^', '&', '*'), CHAR(48 + MOD(v_uacc_id * 17, 10))),
            'https://payroll.sdlhrms.us', 'ADP payroll and compensation portal',
            v_uacc_id, NULL, NULL,
            IF(MOD(v_uacc_id, 4) = 0, 1, 0), v_uacc_id, v_uacc_id,
            CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:10:00'), 0
        );

        -- Password 3: AWS Console
        SET v_pw_aws_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM passwords);
        INSERT INTO passwords (
            id, name, user_name, password, url, description, uacc_id, is_group_id, is_group_permission,
            favourite, created_by, updated_by, created_date, updated_date, is_delete
        ) VALUES (
            v_pw_aws_id, 'AWS Console', CONCAT('aws_', LOWER(v_first)),
            CONCAT(UPPER(LEFT(v_first, 1)), LOWER(SUBSTRING(v_last, 1, 4)), LPAD(MOD(v_uacc_id * 9973, 1000000), 6, '0'), ELT(1 + MOD(v_uacc_id + 2, 8), '!', '@', '#', '$', '%', '^', '&', '*'), CHAR(48 + MOD(v_uacc_id * 23, 10))),
            'https://console.aws.amazon.com', 'Amazon Web Services management console',
            v_uacc_id, v_pw_grp_id, NULL,
            IF(MOD(v_uacc_id, 5) = 0, 1, 0), v_uacc_id, v_uacc_id,
            CONCAT(v_join_date, ' 11:00:00'), CONCAT(v_join_date, ' 11:15:00'), 0
        );

        -- Password 4: HRIS System (managers only)
        IF v_is_mgr = 1 THEN
            SET v_pw_hris_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM passwords);
            INSERT INTO passwords (
                id, name, user_name, password, url, description, uacc_id, is_group_id, is_group_permission,
                favourite, created_by, updated_by, created_date, updated_date, is_delete
            ) VALUES (
                v_pw_hris_id, 'HRIS System', CONCAT('hris_', LOWER(v_first)),
                CONCAT(UPPER(LEFT(v_last, 1)), LOWER(SUBSTRING(v_first, 1, 4)), LPAD(MOD(v_uacc_id * 3331, 1000000), 6, '0'), ELT(1 + MOD(v_uacc_id + 3, 8), '!', '@', '#', '$', '%', '^', '&', '*'), CHAR(48 + MOD(v_uacc_id * 29, 10))),
                'https://hris.sdlhrms.us', 'Human resources information system',
                v_uacc_id, v_pw_grp_id, NULL,
                0, v_uacc_id, v_uacc_id,
                CONCAT(v_join_date, ' 12:00:00'), CONCAT(v_join_date, ' 12:10:00'), 0
            );
        END IF;

        -- Favourites records (favourite section coverage)
        IF MOD(v_uacc_id, 3) = 0 THEN
            INSERT INTO password_favourites (
                fav_password_creation_id, fav_password_group_id, fav_uacc_id, fav_status,
                created_by, updated_by, created_date, updated_date, is_delete
            ) VALUES (
                v_pw_email_id, NULL, v_uacc_id, 1, v_uacc_id, v_uacc_id,
                CONCAT(v_join_date, ' 09:00:00'), CONCAT(v_join_date, ' 09:05:00'), 0
            );
        END IF;
        IF MOD(v_uacc_id, 5) = 0 THEN
            INSERT INTO password_favourites (
                fav_password_creation_id, fav_password_group_id, fav_uacc_id, fav_status,
                created_by, updated_by, created_date, updated_date, is_delete
            ) VALUES (
                v_pw_aws_id, NULL, v_uacc_id, 1, v_uacc_id, v_uacc_id,
                CONCAT(v_join_date, ' 11:00:00'), CONCAT(v_join_date, ' 11:15:00'), 0
            );
        END IF;

        -- Share Work Email with manager (items i shared / shared with me coverage)
        IF v_mgr_uacc_id IS NOT NULL AND v_mgr_uacc_id != v_uacc_id THEN
            SET v_pw_share_id = (SELECT COALESCE(MAX(share_id), 900000) + 1 FROM password_shares);
            INSERT INTO password_shares (
                share_id, password_creation_id, password_group_id, to_uacc_id, from_uacc_id,
                password_permission, created_by, updated_by, created_date, updated_date, is_delete
            ) VALUES (
                v_pw_share_id, v_pw_email_id, NULL, v_mgr_uacc_id, v_uacc_id, 2,
                v_uacc_id, v_uacc_id, CONCAT(v_join_date, ' 09:10:00'), CONCAT(v_join_date, ' 09:10:00'), 0
            );
        END IF;

        -- Role / group: assign based on emp_role from tmp_hrms_users
        IF v_emp_role = 'HR' THEN
            SET v_grp_id    = COALESCE((SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'hr manager' AND is_delete = 0 LIMIT 1), @hr_group_id);
            SET v_role_uuid = @hr_role_uuid;
        ELSEIF v_emp_role = 'Manager' THEN
            SET v_grp_id    = COALESCE((SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'department head' AND is_delete = 0 LIMIT 1), @mgr_group_id);
            SET v_role_uuid = @mgr_role_uuid;
        ELSE
            SET v_grp_id    = @emp_group_id;
            SET v_role_uuid = @emp_role_uuid;
        END IF;

        SET v_ugrpu_id = (SELECT COALESCE(MAX(ugrpu_id), 900000) + 1 FROM user_group_users);
        INSERT INTO user_group_users (ugrpu_id, ugrpu_uacc_fk, ugrpu_ugrp_fk, description, is_delete, created_by, updated_by, created_date)
        VALUES (v_ugrpu_id, v_uacc_id, v_grp_id, 'Assigned during HRMS data load', 0, @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'));

        SET v_role_uid = (SELECT COALESCE(MAX(id), 900000) + 1 FROM new_role_users);
        INSERT INTO new_role_users (id, uuid, role_uuid, user_uuid, created_by, created_at, updated_at)
        VALUES (v_role_uid, UUID(), v_role_uuid, v_uuid, @admin_uuid, CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'));

        -- Skills
        INSERT INTO skill_user_masters (skill_id, uacc_id, experience, rating, description, status, created_by, updated_by, created_date, updated_date, is_delete)
        SELECT sm.id, v_uacc_id, v_exp,
               CASE MOD(v_uacc_id + sm.id, 5) WHEN 0 THEN '3.5' WHEN 1 THEN '4.0' WHEN 2 THEN '4.5' WHEN 3 THEN '5.0' ELSE '3.0' END,
               CONCAT('Applied ', LOWER(sm.name), ' in US-based SDL sports operations with ', v_exp, ' years of hands-on experience.'),
               1, @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
        FROM skill_masters sm WHERE sm.dep_id = v_dept_id AND sm.is_delete = 0 LIMIT 3;

        -- Resignation + Snowflake handover
        IF v_is_resigned = 1 THEN
            SET v_resign_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM resignation_master);
            INSERT INTO resignation_master (
                id, uacc_id, uacc_ext_resig_status, resign_ext_resignation_date,
                uacc_ext_resig_sys_notice_last_date, uacc_ext_resign_approver_uacc_id,
                uacc_ext_resig_approved_date, uacc_ext_resig_approve_notice_last_date,
                uacc_ext_resign_reason, uacc_ext_resign_comment, uacc_ext_last_date,
                notice_period_served, created_by, updated_by, created_date, updated_date, is_delete,
                is_activated_exit_form, add_all_pass, remove_server_access, committed_in_git,
                punch_card_return, all_hardware_return, document_provided, is_exit_form_submit
            ) VALUES (
                v_resign_id, v_uacc_id, 1, v_resign_date, v_lwd, v_mgr_uacc_id,
                DATE_ADD(v_resign_date, INTERVAL 1 DAY), v_lwd,
                '1', 'Pursuing higher studies / career growth opportunity.', v_lwd,
                1, v_uacc_id, v_mgr_uacc_id, CONCAT(v_resign_date, ' 10:00:00'), CONCAT(v_lwd, ' 18:00:00'), 0,
                1, 1, 1, 1, 1, 1, 1, 1
            );

            INSERT INTO assign_snowflakes_user (assign_uacc_id, resign_uacc_id, resign_id, status, created_by, updated_by, created_date, updated_date, is_delete)
            VALUES (v_mgr_uacc_id, v_uacc_id, v_resign_id, 1, @admin_id, @admin_id, CONCAT(v_resign_date, ' 12:00:00'), NOW(), 0);
        END IF;

        -- --------------------------------------------------------------------
        -- C. LEAVE ENTITLEMENT, APPLICATIONS & AUDIT (Year-wise 2018-2025)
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
        WHILE v_fy <= 2024 DO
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

            SET v_leave_dt_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM leave_details);
            INSERT INTO leave_details (
                id, uacc_id, start_year, end_year, total_paid_leave, total_sick_leave,
                total_probation_leave, is_probation, total_intern_leave, is_intern,
                created_by, updated_by, created_date, updated_date, is_delete
            ) VALUES (
                v_leave_dt_id, v_uacc_id, v_fy, v_fy + 1,
                @v_total_paid, @v_total_sick, @v_total_probation, @v_is_prob,
                @v_total_intern, @v_is_intern_flag,
                @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
            );

            -- Leave applications within this financial year (Apr 1 - Mar 31)
            SET @v_num_leaves = MOD(v_uacc_id + v_fy, 4);
            SET @v_leave_counter = 0;
            WHILE @v_leave_counter < @v_num_leaves DO
                SET @v_month_offset = MOD(v_uacc_id * 7 + v_fy * 11 + @v_leave_counter * 13, 12);
                SET @v_leave_start = DATE_ADD(CONCAT(v_fy, '-04-01'), INTERVAL @v_month_offset MONTH);
                SET @v_leave_start = DATE_ADD(@v_leave_start, INTERVAL MOD(v_uacc_id * 5 + @v_leave_counter, 28) DAY);

                IF @v_leave_start >= v_join_date AND @v_leave_start < IFNULL(v_lwd, '2025-12-31') AND @v_leave_start < CONCAT(v_fy + 1, '-04-01') THEN
                    SET @v_l_days = 0.5 + MOD(v_uacc_id * 7 + v_fy + @v_leave_counter, 4);
                    SET @v_l_type = IF(MOD(v_uacc_id + v_fy + @v_leave_counter, 3) = 0, 1, 2);
                    IF @v_emp_is_probation = 1 AND MOD(v_uacc_id + v_fy, 2) = 0 THEN
                        SET @v_l_type = 3;
                    END IF;
                    IF @v_emp_is_intern = 1 THEN
                        SET @v_l_type = 10;
                    END IF;

                    SET @v_l_reason = ELT(1 + MOD(v_uacc_id + v_fy + @v_leave_counter, 6),
                        'Personal time off', 'Family event', 'Medical appointment',
                        'Annual vacation', 'Rest and recovery', 'Sports event attendance');

                    SET v_leav_id = (SELECT COALESCE(MAX(leav_id), 900000) + 1 FROM leave_master);
                    INSERT INTO leave_master (
                        leav_id, leav_uacc_id, leav_reason, leav_start_date, leav_end_date,
                        leav_type, leav_primary_type, leav_no_of_days, leav_status,
                        leav_created_by, leav_updated_by, leav_created_date, leav_updated_date, leav_is_delete, leave_certificate
                    ) VALUES (
                        v_leav_id, v_uacc_id, @v_l_reason,
                        CONCAT(@v_leave_start, ' 09:00:00'),
                        CONCAT(DATE_ADD(@v_leave_start, INTERVAL FLOOR(@v_l_days) DAY), ' 17:00:00'),
                        1, @v_l_type, @v_l_days, 2,
                        v_uacc_id, v_mgr_uacc_id,
                        CONCAT(@v_leave_start, ' 09:00:00'), CONCAT(@v_leave_start, ' 09:00:00'), 0, ''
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
                        v_mgr_uacc_id, CONCAT(@v_leave_start, ' 12:00:00')
                    );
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
                CONCAT('$', 40000 + MOD(v_uacc_id * 17 + @v_we_counter, 80000)),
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
            SET @v_eq_qualification = CASE @v_eq_level
                WHEN 0 THEN ELT(1 + MOD(v_uacc_id, 6), 'High School Diploma', 'GED Certificate')
                WHEN 1 THEN ELT(1 + MOD(v_uacc_id, 8), 'Associate Degree', 'Bachelor of Science', 'Bachelor of Arts', 'Bachelor of Business Administration')
                WHEN 2 THEN ELT(1 + MOD(v_uacc_id, 6), 'Master of Business Administration', 'Master of Science', 'Master of Arts', 'Master of Education')
                ELSE ELT(1 + MOD(v_uacc_id, 3), 'Doctor of Philosophy', 'Doctor of Education', 'Juris Doctor')
            END;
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
            SET @v_eq_percentage = CONCAT(ROUND(60 + MOD(v_uacc_id * 7 + @v_eq_counter, 40), 2), '%');

            SET @v_eq_id = (SELECT COALESCE(MAX(edu_id), 900000) + 1 FROM education_qualification_mstr);
            INSERT INTO education_qualification_mstr (
                edu_id, uacc_id, qualification, university, passing_year, percentage,
                cand_id
            ) VALUES (
                @v_eq_id, v_uacc_id,
                CONCAT(@v_eq_qualification, ' - ', @v_eq_specialization),
                @v_eq_university,
                @v_eq_passing_year,
                @v_eq_percentage,
                v_cand_id
            );
            SET @v_eq_counter = @v_eq_counter + 1;
        END WHILE;

        -- --------------------------------------------------------------------
        -- D. SALARY, APPRAISALS, 5 YEARS OF PAYSLIP DATA & MONTHLY TDS
        -- --------------------------------------------------------------------
        SET v_prev_gross = v_gross;
        SET v_appr_year  = YEAR(v_join_date) + 1;
        WHILE v_appr_year <= LEAST(YEAR(v_data_end), IFNULL(YEAR(v_lwd), YEAR(v_data_end))) DO
            SET v_new_gross = ROUND(v_prev_gross * 1.10);
            SET v_spap_id   = (SELECT COALESCE(MAX(spap_id), 900000) + 1 FROM salary_performance_appraisal);

            INSERT INTO salary_performance_appraisal (
                spap_id, spap_uacc_id, spap_old_salary, spap_increment_type,
                spap_new_salary, spap_increment_amount, spap_increment_percentage,
                spap_applicable_date, spap_next_increment_date, spap_description,
                spap_created_date, spap_created_by, spap_updated_by, spap_is_active
            ) VALUES (
                v_spap_id, v_uacc_id, v_prev_gross, 1,
                v_new_gross, (v_new_gross - v_prev_gross), 10,
                CONCAT(v_appr_year, '-04-01 00:00:00'), CONCAT(v_appr_year + 1, '-03-31 00:00:00'),
                CONCAT('Annual Performance Appraisal - April ', v_appr_year),
                CONCAT(v_appr_year, '-04-01 10:00:00'), @admin_id, @admin_id, 1
            );

            SET v_prev_gross = v_new_gross;
            SET v_appr_year  = v_appr_year + 1;
        END WHILE;

        SET v_basic = ROUND(v_prev_gross * 0.50);
        SET v_hra   = ROUND(v_prev_gross * 0.20);
        SET v_lta   = ROUND(v_prev_gross * 0.025);
        SET v_conv  = 1600;
        SET v_med   = 1250;
        SET v_spec  = GREATEST(0, v_prev_gross - (v_basic + v_hra + v_lta + v_conv + v_med));
        SET v_pf    = LEAST(ROUND(v_basic * 0.12), 1800);
        SET v_pt    = 200;
        SET v_net   = v_prev_gross - (v_pf + v_pt);
        SET v_ctc   = (v_prev_gross + v_pf) * 12;

        SET v_sal_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM user_account_salary);
        INSERT INTO user_account_salary (
            id, uacc_id, uc_ctc, uc_gross, uc_basic, uc_hra, uc_lta,
            uc_conveyance_allowance, uc_medical_allowance, uc_special_allowance,
            uc_performance_allowance, uc_employee_pf, uc_employer_pf, uc_pt,
            uc_empolyee_esic, uc_employer_esic, uc_net_amount, is_esic_emp,
            created_by, updated_by, created_date, updated_date, is_delete
        ) VALUES (
            v_sal_id, v_uacc_id, v_ctc, v_prev_gross, v_basic, v_hra, v_lta,
            v_conv, v_med, v_spec, '0', v_pf, v_pf, v_pt, '0', '0', v_net, 1,
            @admin_id, @admin_id, NOW(), NOW(), 0
        );
        UPDATE user_accounts_extrainfo SET uacc_ext_salary = v_prev_gross WHERE uacc_id = v_uacc_id;

        -- Monthly Payslips & TDS over last 5 years
        SET v_loop_date = DATE_FORMAT(GREATEST(v_join_date, '2021-01-01'), '%Y-%m-01');
        WHILE v_loop_date < DATE_FORMAT(IFNULL(v_lwd, v_data_end), '%Y-%m-01') DO
            SET v_month_str   = DATE_FORMAT(v_loop_date, '%m');
            SET v_year_str    = DATE_FORMAT(v_loop_date, '%Y');
            SET v_month_title = DATE_FORMAT(v_loop_date, '%M-%Y');

            -- Appraisals take effect each April, matching the appraisal rows
            -- inserted above.  Do not use the employee's joining anniversary
            -- here or the payslip amount would disagree with the salary history.
            SET v_years_completed = GREATEST(0,
                YEAR(v_loop_date) - YEAR(v_join_date) - IF(MONTH(v_loop_date) < 4, 1, 0)
            );
            SET v_cur_gross = ROUND(v_gross * POW(1.10, v_years_completed));
            SET v_basic = ROUND(v_cur_gross * 0.50);
            SET v_hra   = ROUND(v_cur_gross * 0.20);
            SET v_lta   = ROUND(v_cur_gross * 0.025);
            SET v_conv  = 1600;
            SET v_med   = 1250;
            SET v_spec  = GREATEST(0, v_cur_gross - (v_basic + v_hra + v_lta + v_conv + v_med));
            SET v_pf    = LEAST(ROUND(v_basic * 0.12), 1800);
            SET v_pt    = 200;
            SET v_tds   = IF(v_cur_gross > 65000, ROUND((v_cur_gross - 60000) * 0.10, 2), 0.00);
            SET v_net   = v_cur_gross - (v_pf + v_pt + v_tds);
            -- Payslips display financial-year-to-date totals (April to the
            -- selected month).  An employee who joined during that financial
            -- year only accrues totals from the joining month onward.
            SET v_ytd_months = PERIOD_DIFF(
                EXTRACT(YEAR_MONTH FROM v_loop_date),
                EXTRACT(YEAR_MONTH FROM GREATEST(
                    v_join_date,
                    MAKEDATE(YEAR(v_loop_date) - IF(MONTH(v_loop_date) < 4, 1, 0), 91)
                ))
            ) + 1;

            SET v_salm_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM salary_master);
            INSERT INTO salary_master (
                id, uacc_id, salm_month_id, salm_year_id, salm_month_year_title,
                salm_employee_code, salm_employee_name, salm_employee_department,
                salm_employee_designation, salm_employee_status, salm_employee_bank,
                salm_employee_bank_account_no, salm_employee_bank_isfc_code,
                salm_employee_date_of_joining, salm_employee_pan_no,
                salm_el_opening_bal, salm_el_adjusted, salm_el_encash, salm_el_balance_c_f,
                salm_sick_balance, salm_sick_availed, salm_sick_availed_month, salm_sick_opening_bal,
                salm_atte_working_days, salm_atte_present_days, salm_atte_leave_without_pay,
                salm_ear_basic, salm_ear_conveyance, salm_ear_hra, salm_ear_lta,
                salm_ear_medical, salm_ear_special, salm_ear_perform_allow, salm_ear_perform_bonus,
                salm_ded_leave_ded, salm_ded_professional_tax, salm_ded_provident_fund,
                salm_ded_employer_provident_fund, salm_ded_employer_esic, salm_ded_employee_esic,
                salm_ded_deduction_policy_amount, salm_ded_total_ded, salm_net_amount,
                salm_earning_val, salm_total_earning, salm_gross_earning,
                salm_total_credited_amount, salm_total_basic, salm_total_hra, salm_total_lta,
                salm_total_conveyance, salm_total_medical, salm_total_special,
                salm_total_professional_tax, salm_total_provident_fund, salm_total_tds_deduction_policy_amount,
                salm_created_date, salm_slip_status, salm_uan_no, salm_current_ctc, salm_credited,
                salm_release_month_id, salm_release_year_id, salm_aws_folder, salm_aws_sal_slip
            ) VALUES (
                v_salm_id, v_uacc_id, v_month_str, v_year_str, v_month_title,
                v_emp_code, CONCAT(v_first, ' ', v_last), v_dept_name,
                v_desg_name, 'Confirm', v_bank,
                CONCAT('50100', LPAD(v_uacc_id, 9, '0')), v_ifsc,
                DATE_FORMAT(v_join_date, '%e-%b-%y'), v_pan,
                '12', '0', '0', '12',
                '6', '0', '0', '6',
                '22', '22', '0',
                v_basic, v_conv, v_hra, v_lta,
                v_med, v_spec, '0', '0',
                '0', v_pt, v_pf,
                v_pf, '0', '0',
                v_tds, (v_pf + v_pt + v_tds), v_net,
                v_net, (v_basic + v_hra + v_lta + v_conv + v_med + v_spec), v_cur_gross,
                (v_net * v_ytd_months), (v_basic * v_ytd_months), (v_hra * v_ytd_months), (v_lta * v_ytd_months),
                (v_conv * v_ytd_months), (v_med * v_ytd_months), (v_spec * v_ytd_months),
                (v_pt * v_ytd_months), (v_pf * v_ytd_months), (v_tds * v_ytd_months),
                CONCAT(LAST_DAY(v_loop_date), ' 11:30:00'), 1,
                CONCAT(LPAD(MOD(100000000000 + v_uacc_id * 3571, 1000000000000), 12, '0')),
                ((v_cur_gross + v_pf) * 12),
                DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY),
                v_month_str, v_year_str,
                -- Leave AWS keys NULL. If set, the UI calls get_aws_file (S3) and
                -- ignores local files/salary/{Y}/{m}/{uacc}-{First}-{Last}.pdf.
                NULL, NULL
            );

            INSERT INTO tds_deduction (uacc_id, tds_month_id, tds_year_id, tds_amount, created_by, updated_by, is_delete, is_updated)
            VALUES (v_uacc_id, v_month_str, v_year_str, v_tds, @admin_id, @admin_id, 0, 1);

            IF NOT EXISTS (SELECT 1 FROM salary_credited WHERE month = v_month_str AND year = v_year_str) THEN
                SET v_cred_id = (SELECT COALESCE(MAX(credited_id), 900000) + 1 FROM salary_credited);
                INSERT INTO salary_credited (credited_id, month, year, credited_applicable_date, is_credited, created_date)
                VALUES (v_cred_id, v_month_str, v_year_str, DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY), 1, CONCAT(DATE_ADD(LAST_DAY(v_loop_date), INTERVAL 5 DAY), ' 11:00:00'));
            END IF;

            SET v_loop_date = DATE_ADD(v_loop_date, INTERVAL 1 MONTH);
        END WHILE;
    END LOOP;
    CLOSE cur_users;

    -- Operational modules: working days, attendance, projects,
    -- tasks, timesheets, KRA, assets, and extra applicant pipeline.

    -- ------------------------------------------------------------------------
    -- E. MONTHLY WORKING DAYS & USER-WISE WORKING DAYS (5 YEARS)
    -- ------------------------------------------------------------------------
    SET @mwd_seq = (SELECT COALESCE(MAX(id), 900000) FROM monthly_working_days);
    INSERT INTO monthly_working_days (id, month_id, year_id, total_working_days, created_by, created_date, updated_date, is_delete)
    SELECT
        (@mwd_seq := @mwd_seq + 1), MONTH(m.dt), YEAR(m.dt), 22, @admin_id, m.dt, m.dt, 0
    FROM (
        SELECT DATE_ADD('2021-12-01', INTERVAL (t2.i*10 + t1.i) MONTH) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) t2
    ) m
    WHERE m.dt <= @sdl_data_end
      AND NOT EXISTS (SELECT 1 FROM monthly_working_days mwd WHERE mwd.month_id = MONTH(m.dt) AND mwd.year_id = YEAR(m.dt) AND mwd.is_delete = 0);

    SET @uvwd_seq = (SELECT COALESCE(MAX(id), 900000) FROM user_vise_working_days);
    INSERT INTO user_vise_working_days (id, uacc_id, uuid, month, year, total_working_days, created_at, updated_at)
    SELECT
        (@uvwd_seq := @uvwd_seq + 1), ua.uacc_id, ua.uuid, MONTH(m.dt), YEAR(m.dt), 22, m.dt, m.dt
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.emp_code
    JOIN (
        SELECT DATE_ADD('2021-12-01', INTERVAL (t2.i*10 + t1.i) MONTH) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) t2
    ) m ON m.dt >= DATE_FORMAT(t.join_date, '%Y-%m-01') AND m.dt <= @sdl_data_end
    WHERE NOT EXISTS (
        SELECT 1 FROM user_vise_working_days uv WHERE uv.uacc_id = ua.uacc_id AND uv.month = MONTH(m.dt) AND uv.year = YEAR(m.dt)
    );

    -- ------------------------------------------------------------------------
    -- F. REALISTIC RANDOMIZED 5-YEAR ATTENDANCE (~9h AVG, VARIES PER DAY/USER)
    --    in_time: 09:35-10:25 | duration: 08:30-09:35 | total_time = TIMEDIFF
    -- ------------------------------------------------------------------------
    SET @att_seq = (SELECT COALESCE(MAX(id), 900000) FROM in_out_time);
    INSERT INTO in_out_time (id, uacc_id, hrm_card_id, date, in_time, out_time, total_time, status, created_date)
    SELECT
        (@att_seq := @att_seq + 1),
        ua.uacc_id,
        ua.hrm_card_id,
        d.dt,
        t_calc.in_t,
        t_calc.out_t,
        TIMEDIFF(t_calc.out_t, t_calc.in_t),
        1,
        CONCAT(d.dt, ' 10:00:00')
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.emp_code
    JOIN (
        SELECT ADDDATE('2021-01-01', t4.i*1000 + t3.i*100 + t2.i*10 + t1.i) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t3,
             (SELECT 0 i UNION SELECT 1) t4
    ) d ON d.dt >= GREATEST(t.join_date, '2021-01-01') AND d.dt <= @sdl_data_end
    JOIN (
        SELECT
            ua2.uacc_id AS uid,
            d2.dt AS ddt,
            SEC_TO_TIME(34500 + FLOOR(RAND() * 3000)) AS in_t,
            SEC_TO_TIME(34500 + FLOOR(RAND() * 3000) + 30600 + ((ua2.uacc_id % 11) * 180) + FLOOR(RAND() * 2700)) AS out_t
        FROM user_accounts ua2
        CROSS JOIN (
            SELECT ADDDATE('2021-01-01', t4.i*1000 + t3.i*100 + t2.i*10 + t1.i) AS dt
            FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
                 (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
                 (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t3,
                 (SELECT 0 i UNION SELECT 1) t4
        ) d2
        WHERE ua2.emp_id LIKE 'SDL-%'
          AND DAYOFWEEK(d2.dt) NOT IN (1, 7)
    ) t_calc ON t_calc.uid = ua.uacc_id AND t_calc.ddt = d.dt
    WHERE DAYOFWEEK(d.dt) NOT IN (1, 7)
      AND NOT EXISTS (SELECT 1 FROM holiday_master hm WHERE hm.hldm_date = d.dt AND hm.hldm_is_active = 1);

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
        CONCAT(p.start_date, ' 10:00:00'), NOW(), 0, p.proj_code, LOWER(REPLACE(p.proj_name, ' ', '-')),
        p.client_name, @admin_id, p.budget, p.est_hours, 1, 2, 1, 35, 0, @admin_id, 1
    FROM tmp_hrms_projects p
    WHERE NOT EXISTS (SELECT 1 FROM project_master pm WHERE CONVERT(pm.project_auto_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = p.proj_code);

    SET @spr_seq = (SELECT COALESCE(MAX(id), 900000) FROM project_sprints);
    INSERT INTO project_sprints (id, project_id, sprint_name, duration, start_date, end_date, payment_release, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT (@spr_seq := @spr_seq + 1), pm.project_id, 'Core Delivery Sprint', '4 weeks', pm.project_start_date, pm.project_expected_end_date, 1, 1, @admin_id, @admin_id, NOW(), NOW(), 0
    FROM project_master pm
    JOIN tmp_hrms_projects p ON p.proj_code = pm.project_auto_id
    WHERE NOT EXISTS (SELECT 1 FROM project_sprints ps WHERE ps.project_id = pm.project_id);

    SET @pr_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_project_roles);
    INSERT INTO new_project_roles (id, uuid, project_uuid, role_name, role_description, is_default, is_active, created_by, created_at, updated_at)
    SELECT (@pr_seq := @pr_seq + 1), UUID(), pm.uuid, 'Team Member', CONCAT('Default role for ', pm.project_name), 1, 1, @admin_uuid, NOW(), NOW()
    FROM project_master pm
    JOIN tmp_hrms_projects p ON p.proj_code = pm.project_auto_id
    WHERE NOT EXISTS (SELECT 1 FROM new_project_roles npr WHERE CONVERT(npr.project_uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(pm.uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci);

    SET @pmem_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_project_members);
    INSERT INTO new_project_members (id, project_uuid, user_uuid, is_shadow, user_role, billable_rate, is_billable, is_generic, rate_applicable_date, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@pmem_seq := @pmem_seq + 1), pm.uuid, ua.uuid, 0, 0, 32.00, 1, 0,
        GREATEST(t.join_date, pm.project_start_date), 1, @admin_uuid, @admin_uuid, NOW(), NOW(), 0
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.emp_code
    JOIN project_master pm ON CONVERT(pm.project_auto_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONCAT('PRJ-00', (MOD(ua.uacc_id, 6) + 1));

    SET @pru_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_project_role_users);
    INSERT INTO new_project_role_users (id, uuid, role_uuid, project_uuid, user_uuid, created_by, created_at, updated_at)
    SELECT (@pru_seq := @pru_seq + 1), UUID(), npr.uuid, npm.project_uuid, npm.user_uuid, @admin_uuid, NOW(), NOW()
    FROM new_project_members npm
    JOIN new_project_roles npr ON CONVERT(npr.project_uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(npm.project_uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci
    JOIN user_accounts ua ON CONVERT(ua.uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(npm.user_uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci;

    SET @tsk_seq = (SELECT COALESCE(MAX(id), 900000) FROM task_masters);
    INSERT INTO task_masters (id, pro_id, project_uuid, sprint_id, uuid, name, task_description, billable_hours, estimated_hours, start_date, due_date, task_type, is_default, task_status, status, created_by, updated_by, created_date, updated_date, is_delete, is_billable)
    SELECT
        (@tsk_seq := @tsk_seq + 1), pm.project_id, pm.uuid, ps.id, UUID(),
        CONCAT('Feature Delivery - ', ua.emp_id),
        'Ongoing sprint feature development, testing, and code reviews',
        '160:00:00', '160:00:00', GREATEST(t.join_date, pm.project_start_date), pm.project_expected_end_date,
        1, 0, 1, 1, @admin_id, @admin_id, NOW(), NOW(), 0, 1
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.emp_code
    JOIN new_project_members npm ON CONVERT(npm.user_uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci
    JOIN project_master pm ON CONVERT(pm.uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(npm.project_uuid USING utf8mb4) COLLATE utf8mb4_unicode_ci
    JOIN project_sprints ps ON ps.project_id = pm.project_id
    WHERE NOT EXISTS (SELECT 1 FROM task_masters tm WHERE CONVERT(tm.name USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONCAT('Feature Delivery - ', CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci));

    SET @tau_seq = (SELECT COALESCE(MAX(id), 900000) FROM task_assign_users);
    INSERT INTO task_assign_users (id, task_id, task_uuid, from_uacc_id, to_uacc_id, from_uuid, to_uuid, billable_hours, estimated_hours, actual_hours, task_status, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@tau_seq := @tau_seq + 1), tm.id, tm.uuid, @admin_id, ua.uacc_id, @admin_uuid, ua.uuid,
        '160:00:00', '160:00:00', '40:00:00', 1, 1, @admin_id, @admin_id, NOW(), NOW(), 0
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.emp_code
    JOIN task_masters tm ON CONVERT(tm.name USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONCAT('Feature Delivery - ', CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci);

    -- Randomized Timesheets (7.5h to 8.5h daily, aligned with attendance)
    SET @ts_seq = (SELECT COALESCE(MAX(id), 900000) FROM new_task_timesheets);
    INSERT INTO new_task_timesheets (
        id, uuid, task_uuid, project_uuid, user_uuid, description, logged_date,
        start_hours, end_hours, total_hours, actual_cost, ideal_cost,
        emp_actual_cost, emp_ideal_cost, billable_cost, emp_billable_rate,
        is_billable, created_by, updated_by, created_date, updated_date, is_delete
    )
    SELECT
        (@ts_seq := @ts_seq + 1), UUID(), tm.uuid, tm.project_uuid, ua.uuid,
        'Implemented sprint tasks, code review and unit testing', io.date,
        '10:00:00',
        SEC_TO_TIME(36000 + 27000 + FLOOR(RAND() * 3600)),
        SEC_TO_TIME(27000 + FLOOR(RAND() * 3600)),
        160.00, 160.00, 20.00, 20.00, 256.00, 32.00,
        1, ua.uuid, ua.uuid, CONCAT(io.date, ' 18:30:00'), CONCAT(io.date, ' 18:30:00'), 0
    FROM in_out_time io
    JOIN user_accounts ua ON ua.uacc_id = io.uacc_id
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci
    JOIN task_masters tm ON CONVERT(tm.name USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONCAT('Feature Delivery - ', CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci)
    WHERE io.date <= @sdl_data_end;

    SET @ta_seq = (SELECT COALESCE(MAX(id), 900000) FROM timesheet_acknowledgements);
    INSERT INTO timesheet_acknowledgements (id, user_uuid, acknowledge_until_date, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@ta_seq := @ta_seq + 1), ua.uuid, LAST_DAY(DATE_SUB(@sdl_data_end, INTERVAL 1 MONTH)),
        ua.uuid, ua.uuid, NOW(), NOW(), 0
    FROM user_accounts ua
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci;

    -- ------------------------------------------------------------------------
    -- H. KRAs & USER KRA RATINGS (Yearly from joining year through 2025)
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

    INSERT INTO tmp_kra_user_years (uacc_id, kra_sheet_id, kra_year, join_date, emp_seq, till_user_date, till_manager_date, month_year, created_date)
    SELECT
        ua.uacc_id,
        km.kra_sheet_id,
        y.kra_year,
        t.join_date,
        CAST(SUBSTRING(ua.emp_id, 6) AS UNSIGNED),
        DATE_ADD(DATE(CONCAT(y.kra_year, '-12-20')), INTERVAL MOD(CAST(SUBSTRING(ua.emp_id, 6) AS UNSIGNED), 11) DAY),
        DATE_ADD(DATE(CONCAT(y.kra_year + 1, '-01-10')), INTERVAL MOD(CAST(SUBSTRING(ua.emp_id, 6) AS UNSIGNED), 15) DAY),
        DATE(CONCAT(y.kra_year, '-12-01')),
        CONCAT(y.kra_year, '-12-', LPAD(1 + MOD(CAST(SUBSTRING(ua.emp_id, 6) AS UNSIGNED), 28), 2, '0'), ' ', LPAD(9 + MOD(CAST(SUBSTRING(ua.emp_id, 6) AS UNSIGNED), 4), 2, '0'), ':00:00')
    FROM user_accounts ua
    JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
    JOIN kra_master km ON km.desg_id = uae.uacc_ext_designation AND km.is_delete = 0
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci
    JOIN (
        SELECT 2018 AS kra_year UNION ALL SELECT 2019 UNION ALL SELECT 2020 UNION ALL SELECT 2021
        UNION ALL SELECT 2022 UNION ALL SELECT 2023 UNION ALL SELECT 2024 UNION ALL SELECT 2025
    ) y ON y.kra_year >= YEAR(t.join_date)
    WHERE NOT EXISTS (
        SELECT 1 FROM user_kra uk
        WHERE uk.uacc_id = ua.uacc_id
          AND uk.fk_kra_sheet_id = km.kra_sheet_id
          AND YEAR(uk.month_year) = y.kra_year
          AND uk.is_delete = 0
    );

    INSERT INTO user_kra (uacc_id, fk_kra_sheet_id, till_user_date, till_manager_date, month_year, status, created_date, updated_date, is_delete)
    SELECT uacc_id, kra_sheet_id, till_user_date, till_manager_date, month_year, 1, created_date, created_date, 0
    FROM tmp_kra_user_years;

    -- User KRA Ratings: link each user_kra to all kra_contents of its sheet
    INSERT INTO user_kra_rating (fk_user_kra_id, fk_kra_content_id, your_rating, your_avg_rating, senior_rating, senior_avg_rating, created_date, updated_date, is_delete)
    SELECT uk.user_kra_id, kc.kra_content_id,
        ROUND(1 + RAND() * 4, 1), ROUND(1 + RAND() * 4, 1),
        ROUND(1 + RAND() * 4, 1), ROUND(1 + RAND() * 4, 1),
        uk.created_date, uk.created_date, 0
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
      );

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
        SELECT DATE_ADD('2021-12-01', INTERVAL (t2.i*10 + t1.i) MONTH) AS dt
        FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
             (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) t2
    ) m
    WHERE m.dt <= @sdl_data_end
      AND NOT EXISTS (SELECT 1 FROM cost_settings cs WHERE cs.date = m.dt AND cs.is_delete = 0);

    SET @am_seq = (SELECT COALESCE(MAX(id), 900000) FROM assets_manage_masters);
    SET @ass_main_id = COALESCE((SELECT id FROM assets_masters WHERE is_delete = 0 ORDER BY id ASC LIMIT 1), 1);
    SET @ven_id = COALESCE((SELECT id FROM vendor_masters WHERE is_delete = 0 ORDER BY id ASC LIMIT 1), 1);

    INSERT INTO assets_manage_masters (id, ass_main_master_id, ven_id, unique_code, cat_unique_id, purchase_date, warranty_date, description, is_occupied, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@am_seq := @am_seq + 1), @ass_main_id, @ven_id,
        CONCAT('LP/SDL/', t.emp_code), 1, t.join_date, DATE_ADD(t.join_date, INTERVAL 3 YEAR),
        CONCAT('Workstation laptop issued to ', t.first_name, ' ', t.last_name),
        IF(t.is_resigned = 1, 0, 1), 1, @admin_id, @admin_id, CONCAT(t.join_date, ' 11:00:00'), NOW(), 0
    FROM tmp_hrms_users t;

    SET @aum_seq = (SELECT COALESCE(MAX(id), 900000) FROM assets_user_masters);
    INSERT INTO assets_user_masters (id, ass_id, uacc_id, from_date, to_date, status, created_by, updated_by, created_date, updated_date, is_delete, is_active_resign)
    SELECT
        (@aum_seq := @aum_seq + 1), am.id, ua.uacc_id,
        t.join_date, IF(t.is_resigned = 1, DATE_ADD(t.join_date, INTERVAL 26 MONTH), NULL),
        IF(t.is_resigned = 1, 0, 1), @admin_id, @admin_id, CONCAT(t.join_date, ' 11:00:00'), NOW(), 0, t.is_resigned
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.emp_code
    JOIN assets_manage_masters am ON CONVERT(am.unique_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONCAT('LP/SDL/', t.emp_code);

    -- ------------------------------------------------------------------------
    -- J. EXTRA APPLICANTS (ALL ROUND CLEAR TAB + WEB APPLICANT PIPELINE)
    -- ------------------------------------------------------------------------
    INSERT INTO candidate_apply (
        canda_first_name, canda_last_name, canda_email, canda_contact_number,
        canda_gender, canda_apply_for, canda_interview_date, canda_interview_time,
        canda_current_location, canda_relevant_exp_year, canda_relevant_exp_month,
        canda_current_ctc, canda_expected_ctc, canda_message, canda_resume,
        canda_notice_period, canda_comments, canda_status, canda_added,
        canda_is_website, canda_created_date, canda_updated_date, canda_is_delete
    )
    SELECT
        a.first_name, a.last_name, LOWER(CONCAT(a.first_name, '.', a.last_name, '.', @sdl_batch_base, '.applicant@gmail.com')),
        a.contact_no, a.gender, uc.car_id, DATE_SUB(@sdl_data_end, INTERVAL 10 DAY), '11:30:00',
        a.location, a.exp_years, 0, a.current_ctc, a.expected_ctc,
        CONCAT('Applying for ', a.desg_name), CONCAT(LOWER(a.first_name), '_', LOWER(a.last_name), '_resume.pdf'),
        30, a.comments, a.canda_status, a.all_rounds_clear, 1, DATE_SUB(@sdl_data_end, INTERVAL 15 DAY), CONCAT(@sdl_data_end, ' 12:00:00'), 0
    FROM tmp_hrms_extra_applicants a
    JOIN user_career uc ON CONVERT(uc.car_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = a.desg_name AND uc.is_delete = 0;

    -- Create candidate + invite_master + cleared feedback (3) for "All Round Clear" tab
    INSERT INTO candidate (
        cand_user_name, cand_first_name, cand_last_name, random_pwd,
        cand_applied_for, cand_resume, cand_level, cand_exp_year, cand_exp_month,
        cand_ctc, cand_email, cand_contact_no_1, cand_expectation,
        cand_interview_date, cand_taken_by, practical_taken_by, cand_comment,
        created_by, updated_by, cand_created_date, cand_updated_date, cand_is_delete,
        candidate_score, cand_marital_status, cand_gender, cand_notice_period, cand_address
    )
    SELECT
        LOWER(CONCAT(a.first_name, '_', a.last_name)), a.first_name, a.last_name,
        CONCAT(UPPER(LEFT(a.first_name, 1)), LOWER(LEFT(a.last_name, 3)), '!', RIGHT(REPLACE(REPLACE(a.contact_no, '-', ''), '+', ''), 4), '#A'),
        uc.car_id, CONCAT(LOWER(a.first_name), '_', LOWER(a.last_name), '_resume.pdf'), 'Experienced', a.exp_years, 0,
        a.current_ctc, LOWER(CONCAT(a.first_name, '.', a.last_name, '.', @sdl_batch_base, '.applicant@gmail.com')),
        a.contact_no, a.expected_ctc, DATE_SUB(@sdl_data_end, INTERVAL 7 DAY), @admin_id, @admin_id,
        a.comments, @admin_id, @admin_id, DATE_SUB(@sdl_data_end, INTERVAL 12 DAY), CONCAT(@sdl_data_end, ' 12:00:00'), 0,
        90, 'Single', a.gender, '30 Days', a.location
    FROM tmp_hrms_extra_applicants a
    JOIN user_career uc ON CONVERT(uc.car_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = a.desg_name AND uc.is_delete = 0
    WHERE a.all_rounds_clear = 1;

    INSERT INTO invite_master (is_invited, ques_category_id, cand_id, is_attempt)
    SELECT 1, @qcat_id, c.cand_id, 1
    FROM candidate c
    WHERE c.cand_email LIKE '%.applicant@gmail.com'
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
        DATE_SUB(@sdl_data_end, INTERVAL 6 DAY), 3, 1,
        DATE_SUB(@sdl_data_end, INTERVAL 5 DAY), 1, 9, '01:00',
        'Practical task completed cleanly.', 3,
        3, 9, 8, 'HR approved, ready for onboarding.',
        1, c.cand_id, DATE_SUB(@sdl_data_end, INTERVAL 4 DAY), 0
    FROM candidate c
    WHERE c.cand_email LIKE '%.applicant@gmail.com'
      AND NOT EXISTS (SELECT 1 FROM candidate_feedback cf WHERE cf.cfbk_candidate_id = c.cand_id);

    -- End of operational modules

    SELECT COUNT(*) INTO v_created_count
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci;
    IF v_created_count <> 1000 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'SDL loader validation failed: expected exactly 1000 employees';
    END IF;
    DO RELEASE_LOCK('sdl_hrms_data_loader');

END$$
DELIMITER ;

CALL sp_load_sdl_hrms_data();
DROP PROCEDURE IF EXISTS sp_load_sdl_hrms_data;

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
--   SELECT nr.role_name, COUNT(*) c FROM new_role_users nru
--     JOIN new_roles nr ON nr.uuid=nru.role_uuid
--     JOIN user_accounts ua ON ua.uuid=nru.user_uuid
--    WHERE CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE 'SDL-%' GROUP BY nr.role_name;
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
