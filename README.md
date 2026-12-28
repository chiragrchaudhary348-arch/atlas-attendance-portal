# ATLAS Attendance Portal

A college attendance system built with PHP, MySQL and plain JavaScript. A class representative (CR) or mentor marks attendance, students check their own, and parents get letters or WhatsApp messages when attendance is low.

> Every name, roll number, birthdate and the college in this repository is made up. It is demo data.

![Dashboard](screenshots/dashboard.jpg)

## Features

- **Three roles:** CR, Mentor and Student, each with their own screens.
- **Two attendance policies from the same marks:** *Modular* counts every lecture. *Aggregate* marks the whole day absent if any lecture is missed.
- **Timetable:** multiple schedules, holidays and cancelled lectures.
- **Correction requests:** a student asks, the CR or mentor approves or rejects.
- **Reports:** dashboard charts, a month-wise report, a below-percentage filter, printing, and CSV import and export.
- **Letters to parents** in English or Gujarati, one at a time or in bulk.
- **WhatsApp messages** to students and parents through `wa.me` links (mentor only).
- **AI assistant** (with your own API key): answers questions, reads a photo of an attendance sheet, and asks before it changes any data.
- **Mobile first:** installable as an app (PWA), with light and dark themes.
- **Audit log** of changes.

## Screenshots

| Mark attendance | Month-wise report |
|---|---|
| ![Attendance](screenshots/attendance.jpg) | ![Report](screenshots/report.jpg) |

<p>
  <img src="screenshots/login-mobile.jpg" alt="Login on a phone" width="260">
  <img src="screenshots/student-mobile.jpg" alt="Student home on a phone" width="260">
  <img src="screenshots/letter.jpg" alt="Printed letter" width="320">
</p>

## Tech stack

PHP 8 (PDO), MySQL or MariaDB, vanilla JavaScript, Tailwind CSS, Chart.js, service worker and web app manifest.

## Run it on your computer (XAMPP)

1. Install XAMPP with PHP 8 or newer, then start **Apache** and **MySQL**.
2. Copy this folder into `htdocs`, for example `C:\xampp\htdocs\atlas`.
3. Open `http://localhost/atlas/`. The database, tables and demo data are created on first run.

If your MySQL user is not `root` with an empty password, create a `.env` file next to `backend.php`:

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=atlas_demo_db
DB_USER=your_user
DB_PASS=your_password
```

The AI assistant needs the PHP `curl` and `openssl` extensions and an API key, which you add inside the app. It accepts Google, Claude, Groq, OpenRouter, Cerebras, xAI and OpenAI keys; photo and PDF reading depends on the provider.

## Demo logins

| Role | Username | Password |
|---|---|---|
| CR | `democr` | `DemoCr@123` |
| Mentor | `demomentor` | `DemoMentor@123` |
| Student | `24D001` | `01012006` (birthdate; asks for a new password) |

Change these before using the app with real people.

## Security

- Passwords are stored with `password_hash()`.
- Database queries use PDO prepared statements.
- Every request that changes data needs a CSRF token.
- Login attempts are rate limited, and the session ID is renewed at login.
- Session cookies are `HttpOnly` and `SameSite`; a Content Security Policy is sent.
- A saved API key is encrypted with AES-256-GCM.
- CSV export guards against spreadsheet formula injection.
- `.htaccess` blocks private files on Apache.

## Project layout

| File | What it does |
|---|---|
| `frontend.php` | The single-page interface |
| `backend.php` | JSON API, database schema and seed data |
| `assistant.php` | AI assistant |
| `sw.js`, `manifest.json`, `icons/` | Installable app |
| `build/`, `assets/` | Tailwind configuration and built files |

## Author

**Chirag Chaudhary**, BCA student.
