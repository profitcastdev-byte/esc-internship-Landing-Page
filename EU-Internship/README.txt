EUROPE STUDY CENTRE - STUDY IN EUROPE (MASTERS & BACHELORS) WEBINAR PAGE
======================================================================

CONTENTS
  index.html              the landing page (upload this)
  assets/css/style.css    styles (Plus Jakarta Sans, ESC navy #202d7c, EU yellow #ffc72c)
  assets/js/main.js       logo strips, registration popup, video player,
                          sticky bar, mobile menu, click events
  assets/images/          ESC logo, Europe map, student artwork, favicons,
                          universities/ (6 logos, Wikimedia Commons),
                          companies/ (20 logos from the city pages)
  assets/video/           3 student-story reels (H.264) + posters
  deploy/                 deploy script + nginx config for the preview

LAYOUT (replicates learn.orientspectra.com/europe-virtual-education-fair)
  credentials ticker > header > hero (city-page hero content: "Study in
  Germany / Europe UG & PG", FREE or 3 lakhs/yr, 4 key points, webinar card +
  "Reserve My Free Seat") > universities logo strip > why study in Europe
  (list + artwork + transparency card) > why attend the webinar 01-04 >
  student story videos > "Our students work in" logo strip > FAQ + closing
  card > contact > footer. Sticky "FREE Webinar / Book Now" bar after the hero.
  Content is taken from ESC's own city pages (Chennai/index.html).

THE WEBINAR + FORM (same as the city pages)
  Every Wednesday and Sunday at 7:30 PM IST.
  Every Reserve / Book / Claim button opens the registration popup - the only
  form on the page, styled like the city-page form. Fields: name, phone_number, email,
  place (city), webinar (Wednesday / Sunday), hidden location=chennai.
  It POSTs to https://www.europestudycentre.com/webinar_landing, exactly like
  the city pages, and the lead-capture script copies each submission to the
  ESC leads Apps Script (landing_page "Study in Europe - Masters & Bachelors").
  location=chennai routes leads to the Chennai sheet/office - change it in
  index.html if another office should receive them.
  TEST ONE REAL SUBMISSION before ads: the page is on a different domain from
  the handler, so confirm ESC's backend accepts it and redirects to thank-you.

TRACKING
  Paste GTM / Google Ads / Meta Pixel between ADS-TRACKING-START / END in
  <head> (not copied from the city pages, so the demo does not fire live
  conversions). dataLayer events: webinar_form_submit (webinar), form_open,
  video_play, call_click, whatsapp_click.

EDITING
  Company logos: COMPANIES list in assets/js/main.js.
  University logos: the first .logo-row in the #universities section.

CONTACT DETAILS ON THIS PAGE
  Call / WhatsApp : +91 98844 57722  (wa.me/919884457722)
  Email           : tn@europestudycentre.com

CLIENT PREVIEW (Profitcast KVM, HTTPS)
  https://esc.demo.profitcast.com
  Server root@187.127.149.216 (SSH key ~/.ssh/id_ed25519), folder
  /var/www/esc.demo.profitcast.com. Sends X-Robots-Tag: noindex, nofollow.
  Redeploy after changes (Git Bash, from this folder):
    bash deploy/deploy.sh
  Each upload first copies the live folder to <folder>.bak-<timestamp>.
