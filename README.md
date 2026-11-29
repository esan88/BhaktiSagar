# भक्ति सागर | Bhakti Sagar

A mobile-first devotional web app that shows the **current date & time** (Indian Standard Time,
Hindi + Saka/Shak calendar dates) and suggests **Hindu shlokas, bhajans and aartis** according to
**panchang rules — वार (weekday), तिथि (lunar date), नक्षत्र and festivals** — as well as the time
of the day, with an embedded **YouTube player** and a play queue.

- No login, no signup, no fees — open and play.
- Works perfectly on mobile and desktop.
- **Live darshan — Jyotirlingas + Ganga Aarti**: the home page carries a section with the temples'
  official **YouTube live streams** (currently 11 of the 12 — Somnath, Mallikarjuna,
  Mahakaleshwar, Omkareshwar, Vaijnath, Bhimashankar, Rameshwaram, Nageshwar,
  Kashi Vishwanath, Trimbakeshwar, Baidyanath; Grishneshwar appears when an official
  live channel is found) plus the **Live Ganga Aarti at Rishikesh** from the official
  Parmarth Niketan channel (extra channels live in `data/live_channels.php`).
  **Only streams that are LIVE right now are shown**. Resolution is
  **two-phase** so it never blocks the page: `action=suggest` answers instantly from the
  5-minute cache (stale values are still served), then the browser fires `action=live` in the
  background, which re-checks every stale channel **in parallel** (~1 s for the whole batch) and swaps the
  cards in only if the live set actually changed. Every live card autoplays its own stream,
  muted, as soon as the page loads (they pause with the tab). The card's button icon always
  mirrors that stream's real state — pause while it plays, play while it's paused — and taps
  toggle it. Tapping the card itself loads the darshan into the main player, where one tap on
  the sound button unmutes it.
- **Elderly-friendly**: a **text-size control** (button in the top bar, cycles 100% → 112% → 125% root
  font-size) persists across visits; all interactive targets meet ≥48 px min-height; tiny
  font sizes raised to a readable floor; contrast improved; global `:focus-visible` ring.
- **Four languages, elderly-friendly URLs**: the site ships in हिन्दी (default), English, संस्कृत and
  ગુજરાતી (`/`, `/en`, `/sa`, `/gu`); the switcher shows native names (हिन्दी · English · संस्कृત · ગુજરાતી).
  Old or misspelled links are **301-redirected to the canonical URL** instead of 404-ing:
  full-word aliases (`/hindi` `/english` `/sanskrit` `/gujarati`), uppercase segments (`/EN`),
  trailing slashes (`/en/`), `/index.php`, `DD-MM-YYYY` dates and doubled slashes all land on the
  right page, with the query string preserved.
- **Quick links**: a sticky pill nav under the header (and the same links in the footer, plus the
  language switcher) jumps to Live darshan, आज विशेष, पंचांग, the song catalogue and the player.
- Panchang data (vara/tithi/nakshatra + 200+ festivals) is **generated once and stored permanently**
  in `data/panchang.json`.
- **No database.** All content (tracks, shlokas, day rules, panchang, live cache) is served by a
  small **PHP** JSON API straight from the bundled files in `data/` — no MySQL, no seeding, no
  connection timeouts, and nothing to install beyond PHP itself.
- **Fast first load**: `action=suggest` answers in ~20–50 ms from the files; the 12 Jyotirlinga
  live streams are resolved *after* the page has already painted (see "Live darshan resolution"
  below), so nobody ever waits on YouTube.

All **59 YouTube videos** in the catalogue were verified twice before being stored: once against
YouTube's **oEmbed API** (title + channel), and once by **actually playing them in the embedded
player** (headless Edge + YouTube IFrame API — only videos that reach the PLAYING state are kept).
A full sweep on 2026-10-19 ended at **59/59 playable**: 7 of the 18 videos added that day and one
pre-existing id (`hanuman-chalisa`) had started returning YouTube error `150` (owner restricted
embedding), so they were replaced with playback-verified alternates (`tools/verify-player.mjs`).

> `.htaccess` deliberately allows one file — `tools/player-check.html` — because that harness must
> load from the *same origin* the app runs on: YouTube honours domain-restricted embedding, and
> results from a different host (e.g. `127.0.0.1`) are not representative. Every other path under
> `tools/`, `data/`, `lib/`, `tests/`, `db/`, `docs/` and `vendor/` is still forbidden.

---

## Tech stack (100% free & open source)

