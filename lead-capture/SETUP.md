# Lead capture — 8 spreadsheets + email alerts

Every webinar form submission is written to its own spreadsheet — split by
**city** and by **traffic source** — and emailed to that city's office.

| Landing page | Normal traffic | YouTube traffic |
|---|---|---|
| Chennai | ESC Leads — Chennai | ESC Leads — Chennai (YouTube) |
| Coimbatore | ESC Leads — Coimbatore | ESC Leads — Coimbatore (YouTube) |
| Trichy | ESC Leads — Trichy | ESC Leads — Trichy (YouTube) |
| Bangalore | ESC Leads — Bangalore | ESC Leads — Bangalore (YouTube) |

Emails are unchanged — a YouTube Chennai lead still notifies `tn@`, so each
office sees all of its own leads regardless of source.

**Columns:** Timestamp · Name · Phone · Email · City (typed by lead) ·
Webinar Slot · Landing Page · **Source** · Page URL

---

## ⚠️ How a lead is identified as YouTube

The landing pages are the same for both sources — the split is driven by the
**URL you use in the YouTube campaign**. Point YouTube ads at:

```
https://<your-landing-url>/chennai?utm_source=youtube
```

`?src=youtube` and `?src=yt` also work. If neither is present, the page falls
back to checking whether the visitor was referred from youtube.com.

**If you don't add the parameter, YouTube leads land in the normal sheet.**
That's the one thing that has to be done on the campaign side.

The source is captured on arrival and remembered for the visit, so it still
works if the visitor browses around before submitting and the parameter has
dropped off the URL.

This runs **alongside** ESC's existing lead handler — the form still posts to
`webinar_landing` exactly as before. Nothing about the current lead flow changes;
this only adds a copy for you.

---

## Setup (about 10 minutes, done once)

### 1. Create the Apps Script project
1. Go to **script.google.com** → **New project**.
2. Delete the placeholder code, paste in everything from **`Code.gs`**.
3. Rename the project something like *ESC Lead Capture*.

> Use the Google account that should **own** the spreadsheets and **send** the
> emails. Alerts will arrive from that address.

### Already set up? Adding the YouTube sheets to an existing install

1. Paste the updated `Code.gs` over the old one (**Ctrl+A**, paste, **Ctrl+S**).
   Your existing four spreadsheet IDs are already in it.
2. Run **`createSpreadsheets`** — it skips the four that exist and creates only
   the four new YouTube ones. Paste their IDs into the `yt-*` entries.
3. Run **`upgradeHeaders`** once — this adds the new **Source** column header to
   the original four sheets. Existing rows are left untouched.
4. **Deploy → Manage deployments → ✏️ → Version: New version → Deploy.**
   The `/exec` URL stays the same. *(Creating a new deployment instead would
   give a new URL and silently break the pages.)*

Then skip to step 7.

### 2. Create the spreadsheets
1. In the editor, choose the function **`createSpreadsheets`** and click **Run**.
2. Approve the permissions prompt the first time
   (*Advanced → Go to … (unsafe)* is normal for your own script).
3. Open **View → Logs**. It prints four IDs.
4. Paste each ID into the `SHEETS` block at the top of `Code.gs`:

```js
var SHEETS = {
  chennai:    { id: '1AbC...', label: 'Chennai'    },
  coimbatore: { id: '1DeF...', label: 'Coimbatore' },
  trichy:     { id: '1GhI...', label: 'Trichy'     },
  banglore:   { id: '1JkL...', label: 'Bangalore'  }
};
```

The sheets appear in your Google Drive, ready to share with anyone.

### 3. Add the 4 email addresses
```js
var NOTIFY_EMAILS = [
  'you@profitcast.tools',
  'colleague@profitcast.tools',
  'esc-person@europestudycentre.com',
  'manager@europestudycentre.com'
];
```
Optional: give a branch its own recipients via `NOTIFY_BY_LOCATION`.

