# HostelFair

**Fair room allocation and fault tracking for university hostels**

A PHP + MySQL web application that replaces paper lists, Excel sheets and WhatsApp messages in hostel management with a transparent, trackable process.

> Individual SDLC project, TICT3153 Software Engineering (ICT Expo 5.0)
> **Student:** Sivanathan Thamilalakan, **Reg. No:** 2022/ICTS/142
> BICT (Hons), University of Vavuniya, Sri Lanka

---

## The problem

In many university hostels, rooms are allocated by hand and maintenance is handled informally:

1. **Allocation disputes.** Students cannot see why they were, or were not, given a room.
2. **Lost complaints.** Broken fans, taps and lights are reported verbally or by message, with no record or follow-up.
3. **Informal room swaps.** Students swap rooms without telling the warden, so records go out of date.

## The solution

HostelFair gives each applicant a **priority score with a visible breakdown**, lets students **report faults and follow their status**, and requires **warden approval for room swaps**.

**Users:** hostel warden (admin), resident and applicant students.

## Features

| Area | What it does |
|---|---|
| Accounts | Student registration, role-based login (student / warden), logout |
| Application | Student enters distance, academic year, bursary and special-needs status, then receives a score with an explanation |
| Allocation | Warden sees applicants ranked by score and allocates them to rooms with free beds in the matching gender hostel |
| Rooms | Add rooms, view occupancy per room, check students out |
| Fault tickets | Category, description and optional photo; status moves open, in progress, resolved |
| Room swaps | Student requests a move to a room with space; warden approves or rejects |
| Dashboard | Waiting applications, unresolved faults, pending swaps, occupancy bars per hostel |
| Reports | CSV export of current allocations; audit log of key actions |

## Priority score

Higher score means higher priority. The breakdown is shown to the student and the warden.

| Factor | Points |
|---|---|
| Distance from home | 1 point per 5 km, max 40 |
| Academic year | Year 1 = 15, Year 2 = 10, Year 3 = 10, Year 4 = 5 |
| Bursary / Mahapola | 20 |
| Medical / special need | 30 |

The formula is in `compute_score()` in `includes/functions.php` and can be changed to match a hostel's own rules.

## Technology stack

- **Frontend:** HTML5, CSS3 (responsive)
- **Backend:** PHP 8 (PDO)
- **Database:** MySQL
- **Tools:** XAMPP, phpMyAdmin, VS Code, Git/GitHub
- **Process:** Agile (Scrum-lite), 4 sprints

## Project structure

```
hostelfair/
├── admin/        warden pages: dashboard, allocate, rooms, tickets, swaps, export
├── student/      student pages: dashboard, apply, tickets, swap
├── auth/         login, register, logout
├── includes/     header, footer, shared functions
├── config/       database connection
├── database/     schema.sql
├── assets/       style.css, uploads/ (fault photos)
├── docs/         proposal, SRS, diagrams, test report
├── index.php     redirects by role
└── setup.php     one-time warden account creation (delete after use)
```

## Installation (XAMPP / WAMP)

**Requirements:** PHP 8+, MySQL/MariaDB, Apache.

1. Copy the project folder to `C:\xampp\htdocs\hostelfair` (the folder name must match `BASE` in `config/db.php`).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, go to **Import**, choose `database/schema.sql` and click **Go**.
4. Check `config/db.php`: set the MySQL username and password (XAMPP default: user `root`, empty password).
5. Open `http://localhost/hostelfair/setup.php` once to create the warden account, then **delete `setup.php`**.
6. Open `http://localhost/hostelfair/`.

**Default warden login:** `warden@hostel.local` / `Warden@123`. Change this password after first login.

Students create their own accounts at `/auth/register.php` (registration number format: `2022/ICTS/142`).

## How to use

**Student:** register, log in, apply with your details and see your score, wait for allocation, then report faults or request a swap from the menu.

**Warden:** log in, open *Allocate* to see applicants ranked by score, pick a room and allocate. Use *Faults* to update ticket status, *Swaps* to approve or reject requests, and *Rooms* to add rooms or check students out.

## Database

Tables: `users`, `hostels`, `rooms`, `applications`, `allocations`, `tickets`, `swap_requests`, `audit_log`.
A room is full when its active allocations (`end_date IS NULL`) reach its `capacity`.

## Security measures

- Passwords hashed with `password_hash()` (bcrypt)
- Prepared statements (PDO) against SQL injection
- Output escaping against XSS
- CSRF token on every form
- Session ID regenerated at login
- Role checks on every protected page
- Photo uploads limited to JPG/PNG under 2 MB, with PHP execution disabled in `assets/uploads/`

## Development process

Built with **Agile (Scrum-lite)**, chosen because requirements changed as feedback came in.

| Sprint | Goal |
|---|---|
| 1 | Login, roles, rooms and student accounts |
| 2 | Applications and points-based allocation |
| 3 | Fault tickets and swap requests |
| 4 | Dashboard, reports, testing and usability evaluation |

## Documentation

Project documents are in the `docs/` folder: proposal, SRS, diagrams (use-case, activity, ER), test report and usability evaluation.

## Testing

Test cases and results are in `docs/`. A usability evaluation (SUS questionnaire) is planned with real users.

## Known limitations and future work

- No email or SMS notifications
- No online payments or fee billing
- English-only interface (Tamil/Sinhala labels planned)
- Single warden role; no separate maintenance-staff login

## Author

**Sivanathan Thamilalakan**, 2022/ICTS/142
Department of ICT, University of Vavuniya

## License

Created for academic purposes as part of a university course project.
