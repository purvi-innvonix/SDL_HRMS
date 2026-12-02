-- ============================================================================
-- SDL HRMS: US ORGANIZATION MASTER + FIVE SYNTHETIC EMPLOYEES
-- ============================================================================
-- Purpose: minimal, repeatable SDL organization test data for the existing HRMS.
-- Source requirements: SDL_HRMS_Integration_Requirements_Modern.odt.
--
-- SAFETY / RE-RUN BEHAVIOUR
-- * This script is append-only: it never TRUNCATEs or DELETEs application data.
-- * Every SDL seed row is identified by its SDL-US code, employee ID, or email.
-- * Re-running it does not create a second copy of any seed record.
-- * It intentionally creates NO attendance, leave, payroll transactions,
--   projects, tasks, timesheets, assets, recruitment, resignation, or files.
--
-- * This script creates only the two HRMS-only roles stated in the ODT. Their
--   group privilege rows are copies of the existing NIMS administrator setup;
--   no existing role, privilege, or user assignment is changed.
-- * user_accounts is the legacy HRMS employee-record owner; creating one does
--   not create, invite, link, or synchronize an SDL user.
-- Scope decision: this review seed contains five synthetic employees only.
-- MySQL / phpMyAdmin: run the complete file in the target HRMS database.
-- ============================================================================

SET NAMES utf8mb4;
SET @sdl_seed_created_at = '2018-01-01 09:00:00';
SET @sdl_seed_actor_id = COALESCE(
    (SELECT uacc_id FROM user_accounts
      WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id LIMIT 1),
    (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id LIMIT 1)
);
SET @sdl_seed_actor_uuid = (
    SELECT uuid FROM user_accounts WHERE uacc_id = @sdl_seed_actor_id LIMIT 1
);
SET @sdl_salary_class_id = (
    SELECT scls_id FROM salary_classes
    WHERE scls_is_acid = 0
    ORDER BY scls_id LIMIT 1
);

-- ============================================================================
-- 1. FLAT DEPARTMENT MASTER
-- user_dept has no department-code, status, or head columns.  The unique
-- SDL-US code and group are retained in dept_desc; is_delete=0 is “active”.
-- ============================================================================
DROP TEMPORARY TABLE IF EXISTS tmp_sdl_departments;
CREATE TEMPORARY TABLE tmp_sdl_departments (
    dept_code VARCHAR(20) NOT NULL,
    dept_name VARCHAR(100) NOT NULL,
    dept_group VARCHAR(80) NOT NULL,
    dept_desc VARCHAR(255) NOT NULL,
    PRIMARY KEY (dept_code)
) ENGINE=Memory;

