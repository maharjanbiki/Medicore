# Hospital Management System (PHP + MySQL)

A simple HMS with login, admin panel, and doctor panel: manage patients, doctors,
medicine inventory, and billing.

## Requirements
- PHP 7.4+ (PDO MySQL extension enabled)
- MySQL or MariaDB
- A local server stack: XAMPP, WAMP, MAMP, or Laragon (easiest way to get PHP + MySQL running)

## Setup

1. **Place the project folder**
   Copy the `hms` folder into your server's web root, e.g.:
   - XAMPP (Windows): `C:\xampp\htdocs\hms`
   - XAMPP (Mac/Linux): `/Applications/XAMPP/htdocs/hms` or `/opt/lampp/htdocs/hms`
   - Laragon: `C:\laragon\www\hms`

2. **Create the database**
   - Start Apache and MySQL from your XAMPP/Laragon control panel.
   - Open phpMyAdmin (`http://localhost/phpmyadmin`).
   - Import `schema.sql` (creates the `hms_db` database and all tables).

3. **Configure the database connection**
   Open `config/db.php` and update `$username` / `$password` if your MySQL
   setup needs them (default XAMPP setup is usually `root` with a blank password,
   which is already set).

4. **Create your first admin account**
   Visit `http://localhost/hms/create_admin.php` in your browser, fill in the
   form, and submit. This safely generates a proper password hash for you.
   **Delete `create_admin.php` afterward** so no one else can create accounts.

5. **Log in**
   Go to `http://localhost/hms/login.php` and log in with the admin account
   you just created.

## What you can do
- **Admin**: add/edit patients, add doctors (creates their login), manage
  medicine inventory (with low-stock warnings), create bills (pick a patient,
  add line items — pulling medicine prices automatically or typing a custom
  item like a consultation fee — and it deducts stock automatically), view/print bills.
- **Doctor**: logs in with the account admin created for them, sees only
  their own assigned patients (read-only).

## Notes / next steps you may want
- Passwords are hashed with PHP's `password_hash()` / `password_verify()`.
- All database queries use PDO prepared statements to prevent SQL injection.
- This is a learning/starter project — for production use you'd also want:
  CSRF tokens on forms, input validation, pagination on long lists, HTTPS,
  and a proper `.env` file instead of hardcoded DB credentials.
