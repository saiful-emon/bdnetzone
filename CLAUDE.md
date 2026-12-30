# Net Zone — bdnetzone.com

WordPress site for **M/s. Net Zone**, a BTRC-licensed residential ISP in Sreenagar
and Sirajdikhan upazilas, Munshiganj, Bangladesh. Operating since 2015.

Owner: Saiful. Non-developer. Keep explanations plain and name exact menu paths
when asking him to do something in WordPress or cPanel.

---

## 1. The one rule that matters

**Never hand-edit files in `theme/netzone/`. They are generated.**

Edit the source, then rebuild:

```bash
cd src
python3 build.py      # src/bodies/*.html + preview/index.html -> preview/*.html
python3 wp_build.py   # preview + src/bodies            -> theme/netzone/*.php
```

Both scripts are idempotent. Running them must leave `theme/netzone/` byte-identical
unless you actually changed a source file. If a theme file changes unexpectedly,
something upstream drifted — investigate before committing.

### Where to edit what

| To change | Edit this |
|---|---|
| Homepage content (hero slides, pricing rows, stats, testimonials, tools teaser) | `preview/index.html` |
| **Header, nav, topbar, footer** (every page) | `preview/index.html` — build scripts split this file on the `HERO` and `FOOTER` comment markers and reuse those halves for all pages |
| Any inner page body | `src/bodies/<page>.html` |
| Page titles / meta descriptions | the `PAGES` dict in `src/build.py` |
| Styles | `preview/assets/css/main.css` |
| JS (scroll effects, slider, coverage checker, tabs) | `preview/assets/js/main.js` |
| WordPress plumbing (Customizer fields, contact form handler, enqueues) | `theme/netzone/functions.php` — this one IS hand-edited, `wp_build.py` does not generate it |

`preview/index.html` is both a built page and the template source for every other
page. That is the main footgun in this repo.

---

## 2. Repo map

```
src/            build pipeline — bodies/ holds per-page body HTML
theme/netzone/  the deployable WordPress theme (generated, except functions.php)
preview/        static build of all 22 pages; also the header/footer source
content/blog-posts/  88 blog posts (HTML) + CALENDAR-2027.md; 23-88 are scheduled in WordPress
docs/           install guide + WordPress owner's manual (.docx)
```

---

## 3. How changes reach the live site

**Auto-deploy is live and verified working as of 4 December 2026.**

Push to `main` → GitHub Action (`.github/workflows/deploy.yml`) uploads
`theme/netzone/` to the server over FTPS → live in about 15 seconds.

The Action only fires when files under `theme/netzone/` change, so rebuild and
commit the generated theme, not just the source.

Setup already done, do not redo it:
- A deploy-only FTP account exists in cPanel, scoped to the theme folder, so the
  credential cannot touch anything else on the server.
- Four GitHub repository secrets are set: `FTP_SERVER`, `FTP_USERNAME`,
  `FTP_PASSWORD`, `FTP_SERVER_DIR` (which is `./`).
- `FTP_SERVER` must be `bdnetzone.com`. There is no `ftp.bdnetzone.com` DNS
  record, so the hostname cPanel suggests does not resolve. This cost an hour
  once already.

The repo lives locally at `C:\Users\Fast\Downloads\netzone-website-package\bdnetzone`.

Hosting is **cPanel** (Softaculous stack: JetBackup, Backuply, Pagelayer,
Loginizer, SiteSEO, SpeedyCache). Not Hostinger — his other sites are, this one
is not, and it cannot be moved.

**After any deploy, SpeedyCache must be purged** or the change will not show.
wp-admin → SpeedyCache → Purge All Cache.

### What git does NOT control

