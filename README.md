# PHP Quiz Exam System

A mobile-responsive quiz/exam platform with:
- Student login using roll number, name, and section (A/B/C/D)
- Fullscreen exam mode + tab/fullscreen exit warnings
- Per-question answer storage in MySQL
- Admin panel for quiz creation, participation analytics, attempt filtering, and detailed answer review
- CSV export for marks/attempts (Excel compatible)

## 1) Setup

1. Create DB tables:
```bash
mysql -u root -p < sql/schema.sql
```
2. Update DB credentials in `config.php`.
3. Serve with PHP:
```bash
php -S 0.0.0.0:8000
```
4. Open:
- Student: `http://localhost:8000/index.php`
- Admin: `http://localhost:8000/admin/login.php`

## 2) Admin default login
- Username: `admin`
- Password: `ChangeMe123!`

> Change credentials immediately in `config.php`.

## 3) Anti-cheat notes
Browser security does **not** allow fully blocking screenshots on all devices/OS.
This project includes best-effort warnings:
- Fullscreen enforcement with auto-submit after repeated exits
- Tab switch detection warning
- PrintScreen / devtools shortcut interception where possible

For stricter proctoring, combine with:
- Classroom invigilation
- Safe exam browsers / device management
- Server-side proctoring logs

## 4) Planning summary
If you want to extend this into production, next steps:
1. Add role-based authentication from DB.
2. Add question import via CSV/Excel.
3. Add per-quiz timer configuration.
4. Add negative marking, randomization, and question banks.
5. Add audit logs and IP/device tracking.
6. Add API + frontend framework if scale is large.
