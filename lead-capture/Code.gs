/**
 * ============================================================================
 *  Europe Study Centre — webinar landing page lead capture
 *
 *  One lead endpoint for all four landing pages. Each lead is routed to its
 *  OWN spreadsheet (Chennai / Coimbatore / Trichy / Bangalore) and an email
 *  alert is sent to the notification list.
 *
 *  This is a STANDALONE Apps Script project (not bound to one sheet), because
 *  it writes to four different spreadsheets.
 *
 *  Setup order (details in SETUP.md):
 *    1. Run  createSpreadsheets()  once — it creates the 4 sheets and logs
 *       their IDs. Paste those IDs into SHEETS below.
 *    2. Fill in NOTIFY_EMAILS.
 *    3. Run  testSetup()  to confirm rows + emails work.
 *    4. Deploy → New deployment → Web app
 *         Execute as:     Me
 *         Who has access: Anyone
 *       Copy the /exec URL into the landing pages.
 * ============================================================================
 */

// ─────────────────────────── CONFIG — EDIT THIS ───────────────────────────

/**
 * Each branch is emailed its OWN leads.
 * A lead from the Chennai page goes to the Chennai office, and so on.
 */
var NOTIFY_BY_LOCATION = {
  chennai:    ['tn@europestudycentre.com'],
  coimbatore: ['cbe@europestudycentre.com'],
  trichy:     ['trichy@europestudycentre.com'],
  banglore:   ['blr@europestudycentre.com']
};

/**
 * OPTIONAL — anyone here receives EVERY lead, on top of the branch above.
 * Useful for an agency/manager inbox that should see all four cities.
 * e.g. ['profitcast.tools@gmail.com']
 */
var ALWAYS_CC = [];

/** Fallback only — used if a location has no entry above. */
var NOTIFY_EMAILS = [
  'tn@europestudycentre.com'
];

/**
 * One spreadsheet per location. Run createSpreadsheets() to generate these
 * and paste the IDs it logs. NOTE: Bangalore's key is 'banglore' — that is
 * the spelling ESC's own backend uses, so it must stay as-is.
 */
var SHEETS = {
  /* Default / search + display traffic */
  chennai:    { id: '1371PEOJSVZsU0DZZelGDZaJu6z1pVYo41AUzPxZKtMs', label: 'Chennai'    },
  coimbatore: { id: '1obGCZeixxM3SUTJeSU0S0DGGWtLrhqBgCoq2JQ7F9J4', label: 'Coimbatore' },
  trichy:     { id: '1Uao-KhEMk8emc95Zpje1qsGpJxmc4VfREjFw46ZZXTU', label: 'Trichy'     },
  banglore:   { id: '1_pJgMLHN-_BT3zWsD4JbOJRqXaYE9EHl0W3S-bOpf0M', label: 'Bangalore'  },

  /* YouTube traffic - leave the ids blank and run createSpreadsheets() once;
     it creates only the missing ones and logs their IDs. */
  'yt-chennai':    { id: '1pFSpe7a1hDbz_nrZdCeGeHWD-Et2cZi9oxg76JxyKnU', label: 'Chennai (YouTube)'    },
  'yt-coimbatore': { id: '1zcZWa23vwg7D3lnkc_btMm4t0_FWF92jhCLDJuH-khg', label: 'Coimbatore (YouTube)' },
  'yt-trichy':     { id: '1rHhuau9_3DgWvAkhdVe17oh1oW453p-gzNPN9S6X1oI', label: 'Trichy (YouTube)'     },
  'yt-banglore':   { id: '1MLfPly5tjUIFiS5QtFHXZ49eFWoRVHUDpy-MDkhkcts', label: 'Bangalore (YouTube)'  }
};

/** Where leads land if the location is missing/unrecognised. */
var FALLBACK_LOCATION = 'chennai';

/** Tab name inside each spreadsheet. */
var SHEET_TAB = 'Leads';

/** Set false for spreadsheet-only, no email alerts. */
var SEND_EMAILS = true;

/**
 * ChatGPT Ads Conversions API. Sent only for leads that carry an
 * oai_event_id (today: the Chennai page). The API KEY IS NOT IN THIS FILE:
 * Project Settings → Script Properties → add  OPENAI_CAPI_KEY = sk-svcacct-...
 */
