# Advising Management System (CSE302)

A PHP + MySQL course advising/registration project for an East West University-style semester workflow.

## Features
- Student and Admin roles with login and role-based pages
- Students browse offered courses, instructors, sections, available seats and room/time
- Add/register for a section, drop registration, and view current schedule
- Seat capacity enforced inside a database transaction to prevent overbooking
- Admin CRUD for courses, instructors, semesters and sections; view registrations
- Prepared statements, password hashing, CSRF tokens, server-side validation
- MySQL foreign keys, unique constraints and checks

## Requirements
- PHP 8.0+ with mysqli
- MySQL 8.0+ (or MariaDB with CHECK support)
- Apache/XAMPP/WAMP or PHP built-in server

## Setup (XAMPP)
1. Copy `advising_management_system` into `htdocs`.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Edit `config.php` if your MySQL username/password differs.
5. Visit `http://localhost/advising_management_system/`.
6. Sign in with the seeded accounts below and change passwords before real use.

## Demo accounts
- Admin: `admin@ewubd.edu` / `Admin@123`
- Student: `student@ewubd.edu` / `Student@123`

The SQL seed uses PHP-compatible bcrypt hashes. These are demo credentials only.

## Main files
- `database.sql` — schema, constraints, sample semester/courses/instructors/sections and demo users
- `config.php` — database connection and session/security helpers
- `index.php`, `login.php`, `logout.php` — entry and authentication
- `student_dashboard.php`, `offered_courses.php`, `my_courses.php` — student workflow
- `register_course.php`, `drop_course.php` — registration actions
- `admin_dashboard.php`, `manage_*.php` — admin CRUD and registration overview
- `style.css` — shared UI

## Database design summary
`users` (student/admin) has a one-to-one optional `students` profile. `courses` and `instructors` are independent catalog entities. `semesters` identifies the active term. `sections` links a course, instructor and semester and stores section number, schedule, room, capacity and enrolled count. `registrations` links a student to a section and enforces one registration per student per section. Foreign keys and uniqueness constraints protect referential integrity.

The `sections.enrolled` count is updated transactionally when registering/dropping. The registration endpoint locks the section row before checking capacity, so concurrent requests cannot exceed seats.

## Suggested test cases
1. Login as student; browse offered courses and verify instructor, section, capacity and seats remaining.
2. Register for a section with seats available; confirm it appears in My Courses and remaining seats decreases.
3. Drop the section; confirm it disappears and remaining seats increases.
4. Try registering twice for the same section; the unique constraint prevents duplicates.
5. Fill a section to capacity and attempt one more registration; it must be rejected.
6. Login as admin; add/update/delete a section, course or instructor; confirm the student listing changes.
7. Try opening an admin page as a student; access must be denied.
8. Submit invalid IDs or alter POST data; validation and authorization must reject it.

## Notes for submission
The CSE302 brief also requires an ER model, relational schema, normalization discussion, testing evidence, tool justification, public GitHub repository, and a report of at least 10 pages using the official report template. This implementation provides the application/database foundation; add your team's actual ER diagram, screenshots, test evidence, contribution percentages, and GitHub URL to the report. Instructor approval of the topic is required by the brief.

### Student administration
Admins can use **Manage Students** from the Admin Dashboard to create student accounts, search records, edit student name/email/student number/department/batch year, and delete student accounts. New student passwords are hashed using PHP `password_hash()`.
