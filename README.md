# CampusLab — Tech & Innovation Conference Website

A responsive website for **CampusLab**, a tech and innovation conference (December 15–17, 2026) hosted at the University of Constantine 3, Nouvelle Ville Ali Mendjeli, Algeria. Visitors can browse the program, speakers and venue, get in touch with the organizers, and fill in the conference registration form.

> School project. The registration and contact forms are front-end only for now (see [Project status](#project-status)).

---

## Features

**Home page (`index.php`)**
- Hero section with event date, location and call-to-action buttons
- About section with the conference vision and three key objectives
- Interactive 3-day program (Day 2 and Day 3 contain placeholder sessions)
- Speakers section
- Venue section with a **Get Directions** button that opens Google Maps at the university address
- FAQ accordion
- Photo gallery
- Contact section with a message form
- Mobile-friendly navigation that highlights the section you are viewing

**Registration page (`registration.php`)**
- Personal information, participant details and terms sections
- Participant category (Student / Professional / Academic)
- Enrollment certificate field that appears **only for students**, with file type and size checks (PDF, JPG, PNG, max 5 MB)
- Multiple session selection
- Form validation, then a "coming soon" popup when the form is complete

---

## Tech stack

| Area | Tools |
|------|-------|
| Markup | HTML5 (PHP for the footer year) |
| Styling | CSS3 with custom properties, Bootstrap 5 (local copy) |
| Scripting | Vanilla JavaScript (no dependencies beyond Bootstrap's bundle) |
| Fonts | [Archivo](https://fonts.google.com/specimen/Archivo) and [Chakra Petch](https://fonts.google.com/specimen/Chakra+Petch) via Google Fonts |

---

## Project structure

```
.
├── index.php               # Home page
├── registration.php        # Conference registration page
├── assets/
│   ├── css/
│   │   └── style.css       # All custom styles (design tokens at the top)
│   ├── js/
│   │   └── script.js       # Shared script for both pages
│   ├── images/             # Photos used across the site
│   └── vendor/
│       ├── bootstrap/      # Bootstrap CSS and JS (local copy)
│       └── jquery/         # jQuery (loaded on the home page)
└── README.md
```

---

## Getting started

The pages use a small amount of PHP (`date("Y")` in the footer), so they need a PHP-capable server to display correctly.

**Option 1: PHP built-in server**

```bash
git clone <your-repository-url>
cd <repository-folder>
php -S localhost:8000
```

Then open <http://localhost:8000/index.php>.

**Option 2: XAMPP / WAMP / MAMP**

Copy the project folder into `htdocs` (or `www`), start Apache, and open `http://localhost/<folder-name>/index.php`.

> An internet connection is needed for the Google Fonts. Offline, the site falls back to Arial and still works.

---

## Customization

- **Colors, fonts, spacing:** edit the design tokens in the `:root` block at the top of `assets/css/style.css`. The palette is navy `#0E1F2F`, dusk blue `#364A75`, soft fawn `#D1B17C`, antique white `#F8E6D2`.
- **Section background:** change `--surface-alt` to `var(--blue-light)` for a warmer, peach look.
- **University address (Get Directions):** edit `UNIVERSITY_ADDRESS` at the top of `assets/js/script.js`.
- **Program for Day 2 and Day 3:** edit the `PLACEHOLDER_PROGRAM` object in `assets/js/script.js`. Day 1 is written directly in `index.php`.
- **Popup messages:** edit the text in the `showComingSoon(...)` calls in `assets/js/script.js`.

---

## Project status

| Feature | Status |
|---------|--------|
| Responsive layout (desktop, tablet, mobile) | Done |
| Navigation, program tabs, venue directions | Done |
| Registration form validation | Done |
| Registration submission and storage | Coming soon (popup shown) |
| Contact form sending | Coming soon (popup shown) |
| Day 2 and Day 3 program | Placeholder content |
| Speakers page, full program PDF, photo gallery page | Coming soon (popup shown) |

**Ideas for next steps**
- Save registrations in a database with PHP and send a confirmation email
- Show remaining capacity in the registration notice
- Upload and store enrollment certificates securely on the server
- Add the real program, speakers and terms of use

---

## Known limitations

- The venue icons use Bootstrap Icons classes (`bi bi-...`), but the Bootstrap Icons stylesheet is not included yet, so those icons do not display.
- Forms are not connected to a backend, so nothing is saved or sent.

---

## Credits

- [Bootstrap 5](https://getbootstrap.com/), the layout and components framework
- [Google Fonts](https://fonts.google.com/), the Archivo and Chakra Petch typefaces
- Hero background photo by Jibarofoto on [Pexels](https://www.pexels.com/)

---

## Authors

Zina Ahmed Rais.
Sirine Arfa.
## License

This project is for educational purposes only.
