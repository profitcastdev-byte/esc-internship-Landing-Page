# Pre-launch QC — ESC landing & thank-you pages

Pages checked (production versions): `landing-chennai`, `landing-coimbatore`,
`thankyou-chennai`, `thankyou-coimbatore`.

## Verdict: DEPLOY-READY ✅ (0 blocking issues)

One real functional bug was found and **fixed** during this pass; everything else
is non-blocking polish or an external step that can only be confirmed at/after
go-live. Details below.

---

## Fixed during QC

- **Second webinar form was dropping the city.** The lower "Register for the
  Webinar" form (`contactForm1`) had **no hidden `location` field** — only the top
  form did. A lead submitting through the second form reached the backend with no
  city, which can misroute the lead and send them to the wrong (or no) thank-you
  page — meaning that lead's Thank-You conversion may not fire. This was a
  pre-existing gap in the original page. **Now fixed:** both forms on both pages
  carry the correct `location` (chennai / coimbatore). Verified.

## Verified working

- **Conversion tracking** — base Google tag (`AW-690448207`) on all pages;
  WhatsApp-click conversion fires on click (landing + thank-you); Thank-You
  page-view conversion fires on load. No double-counting (the live site runs
  GTM + GA4 but no existing Google Ads conversion).
- **Forms** — both post to the `webinar_landing` handler; all key fields
  (name, phone, email, city, webinar slot) are `required`; phone is capped to 10
  digits.
- **Mobile (375 px)** — **no horizontal scroll** on any page; hero, form, video,
  floating buttons and footer all fit; 0 broken images.
- **Responsive CSS** — 14 media queries + scoped `max-width:100%` image rules in
  the stylesheet (the automated scanner flagged "no media queries" only because
  it can't read the external CSS file — false alarm, confirmed responsive).
- **Video / load weight** — reel re-encoded to H.264 720×1280, 10.4 MB (was
  105 MB of HEVC+H.264), faststart, lazy-loaded (0 video bytes until scrolled to),
  real poster frame. Also fixed a latent bug: the desktop reel was HEVC, which
  Chrome/Firefox often can't play.

---

## Non-blocking recommendations (ranked)

1. **Render-blocking scripts** — jQuery, AOS and Swiper load in `<head>` without
   `defer`, so they delay first paint (affects ad Quality Score / bounce).
   Recommend deferring them or moving to the end of `<body>`. Needs care because
   the page's inline init uses `$` — I can do it and re-test the sliders/accordion.
2. **Image optimisation** — the landing page has ~166 `<img>` (mostly the
   offer-letter carousel and logo strips) with no `loading="lazy"` and no
   width/height, causing some layout shift and eager loading below the fold.
   Plus the images total **48 MB** (offer-letter PNGs). Recommend lazy-loading
   below-fold images and compressing the PNGs — biggest remaining speed win.
3. **Font preconnect** — add `<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>` for a small font-load speedup.
4. **Open Graph tags** — no `og:title/description/image`. The pages are
   `noindex` (paid traffic, correct), so meta-description doesn't matter, but OG
   tags control the preview when the link is shared on WhatsApp/social. Minor.
5. **Alt text** — 18 images lack `alt` (accessibility; minor).

None of these block launch. Say the word and I'll apply #1 and #3 (safe), and
#2 if you want the images compressed.

---

## Must be confirmed at / after go-live (I can't verify from files)

1. **Real form submission end-to-end** — submit one live test lead and confirm it
   (a) reaches the CRM/backend and (b) redirects to the correct
   `/thankyou/<city>`. **Especially important** because the plan hosts the landing
   pages on a different subdomain from the form handler — if the client's
   CodeIgniter app has CSRF or referer checks on `webinar_landing`, the
   cross-domain post could be silently rejected. I'll run this test right after
   deploy.
2. **Thank-You conversion depends on the client.** Those pages live on the
   client's server; the conversion only fires once they paste in the snippet
   (`ESC-thankyou-conversion-snippet.html`).
3. **Cross-domain attribution** — host the landing pages on
   `lp.europestudycentre.com` (same registrable domain as the thank-you page) so
   the Google Ads click cookie is shared and conversions attribute correctly.
4. **Live PageSpeed / Core Web Vitals** — run PageSpeed Insights on the real URL
   after deploy.
5. **Conversions in Google** — confirm in Tag Assistant + Ads "recent
   conversions" once live.
