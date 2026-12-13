# CampusLab — Tech & Innovation Conference Website

A full-stack website for **CampusLab**, a tech and innovation conference (December 15–17, 2026) hosted at the University of Constantine 3, Nouvelle Ville Ali Mendjeli, Algeria.

Visitors can explore the program, speakers and venue, and register as participants. Organizers manage registrations from a private admin panel: they review each participant, confirm or reject registrations, and track the conference capacity.

> School project built with PHP, MySQL and Bootstrap.

---

## Features

### Public website

- Responsive home page: hero, about and objectives, speakers, venue, FAQ, photo gallery and contact section
- Interactive 3-day program (Day 2 and Day 3 currently contain placeholder sessions)
- **Get Directions** button that opens Google Maps at the university address
- Navigation that highlights the section currently in view and closes itself on mobile

### Registration

- Three-part form: personal information, participant details, terms and conditions
- Participant categories: Student, Professional, Academic
- Enrollment certificate field that appears **only for students** (PDF, JPG or PNG)
- **Session picker**: tappable cards instead of a multi-select list, with a live "N sessions selected" counter, built for mobile
- Server-side validation: errors are shown next to each field and the user's previous input is kept
- A registration reference (for example `CL-000042`) is shown after a successful registration

### Admin panel (`/admin`)

- Secure administrator login and logout
- **Dashboard** with total, confirmed, pending and rejected registrations, plus a capacity bar
- **Participant management**: search by name or email, filter by category and status
- **Participant details**: personal information, selected sessions, registration date, accepted terms and the uploaded certificate
- **Confirm or reject** pending registrations (a processed registration cannot be changed again)
- **Capacity control**: pending and confirmed registrations occupy places, and a registration cannot be confirmed when capacity is exceeded

---

## Tech stack

