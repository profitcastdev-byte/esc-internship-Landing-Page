EUROPE STUDY CENTRE - Coimbatore LANDING PAGE
======================================================================

CONTENTS
  index.html                          the landing page (upload this)
  THANKYOU-CONVERSION-SNIPPET.html    << MUST BE INSTALLED - see below
  assets/lp/css                       stylesheets
  assets/lp/images                    images
  assets/lp/video                     webinar reel (H.264 720x1280, ~10 MB)

----------------------------------------------------------------------
  ACTION REQUIRED - CONVERSIONS ARE CURRENTLY NOT BEING RECORDED
----------------------------------------------------------------------
  The landing page in this folder is fully tagged and working.
  The THANK-YOU page on europestudycentre.com is NOT tagged - verified
  live: it has no AW-690448207 tag and fires 0 conversion pings.

  The lead conversion is counted when the visitor reaches the thank-you
  page. Because that page is untagged, Google Ads reports 0 conversions
  even though the forms work perfectly. Google Tag Assistant shows this
  as "Pages Tagged: 1/2".

  FIX: open THANKYOU-CONVERSION-SNIPPET.html (in this folder) and follow
  it. It is a copy-paste into the <head> of the thank-you view. Because
  all four cities are served by the same view with a $location switch,
  this is normally ONE edit that fixes all four.

  Until that is done, Google Ads conversion reporting stays at zero.
----------------------------------------------------------------------

WHERE TO HOST index.html
  A subdomain of europestudycentre.com, e.g. lp.europestudycentre.com/coimbatore
  Same registrable domain matters: it lets the Google Ads click cookie carry
  across to the thank-you page so conversions attribute to the right campaign.
  index.html must sit at the root of the domain/subdomain, with assets/
  beside it - not nested in a subfolder, or the relative paths break.

CONTACT DETAILS ON THIS PAGE
  Call button / contact block : +91 9884847440
  WhatsApp button + footer    : wa.me/919884847440

WHAT IS ALREADY WIRED IN
  1. Google Ads tracking - account AW-690448207
       - base Google tag on page load
       - "WhatsApp Click" conversion on any WhatsApp link, and it fires at
         most ONCE per page view (three clicks = one conversion, not three)
       - every conversion carries a transaction_id so Google can also
         de-duplicate server-side
       - the "Thank You" conversion is NOT on this page by design; it belongs
         on the thank-you page (see ACTION REQUIRED above). Putting it here
         too would double-count every lead.

  2. Lead capture - every form submission is copied to:
       - Google Sheet : "ESC Leads - Coimbatore"
       - Email alert  : cbe@europestudycentre.com
     This runs ALONGSIDE the existing flow; the form still posts to ESC's own
     handler at https://www.europestudycentre.com/webinar_landing. Nothing about the current lead pipeline changes.

  3. Floating Call (left) / WhatsApp (right) buttons.
  4. WhatsApp added to the footer social row.
  5. Video re-encoded to H.264 and lazy-loaded - no video bytes load until the
     visitor scrolls to it. (The original was HEVC, which Chrome and Firefox
     often cannot play, so the reel was invisible to many visitors.)
  6. Both webinar forms carry the hidden "location" field. In the original,
     the second form omitted it, so those leads arrived with no city.

BEFORE SPENDING ON ADS - PLEASE TEST
  - Submit one real test lead. Confirm it (a) reaches ESC's backend and
    (b) redirects to /thankyou/coimbatore.
    IMPORTANT: if this page is hosted on a different domain than the form
    handler, and the CodeIgniter app has CSRF or referer checks on
    webinar_landing, that post can be silently rejected. Test first.
  - After installing the thank-you snippet, re-run Tag Assistant. You should
    see "Pages Tagged: 2/2" and a Conversion hit on the thank-you page.
  - Conversions take 3-24 hours to appear in Google Ads - not instant.

NOTES
  - Page is noindex/nofollow - correct for paid traffic only.
  - The hidden "location" field posts "coimbatore". Bangalore is spelled "banglore"
    to match ESC's own backend - do not "correct" it or routing breaks.
