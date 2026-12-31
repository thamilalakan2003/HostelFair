# HostelFair: fair room allocation and fault tracking for university hostels

Individual SDLC project, BICT (Hons), University of Vavuniya. Reg no: 2022/ICTS/142.

## Problem
Hostel rooms are often allocated from paper lists or Excel, students cannot see why they were or were not given a room,
maintenance complaints get lost, and informal room swaps leave records out of date.

## Features
- Student registration and login (role-based: student / warden)
- Points-based priority score with a visible breakdown (distance, year, bursary, special needs)
- Warden allocation screen sorted by score, with gender-matched rooms
- Fault tickets with category, photo upload and status tracking
- Room swap requests with warden approval
- Occupancy dashboard, check-out, CSV export, audit log

## Setup (InfinityFree)
1. In the control panel, create a MySQL database (for example `hostelfair`).
2. Open phpMyAdmin for that database and import `database/schema.sql`.
3. Copy `config/db.local.example.php` to `config/db.local.php` and fill in your details.
4. Upload the project files into `htdocs/`.
5. Open `/setup.php` once to create the warden account, then delete `setup.php`.

## Setup (XAMPP)
Same steps, with host `localhost`, user `root`, empty password, and the folder in `htdocs/hostelfair`.

## Stack
PHP 8 (PDO), MySQL, HTML/CSS. Tools: XAMPP, VS Code, Git/GitHub.

## Security notes
Prepared statements, password_hash, CSRF tokens, output escaping, upload type/size checks.

## Docs
Put your proposal, SRS, diagrams and test report in `docs/`.
