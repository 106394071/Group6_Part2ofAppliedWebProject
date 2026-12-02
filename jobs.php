<?php
/* jobs.php — Job vacancies, read from the jobs table
 *
 * 1. Read the search term from the URL (?q=...).
 * 2. Build one SELECT statement: all open vacancies, or only the ones
 *    that match the search term.
 * 3. Print each vacancy with the same semantic markup as before, plus a
 *    search bar at the top of the page.
 *
 * The list columns (responsibilities, essential, preferable) hold one
 * item per line, so they are split into arrays before printing.
 */

require_once __DIR__ . "/settings.php";


/* ---------- 1. Search term --------------------------------- */
$search = trim($_GET["q"] ?? "");
if (!is_string($search)) {
    $search = "";
}


/* ---------- 2. Read the vacancies -------------------------- */
$sql = "SELECT job_reference, job_title, job_description, salary_range,
               reports_to, location, responsibilities,
               essential_requirements, preferable_requirements
        FROM jobs
        WHERE status = 'Open'";

if ($search !== "") {
    $sql .= " AND (job_title LIKE ? OR job_reference LIKE ? OR job_description LIKE ?)";
}

$sql .= " ORDER BY job_reference";

$jobs = [];
$db_error = false;

$statement = mysqli_prepare($conn, $sql);

if ($statement) {
    if ($search !== "") {
        $term = "%" . $search . "%";
        mysqli_stmt_bind_param($statement, "sss", $term, $term, $term);
    }

    if (mysqli_stmt_execute($statement)) {
        $result = mysqli_stmt_get_result($statement);
        while ($row = mysqli_fetch_assoc($result)) {
            $jobs[] = $row;
        }
    } else {
        $db_error = true;
    }

    mysqli_stmt_close($statement);
} else {
    $db_error = true;
}

mysqli_close($conn);


/* ---------- 3. Small helpers for printing ------------------ */

