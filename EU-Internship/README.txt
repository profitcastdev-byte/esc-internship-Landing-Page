EUROPE STUDY CENTRE - FREE EU INTERNSHIP LANDING PAGE
======================================================================

CONTENTS
  index.html              the landing page (upload this)
  assets/css/style.css    styles (brand: euinternship.com - Plus Jakarta Sans,
                          ESC navy #202d7c, EU yellow #ffc72c)
  assets/js/main.js       internship cards, filters, Schengen flags,
                          student videos, call/WhatsApp click events
  assets/images/          logo, hero/about artwork, 11 internship photos (WebP),
                          all taken from euinternship.com and compressed
  assets/video/           4 student-story reels (H.264 720x900, ~23 MB total)
                          + a WebP poster for each. Nothing downloads until
                          the visitor presses play (preload="none").

LAYOUT (modelled on a lead-gen event page)
  credentials ticker > header (matches euinternship.com: logo, 4 links,
  call / WhatsApp circles, +91-98844 57722 pill; on mobile a menu button
  opens the links and the call row sits under the logo) > hero (headline + programme details card,
  over a full-bleed Schengen map banner) > host university logo strip >
  Upcoming FREE Internships (12 cards, as on euinternship.com) > "what you'll do" 01-04 > why ESC (with
  a WhatsApp advisor card) > student story videos > Schengen 29 countries >
  FAQ + closing card > contact > footer.
  There is NO form on this page itself. Each internship card has an
  "Enroll Now" button that opens that track's Google Form (same links as
  euinternship.com) in a new tab, and the 5 dated cards also have a
  "For More Details" link to their page on euinternship.com.
  Other leads come in by phone and WhatsApp:
  header call/WhatsApp buttons, floating call (left) / WhatsApp (right),
  the advisor and closing cards, and the contact section.

WHERE TO HOST
  index.html at the root of the (sub)domain with assets/ beside it, e.g.
  lp.europestudycentre.com/eu-internship/ . Relative paths break if moved apart.
  Page is noindex/nofollow (paid traffic). Remove that meta if it should rank.

----------------------------------------------------------------------
  TO DO BEFORE ADS - TRACKING
----------------------------------------------------------------------
  Paste GTM / Google Ads / Meta Pixel between the ADS-TRACKING-START / END
  comments in <head>. The page already pushes these dataLayer events for
  GTM triggers (there is no form, so these are the lead signals):
    whatsapp_click     any wa.me link    - use as a lead conversion
    call_click         any tel: link     - use as a lead conversion
    whatsapp_community_click  community group link (chat.whatsapp.com)
    enroll_click       "Enroll Now" on a card (program)  - lead conversion
    details_click      "For More Details" on a card (program)
    video_play         (video file name)

  IMAGES
     Internship photos are in assets/images/internships/*.webp, 720px wide.
     "Internship in Automobile" reuses the Next Gen Mechanics photo, as on
     euinternship.com - add automobile.webp and change its img in main.js.

EDITING INTERNSHIPS
  All 12 tracks are one list at the top of assets/js/main.js (PROGRAMS):
  title, loc (university, country), img, start ("Starts on" badge, blinks;
  '' = no badge), more ("For More Details" URL; '' = no link) and enroll
  (Google Form URL). 7 tracks share GENERAL_FORM, as on euinternship.com.
  Note: Enroll Now goes to Google Forms, so those leads land in the Google
  Forms' own response sheets, not in a form on this page.

CONTACT DETAILS ON THIS PAGE
  Call / WhatsApp : +91 98844 57722  (wa.me/919884457722)
  Email           : info@euinternship.com
  WhatsApp group  : https://chat.whatsapp.com/C9IguMKPyT6AAwT5u6CmqG
                    ("Join our WhatsApp community" - hero card + contact)

STUDENT STORY VIDEOS
  LAAS-CNRS France / Siemens Czech Republic / Ricardo plc UK / Beko Europe
  Italy. Pressing play opens the video in a full-screen player sized to fit
  the screen (close with X, Esc or a tap outside the video). To swap one, replace the .mp4 and
  .webp in assets/video/ with the same file names (keep them H.264 MP4).
  NOTE: the source reels were captioned with +91 98849 48822. Decided:
  this page keeps +91 98844 57722 for every call and WhatsApp link.

HOST UNIVERSITY LOGOS (assets/images/logos/, SVG, scrolling strip)
  vsb-tuo.svg, tu-liberec.svg, buckingham.svg - Wikimedia Commons (public domain)
  tuke.svg - tuke.sk (official site header logo, Slovak wordmark)
  ibs.svg  - ibs-b.hu (official header logo; white wordmark recoloured navy
             so it shows on a white background)
  Novo Mesto (Supercomputing track) has no named institution yet, so no logo.
  To add one: drop the SVG in logos/ and copy an <li> in each of the 4
  .logo-row lists in index.html (the copies keep the loop seamless).

CLIENT PREVIEW (Profitcast KVM, HTTPS)
  https://esc.demo.profitcast.com
  Server root@187.127.149.216 (SSH key ~/.ssh/id_ed25519), folder
  /var/www/esc.demo.profitcast.com, nginx site in /etc/nginx/sites-available/,
  Let's Encrypt certificate (auto-renews via certbot.timer). The preview sends
  X-Robots-Tag: noindex, nofollow. Only index.html and assets/ are uploaded.
  Redeploy after changes (Git Bash, from this folder):
    bash deploy/deploy.sh
  Each upload first copies the live folder to <folder>.bak-<timestamp>.
