<?php
/* about.php — About the group
 * The member list is read from the about table, so contribution details can be
 * updated in the database instead of the page. Group details, the group photo,
 * the fun-facts table and the Acknowledgement of Country stay in the page,
 * because they are not database records.
 */

require_once __DIR__ . "/settings.php";

$sql = "SELECT student_id, member_name, role, contribution, quote_native, quote_english
        FROM about
        ORDER BY member_id ASC";

$result = mysqli_query($conn, $sql);

$member_error = false;
$member_count = 0;

if ($result) {
    $member_count = mysqli_num_rows($result);
} else {
    // Do not print the database error: the visitor cannot act on it.
    $member_error = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Meet Group 6, the student team behind the BrightPath recruitment website, and read each member's contribution to the project.">
    <title>About Us | BrightPath</title>
    <link rel="stylesheet" href="styles/styles.css?v=4">
    <style>
        /* Embedded CSS — About page only.*/
        .facts-table tbody tr:hover {
            background-color: #eaf1ec;
        }

        .facts-table td:last-child {
            color: #263d35;
            font-weight: 600;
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

        <?php if ($member_error): ?>

            <p role="alert">
                Sorry, the member information is temporarily unavailable. Please try again later.
            </p>

        <?php elseif ($member_count === 0): ?>

            <p>No member information has been added yet.</p>

        <?php else: ?>

            <dl class="member-list">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <dt><?php echo htmlspecialchars($row["member_name"], ENT_QUOTES, "UTF-8"); ?></dt>
                    <dd>
                        <span class="student-id">Student ID: <?php echo htmlspecialchars($row["student_id"], ENT_QUOTES, "UTF-8"); ?></span>

                        <p class="member-role">
                            <?php echo htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8"); ?>
                        </p>

                        <p class="contrib">
                            <?php echo htmlspecialchars($row["contribution"], ENT_QUOTES, "UTF-8"); ?>
                        </p>

                        <blockquote lang="vi">
                            <p>&ldquo;<?php echo htmlspecialchars($row["quote_native"], ENT_QUOTES, "UTF-8"); ?>&rdquo;</p>
                            <span class="quote-translation" lang="en">
                                English: &ldquo;<?php echo htmlspecialchars($row["quote_english"], ENT_QUOTES, "UTF-8"); ?>&rdquo;
                            </span>
                        </blockquote>
                    </dd>
                <?php endwhile; ?>
            </dl>

        <?php endif; ?>
    </section>

    <!-- Group photo -->
    <section class="card" aria-labelledby="photo-heading">
        <h2 id="photo-heading">Our team photo</h2>

        <figure class="team-photo" style="box-shadow: 0 6px 18px rgba(38, 61, 53, 0.18);">
            <img src="styles/images/member.jpg" alt="The four members of Group 6 together in a classroom"
                width="1200" height="675">
            <figcaption>
                Group 6 after a Saturday morning class at the Hawthorn campus.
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
                        <th scope="col">Home town</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Nguyen Hoang Minh Triet</th>
                        <td>Travel photographer</td>
                        <td>Iced coffee</td>
                        <td>Ho Chi Minh City</td>
                    </tr>
                    <tr>
                        <th scope="row">Pham Nguyen Gia Hung</th>
                        <td>Sports data analyst</td>
                        <td>Salted peanuts</td>
                        <td>Da Nang</td>
                    </tr>
                    <tr>
                        <th scope="row">Pham Nguyen Duc Tuan</th>
                        <td>Application and cloud security engineer</td>
                        <td>Instant noodles</td>
                        <td>Ha Noi</td>
                    </tr>
                    <tr>
                        <th scope="row">Nguyen Le Anh</th>
                        <td>Documentary filmmaker</td>
                        <td>Green mango with chilli salt</td>
                        <td>Hue</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include __DIR__ . "/footer.inc"; ?>