var OAI_PIXEL_ID = 'WQTcMM42nwFqLq9todAsCC';
var OAI_CAPI_URL = 'https://bzr.openai.com/v1/events?pid=' + OAI_PIXEL_ID;

// ──────────────────────────── END OF CONFIG ────────────────────────────────

var HEADERS = [
  'Timestamp', 'Name', 'Phone', 'Email',
  'City (typed by lead)', 'Webinar Slot', 'Landing Page', 'Source', 'Page URL'
];

/**
 * Entry point for the landing pages. Never throws to the caller — a logging
 * failure must not affect the visitor.
 */
function doPost(e) {
  try {
    var d = parseBody_(e);
    if (!hasAnyValue_(d)) {
      return json_({ ok: false, error: 'empty submission ignored' });
    }
    var loc = routeKey_(d);
    var row = appendRow_(loc, d);
    if (SEND_EMAILS) {
      try {
        sendAlert_(loc, d);
      } catch (mailErr) {
        // Row is already saved; never lose a lead because email failed.
        console.error('Email failed: ' + mailErr);
      }
    }
    try {
      sendChatGptLead_(d);
    } catch (oaiErr) {
      // Row and email are done; a tracking failure must not affect the lead.
      console.error('ChatGPT Conversions API failed: ' + oaiErr);
    }
    return json_({ ok: true, location: loc, row: row });
  } catch (err) {
    console.error(err);
    return json_({ ok: false, error: String(err) });
  }
}

/** Lets you open the /exec URL in a browser to confirm it is live. */
function doGet() {
  return ContentService.createTextOutput(
    'ESC lead endpoint is live. Submissions should be sent as POST.'
  );
}

/** City only - never carries the yt- prefix. */
function normaliseLocation_(raw) {
  var v = String(raw || '').trim().toLowerCase().replace(/^yt-/, '');
  if (SHEETS[v]) { return v; }
  // tolerate the correctly-spelled variant and common city aliases
  if (v === 'bangalore' || v === 'bengaluru') { return 'banglore'; }
  if (v === 'tiruchirappalli' || v === 'trichi') { return 'trichy'; }
  if (v === 'cbe') { return 'coimbatore'; }
  return FALLBACK_LOCATION;
}

/** True when the visitor arrived from YouTube. */
function isYouTube_(d) {
  var s = String(d.source || d.utm_source || '').trim().toLowerCase();
  if (s === 'youtube' || s === 'yt') { return true; }
  // the page may also pass the raw landing URL / referrer
  var extra = String(d.page_url || '') + ' ' + String(d.referrer || '');
  return /(^|[?&])(utm_source|src)=(youtube|yt)\b/i.test(extra) ||
         /youtube\.com|youtu\.be/i.test(String(d.referrer || ''));
}

/**
 * Which spreadsheet a lead belongs in: the city sheet, or its yt- twin.
 * Falls back to the plain city sheet if the yt- sheet has no ID configured,
 * so a lead is never dropped just because setup is incomplete.
 */
function routeKey_(d) {
  var city = normaliseLocation_(d.location || d.landing_page);
  if (isYouTube_(d)) {
    var yt = 'yt-' + city;
    if (SHEETS[yt] && SHEETS[yt].id) { return yt; }
    console.warn('YouTube lead but no sheet for ' + yt + ' - using ' + city);
  }
  return city;
}

/** Accepts form-encoded (sendBeacon / normal POST) or JSON bodies. */
function parseBody_(e) {
  var p = {};
  if (e && e.parameter && Object.keys(e.parameter).length) {
    p = e.parameter;
  } else if (e && e.postData && e.postData.contents) {
    var body = e.postData.contents;
    if (body.charAt(0) === '{') {
      p = JSON.parse(body);
    } else {
      body.split('&').forEach(function (pair) {
        var kv = pair.split('=');
        var k = decodeURIComponent((kv[0] || '').replace(/\+/g, ' '));
        var v = decodeURIComponent((kv[1] || '').replace(/\+/g, ' '));
        if (k) { p[k] = v; }
      });
    }
  }
  return p;
}

function hasAnyValue_(d) {
  return !!(d.name || d.phone_number || d.email);
}

