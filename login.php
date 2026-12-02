<?php
session_start();

// Redirect if the manager is already logged in.
if (isset($_SESSION["user_id"])) {
    header("Location: manage.php");
    exit();
}

$login_error = "";
$username = "";

// Process login form.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get username and password.
    $username = isset($_POST["username"]) && is_string($_POST["username"])
        ? trim($_POST["username"])
        : "";

    $password = isset($_POST["password"]) && is_string($_POST["password"])
        ? $_POST["password"]
        : "";

    if ($username === "" || $password === "") {

        $login_error = "Please enter both username and password.";
    } else {

        require_once __DIR__ . "/settings.php";

        // Find the manager account using a prepared statement.
        $sql = "SELECT user_id, username, password
                FROM users
                WHERE username = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);

            // Bind database results.
            $db_user_id = 0;
            $db_username = "";
            $db_password_hash = "";

            mysqli_stmt_bind_result(
                $stmt,
                $db_user_id,
                $db_username,
                $db_password_hash
            );

            $account_found = mysqli_stmt_fetch($stmt);

            // Verify the password.
            if (
                $account_found === true &&
                is_string($db_password_hash) &&
                password_verify($password, $db_password_hash)
            ) {

                // Regenerate session ID after successful login.
                session_regenerate_id(true);

                // Store authenticated user information.
                $_SESSION["user_id"] = (int)$db_user_id;
                $_SESSION["username"] = $db_username;

                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                header("Location: manage.php");
                exit();
            } else {

                $login_error = "Invalid username or password.";
            }

            mysqli_stmt_close($stmt);
        } else {

            error_log("Login query preparation failed: " . mysqli_error($conn));
            $login_error = "Login is temporarily unavailable.";
        }

        mysqli_close($conn);
    }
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

    <link rel="stylesheet" href="styles/styles.css?v=4">

    <style>
        /* Embedded CSS — Login page only.
           A login form has just two fields, so the panel is narrower than the
           application form it borrows its styling from. */
        .apply-panel {
            max-width: 38rem;
        }
    </style>
</head>

<?php include __DIR__ . "/header.inc"; ?>

<main id="main" class="apply-main">

    <section class="apply-panel" aria-labelledby="login-heading">

        <h2 id="login-heading">HR Manager Login</h2>

        <p class="apply-intro">
            Please enter your manager account details to access
            the EOI management system.
        </p>

        <?php if ($login_error !== ""): ?>
            <p role="alert">
                <?php echo htmlspecialchars($login_error, ENT_QUOTES, "UTF-8"); ?>
            </p>
        <?php endif; ?>

        <form class="apply-form" action="login.php" method="post">

            <div class="form-field form-field--full">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?php echo htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?>"
                    autocomplete="username"
                    maxlength="50"
                    required>
            </div>

            <div class="form-field form-field--full">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required>
            </div>

            <div class="form-actions">
                <button type="submit">Log In</button>
            </div>

        </form>

    </section>

</main>

<?php include __DIR__ . "/footer.inc"; ?>