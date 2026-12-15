-- ============================================================
-- IN/OUT TIME TRACKER MODULE DATA GENERATION
-- Date range: Employee joining date to 07-Dec-2026

-- Taking approximately 1-2 minutes to execute
-- ============================================================

-- Set the final date explicitly
SET @till_date = DATE('2026-12-07');

-- Clear only In/Out Time Tracker data
TRUNCATE TABLE in_out_time;

-- Initialize ID sequence
SET @att_seq = (
    SELECT COALESCE(MAX(id), 900000)
    FROM in_out_time
);

-- Generate all employee-wise In/Out entries
INSERT INTO in_out_time (
    id,
    uacc_id,
    hrm_card_id,
    date,
    in_time,
    out_time,
    total_time,
    status,
    created_date
)
SELECT
    (@att_seq := @att_seq + 1),
    ua.uacc_id,
    ua.hrm_card_id,
    d.dt,

    -- In time: approximately 09:35 AM to 10:25 AM
    SEC_TO_TIME(
        34500 +
        MOD(CRC32(CONCAT(ua.uacc_id, '-', d.dt, '-IN')), 3000)
    ),

    -- Out time: approximately 6:05 PM onwards,
    -- with employee-wise and daily variations
    SEC_TO_TIME(
        34500 +
        MOD(CRC32(CONCAT(ua.uacc_id, '-', d.dt, '-IN')), 3000)
        + 30600
        + ((ua.uacc_id % 11) * 180)
        + MOD(CRC32(CONCAT(ua.uacc_id, '-', d.dt, '-OUT')), 2700)
    ),

    TIMEDIFF(
        SEC_TO_TIME(
            34500 +
            MOD(CRC32(CONCAT(ua.uacc_id, '-', d.dt, '-IN')), 3000)
            + 30600
            + ((ua.uacc_id % 11) * 180)
            + MOD(CRC32(CONCAT(ua.uacc_id, '-', d.dt, '-OUT')), 2700)
        ),
        SEC_TO_TIME(
            34500 +
            MOD(CRC32(CONCAT(ua.uacc_id, '-', d.dt, '-IN')), 3000)
        )
    ),

    1,
    CONCAT(d.dt, ' 10:00:00')

FROM user_accounts ua

INNER JOIN user_accounts_extrainfo uae
    ON uae.uacc_id = ua.uacc_id

-- Generate 10,000 consecutive calendar dates.
-- This is sufficient for 2018 through 2026.
INNER JOIN (
    SELECT
        DATE_ADD(
            '2018-01-01',
            INTERVAL (
                t1.i +
                t2.i * 10 +
                t3.i * 100 +
                t4.i * 1000
            ) DAY
        ) AS dt

    FROM
        (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
         UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t1,

        (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
         UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t2,

        (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
         UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t3,

        (SELECT 0 i UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
         UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) t4

) d
    ON d.dt >= uae.uacc_ext_join_date
    -- Inactive employees have attendance only up to their last working date
    AND d.dt <= LEAST(@till_date, IFNULL(uae.emp_leaving_date, @till_date))

WHERE
    ua.emp_id LIKE 'SDL-%'

    -- Mon-Fri, plus any date declared in Leave Tracker -> Working Days
    AND (
        DAYOFWEEK(d.dt) NOT IN (1, 7)
        OR EXISTS (SELECT 1 FROM working_day_master wdm WHERE wdm.wd_date = d.dt)
    )

    -- Exclude active holidays
    AND NOT EXISTS (
        SELECT 1
        FROM holiday_master hm
        WHERE hm.hldm_date = d.dt
          AND hm.hldm_is_active = 1
    );

-- ============================================================
-- VALIDATION
-- ============================================================

SELECT
    COUNT(*) AS total_entries,
    COUNT(DISTINCT uacc_id) AS total_employees,
    MIN(date) AS first_entry,
    MAX(date) AS last_entry
FROM in_out_time;