| Layer     | Technology |
|-----------|------------|
| Frontend  | HTML5, CSS3, vanilla JavaScript (no build step, no framework) |
| Player    | YouTube IFrame Player API |
| Backend   | PHP 8 (works with PHP 7.4+) |
| Database  | **None** — bundled JSON/PHP files in `data/` (no MySQL/MariaDB needed) |
| Fonts     | Google Fonts (Mukta + Tiro Devanagari Hindi + Noto Sans Gujarati) – optional, site works without them |

## Folder structure

```
bhakti-sagar/
├── index.php              # main page (responsive UI)
├── config.php             # environment overrides (site URL, timezone)
├── api/
│   └── index.php          # JSON API: suggest + live + health  (file-only, no database)
├── data/
│   ├── catalog.php        # single source of truth: 59 tracks, slots, 17 daily shlokas
│   ├── day_rules.php      # वार / तिथि / त्योहार → track rules (49 rules)
│   ├── jyotirlingas.php   # the 12 Jyotirlingas + their YouTube LIVE darshan ids
│   ├── live_channels.php  # extra live streams (Live Ganga Aarti – Rishikesh)
│   ├── locations.json     # city registry for location-aware panchang
│   ├── panchang.json      # generated permanent dataset: 2026-01-01 → 2028-12-31
│   └── live-cache/        # 5-min cache of resolved YouTube live ids (runtime)
├── tools/
│   ├── generate-panchang.mjs  # regenerates data/panchang.json
│   ├── search-youtube.mjs     # search YouTube for candidate videos (id/title/channel)
│   ├── oembed-check.mjs       # verify ids exist + title/channel via oEmbed
│   ├── verify-player.mjs      # verify videos actually PLAY in an embedded player (headless Edge)
│   ├── live-check.mjs         # is a stream LIVE / scheduled / not live right now?
│   ├── player-check.html      # local harness page used by verify-player.mjs
│   ├── ui-check.mjs           # headless UI assertions (renders/auto-advance checks)
│   └── package.json           # depends on @ishubhamx/panchangam-js (MIT)
└── assets/
    ├── css/style.css      # mobile-first styling
    └── js/app.js          # clock, filters, panchang UI, suggestions, YouTube player, queue
```

## Quick start (XAMPP on Windows)

1. Copy the `bhakti-sagar` folder into `C:\xampp\htdocs\`.
2. Open the **XAMPP Control Panel** and start **Apache** — MySQL is **not** needed.
3. Open the site: **http://localhost/bhakti-sagar/**

### No XAMPP? Use PHP's built-in server

```bash
cd bhakti-sagar
php -S 127.0.0.1:8080        # then browse http://127.0.0.1:8080/
```

## Configuration

Works with zero configuration. Optional environment override:

```
BHAKTI_SITE_URL   public origin for canonical URLs / Open Graph / sitemap
                  (default: derived from the request — works on localhost)