### 4. Test before going live
Run **`testSetup`**. It writes a test row into every configured sheet and sends
one test email. Check the sheets and your inbox, then delete the test rows.

### 5. Deploy as a web app
1. **Deploy → New deployment → ⚙ → Web app**
2. **Execute as:** `Me`
3. **Who has access:** `Anyone` ← required, or the pages can't reach it
4. **Deploy**, then copy the **`/exec`** URL.

> "Anyone" means anyone who knows the URL may POST to it. It cannot read your
> sheets — only append rows.

### 6. Switch it on in the landing pages
In each of the four landing pages, find near the bottom:

```js
var ENDPOINT = '';   /* <-- paste Apps Script web-app /exec URL here */
```

Paste your `/exec` URL between the quotes, in all four files:
`landing-chennai.php`, `landing-coimbatore.php`, `landing-trichy.php`,
`landing-bangalore.php`.

Until that URL is filled in, the code is **inert** — it does nothing at all and
cannot affect the form.

### 7. Confirm end-to-end
Submit one real test lead on each page and check the matching sheet + inbox.

---

## Re-deploying after edits

Changing `Code.gs` later? **Deploy → Manage deployments → ✏️ → Version: New
version → Deploy.** The `/exec` URL stays the same. If you create a *new*
deployment instead, you get a new URL and must update the pages.

## Good to know

- **Email limits:** a free Gmail account can send ~100 emails/day; Google
  Workspace ~1,500. Each lead sends **one** email to all recipients, so the
  practical ceiling is ~100 leads/day on a free account.
- **A lead is never lost to an email failure.** The row is written first; if the
  email fails it's logged and the lead still lands in the sheet.
- **Concurrent submissions are safe** — a script lock prevents two leads landing
  at the same instant from overwriting each other.
- **Unknown/missing city** falls back to Chennai (`FALLBACK_LOCATION`) rather
  than being dropped.
- **Bangalore's key is `banglore`** — that's the spelling ESC's own backend uses.
  Don't "correct" it or routing breaks. The label shown to humans is "Bangalore".

## The .xlsx files in this folder

`ESC-Leads-<City>.xlsx` are offline templates with the exact column layout — for
reference, or to import into Excel/Sheets if you'd rather start from a file than
let `createSpreadsheets()` build them. The live capture uses the Google Sheets.

---

## ChatGPT Ads conversions (Chennai page) — Conversions API

The Chennai page fires the ChatGPT Ads pixel (`lead_created`) on every valid
webinar registration and sends the same event ID here. `Code.gs` then sends the
matching **server-side Conversions API** event, so OpenAI counts each lead once.
Other city pages don't send an event ID, so nothing changes for them.

**The API key is never in the page or in Code.gs.** Set it once:

1. Paste the updated `Code.gs` over the old one (**Ctrl+A**, paste, **Ctrl+S**).
2. **Project Settings** (gear icon) → **Script Properties** → **Add script property**
   - Property: `OPENAI_CAPI_KEY`
   - Value: the `sk-svcacct-…` Conversions API key from ChatGPT Ads Manager
3. Select **`testChatGptCapi`** → **Run**. Approve the new permission
   ("Connect to an external service"). The log should show `HTTP 200` and
   `accepted_events`. It uses `validate_only`, so nothing is recorded.
4. **Deploy → Manage deployments → ✏️ Edit → Version: New version → Deploy.**
   The `/exec` URL stays the same. Without a new version the live endpoint keeps
   running the old code.

What each event carries: the shared event ID, `lead_created` /
`customer_action`, the page URL, the ad-click reference (`__oppref` cookie) and
browser reference (`__obref`), the browser user agent, and the lead's email and
phone **SHA-256 hashed** (normalised per OpenAI's rules: email lower-cased; phone
digits with country code, 91 added to 10-digit numbers).

Errors never affect the lead: the row and email are saved first, and a failed
API call is only written to the script's **Executions** log.
