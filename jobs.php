<?php
/* jobs.php — Job vacancies
 * Three current openings written with semantic HTML. Each vacancy is its own
 * <section> with a reference number, salary, reporting line, responsibilities
 * and separate essential/preferable requirement lists.
 * The "apply" links pass the reference number to apply.php so the applicant
 * does not have to retype it.
 */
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
        <!-- Vacancy 1 -->
        <section class="job-post" aria-labelledby="job-ed101" style="border-top: 5px solid #477b64;">
            <h2 id="job-ed101">EdTech Web Developer</h2>
            <p class="ref-badge">Ref: ED101</p>

            <p>
                Build and optimise the interactive lessons inside our virtual
                classroom, making sure every activity loads quickly and works with
                a screen reader.
            </p>

            <dl class="job-meta">
                <div>
                    <dt>Salary</dt>
                    <dd>$100,000 &ndash; $120,000 per year</dd>
                </div>
                <div>
                    <dt>Reports to</dt>
                    <dd>Lead Engineering Manager</dd>
                </div>
                <div>
                    <dt>Location</dt>
                    <dd>Melbourne CBD, hybrid</dd>
                </div>
            </dl>

            <h3>Key responsibilities</h3>
            <ol>
                <li>Build responsive front-end components for the virtual classroom dashboard.</li>
                <li>Keep every page compliant with the WCAG 2.2 AA accessibility standard.</li>
                <li>Work with UI/UX designers to integrate new learning activities.</li>
                <li>Review pull requests and keep the shared stylesheet consistent.</li>
            </ol>

            <div class="job-requirements">
                <h3>Requirements</h3>
                <h4>Essential</h4>
                <ul>
                    <li>Strong HTML5 and CSS3 skills, including semantic markup.</li>
                    <li>Experience building mobile-responsive interfaces.</li>
                    <li>Ability to read and apply an accessibility audit report.</li>
                </ul>
                <h4>Preferable</h4>
                <ul>
                    <li>Familiarity with a server-side language such as PHP.</li>
                    <li>Experience with an automated accessibility testing tool.</li>
                </ul>
            </div>

            <p><a class="apply-btn" href="apply.php?ref=ED101">Apply for this role (ED101)</a></p>
        </section>

        <!-- Vacancy 2 -->
        <section class="job-post" aria-labelledby="job-ux025">
            <h2 id="job-ux025">EdTech UI/UX Designer</h2>
            <p class="ref-badge">Ref: UX025</p>

            <p>
                Design intuitive interfaces for our online learning platform,
                focusing on how students of all ages move through a lesson.
            </p>

            <dl class="job-meta">
                <div>
                    <dt>Salary</dt>
                    <dd>$90,000 &ndash; $110,000 per year</dd>
                </div>
                <div>
                    <dt>Reports to</dt>
                    <dd>Head of Product Design</dd>
                </div>
                <div>
                    <dt>Location</dt>
                    <dd>Melbourne CBD, hybrid</dd>
                </div>
            </dl>

            <h3>Key responsibilities</h3>
            <ol>
                <li>Run user research sessions with students and teachers.</li>
                <li>Produce wireframes, high-fidelity prototypes and design system components.</li>
                <li>Test interfaces with assistive technology users and document the findings.</li>
            </ol>

            <div class="job-requirements">
                <h3>Requirements</h3>
                <h4>Essential</h4>
                <ul>
                    <li>A portfolio of web or mobile products you have designed.</li>
                    <li>Confidence with a prototyping tool such as Figma.</li>
                    <li>Understanding of colour contrast and keyboard navigation.</li>
                </ul>
                <h4>Preferable</h4>
                <ul>
                    <li>Basic HTML and CSS skills so you can hand over accurate specifications.</li>
                    <li>Experience designing for children or for education settings.</li>
                </ul>
            </div>

            <p><a class="apply-btn" href="apply.php?ref=UX025">Apply for this role (UX025)</a></p>
        </section>

        <!-- Vacancy 3 -->
        <section class="job-post" aria-labelledby="job-ac330">
            <h2 id="job-ac330">Accessibility and QA Analyst</h2>
            <p class="ref-badge">Ref: AC330</p>

            <p>
                Test our platform against the Web Content Accessibility Guidelines,
                log the defects and help the team fix them before each release.
            </p>

            <dl class="job-meta">
                <div>
                    <dt>Salary</dt>
                    <dd>$85,000 &ndash; $98,000 per year</dd>
                </div>
                <div>
                    <dt>Reports to</dt>
                    <dd>Quality and Compliance Lead</dd>
                </div>
                <div>
                    <dt>Location</dt>
                    <dd>Remote within Australia</dd>
                </div>
            </dl>

            <h3>Key responsibilities</h3>
            <ol>
                <li>Run manual and automated accessibility tests on every release.</li>
                <li>Record reproducible defect reports with screenshots and steps.</li>
                <li>Advise developers on fixes for contrast, focus order and labelling.</li>
            </ol>

            <div class="job-requirements">
                <h3>Requirements</h3>
                <h4>Essential</h4>
                <ul>
                    <li>Working knowledge of WCAG 2.2 and the WebAIM checklist.</li>
                    <li>Experience testing with a screen reader such as NVDA.</li>
                    <li>Clear, precise written English for defect reports.</li>
                </ul>
                <h4>Preferable</h4>
                <ul>
                    <li>Experience with education sector compliance requirements.</li>
                    <li>Ability to read HTML and CSS to confirm a defect.</li>
                </ul>
            </div>

            <p><a class="apply-btn" href="apply.php?ref=AC330">Apply for this role (AC330)</a></p>
        </section>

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

        <!-- Inclusive recruitment statement -->
        <section class="ack" aria-labelledby="recruitment-heading">
            <h2 id="recruitment-heading">Inclusive recruitment</h2>
            <p>
                BrightPath welcomes applications from Aboriginal and Torres Strait
                Islander peoples. We recognise that First Nations knowledge, community
                connection and leadership strengthen the learning experiences we build,
                and we are committed to removing barriers in our recruitment process
                rather than asking candidates to work around them.
            </p>
            <p>
                If you would like to discuss the role with an Aboriginal or Torres
                Strait Islander staff member before applying, ask us and we will
                arrange that conversation.
            </p>
        </section>
    </div>
</main>

<?php include __DIR__ . "/footer.inc"; ?>
