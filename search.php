<?php
/* search.php — Search job vacancies by title or reference number.
 * Reads the term from the query string (GET), filters the shared $jobs
 * array and prints matches with the same markup as jobs.php.
 */
require_once __DIR__ . "/jobs_data.php";

$search  = trim($_GET['q'] ?? '');
$results = [];

if ($search !== '') {
    foreach ($jobs as $job) {
        if (
            stripos($job['title'], $search) !== false ||
            stripos($job['ref'], $search) !== false
        ) {
            $results[] = $job;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Search BrightPath job vacancies by job title or reference number.">
    <title>Search Jobs | BrightPath Careers</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<?php include __DIR__ . "/header.inc"; ?>

<main id="main">
    <h1>Search jobs</h1>

    <form class="search-form" action="search.php" method="get">
        <label for="q">Job title or reference number</label>
        <input type="text" id="q" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="apply-btn">Search</button>
    </form>

    <?php if ($search === ''): ?>
        <p>Please enter a job title or reference number to search.</p>

    <?php elseif (count($results) === 0): ?>
        <p>No matching jobs found for &ldquo;<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>&rdquo;.
            <a href="jobs.php">View all vacancies</a>.</p>

    <?php else: ?>
        <p><?= count($results) ?> job(s) found for &ldquo;<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>&rdquo;.</p>
        <?php foreach ($results as $job) { render_job($job); } ?>
    <?php endif; ?>
</main>

<?php include __DIR__ . "/footer.inc"; ?>