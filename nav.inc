<?php
/*
 * nav.inc
 * Main navigation, shared by every page.
 * The link list is stored in an array so a new page only has to be added in
 * one place, and the current page is marked with aria-current="page" so
 * assistive technology announces it and styles.css can highlight it.
 */
$current_page = basename($_SERVER["PHP_SELF"] ?? "index.php");

$nav_items = [
    "index.php" => "Home",
    "jobs.php" => "Jobs",
    "apply.php" => "Apply",
    "about.php" => "About Us",
];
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
    </ul>
</nav>
