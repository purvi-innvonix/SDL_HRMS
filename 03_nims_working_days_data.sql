-- Working Days module data generation
-- Mirrors SECTION 5 of 01_nims_dynamic_hrms_data.sql so this file can also
-- be run standalone after 01. Taking approximately 1–2 minutes to execute

-- Taking approximately 1-2 minutes to execute

SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE `monthly_working_days`;
TRUNCATE TABLE `user_vise_working_days`;
SET FOREIGN_KEY_CHECKS=1;
SET @till_date = COALESCE(@till_date, DATE('2026-12-07'));
SET @admin_id = COALESCE(@admin_id, (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 AND is_admin = 1 ORDER BY uacc_id ASC LIMIT 1), (SELECT uacc_id FROM user_accounts WHERE uacc_active = 1 ORDER BY uacc_id ASC LIMIT 1), 1);

-- working_day_master: Sundays and non-last Saturdays declared as working
-- days (app rule in get_working_days()). Active holidays and dates inside
-- any approved leave (leav_status = 2) are excluded, per
-- Working_day::check_date_exists(). Deterministic CRC32 ~1 in 3 eligible.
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
-- minus active holidays. Not a flat 22, and not plain Mon-Fri.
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

-- ============================================================
-- VALIDATION
-- ============================================================

SELECT COUNT(*) AS working_day_exceptions FROM working_day_master;
SELECT COUNT(*) AS monthly_rows, COUNT(DISTINCT CONCAT(year_id, '-', month_id)) AS months
FROM monthly_working_days WHERE is_delete = 0;
SELECT COUNT(*) AS user_vise_rows, COUNT(DISTINCT uacc_id) AS employees
FROM user_vise_working_days;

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