INSERT INTO tmp_sdl_departments (dept_code, dept_name, dept_group, dept_desc) VALUES
('SDL-ADM', 'Administration', 'Leadership & Administration', 'Administrative services, records, executive support and workplace coordination.'),
('SDL-EXO', 'Executive Office', 'Leadership & Administration', 'Executive leadership, strategic direction and organization-wide governance support.'),
('SDL-GOV', 'Governance', 'Leadership & Administration', 'Board support, governance processes and organizational policy oversight.'),
('SDL-OPS', 'Operations', 'Leadership & Administration', 'Day-to-day operational planning, service delivery and operational excellence.'),
('SDL-HR', 'Human Resources', 'People & Culture', 'People strategy, employee relations, HR administration and workforce support.'),
('SDL-REC', 'Recruitment', 'People & Culture', 'Talent acquisition, candidate experience and workforce planning.'),
('SDL-LND', 'Learning & Development', 'People & Culture', 'Employee learning, leadership development and capability building.'),
('SDL-COA', 'Coaching', 'Sports & Technical', 'Coaching strategy, athlete development and technical coaching delivery.'),
('SDL-SPM', 'Sports Management', 'Sports & Technical', 'Sports program governance, team administration and stakeholder coordination.'),
('SDL-SPO', 'Sports Operations', 'Sports & Technical', 'Competition delivery, event operations and sports logistics.'),
('SDL-TEC', 'Technical', 'Sports & Technical', 'Technical standards, officiating support and competition systems.'),
('SDL-MED', 'Medical', 'Medical & Performance', 'Clinical care, medical governance and athlete health services.'),
('SDL-PHY', 'Physiotherapy', 'Medical & Performance', 'Injury prevention, rehabilitation and physiotherapy services.'),
('SDL-SSS', 'Sports Science', 'Medical & Performance', 'Performance testing, applied sport science and evidence-based practice.'),
('SDL-NUT', 'Nutrition', 'Medical & Performance', 'Nutrition planning, dietary education and performance nutrition support.'),
('SDL-FIN', 'Finance', 'Finance', 'Financial planning, budgeting, reporting and financial stewardship.'),
('SDL-ACC', 'Accounts', 'Finance', 'Accounting operations, reconciliations and financial record management.'),
('SDL-PAY', 'Payroll', 'Finance', 'Payroll administration and employee compensation processing.'),
('SDL-ITT', 'IT & Technology', 'Technology & Data', 'Technology operations, infrastructure, security and end-user support.'),
('SDL-SDE', 'Software Development', 'Technology & Data', 'Software engineering, application delivery and platform development.'),
('SDL-DAA', 'Data & Analytics', 'Technology & Data', 'Data governance, analytics, reporting and performance insight.'),
('SDL-MKT', 'Marketing', 'Marketing & Communications', 'Brand strategy, campaigns, audience growth and market engagement.'),
('SDL-COM', 'Communications', 'Marketing & Communications', 'Internal and external communications, publications and messaging.'),
('SDL-MDA', 'Media', 'Marketing & Communications', 'Media relations, digital content production and broadcast coordination.'),
('SDL-PR',  'Public Relations', 'Marketing & Communications', 'Reputation management, public affairs and stakeholder communications.'),
('SDL-LEG', 'Legal', 'Governance & Support', 'Legal advice, contracts, regulatory interpretation and dispute support.'),
('SDL-CMP', 'Compliance', 'Governance & Support', 'Compliance monitoring, privacy, risk controls and policy assurance.'),
('SDL-FAC', 'Facility Management', 'Governance & Support', 'Facilities, venue readiness, maintenance and workplace safety.'),
('SDL-LOG', 'Logistics', 'Governance & Support', 'Transport, inventory movement, event logistics and operational supply.'),
('SDL-PRC', 'Procurement', 'Governance & Support', 'Supplier sourcing, purchasing, vendor management and contract buying.'),
('SDL-OTH', 'Other / Custom Department', 'Other', 'Reserved for organization-approved functions not represented in the standard SDL catalogue.');

INSERT INTO user_dept
    (dept_name, dept_time, dept_desc, is_delete, created_by, updated_by, created_date)
SELECT d.dept_name, '09:00:00',
       CONCAT('Code: ', d.dept_code, ' | Group: ', d.dept_group, ' | ', d.dept_desc),
       0, @sdl_seed_actor_id, @sdl_seed_actor_id, @sdl_seed_created_at
FROM tmp_sdl_departments d
WHERE @sdl_seed_actor_id IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM user_dept ud
    WHERE ud.dept_name = d.dept_name AND ud.is_delete = 0
);

-- ============================================================================
-- 2. CONFIGURABLE DESIGNATION MASTER
-- user_desg.dept_fk_id is populated because the current HRMS UI groups its
-- designation list by department. desg_fk_id=0 means no designation hierarchy.
-- ============================================================================
DROP TEMPORARY TABLE IF EXISTS tmp_sdl_designations;
CREATE TEMPORARY TABLE tmp_sdl_designations (
    desg_code VARCHAR(30) NOT NULL,
    dept_name VARCHAR(100) NOT NULL,
    desg_name VARCHAR(100) NOT NULL,
    desg_desc VARCHAR(255) NOT NULL,
    PRIMARY KEY (desg_code)
) ENGINE=Memory;

