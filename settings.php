<?php
/* settings.php — database connection settings
 * Included by every page that needs the database (jobs.php, about.php,
 * process_eoi.php, login.php and manage.php), so the connection details live
 * in one place.
 */
$host   = "localhost";
$user   = "root";
$pwd    = "";          // XAMPP has no password on a default install
$sql_db = "project2";  // Database created by database.sql

// From PHP 8.1 mysqli throws an exception when the connection fails, so the
// connection is wrapped in try/catch: the visitor gets a short message instead
// of a stack trace showing the database details.
try {
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
} catch (mysqli_sql_exception $error) {
    $conn = false;
}

if (!$conn) {
    exit("Database connection failed. Check the settings in settings.php and make
          sure the project2 database has been imported from database.sql.");
}

// Read and write text as UTF-8 so the Vietnamese quotations display correctly.
mysqli_set_charset($conn, "utf8mb4");
