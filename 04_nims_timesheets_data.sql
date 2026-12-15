-- Timesheets module data generation
-- Optimized to avoid non-sargable joins and charset conversions on indexed columns
-- Taking approximately 5-6 minutes to execute

SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE `new_task_timesheets`;
TRUNCATE TABLE `timesheet_acknowledgements`;
SET FOREIGN_KEY_CHECKS=1;
SET @till_date = COALESCE(@till_date, DATE('2026-12-07'));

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
    -- Deterministic per employee/day (same CRC32 style as 02): end time and
    -- total hours always agree, instead of two independent RAND() values.
    SEC_TO_TIME(36000 + 27000 + MOD(CRC32(CONCAT(io.uacc_id, '-', io.date, '-TSO')), 3600)),
    SEC_TO_TIME(27000 + MOD(CRC32(CONCAT(io.uacc_id, '-', io.date, '-TSO')), 3600)),
    160.00, 160.00, 20.00, 20.00, 256.00, 32.00,
    1, ua.uuid, ua.uuid, CONCAT(io.date, ' 18:30:00'), CONCAT(io.date, ' 18:30:00'), 0
FROM in_out_time io
STRAIGHT_JOIN user_accounts ua ON ua.uacc_id = io.uacc_id
STRAIGHT_JOIN task_masters tm ON tm.name = CONCAT('Feature Delivery - ', CONVERT(ua.emp_id USING utf8mb4))
WHERE io.date <= @till_date;
