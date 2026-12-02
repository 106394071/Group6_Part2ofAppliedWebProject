<?php
/* jobs.php — Job vacancies
 * Three current openings written with semantic HTML. Each vacancy is its own
 * <section> with a reference number, salary, reporting line, responsibilities
 * and separate essential/preferable requirement lists.
 * The "apply" links pass the reference number to apply.php so the applicant
 * does not have to retype it.
 */
require_once __DIR__ . "/jobs_data.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Current job vacancies at BrightPath: EdTech Web Developer, UI/UX Designer and Accessibility Analyst. Salaries, responsibilities and requirements for each role.">
    <title>Jobs | BrightPath Careers</title>
    <link rel="stylesheet" href="styles/styles.css">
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
    </style>
</head>
<?php include __DIR__ . "/header.inc"; ?>

<main id="main">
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
        <?php foreach ($jobs as $job) { render_job($job); } ?>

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
