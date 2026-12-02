
<?php

// Start the session if it has not already been started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Remove all session variables.
$_SESSION = [];

// Remove the session cookie from the browser.
if (ini_get("session.use_cookies")) {

    $cookie_params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $cookie_params["path"],
        $cookie_params["domain"],
        $cookie_params["secure"],
        $cookie_params["httponly"]
    );
}

// Destroy the current session.
session_destroy();

// Redirect the user to the login page.
header("Location: login.php");
exit();

?>
