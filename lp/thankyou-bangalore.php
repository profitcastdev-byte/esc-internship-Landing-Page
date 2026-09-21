<!DOCTYPE html>
<html lang="en">

<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KSLZLXKD');</script>
<!-- End Google Tag Manager -->
<!-- ADS-TRACKING-START : Google Ads gtag AW-690448207 -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-690448207"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'AW-690448207');
</script>
<!-- Conversion: PC - LP - Thank You (fires on page view) -->
<script>
(function () {
  /* Fires once per browser session for this page. A refresh, a back-button
     return, or re-opening the thank-you URL would otherwise report another
     conversion for the same lead. transaction_id also lets Google de-duplicate
     server-side. */
  /* Key is per-page: all the thank-you pages share one origin, so a single
     global key would let a conversion on /thankyou/chennai suppress a real
     one on /thankyou/coimbatore later in the same session. */
  var KEY = 'esc_ty_conversion:' + location.pathname;
  var txn;
  try {
    txn = sessionStorage.getItem(KEY);
    if (txn) { return; }                       /* already counted this session */
    txn = 'ty-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
    sessionStorage.setItem(KEY, txn);
  } catch (err) {
    /* private mode / storage blocked - still fire, just without dedupe */
    txn = 'ty-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
  }
  gtag('event', 'conversion', {
    'send_to': 'AW-690448207/OaPGCLms6tgcEM_OnckC',
    'value': 1.0,
    'currency': 'INR',
    'transaction_id': txn
  });
})();
</script>
<!-- Conversion: WhatsApp click (any wa.me / whatsapp link) -->
<script>
(function () {
  /* Fires at most ONCE per page view. Without this, a visitor clicking the
     WhatsApp button three times would report three conversions. */
  var fired = false;
  document.addEventListener('click', function (e) {
    if (fired) { return; }
    var t = e.target;
    var a = t && t.closest
      ? t.closest('a[href*="wa.me"],a[href*="api.whatsapp"],a[href*="web.whatsapp"],a[href^="whatsapp:"]')
      : null;
    if (!a) { return; }
    fired = true;
    if (typeof gtag === 'function') {
      gtag('event', 'conversion', {
        'send_to': 'AW-690448207/bkBFCI-7gdkcEM_OnckC',
        'value': 1.0,
        'currency': 'INR',
        'transaction_id': 'wa-' + Date.now() + '-' +
                          Math.random().toString(36).slice(2, 10)
      });
    }
  }, true);
})();
</script>
<!-- Conversion: Phone call click (any tel: link) -->
<script>
(function () {
  /* Fires at most ONCE per page view, and never blocks the dial action.
     Google's supplied template redirects the same tab via event_callback,
     which would fight the browser's native tel: handling on mobile. */
  var fired = false;
  document.addEventListener('click', function (e) {
    if (fired) { return; }
    var t = e.target;
    var a = t && t.closest ? t.closest('a[href^="tel:"]') : null;
    if (!a) { return; }
    fired = true;
    if (typeof gtag === 'function') {
      gtag('event', 'conversion', {
        'send_to': 'AW-690448207/3DIbCNLEj90cEM_OnckC',
        'value': 1.0,
        'currency': 'INR',
        'transaction_id': 'call-' + Date.now() + '-' +
                          Math.random().toString(36).slice(2, 10)
      });
    }
  }, true);
})();
</script>
<!-- ADS-TRACKING-END -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You | Europe Study Centre</title>
    <meta name="theme-color" content="#393185" />
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="/assets/lp/images/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/assets/lp/css/styles1.css">
</head>

