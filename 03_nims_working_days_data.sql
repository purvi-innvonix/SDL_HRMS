-- Working Days module data generation
-- Taking approximately 1–2 minutes to execute

SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE `monthly_working_days`;
TRUNCATE TABLE `user_vise_working_days`;
SET FOREIGN_KEY_CHECKS=1;
SET @till_date = COALESCE(@till_date, DATE('2026-12-07'));
SET @admin_id = COALESCE(@admin_id, (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id ASC LIMIT 1), (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id ASC LIMIT 1), 1);

SET @mwd_seq = (SELECT COALESCE(MAX(id), 900000) FROM monthly_working_days);
INSERT INTO monthly_working_days (id, month_id, year_id, total_working_days, created_by, created_date, updated_date, is_delete)
SELECT
    (@mwd_seq := @mwd_seq + 1), MONTH(m.dt), YEAR(m.dt), 22, @admin_id, m.dt, m.dt, 0
FROM (
    SELECT DATE_ADD('2018-01-01', INTERVAL (t2.i*10 + t1.i) MONTH) AS dt
    FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
         (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) t2
) m
WHERE m.dt <= @till_date
  AND NOT EXISTS (SELECT 1 FROM monthly_working_days mwd WHERE mwd.month_id = MONTH(m.dt) AND mwd.year_id = YEAR(m.dt) AND mwd.is_delete = 0);

SET @uvwd_seq = (SELECT COALESCE(MAX(id), 900000) FROM user_vise_working_days);
INSERT INTO user_vise_working_days (id, uacc_id, uuid, month, year, total_working_days, created_at, updated_at)
SELECT
    (@uvwd_seq := @uvwd_seq + 1), ua.uacc_id, ua.uuid, MONTH(m.dt), YEAR(m.dt), 22, m.dt, m.dt
FROM user_accounts ua
JOIN user_accounts_extrainfo uae ON uae.uacc_id = ua.uacc_id
JOIN (
    SELECT DATE_ADD('2018-01-01', INTERVAL (t2.i*10 + t1.i) MONTH) AS dt
    FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
         (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) t2
) m ON m.dt >= DATE_FORMAT(uae.uacc_ext_join_date, '%Y-%m-01') AND m.dt <= @till_date
WHERE ua.emp_id LIKE 'SDL-%'
  AND NOT EXISTS (
      SELECT 1 FROM user_vise_working_days uv WHERE uv.uacc_id = ua.uacc_id AND uv.month = MONTH(m.dt) AND uv.year = YEAR(m.dt)
  );
