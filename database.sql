CREATE DATABASE IF NOT EXISTS `project2`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `project2`;

CREATE TABLE `about` (
  `member_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(20) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `contribution` text NOT NULL,
  `project1_contribution` text DEFAULT NULL,
  `project2_contribution` text DEFAULT NULL,
  PRIMARY KEY (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `about`
(
  `student_id`,
  `member_name`,
  `role`,
  `contribution`,
  `project1_contribution`,
  `project2_contribution`
)
VALUES
(
  '',
  'Pham Nguyen Gia Hung',
  '',
  '',
  'Developed index.html (Homepage).',
  'Developed EOI submission, POST processing, server-side validation, sanitisation and automatic EOI number generation.'
),
(
  '',
  'Nguyen Le Anh',
  '',
  '',
  'Developed jobs.html (Jobs Page).',
  'Developed the jobs table, dynamic job retrieval and job search.'
),
(
  '',
  'Nguyen Hoang Minh Triet',
  '',
  '',
  'Developed about.html (About Page).',
  'Developed the dynamic About Page, database integration and tested page functionality and navigation.'
),
(
  '',
  'Pham Nguyen Duc Tuan',
  '',
  '',
  'Developed apply.html (Apply Page).',
  'Developed administrator authentication, session management and EOI management features.'
);

CREATE TABLE `eoi` (
  `eoi_number` int(11) NOT NULL AUTO_INCREMENT,
  `job_reference` char(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb_town` varchar(40) NOT NULL,
  `state` varchar(3) NOT NULL,
  `postcode` varchar(4) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skills` text NOT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (`eoi_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `job_reference` char(5) NOT NULL,
  `job_title` varchar(100) NOT NULL,
  `job_description` text NOT NULL,
  `salary_range` varchar(50) NOT NULL,
  `reports_to` varchar(100) NOT NULL,
  `responsibilities` text NOT NULL,
  `essential_requirements` text NOT NULL,
  `preferable_requirements` text DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`job_reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
