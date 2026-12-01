<?php
/*
 * footer.inc
 * Shared footer: identifies the group on the university servers (Jira board,
 * GitHub repository, contact email) and then closes <body> and </html>.
 * Because header.inc opens the body, every page that includes both files
 * produces a complete, valid HTML5 document.
 */
?>
<footer class="site-footer" aria-label="Site footer">
    <div class="site-footer__links">
        <a class="site-footer__link"
            href="https://106394071.atlassian.net/jira/software/projects/CS26/boards/1?filter=&amp;groupBy=none"
            rel="noopener">
            <img src="styles/images/icons/jira.jpg" alt="" width="22" height="22">
            Our Jira board
        </a>
        <a class="site-footer__link" href="https://github.com/106394071/Group6_Part2ofAppliedWebProject" rel="noopener">
            <img src="styles/images/icons/github.png" alt="" width="22" height="22">
            Our GitHub repository
        </a>
        <a class="site-footer__link" href="mailto:106394071@student.swin.edu.au">
            <img src="styles/images/icons/mail.jpg" alt="" width="22" height="22">
            Contact Us
        </a>
    </div>

    <p class="site-footer__copyright">&copy; 2026 BrightPath. All rights reserved. A COS10026 student project.</p>
</footer>
</body>

</html>
