# BrightPath — COS10026 Applied Web Project (Group 6)

Part 2 of the COS10026 web technology project: a recruitment website for a
fictional educational technology company, converted from static HTML to PHP
with a MySQL database.

## Set-up

1. Copy this folder into `C:\xampp\htdocs\` (the folder name must be
   `Group6_Part2ofAppliedWebProject`).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open <http://localhost/phpmyadmin>, select the **server** (not a database),
   open the **Import** tab, choose `database.sql` and press **Go**.
   The file creates the `project2` database, its four tables and all the
   starting data.
4. Open <http://localhost/Group6_Part2ofAppliedWebProject/index.php>.

The site is designed to run from `index.php` without moving any files.

### HR manager account

`login.php` protects `manage.php`. The account created by `database.sql` is:

| Username | Password |
| -------- | -------- |
| `admin`  | `admin`  |

Passwords are stored as a `password_hash()` digest, so `login.php` checks them
with `password_verify()`.

## Files

| File | Purpose |
| ---- | ------- |
| `index.php` | Home page: hero, search box, statistics, company overview table |
| `jobs.php` | Vacancies read from the `jobs` table, with a search bar (`?q=`) |
| `apply.php` | Application form with every field labelled |
| `about.php` | Group members read from the `about` table, photo, fun facts, Acknowledgement of Country |
| `process_eoi.php` | Validates the application on the server and saves it in `eoi` |
| `login.php`, `logout.php`, `auth.php` | HR manager sign-in and access control |
| `manage.php` | HR manager page: list, search, sort, update status, delete by job reference |
| `header.inc`, `nav.inc`, `footer.inc` | Shared page shell included by every page |
| `settings.php` | Database connection details |
| `database.sql` | Schema and starting data |
| `styles/styles.css` | The single external stylesheet for the whole site |
| `docs/` | One explanation document per member, for the interview |
| `docs/presentation/` | The Week 12 slide deck and the speaking script |

## Documentation

The `docs/` folder has one file per member, explaining the code that member
built: `01-Hung-EOI-Processing.md`, `02-Triet-About-Page.md`,
`03-Tuan-Login-and-Manage.md` and `04-Anh-Jobs-and-Search.md`. Each one covers
what the task was, how the code works line by line, a demo script and the
questions most likely to be asked.

The `docs/presentation/` folder holds the 10-minute deck
(`BrightPath-Group6-Presentation.pptx`, 13 slides, with speaker notes on every
slide) and `PRESENTATION-SCRIPT.md`, which contains the timing plan, what each
person says, what to click, and what to do if a demo fails.

## Technical notes

- PHP 8 with `mysqli`; every query that uses visitor input is a prepared
  statement.
- No JavaScript is used anywhere. The application form posts to
  `process_eoi.php`, which validates everything on the server because the form
  is marked `novalidate`.
- All links and asset paths are relative, so the site works from any folder
  name under `htdocs`.
- The stylesheet uses CSS custom properties, Flexbox and Grid, with
  breakpoints at 960px and 620px.
- Importing `database.sql` again drops and rebuilds the four tables, so it is
  safe to re-run when the schema changes.
