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
    <title>Europe Study Centre</title>
    <meta name="theme-color" content="#393185" />
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="/assets/lp/images/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/assets/lp/css/styles.css">
    <link rel="stylesheet" href="/assets/lp/css/float-contact.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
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

    <!-- Hero Section -->
    <section class="hero-section">

        <div class="container">

            

            <div class="hero-form" data-aos="fade-up" data-aos-delay="200">
                <h2>Register for webinar</h2>
                <form id="contactForm"  method="post" action="<?=site_url('webinar_landing')?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <input type="text" placeholder="Name" name="name" required>
                        <input type="text" placeholder="Phone Number" name="phone_number" id="phone_number" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="Email" name="email" required>
                        <input type="text" placeholder="City" name="place" required>
                    </div>
                    <p>Select the Webinar</p>
                    <div class="radio-group">
                        <label><input type="radio" name="webinar" required value="Wednesday (Every Wednesday @7.30 pm IST)"> Wednesday (Every Wednesday @7.30 pm
                            IST)</label>
                        <label><input type="radio" name="webinar" value="Sunday (Every Sunday @7.30 pm IST)"> Sunday (Every Sunday @7.30 pm IST)</label>
                    </div>
                    								   <input type="hidden" name="location" value="coimbatore">

                    <button type="submit" name="submit">Submit</button>
                </form>
            </div>
            <!-- interchanged on 20-08-2025 by anitha for mobile view requirement by saritha mam-->
            <div class="hero-content" data-aos="fade-up" data-aos-delay="100">
                <h1>Study <var>in</var> Germany \ Europe<br>UG <var>&</var> PG</h1>
                <p class="highlight">FREE education <b class="white">or</b> 3 lakhs per year onwards.</p>
                <p style="display: none;">Your gateway to prestigious universities and global careers. Bridging
                    continents, cultures, and
                    careers:
                    Europe awaits the next generation of Indian leaders.</p>
                <div class="features">
                    <div class="feature" data-aos="zoom-in" data-aos-delay="200">
                        <img src="/assets/lp/images/icon-visa.svg" alt="VISA Icon">
                        <p>1 VISA for 29 Schengen Countries</p>
                    </div>
                    <div class="feature" data-aos="zoom-in" data-aos-delay="300">
                        <img src="/assets/lp/images/icon-english.svg" alt="English Medium Icon">
                        <p>Medium of Instruction - 100% in English</p>
                    </div>
                    <div class="feature" data-aos="zoom-in" data-aos-delay="400">
                        <img src="/assets/lp/images/icon-education.svg" alt="Education Icon">
                        <p>100% Practical Education</p>
                    </div>
                    <div class="feature" data-aos="zoom-in" data-aos-delay="500">
                        <img src="/assets/lp/images/icon-lab.svg" alt="Lab Icon">
                        <p>World-class infrastructure and Lab facilities</p>
                    </div>
                </div>

            </div>
            
        </div>
    </section>


    <section class="future-europe-section">
        <div class="container">
            <div class="future-europe-content-wrapper">
                <!-- Section Title -->
                <h2 class="future-europe-title" data-aos="fade-up" data-aos-delay="100">
                    Your future in Europe starts here
                </h2>
                <p>Unlock life-changing opportunities with our FREE webinar. Gain clarity on studying in europe and take
                    the
                    first step toward a global career.</p>


                <!-- Steps and Image Container -->
                <div class="future-europe-content">


                    <!-- Steps Section -->
                    <div class="future-europe-steps" data-aos-delay="200">
                        <!-- Step 1 -->
                        <div class="future-europe-step">
                            <div class="step-number">01</div>
                            <div class="step-content">
                                <h3>Sign up for the webinar</h3>
                                <p>Register for FREE and reserve your spot.</p>
                            </div>
                        </div>
                        <!-- Step 2 -->
                        <div class="future-europe-step">
                            <div class="step-number">02</div>
                            <div class="step-content">
                                <h3>Attend the session</h3>
                                <p>Discover affordable education options and admission guidance.</p>
                            </div>
                        </div>
                        <!-- Step 3 -->
                        <div class="future-europe-step">
                            <div class="step-number">03</div>
                            <div class="step-content">
                                <h3>Plan your journey</h3>
                                <p>Get personalized advice to kickstart your study abroad dream.</p>
                            </div>
                        </div>

                        <!-- Call-to-Action Button -->
                        <div class="future-europe-cta" data-aos="fade-up" data-aos-delay="300">
                            <button class="cta-button">Claim Your Webinar Spot</button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Image Section -->
            <div class="future-europe-image" data-aos-delay="200">
                <!-- Webinar reel: one H.264 file, lazy-loaded on approach. -->
                <div class="video-container">
                    <video class="js-webinar-video" controls loop muted playsinline
                        preload="none" poster="/assets/lp/images/webinar-poster.jpg"
                        data-src-desktop="/assets/lp/video/webinar_reel.mp4"
                        data-src-mobile="/assets/lp/video/webinar_reel.mp4">
                        <source src="/assets/lp/video/webinar_reel.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!--Why Attend Section -->

    <section class="why-attend">

        <div class="container">

            <h2 data-aos="fade-up" data-aos-delay="100">Why you should attend this webinar?</h2>
            <div class="cards-container">
                <div class="card" data-aos="zoom-in" data-aos-delay="200">
                    <img src="/assets/lp/images/icon-benefits.svg" alt="Benefits Icon" />
                    <h3>Discover the benefits</h3>
                    <p>Learn how Europe offers world-class education, cultural diversity, and global career
                        opportunities.
                    </p>
                </div>
                <div class="card" data-aos="zoom-in" data-aos-delay="300">
                    <img src="/assets/lp/images/icon-educations.svg" alt="Affordable Education Icon" />
                    <h3>Affordable education</h3>
                    <p>Explore options with FREE tuition or fees as low as ₹3 lakhs per annum.</p>
                </div>
                <div class="card" data-aos="zoom-in" data-aos-delay="500">
                    <img src="/assets/lp/images/icon-guidance.svg" alt="Application Guidance Icon" />
                    <h3>Application guidance</h3>
                    <p>Understand the perfect time to start your application for a stress-FREE process.</p>
                </div>
                <div class="card" data-aos="zoom-in" data-aos-delay="600">
                    <img src="/assets/lp/images/icon-questions.png" alt="Questions Answered Icon" />
                    <h3>Get your questions answered</h3>
                    <p>Clear all your doubts directly with experts at the end of the webinar.</p>
                </div>
            </div>
        </div>
    </section>


    <section class="why-study">

        <div class="container">

            <div class="study-columns">
                <!-- Section Title -->
                <h2 class="why-study-title" data-aos="fade-up" data-aos-delay="100">Why Indian students should study in
                    Europe?
                </h2>
                <!-- Call-to-Action Button -->
                <div class="why-study-cta" data-aos="fade-up" data-aos-delay="800">
                    <button class="why-study-button">Book Your Webinar Seat</button>
                </div>
            </div>
            <div class="study-columns">
                <!-- Cards Container -->
                <div class="why-study-cards">
                    <!-- Card 1 -->
                    <div class="why-study-card" data-aos="zoom-in" data-aos-delay="200">
                        <h3>World-class education and research</h3>
                        <p>Europe is home to top universities and colleges, offering world-class education and
                            exceptional
                            research opportunities.</p>
                    </div>
                    <!-- Card 2 -->
                    <div class="why-study-card" data-aos="zoom-in" data-aos-delay="300">
                        <h3>Opportunities to travel</h3>
                        <p>With student-friendly visas and a common currency (euro), exploring multiple European
                            countries
                            is
                            hassle-FREE.</p>
                    </div>
                    <!-- Card 3 -->
                    <div class="why-study-card" data-aos="zoom-in" data-aos-delay="400">
                        <h3>Lower tuition fees</h3>
                        <p>Many European countries offer tuition-FREE education or scholarships, making quality
                            education
                            affordable.</p>
                    </div>
                    <!-- Card 4 -->
                    <div class="why-study-card" data-aos="zoom-in" data-aos-delay="500">
                        <h3>Higher Education Systems Are Aligned</h3>
                        <p>Thanks to the Bologna Process, bachelor's and master's programs across Europe follow a
                            unified
                            academic framework.</p>
                    </div>
                    <!-- Card 5 -->
                    <div class="why-study-card" data-aos="zoom-in" data-aos-delay="600">
                        <h3>Cultural and Historical Richness</h3>
                        <p>Study in iconic cities like Berlin, Amsterdam, and Vienna, rich in architecture, art, and
                            history
                            for
                            an unparalleled learning experience.</p>
                    </div>
                    <!-- Card 6 -->
                    <div class="why-study-card" data-aos="zoom-in" data-aos-delay="700">
                        <h3>Future-Oriented Education</h3>
                        <p>European universities offer modern infrastructure, cutting-edge technology, and
                            industry-focused
                            courses for career advancement.</p>
                    </div>
                </div>
            </div>

        </div>

        </div>
    </section>


    <section class="trust-esc-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="trust-esc-title" data-aos="fade-up" data-aos-delay="100">
                Why trust Europe Study Centre?
            </h2>

            <!-- Cards Container -->
            <div class="trust-esc-cards">
                <!-- Card 1 -->
                <div class="trust-esc-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="trust-esc-icon">
                        <img src="/assets/lp/images/icon-success.svg" alt="Proven Success Icon">
                    </div>
                    <h3>14+ Years of Proven Success</h3>
                    <p>Leverage over a decade of expertise guiding thousands of students to top European universities
                        with
                        precision and care.</p>
                </div>
                <!-- Card 2 -->
                <div class="trust-esc-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="trust-esc-icon">
                        <img src="/assets/lp/images/icon-gateway.svg" alt="Gateway Icon">
                    </div>
                    <h3>Your Direct Gateway to Europe</h3>
                    <p>As trusted admission partners for premier European universities, we give you exclusive access to
                        the
                        best institutions and opportunities.</p>
                </div>
                <!-- Card 3 -->
                <div class="trust-esc-card" data-aos="zoom-in" data-aos-delay="400">
                    <div class="trust-esc-icon">
                        <img src="/assets/lp/images/icon-roadmap.svg" alt="Roadmap Icon">
                    </div>
                    <h3>Tailored Roadmap for Success</h3>
                    <p>Receive personalized, step-by-step guidance based on your aspirations, academic background, and
                        career goals—no cookie-cutter solutions.</p>
                </div>
                <!-- Card 4 -->
                <div class="trust-esc-card" data-aos="zoom-in" data-aos-delay="500">
                    <div class="trust-esc-icon">
                        <img src="/assets/lp/images/icon-transparent.svg" alt="Transparent Support Icon">
                    </div>
                    <h3>No Hidden Fees—Only Transparent Support</h3>
                    <p>Enjoy honest, commission-FREE advice with no hidden costs. Your success is our priority, not
                        profits.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="students-work-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="students-work-title" data-aos="fade-up" data-aos-delay="100">
                Our students work in
            </h2>

            <p>Graduates secure positions in Europe's top companies, transforming education into impactful careers.</p>

            <!-- Logos Container -->
            <div class="students-work-logos swiper students-work-swiper" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper">
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/ABB.jpg" alt="ABB Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Accenture.jpg" alt="Accenture Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Adecco.jpg" alt="Adecco Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Aegon.jpg" alt="Aegon Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Air_France.jpg" alt="Air France Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Airbus.jpg" alt="Airbus Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Allianz.jpg" alt="Allianz Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Alstom.jpg" alt="Alstom Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Aviva.jpg" alt="Aviva Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Barclays.jpg" alt="Barclays Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/BASF_The_Chemical_Company.jpg" alt="BASF The Chemical Company Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Bayer.jpg" alt="Bayer Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Benz.jpg" alt="Benz Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Biontech.jpg" alt="Biontech Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/BMW.jpg" alt="BMW Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/BNP_Paribas.jpg" alt="BNP Paribas Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Bosch.jpg" alt="Bosch Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Capegemini.jpg" alt="Capegemini Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Carrefour.jpg" alt="Carrefour Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Deutsche_Bank.jpg" alt="Deutsche Bank Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Electrolux.jpg" alt="Electrolux Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Ericsson.jpg" alt="Ericsson Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Fresenius_Medical_Care.jpg" alt="Fresenius Medical Care Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Glencore.jpg" alt="Glencore Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/GSK.jpg" alt="GSK Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/HSBC.jpg" alt="HSBC Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/INEOS.jpg" alt="INEOS Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/ING.jpg" alt="ING Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/International_Airlines_Group.jpg" alt="International Airlines Group Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/KTM.jpg" alt="KTM Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Lamborghini.jpg" alt="Lamborghini Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Leonardo.jpg" alt="Leonardo Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Lufthansa.jpg" alt="Lufthansa Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/MTU_Aero_Engines.jpg" alt="MTU Aero Engines Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Nestle.jpg" alt="Nestle Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Noema.jpg" alt="Noema Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Novartis.jpg" alt="Novartis Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Philips.jpg" alt="Philips Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Phoenix_Group.jpg" alt="Phoenix Group Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Pilatus.jpg" alt="Pilatus Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Randstad.jpg" alt="Randstad Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Renault.jpg" alt="Renault Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Roche.jpg" alt="Roche Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Saint_Gobain.jpg" alt="Saint Gobain Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Sanofi.jpg" alt="Sanofi Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Siemens.jpg" alt="Siemens Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Skoda.jpg" alt="Skoda Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Stellantis.jpg" alt="Stellantis Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Sudi.jpg" alt="Sudi Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Total.jpg" alt="Total Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Unilever.jpg" alt="Unilever Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Vitol.jpg" alt="Vitol Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Vodafone.jpg" alt="Vodafone Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Volkswagen.jpg" alt="Volkswagen Logo">
                    </div>
                    <div class="students-work-logo swiper-slide">
                        <img src="/assets/lp/images/Volvo.jpg" alt="Volvo Logo">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="offer-letters-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="offer-letters-title" data-aos="fade-up" data-aos-delay="100">
                Our Students Offer Letters
            </h2>

            <!-- Swiper Slider -->
            <div class="swiper offer-letters-slider" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/BachelorsinChemicalEngineering-UniversityofGroningen-Netherlands-1.png"
                                alt="Bachelors in Chemical Engineering - University of Groningen, Netherlands">
                            <p class="title">Bachelors in Chemical Engineering - University of Groningen, Netherlands
                            </p>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinChemicalandBioprocessEngineering-HamburgUniversityofTechnology-Germany-1.png"
                                alt="Masters in Chemical and Bioprocess Engineering - Hamburg University of Technology, Germany">
                            <p class="title">Masters in Chemical and Bioprocess Engineering - Hamburg University of
                                Technology, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/Mastersincybersecurity-FreeUniversityofBrussels(ULB)-Belgium-1.png"
                                alt="Masters in cyber security - Free University of Brussels( ULB ), Belgium">
                            <p class="title">Masters in cyber security - Free University of Brussels( ULB ), Belgium</p>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterAstroandParticlePhysics-UniversityofTubingen-Germany-1.png"
                                alt="Master Astro and Particle Physics - University of Tubingen, Germany">
                            <p class="title">Master Astro and Particle Physics - University of Tubingen, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 5 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterElectricalEngineering-TUDelft-Netherlands-1.png"
                                alt="Master Electrical Engineering - TU Delft, Netherlands">
                            <p class="title">Master Electrical Engineering - TU Delft, Netherlands</p>
                        </div>
                    </div>

                    <!-- Slide 6 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterinMolecularMicrobiology-UniversityofNamur-Belgium-1.png"
                                alt="Master in Molecular Microbiology - University of Namur, Belgium">
                            <p class="title">Master in Molecular Microbiology - University of Namur, Belgium</p>
                        </div>
                    </div>

                    <!-- Slide 7 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterofGeography-VrijeUniversityofBrussels-Belgium-1.png"
                                alt="Master of Geography - Vrije University of Brussels, Belgium">
                            <p class="title">Master of Geography - Vrije University of Brussels, Belgium</p>
                        </div>
                    </div>

                    <!-- Slide 8 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterofScienceDataScience-FriedrichAlexanderUniversityErlangen-Nuremberg-Germany-1.png"
                                alt="Master of Science Data Science - Friedrich Alexander University Erlangen-Nuremberg, Germany">
                            <p class="title">Master of Science Data Science - Friedrich Alexander University
                                Erlangen-Nuremberg, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 9 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterofScienceinComputerScience-UniversityofFreiburg-Germany-1.png"
                                alt="Master of Science in Computer Science - University of Freiburg, Germany">
                            <p class="title">Master of Science in Computer Science - University of Freiburg, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 10 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterofScienceinNanoelectricSystems-DresdenUniversityofTechnology-Germany-1.png"
                                alt="Master of Science in Nanoelectric Systems - Dresden University of Technology, Germany">
                            <p class="title">Master of Science in Nanoelectric Systems - Dresden University of
                                Technology, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 11 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterofStatisticsandDataScience-Uhasselt-Belgium-1.png"
                                alt="Master of Statistics and Data Science - Uhasselt, Belgium">
                            <p class="title">Master of Statistics and Data Science - Uhasselt, Belgium</p>
                        </div>
                    </div>

                    <!-- Slide 12 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MasterofStatisticsandDataScience-HasseltUniversity-Belgium-1.png"
                                alt="Master of Statistics and Data Science - Hasselt University, Belgium">
                            <p class="title">Master of Statistics and Data Science - Hasselt University, Belgium</p>
                        </div>
                    </div>

                    <!-- Slide 13 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersdegreeinICTforInternetandMultimedia-UniversityofPadova-Italy-1.png"
                                alt="Master's degree in ICT for Internet and Multimedia - University of Padova, Italy">
                            <p class="title">Master's degree in ICT for Internet and Multimedia - University of Padova,
                                Italy</p>
                        </div>
                    </div>

                    <!-- Slide 14 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersprogrammeinElectronicsEngineering-SapienzaUniversityofRome-Italy-1.png"
                                alt="Master's programme in Electronics Engineering - Sapienza University of Rome, Italy">
                            <p class="title">Master's programme in Electronics Engineering - Sapienza University of
                                Rome, Italy</p>
                        </div>
                    </div>

                    <!-- Slide 15 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersProgramDataScienceandArtificialIntelligence-SaarlandUniversity-Germany-1.png"
                                alt="Master's Program Data Science and Artificial Intelligence - Saarland University, Germany">
                            <p class="title">Master’s Program Data Science and Artificial Intelligence - Saarland
                                University, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 16 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersprogrammeinBiomedicalEngineering-UniversityofOulu-Finland-1.png"
                                alt="Master's programme in Biomedical Engineering - University of Oulu, Finland">
                            <p class="title">Master’s programme in Biomedical Engineering - University of Oulu, Finland
                            </p>
                        </div>
                    </div>

                    <!-- Slide 17 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinBusinessandthePublicSectorprogramme-UniversityofLeiden-Netherlands-1.png"
                                alt="Masters in Business and the Public Sector programme - University of Leiden, Netherlands">
                            <p class="title">Masters in Business and the Public Sector programme - University of Leiden,
                                Netherlands</p>
                        </div>
                    </div>

                    <!-- Slide 18 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinInformationandCommunication-UniversityofTurku-Finland-1.png"
                                alt="Masters in Information and Communication - University of Turku, Finland">
                            <p class="title">Masters in Information and Communication - University of Turku, Finland</p>
                        </div>
                    </div>

                    <!-- Slide 19 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinAerospace-TechnicalUniversityofMunich-Germany-1.png"
                                alt="Masters in Aerospace - Technical University of Munich, Germany">
                            <p class="title">Masters in Aerospace - Technical University of Munich, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 20 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinBusinessAnalytics-NEOMABusinessSchool-France-1.png"
                                alt="Masters in Business Analytics - NEOMA Business School, France">
                            <p class="title">Masters in Business Analytics - NEOMA Business School, France</p>
                        </div>
                    </div>

                    <!-- Slide 21 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinChemicalBiotechnology-TechnicalUniversityofMunich-Germany-1.png"
                                alt="Masters in Chemical Biotechnology - Technical University of Munich, Germany">
                            <p class="title">Masters in Chemical Biotechnology - Technical University of Munich, Germany
                            </p>
                        </div>
                    </div>

                    <!-- Slide 22 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinIndustrialEngineering&Management-Linkopinguniversity-Sweden-1.png"
                                alt="Masters in Industrial Engineering & Management - Linkoping University, Sweden">
                            <p class="title">Masters in Industrial Engineering & Management - Linkoping University,
                                Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 23 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinIndustrialManagemnet&Innovation-uppsalaUniversity-Sweden-1.png"
                                alt="Masters in Industrial Managemnet & Innovation - Uppsala University, Sweden">
                            <p class="title">Masters in Industrial Managemnet & Innovation - Uppsala University, Sweden
                            </p>
                        </div>
                    </div>

                    <!-- Slide 24 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinMobilityEngineering-ChalmersUniversityofTechnology-Sweden-1.png"
                                alt="Masters in Mobility Engineering - Chalmers University of Technology, Sweden">
                            <p class="title">Masters in Mobility Engineering - Chalmers University of Technology, Sweden
                            </p>
                        </div>
                    </div>

                    <!-- Slide 25 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinVehicleEngineering-KTHRoyalInstituteofTechnology-Sweden-1.png"
                                alt="Masters in Vehicle Engineering - KTH Royal Institute of Technology, Sweden">
                            <p class="title">Masters in Vehicle Engineering - KTH Royal Institute of Technology, Sweden
                            </p>
                        </div>
                    </div>

                    <!-- Slide 26 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinAIEngineeringofAutonomousSystems-IngolstadtTechnicalUniversity-Germany-1.png"
                                alt="Masters in AI Engineering of Autonomous Systems - Ingolstadt Technical University, Germany">
                            <p class="title">Masters in AI Engineering of Autonomous Systems - Ingolstadt Technical
                                University, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 27 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/Mastersinappliedmechanics-ChalmersUniversityofTechnology-Sweden-1.png"
                                alt="Masters in applied mechanics - Chalmers University of Technology, Sweden">
                            <p class="title">Masters in applied mechanics - Chalmers University of Technology, Sweden
                            </p>
                        </div>
                    </div>

                    <!-- Slide 28 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/Mastersinappliedmechanics-ChalmersUniversityofTechnology-Sweden-2.png"
                                alt="Masters in applied mechanics - Chalmers University of Technology, Sweden">
                            <p class="title">Masters in applied mechanics - Chalmers University of Technology, Sweden
                            </p>
                        </div>
                    </div>

                    <!-- Slide 29 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinArtificialIntelligence-UniversityofWurzburg-Germany-1.png"
                                alt="Masters in Artificial Intelligence - University of Wurzburg, Germany">
                            <p class="title">Masters in Artificial Intelligence - University of Wurzburg, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 30 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinAutomationandRoboticsTechnicalUniversityDortmund-Germany-1.png"
                                alt="Masters in Automation and Robotics Technical University Dortmund, Germany">
                            <p class="title">Masters in Automation and Robotics Technical University Dortmund, Germany
                            </p>
                        </div>
                    </div>

                    <!-- Slide 31 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinAutomotiveSystems-HANUniversityofAppliedSciences-Netherlands-1.png"
                                alt="Masters in Automotive Systems - HAN University of Applied Sciences, Netherlands">
                            <p class="title">Masters in Automotive Systems - HAN University of Applied Sciences,
                                Netherlands</p>
                        </div>
                    </div>

                    <!-- Slide 32 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinBiomedicalEngineering-HeidelbergUniversity-Germany-1.png"
                                alt="Masters in Biomedical Engineering - Heidelberg University, Germany">
                            <p class="title">Masters in Biomedical Engineering - Heidelberg University, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 33 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinComputationalMechanicsofMaterialsandStructures-UniversityofStuttgart-Germany-1.png"
                                alt="Masters in Computational Mechanics of Materials and Structures - University of Stuttgart, Germany">
                            <p class="title">Masters in Computational Mechanics of Materials and Structures - University
                                of Stuttgart, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 34 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinComputerScience-UniversityofStuttgart-Germany-1.png"
                                alt="Masters in Computer Science - University of Stuttgart, Germany">
                            <p class="title">Masters in Computer Science - University of Stuttgart, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 35 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinComputerUniversityofTwente-Netherlands-1.png"
                                alt="Masters in Computer University of Twente, Netherlands">
                            <p class="title">Masters in Computer University of Twente, Netherlands</p>
                        </div>
                    </div>

                    <!-- Slide 36 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinCyberSecurity-LinkopingUniversity-Sweden-1.png"
                                alt="Masters in Cyber Security - Linkoping University, Sweden">
                            <p class="title">Masters in Cyber Security - Linkoping University, Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 37 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinCyberSecurity-LinkopingUniversity-sweden-2.png"
                                alt="Masters in Cyber Security - Linkoping University, sweden">
                            <p class="title">Masters in Cyber Security - Linkoping University, sweden</p>
                        </div>
                    </div>

                    <!-- Slide 38 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinDataScience-UppsalaUniversity-sweden-1.png"
                                alt="Masters in Data Science - Uppsala University, sweden">
                            <p class="title">Masters in Data Science - Uppsala University, sweden</p>
                        </div>
                    </div>

                    <!-- Slide 39 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinelectricPowerEngineering-KTHRoyalInstituteofTechnology-Sweden-1.png"
                                alt="Masters in electric Power Engineering - KTH Royal Institute of Technology, Sweden">
                            <p class="title">Masters in electric Power Engineering - KTH Royal Institute of Technology,
                                Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 40 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinElectricPowerEngineering-ChalmersUniversityofTechnology-Sweden-1.png"
                                alt="Masters in Electric Power Engineering - Chalmers University of Technology, Sweden">
                            <p class="title">Masters in Electric Power Engineering - Chalmers University of Technology,
                                Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 41 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinElectronicsEngineering-LinkopingUniversity-Sweden-1.png"
                                alt="Masters in Electronics Engineering - Linkoping University, Sweden">
                            <p class="title">Masters in Electronics Engineering - Linkoping University, Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 42 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinHydrogen&Electricsystems-AaltoUniversity-Finland-1.png"
                                alt="Masters in Hydrogen & Electric systems - Aalto University, Finland">
                            <p class="title">Masters in Hydrogen & Electric systems - Aalto University, Finland</p>
                        </div>
                    </div>

                    <!-- Slide 43 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinInternationalBusinessManagement-UCLLUniversityofAppliedSciences-Germany-1.png"
                                alt="Masters in International Business Management - UCLL University of Applied Sciences, Germany">
                            <p class="title">Masters in International Business Management - UCLL University of Applied
                                Sciences, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 44 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinManagement&EconomicsInnovation-ChalmersUniversityofTechnology-Sweden-1.png"
                                alt="Masters in Management & Economics Innovation - Chalmers University of Technology, Sweden">
                            <p class="title">Masters in Management & Economics Innovation - Chalmers University of
                                Technology, Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 45 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinManagementandBusiness-TampereUniversity-Finland-1.png"
                                alt="Masters in Management and Business - Tampere University, Finland">
                            <p class="title">Masters in Management and Business - Tampere University, Finland</p>
                        </div>
                    </div>

                    <!-- Slide 46 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinMaterialsEngineeringRWTHAachenUniversity-Germany-1.png"
                                alt="Masters in Materials Engineering - RWTH Aachen University, Germany">
                            <p class="title">Masters in Materials Engineering - RWTH Aachen University, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 47 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinResearchFocus-UCLouvain-Belgium-1.png"
                                alt="Masters in Research Focus - UC Louvain, Belgium">
                            <p class="title">Masters in Research Focus - UC Louvain, Belgium</p>
                        </div>
                    </div>

                    <!-- Slide 48 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinSustainabilityEngineering&Management-LinkopingUniversity-Sweden-1.png"
                                alt="Masters in Sustainability Engineering & Management - Linkoping University, Sweden">
                            <p class="title">Masters in Sustainability Engineering & Management - Linkoping University,
                                Sweden</p>
                        </div>
                    </div>

                    <!-- Slide 49 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersinsystemManufacturing-UniversityMagdeburg-Germany-1.png"
                                alt="Masters in system Manufacturing - University Magdeburg, Germany">
                            <p class="title">Masters in system Manufacturing - University Magdeburg, Germany</p>
                        </div>
                    </div>

                    <!-- Slide 50 -->
                    <div class="swiper-slide">
                        <div class="image-wrapper-swiper">
                            <img src="/assets/lp/images/offerletters/MastersIndustrialmanagement&innovation-UppsalaUniversity-sweden-1.png"
                                alt="Masters Industrial management & innovation - Uppsala University, sweden">
                            <p class="title">Masters Industrial management & innovation - Uppsala University, sweden</p>
                        </div>
                    </div>



                </div>

                <!-- Navigation Arrows -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

            </div>


        </div>
        </div>
    </section>


    <section class="students-love-esc-section">
        <div class="container">
            <div class="bg-box">
                <!-- Section Title -->
                <div class="students-love-esc-header">
                    <h2>Our Students Love ESC</h2>
                    <p>And we think you will too!</p>
                </div>

                <!-- Reviews Grid -->
                <div class="students-love-esc-grid">
                    <!-- Review 1 -->
                    <div class="review-card">
                        <p>
                            My experience with ESC in Bangalore has been truly wonderful. From counselling to choosing
                            the right university and course, to completing the visa process on time, the team was always
                            there for me. They patiently addressed every query, no matter how small, and guided me with
                            utmost care. Thanks to ESC, I was able to pursue my dream of studying abroad, and I'm
                            grateful for their support. I highly recommend ESC to my family and friends for their
                            excellent study abroad services. Wishing ESC all the best for future success, and thank you
                            once again!
                        </p>
                        <h3>Hungary Student</h3>
                        <p>International Business School</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-1.svg" alt="Author Image">
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div class="review-card">
                        <p>
                            I'm incredibly grateful to Europe Study Centre (ESC) for their invaluable support in my
                            admission to the University of Potsdam. From selecting the right program to preparing my
                            application and documents, the ESC team was with me every step of the way. Their expertise
                            made the admission and visa process smooth and stress-FREE. Thanks to their personalized
                            approach, I was well-prepared and confident throughout the journey. I highly recommend ESC
                            to anyone pursuing higher education in Europe!
                        </p>
                        <h3>German Student</h3>
                        <p>University of Potsdam</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-2.svg" alt="Author Image">
                        </div>
                    </div>
                    <!-- Review 3 -->
                    <div class="review-card">
                        <p>
                            Thanks to Europe Study Centre (ESC), my transition from India to Portugal for a Master's in
                            Biotechnology was seamless. ESC guided me through the entire process, from university
                            selection to pre-departure preparations. At Instituto Politécnico de Coimbra, I gained
                            valuable research experience and later secured a Marie Skłodowska-Curie Horizon 2020
                            scholarship for my PhD. ESC's support helped turn my dreams into reality. Highly recommend
                            their services to anyone aspiring to study abroad!
                        </p>
                        <h3>Portugal Student</h3>
                        <p>Instituto Politécnico de Coimbra</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-3.svg" alt="Author Image">
                        </div>
                    </div>

                    <!-- Review 4 -->
                    <div class="review-card">
                        <p>
                            Greetings, I'm from Nagercoil, and through the Europe Study Centre, I moved to the Czech
                            Republic to pursue my master's degree. I completed my Master's in Applied Mechanics at the
                            Technical University of Ostrava, one of the largest government universities in Europe. The
                            ESC team's support and guidance made the challenging visa and admissions process smooth,
                            helping me achieve my dream. Today, I work for Sportisimo s.r.o., a Czech company. A huge
                            thank you to Team ESC for making it all possible!
                        </p>
                        <h3>Czech Student</h3>
                        <p>Technical University of Ostrava</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-4.svg" alt="Author Image">
                        </div>
                    </div>

                    <!-- Purple Center Call-to-Action Column -->
                    <div class="review-card cta-card">
                        <a class="cta-button white-button">Book Your Webinar Seat</a>
                        <p>Exclusive webinar on top universities and seamless admission processes. <br><strong>Secure
                                your spot
                                today.</strong>
                        </p>
                    </div>

                    <!-- Review 5 -->
                    <div class="review-card">
                        <p>
                            Hello, I'm currently pursuing my master's at the University of Stuttgart, and I couldn't
                            have done it without Europe Study Centre's incredible support. They made the entire process
                            smooth and stress-FREE. Their professionalism and dedication to helping students achieve
                            their dreams are truly commendable. I highly recommend their services to anyone planning to
                            study abroad. Thank you, ESC, for making my dream a reality!
                        </p>
                        <h3>German Student</h3>
                        <p>University of Stuttgart</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-5.svg" alt="Author Image">
                        </div>
                    </div>




                    <!-- Review 6 -->
                    <div class="review-card">
                        <p>
                            Hi, I'm from Coimbatore. I have moved for my Master's degree to France by the Europe Study
                            Centre. I have chosen a Luxury Marketing program at the last minute in Montpellier Business
                            School. The team in ESC, helped me to get through all the difficult times in the Visa
                            process and got the opportunity to Study my dream course. Now, I got my dream job as an
                            Internship. Thanks to ESC.
                        </p>
                        <h3>France Student</h3>
                        <p>Montpellier Business School</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-6.svg" alt="Author Image">
                        </div>
                    </div>

                    <!-- Review 7 -->
                    <div class="review-card">
                        <p>
                            I'm pursuing my Master's at the Technical University of Munich, Germany, thanks to the
                            Europe Study Centre (ESC). I always dreamed of studying abroad but was unsure due to costs.
                            ESC made me confident and guided me through every step, from applications to visas. They
                            recommended German public universities, helped with my CV, and even encouraged me to learn
                            German. Today, I'm living my dream in Germany, all thanks to ESC's support. If you set your
                            mind to it, you can accomplish anything—with their help!
                        </p>
                        <h3>German Student</h3>
                        <p>Technical University of Munich</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-7.svg" alt="Author Image">
                        </div>
                    </div>

                    <!-- Review 8 -->
                    <div class="review-card">
                        <p>
                            I'm pursuing a Master's in Electromobility at FAU Erlangen-Nuremberg University, Germany.
                            The process of studying abroad felt overwhelming, but the Europe Study Centre (ESC) made it
                            seamless from start to finish. They guided me in choosing the right country and university,
                            reviewed my application meticulously, and provided invaluable support. Thanks to ESC, I
                            received offers from top universities and chose FAU for its excellent programs and
                            facilities. I'm truly grateful to ESC for helping turn my dreams into reality!
                        </p>
                        <h3>German Student</h3>
                        <p>Erlangen - Nuremberg University</p>
                        <div class="star-rating">
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                            <span>&#9733;</span>
                        </div>
                        <div class="author-image">
                            <img src="/assets/lp/images/author-8.svg" alt="Author Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="faq-title" data-aos="fade-up" data-aos-delay="100">Frequently Asked Questions</h2>
            <p>Get answers: Your questions, our solutions</p>
            <!-- Accordion -->
            <div class="faq-accordion">
                <!-- Accordion Item 1 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What are the language requirements for studying in Europe?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Medium of Instruction is 100% English. Students are not required to learn the local language
                            to get the degree in most of the Top universities in Europe</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How much will it cost to study in Europe, including tuition fees and living
                            expenses?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Many universities offer FREE education for the students or the Tuition fee starts from 3
                            lakhs per year onwards. In general to complete a 2 years Masters program the expenses are
                            approximately 10-12 Lakhs</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Are there any scholarships or financial aid available for international students?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>There are many scholarship options for students. At Europe Study Centre, we apply for all
                            possible scholarships based on the student's profile.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can I work part-time while studying in Europe to support myself financially?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, European countries have provisions that allow international students to work part-time
                            during their studies.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What are the visa requirements and application process for studying in Europe?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Each country may have specific criteria and documents needed for the visa application. Before
                            applying for a student visa, you typically need to receive an acceptance letter or
                            enrollment confirmation from a recognized university or educational institution in the
                            country you plan to study. Then proof of financial means to support the studies, including
                            bank statements, scholarships, or sponsorship letters need to be submitted with the specific
                            amount of funds required depending on the country along with the health insurance.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Are there English-taught programs available in European universities?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, there are numerous English-taught programs available in European universities.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How do I choose the right university and program that suits my academic and career
                            goals?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Choosing the right university and program that aligns with your academic and career goals
                            requires careful consideration and research. Identify your interests and goals, research
                            universities and programs, check the program requirements and structure, look into faculty
                            and research opportunities, consider location and campus life, connect with current
                            students, financial considerations and then choose the programs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What are the living conditions and safety measures for international students in European
                            countries?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>European countries generally have well-developed infrastructure, high living standards, and
                            robust safety measures in place. European countries are known for their cultural diversity
                            and generally offer welcoming environments for international students. European countries
                            are generally considered safe for international students. Universities and cities prioritize
                            the safety of their residents, including students.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can I stay and work in Europe after completing my studies?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, it is possible to stay and work in Europe after completing your studies. European
                            countries offer post-study work visas or permits that allow international students to remain
                            in the country and work after completing their studies. These visas typically have a
                            specific duration during which you can seek employment related to your field of study. The
                            availability and duration of post-study work visas vary by country to country. It's
                            advisable to check the immigration regulations of the country where you plan to study.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Why should I choose Europe for study abroad?</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>European countries are the center of world-class universities and a hub of top fortune
                            companies to work along with a great lifestyle. Top-ranked universities offer a wide range
                            of accredited courses in 100% English language, which proved it's quality and standards
                            education. The education structure of European countries are students friendly like it's an
                            easy student visa process, work while studying and in many universities, you can apply
                            without IELTS. It is worth studying in Europe due to great job opportunities with
                            international exposure and easy settlement options.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-webinar-section">
        <div class="contact-webinar-container">
            
            <!-- Contact Information -->
            <div class="contact-info" data-aos-delay="100">
                <h2>Contact Information </h2>
                <ul>
                    <li>
                        <i class="fas fa-phone"><img src="/assets/lp/images/bxs_phone-call.svg"></i>
                        <div class="call-block">
                            <a href="tel:+919884847440">+91 9884847440</a>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-envelope"><img src="/assets/lp/images/ic_sharp-email.svg"></i> <a
                            href="mailto:cbe@europestudycentre.com">cbe@europestudycentre.com</a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"><img src="/assets/lp/images/carbon_location-filled.svg"></i>
                        <a href="https://maps.app.goo.gl/EzWCFPmiR1D2ZeUN9" target="_blank">
                            No.6, Pranesh Enclave, 3rd Floor,
                            Puliyakulam Road, Lakshmi Mills,
                            Near Vasan Eye Care,
                            Coimbatore - 641037
                        </a>
                    </li>
                </ul>
            </div>
            

            <!-- Webinar Registration Form -->
            <div class="webinar-form" data-aos-delay="200">
                <form id="contactForm1"  method="post" action="<?=site_url('webinar_landing')?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <div class="column">
                            <label for="first-name">First Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your first name" required>
                        </div>
                        <div class="column">
                            <label for="phone-number">Phone Number</label>
                            <input type="tel" id="phone-number" name="phone_number" id="phone_number" placeholder="Enter your phone number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="column">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="column">
                            <label for="city">City</label>
                            <input type="text" id="city" name="place" placeholder="Enter your city" required>
                        </div>
                    </div>

                    <div class="form-group column-group">
                        <div class="column">
                            <label>Select the Webinar</label>
                        </div>
                        <div class="column">
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="webinar" value="Wednesday" required>
                                    Wednesday (Every Wednesday @7.30 pm IST)
                                </label>
                                <label>
                                    <input type="radio" name="webinar" value="Sunday">
                                    Sunday (Every Sunday @7.30 pm IST)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="right-button">
                        <input type="hidden" name="location" value="coimbatore">
                        <button type="submit" name="submit" class="submit-button cta-button">Register for the Webinar</button>
                    </div>
                </form>
            </div>
        </div>
    </section>


    <section class="study-countries-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="study-countries-title">
                Study in Top European Countries
            </h2>

            <!-- Flags Container -->
            <div class="swiper flag-swiper">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Austria.jpg" alt="Austria">
                        <p>Austria</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Belgium.jpg" alt="Belgium">
                        <p>Belgium</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Czech-Republic.jpg" alt="Czech Republic">
                        <p>Czech Republic</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Denmark.jpg" alt="Denmark">
                        <p>Denmark</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Estonia.jpg" alt="Estonia">
                        <p>Estonia</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Finland.jpg" alt="Finland">
                        <p>Finland</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/France.jpg" alt="France">
                        <p>France</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Germany.jpg" alt="Germany">
                        <p>Germany</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Hungary.jpg" alt="Hungary">
                        <p>Hungary</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Italy.jpg" alt="Italy">
                        <p>Italy</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Latvia.jpg" alt="Latvia">
                        <p>Latvia</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Lithuania.jpg" alt="Lithuania">
                        <p>Lithuania</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Luxembourg.jpg" alt="Luxembourg">
                        <p>Luxembourg</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Netherlands.jpg" alt="Netherlands">
                        <p>Netherlands</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Norway.jpg" alt="Norway">
                        <p>Norway</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Poland.jpg" alt="Poland">
                        <p>Poland</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Slovakia.jpg" alt="Slovakia">
                        <p>Slovakia</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Slovenia.jpg" alt="Slovenia">
                        <p>Slovenia</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Spain.jpg" alt="Spain">
                        <p>Spain</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Sweden.jpg" alt="Sweden">
                        <p>Sweden</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="/assets/lp/images/Switzerland.jpg" alt="Switzerland">
                        <p>Switzerland</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="branches-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="branches-title">Our Branches</h2>

            <!-- Branches Container -->
            <div class="branches-container">
                <!-- Branch 1 -->
                <div class="branch">
                    <h3>Chennai</h3>
                    <p>
                        No 20, APEX Chambers - 5th Floor,<br>
                        Thyagaraya Road, Opp. Holy Angels School & Near old Nagesh theatre,<br>
                        T Nagar, Chennai - 600017
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg"></i> <a
                                href="https://wa.me/9884457722" target="_blank">+91-988 445 7722</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg"></i> <a
                                href="tel:04445513999">044-4551 3999</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg"></i> <a
                                href="mailto:tn@europestudycentre.com">tn@europestudycentre.com</a>
                        </li>
                    </ul>
                </div>

                <!-- Branch 2 -->
                <div class="branch">
                    <h3>Coimbatore</h3>
                    <p>
                        No.6, Pranesh Enclave, 3rd Floor,<br>
                        Puliyakulam Road, Lakshmi Mills,<br>
                        Near Vasan Eye Care,<br>
                        Coimbatore - 641037
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg"></i> <a
                                href="https://wa.me/9884847440" target="_blank">+91-988 484 7440</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg"></i> <a
                                href="tel:04224394999">0422-4394 999</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg"></i> <a
                                href="mailto:cbe@europestudycentre.com">cbe@europestudycentre.com</a>
                        </li>
                    </ul>
                </div>

                <!-- Branch 3 -->
                <div class="branch">
                    <h3>Trichy</h3>
                    <p>
                        B 24/1, Colony Main Road,<br>
                        Ram Arcade, 3rd Floor,<br>
                        11th Cross Thillai Nagar,<br>
                        Trichy - 620018
                    </p>
                    <ul>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg"></i> <a
                                href="https://wa.me/9940622231" target="_blank">+91-994 062 2231</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg"></i><a
                                href="tel:04312742737">0431-2742 737</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg"></i><a
                                href="mailto:trichy@europestudycentre.com">
                                trichy@europestudycentre.com</a></li>
                    </ul>
                </div>

                <!-- Branch 4 -->
                <div class="branch">
                    <h3>Bangalore</h3>
                    <p>
                        Unit No.907 & 908, 9th Floor,<br>
                        Prestige Meridian-I,<br>
                        M G Road,<br>
                        Bangalore - 560 001
                    </p>
                    <ul>
                        <li>
                        <li><i class="fas fa-whatsapp"><img src="/assets/lp/images/fa-whatsapp.svg"></i> <a
                                href="https://wa.me/9964390700" target="_blank">+91-996 439 0700</a></li>
                        <li><i class="fas fa-phone"><img src="/assets/lp/images/fa-phone.svg"></i> <a
                                href="tel:08041679099">080-4167 9099</a></li>
                        <li><i class="fas fa-envelope"><img src="/assets/lp/images/fa-envelope.svg"></i><a
                                href="mailto:blr@europestudycentre.com"> blr@europestudycentre.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>© 2025 Europe Study Centre - All rights reserved</p>
                <div class="social-icons">
                    <a href="https://wa.me/919884847440" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i
                            class="fab fa-whatsapp"><img src="/assets/lp/images/Whatsapp.svg" alt="WhatsApp"></i></a>
                    <a href="https://www.instagram.com/europe__study__centre/?hl=en" target="_blank"><i
                            class="fab fa-instagram"><img src="/assets/lp/images/Insta.svg"></i></a>
                    <a href="https://www.facebook.com/EuropeStudyCentre/" target="_blank"><i
                            class="fab fa-facebook"><img src="/assets/lp/images/Facebook.svg"></i></a>
                    <a href="https://www.youtube.com/@europestudycentre" target="_blank"><i class="fab fa-youtube"><img
                                src="/assets/lp/images/Youtube.svg"></i></a>
                </div>
            </div>
        </div>
    </footer>


    <script>
    $("#phone_number").on("input", function() {
                this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
            });
        //     $(document).ready(function() {
        //     $("#phone_number").on("input", function() {
        //         var phone = $(this).val();
        //         if (phone.length > 10) {
        //             alert("Only 10-digit numbers are allowed!");
        //             $(this).val(phone.substring(0, 10)); // Trim to 10 digits
        //         }
        //     });
        // });
        $(document).ready(function () {
            // Accordion functionality
            $('.accordion-header').click(function () {
                $(this).next('.accordion-content').slideToggle();
                $(this).parent().siblings().find('.accordion-content').slideUp();
            });

            // Initialize AOS
            AOS.init();

            const swiper = new Swiper('.offer-letters-slider', {
                loop: true,
                centeredSlides: true,
                spaceBetween: 20, // Adjust space between slides
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                autoplay: {
                    delay: 7000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    // Adjust the number of slides per view based on screen width
                    0: {
                        slidesPerView: 1,
                    },
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 2,
                    },
                },
            });

            $('.faq-question').on('click', function () {
                const parent = $(this).parent('.faq-item');
                const answer = parent.find('.faq-answer');

                if (parent.hasClass('active')) {
                    // Collapse the currently active item
                    answer.slideUp(300);
                    parent.removeClass('active');
                } else {
                    // Expand the clicked item
                    answer.slideDown(300);
                    parent.addClass('active');

                    // Collapse all other items
                    $('.faq-item').not(parent).each(function () {
                        $(this).find('.faq-answer').slideUp(300);
                        $(this).removeClass('active');
                    });
                }
            });

            var uniqueSwiper = new Swiper('.flag-swiper', {
                slidesPerView: 5,
                centeredSlides: true,
                spaceBetween: 10, // Adjust space between slides
                loop: true,
                pagination: false,
                navigation: false,
                autoplay: {
                    delay: 1000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 3,
                    },
                    768: {
                        slidesPerView: 3,
                    },
                    1024: {
                        slidesPerView: 5,
                    },
                },
            });

            var companyswiper = new Swiper('.students-work-swiper', {
                slidesPerView: 5,
                centeredSlides: true,
                spaceBetween: 10, // Adjust space between slides
                loop: true,
                pagination: false,
                navigation: false,
                autoplay: {
                    delay: 1000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 3,
                    },
                    768: {
                        slidesPerView: 3,
                    },
                    1024: {
                        slidesPerView: 5,
                    },
                },
            });

        });
    </script>