function openSheet_(loc) {
  var cfg = SHEETS[loc];
  if (!cfg || !cfg.id) {
    throw new Error('No spreadsheet ID configured for "' + loc +
                    '". Run createSpreadsheets() and fill in SHEETS.');
  }
  var ss = SpreadsheetApp.openById(cfg.id);
  var sheet = ss.getSheetByName(SHEET_TAB) || ss.insertSheet(SHEET_TAB);
  if (sheet.getLastRow() === 0) { writeHeaders_(sheet); }
  return sheet;
}

function writeHeaders_(sheet) {
  sheet.appendRow(HEADERS);
  sheet.getRange(1, 1, 1, HEADERS.length)
       .setFontWeight('bold')
       .setBackground('#393185')
       .setFontColor('#ffffff');
  sheet.setFrozenRows(1);
  sheet.setColumnWidth(1, 160);   // Timestamp
  sheet.setColumnWidth(2, 170);   // Name
  sheet.setColumnWidth(4, 220);   // Email
  sheet.setColumnWidth(6, 260);   // Webinar slot
  sheet.setColumnWidth(8, 120);   // Source
  sheet.setColumnWidth(9, 260);   // Page URL
}

/**
 * RUN ONCE after adding the Source column. The four original sheets were
 * created with an 8-column header; this rewrites the header row on every
 * configured sheet so it matches HEADERS. Existing data rows are untouched.
 */
function upgradeHeaders() {
  var out = [];
  Object.keys(SHEETS).forEach(function (loc) {
    if (!SHEETS[loc].id) { out.push(loc + ': skipped (no id)'); return; }
    var ss = SpreadsheetApp.openById(SHEETS[loc].id);
    var sheet = ss.getSheetByName(SHEET_TAB);
    if (!sheet) { out.push(loc + ': no "' + SHEET_TAB + '" tab'); return; }
    if (sheet.getLastRow() === 0) {
      writeHeaders_(sheet);                       // empty sheet: append is fine
    } else {
      // overwrite row 1 in place - appending would put a header at the bottom
      if (sheet.getMaxColumns() < HEADERS.length) {
        sheet.insertColumnsAfter(sheet.getMaxColumns(),
                                 HEADERS.length - sheet.getMaxColumns());
      }
      sheet.getRange(1, 1, 1, HEADERS.length).setValues([HEADERS])
           .setFontWeight('bold').setBackground('#393185').setFontColor('#ffffff');
      sheet.setFrozenRows(1);
    }
    out.push(loc + ': header updated (' + HEADERS.length + ' columns)');
  });
  var msg = out.join('\n');
  Logger.log(msg);
  return msg;
}

/**
 * Appends the lead. A script lock stops two simultaneous submissions from
 * overwriting each other.
 */
function appendRow_(loc, d) {
  var lock = LockService.getScriptLock();
  lock.waitLock(20000);
  try {
    var sheet = openSheet_(loc);
    sheet.appendRow([
      new Date(),
      d.name || '',
      // leading apostrophe stops Sheets reformatting the number
      d.phone_number ? "'" + d.phone_number : '',
      d.email || '',
      d.place || '',
      d.webinar || '',
      d.landing_page || SHEETS[loc].label,
      isYouTube_(d) ? 'YouTube' : (d.source || d.utm_source || 'Search/Other'),
      d.page_url || ''
    ]);
    return sheet.getLastRow();
  } finally {
    lock.releaseLock();
  }
}

function recipientsFor_(loc) {
  /* yt-chennai and chennai both notify the Chennai office. */
  var city = String(loc).replace(/^yt-/, '');
  var branch = (NOTIFY_BY_LOCATION[city] && NOTIFY_BY_LOCATION[city].length)
    ? NOTIFY_BY_LOCATION[city]
    : NOTIFY_EMAILS;
  var seen = {};
  return branch.concat(ALWAYS_CC || [])
    .filter(function (a) {
      if (!a || a.indexOf('@') === -1) { return false; }
      if (a.indexOf('example.com') > -1) { return false; }   // placeholder guard
      var k = a.trim().toLowerCase();
      if (seen[k]) { return false; }                          // de-duplicate
      seen[k] = true;
      return true;
    })
    .join(',');
}

