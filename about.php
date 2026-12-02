<?php
require_once __DIR__ . "/settings.php";

// Retrieve group member contributions
$sql = "SELECT member_name,
               project1_contribution,
               project2_contribution
        FROM about
        ORDER BY member_id ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error retrieving member information: " . mysqli_error($conn));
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

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>

                    <dt>
                        <?php echo htmlspecialchars($row['member_name']); ?>
                    </dt>

                    <dd>
                        <p class="contrib">
                            <strong>Project 1:</strong>
                            <?php echo htmlspecialchars($row['project1_contribution']); ?>
                        </p>

                        <p class="contrib">
                            <strong>Project 2:</strong>
                            <?php echo htmlspecialchars($row['project2_contribution']); ?>
                        </p>
                    </dd>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No member information found.</p>

            <?php endif; ?>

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