<!-- Floating contact buttons: Call (left) / WhatsApp (right) - Coimbatore -->
<div class="float-actions" aria-label="Quick contact">
    <a class="float-btn float-call" href="tel:+919884847440" aria-label="Call our Coimbatore office">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/></svg>
        <span class="float-tip">Call Us</span>
    </a>
    <a class="float-btn float-wa" href="https://wa.me/919884847440" target="_blank" rel="noopener" aria-label="Chat with our Coimbatore office on WhatsApp">
        <svg viewBox="0 0 24 24" width="29" height="29" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.347-.347.52-.52.174-.174.232-.298.347-.497.115-.199.058-.372-.024-.52-.082-.148-.67-1.612-.916-2.207-.245-.595-.49-.51-.67-.51-.174 0-.372-.024-.57-.024-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
        <span class="float-tip">WhatsApp</span>
    </a>
</div>

<script>
/* Webinar reel loader.
   preload="none" means setting .src costs nothing; the download only starts
   when play() is called, which we defer until the video is near the viewport.
   Net effect: 0 bytes of video on page load instead of 104.6 MB. */
(function () {
    var v = document.querySelector('.js-webinar-video');
    if (!v) { return; }

    /* Resolve which file we want, but do NOT assign it yet. Assigning .src
       runs the media load algorithm immediately and overrides preload="none",
       which would pull the whole file on page load - the exact bug we are
       fixing. The assignment happens in start(), on approach. */
    var wanted = window.matchMedia('(min-width: 768px)').matches
        ? v.getAttribute('data-src-desktop')
        : v.getAttribute('data-src-mobile');

    var started = false;
    var ticking = false;

    function start() {
        if (started) { return; }
        started = true;
        detach();
        if (wanted && v.currentSrc.indexOf(wanted) === -1) {
            v.src = wanted;
        }
        var p = v.play();
        if (p && p.catch) {
            /* Autoplay refused (e.g. data saver). Poster + controls remain. */
            p.catch(function () {});
        }
    }

    /* Within 200px of the viewport? */
    function near() {
        var r = v.getBoundingClientRect();
        var h = window.innerHeight || document.documentElement.clientHeight;
        return r.top < h + 200 && r.bottom > -200;
    }

    function check() {
        ticking = false;
        if (near()) { start(); }
    }

    /* setTimeout rather than requestAnimationFrame: this fires once and then
       detaches, so smoothness is irrelevant, and rAF is suppressed when the
       tab is not painting (background tab, some embedded webviews) - which
       would leave the video permanently unloaded. */
    function onScroll() {
        if (ticking) { return; }
        ticking = true;
        setTimeout(check, 100);
    }

    function detach() {
        window.removeEventListener('scroll', onScroll);
        window.removeEventListener('resize', onScroll);
        window.removeEventListener('orientationchange', onScroll);
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    window.addEventListener('orientationchange', onScroll);

    /* IntersectionObserver as well, where available: it catches the element
       arriving in view without a scroll (layout shift, anchor jump, in-page
       link). Both paths funnel into the same idempotent start(). */
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            for (var i = 0; i < entries.length; i++) {
                if (entries[i].isIntersecting) { io.disconnect(); start(); return; }
            }
        }, { rootMargin: '200px 0px' });
        io.observe(v);
    }

    /* Covers the case where it is already in view on first paint. */
    check();
})();
</script>

