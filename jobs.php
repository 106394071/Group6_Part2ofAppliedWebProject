<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Openings - Career Opportunities</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>

<body>
    <?php
    include("header.inc");
    include("nav.inc");
    ?>
    <main>
        <!-- Thanh bên Sidebar (<aside>) với thông tin về sứ mệnh giáo dục và mẹo nộp hồ sơ -->
        <aside class="sidebar-info">
            <h2>Our Inclusive Mission</h2>
            <p>We believe education should be accessible to all learners globally, regardless of physical or technical barriers. Join our team to shape the future of digital learning.</p>
            <h2>Application Tips</h2>
            <p>Make sure to quote your 5-character position reference number in your application form on <strong>apply.php</strong>.</p>
        </aside>

        <!-- Job Card 1: Web Developer -->
        <section class="job-post">
            <h2>1. EdTech Web Developer</h2>
            <p><strong>Ref Number:</strong> ED101</p>
            <p><strong>Description:</strong> Develop and optimize interactive e-learning web applications, ensuring seamless accessibility and performance for students and educators.</p>
            <p><strong>Salary:</strong> $100,000 - $120,000 / year</p>
            <p><strong>Reports to:</strong> Lead Engineering Manager</p>

            <h3>Key Responsibilities</h3>
            <ol>
                <li>Build responsive frontend components for our virtual classroom dashboard.</li>
                <li>Ensure web accessibility compliance (WCAG standards) for diverse learners.</li>
                <li>Collaborate with UI/UX designers to integrate seamless student learning tools.</li>
            </ol>

            <h3>Requirements</h3>
            <ul>
                <li><strong>Essential:</strong> Strong proficiency in HTML5, CSS3, and JavaScript (ES6+).</li>
                <li><strong>Essential:</strong> Experience building mobile-responsive educational or SaaS web interfaces.</li>
                <li><strong>Preferable:</strong> Familiarity with React.js and web accessibility guidelines.</li>
            </ul>

            <!-- Nút dẫn tới apply.php đúng yêu cầu -->
            <p><a href="apply.php" class="apply-btn">Apply for this Role (Ref: ED101)</a></p>
        </section>

        <!-- Job Card 2: UI/UX Designer -->
        <section class="job-post">
            <h2>2. EdTech UI/UX Designer</h2>
            <p><strong>Ref Number:</strong> UX025</p>
            <p><strong>Description:</strong> Design intuitive, user-friendly interfaces for our online learning platform, focusing on enhancing engagement for students of all ages.</p>
            <p><strong>Salary:</strong> $90,000 - $110,000 / year</p>
            <p><strong>Reports to:</strong> Head of Product Design</p>

            <h3>Key Responsibilities</h3>
            <ol>
                <li>Conduct user research with students and teachers to improve learning experiences.</li>
                <li>Create wireframes, high-fidelity prototypes, and design systems in Figma.</li>
                <li>Test interface usability to ensure inclusive designs for users with disabilities.</li>
            </ol>

            <h3>Requirements</h3>
            <ul>
                <li><strong>Essential:</strong> Proven experience designing web or mobile educational apps.</li>
                <li><strong>Essential:</strong> Proficiency with prototyping tools such as Figma or Adobe XD.</li>
                <li><strong>Preferable:</strong> Basic understanding of front-end styling (HTML/CSS).</li>
            </ul>

            <!-- Nút dẫn tới apply.php đúng yêu cầu -->
            <p><a href="apply.php" class="apply-btn">Apply for this Role (Ref: UX025)</a></p>
        </section>
    </main>
    <?php
    include("footer.inc");
    ?>
</body>