```

> There are no database settings any more: the site reads only the bundled files in `data/`.
> (Older checkouts had `BHAKTI_DB_*` variables and a `db/seed.php` seeder — both are gone.)

## API

| Endpoint | Description |
|----------|-------------|
| `api/?action=suggest` | Full payload: time slots, tracks, current slot (computed in IST), shloka of the day, `panchang`, `day_matches` and the **cached** live-darshan list — answers in ~20–50 ms |
| `api/?action=suggest&date=2026-11-08` | Same, but pins the panchang day (preview/testing) |
| `api/?action=live` | Phase 2 (fired by the page in the background): re-checks stale YouTube live ids **in parallel** and returns the fresh darshan list |
| `api/?action=health` | `{ ok, db, source, php }` – `db` is always `false`, `source` is always `files` |

Example:

```bash
curl "http://localhost/bhakti-sagar/api/?action=suggest"
```

## How suggestions work

The day is split into six traditional time windows; the API/UI pick the window from the
current IST time and show tracks tagged for it (you can also switch windows or choose
"सभी समय"):

| Key | Window | Hindi label |
|-----|--------|-------------|
| `brahma` | 04:00 – 06:00 | ब्रह्म मुहूर्त |
| `pratah` | 06:00 – 11:00 | प्रातः काल |
| `divas` | 11:00 – 16:00 | दिवस |
| `sandhya` | 16:00 – 19:00 | संध्या समय |
| `aarti` | 19:00 – 21:00 | संध्या आरती |
| `ratri` | 21:00 – 04:00 | रात्रि |

Each track also has a `type`: `shloka`, `bhajan` or `aarti`, plus a rotating
**आज का श्लोक** (daily shloka with meaning).

## Panchang-based suggestions (आज विशेष)

On top of the time windows, the API matches three kinds of **day rules**
(`data/day_rules.php`, priority high → low):

| Type | Matches on | Priority | Example |
|------|-----------|----------|---------|
| `festival` | today's festival slug (substring) | 3 | `diwali` → लक्ष्मी/गणेश आरतियाँ |
| `tithi` | today's udaya tithi number group | 2 | `ekadashi` = 11 & 26 → कृष्ण/विष्णु भजन |
| `var` | weekday | 1 | `mon` → शिव आराधना |

The UI shows:

- a **पंचांग strip** (वार · तिथि · नक्षत्र · सूर्योदय · सूर्यास्त) with festival chips ("आज के पर्व");
- an **आज विशेष** section listing the matched rules with the reason ("नियम") and the deduplicated
  tracks in priority order, playable with one tap;
- an `आज विशेष` tag on those tracks inside the normal grid.

### Where the panchang data comes from

`data/panchang.json` (2026-01-01 → 2028-12-31, 1096 days) is generated once with the open-source
**[@ishubhamx/panchangam-js](https://github.com/ishubhamx/Hindu-Panchangam-Legal)** engine (MIT,
pure JavaScript, Drik Ganita calculations) and stores, per day: weekday, tithi (1–30) + paksha,
nakshatra, sunrise/sunset (IST) and 200+ festival slugs with Hindi names. The API reads this file
directly on every request (it is small and parses in a few milliseconds), so panchang works with
or without any database.

Regenerate or extend the range (Node.js required):

```bash
cd tools
npm install
node generate-panchang.mjs 2026-01-01 2029-12-31     # writes ../data/panchang.json
```

The location used for sunrise/sunset is New Delhi by default — change `LOCATION` in
`tools/generate-panchang.mjs` and regenerate for another city.

## Adding / editing tracks

1. Open `data/catalog.php` and add an entry to `$tracks`:

```php
[
    'slug' => 'unique-slug',
    'title_hi' => 'गीत का नाम',
    'title_en' => 'Track name',
    'title_gu' => 'ગીતનું નામ',            // Gujarati title (falls back to title_hi if empty)
    'type' => 'bhajan',                 // shloka | bhajan | aarti
    'deity' => 'श्री कृष्ण',
    'singer' => 'गायक का नाम',
    'youtube_id' => 'dQw4w9WgXcQ',       // 11-char id from the watch URL
    'slots' => 'pratah,divas,ratri',     // any of the 6 slot keys
    'tags' => 'krishna,bhajan',
    'blurb' => 'छोटा विवरण।',
    'sort_order' => 200,
],
```

2. Verify the video before storing it:

```bash
cd tools
node oembed-check.mjs dQw4w9WgXcQ                       # exists? title/channel match?
node verify-player.mjs dQw4w9WgXcQ                      # actually plays in the embed player?
```

`verify-player.mjs` opens the local `player-check.html` harness in headless Edge and waits for the
YouTube IFrame API to report the PLAYING state — a video only belongs in the catalogue if it plays.

That's it — `data/catalog.php` **is** the catalogue; the API reads it directly on every request,
so there is no import/seed step and changes take effect on the next page load.

## Adding / editing day rules

Open `data/day_rules.php` and append an entry to `$rules`:

```php
[
    'type' => 'tithi',          // var | tithi | festival
    'match' => 'pradosh',       // var key (mon..sun) | tithi group | festival slug substring
    'priority' => 2,            // festival=3, tithi=2, var=1
    'badge_hi' => 'प्रदोष काल – शिव पूजा',
    'note_hi' => 'कारण (दिखाया जाएगा)।',
    'tracks' => ['om-jai-shiv-omkara', 'shiv-amritwani'],
],
```

Tithi groups (`ekadashi`, `pradosh`, `purnima`, …) are defined in the same file under
`tithi_groups`. The API reads `data/day_rules.php` directly, so the rules apply on the next
page load — no import step.

## Adding a Jyotirlinga live darshan

`data/jyotirlingas.php` lists all twelve Jyotirlingas in traditional order. Entries with a
`youtube_id` render on the home page as a live-darshan card; entries with `youtube_id => null`
are still returned by the API but stay hidden until a stream is found.

Only **live** streams belong here — recorded darshan videos are not acceptable. Verify before
storing:

```bash
node tools/live-check.mjs WY5LoCD2vPg          # LIVE / SCHEDULED / NOT_LIVE right now
node tools/verify-player.mjs WY5LoCD2vPg       # reaches PLAYING from the app origin
```

Then fill `channel` and `verified_on`. The API reads the file directly, so there is nothing to
import.

## Testing (Playwright)

```bash
cd tests
npm install
npx playwright test          # runs the full suite against http://localhost/bhakti-sagar/
```

- 89 tests in `tests/specs/`: API (health, date-pinned day rules, catalogue integrity,
  weekday → track wiring, shloka/slot invariants, Jyotirlinga live ids), home UI (filters,
  chip counts for every slot × type, search, empty-state, cache-busting, quick links/footer
  links, **text-size control**), date deep-links/आज विशेष, ज्योतिर्लिंग live darshan (cards,
  **LIVE-only server-side resolution**, queue hand-off, muted
  autoplay + state-tracking pause/play icons + sound toggle, /en), the player
  (orange pause state, play→pause→resume icon cycle, queue/next/prev, special cards, mobile
  mini-bar, auto-advance), location-aware panchang, routing/SEO + robots/sitemap (including the
  301 alias redirects), i18n (hi/en/sa/gu), lyrics/track pages, and a QA audit
  (console/network errors, link integrity, accessibility, content coverage, performance budget).
  See `docs/qa-report-2026-10-19.md`.
- Report is saved automatically:
  - HTML: `tests/playwright-report/index.html` (open in a browser)
  - JSON: `tests/playwright-report/results.json`
- Uses the installed system Edge (`channel: 'msedge'`) – no browser download needed.

## Domain-expert verification report (printable PDF)

```bash
php tools/generate-report.php        # → docs/bhakti-sagar-domain-verification.html
# then print to PDF (headless Edge), or simply open the HTML and Ctrl+P
```

`docs/bhakti-sagar-domain-verification.pdf` (A4, ~19 pages, Devanagari font embedded) lists,
with a tick-box per row: daily shlokas, all tracks by type (श्लोक/भजन/आरती), day-wise rules
(वार / तिथि-व्रत / त्योहार with real 2026–27 dates) and the time-slot groups.

## Deploying to a cPanel / shared host

The site is **100% file-based — no MySQL, no Composer on the server**. Everything you need to
upload fits in one zip.

1. **Requirements**: PHP 8.0+ (any 8.x works), Apache with `mod_rewrite`, and a writable `data/`
   directory. No database, no Node.js on the server.
2. **Build the upload zip** (on your dev machine):

   ```powershell
   # from the project root — stages the deployable files, then zips them
   # with forward-slash paths (Compress-Archive flattens the tree on some
   # PowerShell versions; CreateFromDirectory writes backslashes — both
   # break extraction on a Linux/cPanel host, so entries are added manually).
   $exclude = @('.git','tests','tools','node_modules','docs')
   $stage  = "$env:TEMP\bhakti-sagar-stage"
   if (Test-Path $stage) { Remove-Item $stage -Recurse -Force }
   New-Item -ItemType Directory $stage | Out-Null
   Get-ChildItem -Recurse -File | ForEach-Object {
     $rel = $_.FullName.Replace("$PWD\","")
     if (($exclude | Where-Object { $rel -like "$_*" }).Count) { return }
     if ($rel -like 'data\live-cache\*' -or $rel -eq 'data\visits.txt') { return }
     $dest = Join-Path $stage $rel
     New-Item -ItemType Directory (Split-Path $dest -Parent) -Force | Out-Null
     Copy-Item $_.FullName $dest
   }
   Add-Type -AssemblyName System.IO.Compression, System.IO.Compression.FileSystem
   $out = "$PWD\..\bhakti-sagar-deploy.zip"
   if (Test-Path $out) { Remove-Item $out -Force }
   $fs  = [IO.File]::Open($out, [IO.FileMode]::Create)
   $zip = New-Object IO.Compression.ZipArchive($fs, [IO.Compression.ZipArchiveMode]::Create)
   $root = (Resolve-Path $stage).Path
   Get-ChildItem $stage -Recurse -File | ForEach-Object {
     $rel = $_.FullName.Substring($root.Length + 1).Replace('\','/')
     [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $rel) | Out-Null
   }
   $zip.Dispose(); $fs.Dispose()
   Remove-Item $stage -Recurse -Force
   ```

   The zip must contain `index.php`, `.htaccess`, `LICENSE`, `README.md`, and the `api/`,
   `assets/`, `data/`, `i18n/`, `lib/` folders — each entry keeping its folder path with
   forward slashes. (`data/visits.txt` and `data/live-cache/` are deliberately excluded so
   the server starts with a fresh counter and an empty live cache.)
3. **Upload**: cPanel → **File Manager** → `public_html` (or a subfolder) → **Upload** the zip →
   **Extract** it there. Make sure `.htaccess` was included (cPanel hides dotfiles — enable
   *Settings → Show Hidden Files* if you need to check).
4. **Permissions**: the web server must be able to write `data/` (for the live-darshan cache and
   the visit counter):

   ```
   chmod 755 data/          # or 775 if the host requires group-write
   touch data/visits.txt && chmod 664 data/visits.txt   # optional seed
   ```

   If `data/` isn't writable the site still works — it just can't cache live streams or count
   visits (the footer then falls back to a per-browser count).
5. **Pin the origin** (recommended): in `config.php` or via an environment variable set in
   cPanel → *MultiPHP Manager* / `.htaccess` `SetEnv`:

   ```
   BHAKTI_SITE_URL=https://yourdomain.com
   ```

   This pins canonical/Open Graph/sitemap URLs to your real domain instead of trusting the
   `Host` header (an OWASP A03/A05 hardening step already built in).
6. **`.htaccess` / AllowOverride**: the shipped `.htaccess` needs `AllowOverride FileInfo` (most
   cPanel hosts enable this by default). If URLs 404 or files return 403 unexpectedly, ask your
   host to confirm `AllowOverride All` for `public_html`. `mod_rewrite`, `mod_headers`,
   `mod_expires` and `mod_deflate` should be enabled (standard on cPanel); the file degrades
   gracefully if any is missing.
7. **HTTPS**: after upload, run **cPanel → SSL/TLS Status → Run AutoSSL**, then verify the site
   loads on `https://` — the HSTS header and secure cookies only take effect over HTTPS.
8. **Smoke test**: visit `/`, `/en`, `/api/?action=suggest` (should return JSON in <100 ms),
   `/robots.txt`, `/sitemap.xml`. Then check the footer shows *"Total visits: 1 · © …"*.

## License & credits

- **Code**: © 2026 Bhakti Sagar project authors. **All rights reserved** — see [`LICENSE`](LICENSE).
  No reuse, modification or redistribution without written permission.
- **Panchang engine**: [`@ishubhamx/panchangam-js`](https://github.com/ishubhamx/Hindu-Panchangam-Legal)
  (MIT) generates `data/panchang.json` at build time; its license is recorded in
  `data/panchang.json → meta.engine_license`.
- **Fonts**: Mukta, Noto Sans Gujarati and Tiro Devanagari Hindi via Google Fonts —
  SIL Open Font License 1.1 (not bundled; loaded from fonts.googleapis.com).
- **Audio/video content**: all songs, bhajans, aartis and live darshan streams belong to their
  respective YouTube channels (T-Series Bhakti Sagar, Shemaroo Bhakti, Rajshri Soul, temple
  channels, Parmarth Niketan, …). This site only embeds them through the official YouTube
  player under the [YouTube ToS](https://www.youtube.com/t/terms).
- **Trademark note**: temple and channel names are used descriptively to identify the streams;
  no affiliation or endorsement is implied.

## Notes

- The play queue **auto-advances**: when a video ends, the next track starts automatically; if a
  video errors (removed/blocked), the player skips to the next one instead of stopping.
- Videos are embedded from their official channels (T-Series Bhakti Sagar, Shemaroo Bhakti,
  Rajshri Soul, etc.). All content rights belong to their respective owners; this app only
  embeds them via the official YouTube player.
- No user accounts, no analytics, no cookies — only an aggregate page-view counter
  (one number in `data/visits.txt`, shown as "Total visits" in the footer; no personal
  data is stored).
- Works offline-ish: the whole API is file-based, so it keeps answering even when the network is
  down; if `action=live` cannot reach YouTube the previously cached darshan cards simply stay
  on screen (and a retry button appears only if the API itself is unreachable).
- **Jyotirlinga live resolution** (`lib/live.php`) is **two-phase**:
  - *phase 1* — `action=suggest` only reads `data/live-cache/<channelId>.json` (~0 ms). Stale
    values are still served (stale-while-revalidate); ids older than 24 h are never served;
  - *phase 2* — the browser fires `action=live` right after the page has painted. The server
    re-checks only the stale/missing channels, **all in parallel** with `curl_multi` (gzip,
    ~1 s for the whole batch instead of ~18 s serially), writes the cache and returns the list;
    `app.js` re-renders the section only if the live set actually changed, so the autoplaying
    previews are never restarted needlessly.
  A channel whose `/live` page has no `watch?v=` canonical link and no `"isLive":true` marker is
  cached as "not live" for 5 minutes; a timed-out check never overwrites a good cached value.
  To re-verify a stream manually: `node tools/live-check.mjs <id>`; to embed-verify:
  `node tools/verify-player.mjs <id>`.
- **Elderly-friendly UX**: top-bar text-size button (100% → 112% → 125%), all tap targets ≥48 px,
  font-size floor ~0.8 rem, improved contrast (`--ink-soft` darkened), global focus ring.