function sendAlert_(loc, d) {
  var recipients = recipientsFor_(loc);
  if (!recipients) { return; }   // still unconfigured — skip silently

  var label = (SHEETS[loc] && SHEETS[loc].label) || loc;
  var subject = 'New Webinar Lead — ' + label + ' — ' + (d.name || 'Unknown');

  var rows = [
    ['Name', d.name], ['Phone', d.phone_number], ['Email', d.email],
    ['City', d.place], ['Webinar slot', d.webinar],
    ['Landing page', label], ['Received', new Date().toLocaleString()]
  ];
  var text = rows.map(function (r) { return r[0] + ': ' + (r[1] || '-'); }).join('\n');
  var digits = String(d.phone_number || '').replace(/\D/g, '');

  var html =
    '<div style="font-family:Arial,Helvetica,sans-serif;max-width:560px">' +
      '<h2 style="color:#393185;margin:0 0 4px">New Webinar Lead</h2>' +
      '<p style="color:#666;margin:0 0 18px">From the <b>' + esc_(label) + '</b> landing page</p>' +
      '<table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%">' +
        rows.map(function (r, i) {
          return '<tr style="background:' + (i % 2 ? '#ffffff' : '#f4f5fa') + '">' +
                   '<td style="color:#666;width:150px">' + esc_(r[0]) + '</td>' +
                   '<td style="font-weight:600;color:#161616">' + esc_(r[1] || '-') + '</td>' +
                 '</tr>';
        }).join('') +
      '</table>' +
      (digits
        ? '<p style="margin:18px 0 0">' +
            '<a href="https://wa.me/91' + digits + '" style="background:#25D366;color:#fff;' +
              'text-decoration:none;padding:10px 18px;border-radius:6px;display:inline-block;' +
              'margin-right:8px">WhatsApp</a>' +
            '<a href="tel:+91' + digits + '" style="background:#393185;color:#fff;' +
              'text-decoration:none;padding:10px 18px;border-radius:6px;display:inline-block">Call</a>' +
          '</p>'
        : '') +
    '</div>';

  MailApp.sendEmail({
    to: recipients,
    subject: subject,
    body: text,
    htmlBody: html,
    replyTo: d.email || undefined,
    name: 'ESC Landing Pages'
  });
}

/* ─────────────────── ChatGPT Ads Conversions API (lead_created) ─────────────────── */

/**
 * Sends one lead_created event. Its id equals the pixel's event_id on the
 * landing page, so OpenAI keeps whichever arrives first and ignores the other.
 * Identifiers are normalised and SHA-256 hashed as OpenAI's docs require.
 */
function sendChatGptLead_(d, validateOnly) {
  if (!d.oai_event_id) { return null; }
  var key = PropertiesService.getScriptProperties().getProperty('OPENAI_CAPI_KEY');
  if (!key) { console.warn('OPENAI_CAPI_KEY script property not set - ChatGPT event skipped'); return null; }

  var user = {};
  var email = String(d.email || '').trim().toLowerCase();
  if (email.indexOf('@') > 0) { user.emails_sha256 = [sha256Hex_(email)]; }
  var phone = normalisePhone_(d.phone_number);
  if (phone) { user.phone_numbers_sha256 = [sha256Hex_(phone)]; }
  if (d.oai_obref) { user.obref = String(d.oai_obref); }
  if (d.user_agent) { user.user_agent = String(d.user_agent); }

  var event = {
    id: String(d.oai_event_id),
    type: 'lead_created',
    timestamp_ms: Date.now(),
    source_url: String(d.page_url || 'https://www.europestudycentre.com/'),
    action_source: 'web',
    data: { type: 'customer_action' }
  };
  if (d.oai_oppref) { event.oppref = String(d.oai_oppref); }
  if (Object.keys(user).length) { event.user = user; }

  var res = UrlFetchApp.fetch(OAI_CAPI_URL, {
    method: 'post',
    contentType: 'application/json',
    headers: { Authorization: 'Bearer ' + key },
    payload: JSON.stringify({ validate_only: !!validateOnly, events: [event] }),
    muteHttpExceptions: true
  });
  var code = res.getResponseCode();
  if (code >= 300) { console.error('ChatGPT CAPI HTTP ' + code + ': ' + res.getContentText()); }
  return { code: code, body: res.getContentText() };
}