<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KSLZLXKD"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <header class="site-header">
        <div class="header-container">
            <img src="/assets/lp/images/ESC-Logo.svg" alt="Europe Study Centre Logo" class="header-logo">
        </div>
    </header>

    <section class="thankyou-section">

        <div class="container container-800">

            <div class="thankyou-image"><img src="/assets/lp/images/thankyou-image.svg" alt="Thankyou Image"></div>

            <h3>Thank You for Contacting
                Europe Study Centre!</h3>
            <p>Your inquiry has been received! Our experts will connect with you soon to guide you through university
                selection, scholarships &amp; applications.</p>

            <a class="button-primary" href="tel:+919964390700">Call Us Now</a>

        </div>
    </section>

    <footer class="branches-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="branches-title">Our Branches</h2>

            <!-- Branches Container -->
            <div class="branches-container">
                <div class="branch">
                    <h3>Chennai</h3>
                    <p>
                        No 20, APEX Chambers - 5th Floor,<br>
                        Thyagaraya Road, Opp. Holy Angels School &amp; Near old Nagesh theatre,<br>
                        T Nagar, Chennai - 600017
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg" alt=""></i> <a
                                href="https://wa.me/919884457722" target="_blank" rel="noopener">+91-988 445 7722</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg" alt=""></i> <a
                                href="tel:04445513999">044-4551 3999</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg" alt=""></i> <a
                                href="mailto:tn@europestudycentre.com">tn@europestudycentre.com</a></li>
                    </ul>
                </div>

                <div class="branch">
                    <h3>Coimbatore</h3>
                    <p>
                        No.6, Pranesh Enclave, 3rd Floor,<br>
                        Puliyakulam Road, Lakshmi Mills,<br>
                        Near Vasan Eye Care,<br>
                        Coimbatore - 641037
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg" alt=""></i> <a
                                href="https://wa.me/919884847440" target="_blank" rel="noopener">+91-988 484 7440</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg" alt=""></i> <a
                                href="tel:04224394999">0422-4394 999</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg" alt=""></i> <a
                                href="mailto:cbe@europestudycentre.com">cbe@europestudycentre.com</a></li>
                    </ul>
                </div>

                <div class="branch">
                    <h3>Trichy</h3>
                    <p>
                        B 24/1, Colony Main Road,<br>
                        Ram Arcade, 3rd Floor,<br>
                        11th Cross Thillai Nagar,<br>
                        Trichy - 620018
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg" alt=""></i> <a
                                href="https://wa.me/919940622231" target="_blank" rel="noopener">+91-994 062 2231</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg" alt=""></i> <a
                                href="tel:04312742737">0431-2742 737</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg" alt=""></i> <a
                                href="mailto:trichy@europestudycentre.com">trichy@europestudycentre.com</a></li>
                    </ul>
                </div>

                <div class="branch">
                    <h3>Bangalore</h3>
                    <p>
                        Unit No.907 &amp; 908, 9th Floor,<br>
                        Prestige Meridian-I,<br>
                        M G Road,<br>
                        Bangalore - 560 001
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg" alt=""></i> <a
                                href="https://wa.me/919964390700" target="_blank" rel="noopener">+91-996 439 0700</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg" alt=""></i> <a
                                href="tel:08041679099">080-4167 9099</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg" alt=""></i> <a
                                href="mailto:blr@europestudycentre.com">blr@europestudycentre.com</a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>&copy; 2025 Europe Study Centre - All rights reserved</p>
                <div class="social-icons">
                    <a href="https://wa.me/919964390700" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i
                            class="fab fa-whatsapp"><img src="/assets/lp/images/Whatsapp.svg" alt="WhatsApp"></i></a>
                    <a href="https://www.instagram.com/europe__study__centre/?hl=en" target="_blank" rel="noopener"><i
                            class="fab fa-instagram"><img src="/assets/lp/images/Insta.svg" alt="Instagram"></i></a>
                    <a href="https://www.facebook.com/EuropeStudyCentre/" target="_blank" rel="noopener"><i
                            class="fab fa-facebook"><img src="/assets/lp/images/Facebook.svg" alt="Facebook"></i></a>
                    <a href="https://www.youtube.com/@europestudycentre" target="_blank" rel="noopener"><i
                            class="fab fa-youtube"><img src="/assets/lp/images/Youtube.svg" alt="YouTube"></i></a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
