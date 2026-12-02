-- ============================================================
-- BrightPath recruitment website - database schema
-- COS10026 Web Technology Project, Group 6, Part 2
--
-- How to use this file:
--   phpMyAdmin  ->  Import tab  ->  choose this file  ->  Go
--   or from a terminal:   mysql -u root < database.sql
--
-- If you have already created these tables, delete the old database
-- first (DROP DATABASE project2;) or you will get a
-- "table already exists" error.
-- ============================================================

CREATE DATABASE IF NOT EXISTS project2;
USE project2;

-- ------------------------------------------------------------
-- about: the four group members, their role and what each of
-- them built in Project 1 and Project 2.
-- ------------------------------------------------------------
CREATE TABLE about (
    member_id    INT           NOT NULL AUTO_INCREMENT,
    student_id   VARCHAR(20)   NOT NULL,
    member_name  VARCHAR(100)  NOT NULL,
    role         VARCHAR(100)  NOT NULL,
    contribution TEXT          NOT NULL,
    PRIMARY KEY (member_id)
);

-- ------------------------------------------------------------
-- eoi: one row per Expression of Interest submitted through
-- apply.php. eoi_number is the number we show to the applicant.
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
da1e1c5e5f1fb6
-------------
-- jobs: the vacancies shown on jobs.php. The column names match
-- the fields used on the Jobs page.
-- ------------------------------------------------------------
CREATE TABLE jobs (
    job_reference           CHAR(5)      NOT NULL,
    job_title               VARCHAR(100) NOT NULL,
    job_description         TEXT         NOT NULL,
    salary_range            VARCHAR(50)  NOT NULL,
    reports_to              VARCHAR(100) NOT NULL,
    responsibilities        TEXT         NOT NULL,
    essential_requirements  TEXT         NOT NULL,
    preferable_requirements TEXT,
    status                  VARCHAR(20)  NOT NULL,
    PRIMARY KEY (job_reference)
);

-- ------------------------------------------------------------
-- users: HR manager accounts used by login.php to protect
-- manage.php. The username must be unique.
-- ------------------------------------------------------------
CREATE TABLE users (
    user_id  INT          NOT NULL AUTO_INCREMENT,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id)
);
 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
