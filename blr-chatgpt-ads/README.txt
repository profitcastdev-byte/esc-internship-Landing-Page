CHATGPT ADS CONVERSION TRACKING - BANGALORE PHP LANDING PAGE (blr)
======================================================================
Pixel ID: WQTcMM42nwFqLq9todAsCC     Event: lead_created {type: customer_action}

WHAT CHANGED (upload these into the live blr/ folder, replacing the old ones)
  index.php                     + OpenAI Measurement Pixel in <head>. Needed on the
                                  landing page so the pixel can store the ad-click
                                  reference (__oppref cookie) when a visitor arrives.
  thanks.php                    + Pixel in <head> and oaiq("measure","lead_created")
                                  with an event_id generated in PHP.
                                + After the page is sent, the same event_id is sent
                                  server-side to the Conversions API (one lead, counted
                                  once - OpenAI deduplicates on the shared id).
                                  A reload within 10 minutes reuses the id, so it does
                                  not count twice.
  chatgpt-capi.php              NEW helper that calls https://bzr.openai.com/v1/events
                                  (curl, 5 s timeout, errors go to the PHP error log).
  chatgpt-capi-config.php       NEW, holds the API key. GIT-IGNORED - upload it to the
                                  server, never commit or email it. Opening it in a
                                  browser shows nothing (PHP prints no output).
  chatgpt-capi-config.example.php  template for the file above.

  Banner.php, Header.php, Footer.php etc. are unchanged.

WHY thanks.php
  The form posts to /marketing-landing, which sends successful leads to
  thanks.php - the same page that already fires the Google Ads lead
  conversions. So lead_created fires only for leads that went through.
  CHECK: confirm /marketing-landing redirects to this thanks.php.

SERVER REQUIREMENTS
  PHP with sessions and the curl extension (or allow_url_fopen + OpenSSL).
  Outbound HTTPS to bzr.openai.com allowed.

TEST AFTER UPLOAD
  1. Open the landing page with ?oppref=test, submit a test lead, land on thanks.php.
  2. Browser DevTools > Network: a request to bzr.openai.com from the pixel.
  3. Server PHP error log: no "ChatGPT CAPI:" lines means the API call succeeded.
  4. Ads Manager > Conversions: the lead appears (allow up to a day).
  Optional key check on the server (records nothing):
    php -r "require 'chatgpt-capi.php'; echo esc_oai_send_lead('esc-test-'.time(), true);"
    -> 200

  Verified from this PC on 2026-12-07: the key + pixel id + payload returned
  HTTP 200 {"accepted_events":1} with validate_only (nothing recorded).
