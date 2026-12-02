# SDL HRMS US seed data

`sdl_hrms_us_seed_data.sql` is an append-only, idempotent test-data script. It does not edit the existing NIMS seed file and does not delete or truncate existing data.

## Change guide for reviewers

| Change from the NIMS loader | Why it changed |
|---|---|
| New SDL-only script in its own folder | Keeps the original NIMS fixture untouched and makes the SDL seed easy to review or remove. |
| Five employees, not a large generated batch | The conversion brief's final instruction requires exactly five employees. |
| US synthetic identities and `+1-202-555-01xx` contacts | Uses unassigned fictional-number formatting and avoids real employee data. |
| `firstname.lastname@gmail.com` email addresses | Matches the requested US email convention. |
| USD annual compensation documented; monthly USD equivalent stored | The legacy profile stores salary but has no confirmed currency or annual-salary field. |
| SDL catalogue departments and designations | Implements the flat department model and configurable designation library defined in the ODT. |
| No attendance, payroll transactions, projects, timesheets, assets, recruitment, or resignations | These modules are explicitly excluded by the conversion brief. |
| ODT-defined HRMS roles | Creates visible HRMS-only `Primary HRMS Admin` and `HRMS Administrator` roles using the existing NIMS roles and privilege framework. |

## What it creates

- 31 flat departments from the SDL requirements catalogue. `user_dept` has no code field, so each department's unique `SDL-*` code and group are retained in `dept_desc`.
- The complete suggested SDL designation library, attached to one primary department in `user_desg`. Every designation has a unique `SDL-*` `desg_code`; `desg_fk_id` is `0` because the requested SDL model has no designation hierarchy.
- Exactly five synthetic US employee records, with employee IDs `SDL-US-0001` through `SDL-US-0005`.
- `Primary HRMS Admin` and `HRMS Administrator` in both existing HRMS role stores: `user_groups` (site access) and `new_roles` (legacy role data).
- A copy of the existing NIMS administrator privilege rows for those two new HRMS groups. Existing roles, users, and privileges are not changed.

## Employee mapping

| Employee | Join date | Department | Designation | Classification | Annual USD |
|---|---|---|---|---|---:|
| Olivia Bennett | 2018-01-08 | Executive Office | CEO / Managing Director | Full-time | 225,000 |
| Marcus Reed | 2020-03-16 | Human Resources | HR Manager | Full-time | 108,000 |
| Elena Torres | 2022-07-11 | Coaching | Head Coach | Full-time | 115,000 |
| Noah Kim | 2024-02-05 | Data & Analytics | Data Analyst | Full-time | 92,000 |
| Maya Johnson | 2025-09-15 | Marketing | Marketing Executive | Full-time | 72,000 |

All employee names, addresses, telephone numbers and email addresses are synthetic. Telephone numbers use the US fictional `+1-202-555-01xx` range. Every email uses the required `firstname.lastname@gmail.com` format. The script stores a monthly USD equivalent in the legacy `uacc_ext_salary` and `uacc_ext_offered_salary` fields; it creates no payroll records.

## Tables and relationships

| Purpose | Table | Relationship used |
|---|---|---|
| Department master | `user_dept` | `user_accounts_extrainfo.uacc_ext_dept_id → user_dept.dept_id` |
| Designation master | `user_desg` | `user_desg.dept_fk_id → user_dept.dept_id`; employee designation uses `uacc_ext_designation` |
| Employee account | `user_accounts` | Unique `emp_id`, `uacc_email`, and `uuid` |
| Employee profile | `user_accounts_extrainfo` | `uacc_id → user_accounts.uacc_id`; reporting manager references `uacc_ext_report_to_uacc_fk` |
| HRMS access roles | `user_groups`, `new_roles` | Visible HRMS-only Primary Admin and Administrator roles required by the ODT |
| Group privileges | `user_privilege_groups` | Copies the existing NIMS administrator privilege configuration to the two new HRMS groups |

Insertion order is departments → designations → employee accounts → employee profiles → ODT-defined HRMS roles and their existing administrator privilege configuration. The script does not create SDL, SSO, synchronization, or employee-to-role mapping records.

## Confirmed schema limitations

- `user_dept` does not have dedicated department-code, department-head or active-status columns. The application uses `is_delete` as its active/soft-delete flag. A department head cannot be persisted without a schema change.
- The current employee profile has one `uacc_ext_dept_id`; it cannot represent the SDL requirement that an employee may belong to multiple departments. A junction table such as `user_department_memberships` is needed for that feature.
- No verified employee-type or currency column exists. The classifications shown above are documentation only; USD is represented by the salary values and script documentation.
- The legacy banking/tax fields are not used. No Indian bank name, IFSC, PAN, INR, payroll history, or tax data is inserted.
- `user_accounts` is the existing HRMS employee-record owner. These records do not create, invite, map, or synchronize SDL users. The ODT names a main SDL organization admin but does not identify a person; without SDL synchronization, no seed employee can safely be assigned to Primary HRMS Admin or HRMS Administrator. Assign those roles manually in HRMS after identifying the organization admin.
- The ODT does not specify a granular permission matrix. The two HRMS roles therefore receive a copy of the existing NIMS administrator group's current privileges; this is a reuse of the framework, not an SDL sync or a new privilege design.
- SDL organization ID, workspace provisioning, admin synchronization, SSO, permission synchronization, and the “Move to HRMS” navigation are application/integration responsibilities. The current HRMS schema and this seed script do not establish them.

## Run and validate

For manual review, inspect `sdl_hrms_us_seed_data.sql` against the target database schema. The ending queries show the five employee count, department/designation/reporting mapping, and whether each employee is present in `user_account_view`. Re-running the complete script is designed not to duplicate department names, designation codes, employee IDs, email addresses, or profile records.