INSERT INTO tmp_sdl_designations (desg_code, dept_name, desg_name, desg_desc) VALUES
('SDL-EXE-CEO','Executive Office','CEO / Managing Director','Leads organizational strategy, accountability and executive decision making.'),
('SDL-EXE-PRE','Executive Office','President','Provides senior organizational leadership and board-facing direction.'),
('SDL-EXE-VP','Executive Office','Vice President','Leads a major portfolio and contributes to organization-wide strategy.'),
('SDL-GOV-GS','Governance','General Secretary','Coordinates governance records, board processes and official correspondence.'),
('SDL-GOV-SEC','Governance','Secretary','Maintains governance documentation and meeting administration.'),
('SDL-FIN-TRS','Finance','Treasurer','Oversees treasury controls, cash stewardship and financial governance.'),
('SDL-EXE-DIR','Executive Office','Director','Directs a major organizational function or program portfolio.'),
('SDL-EXE-DDR','Executive Office','Deputy Director','Supports a director with strategic and operational leadership.'),
('SDL-OPS-GM','Operations','General Manager','Leads cross-functional operational delivery and service performance.'),
('SDL-OPS-AGM','Operations','Assistant General Manager','Supports general management and operational execution.'),
('SDL-OPS-OM','Operations','Operations Manager','Manages daily operational planning, processes and resources.'),
('SDL-ADM-ADM','Administration','Administrator','Provides administrative coordination, records support and office services.'),
('SDL-ADM-EA','Administration','Executive Assistant','Provides high-level scheduling and executive administrative support.'),
('SDL-HR-HH','Human Resources','HR Head','Leads people strategy, HR governance and employee relations.'),
('SDL-HR-HRM','Human Resources','HR Manager','Manages HR operations, employee relations and people programs.'),
('SDL-HR-HRE','Human Resources','HR Executive','Delivers HR administration, employee support and process coordination.'),
('SDL-HR-HRA','Human Resources','HR Administrator','Maintains HR records, onboarding documentation and HR service delivery.'),
('SDL-REC-RM','Recruitment','Recruitment Manager','Leads recruitment strategy, sourcing and candidate experience.'),
('SDL-REC-RE','Recruitment','Recruitment Executive','Coordinates sourcing, interviews and recruitment administration.'),
('SDL-LND-TDM','Learning & Development','Training & Development Manager','Leads learning strategy, training programs and leadership development.'),
('SDL-HR-HRBP','Human Resources','HR Business Partner','Partners with leaders on workforce planning and people outcomes.'),
('SDL-COA-HC','Coaching','Head Coach','Leads coaching philosophy, athlete development and coaching staff.'),
('SDL-COA-AC','Coaching','Assistant Coach','Supports training, match preparation and athlete development.'),
('SDL-COA-CO','Coaching','Coach','Delivers coaching programs and athlete development activity.'),
('SDL-COA-SC','Coaching','Senior Coach','Provides senior coaching expertise and mentoring to coaching staff.'),
('SDL-COA-JC','Coaching','Junior Coach','Supports foundational coaching and participant development.'),
('SDL-TEC-TD','Technical','Technical Director','Leads technical standards, rules and technical program development.'),
('SDL-SPM-SD','Sports Management','Sports Director','Leads sports programs, pathways and sporting strategy.'),
('SDL-SSS-PC','Sports Science','Performance Coach','Applies performance methods to athlete development and readiness.'),
('SDL-SSS-SCC','Sports Science','Strength & Conditioning Coach','Designs strength, conditioning and physical preparation programs.'),
('SDL-SSS-FT','Sports Science','Fitness Trainer','Delivers fitness assessment and training support.'),
('SDL-SPM-TM','Sports Management','Team Manager','Coordinates team logistics, administration and stakeholder communication.'),
('SDL-SPO-SC','Sports Operations','Sports Coordinator','Coordinates sports programs, schedules and operational activity.'),
('SDL-REC-TS','Recruitment','Talent Scout','Identifies and evaluates prospective athletes or talent.'),
('SDL-MED-CMO','Medical','Chief Medical Officer','Leads clinical governance, medical services and athlete health strategy.'),
('SDL-MED-SD','Medical','Sports Doctor','Provides sports medicine assessment, treatment and clinical advice.'),
('SDL-PHY-PHY','Physiotherapy','Physiotherapist','Delivers physiotherapy assessment, treatment and rehabilitation.'),
('SDL-PHY-AP','Physiotherapy','Assistant Physiotherapist','Supports physiotherapy treatment plans and rehabilitation sessions.'),
('SDL-MED-SP','Medical','Sports Psychologist','Provides psychological performance and wellbeing support.'),
('SDL-NUT-NUT','Nutrition','Nutritionist','Provides nutrition education and performance nutrition plans.'),
('SDL-SSS-SS','Sports Science','Sports Scientist','Delivers applied sport science analysis and performance support.'),
('SDL-SSS-BA','Sports Science','Biomechanics Analyst','Analyzes movement and biomechanics to improve performance and reduce injury risk.'),
('SDL-PHY-RS','Physiotherapy','Rehabilitation Specialist','Leads structured return-to-activity and rehabilitation pathways.'),
('SDL-MED-MO','Medical','Medical Officer','Provides clinical assessment and medical operational support.'),
('SDL-MED-AT','Medical','Athletic Trainer','Provides athletic training, prevention and on-field care.'),
('SDL-ITT-CTO','IT & Technology','CTO','Leads technology strategy, architecture, security and digital delivery.'),
('SDL-ITT-ITM','IT & Technology','IT Manager','Manages IT operations, infrastructure and technology service delivery.'),
('SDL-ITT-ITA','IT & Technology','IT Administrator','Administers systems, devices, accounts and technology support.'),
('SDL-SDE-SWD','Software Development','Software Developer','Designs, builds, tests and maintains software applications.'),
('SDL-DAA-DA','Data & Analytics','Data Analyst','Produces trusted analysis, reporting and decision-support insight.'),
('SDL-DAA-SDA','Data & Analytics','Sports Data Analyst','Analyzes sporting data to support performance and operational decisions.'),
('SDL-DAA-PA','Data & Analytics','Performance Analyst','Converts performance data and video insight into actionable recommendations.'),
('SDL-DAA-DS','Data & Analytics','Data Scientist','Builds analytical models and advanced data products.'),
('SDL-ITT-SA','IT & Technology','System Administrator','Manages server, network and identity platform reliability.'),
('SDL-ITT-DBA','IT & Technology','Database Administrator','Maintains database availability, performance, backup and access controls.'),
('SDL-ITT-TSE','IT & Technology','Technical Support Executive','Provides end-user technical support and incident coordination.'),
('SDL-FIN-CFO','Finance','CFO','Leads financial strategy, controls, reporting and fiscal stewardship.'),
('SDL-FIN-FM','Finance','Finance Manager','Manages budgeting, forecasting, financial reporting and finance operations.'),
('SDL-ACC-AM','Accounts','Accounts Manager','Leads accounting controls, close processes and financial records.'),
('SDL-ACC-ACC','Accounts','Accountant','Maintains financial records, reconciliations and accounting entries.'),
('SDL-FIN-FE','Finance','Finance Executive','Supports financial analysis, reporting and finance administration.'),
('SDL-PAY-PE','Payroll','Payroll Executive','Administers payroll inputs, pay-cycle controls and employee pay support.'),
('SDL-ACC-AUD','Accounts','Auditor','Reviews financial controls, records and compliance evidence.'),
('SDL-FIN-FC','Finance','Financial Controller','Owns financial control, close governance and reporting integrity.'),
('SDL-SPO-ED','Sports Operations','Event Director','Leads strategic planning and delivery of major events.'),
('SDL-SPO-TD','Sports Operations','Tournament Director','Directs tournament planning, competition delivery and stakeholder coordination.'),
('SDL-SPO-EM','Sports Operations','Event Manager','Manages event plans, suppliers, schedules and delivery teams.'),
('SDL-SPO-EC','Sports Operations','Event Coordinator','Coordinates event logistics, schedules and operational administration.'),
('SDL-SPO-CM','Sports Operations','Competition Manager','Manages competition operations, rules implementation and schedules.'),
('SDL-TEC-MC','Technical','Match Commissioner','Oversees match administration and compliance with competition requirements.'),
('SDL-TEC-TO','Technical','Technical Official','Supports technical rules, event standards and competition integrity.'),
('SDL-SPO-EOE','Sports Operations','Event Operations Executive','Delivers on-site event operations and participant services.'),
('SDL-LOG-LM','Logistics','Logistics Manager','Leads logistics planning, transport, inventory and delivery coordination.'),
('SDL-FAC-VM','Facility Management','Venue Manager','Manages venue readiness, safety, access and operational delivery.'),
('SDL-MKT-MH','Marketing','Marketing Head','Leads brand, market engagement and integrated marketing strategy.'),
('SDL-MKT-MM','Marketing','Marketing Manager','Manages campaigns, brand activity and audience growth initiatives.'),
('SDL-MKT-ME','Marketing','Marketing Executive','Coordinates marketing campaigns, content and partner activity.'),
('SDL-PR-PRM','Public Relations','PR Manager','Leads public relations, reputation management and media engagement.'),
('SDL-COM-CM','Communications','Communications Manager','Leads internal and external communications planning and delivery.'),
('SDL-MDA-SMM','Media','Social Media Manager','Manages social channels, community engagement and digital publishing.'),
('SDL-MDA-CC','Media','Content Creator','Creates editorial, video and digital content for target audiences.'),
('SDL-MDA-GD','Media','Graphic Designer','Creates visual communication, brand assets and campaign design.'),
('SDL-MDA-MO','Media','Media Officer','Coordinates media operations, press materials and media liaison.'),
('SDL-MKT-SM','Marketing','Sponsorship Manager','Develops and manages sponsorship partnerships and fulfillment.'),
('SDL-LEG-LH','Legal','Legal Head','Leads legal strategy, legal risk management and external counsel coordination.'),
('SDL-LEG-LA','Legal','Legal Advisor','Provides legal advice, contract support and regulatory interpretation.'),
('SDL-LEG-LE','Legal','Legal Executive','Supports legal administration, contracts and legal operations.'),
('SDL-CMP-CO','Compliance','Compliance Officer','Monitors compliance obligations, policies and control effectiveness.'),
('SDL-CMP-DPO','Compliance','Data Protection Officer','Leads privacy governance, data protection advice and compliance monitoring.'),
('SDL-LEG-CM','Legal','Contract Manager','Manages contract lifecycle, obligations and commercial governance.'),
('SDL-GOV-RGM','Governance','Risk & Governance Manager','Leads risk management, governance assurance and control reporting.'),
('SDL-OPS-OFM','Operations','Office Manager','Manages office operations, supplies, facilities coordination and services.'),
('SDL-ADM-AE','Administration','Administrative Executive','Provides administrative coordination, records and operational support.'),
('SDL-ADM-REC','Administration','Receptionist','Provides front-of-house, visitor and office reception services.'),
('SDL-FAC-FM','Facility Management','Facility Manager','Manages facilities maintenance, safety and workplace operations.'),
('SDL-FAC-SO','Facility Management','Security Officer','Provides site security, access control and incident support.'),
('SDL-LOG-LE','Logistics','Logistics Executive','Coordinates logistics transactions, transport and inventory activity.'),
('SDL-PRC-PM','Procurement','Procurement Manager','Leads sourcing, procurement controls and supplier performance.'),
('SDL-PRC-PE','Procurement','Procurement Executive','Supports purchasing, supplier coordination and procurement administration.'),
('SDL-LOG-DRV','Logistics','Driver','Provides authorized transport and delivery support.'),
('SDL-OPS-SS','Operations','Support Staff','Provides general operational and workplace support services.'),
('SDL-TEC-REF','Technical','Referee','Applies rules and officiates competitions.'),
('SDL-TEC-UMP','Technical','Umpire','Officiates competitions according to sport rules and standards.'),
('SDL-TEC-JDG','Technical','Judge','Evaluates performance or competition outcomes under approved rules.'),
('SDL-TEC-TDL','Technical','Technical Delegate','Oversees technical compliance and competition standards.'),
('SDL-TEC-MO','Technical','Match Official','Supports officiating and match administration.'),
('SDL-TEC-CO','Technical','Chief Official','Leads officiating teams and technical decision processes.'),
('SDL-TEC-SCR','Technical','Scorer','Maintains official scores and competition records.'),
('SDL-TEC-TK','Technical','Timekeeper','Maintains official timekeeping and timing records.'),
('SDL-TEC-LJ','Technical','Line Judge','Supports rule enforcement and line decisions during competition.'),
('SDL-OTH-OTH','Other / Custom Department','Other','Placeholder for an organization-defined designation.'),
('SDL-OTH-ODD','Other / Custom Department','Organization-defined designation','Placeholder for a custom designation approved by the organization.');

