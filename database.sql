-- ============================================================
-- BrightPath recruitment website - database schema and data
-- COS10026 Web Technology Project, Group 6, Part 2
--
-- How to use this file:
--   phpMyAdmin  ->  Import tab  ->  choose this file  ->  Go
--   or from a terminal:   mysql -u root --default-character-set=utf8mb4 < database.sql
--
-- Importing this file always gives you the same starting point: the four
-- tables, the four group members, the three vacancies and the HR manager
-- account. Existing tables are dropped and rebuilt, so you can re-import it
-- safely. Import it with the SERVER selected in phpMyAdmin, not with
-- project2 selected.
-- ============================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS project2;
USE project2;

-- Drop the tables in reverse dependency order before rebuilding them.
DROP TABLE IF EXISTS eoi;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS about;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------
-- about: the four group members, their role, what each of them
-- built in Project 1 and Project 2, and their quotation in their
-- first language with an English translation.
-- ------------------------------------------------------------
CREATE TABLE about (
    member_id       INT           NOT NULL AUTO_INCREMENT,
    student_id      VARCHAR(20)   NOT NULL,
    member_name     VARCHAR(100)  NOT NULL,
    role            VARCHAR(100)  NOT NULL,
    contribution    TEXT          NOT NULL,
    quote_native    VARCHAR(255)  NOT NULL,
    quote_english   VARCHAR(255)  NOT NULL,
    PRIMARY KEY (member_id)
);

INSERT INTO about
    (student_id, member_name, role, contribution, quote_native, quote_english)
VALUES
    ('106394673', 'Nguyen Hoang Minh Triet',
     'About page developer and backend analyst',
     'Project 1: built the About page, including the group information, member profiles and the inclusion statement. Project 2: wrote the backend features analysis document and built the about table with the dynamic About page.',
     'Có công mài sắt, có ngày nên kim.',
     'Practice makes perfect.'),

    ('106394071', 'Pham Nguyen Gia Hung',
     'Project lead, homepage developer and site styling',
     'Project 1: built the Home page, the shared header, navigation and footer styling, and deployed the site to GitHub Pages. Project 2: separated the shared HTML into header.inc, nav.inc and footer.inc, and built the application handler process_eoi.php.',
     'Đi một ngày đàng, học một sàng khôn.',
     'Travel broadens the mind.'),

    ('106394084', 'Pham Nguyen Duc Tuan',
     'Application form and HR management developer',
     'Project 1: built the Apply page and defined the validation rules for every field. Project 2: configured settings.php and the database tables, and built the HR manager login with the EOI management page.',
     'Thất bại là mẹ thành công.',
     'Failure is the mother of success.'),

    ('106679338', 'Nguyen Le Anh',
     'Jobs page developer',
     'Project 1: built the Jobs page, including the job descriptions, the sidebar panel and the ordered and unordered lists. Project 2: organised the project file structure and built the database-driven Jobs page with its search bar.',
     'Một cây làm chẳng nên non, ba cây chụm lại nên hòn núi cao.',
     'Many hands make light work.');

-- ------------------------------------------------------------
-- eoi: one row per Expression of Interest submitted through
-- apply.php. eoi_number is the number we show to the applicant.
-- The list columns hold one item per line.
-- ------------------------------------------------------------
CREATE TABLE eoi (
    eoi_number      INT          NOT NULL AUTO_INCREMENT,
    job_reference   CHAR(5)      NOT NULL,
    first_name      VARCHAR(20)  NOT NULL,
    last_name       VARCHAR(20)  NOT NULL,
    date_of_birth   DATE         NOT NULL,
    gender          VARCHAR(20)  NOT NULL,
    street_address  VARCHAR(40)  NOT NULL,
    suburb_town     VARCHAR(40)  NOT NULL,
    state           VARCHAR(3)   NOT NULL,
    postcode        VARCHAR(4)   NOT NULL,
    email           VARCHAR(255) NOT NULL,
    phone           VARCHAR(12)  NOT NULL,
    skills          TEXT         NOT NULL,
    other_skills    TEXT,
    status          ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
    PRIMARY KEY (eoi_number)
);

