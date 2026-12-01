<?php
/* about.php — About the group
 * Group details, member contributions for both project parts, the group photo,
 * a fun-facts table and our Acknowledgement of Country.
 * In Part 2 the member list will be loaded from the "about" table; the <dl>
 * structure below matches the fields that table will hold.
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Meet Group 6, the student team behind the BrightPath recruitment website, and read each member's contribution to the project.">
    <title>About Us | BrightPath</title>
    <link rel="stylesheet" href="styles/styles.css">
    <style>
        /* Embedded CSS — About page only.
           The fun-facts table and the acknowledgement panel use accents that are
           not repeated anywhere else on the site. */
        .facts-table tbody tr:hover {
            background-color: #eaf1ec;
        }

        .facts-table td:last-child {
            color: #263d35;
            font-weight: 600;
        }

        .ack h2 {
            color: #1b3b2f;
        }

        .ack p {
            max-width: 74ch;
        }
    </style>
</head>
<?php include __DIR__ . "/header.inc"; ?>

<main id="main">
    <h2>About our group</h2>
    <p>
        BrightPath is a fictional educational technology company. We are Group 6
        of COS10026, and this site is our applied web project for Semester&nbsp;1,
        2026.
    </p>

    <!-- Group information as a nested list -->
    <section class="card" aria-labelledby="group-heading">
        <h2 id="group-heading">Our group information</h2>

        <ul>
            <li>
                Group name: Group 6 &ndash; Artificial Intelligence
                <ul>
                    <li>Unit: COS10026 Web Technology Project</li>
                    <li>Class day: Saturday</li>
                    <li>Class time: 7:00&nbsp;am &ndash; 10:00&nbsp;am</li>
                    <li>Semester: Semester 1, 2026</li>
                </ul>
            </li>
        </ul>
    </section>

    <!-- Member contributions, including both project parts -->
    <section class="card" aria-labelledby="members-heading">
        <h2 id="members-heading">Meet our members</h2>

        <dl class="member-list">
            <dt>Member 1: Nguyen Hoang Minh Triet</dt>
            <dd>
                <span class="student-id">Student ID: 106394673</span>
                <p class="member-role">About page developer and backend analyst</p>
                <p class="contrib"><strong>Project 1:</strong> Built the About page, including the group
                    information, member profiles, multilingual quotes and the inclusion statement.</p>
                <p class="contrib"><strong>Project 2:</strong> Wrote the backend features analysis and
                    documentation, and is building the <code>about</code> table with the dynamic
                    About page (CS26-23, CS26-27).</p>
                <blockquote lang="vi">
                    <p>&ldquo;C&oacute; c&ocirc;ng m&agrave;i s&#7855;t, c&oacute; ng&agrave;y n&ecirc;n kim.&rdquo;</p>
                    <span class="quote-translation" lang="en">English: &ldquo;Practice makes perfect.&rdquo;</span>
                </blockquote>
            </dd>

            <dt>Member 2: Pham Nguyen Gia Hung</dt>
            <dd>
                <span class="student-id">Student ID: 106394071</span>
                <p class="member-role">Project lead, Home page developer and site styling</p>
                <p class="contrib"><strong>Project 1:</strong> Built the Home page, the shared header,
                    navigation and footer styling, and deployed the site to GitHub Pages
                    (CS26-11, CS26-13).</p>
                <p class="contrib"><strong>Project 2:</strong> Refactored the shared HTML into
                    <code>header.inc</code>, <code>nav.inc</code> and <code>footer.inc</code>, and is
                    building the application handler <code>process_eoi.php</code> (CS26-20, CS26-24).
                </p>
                <blockquote lang="vi">
                    <p>&ldquo;&#272;i m&#7897;t ng&agrave;y &dstrok;&agrave;ng, h&#7885;c m&#7897;t s&agrave;ng kh&ocirc;n.&rdquo;</p>
                    <span class="quote-translation" lang="en">English: &ldquo;Travel broadens the mind.&rdquo;</span>
                </blockquote>
            </dd>

            <dt>Member 3: Pham Nguyen Duc Tuan</dt>
            <dd>
                <span class="student-id">Student ID: 106394084</span>
                <p class="member-role">Application form and HR management developer</p>
                <p class="contrib"><strong>Project 1:</strong> Built the Apply page and defined the HTML5
                    validation rules for every field (CS26-15).</p>
                <p class="contrib"><strong>Project 2:</strong> Configured <code>settings.php</code> and the
                    database tables, and is building the HR manager login and
                    <code>manage.php</code> (CS26-21, CS26-26).
                </p>
                <blockquote lang="vi">
                    <p>&ldquo;Th&#7845;t b&#7841;i l&agrave; m&#7865; th&agrave;nh c&ocirc;ng.&rdquo;</p>
                    <span class="quote-translation" lang="en">English: &ldquo;Failure is the mother of success.&rdquo;</span>
                </blockquote>
            </dd>

            <dt>Member 4: Nguyen Le Anh</dt>
            <dd>
                <span class="student-id">Student ID: 106679338</span>
                <p class="member-role">Jobs page developer</p>
                <p class="contrib"><strong>Project 1:</strong> Built the Jobs page, including the three job
                    descriptions, the sidebar panel and the ordered and unordered lists
                    (CS26-14).</p>
                <p class="contrib"><strong>Project 2:</strong> Organised the project file structure and is
                    building the database-driven Jobs page with its search bar
                    (CS26-22, CS26-25).</p>
                <blockquote lang="vi">
                    <p>&ldquo;M&#7897;t c&acirc;y l&agrave;m ch&#7859;ng n&ecirc;n non, ba c&acirc;y ch&#7909;m l&#7841;i n&ecirc;n h&ograve;n n&uacute;i cao.&rdquo;</p>
                    <span class="quote-translation" lang="en">English: &ldquo;Many hands make light work.&rdquo;</span>
                </blockquote>
            </dd>
        </dl>
    </section>

    <!-- Group photo -->
    <section class="card" aria-labelledby="photo-heading">
        <h2 id="photo-heading">Our team photo</h2>

        <figure class="team-photo" style="box-shadow: 0 6px 18px rgba(38, 61, 53, 0.18);">
            <img src="styles/images/member.jpg" alt="The four members of Group 6 together in a classroom"
                width="1200" height="675">
            <figcaption>
                Group 6 after a Saturday morning class.
            </figcaption>
        </figure>
    </section>

    <!-- Fun facts table -->
    <section class="card" aria-labelledby="facts-heading">
        <h2 id="facts-heading">Fun facts about us</h2>

        <div class="table-wrap">
            <table class="facts-table">
                <caption>What the four of us are like outside the unit</caption>
                <thead>
                    <tr>
                        <th scope="col">Member</th>
                        <th scope="col">Dream job</th>
                        <th scope="col">Coding snack</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Nguyen Hoang Minh Triet</th>
                        <td>Travel photographer</td>
                        <td>Iced coffee</td>
                    </tr>
                    <tr>
                        <th scope="row">Pham Nguyen Gia Hung</th>
                        <td>Game developer</td>
                        <td>Salted peanuts</td>
                    </tr>
                    <tr>
                        <th scope="row">Pham Nguyen Duc Tuan</th>
                        <td>Application & Cloud Security Engineer</td>
                        <td>Instant noodles</td>
                    </tr>
                    <tr>
                        <th scope="row">Nguyen Le Anh</th>
                        <td>Documentary filmmaker</td>
                        <td>Green mango with chilli salt</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include __DIR__ . "/footer.inc"; ?>