INSERT INTO user_desg
    (dept_fk_id, desg_fk_id, desg_name, desg_code, desg_desc, is_delete,
     created_by, updated_by, created_date)
SELECT ud.dept_id, 0, d.desg_name, d.desg_code, d.desg_desc, 0,
       @sdl_seed_actor_id, @sdl_seed_actor_id, @sdl_seed_created_at
FROM tmp_sdl_designations d
JOIN user_dept ud ON ud.dept_name = d.dept_name AND ud.is_delete = 0
WHERE @sdl_seed_actor_id IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM user_desg x WHERE x.desg_code = d.desg_code AND x.is_delete = 0
);

-- ============================================================================
-- 3. EXACTLY FIVE US-BASED SYNTHETIC EMPLOYEE MASTER RECORDS
-- Salary values below are MONTHLY USD equivalents of the documented annual
-- compensation. No INR, PAN, IFSC, Indian bank, payroll history, or tax data.
-- Employee type is documented but is not persisted: this schema has no
-- dedicated employment-type column.
-- ============================================================================
DROP TEMPORARY TABLE IF EXISTS tmp_sdl_employees;
CREATE TEMPORARY TABLE tmp_sdl_employees (
    seed_no TINYINT NOT NULL PRIMARY KEY,
    emp_id VARCHAR(32) NOT NULL,
    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    gender VARCHAR(12) NOT NULL,
    dob DATE NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    dept_name VARCHAR(100) NOT NULL,
    desg_code VARCHAR(30) NOT NULL,
    employee_type VARCHAR(30) NOT NULL,
    join_date DATE NOT NULL,
    annual_salary_usd INT NOT NULL,
    address_line VARCHAR(255) NOT NULL,
    manager_emp_id VARCHAR(32) NULL,
    employee_uuid CHAR(36) NULL
) ENGINE=Memory;

