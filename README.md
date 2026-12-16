# HostelFair

A fair, transparent hostel room allocation and management system built with **PHP** and **MySQL**.

Students apply for a hostel room and receive a priority score that is calculated from their answers and shown to them, so they can see exactly how their priority was decided. Wardens review applicants in score order, allocate rooms, handle maintenance tickets and room-swap requests, and export allocation reports.

## Features

### Students
- Register and log in (separate boys and girls hostel blocks, matched by gender)
- Apply for a room with an automatic, explained priority score
- View current room allocation and application status
- Raise maintenance tickets (electrical, plumbing, furniture, other) with an optional photo
- Request a room swap

### Warden (admin)
- Dashboard overview
- Allocate rooms to pending applicants, sorted by score (highest first), or reject applications
- Manage rooms and hostels
- Track and update maintenance tickets (open, in progress, resolved)
- Approve or reject swap requests
- Export current allocations as CSV
- Audit log of actions

## Priority scoring

| Factor | Points |
|---|---|
| Distance from home | 1 point per 5 km, max 40 |
| Academic year | Year 1 = 15, Year 2 and 3 = 10, Year 4 = 5 |
| Bursary / Mahapola | 20 |
| Medical or special need | 30 |

The breakdown is stored with each application and shown to the student. The scoring logic is in `compute_score()` in `includes/functions.php`, so you can adjust the weights there.

## Tech stack

- PHP 7.4+ (PDO, sessions)
- MySQL / MariaDB
- Plain HTML and CSS (no framework)

## Project structure

```
hostelfair/
├── admin/          Warden pages (dashboard, allocate, rooms, tickets, swaps, export)
├── auth/           Login, register, logout
├── student/        Student pages (dashboard, apply, tickets, swap)
├── includes/       Shared header, footer and helper functions
├── config/         Database configuration
├── database/       schema.sql (tables and sample hostels/rooms)
├── assets/         CSS and uploaded ticket photos
├── setup.php       One-time warden account creation
└── index.php       Entry point (redirects by role)
```

## Installation

### 1. Clone the repository

```bash
git clone https://thamilalakan2003.github.io/HostelFair/
```

Place the folder in your web server's document root (for example `htdocs` in XAMPP or `www` in WAMP).

### 2. Create the database

Import the schema:

```bash
mysql -u if0_43705192 -p < database/schema.sql
```

Or import `database/schema.sql` through phpMyAdmin. It creates the `hostelfair` database, all tables, two sample hostels and six sample rooms.

### 3. Configure the database connection

```bash
cp config/db.example.php config/db.php
```

Edit `config/db.php` with your own host, database name, username and password. If you do not install into `/hostelfair/`, also change the `BASE` constant.

### 4. Create the warden account

Open this once in your browser:

```
https://thamilalakan2003.github.io/HostelFair/setup.php
```

Then **delete `setup.php`** immediately.

Default warden login (change the password after first login or edit `setup.php` before running it):

- Email: `warden@hostel.local`
- Password: `Warden@123`

### 5. Use the app

Visit `https://thamilalakan2003.github.io/HostelFair/`. Students can register themselves; the warden logs in with the account above.

## Security notes

- Passwords are hashed with `password_hash()`.
- All database queries use prepared statements.
- Forms are protected with CSRF tokens and output is escaped.
- `assets/uploads/` has an `.htaccess` that disables script execution.
- Never commit `config/db.php`. It is listed in `.gitignore`.
- Delete `setup.php` after creating the warden account.

## Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License

Add a license of your choice (for example MIT) and describe it here.
