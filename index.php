<?php
/* index.php — Home page
 * Introduces BrightPath, shows the company at a glance and offers a search
 * box that sends the visitor to the Jobs page.
 * No JavaScript is used: every behaviour here is HTML, CSS and PHP.
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="BrightPath is an Australian educational technology company building accessible digital learning tools and inclusive online classrooms.">
    <title>Home | BrightPath Educational Technology</title>
    <link rel="stylesheet" href="styles/styles.css">
    <style>
        /* Embedded CSS — Home page only.
           The search box sits inside the cream hero, so it needs its own button
           treatment, and the statistics band gets a soft page-specific wash. */
        .hero .search-form button {
            padding: 0.65rem 1.4rem;
            border: 0;
            border-radius: 999px;
            background-color: #263d35;
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .hero .search-form button:hover {
            background-color: #477b64;
        }

        .hero__note {
            margin-bottom: 0;
            font-size: 0.95rem;
        }
    </style>
</head>
<?php include __DIR__ . "/header.inc"; ?>

<main id="main">
    <!-- Hero: headline, short pitch, search box and company image -->
    <section class="hero" aria-labelledby="hero-heading">
        <div class="hero__content">
            <p class="hero__eyebrow">Now hiring in Melbourne and remote</p>
            <h2 id="hero-heading">Build a brighter future with us.</h2>
            <p class="hero__lede">
                We create digital learning tools and platforms that make education
                accessible and inclusive for every learner, from prep students to
                adult apprentices.
            </p>

            <form class="search-form" action="jobs.php" method="get" role="search">
                <label for="keyword">Search for a job title</label>
                <input id="keyword" name="keyword" type="search" placeholder="e.g. Web Developer" autocomplete="off">
                <button type="submit">Search jobs</button>
            </form>

            <p class="hero__note">
                Not sure where you fit? Read the <a href="jobs.php">current vacancies</a>
                or <a href="about.php">meet the team</a> first.
            </p>
        </div>

        <figure class="hero__media">
            <img src="styles/images/group-learning.jpg"
                alt="Students discussing an online lesson together around a laptop in a university library" width="640"
                height="360">
        </figure>
    </section>

    <!-- Statistics band: a description list keeps label and value paired -->
    <section class="stats" aria-labelledby="stats-heading" style="padding: 1.5rem; border-radius: 12px;
            background: linear-gradient(180deg, #ffffff, #fbf7e7);">
        <h2 id="stats-heading">BrightPath by the numbers</h2>
        <p>Figures updated November 2026.</p>

        <dl class="stat-grid">
            <div class="stat">
                <dt>Learners supported</dt>
                <dd>180,000+</dd>
            </div>
            <div class="stat">
                <dt>Partner schools</dt>
                <dd>240</dd>
            </div>
            <div class="stat">
                <dt>Accessibility target</dt>
                <dd>WCAG 2.2 AA</dd>
            </div>
            <div class="stat">
                <dt>People on the team</dt>
                <dd>86</dd>
            </div>
        </dl>
    </section>

    <!-- Why join us -->
    <section aria-labelledby="benefits-heading">
        <h2 id="benefits-heading">Why people join BrightPath</h2>
        <p>
            Our team includes teachers, designers, engineers and accessibility
            specialists. Whatever your role, you will work on software that a real
            classroom uses every week.
        </p>

        <ul class="benefit-list">
            <li>Hybrid work: two days in our Melbourne CBD studio</li>
            <li>A $2,000 learning budget every year</li>
            <li>Paid parental leave for every parent</li>
            <li>Assistive technology and workplace adjustments on request</li>
            <li>Volunteer days with community education partners</li>
            <li>Annual bonus tied to learner outcomes, not sales</li>
        </ul>
    </section>

    <!-- Company overview table using both colspan and rowspan (cell merging) -->
    <section aria-labelledby="overview-heading">
        <h2 id="overview-heading">Company overview</h2>

        <div class="table-wrap">
            <table>
                <caption>BrightPath at a glance</caption>
                <thead>
                    <tr>
                        <th scope="col">Area</th>
                        <th scope="col">Item</th>
                        <th scope="col">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="rowgroup" rowspan="3">The company</th>
                        <th scope="row">Industry</th>
                        <td>Educational technology (EdTech)</td>
                    </tr>
                    <tr>
                        <th scope="row">Head office</th>
                        <td>Melbourne, Victoria, with remote staff across Australia</td>
                    </tr>
                    <tr>
                        <th scope="row">Founded</th>
                        <td>2018</td>
                    </tr>
                    <tr>
                        <th scope="rowgroup" rowspan="2">What we do</th>
                        <th scope="row">Our mission</th>
                        <td>Make digital learning accessible and inclusive for everyone.</td>
                    </tr>
                    <tr>
                        <th scope="row">Our goal</th>
                        <td>Empower learners and build a brighter future through technology.</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">BrightPath is a fictional company created for the COS10026 group project.</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- Closing call to action -->
    <section aria-labelledby="cta-heading">
        <h2 id="cta-heading">Ready to apply?</h2>
        <p>
            We are currently recruiting a web developer, a UI/UX designer and an
            accessibility analyst. Each listing explains the salary, the reporting
            line and the skills we are looking for.
        </p>
        <p><a class="apply-btn" href="jobs.php">View all open roles</a></p>
    </section>
</main>

<?php include __DIR__ . "/footer.inc"; ?>