Blog posts, pages, menus, comments, media and Customizer values live in the
WordPress database. They cannot be pushed through git. Blog posts can be pasted
by hand in wp-admin → Posts → Add New, or created and scheduled from a Claude
session through the WordPress REST API (`/wp-json/wp/v2/posts`, `status: "future"`,
`date_gmt`). The REST login is a WordPress Application Password saved as a network
secret on the cloud environment, never in this repo. Posts 13 to 22 were scheduled
this way in December 2026: twice a week (Sun and Wed, 10:00 Bangladesh time, which
is 04:00 UTC) from 27 Dec 2026 to 27 Jan 2027. Post categories now exist in
WordPress, and all 22 posts are filed in them (Dec 2026). Posts 23 to 88 (66 posts)
are scheduled the same way for Feb to Dec 2027: six a month on the 1st, 6th, 11th,
16th, 21st and 26th at 10:00 Bangladesh time (set in December 2026). The plan is in
`content/blog-posts/CALENDAR-2027.md`. To edit a scheduled post, change it in wp-admin
(Posts, filter "Scheduled"); editing the repo file does not update WordPress. Contact details and the bKash number are edited in
Appearance → Customize → "Net Zone তথ্য", never in code.

---

## 4. Business facts (verify before changing any of these)

### BTRC "এক দেশ, এক রেট" tariff — 9 packages, this is the official chart

| Package | Speed | Price/month |
|---|---|---|
| স্টার্টার | 20 Mbps | ৳400 |
| বেসিক | 30 Mbps | ৳500 |
| স্ট্যান্ডার্ড ⭐ | 50 Mbps | ৳600 |
| সিলভার | 60 Mbps | ৳700 |
| গোল্ড | 80 Mbps | ৳800 |
| প্লাটিনাম ⭐ | 100 Mbps | ৳1000 |
| ডায়মন্ড | 130 Mbps | ৳1200 |
| স্যাফায়ার | 150 Mbps | ৳1500 |
| স্টার | 200 Mbps | ৳2000 |

Contention ratio 1:8. Free installation on all tiers. Same rate nationwide.
A per-Mbps column was removed from the comparison table in Dec 2026 — do not
reintroduce it.

Prices appear in four places. Change all of them together:
`preview/index.html`, `src/bodies/packages.html`,
`src/bodies/speed-calculator.html` (the `LADDER` array), and the footer links in
`preview/index.html`.

### Licences

BTRC-licensed for two thanas, both issued 08/11/2022:
- Sreenagar: ১৪.৩২.০০০০.৭০২.৪৭.৪৩২.২১.৪২৫
- Sirajdikhan: ১৪.৩২.০০০০.৭০২.৪৭.৪৩২.২১.৪২৬

### Downtime rule (BTRC, applied automatically)

5+ days down → pay 50% · 10+ days → 25% · 15+ days → free month.

### Coverage

**Sreenagar — active:** হাসাড়া, শ্রীনগর সদর, শ্রীনগর বাজার, লস্করপুর, আলমপুর, বাড়ৈখালী, সাতগাঁও
**Sreenagar — expanding:** ষোলঘর, ভাগ্যকুল, রাঢ়িখাল, কোলাপাড়া, আটপাড়া, কুকুটিয়া, তন্তর, পাটাভোগ
**Sirajdikhan — active:** সিরাজদিখান সদর, ইছাপুরা, মালখানগর
**Sirajdikhan — expanding:** শেখরনগর, রাজানগর, কেয়াইন, বাসাইল, বালুচর, রশুনিয়া, লতব্দী, মধ্যপাড়া, চিত্রকোট, জৈনসার, বয়রাগাদি

Coverage lives in two places and both must agree: the chips in
`src/bodies/coverage.html` and the `covered` / `expanding` arrays in
`preview/assets/js/main.js` (which need both Bengali and English spellings).

### Contact

Support 24/7 +880 1921-046247 · General +880 1797-570256 · Accounts +880 1859-664230
Email Iftakhyrul@bdnetzone.com · Address হাসাড়া, শ্রীনগর, মুন্সীগঞ্জ

