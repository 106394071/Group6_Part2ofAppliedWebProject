<?php
/*
 * header.inc
 * Shared page shell: opens <body>, renders the BrightPath branding block and
 * then pulls in the main navigation from nav.inc.
 * Every page includes this file directly after </head>, and footer.inc closes
 * the document, so the markup is valid on all pages.
 */
?>
<body>
    <a class="skip-link" href="#main">Skip to main content</a>

    <header class="branding">
        <div class="branding__inner">
            <img class="branding__logo" src="styles/images/brightpath-logo.jpg"
                alt="BrightPath logo" width="78" height="78">
            <div>
                <h1 class="branding__name">BrightPath</h1>
                <p class="branding__tagline">Technology is your guide to a perfect study path.</p>
            </div>
        </div>
    </header>

    <?php include __DIR__ . "/nav.inc"; ?>
