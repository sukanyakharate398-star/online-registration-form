# Online Application / Registration Form

A complete, responsive college **Online Application / Registration Form** built with **HTML5, CSS3, JavaScript, jQuery and PHP**. Applicants fill in their personal, address, academic and application details, accept a declaration, and receive a professionally formatted acknowledgement page that can be printed.

No database, login or framework is required (and none of React, Angular, Node.js or Python is used).

---

## 1. Project Title

**Online Application / Registration Form**

## 2. Project Description

This web application allows a student to apply online for admission. The form is divided into five clearly labelled sections (A–E):

- **Section A – Personal Information**
- **Section B – Address Information**
- **Section C – Academic Information**
- **Section D – Application Details**
- **Section E – Declaration**

The form is validated in the browser with **jQuery** and again on the server with **PHP**. On success, `process.php` displays an **Application Acknowledgement** containing every submitted value, a submission date/time and a reference number, with buttons to **PRINT APPLICATION** and **BACK TO FORM**. If server-side validation fails, the applicant is returned to the form with their entered values preserved and clear error messages.

## 3. Objectives

- Build a fully functional, responsive online registration form using only the required web technologies.
- Validate user input on both the client side (jQuery) and the server side (PHP).
- Process form data securely with the POST method, sanitisation and output escaping (`htmlspecialchars()`).
- Present submitted information in a clean, official-looking acknowledgement layout.
- Provide a print-friendly view that prints only the application summary.
- Keep the code organised, commented where important, and easy to understand for a college assignment.
- Prepare the project for local hosting on XAMPP and for deployment on a PHP-capable cloud host.

## 4. Technologies Used

| Technology | Role |
|---|---|
| **HTML5** | Semantic structure, form controls, accessibility attributes |
| **CSS3** | Responsive layout (Flexbox/Grid), custom properties, print styles (`@media print`) |
| **JavaScript** | Client-side logic (date limits, numeric-only inputs, reset handling) |
| **jQuery 3.7.1** | Form events, live validation, error display/clearing (vendored locally in `js/`) |
| **PHP 8.x** | Server-side validation, sanitisation, escaping and acknowledgement page |
| **XAMPP** | Local Apache + PHP environment for hosting the project |

## 5. Project Folder Structure

```
online-registration-form/
│
├── index.php                          # Registration form (HTML + PHP helpers)
├── process.php                        # Server-side validation and acknowledgement page
├── README.md                          # Project documentation
├── .gitignore                         # Files ignored by Git
│
├── css/
│   └── style.css                      # All styles, responsive + print rules
│
├── js/
│   ├── script.js                      # jQuery validation and form interactions
│   └── jquery-3.7.1.min.js            # jQuery library (local copy, no CDN needed)
│
├── includes/
│   └── functions.php                  # Field definitions, validation rules, output helpers
│
├── assets/
│   └── images/                        # Reserved for project images (logo/screenshots)
│
└── report/
    └── Online_Registration_Form_Report.md   # College assignment report
```

## 6. Main Features

- Professional academic form design with a navy/gold colour scheme.
- Responsive two-column layout on desktop/tablet that collapses to one column on mobile.
- Five numbered sections (A–E) with clear headings and required-field markers (`*`).
- Full client-side validation using jQuery:
  - required fields cannot be empty;
  - valid email format;
  - mobile number exactly 10 digits (numeric only);
  - PIN code exactly 6 digits (numeric only);
  - date of birth must be valid and cannot be in the future;
  - passing year must be 1980 or later and not after the current year;
  - percentage / CGPA must be numeric between 0 and 100;
  - declaration checkbox must be accepted.
- Meaningful inline error messages next to each field; errors clear as fields are corrected.
- Reset Form clears values, errors and previous server messages.
- Server-side validation repeats every rule in PHP (client-side validation can be bypassed).
- Failed server submissions preserve the entered values through the session (Post/Redirect/Get).
- All output escaped with `htmlspecialchars()` to prevent HTML injection / XSS.
- Formatted acknowledgement page showing submission date/time, reference number and all entered data.
- **PRINT APPLICATION** button (`window.print()`) with dedicated print CSS that hides buttons, banners and footer decoration and avoids breaking rows across pages.
- **BACK TO FORM** button returns to the registration page.
- No database, no login, no external runtime dependencies (jQuery is local).

## 7. How the Application Works

1. **`index.php`** renders the form. If a previous server-side validation failed, error messages and old values stored in the session are displayed and then cleared.
2. **`js/script.js`** attaches jQuery validation rules to the form. On submit it validates every field, blocks invalid submissions, focuses and scrolls to the first error. If everything is valid it disables the submit button to prevent duplicate posts.
3. **`process.php`** accepts only POST requests:
   - reads all fields with `collect_application()`;
   - validates them with `validate_application()` from `includes/functions.php`;
   - on failure: stores errors + old input in `$_SESSION` and redirects back to `index.php`;
   - on success: renders the acknowledgement page, formatting the date of birth and building a reference number from the submission time (`APP-YYYYMMDD-HHMMSS`).