INSERT INTO tmp_sdl_employees VALUES
(1,'SDL-US-0001','Olivia','Bennett','Female','1982-04-17','olivia.bennett@gmail.com','+1-202-555-0101','Executive Office','SDL-EXE-CEO','Full-time','2018-01-08',225000,'1000 Example Avenue, Washington, DC 20001',NULL,NULL),
(2,'SDL-US-0002','Marcus','Reed','Male','1987-09-24','marcus.reed@gmail.com','+1-202-555-0102','Human Resources','SDL-HR-HRM','Full-time','2020-03-16',108000,'204 Sample Street, Arlington, VA 22201','SDL-US-0001',NULL),
(3,'SDL-US-0003','Elena','Torres','Female','1985-06-09','elena.torres@gmail.com','+1-202-555-0103','Coaching','SDL-COA-HC','Full-time','2022-07-11',115000,'88 Training Way, Alexandria, VA 22314','SDL-US-0001',NULL),
(4,'SDL-US-0004','Noah','Kim','Male','1992-11-03','noah.kim@gmail.com','+1-202-555-0104','Data & Analytics','SDL-DAA-DA','Full-time','2024-02-05',92000,'17 Analytics Drive, Silver Spring, MD 20910','SDL-US-0003',NULL),
(5,'SDL-US-0005','Maya','Johnson','Female','1996-01-28','maya.johnson@gmail.com','+1-202-555-0105','Marketing','SDL-MKT-ME','Full-time','2025-09-15',72000,'415 Content Lane, Bethesda, MD 20814','SDL-US-0001',NULL);