<script>
/* Copy each submission to the leads spreadsheet + email alerts.
   Paste the Apps Script /exec URL below to switch this on. Until then it is
   inert - it never touches the existing form submission either way. */
(function () {
    var ENDPOINT = 'https://script.google.com/macros/s/AKfycbwK6gg8GYyZvBj4j0RFKUAeErrlKRoNn5OKY_QYFVCXMOf0qSUCBwl9aT5yI8oW7yWf7A/exec';
    if (!ENDPOINT) { return; }

    /* Work out the traffic source once, on arrival, and remember it for the
       session. The visitor may land on ?utm_source=youtube and only submit
       after navigating around, by which point the parameter is gone from the
       URL - so it has to be captured up front, not read at submit time. */
    var SRC_KEY = 'esc_lead_source';
    function detectSource() {
        try {
            /* Path first: the YouTube pages live at /webinar/yt/<city>. This is
               the most reliable signal - a query parameter can be dropped by an
               ad platform or lost when the visitor navigates, a path cannot. */
            if (/(^|\/)yt(\/|$)/i.test(location.pathname)) { return 'youtube'; }
            var qs = new URLSearchParams(location.search);
            var raw = (qs.get('utm_source') || qs.get('src') || '').toLowerCase();
            if (raw === 'youtube' || raw === 'yt') { return 'youtube'; }
            if (raw) { return raw; }
            if (/youtube\.com|youtu\.be/i.test(document.referrer || '')) {
                return 'youtube';
            }
        } catch (err) {}
        return '';
    }
    var source = '';
    try {
        source = sessionStorage.getItem(SRC_KEY) || '';
        var fresh = detectSource();
        /* A fresh youtube marker always wins over a stale stored value. */
        if (fresh && (!source || fresh === 'youtube')) {
            source = fresh;
            sessionStorage.setItem(SRC_KEY, source);
        }
    } catch (err) {
        source = detectSource();
    }

    document.addEventListener('submit', function (ev) {
        var form = ev.target;
        if (!form || form.tagName !== 'FORM') { return; }
        try {
            var params = new URLSearchParams();
            new FormData(form).forEach(function (v, k) {
                if (typeof v === 'string') { params.append(k, v); }
            });
            if (!params.get('location')) { params.append('location', 'coimbatore'); }
            params.append('landing_page', 'Coimbatore');
            params.append('page_url', location.href);
            params.append('referrer', document.referrer || '');
            if (source) { params.append('source', source); }

            var body = new Blob([params.toString()],
                { type: 'application/x-www-form-urlencoded;charset=UTF-8' });

            if (navigator.sendBeacon) {
                navigator.sendBeacon(ENDPOINT, body);
            } else {
                fetch(ENDPOINT, { method: 'POST', mode: 'no-cors',
                                  keepalive: true, body: params });
            }
        } catch (err) {
            /* Never block or break the real submission. */
        }
        /* No preventDefault: the form still posts to webinar_landing. */
    }, true);
})();
</script>
</body>

</html>