# TORQUE — Garage Service Booking System

A login-protected car service booking system built with HTML, CSS, JavaScript, PHP, and MySQLi, for XAMPP.

## 1. Setup (XAMPP)

1. Copy the whole `garage-system` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, click **Import**, and import `sql/garage_db.sql`.
   This creates the `garage_db` database with two tables: `users` and `appointments`.
4. Visit `http://localhost/garage-system/` in your browser. You'll land on the login page.
5. Click **Create one** to register an account, then log in and book an appointment.

If your MySQL root user has a password, update it in `includes/db_connect.php`.

## 2. File Map

```
garage-system/
├── index.php              # redirects to login or dashboard
├── login.php               # login form + PHP auth logic
├── register.php             # registration form + PHP insert logic
├── dashboard.php            # booking form + appointment list (protected page)
├── book_appointment.php    # PHP form processor (POST → MySQLi insert)
├── logout.php               # destroys session
├── includes/
│   ├── db_connect.php       # MySQLi connection
│   └── auth.php             # session_start() + require_login() guard
├── css/style.css            # all styling (flexbox layout, design system)
├── js/script.js             # validation + interactivity
└── sql/garage_db.sql        # database schema
```

## 3. How this maps to the rubric

### HTML & CSS Implementation (8)
- **HTML** — semantic structure across `login.php`, `register.php`, `dashboard.php`: forms, labels bound to inputs via `for`/`id`, `<select>`, `<textarea>`.
- **CSS** — single stylesheet `css/style.css` using CSS custom properties (`:root` variables) for a consistent design system (colors, fonts, spacing).
- **Flexbox** — used throughout: `.auth-wrap` (split login/register panel), `.stats-row`, `.dash-grid`, `.tickets-grid`, `.service-list li`, `.field-row`. Point these out directly when demonstrating.
- **Consistency/design** — one shared stylesheet across all pages, a defined color palette (charcoal/amber "workshop" theme), consistent button/input styles, and the "ticket" card as a signature repeating element.

### JavaScript Functionality & Validation (6)
- **Interactive functionality** (`js/script.js`): show/hide password toggle, live password-strength meter, live character counter on the notes field, a toast notification system, and the date picker being restricted to today-or-later.
- **Form validation**: every form (`registerForm`, `loginForm`, `bookingForm`) validates on `input`/`change` (live, field-by-field) and again on `submit` (blocking submission with `e.preventDefault()` if invalid).
- **Demonstration of validation behaviour**: type an invalid email, a short password, mismatched passwords, or leave a required booking field empty — the field border turns red/green and an inline message appears live, in real time, before the form is even submitted.

### PHP Form Processing (8)
- **PHP implementation**: `register.php`, `login.php`, and `book_appointment.php` each process a form.
- **Form data received correctly**: `$_POST['field_name']` is read for every input, trimmed, and validated server-side (never trust client-side JS alone).
- **POST method demonstrated**: every `<form>` uses `method="POST"`, and `book_appointment.php` explicitly checks `$_SERVER['REQUEST_METHOD'] !== 'POST'` before doing anything.
- **Appropriate processing/output**: passwords are hashed with `password_hash()`/verified with `password_verify()`; validation errors are collected and displayed back to the user; on success the user is redirected (POST-redirect-GET pattern) with a confirmation message.

### MySQLi & Database Integration (8)
- **Database connection**: `includes/db_connect.php` opens a `mysqli` connection, reused across all pages via `require_once`.
- **Data insertion**: `register.php` inserts new users; `book_appointment.php` inserts new appointments — both use **prepared statements** (`->prepare()` + `->bind_param()`) to prevent SQL injection.
- **Data retrieval**: `dashboard.php` runs a prepared `SELECT` to fetch only the logged-in user's appointments (`WHERE user_id = ?`), ordered by date.
- **Display of retrieved records**: results are looped with `foreach` and rendered as "service ticket" cards, including live stats (total/pending/completed) computed from the retrieved rows.

## 4. Suggested live demo flow

1. Show `login.php` / `register.php` side by side → point out the shared CSS design system and flexbox split-panel layout.
2. Try to register with a bad email / short password → show the live red validation state, then fix it and submit → PHP re-validates server-side and inserts the hashed password into `users`.
3. Log in → land on `dashboard.php`, which retrieves and displays appointments (empty state first).
4. Submit the booking form with a past date → show client-side block, then intentionally bypass JS (or just demonstrate) that `book_appointment.php` also re-validates server-side.
5. Submit a valid booking → redirected back to the dashboard, new ticket card appears, stats update — this is the INSERT + SELECT + display loop completing live.