UPDATE tmp_sdl_employees SET employee_uuid = UUID();
INSERT INTO user_accounts
    (uuid, emp_id, uacc_email, uacc_personal_email,
     uacc_username, disp_name, first_name, last_name, contact_no,
     uacc_password, uacc_active, admin_approve, uacc_suspend,
     uacc_fail_login_attempts, uacc_date_added, is_admin, is_verify_profile)
SELECT e.employee_uuid, e.emp_id, e.email, e.email,
       e.email, CONCAT(e.first_name, ' ', e.last_name), e.first_name, e.last_name, e.phone,
       'SSO_PROVISIONING_REQUIRED', 1, 1, 0, 0,
       CONCAT(e.join_date, ' 09:00:00'), 0, 0
FROM tmp_sdl_employees e
WHERE NOT EXISTS (
    SELECT 1 FROM user_accounts ua WHERE ua.emp_id = e.emp_id OR ua.uacc_email = e.email
);

INSERT INTO user_accounts_extrainfo
    (uacc_id, uuid, uacc_ext_join_date, uacc_ext_join_status,
     uacc_ext_user_exp_year, uacc_ext_user_exp_month, uacc_ext_confirmation_date,
     is_confirmation_process, uacc_ext_probation_date, uacc_ext_probation_end_date,
     uacc_ext_salary, uacc_ext_offered_salary, uacc_ext_salary_classes, uacc_ext_contact_no1,
     uacc_ext_add1, uacc_ext_designation, uacc_ext_dept_id,
     uacc_ext_report_to_uacc_fk, uacc_dob, uacc_gender, offer_letter_date,
     allow_to_show_snoflakes, created_date)