**Bill payment (changed Dec 2026): Bangla QR is the primary method.** It is a BRAC Bank
Bangla QR: merchant name `M/S NET ZONE`, merchant ID **9006019903946601** (the ID bKash shows
on the receipt; it is inside the QR), terminal 86079453. The printed sheet also shows a BRAC
Bank merchant ID 460000000079453, which apps do not show; the site does not use it. Customers
pay from any Bangla QR app and type their customer ID in the reference. The QR image is
`preview/assets/img/netzone-bangla-qr.png`, regenerated from the decoded payload and verified to
decode identically. The old bKash merchant number **01339-334256** stays on the Pay Bill page
as a backup until the owner confirms whether it still works.

All of these, plus the QR merchant ID (`qr_merchant_id`) and an optional uploaded QR image
(`qr_image`, read through `nz_qr_url()`), are Customizer-driven in the theme (`nz_opt()` / `nz_tel()`), so the
PHP must never hardcode them. The static `preview/` build does hardcode them,
which is expected.

---

## 5. Design system

Brand green `#47BA3D` (`--green`), lighter `#6BE05A`, dark `#2f8f27`.
Dark sections on `#0B0F0D`; light sections use the `.on-paper` class.
Fonts: Hind Siliguri for Bengali (class `bn`), Manrope for Latin.
Logo: the official Net Zone logo (thick tilted dish ring + "A"-shaped needle, grey "Net",
green "Zone", logo green `#70BD55`, grey `#A0948F`), rebuilt as vector shapes in Dec 2026 from
the owner's logo file. The header and footer use a horizontal version, inlined in
`preview/index.html`. Master files (stacked, horizontal, icon, PNG exports) are in `docs/brand/`.
The wordmark is Crimson Text converted to outlines, so it needs no web font.

3D scroll effects are home-grown: `data-fx` attributes with an IntersectionObserver,
`data-depth` parallax, `.tilt` cards. All of it degrades correctly under
`prefers-reduced-motion` and tilt is disabled on touch devices.

Bengali-first copy with English technical terms. **No em dashes anywhere** —
use commas, colons or full stops.

---

## 6. Gotchas

- The repo is **public**. Never commit credentials. FTP details belong in GitHub Secrets.
- `theme/netzone/functions.php` is hand-written and NOT regenerated. `wp_build.py` will not touch it, but do not let a refactor overwrite it.
- The speed test calls Cloudflare's public endpoints from the browser. No API key, nothing to configure.
- The contact form posts to `admin-post.php` with a nonce and a honeypot, and emails the WordPress admin address. It needs the WP Mail SMTP plugin configured or mail lands in spam.
- Page templates attach by slug. The WordPress pages must keep the slugs `home`, `packages`, `coverage`, `pay-bill`, `support`, `about`, `contact`, `speed-test`, `speed-calculator`, `blog`.
- Permalinks must stay on "Post name".
- Vercel serves a static mirror from this repo. After the restructure its Root Directory needs to be `preview`, or the project should be deleted since WordPress is live.

---

## 7. Project history

- **Built in 2026** across several sessions: 22 pages, Bengali-first, custom 3D
  scroll effects, a coverage checker, a speed test and a speed calculator.
- **Packages were corrected twice.** An early draft used ceiling prices from a
  general BTRC notice; the real chart came from Net Zone's own approved tariff
  letters for both thanas. The nine-tier chart in section 4 is the correct one.
- **Sirajdikhan was added later**, alongside the correction from "5+ years" to
  "since 2015", after the owner supplied both licence letters.
- **December 2026:** the GitHub repo held a stale, broken July static export.
  It was replaced with this full project source. Auto-deploy was then set up
  and its first run shipped the per-Mbps column removal, which had been sitting
  undeployed.

## 8. Known next steps

- UI repolish is wanted: replace the IntersectionObserver reveals with CSS scroll-driven animations, fix the render-blocking Google Fonts load, tighten mobile spacing and tap targets, improve focus states and contrast.
- Three testimonials on the homepage are still placeholders and need real customer quotes.
- Four spam comments were pending in wp-admin as of Sep 2026.