/** Digits only with country code, no '+' or leading zeros (8-15 digits). India assumed for 10-digit numbers. */
function normalisePhone_(raw) {
  var digits = String(raw || '').replace(/\D/g, '').replace(/^0+/, '');
  if (digits.length === 10) { digits = '91' + digits; }
  return (digits.length >= 8 && digits.length <= 15) ? digits : '';
}

function sha256Hex_(value) {
  var bytes = Utilities.computeDigest(Utilities.DigestAlgorithm.SHA_256, value, Utilities.Charset.UTF_8);
  return bytes.map(function (b) { return ('0' + (b & 0xff).toString(16)).slice(-2); }).join('');
}

/**
 * RUN ONCE after setting OPENAI_CAPI_KEY (also grants the "connect to an
 * external service" permission). Uses validate_only, so nothing is recorded
 * in Ads Manager. Expect "HTTP 200" in the log.
 */
function testChatGptCapi() {
  var r = sendChatGptLead_({
    oai_event_id: 'esc-capi-test-' + Date.now(),
    email: 'test@example.com',
    phone_number: '9840012345',
    page_url: 'https://lp.europestudycentre.com/chennai',
    user_agent: 'ESC Apps Script test'
  }, true);
  var msg = r ? ('HTTP ' + r.code + ' ' + r.body) : 'Skipped - set the OPENAI_CAPI_KEY script property first.';
  Logger.log(msg);
  return msg;
}

function esc_(s) {
  return String(s == null ? '' : s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function json_(o) {
  return ContentService.createTextOutput(JSON.stringify(o))
    .setMimeType(ContentService.MimeType.JSON);
}

/* ───────────────────────────── SETUP HELPERS ─────────────────────────────── */

/**
 * RUN THIS ONCE. Creates the four spreadsheets in your Google Drive with the
 * correct headers, then logs their IDs — paste each into SHEETS above.
 * Safe to re-run: it skips any location whose id is already filled in.
 */
function createSpreadsheets() {
  var out = [];
  Object.keys(SHEETS).forEach(function (loc) {
    if (SHEETS[loc].id) {
      out.push(loc + ': already set (' + SHEETS[loc].id + ')');
      return;
    }
    var name = 'ESC Leads — ' + SHEETS[loc].label;
    var ss = SpreadsheetApp.create(name);
    var sheet = ss.getSheets()[0];
    sheet.setName(SHEET_TAB);
    writeHeaders_(sheet);
    out.push(loc + ": '" + ss.getId() + "'   (" + name + ')\n    ' + ss.getUrl());
  });
  var msg = 'Paste these IDs into the SHEETS config:\n\n' + out.join('\n');
  Logger.log(msg);
  return msg;
}

/**
 * Writes one test row into EVERY configured spreadsheet and sends one test
 * email, so you can confirm the whole path works before going live.
 */
function testSetup() {
  var results = [];
  Object.keys(SHEETS).forEach(function (loc) {
    if (!SHEETS[loc].id) {
      results.push(loc + ': SKIPPED — no spreadsheet ID');
      return;
    }
    var demo = {
      name: 'Test Lead (' + SHEETS[loc].label + ')',
      phone_number: '9840012345',
      email: 'test@example.com',
      place: SHEETS[loc].label,
      webinar: 'Wednesday (Every Wednesday @7.30 pm IST)',
      location: loc,
      landing_page: SHEETS[loc].label,
      page_url: 'https://lp.europestudycentre.com/' + loc
    };
    var row = appendRow_(loc, demo);
    results.push(loc + ': row ' + row + ' written');
  });
  if (SEND_EMAILS) {
    var first = Object.keys(SHEETS).filter(function (l) { return SHEETS[l].id; })[0];
    if (first) {
      sendAlert_(first, {
        name: 'Test Lead', phone_number: '9840012345', email: 'test@example.com',
        place: SHEETS[first].label, webinar: 'Wednesday', location: first
      });
      results.push('test email sent to: ' + (recipientsFor_(first) || '(none configured)'));
    }
  }
  var msg = results.join('\n');
  Logger.log(msg);
  return msg;
}
