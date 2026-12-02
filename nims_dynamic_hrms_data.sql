-- ============================================================================
-- NIMS DYNAMIC EMPLOYEE ONBOARDING LOADER (PURE SQL - 100 EMPLOYEES)
-- ============================================================================
-- Realistic organisational history for functional testing / internal demo.
-- Employee emails use first.last@gmail.com (no demo-prefix addresses).
--
-- Local / demo load (SQL + payslip PDF stubs). Refuses production APP_ENV:
--   php tools/load_nims_hrms_data.php
--
-- Production: do NOT run this. Real payslips are created by Salary Management.
-- SQL alone cannot write PDF files; stubs are only for local View-icon demos.
--
-- Initial-import scope only:
--   1. Required master references (departments, designations, careers, roles, skills)
--   2. Candidate/onboarding records required to link an employee account
--   3. Employee account, profile/KYC, department/reporting manager, group, role, and skills
--
-- Deliberately excluded: attendance, working days, leave, payroll, projects,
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
SET @nims_data_end = DATE('2025-12-31');
SET @nims_batch_base = (
    SELECT COALESCE(MAX(CAST(SUBSTRING(emp_id, 6) AS UNSIGNED)), 0)
    FROM user_accounts
    WHERE emp_id REGEXP '^NIMS-[0-9]+$'
);
START TRANSACTION;

-- Resolve dynamic system references
SET @admin_id = COALESCE(
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id ASC LIMIT 1),
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id ASC LIMIT 1),
    1
);
SET @admin_uuid = COALESCE((SELECT uuid FROM user_accounts WHERE uacc_id = @admin_id LIMIT 1), UUID());

SET @emp_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'employee' AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE ugrp_admin = 0 AND is_delete = 0 ORDER BY ugrp_id ASC LIMIT 1),
    6
);
SET @mgr_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'manager' AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE '%manager%' AND is_delete = 0 LIMIT 1),
    @emp_group_id
);
SET @hr_group_id = COALESCE(
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci = 'hr' AND is_delete = 0 LIMIT 1),
    (SELECT ugrp_id FROM user_groups WHERE CONVERT(LOWER(ugrp_name) USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE '%hr%' AND is_delete = 0 LIMIT 1),
    @mgr_group_id
);