| Area | Tools |
|------|-------|
| Backend | PHP with PDO (prepared statements) |
| Database | MySQL / MariaDB (InnoDB, row locking for capacity checks) |
| Frontend | HTML5, CSS3 (custom properties), Bootstrap 5 (local copy) |
| Scripting | Vanilla JavaScript |
| Fonts | [Archivo](https://fonts.google.com/specimen/Archivo) and [Chakra Petch](https://fonts.google.com/specimen/Chakra+Petch) via Google Fonts |

---

## Project structure

```
.
├── index.php                  # Home page
├── registration.php           # Conference registration page
├── admin/                     # Administrator area
│   ├── login.php              # Login form
│   ├── auth.php               # Login processing
│   ├── logout.php             # Logout (POST + CSRF token)
│   ├── dashboard.php          # Statistics and capacity
│   ├── registrations.php      # Search, filter, list participants
│   ├── registration_details.php  # One participant + decision buttons
│   ├── update_status.php      # Confirm / reject handler
│   ├── view_certificate.php   # Protected certificate viewer
│   └── includes/
│       └── auth_check.php     # Session guard for admin pages
├── includes/
│   └── registration_handler.php  # Processes the registration form
├── config/
│   └── database.php           # PDO connection (not committed, see setup)
└── assets/
    ├── css/
    │   ├── style.css          # Public site styles (design tokens at the top)
    │   └── admin.css          # Admin panel styles
    ├── js/
    │   ├── script.js          # Public site behavior
    │   └── session-picker.js  # Session cards counter and validation
    ├── images/                # Photos used across the site
    └── vendor/
        ├── bootstrap/         # Bootstrap CSS and JS (local copy)
        └── jquery/            # jQuery (loaded on the home page)
```

---

## Getting started

### Requirements

- PHP 7.4 or newer (PHP 8.x recommended) with the PDO MySQL extension
- MySQL or MariaDB (InnoDB tables)
- A web server such as Apache (XAMPP, WAMP or MAMP work well) or PHP's built-in server

### Installation

1. **Clone the repository**

   ```bash
   git clone <your-repository-url>
   cd <repository-folder>
   ```

2. **Create the database** and import the project's SQL schema. The code expects these tables:

   | Table | Purpose |
   |-------|---------|
   | `registrations` | Participants: name, email, phone, organization, category, `status` (`pending`, `confirmed`, `rejected`), certificate path, terms acceptance date, creation date |
   | `sessions` | Conference sessions offered in the form |
   | `registration_sessions` | Links each registration to its selected sessions |
   | `conference_settings` | One row (`setting_id = 1`) holding `max_capacity` |
   | administrators | Admin accounts (see `admin/auth.php` for the expected table and columns) |

3. **Configure the connection** in `config/database.php` so it exposes a PDO instance named `$pdo` (with exceptions enabled and fetch mode set to associative arrays).

4. **Create an administrator account** in the database. Passwords must be stored as hashes, never in plain text.

5. **Make the certificate upload folder writable** by the web server.

6. **Run the project**

   ```bash
   php -S localhost:8000
   ```

   Then open <http://localhost:8000/index.php>, or `http://localhost/<folder-name>/index.php` with XAMPP.
   The admin area is at `/admin/login.php`.

> An internet connection is needed for the Google Fonts. Offline, the site falls back to Arial and still works.

---

## Configuration

**Conference capacity**

```sql
-- Limit the conference to 150 places
UPDATE conference_settings SET max_capacity = 150 WHERE setting_id = 1;

-- Remove the limit
UPDATE conference_settings SET max_capacity = NULL WHERE setting_id = 1;
```

Pending and confirmed registrations occupy places. Rejected registrations do not.

**Look and feel**

- Colors, fonts and spacing: edit the design tokens in the `:root` block at the top of `assets/css/style.css` (and the matching tokens at the top of `assets/css/admin.css`). The palette is navy `#0E1F2F`, dusk blue `#364A75`, soft fawn `#D1B17C`, antique white `#F8E6D2`.
- Section background: change `--surface-alt` to `var(--blue-light)` for a warmer, peach look.

**Content**

- University address for Get Directions: `UNIVERSITY_ADDRESS` at the top of `assets/js/script.js`.
- Day 2 and Day 3 program: the `PLACEHOLDER_PROGRAM` object in `assets/js/script.js`. Day 1 is written directly in `index.php`.
- Sessions offered in the registration form: the `sessions` table, and the matching cards in `registration.php`.

---

## Security

- All database queries use PDO prepared statements
- All output is escaped with `htmlspecialchars`
- Admin pages require an authenticated session
- State-changing admin actions (logout, confirm, reject) are POST requests protected by a CSRF token
- Capacity checks run inside a database transaction with row locking, so two simultaneous requests cannot exceed the limit
- A registration that has been confirmed or rejected cannot be changed again
- Student certificates are viewed through a protected admin page

**Before going live:** use HTTPS, choose a strong administrator password, keep `config/database.php` out of version control (add it to `.gitignore`), and make sure the certificate upload folder cannot be browsed or executed directly.

---

## Project status

| Feature | Status |
|---------|--------|
| Responsive public website | Done |
| Navigation, program tabs, venue directions | Done |
| Registration form with server-side validation | Done |
| Session picker (mobile-friendly) | Done |
| Admin login, dashboard, participant management | Done |
| Confirm / reject with capacity check | Done |
| Day 2 and Day 3 program | Placeholder content |
| Contact form sending | Coming soon (popup shown) |
| Speakers page, full program PDF, photo gallery page | Coming soon (popup shown) |
| Terms of Use page | Coming soon |

**Ideas for next steps**

- Send a confirmation or rejection email when the status changes
- Show the real remaining capacity on the public registration page
- Add an admin screen to change the capacity and manage sessions
- Export participants to CSV or Excel
- Add the real program, speakers and terms of use

---

## Known limitations

- The venue icons use Bootstrap Icons classes (`bi bi-...`), but the Bootstrap Icons stylesheet is not included yet, so those icons do not display.
- The contact form is not connected to a backend yet.
- The registration page shows a static capacity message instead of live numbers.

---

## Credits

- [Bootstrap 5](https://getbootstrap.com/), the layout and components framework
- [Google Fonts](https://fonts.google.com/), the Archivo and Chakra Petch typefaces
- Hero background photo by Jibarofoto on [Pexels](https://www.pexels.com/)

---

## Authors

Add the team members' names here.

## License

Add a license here (for example MIT), or state that the project is for educational purposes only.
