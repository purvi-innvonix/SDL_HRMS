-- =====================================================================
-- Performance indexes for the User list page (server-side DataTables)
-- Run on LOCAL first, then on PRODUCTION.
--
-- MySQL 5.6+ / InnoDB supports online DDL, so these can run while the
-- app is live. ALGORITHM=INPLACE, LOCK=NONE avoids blocking reads/writes.
--
-- IMPORTANT:
--  1) uacc_id, dept_id, desg_id, scls_id, ugrp_id are usually PRIMARY
--     keys already -> do NOT index them again.
--  2) Run the "check existing indexes" query first and skip any index
--     that already exists (a duplicate CREATE INDEX will error out).
--  3) Run one statement at a time.
-- =====================================================================

-- ---- 0. Check what already exists (run this first) -------------------
-- SHOW INDEX FROM user_accounts;
-- SHOW INDEX FROM user_accounts_extrainfo;
-- SHOW INDEX FROM user_account_view;
-- SHOW INDEX FROM user_group_users;
-- SHOW INDEX FROM user_groups;
-- SHOW INDEX FROM salary_classes;

-- ---- 1. user_accounts (t1) ------------------------------------------
-- Main filter (active + not blocked) and the default sort (first_name).
CREATE INDEX idx_ua_active_suspend_name
  ON user_accounts (uacc_active, uacc_suspend, first_name)
  ALGORITHM=INPLACE, LOCK=NONE;

-- Search (email / first / last name).
CREATE INDEX idx_ua_email
  ON user_accounts (uacc_email)
  ALGORITHM=INPLACE, LOCK=NONE;

-- ---- 2. user_accounts_extrainfo (t2) --------------------------------
-- Join key + the columns used for filtering / lookups.
CREATE INDEX idx_uae_dept
  ON user_accounts_extrainfo (uacc_ext_dept_id)
  ALGORITHM=INPLACE, LOCK=NONE;

CREATE INDEX idx_uae_desg
  ON user_accounts_extrainfo (uacc_ext_designation)
  ALGORITHM=INPLACE, LOCK=NONE;

CREATE INDEX idx_uae_report
  ON user_accounts_extrainfo (uacc_ext_report_to_uacc_fk)
  ALGORITHM=INPLACE, LOCK=NONE;

CREATE INDEX idx_uae_salary
  ON user_accounts_extrainfo (uacc_ext_salary_classes)
  ALGORITHM=INPLACE, LOCK=NONE;

-- ---- 3. user_account_view (t5) --------------------------------------
-- Join key (only add if uacc_id is not already indexed/PK here).
CREATE INDEX idx_uav_uacc
  ON user_account_view (uacc_id)
  ALGORITHM=INPLACE, LOCK=NONE;

-- ---- 4. user_group_users (group lookup join table) ------------------
CREATE INDEX idx_ugu_uacc
  ON user_group_users (ugrpu_uacc_fk)
  ALGORITHM=INPLACE, LOCK=NONE;

CREATE INDEX idx_ugu_ugrp
  ON user_group_users (ugrpu_ugrp_fk)
  ALGORITHM=INPLACE, LOCK=NONE;

-- ---- 5. user_groups (t1) --------------------------------------------
CREATE INDEX idx_ug_delete
  ON user_groups (is_delete)
  ALGORITHM=INPLACE, LOCK=NONE;

-- ---- 6. salary_classes (salary class name map) ----------------------
CREATE INDEX idx_sc_active
  ON salary_classes (scls_is_active)
  ALGORITHM=INPLACE, LOCK=NONE;