-- ------------------------------------------------------------
-- jobs: the vacancies shown on jobs.php. The column names match
-- the fields used on the Jobs page. responsibilities,
-- essential_requirements and preferable_requirements hold one
-- item per line.
-- ------------------------------------------------------------
CREATE TABLE jobs (
    job_reference           CHAR(5)      NOT NULL,
    job_title               VARCHAR(100) NOT NULL,
    job_description         TEXT         NOT NULL,
    salary_range            VARCHAR(50)  NOT NULL,
    reports_to              VARCHAR(100) NOT NULL,
    location                VARCHAR(60)  NOT NULL,
    responsibilities        TEXT         NOT NULL,
    essential_requirements  TEXT         NOT NULL,
    preferable_requirements TEXT,
    status                  VARCHAR(20)  NOT NULL,
    PRIMARY KEY (job_reference)
);

INSERT INTO jobs
    (job_reference, job_title, job_description, salary_range, reports_to, location,
     responsibilities, essential_requirements, preferable_requirements, status)
VALUES
    ('ED101', 'EdTech Web Developer',
     'Build and optimise the interactive lessons inside our virtual classroom, making sure every activity loads quickly and works with a screen reader.',
     '$100,000 - $120,000 per year', 'Lead Engineering Manager', 'Melbourne CBD, hybrid',
     'Build responsive front-end components for the virtual classroom dashboard.\nKeep every page compliant with the WCAG 2.2 AA accessibility standard.\nWork with UI/UX designers to integrate new learning activities.\nReview pull requests and keep the shared stylesheet consistent.',
     'Strong HTML5 and CSS3 skills, including semantic markup.\nExperience building mobile-responsive interfaces.\nAbility to read and apply an accessibility audit report.',
     'Familiarity with a server-side language such as PHP.\nExperience with an automated accessibility testing tool.',
     'Open'),

    ('UX025', 'EdTech UI/UX Designer',
     'Design intuitive interfaces for our online learning platform, focusing on how students of all ages move through a lesson.',
     '$90,000 - $110,000 per year', 'Head of Product Design', 'Melbourne CBD, hybrid',
     'Run user research sessions with students and teachers.\nProduce wireframes, high-fidelity prototypes and design system components.\nTest interfaces with assistive technology users and document the findings.',
     'A portfolio of web or mobile products you have designed.\nConfidence with a prototyping tool such as Figma.\nUnderstanding of colour contrast and keyboard navigation.',
     'Basic HTML and CSS skills so you can hand over accurate specifications.\nExperience designing for children or for education settings.',
     'Open'),

    ('AC330', 'Accessibility and QA Analyst',
     'Test our platform against the Web Content Accessibility Guidelines, log the defects and help the team fix them before each release.',
     '$85,000 - $98,000 per year', 'Quality and Compliance Lead', 'Remote within Australia',
     'Run manual and automated accessibility tests on every release.\nRecord reproducible defect reports with screenshots and steps.\nAdvise developers on fixes for contrast, focus order and labelling.',
     'Working knowledge of WCAG 2.2 and the WebAIM checklist.\nExperience testing with a screen reader such as NVDA.\nClear, precise written English for defect reports.',
     'Experience with education sector compliance requirements.\nAbility to read HTML and CSS to confirm a defect.',
     'Open');

-- ------------------------------------------------------------
-- users: HR manager accounts used by login.php to protect
-- manage.php. Passwords are stored as a password_hash() digest,
-- never as plain text, so login.php can use password_verify().
-- The manager account is:  username admin / password admin
-- ------------------------------------------------------------
CREATE TABLE users (
    user_id  INT          NOT NULL AUTO_INCREMENT,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id)
);

INSERT INTO users (username, password)
VALUES ('admin', '$2y$12$lfPiH.a8ztijRWoqdnw5HuQ8HSSlXJEzfFnf7o6Uwp97.7JrXa1Pq');