-- Ensure application roles exist (Employee / Manager / HR / Team Lead)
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
('Software Development',   'Application engineering across web, mobile and backend'),
('Quality Assurance',      'Manual and automated software testing'),
('Project Management',     'Delivery management and business analysis'),
('UI/UX Design',           'Product design, interaction and visual design'),
('DevOps',                 'Build, release, infrastructure and reliability'),
('HR and Administration',  'Human resources, facilities and administration');

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_desgs;
CREATE TEMPORARY TABLE tmp_hrms_desgs (dept_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, desg_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, desg_code VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
INSERT INTO tmp_hrms_desgs VALUES
('Software Development',  'Technical Lead',           'DEV-L4'),
('Software Development',  'Senior Software Engineer', 'DEV-L5'),
('Software Development',  'Software Engineer',        'DEV-L6'),
('Quality Assurance',     'QA Lead',                  'QA-L4'),
('Quality Assurance',     'Senior QA Engineer',       'QA-L5'),
('Project Management',    'Project Manager',          'PM-L4'),
('UI/UX Design',          'Senior UI/UX Designer',    'UI-L5'),
('DevOps',                'DevOps Engineer',          'OPS-L5'),
('HR and Administration', 'HR Manager',               'HR-L3');

DROP TEMPORARY TABLE IF EXISTS tmp_hrms_skills;
CREATE TEMPORARY TABLE tmp_hrms_skills (skill_name VARCHAR(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, dept_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
INSERT INTO tmp_hrms_skills VALUES
('PHP / CodeIgniter', 'Software Development'),
('MySQL', 'Software Development'),
('React / JavaScript', 'Software Development'),
('Selenium Automation', 'Quality Assurance'),
('API Testing', 'Quality Assurance'),
('Agile & Scrum', 'Project Management'),
('Figma & UI Design', 'UI/UX Design'),
('AWS & Docker', 'DevOps'),
('HR Operations & Payroll', 'HR and Administration');

-- 1D. 100 Employees Master List (edit any name/salary here — updates everywhere)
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
    is_resigned   TINYINT
);

/* Legacy static fixture retained for reference only; it is intentionally not executed.
('NIMS-0001', 'Ayaan', 'Shah', 'Male', '1998-02-01', '9825010001', 'Software Development', 'Technical Lead', '2022-01-16', 103000, 'ICICI Bank', 'ICIC0004567', 'ABCAS1001B', 6, 1, 0),
('NIMS-0002', 'Myra', 'Gajjar', 'Female', '1990-12-04', '9825010002', 'Quality Assurance', 'QA Lead', '2022-01-12', 92000, 'HDFC Bank', 'HDFC0001234', 'ABCMG1002C', 8, 1, 0),
('NIMS-0003', 'Amit', 'Bansal', 'Male', '1988-01-03', '9825010003', 'Project Management', 'Project Manager', '2021-12-13', 124000, 'Kotak Bank', 'KKBK0007890', 'ABCAB1003D', 11, 1, 0),
('NIMS-0004', 'Kirti', 'Das', 'Female', '1988-09-07', '9825010004', 'UI/UX Design', 'Senior UI/UX Designer', '2022-01-14', 80000, 'Kotak Bank', 'KKBK0007890', 'ABCKD1004E', 6, 1, 0),
('NIMS-0005', 'Mihir', 'Desai', 'Male', '1991-08-19', '9825010005', 'DevOps', 'DevOps Engineer', '2021-12-17', 100000, 'HDFC Bank', 'HDFC0001234', 'ABCMD1005F', 4, 1, 0),
('NIMS-0006', 'Ishita', 'Parekh', 'Female', '1999-07-11', '9825010006', 'HR and Administration', 'HR Manager', '2021-12-17', 79000, 'ICICI Bank', 'ICIC0004567', 'ABCIP1006G', 7, 1, 0),
('NIMS-0007', 'Nitin', 'Rathod', 'Male', '1989-02-13', '9825010007', 'Software Development', 'Senior Software Engineer', '2022-01-23', 76000, 'Kotak Bank', 'KKBK0007890', 'ABCNR1007H', 5, 0, 0),
('NIMS-0008', 'Riya', 'Pandey', 'Female', '2000-01-24', '9825010008', 'Software Development', 'Software Engineer', '2021-12-07', 50000, 'HDFC Bank', 'HDFC0001234', 'ABCRP1008I', 3, 0, 0),
('NIMS-0009', 'Pranav', 'Dutta', 'Male', '1992-11-20', '9825010009', 'DevOps', 'DevOps Engineer', '2021-12-23', 93000, 'ICICI Bank', 'ICIC0004567', 'ABCPD1009J', 3, 0, 0),
('NIMS-0010', 'Komal', 'Kapoor', 'Female', '1988-11-08', '9825010010', 'UI/UX Design', 'Senior UI/UX Designer', '2021-12-05', 67000, 'HDFC Bank', 'HDFC0001234', 'ABCKK1010K', 6, 0, 0),
('NIMS-0011', 'Deepak', 'Panchal', 'Male', '1992-08-21', '9825010011', 'UI/UX Design', 'Senior UI/UX Designer', '2021-12-10', 71000, 'Axis Bank', 'UTIB0000890', 'ABCDP1011L', 4, 0, 0),
('NIMS-0012', 'Payal', 'Gupta', 'Female', '1998-05-23', '9825010012', 'DevOps', 'DevOps Engineer', '2022-01-10', 77000, 'Kotak Bank', 'KKBK0007890', 'ABCPG1012M', 4, 0, 0),
('NIMS-0013', 'Ankit', 'Sen', 'Male', '1996-12-08', '9825010013', 'Software Development', 'Senior Software Engineer', '2021-12-24', 73000, 'Kotak Bank', 'KKBK0007890', 'ABCAS1013N', 4, 0, 0),
('NIMS-0014', 'Vanshika', 'Mehta', 'Female', '1998-06-27', '9825010014', 'UI/UX Design', 'Senior UI/UX Designer', '2021-12-03', 67000, 'HDFC Bank', 'HDFC0001234', 'ABCVM1014O', 5, 0, 0),
('NIMS-0015', 'Sai', 'Chauhan', 'Male', '1994-05-03', '9825010015', 'Software Development', 'Senior Software Engineer', '2022-01-29', 83000, 'Axis Bank', 'UTIB0000890', 'ABCSC1015P', 4, 0, 0),
('NIMS-0016', 'Ira', 'Chaudhary', 'Female', '1998-08-13', '9825010016', 'DevOps', 'DevOps Engineer', '2025-09-07', 89000, 'ICICI Bank', 'ICIC0004567', 'ABCIC1016Q', 5, 0, 0),
('NIMS-0017', 'Devansh', 'Tiwari', 'Male', '1990-04-24', '9825010017', 'Quality Assurance', 'Senior QA Engineer', '2023-07-22', 68000, 'SBI', 'SBIN0003456', 'ABCDT1017R', 5, 0, 0),
('NIMS-0018', 'Megha', 'Saha', 'Female', '1993-04-05', '9825010018', 'Quality Assurance', 'QA Lead', '2022-08-04', 76000, 'HDFC Bank', 'HDFC0001234', 'ABCMS1018S', 6, 1, 0),
('NIMS-0019', 'Dhruv', 'Reddy', 'Male', '1998-03-26', '9825010019', 'Quality Assurance', 'Senior QA Engineer', '2025-06-04', 52000, 'SBI', 'SBIN0003456', 'ABCDR1019T', 5, 0, 0),
('NIMS-0020', 'Sakshi', 'Solanki', 'Female', '1997-08-17', '9825010020', 'Software Development', 'Software Engineer', '2025-03-08', 38000, 'HDFC Bank', 'HDFC0001234', 'ABCSS1020U', 3, 0, 0),
('NIMS-0021', 'Tarun', 'Agarwal', 'Male', '1996-05-25', '9825010021', 'Quality Assurance', 'Senior QA Engineer', '2022-09-15', 59000, 'SBI', 'SBIN0003456', 'ABCTA1021V', 3, 0, 0),
('NIMS-0022', 'Kavya', 'Mukherjee', 'Female', '1995-01-24', '9825010022', 'DevOps', 'DevOps Engineer', '2023-07-23', 91000, 'ICICI Bank', 'ICIC0004567', 'ABCKM1022W', 7, 0, 0),
('NIMS-0023', 'Atharv', 'Iyer', 'Male', '1989-11-10', '9825010023', 'UI/UX Design', 'Senior UI/UX Designer', '2024-12-04', 79000, 'ICICI Bank', 'ICIC0004567', 'ABCAI1023X', 4, 0, 0),
('NIMS-0024', 'Tanvi', 'Trivedi', 'Female', '1993-03-18', '9825010024', 'HR and Administration', 'HR Manager', '2025-01-20', 75000, 'Kotak Bank', 'KKBK0007890', 'ABCTT1024Y', 7, 1, 0),
('NIMS-0025', 'Suresh', 'Vaghela', 'Male', '1995-01-04', '9825010025', 'DevOps', 'DevOps Engineer', '2023-10-21', 82000, 'HDFC Bank', 'HDFC0001234', 'ABCSV1025Z', 4, 0, 0),
('NIMS-0026', 'Mansi', 'Srivastava', 'Female', '1997-02-03', '9825010026', 'Project Management', 'Project Manager', '2022-06-20', 144000, 'ICICI Bank', 'ICIC0004567', 'ABCMS1026A', 8, 1, 0),
('NIMS-0027', 'Mayank', 'Roy', 'Male', '1998-08-18', '9825010027', 'Software Development', 'Senior Software Engineer', '2025-01-14', 84000, 'SBI', 'SBIN0003456', 'ABCMR1027B', 4, 0, 0),
('NIMS-0028', 'Tanya', 'Nair', 'Female', '1996-12-23', '9825010028', 'Software Development', 'Senior Software Engineer', '2023-10-30', 77000, 'Axis Bank', 'UTIB0000890', 'ABCTN1028C', 6, 0, 0),
('NIMS-0029', 'Vihaan', 'Raval', 'Male', '1996-08-04', '9825010029', 'Software Development', 'Senior Software Engineer', '2022-06-10', 75000, 'HDFC Bank', 'HDFC0001234', 'ABCVR1029D', 4, 0, 0),
('NIMS-0030', 'Saanvi', 'Bhatia', 'Female', '1997-04-01', '9825010030', 'Software Development', 'Senior Software Engineer', '2025-08-14', 66000, 'ICICI Bank', 'ICIC0004567', 'ABCSB1030E', 3, 0, 0),
('NIMS-0031', 'Karan', 'Banerjee', 'Male', '1988-06-03', '9825010031', 'Quality Assurance', 'QA Lead', '2023-08-23', 90000, 'ICICI Bank', 'ICIC0004567', 'ABCKB1031F', 6, 1, 0),
('NIMS-0032', 'Rashmi', 'Verma', 'Female', '1999-10-19', '9825010032', 'Software Development', 'Software Engineer', '2024-09-24', 51000, 'ICICI Bank', 'ICIC0004567', 'ABCRV1032G', 1, 0, 0),
('NIMS-0033', 'Kunal', 'Bhatt', 'Male', '1989-11-14', '9825010033', 'Software Development', 'Software Engineer', '2024-05-20', 52000, 'HDFC Bank', 'HDFC0001234', 'ABCKB1033H', 3, 0, 0),
('NIMS-0034', 'Shreya', 'Parmar', 'Female', '1998-11-04', '9825010034', 'Software Development', 'Senior Software Engineer', '2026-03-01', 75000, 'HDFC Bank', 'HDFC0001234', 'ABCSP1034I', 4, 0, 0),
('NIMS-0035', 'Sumit', 'Saxena', 'Male', '1991-04-18', '9825010035', 'Software Development', 'Software Engineer', '2024-06-12', 43000, 'Axis Bank', 'UTIB0000890', 'ABCSS1035J', 2, 0, 0),
('NIMS-0036', 'Neha', 'Ghosh', 'Female', '1991-02-15', '9825010036', 'UI/UX Design', 'Senior UI/UX Designer', '2025-03-02', 63000, 'HDFC Bank', 'HDFC0001234', 'ABCNG1036K', 3, 0, 0),
('NIMS-0037', 'Ishaan', 'Kulkarni', 'Male', '1989-04-06', '9825010037', 'Software Development', 'Software Engineer', '2024-10-11', 44000, 'SBI', 'SBIN0003456', 'ABCIK1037L', 1, 0, 0),
('NIMS-0038', 'Nisha', 'Gandhi', 'Female', '1990-07-01', '9825010038', 'HR and Administration', 'HR Manager', '2023-07-27', 89000, 'Axis Bank', 'UTIB0000890', 'ABCNG1038M', 8, 1, 0),
('NIMS-0039', 'Harsh', 'Zala', 'Male', '1999-12-26', '9825010039', 'Quality Assurance', 'Senior QA Engineer', '2026-02-09', 65000, 'ICICI Bank', 'ICIC0004567', 'ABCHZ1039N', 3, 0, 0),
('NIMS-0040', 'Hetvi', 'Chatterjee', 'Female', '1992-04-02', '9825010040', 'Quality Assurance', 'Senior QA Engineer', '2025-02-13', 51000, 'Axis Bank', 'UTIB0000890', 'ABCHC1040O', 2, 0, 0),
('NIMS-0041', 'Sagar', 'Patel', 'Male', '1988-10-16', '9825010041', 'Quality Assurance', 'QA Lead', '2025-01-21', 80000, 'HDFC Bank', 'HDFC0001234', 'ABCSP1041P', 5, 1, 0),
('NIMS-0042', 'Simran', 'Malhotra', 'Female', '1990-02-20', '9825010042', 'Software Development', 'Senior Software Engineer', '2023-05-26', 77000, 'HDFC Bank', 'HDFC0001234', 'ABCSM1042Q', 4, 0, 0),
('NIMS-0043', 'Vivaan', 'Thakor', 'Male', '1997-10-02', '9825010043', 'Quality Assurance', 'Senior QA Engineer', '2024-06-06', 68000, 'Kotak Bank', 'KKBK0007890', 'ABCVT1043R', 4, 0, 0),
('NIMS-0044', 'Diya', 'Mittal', 'Female', '1992-04-22', '9825010044', 'Project Management', 'Project Manager', '2023-06-02', 126000, 'SBI', 'SBIN0003456', 'ABCDM1044S', 8, 1, 0),
('NIMS-0045', 'Rohan', 'Bose', 'Male', '1998-11-10', '9825010045', 'Software Development', 'Software Engineer', '2026-04-18', 40000, 'HDFC Bank', 'HDFC0001234', 'ABCRB1045T', 2, 0, 0),
('NIMS-0046', 'Divya', 'Joshi', 'Female', '1997-10-04', '9825010046', 'Software Development', 'Senior Software Engineer', '2023-04-11', 81000, 'Axis Bank', 'UTIB0000890', 'ABCDJ1046U', 4, 0, 0),
('NIMS-0047', 'Varun', 'Modi', 'Male', '1993-02-08', '9825010047', 'Software Development', 'Software Engineer', '2022-12-19', 52000, 'Kotak Bank', 'KKBK0007890', 'ABCVM1047V', 3, 0, 0),
('NIMS-0048', 'Siddhi', 'Jadeja', 'Female', '1992-10-26', '9825010048', 'Quality Assurance', 'Senior QA Engineer', '2022-02-15', 67000, 'Axis Bank', 'UTIB0000890', 'ABCSJ1048W', 2, 0, 0),
('NIMS-0049', 'Shubham', 'Mishra', 'Male', '1990-05-04', '9825010049', 'DevOps', 'DevOps Engineer', '2026-03-30', 92000, 'ICICI Bank', 'ICIC0004567', 'ABCSM1049X', 5, 0, 0),
('NIMS-0050', 'Priya', 'Sharma', 'Female', '1992-10-07', '9825010050', 'Project Management', 'Project Manager', '2023-03-22', 126000, 'Kotak Bank', 'KKBK0007890', 'ABCPS1050Y', 10, 1, 0),
('NIMS-0051', 'Krishna', 'Malhotra', 'Male', '1992-01-03', '9825010051', 'Quality Assurance', 'Senior QA Engineer', '2023-08-19', 51000, 'HDFC Bank', 'HDFC0001234', 'ABCKM1051Z', 4, 0, 0),
('NIMS-0052', 'Sara', 'Thakor', 'Female', '2000-03-21', '9825010052', 'HR and Administration', 'HR Manager', '2022-12-26', 89000, 'Kotak Bank', 'KKBK0007890', 'ABCST1052A', 8, 1, 0),
('NIMS-0053', 'Nikhil', 'Mittal', 'Male', '1996-01-04', '9825010053', 'Software Development', 'Senior Software Engineer', '2025-12-15', 69000, 'Kotak Bank', 'KKBK0007890', 'ABCNM1053B', 3, 0, 0),
('NIMS-0054', 'Jinal', 'Bose', 'Female', '1993-10-18', '9825010054', 'Software Development', 'Senior Software Engineer', '2022-10-18', 66000, 'Axis Bank', 'UTIB0000890', 'ABCJB1054C', 5, 0, 0),
('NIMS-0055', 'Chirag', 'Joshi', 'Male', '2000-01-12', '9825010055', 'Software Development', 'Senior Software Engineer', '2023-06-25', 86000, 'HDFC Bank', 'HDFC0001234', 'ABCCJ1055D', 5, 0, 0),
('NIMS-0056', 'Muskan', 'Modi', 'Female', '2000-09-28', '9825010056', 'Software Development', 'Software Engineer', '2025-07-24', 42000, 'ICICI Bank', 'ICIC0004567', 'ABCMM1056E', 1, 0, 0),
('NIMS-0057', 'Aarav', 'Jadeja', 'Male', '2000-03-14', '9825010057', 'Software Development', 'Technical Lead', '2026-03-18', 124000, 'Axis Bank', 'UTIB0000890', 'ABCAJ1057F', 8, 1, 0),
('NIMS-0058', 'Pooja', 'Mishra', 'Female', '2000-11-28', '9825010058', 'Project Management', 'Project Manager', '2023-06-22', 127000, 'ICICI Bank', 'ICIC0004567', 'ABCPM1058G', 7, 1, 0),
('NIMS-0059', 'Kabir', 'Sharma', 'Male', '1994-01-28', '9825010059', 'Software Development', 'Software Engineer', '2023-03-14', 52000, 'Axis Bank', 'UTIB0000890', 'ABCKS1059H', 2, 0, 0),
('NIMS-0060', 'Swati', 'Shah', 'Female', '2000-04-08', '9825010060', 'Software Development', 'Technical Lead', '2023-03-01', 107000, 'Axis Bank', 'UTIB0000890', 'ABCSS1060I', 7, 1, 0),
('NIMS-0061', 'Gaurav', 'Gajjar', 'Male', '1989-05-12', '9825010061', 'Quality Assurance', 'Senior QA Engineer', '2024-04-27', 67000, 'Axis Bank', 'UTIB0000890', 'ABCGG1061J', 2, 0, 0),
('NIMS-0062', 'Riddhi', 'Bansal', 'Female', '1989-05-06', '9825010062', 'Quality Assurance', 'Senior QA Engineer', '2023-07-27', 51000, 'HDFC Bank', 'HDFC0001234', 'ABCRB1062K', 5, 0, 0),
('NIMS-0063', 'Rishabh', 'Das', 'Male', '1993-12-26', '9825010063', 'Software Development', 'Software Engineer', '2025-06-24', 54000, 'HDFC Bank', 'HDFC0001234', 'ABCRD1063L', 2, 0, 0),
('NIMS-0064', 'Disha', 'Desai', 'Female', '1997-04-09', '9825010064', 'Software Development', 'Technical Lead', '2024-07-11', 95000, 'Kotak Bank', 'KKBK0007890', 'ABCDD1064M', 9, 1, 0),
('NIMS-0065', 'Reyansh', 'Parekh', 'Male', '1998-12-24', '9825010065', 'Project Management', 'Project Manager', '2023-03-09', 133000, 'SBI', 'SBIN0003456', 'ABCRP1065N', 7, 1, 0),
('NIMS-0066', 'Navya', 'Rathod', 'Female', '1998-06-20', '9825010066', 'Software Development', 'Software Engineer', '2022-10-12', 47000, 'Kotak Bank', 'KKBK0007890', 'ABCNR1066O', 2, 0, 0),
('NIMS-0067', 'Rahul', 'Pandey', 'Male', '1998-07-11', '9825010067', 'Software Development', 'Software Engineer', '2023-09-27', 55000, 'ICICI Bank', 'ICIC0004567', 'ABCRP1067P', 1, 0, 0),
('NIMS-0068', 'Bhavna', 'Dutta', 'Female', '1994-11-13', '9825010068', 'Quality Assurance', 'Senior QA Engineer', '2023-01-21', 69000, 'Kotak Bank', 'KKBK0007890', 'ABCBD1068Q', 4, 0, 0),
('NIMS-0069', 'Parth', 'Kapoor', 'Male', '1994-09-27', '9825010069', 'Software Development', 'Technical Lead', '2023-09-09', 101000, 'SBI', 'SBIN0003456', 'ABCPK1069R', 9, 1, 0),
('NIMS-0070', 'Nandini', 'Panchal', 'Female', '1997-11-11', '9825010070', 'Software Development', 'Software Engineer', '2024-07-23', 59000, 'ICICI Bank', 'ICIC0004567', 'ABCNP1070S', 3, 0, 0),
('NIMS-0071', 'Mohit', 'Gupta', 'Male', '1995-12-06', '9825010071', 'Quality Assurance', 'Senior QA Engineer', '2023-09-03', 66000, 'Kotak Bank', 'KKBK0007890', 'ABCMG1071T', 4, 0, 0),
('NIMS-0072', 'Meera', 'Sen', 'Female', '1989-04-22', '9825010072', 'Software Development', 'Software Engineer', '2023-03-13', 42000, 'HDFC Bank', 'HDFC0001234', 'ABCMS1072U', 1, 0, 0),
('NIMS-0073', 'Advik', 'Mehta', 'Male', '1991-08-20', '9825010073', 'UI/UX Design', 'Senior UI/UX Designer', '2022-06-28', 74000, 'SBI', 'SBIN0003456', 'ABCAM1073V', 4, 0, 0),
('NIMS-0074', 'Charvi', 'Chauhan', 'Female', '1999-12-13', '9825010074', 'Software Development', 'Software Engineer', '2023-06-13', 42000, 'HDFC Bank', 'HDFC0001234', 'ABCCC1074W', 1, 0, 0),
('NIMS-0075', 'Rajesh', 'Chaudhary', 'Male', '2000-07-08', '9825010075', 'Software Development', 'Senior Software Engineer', '2025-12-25', 81000, 'SBI', 'SBIN0003456', 'ABCRC1075X', 3, 0, 0),
('NIMS-0076', 'Hinal', 'Tiwari', 'Female', '1996-04-28', '9825010076', 'Software Development', 'Senior Software Engineer', '2022-10-30', 90000, 'SBI', 'SBIN0003456', 'ABCHT1076Y', 5, 0, 0),
('NIMS-0077', 'Pratik', 'Saha', 'Male', '2000-08-20', '9825010077', 'UI/UX Design', 'Senior UI/UX Designer', '2024-11-28', 73000, 'Kotak Bank', 'KKBK0007890', 'ABCPS1077Z', 6, 0, 0),
('NIMS-0078', 'Palak', 'Reddy', 'Female', '1990-12-28', '9825010078', 'Software Development', 'Software Engineer', '2023-07-14', 45000, 'Axis Bank', 'UTIB0000890', 'ABCPR1078A', 3, 0, 0),
('NIMS-0079', 'Arjun', 'Solanki', 'Male', '1995-11-08', '9825010079', 'Software Development', 'Software Engineer', '2022-07-07', 60000, 'Axis Bank', 'UTIB0000890', 'ABCAS1079B', 1, 0, 0),
('NIMS-0080', 'Anika', 'Agarwal', 'Female', '1992-06-11', '9825010080', 'DevOps', 'DevOps Engineer', '2022-07-14', 79000, 'ICICI Bank', 'ICIC0004567', 'ABCAA1080C', 4, 0, 0),
('NIMS-0081', 'Siddharth', 'Mukherjee', 'Male', '1994-12-05', '9825010081', 'Project Management', 'Project Manager', '2022-06-10', 136000, 'SBI', 'SBIN0003456', 'ABCSM1081D', 9, 1, 0),
('NIMS-0082', 'Pallavi', 'Iyer', 'Female', '1996-08-14', '9825010082', 'Software Development', 'Senior Software Engineer', '2024-06-08', 77000, 'Kotak Bank', 'KKBK0007890', 'ABCPI1082E', 3, 0, 0),
('NIMS-0083', 'Yash', 'Trivedi', 'Male', '2000-10-13', '9825010083', 'Software Development', 'Software Engineer', '2024-01-20', 47000, 'SBI', 'SBIN0003456', 'ABCYT1083F', 2, 0, 0),
('NIMS-0084', 'Aditi', 'Vaghela', 'Female', '1996-12-24', '9825010084', 'Quality Assurance', 'QA Lead', '2025-06-18', 82000, 'SBI', 'SBIN0003456', 'ABCAV1084G', 6, 1, 0),
('NIMS-0085', 'Pankaj', 'Srivastava', 'Male', '1992-07-16', '9825010085', 'Software Development', 'Technical Lead', '2023-12-19', 116000, 'SBI', 'SBIN0003456', 'ABCPS1085H', 6, 1, 0),
('NIMS-0086', 'Sneha', 'Roy', 'Female', '1995-03-20', '9825010086', 'Quality Assurance', 'QA Lead', '2024-04-15', 93000, 'Kotak Bank', 'KKBK0007890', 'ABCSR1086I', 5, 1, 0),
('NIMS-0087', 'Shaurya', 'Nair', 'Male', '1989-11-14', '9825010087', 'Software Development', 'Senior Software Engineer', '2024-09-01', 70000, 'HDFC Bank', 'HDFC0001234', 'ABCSN1087J', 5, 0, 0),
('NIMS-0088', 'Shruti', 'Raval', 'Female', '1994-06-07', '9825010088', 'Software Development', 'Software Engineer', '2023-12-22', 50000, 'Axis Bank', 'UTIB0000890', 'ABCSR1088K', 2, 0, 0),
('NIMS-0089', 'Manish', 'Bhatia', 'Male', '1992-02-16', '9825010089', 'Software Development', 'Technical Lead', '2025-02-07', 96000, 'Axis Bank', 'UTIB0000890', 'ABCMB1089L', 6, 1, 0),
('NIMS-0090', 'Kruti', 'Banerjee', 'Female', '1998-02-25', '9825010090', 'HR and Administration', 'HR Manager', '2022-04-22', 75000, 'ICICI Bank', 'ICIC0004567', 'ABCKB1090M', 6, 1, 0),
('NIMS-0091', 'Akash', 'Verma', 'Male', '1988-10-05', '9825010091', 'Software Development', 'Senior Software Engineer', '2024-09-25', 86000, 'HDFC Bank', 'HDFC0001234', 'ABCAV1091N', 4, 0, 0),
('NIMS-0092', 'Khushi', 'Bhatt', 'Female', '1995-12-09', '9825010092', 'UI/UX Design', 'Senior UI/UX Designer', '2023-01-08', 79000, 'Kotak Bank', 'KKBK0007890', 'ABCKB1092O', 3, 0, 0),
('NIMS-0093', 'Aditya', 'Parmar', 'Male', '2000-03-10', '9825010093', 'Software Development', 'Senior Software Engineer', '2022-03-23', 74000, 'Kotak Bank', 'KKBK0007890', 'ABCAP1093P', 6, 0, 0),
('NIMS-0094', 'Aadhya', 'Saxena', 'Female', '1994-12-07', '9825010094', 'Software Development', 'Senior Software Engineer', '2025-12-14', 85000, 'ICICI Bank', 'ICIC0004567', 'ABCAS1094Q', 3, 0, 0),
('NIMS-0095', 'Vikram', 'Ghosh', 'Male', '1999-05-28', '9825010095', 'Quality Assurance', 'Senior QA Engineer', '2022-10-04', 68000, 'HDFC Bank', 'HDFC0001234', 'ABCVG1095R', 4, 0, 0),
('NIMS-0096', 'Aarti', 'Kulkarni', 'Female', '1996-07-22', '9825010096', 'Software Development', 'Software Engineer', '2024-12-01', 58000, 'Axis Bank', 'UTIB0000890', 'ABCAK1096S', 1, 0, 0),
('NIMS-0097', 'Tushar', 'Gandhi', 'Male', '1994-08-04', '9825010097', 'Software Development', 'Software Engineer', '2024-02-10', 58000, 'SBI', 'SBIN0003456', 'ABCTG1097T', 3, 0, 1),
('NIMS-0098', 'Aishwarya', 'Zala', 'Female', '1990-07-06', '9825010098', 'Project Management', 'Project Manager', '2025-09-23', 127000, 'Kotak Bank', 'KKBK0007890', 'ABCAZ1098U', 11, 1, 0),
('NIMS-0099', 'Abhishek', 'Chatterjee', 'Male', '2000-08-15', '9825010099', 'Software Development', 'Software Engineer', '2026-03-07', 56000, 'Axis Bank', 'UTIB0000890', 'ABCAC1099V', 2, 0, 0),
('NIMS-0100', 'Ananya', 'Patel', 'Female', '1991-02-09', '9825010100', 'DevOps', 'DevOps Engineer', '2023-06-13', 99000, 'SBI', 'SBIN0003456', 'ABCAP1100W', 7, 0, 1),('NIMS-0101', 'Shaurya', 'Soni', 'Male', '1991-09-20', NULL, 'Software Development', 'Technical Lead', '2024-12-01', 49000, 'ICICI Bank', NULL, NULL, 8.8, 1, 0);
*/

-- The legacy list above is retained only as a readable field template.  It is
-- deliberately cleared before use; each execution builds a fresh 100-row batch.
DELETE FROM tmp_hrms_users;
INSERT INTO tmp_hrms_users
    (emp_code, first_name, last_name, gender, dob, contact_no, dept_name,
     desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no,
     exp_years, is_manager, is_resigned)
SELECT
    CONCAT('NIMS-', LPAD(s.seq, GREATEST(4, CHAR_LENGTH(CAST(s.seq AS CHAR))), '0')),
    ELT(1 + MOD(s.seq, 20), 'Aarav','Vivaan','Aditya','Arjun','Kabir','Rohan','Vihaan','Ishaan','Kunal','Rahul','Dev','Amit','Raj','Karan','Siddharth','Ananya','Diya','Kavya','Meera','Priya'),
    ELT(1 + MOD(s.seq * 7, 20), 'Shah','Patel','Desai','Mehta','Sharma','Gupta','Iyer','Nair','Reddy','Bose','Kapoor','Das','Joshi','Singh','Verma','Bhatia','Pandey','Rathod','Saxena','Gandhi'),
    IF(MOD(s.seq, 2) = 0, 'Female', 'Male'),
    DATE_ADD('1978-01-01', INTERVAL MOD(s.seq * 137, 7300) DAY),
    CONCAT('9', LPAD(MOD(810000000 + s.seq * 7919, 1000000000), 9, '0')),
    ELT(1 + MOD(s.seq, 6), 'Software Development','Quality Assurance','Project Management','UI/UX Design','DevOps','HR and Administration'),
    CASE MOD(s.seq, 6)
        WHEN 0 THEN ELT(1 + MOD(s.seq, 3), 'Technical Lead','Senior Software Engineer','Software Engineer')
        WHEN 1 THEN ELT(1 + MOD(s.seq, 2), 'QA Lead','Senior QA Engineer')
        WHEN 2 THEN 'Project Manager'
        WHEN 3 THEN 'Senior UI/UX Designer'
        WHEN 4 THEN 'DevOps Engineer'
        ELSE 'HR Manager'
    END,
    DATE_ADD('2018-02-01', INTERVAL MOD(s.seq * 53, 2860) DAY),
    45000 + MOD(s.seq * 3700, 85000),
    ELT(1 + MOD(s.seq, 5), 'HDFC Bank','ICICI Bank','Axis Bank','SBI','Kotak Bank'),
    ELT(1 + MOD(s.seq, 5), 'HDFC0001234','ICIC0004567','UTIB0000890','SBIN0003456','KKBK0007890'),
    CONCAT(CHAR(65 + MOD(s.seq, 26)), CHAR(65 + MOD(s.seq * 3, 26)), CHAR(65 + MOD(s.seq * 7, 26)), 'P', CHAR(65 + MOD(s.seq * 11, 26)), LPAD(MOD(s.seq, 10000), 4, '0'), CHAR(65 + MOD(s.seq * 13, 26))),
    2 + MOD(s.seq, 10),
    IF(MOD(s.seq, 9) = 0, 1, 0),
    0
FROM (
    SELECT @nims_batch_base + (ones.n + tens.n * 10) + 1 AS seq
    FROM (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) ones
    CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) tens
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
('Riya',    'Bhatt',   'Female', '9876500104', 'Senior UI/UX Designer',    3, 720000,  900000,  'Surat',     3, 1, 'Cleared all rounds, offer letter pending'),
('Devansh', 'Trivedi', 'Male',   '9876500105', 'Software Engineer',        2, 420000,  580000,  'Vadodara',  3, 1, 'Cleared technical, practical & HR rounds'),
('Nidhi',   'Parikh',  'Female', '9876500106', 'Senior QA Engineer',       4, 650000,  850000,  'Ahmedabad', 3, 1, 'Strong automation skills, ready to join'),
('Manav',   'Gajjar',  'Male',   '9876500107', 'DevOps Engineer',          5, 980000,  1250000, 'Pune',      2, 0, 'Applied via website, interview scheduled'),
('Pooja',   'Chauhan', 'Female', '9876500108', 'HR Manager',               6, 850000,  1100000, 'Ahmedabad', 4, 0, 'Salary expectations above budget');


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
SELECT t.desg_name, CONCAT('Open position for ', t.desg_name, ' in ', t.dept_name), 1, 5, 0, @admin_id, @admin_id, '2021-11-30 10:00:00'
FROM tmp_hrms_desgs t
WHERE NOT EXISTS (SELECT 1 FROM user_career uc WHERE CONVERT(uc.car_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = t.desg_name AND uc.is_delete = 0);

-- Question Categories & Questions
INSERT INTO question_category_mstr (category_name, cat_type, is_active)
SELECT c.cat_name, c.cat_type, 1
FROM (
    SELECT 'PHP & CodeIgniter' AS cat_name, 'Technical' AS cat_type UNION ALL
    SELECT 'MySQL & Database',  'Technical' UNION ALL
    SELECT 'QA & Automation',   'Technical' UNION ALL
    SELECT 'DevOps & Cloud',    'Technical' UNION ALL
    SELECT 'Logical Aptitude',  'Aptitude'
) c
WHERE NOT EXISTS (SELECT 1 FROM question_category_mstr qc WHERE CONVERT(qc.category_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = c.cat_name);

SET @qcat_id = COALESCE((SELECT cat_id FROM question_category_mstr WHERE is_active = 1 ORDER BY cat_id ASC LIMIT 1), 1);

INSERT INTO questions_mstr (question_text, question_type, technology, state, true_ans)
SELECT q.q_text, 'MCQ', q.tech, 1, q.ans
FROM (
    SELECT 'What is the default session driver in CodeIgniter 3?' AS q_text, 'PHP & CodeIgniter' AS tech, 'files' AS ans UNION ALL
    SELECT 'Which SQL clause filters grouped records?', 'MySQL & Database', 'HAVING' UNION ALL
    SELECT 'Which HTTP status code represents Created?', 'QA & Automation', '201' UNION ALL
    SELECT 'Which command builds a Docker image from a Dockerfile?', 'DevOps & Cloud', 'docker build' UNION ALL
    SELECT 'What is the time complexity of binary search?', 'Logical Aptitude', 'O(log n)'
) q
WHERE NOT EXISTS (SELECT 1 FROM questions_mstr qm WHERE CONVERT(qm.question_text USING utf8mb4) COLLATE utf8mb4_unicode_ci = q.q_text);

-- Skills
INSERT INTO skill_masters (name, description, status, is_delete, is_skill_added, dep_id, created_by, updated_by, created_date, updated_date)
SELECT s.skill_name, CONCAT(s.skill_name, ' - used on delivery projects'), 1, 0, 1, d.dept_id, @admin_id, @admin_id, '2021-11-30 10:00:00', '2021-11-30 10:00:00'
FROM tmp_hrms_skills s
JOIN user_dept d ON CONVERT(d.dept_name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.dept_name AND d.is_delete = 0
WHERE NOT EXISTS (SELECT 1 FROM skill_masters sm WHERE CONVERT(sm.name USING utf8mb4) COLLATE utf8mb4_unicode_ci = s.skill_name AND sm.is_delete = 0);

-- KRA Master & KRA Details per Designation
INSERT INTO kra_master (desg_id, sheet_title, created_date, updated_date, is_delete)
SELECT dg.desg_id, CONCAT(dg.desg_name, ' - Annual KRA Sheet'), '2022-01-01 10:00:00', NOW(), 0
FROM user_desg dg
JOIN tmp_hrms_desgs td ON td.desg_name = CONVERT(dg.desg_name USING utf8mb4) COLLATE utf8mb4_unicode_ci
WHERE dg.is_delete = 0
  AND NOT EXISTS (SELECT 1 FROM kra_master km WHERE km.desg_id = dg.desg_id AND km.is_delete = 0);

INSERT INTO kra_details (fk_kra_sheet_id, functions, objective, weightage, created_date, updated_date, is_delete)
SELECT km.kra_sheet_id, 'Core Delivery & Code Quality', 'Deliver sprint commitments on time with high quality and zero critical regressions.', 50, '2022-01-01 10:00:00', NOW(), 0
FROM kra_master km
WHERE km.is_delete = 0
  AND NOT EXISTS (SELECT 1 FROM kra_details kd WHERE kd.fk_kra_sheet_id = km.kra_sheet_id AND kd.functions = 'Core Delivery & Code Quality');

INSERT INTO kra_details (fk_kra_sheet_id, functions, objective, weightage, created_date, updated_date, is_delete)
SELECT km.kra_sheet_id, 'Team Collaboration & Documentation', 'Maintain technical documentation, mentor juniors, and participate in reviews.', 50, '2022-01-01 10:00:00', NOW(), 0
FROM kra_master km
WHERE km.is_delete = 0
  AND NOT EXISTS (SELECT 1 FROM kra_details kd WHERE kd.fk_kra_sheet_id = km.kra_sheet_id AND kd.functions = 'Team Collaboration & Documentation');

-- Holidays (2018 - 2025)
DROP TEMPORARY TABLE IF EXISTS tmp_hrms_holidays;
CREATE TEMPORARY TABLE tmp_hrms_holidays (h_date DATE, h_title VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci);
INSERT INTO tmp_hrms_holidays VALUES
('2022-01-26','Republic Day'),('2022-03-18','Holi'),('2022-08-15','Independence Day'),('2022-10-24','Diwali'),('2022-12-25','Christmas'),
('2023-01-26','Republic Day'),('2023-03-08','Holi'),('2023-08-15','Independence Day'),('2023-11-12','Diwali'),('2023-12-25','Christmas'),
('2024-01-26','Republic Day'),('2024-03-25','Holi'),('2024-08-15','Independence Day'),('2024-11-01','Diwali'),('2024-12-25','Christmas'),
('2025-01-26','Republic Day'),('2025-03-14','Holi'),('2025-08-15','Independence Day'),('2025-10-20','Diwali'),('2025-12-25','Christmas'),
('2018-01-26','Republic Day'),('2018-03-02','Holi'),('2018-08-15','Independence Day'),('2018-11-07','Diwali'),('2018-12-25','Christmas'),
('2019-01-26','Republic Day'),('2019-03-21','Holi'),('2019-08-15','Independence Day'),('2019-10-27','Diwali'),('2019-12-25','Christmas'),
('2020-01-26','Republic Day'),('2020-03-10','Holi'),('2020-08-15','Independence Day'),('2020-11-14','Diwali'),('2020-12-25','Christmas'),
('2021-01-26','Republic Day'),('2021-03-29','Holi'),('2021-08-15','Independence Day'),('2021-11-04','Diwali'),('2021-12-25','Christmas');

INSERT INTO holiday_master (hldm_date, hldm_title, hldm_message, hldm_created_date, hldm_created_by, hldm_updated_by, hldm_is_active)
SELECT h.h_date, h.h_title, CONCAT(h.h_title, ' - Office Closed'), '2021-12-01 10:00:00', @admin_id, @admin_id, 1
FROM tmp_hrms_holidays h
WHERE NOT EXISTS (SELECT 1 FROM holiday_master hm WHERE hm.hldm_date = h.h_date);


-- ============================================================================
-- SECTION 3: MAIN DYNAMIC DATA LOAD PROCEDURE
-- ============================================================================
DROP PROCEDURE IF EXISTS sp_load_nims_hrms_data;
DELIMITER $$

CREATE PROCEDURE sp_load_nims_hrms_data()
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
    DECLARE v_uuid VARCHAR(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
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
    DECLARE v_net INT;
    DECLARE v_ctc INT;
    DECLARE v_years_completed INT;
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

    DECLARE cur_users CURSOR FOR
        SELECT emp_code, first_name, last_name, gender, dob, contact_no,
               dept_name, desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no, exp_years, is_manager, is_resigned
        FROM tmp_hrms_users;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = 1;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        DO RELEASE_LOCK('nims_hrms_data_loader');
        RESIGNAL;
    END;

    SELECT GET_LOCK('nims_hrms_data_loader', 30) INTO @nims_loader_lock;
    IF COALESCE(@nims_loader_lock, 0) <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'NIMS loader is already running in another session';
    END IF;

    -- Rebuild the batch on every CALL. This is deliberately inside the
    -- procedure: calling only CALL sp_load_nims_hrms_data() a second time
    -- must create the next 100 employees, not reuse the prior temp rows.
    SET @nims_batch_base = (
        SELECT COALESCE(MAX(CAST(SUBSTRING(emp_id, 6) AS UNSIGNED)), 0)
        FROM user_accounts
        WHERE emp_id REGEXP '^NIMS-[0-9]+$'
    );
    DELETE FROM tmp_hrms_users;
    INSERT INTO tmp_hrms_users
        (emp_code, first_name, last_name, gender, dob, contact_no, dept_name,
         desg_name, join_date, monthly_gross, bank_name, ifsc_code, pan_no,
         exp_years, is_manager, is_resigned)
    SELECT
        CONCAT('NIMS-', LPAD(s.seq, GREATEST(4, CHAR_LENGTH(CAST(s.seq AS CHAR))), '0')),
        ELT(1 + MOD(s.seq, 20), 'Aarav','Vivaan','Aditya','Arjun','Kabir','Rohan','Vihaan','Ishaan','Kunal','Rahul','Dev','Amit','Raj','Karan','Siddharth','Ananya','Diya','Kavya','Meera','Priya'),
        ELT(1 + MOD(s.seq * 7, 20), 'Shah','Patel','Desai','Mehta','Sharma','Gupta','Iyer','Nair','Reddy','Bose','Kapoor','Das','Joshi','Singh','Verma','Bhatia','Pandey','Rathod','Saxena','Gandhi'),
        IF(MOD(s.seq, 2) = 0, 'Female', 'Male'),
        DATE_ADD('1978-01-01', INTERVAL MOD(s.seq * 137, 7300) DAY),
        CONCAT('9', LPAD(MOD(810000000 + s.seq * 7919, 1000000000), 9, '0')),
        ELT(1 + MOD(s.seq, 6), 'Software Development','Quality Assurance','Project Management','UI/UX Design','DevOps','HR and Administration'),
        CASE MOD(s.seq, 6)
            WHEN 0 THEN ELT(1 + MOD(s.seq, 3), 'Technical Lead','Senior Software Engineer','Software Engineer')
            WHEN 1 THEN ELT(1 + MOD(s.seq, 2), 'QA Lead','Senior QA Engineer')
            WHEN 2 THEN 'Project Manager'
            WHEN 3 THEN 'Senior UI/UX Designer'
            WHEN 4 THEN 'DevOps Engineer'
            ELSE 'HR Manager'
        END,
        DATE_ADD('2018-02-01', INTERVAL MOD(s.seq * 53, 2860) DAY),
        45000 + MOD(s.seq * 3700, 85000),
        ELT(1 + MOD(s.seq, 5), 'HDFC Bank','ICICI Bank','Axis Bank','SBI','Kotak Bank'),
        ELT(1 + MOD(s.seq, 5), 'HDFC0001234','ICIC0004567','UTIB0000890','SBIN0003456','KKBK0007890'),
        CONCAT(CHAR(65 + MOD(s.seq, 26)), CHAR(65 + MOD(s.seq * 3, 26)), CHAR(65 + MOD(s.seq * 7, 26)), 'P', CHAR(65 + MOD(s.seq * 11, 26)), LPAD(MOD(s.seq, 10000), 4, '0'), CHAR(65 + MOD(s.seq * 13, 26))),
        2 + MOD(s.seq, 10), IF(MOD(s.seq, 9) = 0, 1, 0), 0
    FROM (
        SELECT @nims_batch_base + (ones.n + tens.n * 10) + 1 AS seq
        FROM (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) ones
        CROSS JOIN (SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) tens
    ) s;

    OPEN cur_users;
    user_loop: LOOP
        SET v_done = 0;
        FETCH cur_users INTO v_emp_code, v_first, v_last, v_gender, v_dob, v_contact,
                             v_dept_name, v_desg_name, v_join_date, v_gross, v_bank, v_ifsc, v_pan, v_exp, v_is_mgr, v_is_resigned;
        IF v_done = 1 THEN
            LEAVE user_loop;
        END IF;

        SET v_email     = LOWER(CONCAT(REPLACE(v_first, ' ', ''), '.', REPLACE(v_last, ' ', ''), '.', v_emp_code, '@gmail.com'));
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
        INSERT INTO candidate_apply (
            canda_id, canda_first_name, canda_last_name, canda_email, canda_contact_number,
            canda_gender, canda_apply_for, canda_interview_date, canda_interview_time,
            canda_current_location, canda_relevant_exp_year, canda_relevant_exp_month,
            canda_current_ctc, canda_expected_ctc, canda_message, canda_resume,
            canda_notice_period, canda_comments, canda_status, canda_added,
            canda_is_website, canda_created_date, canda_updated_date, canda_is_delete
        ) VALUES (
            v_canda_id, v_first, v_last, v_email, v_contact,
            v_gender, v_car_id, DATE_SUB(v_join_date, INTERVAL 20 DAY), '11:00:00',
            'Vadodara', v_exp, 0,
            (v_gross * 10), (v_gross * 12), CONCAT('Applying for ', v_desg_name),
            CONCAT(LOWER(v_first), '_', LOWER(v_last), '_resume.pdf'),
            30, 'Shortlisted & Hired after clearing all interview rounds', 3, 1,
            1, CONCAT(DATE_SUB(v_join_date, INTERVAL 25 DAY), ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0
        );

        SET v_cand_id = (SELECT COALESCE(MAX(cand_id), 900000) + 1 FROM candidate);
        INSERT INTO candidate (
            cand_id, cand_user_name, cand_first_name, cand_last_name, random_pwd,
            cand_applied_for, cand_resume, cand_level, cand_exp_year, cand_exp_month,
            cand_ctc, cand_email, cand_contact_no_1, cand_expectation,
            cand_interview_date, cand_taken_by, practical_taken_by, cand_comment,
            created_by, updated_by, cand_created_date, cand_updated_date, cand_is_delete,
            candidate_score, cand_marital_status, cand_gender, cand_dob, cand_notice_period, cand_address
        ) VALUES (
            v_cand_id, LOWER(CONCAT(v_first, '_', v_last, '_', v_emp_code)), v_first, v_last, 'CAND_TEMP_PWD',
            v_car_id, CONCAT(LOWER(v_first), '_', LOWER(v_last), '_resume.pdf'), 'Experienced', v_exp, 0,
            (v_gross * 10), v_email, v_contact, (v_gross * 12),
            CONCAT(DATE_SUB(v_join_date, INTERVAL 20 DAY), ' 11:00:00'), @admin_id, @admin_id,
            'Cleared Written, Technical, Practical and HR rounds. Offer accepted.',
            @admin_id, @admin_id, CONCAT(DATE_SUB(v_join_date, INTERVAL 22 DAY), ' 10:00:00'), CONCAT(v_join_date, ' 10:00:00'), 0,
            88, 'Single', v_gender, v_dob, '30 Days', 'Vadodara, Gujarat'
        );

        SET v_inv_id = (SELECT COALESCE(MAX(invite_id), 900000) + 1 FROM invite_master);
        INSERT INTO invite_master (invite_id, is_invited, ques_category_id, cand_id, is_attempt)
        VALUES (v_inv_id, 1, @qcat_id, v_cand_id, 1);

        -- Value 3 = Cleared in NIMS candidate_feedback!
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
            v_cfbk_id, 8, 9, 8, 8, 9, 8, 8,
            'Round 1 (Technical): Strong core fundamentals & problem solving.', 3,
            CONCAT(DATE_SUB(v_join_date, INTERVAL 20 DAY), ' 11:30:00'), 3, 1,
            CONCAT(DATE_SUB(v_join_date, INTERVAL 18 DAY), ' 14:00:00'), 1, 9,
            '01:15', 'Round 2 (Practical): Clean architecture, all test cases passed.', 3,
            3, 9, 8, 'Round 3 (HR): Great cultural fit, compensation finalized.',
            1, v_cand_id, CONCAT(DATE_SUB(v_join_date, INTERVAL 16 DAY), ' 16:00:00'), 0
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
        ) VALUES (
            v_uacc_id, v_cand_id, v_uuid, v_emp_code, LPAD(v_uacc_id, 5, '0'), v_email,
            LOWER(CONCAT(REPLACE(v_first, ' ', ''), '.', REPLACE(v_last, ' ', ''), '.', v_emp_code, '.personal@gmail.com')),
            v_email, CONCAT(v_first, ' ', v_last), v_first, v_last, v_contact,
            'USE_PASSWORD_RESET_ON_FIRST_LOGIN', IF(v_is_resigned = 1, 0, 1), 1, IF(v_is_resigned = 1, 1, 0),
            0, CONCAT(v_join_date, ' 10:00:00'), 0, 1
        );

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
            ELT((MOD(v_uacc_id, 5) + 1), 'Alkapuri', 'Fatehgunj', 'Sayajigunj', 'Manjalpur', 'Gotri'),
            CONCAT('50100', LPAD(v_uacc_id, 9, '0')), v_ifsc,
            v_contact, CONCAT('98', LPAD(MOD(v_uacc_id * 17, 100000000), 8, '0')),
            v_pan, UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT(LPAD(MOD(100000000000 + v_uacc_id * 7919, 1000000000000), 12, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('GJ/', LPAD(MOD(v_uacc_id * 13, 100000000), 8, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('Z', LPAD(MOD(v_uacc_id * 9973, 10000000), 7, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT('GJ05 ', LPAD(MOD(v_uacc_id * 3331, 100000000), 8, '0')),
            UPPER(CONCAT(v_first, ' ', v_last)),
            CONCAT(LPAD(MOD(100000000000 + v_uacc_id * 3571, 1000000000000), 12, '0')),
            CONCAT('39', LPAD(MOD(v_uacc_id * 1117, 100000000), 8, '0')),
            CONCAT(ELT((MOD(v_uacc_id, 6) + 1), 'Ramesh', 'Suresh', 'Mahesh', 'Naresh', 'Dinesh', 'Rajesh'), ' ', v_last),
            CONCAT('98', LPAD(MOD(v_uacc_id * 19, 100000000), 8, '0')),
            CONCAT(ELT((MOD(v_uacc_id, 6) + 1), 'Sunita', 'Kavita', 'Meena', 'Lata', 'Anita', 'Geeta'), ' ', v_last),
            CONCAT('98', LPAD(MOD(v_uacc_id * 23, 100000000), 8, '0')),
            IF(MOD(v_uacc_id, 4) = 0, CONCAT(ELT((MOD(v_uacc_id, 4) + 1), 'Priya', 'Neha', 'Pooja', 'Anjali'), ' ', v_last), NULL),
            IF(MOD(v_uacc_id, 4) = 0, DATE_ADD(v_dob, INTERVAL 2 YEAR), NULL),
            IF(MOD(v_uacc_id, 4) = 0, DATE_ADD(v_dob, INTERVAL 26 YEAR), NULL),
            CONCAT(10 + MOD(v_uacc_id, 80), ', ', ELT((MOD(v_uacc_id, 5) + 1), 'Park Street', 'Station Road', 'Ring Road', 'Society Lane', 'Lake View'), ', Vadodara, Gujarat - 3900', LPAD(MOD(v_uacc_id, 20) + 1, 2, '0')),
            CONCAT('Flat ', 100 + MOD(v_uacc_id, 50), ', ', ELT((MOD(v_uacc_id, 5) + 1), 'Alkapuri', 'Fatehgunj', 'Sayajigunj', 'Manjalpur', 'Gotri'), ', Vadodara - 3900', LPAD(MOD(v_uacc_id, 20) + 1, 2, '0')),
            v_desg_id, v_dept_id, v_mgr_uacc_id,
            v_dob, v_gender,
            DATE_SUB(v_join_date, INTERVAL 15 DAY), 1, DATE_ADD(v_join_date, INTERVAL 2 DAY),
            'Aadhaar card, PAN card, Degree certificate, Previous employer relieving letter',
            1, CONCAT(v_join_date, ' 10:00:00')
        );

        -- Role / group: HR, Team Lead, Manager, or Employee
        IF v_dept_name = 'HR and Administration' THEN
            SET v_grp_id    = @hr_group_id;
            SET v_role_uuid = @hr_role_uuid;
        ELSEIF v_desg_name IN ('Technical Lead', 'QA Lead') THEN
            SET v_grp_id    = @mgr_group_id;
            SET v_role_uuid = @lead_role_uuid;
        ELSEIF v_is_mgr = 1 OR v_desg_name IN ('Project Manager', 'HR Manager') THEN
            SET v_grp_id    = @mgr_group_id;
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
        SELECT sm.id, v_uacc_id, v_exp, '4', 'Verified during technical assessment', 1, @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'), NOW(), 0
        FROM skill_masters sm WHERE sm.dep_id = v_dept_id AND sm.is_delete = 0 LIMIT 2;

        /* Optional employee lifecycle, leave, and payroll modules are disabled
           for the initial employee-only import.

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
        -- C. LEAVE ENTITLEMENT, APPLICATIONS & AUDIT
        -- --------------------------------------------------------------------
        SET v_leave_dt_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM leave_details);
        INSERT INTO leave_details (id, uacc_id, start_year, end_year, total_paid_leave, total_sick_leave, total_probation_leave, is_probation, total_intern_leave, is_intern, created_by, updated_by, created_date, updated_date, is_delete)
        VALUES (v_leave_dt_id, v_uacc_id, YEAR(v_data_end), YEAR(v_data_end) + 1, '12', '6', '0', 0, '0', 0, @admin_id, @admin_id, CONCAT(v_join_date, ' 10:00:00'), CONCAT(v_data_end, ' 12:00:00'), 0);

        SET v_fy = YEAR(v_join_date);
        WHILE v_fy <= LEAST(YEAR(v_data_end), IFNULL(YEAR(v_lwd), YEAR(v_data_end))) DO
            SET v_l_start = DATE_ADD(CONCAT(v_fy, '-07-10'), INTERVAL (v_uacc_id % 15) DAY);
            IF v_l_start >= v_join_date AND v_l_start < IFNULL(v_lwd, v_data_end) AND DAYOFWEEK(v_l_start) NOT IN (1, 7) THEN
                SET v_leav_id = (SELECT COALESCE(MAX(leav_id), 900000) + 1 FROM leave_master);
                INSERT INTO leave_master (
                    leav_id, leav_uacc_id, leav_reason, leav_start_date, leav_end_date,
                    leav_type, leav_primary_type, leav_no_of_days, leav_status,
                    leav_created_by, leav_updated_by, leav_created_date, leav_is_delete
                ) VALUES (
                    v_leav_id, v_uacc_id, 'Personal work / family function',
                    CONCAT(v_l_start, ' 00:00:00'), CONCAT(v_l_start, ' 00:00:00'),
                    1, 2, 1, 2, v_uacc_id, v_mgr_uacc_id, CONCAT(DATE_SUB(v_l_start, INTERVAL 3 DAY), ' 11:00:00'), 0
                );

                SET v_audit_id = (SELECT COALESCE(MAX(id), 900000) + 1 FROM leave_balance_audit);
                INSERT INTO leave_balance_audit (id, uacc_id, start_year, end_year, reason, leave_type, prev_leave_balance, updated_leave_balance, created_by, created_at)
                VALUES (v_audit_id, v_uacc_id, v_fy, v_fy + 1, 'Approved 1 day Paid Leave', 2, 12, 11, v_mgr_uacc_id, CONCAT(v_l_start, ' 12:00:00'));
            END IF;
            SET v_fy = v_fy + 1;
        END WHILE;

        -- --------------------------------------------------------------------
        -- D. SALARY, APPRAISALS, 5 YEARS OF PAYSLIPS & MONTHLY TDS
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

            SET v_years_completed = GREATEST(0, TIMESTAMPDIFF(YEAR, v_join_date, v_loop_date));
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
                v_net, v_cur_gross, v_cur_gross,
                v_net, v_basic, v_hra, v_lta,
                v_conv, v_med, v_spec,
                v_pt, v_pf, v_tds,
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
        */
    END LOOP;
    CLOSE cur_users;

    /* The remaining operational modules are intentionally disabled for the
       initial employee-only import: working days, attendance, projects,
       tasks, timesheets, KRA, assets, and extra applicant pipeline.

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
    WHERE m.dt <= @nims_data_end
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
    ) m ON m.dt >= DATE_FORMAT(t.join_date, '%Y-%m-01') AND m.dt <= @nims_data_end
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
    ) d ON d.dt >= GREATEST(t.join_date, '2021-01-01') AND d.dt <= @nims_data_end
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
        WHERE ua2.emp_id LIKE 'NIMS-%'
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
    WHERE io.date <= @nims_data_end;

    SET @ta_seq = (SELECT COALESCE(MAX(id), 900000) FROM timesheet_acknowledgements);
    INSERT INTO timesheet_acknowledgements (id, user_uuid, acknowledge_until_date, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@ta_seq := @ta_seq + 1), ua.uuid, LAST_DAY(DATE_SUB(@nims_data_end, INTERVAL 1 MONTH)),
        ua.uuid, ua.uuid, NOW(), NOW(), 0
    FROM user_accounts ua
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci;

    -- ------------------------------------------------------------------------
    -- H. KRAs & USER KRA RATINGS
    -- ------------------------------------------------------------------------
    INSERT INTO user_kra (uacc_id, fk_kra_sheet_id, till_user_date, till_manager_date, month_year, status, created_date, updated_date, is_delete)
    SELECT ua.uacc_id, km.kra_sheet_id, @nims_data_end, @nims_data_end, DATE_FORMAT(@nims_data_end, '%Y-%m-01'), 1, CONCAT(@nims_data_end, ' 12:00:00'), CONCAT(@nims_data_end, ' 12:00:00'), 0
    FROM user_accounts ua
    JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
    JOIN kra_master km ON km.desg_id = uae.uacc_ext_designation AND km.is_delete = 0
    JOIN tmp_hrms_users t ON CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci;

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
    WHERE m.dt <= @nims_data_end
      AND NOT EXISTS (SELECT 1 FROM cost_settings cs WHERE cs.date = m.dt AND cs.is_delete = 0);

    SET @am_seq = (SELECT COALESCE(MAX(id), 900000) FROM assets_manage_masters);
    SET @ass_main_id = COALESCE((SELECT id FROM assets_masters WHERE is_delete = 0 ORDER BY id ASC LIMIT 1), 1);
    SET @ven_id = COALESCE((SELECT id FROM vendor_masters WHERE is_delete = 0 ORDER BY id ASC LIMIT 1), 1);

    INSERT INTO assets_manage_masters (id, ass_main_master_id, ven_id, unique_code, cat_unique_id, purchase_date, warranty_date, description, is_occupied, status, created_by, updated_by, created_date, updated_date, is_delete)
    SELECT
        (@am_seq := @am_seq + 1), @ass_main_id, @ven_id,
        CONCAT('LP/NIMS/', t.emp_code), 1, t.join_date, DATE_ADD(t.join_date, INTERVAL 3 YEAR),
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
    JOIN assets_manage_masters am ON CONVERT(am.unique_code USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONCAT('LP/NIMS/', t.emp_code);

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
        a.first_name, a.last_name, LOWER(CONCAT(a.first_name, '.', a.last_name, '.', @nims_batch_base, '.applicant@gmail.com')),
        a.contact_no, a.gender, uc.car_id, DATE_SUB(@nims_data_end, INTERVAL 10 DAY), '11:30:00',
        a.location, a.exp_years, 0, a.current_ctc, a.expected_ctc,
        CONCAT('Applying for ', a.desg_name), CONCAT(LOWER(a.first_name), '_', LOWER(a.last_name), '_resume.pdf'),
        30, a.comments, a.canda_status, a.all_rounds_clear, 1, DATE_SUB(@nims_data_end, INTERVAL 15 DAY), CONCAT(@nims_data_end, ' 12:00:00'), 0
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
        LOWER(CONCAT(a.first_name, '_', a.last_name)), a.first_name, a.last_name, 'CAND_TEMP_PWD',
        uc.car_id, CONCAT(LOWER(a.first_name), '_', LOWER(a.last_name), '_resume.pdf'), 'Experienced', a.exp_years, 0,
        a.current_ctc, LOWER(CONCAT(a.first_name, '.', a.last_name, '.', @nims_batch_base, '.applicant@gmail.com')),
        a.contact_no, a.expected_ctc, DATE_SUB(@nims_data_end, INTERVAL 7 DAY), @admin_id, @admin_id,
        a.comments, @admin_id, @admin_id, DATE_SUB(@nims_data_end, INTERVAL 12 DAY), CONCAT(@nims_data_end, ' 12:00:00'), 0,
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
        DATE_SUB(@nims_data_end, INTERVAL 6 DAY), 3, 1,
        DATE_SUB(@nims_data_end, INTERVAL 5 DAY), 1, 9, '01:00',
        'Practical task completed cleanly.', 3,
        3, 9, 8, 'HR approved, ready for onboarding.',
        1, c.cand_id, DATE_SUB(@nims_data_end, INTERVAL 4 DAY), 0
    FROM candidate c
    WHERE c.cand_email LIKE '%.applicant@gmail.com'
      AND NOT EXISTS (SELECT 1 FROM candidate_feedback cf WHERE cf.cfbk_candidate_id = c.cand_id);

    */

    SELECT COUNT(*) INTO v_created_count
    FROM tmp_hrms_users t
    JOIN user_accounts ua ON CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(t.emp_code USING utf8mb4) COLLATE utf8mb4_unicode_ci;
    IF v_created_count <> 100 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'NIMS loader validation failed: expected exactly 100 employees';
    END IF;
    DO RELEASE_LOCK('nims_hrms_data_loader');

END$$
DELIMITER ;

CALL sp_load_nims_hrms_data();
DROP PROCEDURE IF EXISTS sp_load_nims_hrms_data;

COMMIT;

-- ============================================================================
-- APPLY / VERIFY (local / demo only)
-- ============================================================================
--   php tools/load_nims_hrms_data.php
--
-- Spot-checks:
--   SELECT emp_id, uacc_email FROM user_accounts WHERE emp_id LIKE 'NIMS-%' LIMIT 5;
--   SELECT uacc_ext_mother_name, uacc_ext_adhaar_card, uacc_ext_add1, uacc_ext_uan_number
--     FROM user_accounts_extrainfo e JOIN user_accounts ua ON ua.uacc_id=e.uacc_id
--    WHERE ua.emp_id='NIMS-0001';
--   SELECT nr.role_name, COUNT(*) c FROM new_role_users nru
--     JOIN new_roles nr ON nr.uuid=nru.role_uuid
--     JOIN user_accounts ua ON ua.uuid=nru.user_uuid
--    WHERE CONVERT(ua.emp_id USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE 'NIMS-%' GROUP BY nr.role_name;
--   SELECT COUNT(*) payslips FROM salary_master WHERE salm_employee_code LIKE 'NIMS-%';
--
-- Payslip View: local demo needs PDF stubs AND NULL AWS keys:
--   UPDATE salary_master SET salm_aws_folder=NULL, salm_aws_sal_slip=NULL
--    WHERE salm_employee_code LIKE 'NIMS-%';
--   php tools/generate_payslip_stubs.php
-- ============================================================================
