<?php
/*
 * nav.inc
 * Main navigation, shared by every page.
 *
 * The link list is stored in an array so a new page is added in one place.
 * The current page gets aria-current="page", which styles.css highlights.
 *
 * The last item depends on the visitor: a guest sees "HR Login", while a
 * manager who is already signed in sees "Manage EOIs" plus a log-out link.
 * This file only reads an existing session; it never starts one, because the
 * header is printed after the page has begun sending output.
 */
$current_page = basename($_SERVER["PHP_SELF"] ?? "index.php");

$is_logged_in = (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION["user_id"]));

$nav_items = [
    "index.php" => "Home",
    "jobs.php" => "Jobs",
    "apply.php" => "Apply",
    "about.php" => "About Us",
];

$nav_items[$is_logged_in ? "manage.php" : "login.php"] = $is_logged_in ? "Manage EOIs" : "HR Login";
?>
<nav class="main-nav" aria-label="Main navigation">
    <ul class="main-nav__list">
        <?php foreach ($nav_items as $file => $label): ?>
            <li class="main-nav__item">
                <a class="main-nav__link" href="<?php echo $file; ?>" <?php echo $current_page === $file ? 'aria-current="page"' : ""; ?>>
                    <?php echo $label; ?>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($is_logged_in): ?>
            <li class="main-nav__item main-nav__item--account">
                <span class="main-nav__user">
                    Signed in as <?php echo htmlspecialchars($_SESSION["username"] ?? "Manager", ENT_QUOTES, "UTF-8"); ?>
                </span>
                <a class="main-nav__link main-nav__link--outline" href="logout.php">Log out</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
