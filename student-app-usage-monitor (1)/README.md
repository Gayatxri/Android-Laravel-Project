# Student App Usage Monitoring System

Privacy-first Android (`Java`, `WorkManager`, `UsageStatsManager`) + Laravel (`PHP 8.2+`, `MySQL`, `maatwebsite/excel`) system using **only** the student's College Register Number (`register_number`) — no phone numbers are ever collected.

## 1. GitHub Actions APK Build

Push this repository to GitHub (on `main` or `master`, or trigger manually via **Actions -> Build Android APK -> Run workflow**).

- **Debug APK** (`http://10.0.2.2:8000` for Android Emulator -> local Laravel): built automatically and uploaded as `student-usage-monitor-debug-apk`.
- **Release APK**: built automatically and uploaded as `student-usage-monitor-release-apk`. Configure optional repository secrets in **Settings -> Secrets and variables -> Actions**:
  - `API_BASE_URL` (e.g. `https://monitor.yourcollege.edu`)
  - `MONITOR_API_KEY` (must match `MONITOR_API_KEY` in Laravel `.env`)
  - `KEYSTORE_BASE64`, `KEYSTORE_PASSWORD`, `KEY_ALIAS`, `KEY_PASSWORD` (optional release signing)

## 2. Laravel Backend Setup

1. Create a fresh Laravel 11/12 project and install `maatwebsite/excel`:
   ```bash
   composer create-project laravel/laravel monitor-server
   cd monitor-server
   composer require maatwebsite/excel
   ```
2. Copy all files from `laravel-backend/` into your Laravel project root (merging `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`).
3. Configure `.env` (see `laravel-backend/.env.example`), create the MySQL database, and run migrations:
   ```bash
   php artisan migrate
   ```
4. Create an admin user in `users` table (used by `auth.basic` on `/admin/report`), then start the server:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
5. Open `http://localhost:8000/admin/report` to upload an `.xlsx` roster (`Reg Number`, `Student Name`), pick a date and time window, and download the Excel report.
