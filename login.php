
<?php
// Start the PHP session.
session_start();

// If the manager is already logged in, redirect to manage.php.
if (isset($_SESSION["user_id"])) {
    header("Location: manage.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="HR Manager login page for the BrightPath EOI management system.">

    <title>HR Manager Login | BrightPath</title>

    <!-- Connect to the shared CSS file -->
    <link rel="stylesheet" href="styles/styles.css">
</head>

<?php include __DIR__ . "/header.inc"; ?>

<main id="main" class="apply-main">

    <section class="apply-panel" aria-labelledby="login-heading">

        <h2 id="login-heading">HR Manager Login</h2>

        <p class="apply-intro">
            Please enter your manager account details to access
            the EOI management system.
        </p>

        <form class="apply-form" action="login.php" method="post">

            <!-- Username -->
            <div class="form-field form-field--full">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    autocomplete="username"
                    maxlength="50"
                    required
                >
            </div>

            <!-- Password -->
            <div class="form-field form-field--full">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <!-- Login button -->
            <div class="form-actions">
                <button type="submit">Log In</button>
            </div>

        </form>

    </section>

</main>

<?php include __DIR__ . "/footer.inc"; ?>
</html>