SELECT ua.uacc_id, ua.uuid, e.join_date, 1,
       GREATEST(1, TIMESTAMPDIFF(YEAR, e.dob, e.join_date) - 21), 0,
       DATE_ADD(e.join_date, INTERVAL 6 MONTH), 0, e.join_date,
       DATE_ADD(e.join_date, INTERVAL 6 MONTH) - INTERVAL 1 DAY,
       ROUND(e.annual_salary_usd / 12), ROUND(e.annual_salary_usd / 12), @sdl_salary_class_id, e.phone,
       e.address_line, d.desg_id, dept.dept_id,
       mgr.uacc_id, e.dob, e.gender, DATE_SUB(e.join_date, INTERVAL 14 DAY), 0,
       CONCAT(e.join_date, ' 09:00:00')
FROM tmp_sdl_employees e
JOIN user_accounts ua ON ua.emp_id = e.emp_id
JOIN user_dept dept ON dept.dept_name = e.dept_name AND dept.is_delete = 0
JOIN user_desg d ON d.desg_code = e.desg_code
                AND d.dept_fk_id = dept.dept_id
                AND d.is_delete = 0
LEFT JOIN user_accounts mgr ON mgr.emp_id = e.manager_emp_id
WHERE NOT EXISTS (
    SELECT 1 FROM user_accounts_extrainfo x WHERE x.uacc_id = ua.uacc_id
);

-- ============================================================================
-- 4. HRMS ROLES REQUIRED BY THE SDL BRIEF
-- These are HRMS-only roles, visible through the existing NIMS Roles screen.
-- No SDL user, permission, SSO, or synchronization record is created.
-- The ODT defines no new privilege matrix, so both roles reuse (copy) the
-- already-configured NIMS administrator privileges without changing the
-- source group or any existing user's permissions.
-- ============================================================================
SET @sdl_source_admin_group = (
    SELECT ugrp_id FROM user_groups
    WHERE ugrp_admin = 1 AND is_delete = 0 ORDER BY ugrp_id LIMIT 1
);
INSERT INTO user_groups
    (ugrp_name, ugrp_desc, ugrp_admin, ugrp_default, is_delete,
     created_date, updated_date, created_by)
SELECT 'Primary HRMS Admin',
       'ODT role: main organization admin with overall HRMS workspace access.',
       1, 0, 0, @sdl_seed_created_at, @sdl_seed_created_at, @sdl_seed_actor_id
FROM DUAL
WHERE @sdl_source_admin_group IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM user_groups
      WHERE LOWER(ugrp_name) = 'primary hrms admin' AND is_delete = 0
  );
INSERT INTO user_groups
    (ugrp_name, ugrp_desc, ugrp_admin, ugrp_default, is_delete,
     created_date, updated_date, created_by)
SELECT 'HRMS Administrator',
       'ODT role: HRMS administrator managed by the Primary HRMS Admin.',
       1, 0, 0, @sdl_seed_created_at, @sdl_seed_created_at, @sdl_seed_actor_id
FROM DUAL
WHERE @sdl_source_admin_group IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM user_groups
      WHERE LOWER(ugrp_name) = 'hrms administrator' AND is_delete = 0
  );
SET @sdl_group_primary_admin = (
    SELECT ugrp_id FROM user_groups
    WHERE LOWER(ugrp_name) = 'primary hrms admin' AND is_delete = 0
    ORDER BY ugrp_id LIMIT 1
);
SET @sdl_group_hrms_administrator = (
    SELECT ugrp_id FROM user_groups
    WHERE LOWER(ugrp_name) = 'hrms administrator' AND is_delete = 0
    ORDER BY ugrp_id LIMIT 1
);
INSERT INTO user_privilege_groups
    (upriv_groups_ugrp_fk, upriv_groups_upriv_fk, can_view, can_add,
     can_update, can_delete, created_by, is_delete, created_date, updated_date)
