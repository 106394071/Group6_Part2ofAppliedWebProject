
<?php

// Start the session if it has not already been started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the user has logged in.
if (
    !isset($_SESSION["user_id"]) ||
    !is_numeric($_SESSION["user_id"]) ||
    (int)$_SESSION["user_id"] <= 0
) {

    // Redirect unauthenticated users to the login page.
    header("Location: login.php");
    exit();
}

?>
