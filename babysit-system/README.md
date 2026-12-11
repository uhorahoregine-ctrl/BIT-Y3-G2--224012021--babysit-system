Markdown# Online Baby Sitting Service System

A full-stack academic web application where parents search and book babysitters, and sitters manage availability, booking statuses, and records. Built with **Vanilla PHP**, **Vanilla JavaScript**, **HTML5**, **CSS3**, and **MySQL (PDO)** using **PSR-4 autoloading**, a **Front Controller**, and a **3NF relational database**.

---

## 1. Student & Project Information

- **Student Name:** UHORAHO REGINE
- **Registration Number:** 224012021
- **Project Title:** Online Baby Sitting Service System
- **Description:** Parents book babysitters; sitters manage availability and payments.
- **Tech Stack:** HTML5, CSS3 (Flexbox, Grid, CSS Variables, Media Queries), Vanilla JavaScript (DOM, Events, Fetch/AJAX, Debounce, AbortController), Vanilla PHP (Sessions, Front Controller, PSR-4 Autoloading, MVC-style layers, PDO Prepared Statements), and MySQL (InnoDB, utf8mb4, 3NF).

---

## 2. System Architecture & Design

The application follows a **three-tier architecture** separating presentation, application logic, and database persistence:

- **Presentation Layer (`includes/`, `pages/`, `css/`, `js/`):** Responsive layouts without external CSS/JS frameworks, client-side date validation, modal Add/Edit dialogs, and asynchronous live search using `fetch()`, debounce, and `AbortController`.
- **Application Layer (`index.php`, `api/`, `src/`):**
  - `index.php` acts as the **Front Controller** handling routing (`home`, `register`, `login`, `bookings`, `dashboard`, `logout`) and `404` responses.
  - `src/Controllers/` (`AuthController`, `BookingController`, `DashboardController`) manages HTTP requests, CSRF verification, validation, and **Post-Redirect-Get (PRG)** redirects with session flash notifications.
  - `src/Models/` (`UserModel`, `SitterModel`, `BookingModel`) executes parameterized SQL queries via `PDO`.
  - `src/Services/` (`BookingCalculator`) calculates total booking cost from duration and hourly rate.
  - `src/Validators/` (`FormValidator`) enforces server-side input validation.
  - `src/Support/` (`Security`, `Flash`) provides CSRF token generation/verification (`random_bytes()` + `hash_equals()`), XSS output escaping (`htmlspecialchars()`), and flash message management.
- **Data Layer (`database/schema.sql`, `database/seed.sql`):**
  - **4 Normalized Entities (3NF):** `users`, `babysitters`, `parents`, and `bookings`.
  - **Referential Integrity & Trigger:**
    - `bookings.sitter_id` uses **`ON DELETE RESTRICT`** so a babysitter cannot be deleted while booked by a parent.
    - `bookings.parent_id` uses **`ON DELETE CASCADE`** so deleting a parent automatically removes their related bookings.
    - Trigger `trg_users_after_insert_parent` automatically creates a `parents` profile when a user registers with `role = 'parent'`.

---

## 3. Folder Structure & Database Table Structure

### Folder Structure

```text
babysit-system/
├── api/
│   └── search_sitters.php          # JSON API endpoint for live babysitter search
├── config/
│   └── database.php                # Database credentials & PDO connection helper
├── css/
│   └── style.css                   # Responsive styling, green/gray theme, modal & flash alerts
├── database/
│   ├── schema.sql                  # 3NF tables, PK/FK constraints, trigger
│   └── seed.sql                    # Sample users, babysitters, parents, bookings
├── includes/
│   ├── header.php                  # Shared header, role-based nav, flash banner
│   └── footer.php                  # Shared footer & JavaScript includes
├── js/
│   ├── app.js                      # Fetch search, debounce, AbortController, modal, confirms
│   └── validation.js               # Client-side booking time validation
├── pages/
│   ├── home.php                    # Landing page (clean background color, no hero image)
│   ├── login.php                   # Login form with old input repopulation
│   ├── register.php                # Registration form with role selection
│   ├── bookings.php                # Parent search, sitter selection, booking form & history
│   ├── dashboard.php               # Sitter CRUD (modal add/edit), booking status, parents
│   └── logout.php                  # Session & cookie cleanup and redirect
├── src/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BookingController.php
│   │   └── DashboardController.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── SitterModel.php
│   │   └── BookingModel.php
│   ├── Services/
│   │   └── BookingCalculator.php
│   ├── Support/
│   │   ├── Security.php
│   │   └── Flash.php
│   └── Validators/
│       └── FormValidator.php
├── index.php                       # Front Controller & PSR-4 autoloader
└── README.md                       # Complete project documentation & test plan


| Test ID | Category | Action / Input | Expected Result | Status |

| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Happy Path | Access `index.php?route=home` homepage | Homepage loads cleanly with role navigation and clear action buttons. | **PASS** |


| **TC-02** | Failure Path | Submit `register` form with short password or invalid email | Client-side and server-side validation trigger error notification and block registration. | **PASS** |


| **TC-03** | Happy Path | Register a new parent user with valid `username`, `email`, and `password` | User data stored in `users` table with `password_hash()` and synced to `parents`; redirects to `login` with success notification. | **PASS** |


| **TC-04** | Failure Path | Register with an already existing `email` or `username` | Duplicate check rejects request, shows error notification, and inserts no duplicate row. | **PASS** |


| **TC-05** | Happy Path | Login at `login` with valid sitter credentials (`jane@babysit.com` / `password123`) | Session created and regenerated; user authenticated as `sitter` and redirected to `index.php?route=dashboard`. | **PASS** |


| **TC-06** | Failure Path | Login at `login` with a valid email and incorrect password | `password_verify()` fails; error notification displayed and access denied. | **PASS** |


| **TC-07** | Happy Path | Sitter adds or edits a babysitter via `+ Add Babysitter` / `Edit` modal on `dashboard` | Record inserted or updated in `babysitters` via prepared statement with CSRF validation; table and notification update cleanly. | **PASS** |


| **TC-08** | Failure Path | Attempt to delete a babysitter who has an active booking in `bookings` | Foreign Key (`ON DELETE RESTRICT`) and booking count check prevent deletion safely and display an error notification. | **PASS** |


| **TC-09** | Happy Path | Parent books an available sitter (`Jane Doe`, `$15/hr`) for 3 hours on `bookings` | Booking saved in `bookings` with server-calculated `total` (`45.00`) and status `Pending`; booking history updates. | **PASS** |


| **TC-10** | Happy Path | Search babysitters by name or starting letter (`?q=J`) on `bookings` | JavaScript `Fetch API` (with debounce and `AbortController`) queries `api/search_sitters.php` and updates table rows without reloading the page. | **PASS** |