SELECT target.ugrp_id, source.upriv_groups_upriv_fk, source.can_view,
       source.can_add, source.can_update, source.can_delete,
       @sdl_seed_actor_id, 0, @sdl_seed_created_at, @sdl_seed_created_at
FROM user_privilege_groups source
JOIN user_groups target
  ON target.ugrp_id IN (@sdl_group_primary_admin, @sdl_group_hrms_administrator)
WHERE source.upriv_groups_ugrp_fk = @sdl_source_admin_group
  AND NOT EXISTS (
      SELECT 1 FROM user_privilege_groups existing
      WHERE existing.upriv_groups_ugrp_fk = target.ugrp_id
        AND existing.upriv_groups_upriv_fk = source.upriv_groups_upriv_fk
        AND existing.is_delete = 0
  );
INSERT INTO new_roles
    (uuid, role_name, role_description, is_active, is_default,
     created_by, created_at, updated_at)
SELECT UUID(), 'Primary HRMS Admin',
       'ODT role: main organization admin with overall HRMS workspace access.',
       1, 0, @sdl_seed_actor_uuid, @sdl_seed_created_at, @sdl_seed_created_at
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM new_roles
    WHERE LOWER(role_name) = 'primary hrms admin' AND deleted_at IS NULL
);
INSERT INTO new_roles
    (uuid, role_name, role_description, is_active, is_default,
     created_by, created_at, updated_at)
SELECT UUID(), 'HRMS Administrator',
       'ODT role: HRMS administrator managed by the Primary HRMS Admin.',
       1, 0, @sdl_seed_actor_uuid, @sdl_seed_created_at, @sdl_seed_created_at
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM new_roles
    WHERE LOWER(role_name) = 'hrms administrator' AND deleted_at IS NULL
);
-- ============================================================================
-- 5. POST-IMPORT VALIDATION (read-only)
-- ============================================================================
SELECT 'SDL US seed employees' AS check_name, COUNT(*) AS actual_count, 5 AS expected_count
FROM user_accounts WHERE emp_id LIKE 'SDL-US-%';
SELECT emp_id, uacc_email, contact_no, uacc_date_added
FROM user_accounts WHERE emp_id LIKE 'SDL-US-%' ORDER BY emp_id;
SELECT ua.emp_id, dept.dept_name AS department, desg.desg_name AS designation,
       ux.uacc_ext_report_to_uacc_fk AS reporting_manager_uacc_id
FROM user_accounts ua
JOIN user_accounts_extrainfo ux ON ux.uacc_id = ua.uacc_id
JOIN user_dept dept ON dept.dept_id = ux.uacc_ext_dept_id
JOIN user_desg desg ON desg.desg_id = ux.uacc_ext_designation
WHERE ua.emp_id LIKE 'SDL-US-%'
ORDER BY ua.emp_id;
SELECT ugrp_name AS site_role, ugrp_admin AS site_admin_role
FROM user_groups
WHERE LOWER(ugrp_name) IN ('primary hrms admin', 'hrms administrator')
  AND is_delete = 0
ORDER BY ugrp_name;
SELECT role_name AS legacy_role
FROM new_roles
WHERE LOWER(role_name) IN ('primary hrms admin', 'hrms administrator')
  AND deleted_at IS NULL
ORDER BY role_name;
-- The normal employee list uses this view as an INNER JOIN. All five rows
-- must return 1 here; if not, inspect SHOW CREATE VIEW user_account_view.
SELECT ua.emp_id,
       EXISTS (SELECT 1 FROM user_account_view v WHERE v.uacc_id = ua.uacc_id) AS visible_in_employee_view
FROM user_accounts ua
WHERE ua.emp_id LIKE 'SDL-US-%'
ORDER BY ua.emp_id;

DROP TEMPORARY TABLE IF EXISTS tmp_sdl_employees;
DROP TEMPORARY TABLE IF EXISTS tmp_sdl_designations;
DROP TEMPORARY TABLE IF EXISTS tmp_sdl_departments;