4. Values are always escaped with `e()` (wrapper around `htmlspecialchars()`) before being printed.
5. The print button calls `window.print()`; print CSS shows only the acknowledgement summary.

## 8. Local Setup Instructions (XAMPP)

1. Install **XAMPP** (PHP 8.1 or newer recommended).
2. Copy the whole project folder to:
   ```
   C:\xampp\htdocs\online-registration-form
   ```
   The folder must contain `index.php` directly inside it.
3. Open the **XAMPP Control Panel** and start **Apache**.
4. Visit:
   ```
   http://localhost/online-registration-form/
   ```
5. Fill the form and click **Submit Application**. The acknowledgement page should load from `process.php`.
6. Click **PRINT APPLICATION** to open the browser print dialog (choose "Save as PDF" or a printer).
7. Click **BACK TO FORM** to return to the form.

### Alternative: PHP built-in server (no Apache required)

From the project folder:

```
C:\xampp\php\php.exe -S localhost:8080 -t .
```

Then open `http://localhost:8080/`.

### Notes

- No database setup, `.env` file or composer install is required.
- jQuery is loaded locally from `js/jquery-3.7.1.min.js`, so the form works offline.
- Keep `css/`, `js/` and `includes/` inside the same folder as `index.php`.
- If the folder is moved to a different web root, the relative paths continue to work.

## 9. Testing Instructions

### Manual test checklist

| # | Scenario | Expected result |
|---|---|---|
| 1 | Open `index.php` | Form loads with all five sections and styling |
| 2 | Submit empty form | 19 inline errors appear; form is not sent |
| 3 | Enter `abc` as email | "Enter a valid email address..." shown |
| 4 | Enter `12345` as mobile | "Mobile number must contain exactly 10 digits." |
| 5 | Enter `12AB` as PIN code | "PIN code must contain exactly 6 digits." |
| 6 | Pick a future date of birth | "Date of birth cannot be in the future." |
| 7 | Enter passing year `2099` / percentage `150` | Range errors shown |
| 8 | Leave declaration unchecked | Declaration error shown |
| 9 | Correct a field | Its error clears immediately |
| 10 | Submit valid details | Acknowledgement page shows all values, formatted date, reference no. and timestamp |
| 11 | Click **PRINT APPLICATION** | Print dialog opens; preview shows only the summary |
| 12 | Click **BACK TO FORM** | Returns to the registration form |
| 13 | Click **Reset Form** | Values and all messages are cleared |
| 14 | Resize to mobile/tablet width | Layout collapses to one column, no horizontal scrolling |
| 15 | POST invalid data directly to `process.php` (e.g. with a REST client) | Server rejects it and the form redisplays with errors |
| 16 | Enter `<script>alert(1)</script>` in the message | Text is displayed as plain text, never executed |

### Server-side validation from the command line

The server rules can also be checked without a browser by POSTing to `process.php` through the running server. The assignment copy was tested against a PHP 8.2 server with valid, empty, malformed and tampered submissions; no PHP warnings or errors appeared in the output.

## 10. Cloud Deployment Instructions

The application needs a **PHP-capable** host. Static-only hosts, GitHub Pages and Node.js-only platforms (such as Vercel/Netlify's default runtimes) cannot execute `process.php` and must not be used. **No live deployment has been performed yet** — the steps below are ready to follow with your own hosting account.

### Recommended free option: InfinityFree (supports PHP)

1. Create an account at <https://www.infinityfree.com/> and create a free hosting account (choose a subdomain, e.g. `yourname.infinityfreeapp.com`).
2. Open the **Control Panel → Online File Manager** (or connect with FTP using the credentials shown in the client area).
3. Enter the `htdocs` folder of the hosting account.
4. Upload **all project files and folders**, preserving the structure (`index.php`, `process.php`, `css/`, `js/`, `includes/`, `assets/`, `report/`).
5. Confirm the PHP version is 8.1 or newer (Control Panel → PHP Configuration). No extensions beyond the defaults are required.
6. Visit `http://yourname.infinityfreeapp.com/` and run the manual test checklist above.
7. Verify: the form loads, a valid submission shows the acknowledgement page, printing works, and invalid direct POSTs are rejected.

### Alternative PHP hosts

- **000webhost** — upload via File Manager into `public_html`.
- **AwardSpace** or any cPanel host — upload into `public_html` (or a subfolder) using File Manager or FTP.

### Important deployment notes

- Cloud hosting is separate from the XAMPP setup; local files at `C:\xampp\htdocs\online-registration-form` are not needed for deployment.
- Do not upload temporary files, archives or local configuration. This project contains no credentials.
- After deployment, repeat the testing checklist on the live URL. Update this README with the real live URL once deployment is complete.
- **Status:** deployment steps prepared; live hosting **not yet completed** because it requires signing in to a hosting account.

---

## License / Use

Created as a college programming assignment. Free to use and modify for educational purposes.
