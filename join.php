<?php
require_once 'generate-csrf-token.php';

// ?interest=standard|licence|both pre-selects the membership choice. Anything else is ignored.
$interest = $_GET['interest'] ?? '';
if (!is_string($interest) || !in_array($interest, ['standard', 'licence', 'both'], true)) {
    $interest = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10251d">

    <!-- Primary Meta Tags -->
    <title>Register your interest | Irish Barbers Federation</title>
    <meta name="title" content="Register your interest | Irish Barbers Federation">
    <meta name="description" content="2,000 barbers. One voice. Register your interest in IBF 2000 and be one of the first 2,000 founding members of the Irish Barbers Federation.">
    <meta name="keywords" content="join irish barbers federation, IBF 2000, barber membership ireland, register barber ireland, founding member">
    <meta name="author" content="Irish Barbers Federation">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://irishbarbersfederation.ie/join.php">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://irishbarbersfederation.ie/join.php">
    <meta property="og:title" content="Register your interest | Irish Barbers Federation">
    <meta property="og:description" content="2,000 barbers. One voice. Register your interest and be one of the first 2,000 founding members of IBF 2000.">
    <meta property="og:image" content="https://irishbarbersfederation.ie/images/og-image.png">
    <meta property="og:locale" content="en_IE">
    <meta property="og:site_name" content="Irish Barbers Federation">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://irishbarbersfederation.ie/join.php">
    <meta property="twitter:title" content="Register your interest | Irish Barbers Federation">
    <meta property="twitter:description" content="2,000 barbers. One voice. Register your interest and be one of the first 2,000 founding members of IBF 2000.">
    <meta property="twitter:image" content="https://irishbarbersfederation.ie/images/og-image.png">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/favicon.png">

    <!-- Fonts & Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Irish Barbers Federation",
        "alternateName": ["IBF", "Barbers Federation of Ireland"],
        "url": "https://irishbarbersfederation.ie",
        "logo": "https://irishbarbersfederation.ie/images/logo.png",
        "contactPoint": {
        "@type": "ContactPoint",
        "email": "info@irishbarbersfederation.ie",
        "contactType": "customer service"
        }
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <a class="brand" href="index.html" aria-label="Irish Barbers Federation home">
            <span class="brand-mark" aria-hidden="true">IBF<span>✳</span></span>
            <span class="brand-name">IRISH BARBERS<br>FEDERATION</span>
        </a>
        <button class="menu-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Open navigation"><span></span><span></span></button>
        <nav id="site-nav" class="site-nav" aria-label="Main navigation">
            <a href="index.html">Home</a>
            <a href="index.html#about">About IBF</a>
            <a href="index.html#membership">Membership</a>
            <a href="index.html#licence">IBF Licence</a>
            <a href="index.html#standards">Standards &amp; Education</a>
            <a href="index.html#representation">Representation</a>
            <a href="news.html">News</a>
            <a href="partners.html">Partners</a>
            <a href="index.html#contact">Contact</a>
            <a class="nav-cta" href="join.php" aria-current="page">Register interest <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="main">
        <section class="section join-section">
            <div class="section-kicker"><span>IBF 2000 / REGISTER YOUR INTEREST</span><span class="kicker-line"></span></div>
            <div class="join-grid">
                <div class="join-copy">
                    <p class="eyebrow dark-eyebrow">YOUR CRAFT. YOUR INDUSTRY. YOUR VOICE.</p>
                    <h2>2,000 barbers.<br><em>One voice.</em></h2>
                    <p class="lead">Be one of the first 2,000 to help organise our industry. Register your interest in IBF 2000 and help build professional recognition, shared standards and a national voice for barbering in Ireland.</p>
                    <p>Registering your interest does not reserve a founding place.</p>
                    <p>Your details will be stored securely on our register of interest. We’ll contact you once when enrolment for IBF 2000 opens and, if you choose, send you news and updates about the Irish Barbers Federation.</p>
                    <p>The IBF Professional Barber Licence is a voluntary credential that is still being developed. Choosing it below registers your interest only: it is not an application, and nothing is paid at this stage. <a href="index.html#licence">About the IBF Licence</a>.</p>
                    <div class="member-price"><div><span>STANDARD MEMBERSHIP</span><strong>€190 <small>/ year</small></strong></div><p>IBF 2000 campaign membership fee. Licensed Professional Membership: €249 per year.</p></div>
                    <div class="founding-note"><span class="founding-star">✳</span><p><strong>Registering is free.</strong><br>You won’t be asked to pay anything until enrolment opens and member benefits are confirmed. Licensed Professional Members among the first 2,000 qualifying paid members are intended to receive permanent Founding Professional recognition.</p></div>
                </div>

                <form id="userForm" class="join-form" action="submit-form.php" method="POST">
                    <div id="formMessage" class="form-message" role="status" hidden></div>
                    <?php echo csrf_field(); ?>

                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-field">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required maxlength="255" autocomplete="name">
                    </div>
                    <div class="form-field">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required maxlength="255" autocomplete="email">
                    </div>
                    <div class="form-field">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" maxlength="50" autocomplete="tel">
                    </div>
                    <div class="form-field">
                        <label for="experience">Years experience</label>
                        <input type="number" id="experience" name="experience" min="0" max="100">
                    </div>

                    <fieldset class="form-choice">
                        <legend>I’m interested in *</legend>
                        <div class="form-check">
                            <input type="radio" id="interest_standard" name="tier_interest" value="standard" required<?php echo $interest === 'standard' ? ' checked' : ''; ?>>
                            <label for="interest_standard">Standard Membership</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" id="interest_licence" name="tier_interest" value="licence"<?php echo $interest === 'licence' ? ' checked' : ''; ?>>
                            <label for="interest_licence">IBF Licensed Professional Membership</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" id="interest_both" name="tier_interest" value="both"<?php echo $interest === 'both' ? ' checked' : ''; ?>>
                            <label for="interest_both">Both: tell me about each</label>
                        </div>
                    </fieldset>

                    <div class="form-check">
                        <input type="checkbox" id="consent_register" name="consent_register" value="1" required>
                        <label for="consent_register">I agree to the IBF storing my details on the IBF 2000 register of interest, and contacting me once when enrolment opens, as described in the <a href="privacy.html">Privacy Notice</a>. *</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="consent_marketing" name="consent_marketing" value="1">
                        <label for="consent_marketing">I’d also like to receive news and updates about the IBF and IBF 2000 by email. (Optional)</label>
                    </div>

                    <button type="submit" class="button button-lime" id="submitBtn">Register your interest <span aria-hidden="true">↗</span></button>
                    <p class="small-note">You can withdraw your consent at any time by emailing <a href="mailto:info@irishbarbersfederation.ie">info@irishbarbersfederation.ie</a>. Eligibility and confirmed member benefits will be published before enrolment opens.</p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="brand footer-brand" href="index.html"><span class="brand-mark">IBF<span>✳</span></span><span class="brand-name">IRISH BARBERS<br>FEDERATION</span></a>
        <span class="footer-motto"><span class="footer-tag">A stronger future for barbering in Ireland. · </span><a href="partners.html">Partners</a> · <a href="privacy.html">Privacy</a><span class="footer-tag"> · Website maintained by Daniel Stuart-Kelly</span></span>
        <span class="footer-end">
            <a class="footer-social" href="https://www.instagram.com/irishbarbersfederation/" target="_blank" rel="noopener" aria-label="Irish Barbers Federation on Instagram"><img src="images/instagram.svg" width="24" height="24" alt=""></a>
            <span class="copyright">© <span id="year">2026</span> IRISH BARBERS FEDERATION</span>
        </span>
    </footer>
    <script src="scripts/site.js" defer></script>
    <script src="scripts/form-handler.js"></script>
</body>
</html>