// Escape text before it goes into the HTML.
function job_text($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// Split a database column that holds one item per line into an array.
function job_lines($value)
{
    $value = str_replace("\r", "", (string) $value);
    return array_filter(array_map("trim", explode("\n", $value)));
}

// Print one vacancy.
function show_job($job)
{
    $id = "job-" . strtolower($job["job_reference"]);
    ?>
    <section class="job-post" aria-labelledby="<?php echo job_text($id); ?>">
        <h2 id="<?php echo job_text($id); ?>"><?php echo job_text($job["job_title"]); ?></h2>
        <p class="ref-badge">Ref: <?php echo job_text($job["job_reference"]); ?></p>

        <p><?php echo job_text($job["job_description"]); ?></p>

        <dl class="job-meta">
            <div>
                <dt>Salary</dt>
                <dd><?php echo job_text($job["salary_range"]); ?></dd>
            </div>
            <div>
                <dt>Reports to</dt>
                <dd><?php echo job_text($job["reports_to"]); ?></dd>
            </div>
            <div>
                <dt>Location</dt>
                <dd><?php echo job_text($job["location"]); ?></dd>
            </div>
        </dl>

        <h3>Key responsibilities</h3>
        <ol>
            <?php foreach (job_lines($job["responsibilities"]) as $duty): ?>
                <li><?php echo job_text($duty); ?></li>
            <?php endforeach; ?>
        </ol>

        <div class="job-requirements">
            <h3>Requirements</h3>

            <h4>Essential</h4>
            <ul>
                <?php foreach (job_lines($job["essential_requirements"]) as $item): ?>
                    <li><?php echo job_text($item); ?></li>
                <?php endforeach; ?>
            </ul>

            <h4>Preferable</h4>
            <ul>
                <?php foreach (job_lines($job["preferable_requirements"]) as $item): ?>
                    <li><?php echo job_text($item); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <p>
            <a class="apply-btn" href="apply.php?ref=<?php echo urlencode($job["job_reference"]); ?>">
                Apply for this role (<?php echo job_text($job["job_reference"]); ?>)
            </a>
        </p>
    </section>
    <?php
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Current job vacancies at BrightPath. Search open roles by title, reference number or keyword and read the salary, responsibilities and requirements for each one.">
    <title>Jobs | BrightPath Careers</title>
    <link rel="stylesheet" href="styles/styles.css?v=4">
    <style>
        /* Embedded CSS — Jobs page only.
           Reference numbers are always five characters, so they are set in a
           monospace face inside the sidebar, and the hiring steps need extra
           spacing between the items of the ordered list. */
        .sidebar-info .ref-example {
            font-family: Consolas, "Courier New", monospace;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .hiring-steps {
            padding-left: 1.25rem;
        }

        .hiring-steps li {
            margin-bottom: 0.5rem;
        }

        .job-search {
            margin-bottom: 1.75rem;
        }
    </style>
</head>
<?php include __DIR__ . "/header.inc"; ?>

<main id="main">
    <!-- Search bar: sends the term back to this page as ?q=... -->
    <section class="job-search" id="vacancy-search" aria-labelledby="search-heading">
        <h2 id="search-heading">Search vacancies</h2>

        <form class="search-form" action="jobs.php" method="get" role="search">
            <label for="q">Job title, reference number or keyword</label>
            <input type="search" id="q" name="q" value="<?php echo job_text($search); ?>"
                placeholder="e.g. Web Developer or ED101" autocomplete="off">
            <button type="submit">Search</button>
        </form>

        <?php if ($search !== ""): ?>
            <p class="search-summary">
                <?php echo count($jobs); ?> vacancy/vacancies found for
                &ldquo;<?php echo job_text($search); ?>&rdquo;.
                <a href="jobs.php">Show all vacancies</a>.
            </p>
        <?php endif; ?>
    </section>

    <!-- Sidebar: floated right at 25% width, beside the vacancy list -->
    <aside class="sidebar-info" aria-labelledby="sidebar-heading">
        <h2 id="sidebar-heading">Before you apply</h2>

        <h3>Our inclusive mission</h3>
        <p>
            We believe education should be accessible to every learner, whatever
            their physical, sensory or technical barriers. Join us and help shape
            the future of digital learning.
        </p>

        <h3>Application tips</h3>
        <ul>
            <li>
                Quote the five-character reference number, for example
                <span class="ref-example">ED101</span>.
            </li>
            <li>Check the salary band and the reporting line before you apply.</li>
            <li>Only one application per vacancy is needed.</li>
        </ul>

        <h3>Need help?</h3>
        <p>
            <a href="about.php">Meet the team</a> or email us at
            <a href="mailto:106394071@student.swin.edu.au">our contact address</a>.
        </p>
    </aside>

    <div class="jobs-column">
        <?php if ($db_error): ?>
            <p role="alert">
                Sorry, the vacancy list is temporarily unavailable. Please try again later.
            </p>
        <?php elseif (count($jobs) === 0 && $search !== ""): ?>
            <p>
                No vacancies match &ldquo;<?php echo job_text($search); ?>&rdquo;.
                <a href="jobs.php">Show all vacancies</a>.
            </p>
        <?php elseif (count($jobs) === 0): ?>
            <p>There are no open vacancies at the moment. Please check back soon.</p>
        <?php else: ?>
            <?php foreach ($jobs as $job) { show_job($job); } ?>
        <?php endif; ?>

        <!-- Hiring process -->
        <section aria-labelledby="process-heading">
            <h2 id="process-heading">How our hiring process works</h2>
            <ol class="hiring-steps">
                <li>Send your application through the <a href="apply.php">application form</a>.</li>
                <li>We reply within five business days, whichever way it goes.</li>
                <li>A 30-minute online conversation about your experience.</li>
                <li>A short practical task, done in your own time and paid at our standard rate.</li>
                <li>An offer, then a first-day plan so you know what to expect.</li>
            </ol>

            <details>
                <summary>Can I apply for more than one role?</summary>
                <p>
                    Yes. Submit a separate application for each reference number so
                    each one is reviewed against the right criteria.
                </p>
            </details>

            <details>
                <summary>Do you offer workplace adjustments?</summary>
                <p>
                    We do. Tell us what you need at any stage and we will arrange it,
                    including adjustments to the interview and the practical task.
                </p>
            </details>
        </section>
    </div>
</main>

<?php include __DIR__ . "/footer.inc"; ?>
