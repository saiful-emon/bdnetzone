# Net Zone Website — Install Guide

Your complete new website lives in this `website-build` folder:

| Item | What it is |
|---|---|
| `preview/` | **Instant preview** — the full site as plain HTML. Double-click `preview/index.html` to browse it right now, no server needed. |
| `netzone-theme.zip` | The **WordPress theme** — upload this to WordPress and the whole site is live. |
| `wordpress-theme/blog-posts/` | 3 ready-to-paste Bengali blog posts. |
| `wordpress-theme/netzone/` | Unzipped copy of the theme (for editing). |
| `_src/` | Source files + build scripts (only needed if you want to regenerate the preview later). |

**👀 Start here: open `preview/index.html` in your browser to see everything — homepage slideshow, 3D scroll effects, pricing, coverage checker, bKash pay-bill page, all 11 pages.**

---

## Part 1 — Install WordPress (once)

1. cPanel → **Softaculous Apps Installer** → WordPress → install on `bdnetzone.com`.
2. Log in at `bdnetzone.com/wp-admin`.

## Part 2 — Install the theme (5 minutes)

1. **Appearance → Themes → Add New → Upload Theme** → choose `netzone-theme.zip` → Install → **Activate**.
2. **Settings → Permalinks** → select **"Post name"** → Save. *(Required — the menu links use clean URLs.)*

## Part 3 — Create the pages (10 minutes)

Create these pages (**Pages → Add New**). The **slug must match exactly** — the design attaches to the slug automatically. Leave the content empty; the theme carries the full design.

| Page title (suggested) | Slug (URL) — must match |
|---|---|
| হোম | `home` |
| প্যাকেজ | `packages` |
| কভারেজ এরিয়া | `coverage` |
| পে বিল | `pay-bill` |
| সাপোর্ট | `support` |
| আমাদের সম্পর্কে | `about` |
| যোগাযোগ | `contact` |
| স্পিড টেস্ট | `speed-test` |
| স্পিড ক্যালকুলেটর | `speed-calculator` |
| ব্লগ | `blog` |

> To set a slug: in the page editor, right sidebar → **URL** → edit the last part.

Then: **Settings → Reading** → "Your homepage displays" → **A static page** → Homepage = **হোম**, Posts page = **ব্লগ** → Save.

## Part 4 — Set your real numbers ⚠️ IMPORTANT

**Appearance → Customize → "Net Zone তথ্য (Contact & bKash)"**

- **bKash মার্চেন্ট নম্বর** — pre-filled with `01339-334256`. Verify it once here.
- Support / General / Accounts phone numbers (pre-filled with your current ones — verify).
- Email, address, WhatsApp number, Facebook page URL.

One change here updates the header, footer, pay-bill page, contact page — everywhere, instantly.

## Part 5 — Add the 12 blog posts (30 minutes)

For each file in `wordpress-theme/blog-posts/`:

1. **Posts → Add New** → copy the title from the top of the file.
2. In the editor menu (⋮ top-right) → **Code editor** → paste the file's HTML.
3. Set the **category** named at the top of the file (create it the first time).
4. Publish. (Optional: add a featured image — posts without one get an automatic branded gradient.)

Delete the default "Hello world!" post.

## Part 6 — Contact form email

The contact form is built into the theme (no plugin needed) and emails the **admin email** (Settings → General). Shared-hosting email often lands in spam, so:

1. Install **WP Mail SMTP** plugin and connect your email.
2. Send yourself a test from the যোগাযোগ page and confirm it arrives.

## Recommended plugins (all free)

- **Rank Math SEO** — adds meta descriptions & sitemaps (the theme already outputs titles + LocalBusiness schema).
- **LiteSpeed Cache** (or WP Super Cache) — speed.
- **UpdraftPlus** — backups. Set up **before** editing anything else.
- **WP Mail SMTP** — reliable form emails (Part 6).

---

## ✅ Before-launch checklist

- [ ] bKash merchant number (01339-334256) verified in Customizer (Part 4)
- [ ] All 3 phone numbers verified
- [ ] Facebook URL set (footer icon currently points nowhere)
- [ ] Testimonials on the homepage replaced with real customer quotes (see below)
- [ ] Contact form test email received
- [ ] SSL enabled (cPanel → Let's Encrypt) — do this before launch
- [ ] Open the site on a phone: check the bottom quick-bar, hero swipe, coverage checker
- [ ] Prices double-checked: the site shows your official BTRC "one country, one rate" chart (9 packages, 20 Mbps ৳400 → 200 Mbps ৳2,000) as submitted for both thana licences
- [ ] Upload the BTRC tariff PDF (Media → Add New) and, if you like, link the "BTRC Approved Tariff" buttons to it

## Where to edit things later

All in **Appearance → Theme File Editor** (or via FTP), inside the `netzone` theme:

| What | File |
|---|---|
| Homepage hero slides, pricing rows, testimonials | `front-page.php` |
| Full package cards & comparison table | `page-packages.php` |
| Coverage area chips | `page-coverage.php` |
| Coverage-checker area lists (covered / expanding) | `assets/js/main.js` → `covered` & `expanding` arrays |
| bKash steps & FAQ | `page-pay-bill.php` |
| Speed test / speed calculator | `page-speed-test.php` / `page-speed-calculator.php` (logic sits in the inline script at the bottom of each) |
| Colors & styling | `assets/css/main.css` (brand green: `--green:#47BA3D`) |

**Testimonials:** search `গ্রাহকদের কথা` in `front-page.php` — three quote cards are marked there. Swap in real quotes before launch.

## Quick deploy to Vercel (temporary hosting, no WordPress)

The `preview/` folder is a complete static site (a `vercel.json` is already inside). Two ways:

**Option A — Vercel CLI** (needs Node.js from nodejs.org):
```
cd C:\Users\Fast\Downloads\netzone-website-package\website-build\preview
npx vercel          (login when the browser opens, accept the defaults)
npx vercel --prod   (production URL)
```

**Option B — no installs (GitHub web upload):**
1. github.com → New repository (e.g. `netzone-site`) → "uploading an existing file" → drag everything **inside** `preview/` (index.html, the other .html files, `assets/`, `vercel.json`) → Commit.
2. vercel.com → Continue with GitHub → Add New → Project → Import `netzone-site` → Framework preset **Other** → Deploy.

You'll get `something.vercel.app` to share. Later you can attach `bdnetzone.com` under Project → Settings → Domains (that replaces your current site, so only when ready). Note: the Vercel copy shows the placeholder bKash number and sends contact-form messages via the visitor's email app — the WordPress version is the one with the server-side form.

## Notes

- The theme is Bengali-first (Hind Siliguri font) with English tech terms, exactly matching your UVP: **সবচেয়ে বেশি স্পিড সবচেয়ে কম খরচে** — it runs as a marquee band under the hero.
- The 4 BTRC packages (5/10/20/40 Mbps @ ৳400/500/800/1200) cite the official memo number on the packages page. Premium tiers (50–250 Mbps) sit in their own tab.
- 3D effects automatically switch off for users with "reduce motion" enabled, and heavy tilt effects are disabled on touch devices — mobile stays fast.
