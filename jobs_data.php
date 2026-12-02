<?php
/* jobs_data.php — Job data and rendering helper.
 * Shared by jobs.php and search.php. Replace $jobs with a database query
 * later without touching the pages that display it.
 */
$jobs = [
    [
        'ref'          => 'ED101',
        'title'        => 'EdTech Web Developer',
        'summary'      => 'Build and optimise the interactive lessons inside our virtual classroom, making sure every activity loads quickly and works with a screen reader.',
        'salary'       => '$100,000 – $120,000 per year',
        'reports_to'   => 'Lead Engineering Manager',
        'location'     => 'Melbourne CBD, hybrid',
        'duties'       => [
            'Build responsive front-end components for the virtual classroom dashboard.',
            'Keep every page compliant with the WCAG 2.2 AA accessibility standard.',
            'Work with UI/UX designers to integrate new learning activities.',
            'Review pull requests and keep the shared stylesheet consistent.',
        ],
        'essential'    => [
            'Strong HTML5 and CSS3 skills, including semantic markup.',
            'Experience building mobile-responsive interfaces.',
            'Ability to read and apply an accessibility audit report.',
        ],
        'preferable'   => [
            'Familiarity with a server-side language such as PHP.',
            'Experience with an automated accessibility testing tool.',
        ],
    ],
    [
        'ref'          => 'UX025',
        'title'        => 'EdTech UI/UX Designer',
        'summary'      => 'Design intuitive interfaces for our online learning platform, focusing on how students of all ages move through a lesson.',
        'salary'       => '$90,000 – $110,000 per year',
        'reports_to'   => 'Head of Product Design',
        'location'     => 'Melbourne CBD, hybrid',
        'duties'       => [
            'Run user research sessions with students and teachers.',
            'Produce wireframes, high-fidelity prototypes and design system components.',
            'Test interfaces with assistive technology users and document the findings.',
        ],
        'essential'    => [
            'A portfolio of web or mobile products you have designed.',
            'Confidence with a prototyping tool such as Figma.',
            'Understanding of colour contrast and keyboard navigation.',
        ],
        'preferable'   => [
            'Basic HTML and CSS skills so you can hand over accurate specifications.',
            'Experience designing for children or for education settings.',
        ],
    ],
    [
        'ref'          => 'AC330',
        'title'        => 'Accessibility and QA Analyst',
        'summary'      => 'Test our platform against the Web Content Accessibility Guidelines, log the defects and help the team fix them before each release.',
        'salary'       => '$85,000 – $98,000 per year',
        'reports_to'   => 'Quality and Compliance Lead',
        'location'     => 'Remote within Australia',
        'duties'       => [
            'Run manual and automated accessibility tests on every release.',
            'Record reproducible defect reports with screenshots and steps.',
            'Advise developers on fixes for contrast, focus order and labelling.',
        ],
        'essential'    => [
            'Working knowledge of WCAG 2.2 and the WebAIM checklist.',
            'Experience testing with a screen reader such as NVDA.',
            'Clear, precise written English for defect reports.',
        ],
        'preferable'   => [
            'Experience with education sector compliance requirements.',
            'Ability to read HTML and CSS to confirm a defect.',
        ],
    ],
];

/* Prints one vacancy using the same markup as the original static page. */
function render_job(array $job): void
{
    $e  = fn($text) => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $id = 'job-' . strtolower($job['ref']);
    ?>
    <section class="job-post" aria-labelledby="<?= $e($id) ?>">
        <h2 id="<?= $e($id) ?>"><?= $e($job['title']) ?></h2>
        <p class="ref-badge">Ref: <?= $e($job['ref']) ?></p>

        <p><?= $e($job['summary']) ?></p>

        <dl class="job-meta">
            <div>
                <dt>Salary</dt>
                <dd><?= $e($job['salary']) ?></dd>
            </div>
            <div>
                <dt>Reports to</dt>
                <dd><?= $e($job['reports_to']) ?></dd>
            </div>
            <div>
                <dt>Location</dt>
                <dd><?= $e($job['location']) ?></dd>
            </div>
        </dl>

        <h3>Key responsibilities</h3>
        <ol>
            <?php foreach ($job['duties'] as $duty): ?>
                <li><?= $e($duty) ?></li>
            <?php endforeach; ?>
        </ol>

        <div class="job-requirements">
            <h3>Requirements</h3>
            <h4>Essential</h4>
            <ul>
                <?php foreach ($job['essential'] as $item): ?>
                    <li><?= $e($item) ?></li>
                <?php endforeach; ?>
            </ul>
            <h4>Preferable</h4>
            <ul>
                <?php foreach ($job['preferable'] as $item): ?>
                    <li><?= $e($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <p><a class="apply-btn" href="apply.php?ref=<?= urlencode($job['ref']) ?>">Apply for this role (<?= $e($job['ref']) ?>)</a></p>
    </section>
    <?php
}