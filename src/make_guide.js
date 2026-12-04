// Net Zone — WordPress Launch & Owner's Manual (.docx)
const {
  Document, Packer, Paragraph, TextRun, HeadingLevel, AlignmentType,
  Table, TableRow, TableCell, WidthType, ShadingType, BorderStyle,
  LevelFormat, PageNumber, Footer
} = require("docx");
const fs = require("fs");

const GREEN = "2F8F27", DARK = "15221A", MUT = "5B6E60";

const p = (text, opts = {}) => new Paragraph({
  spacing: { after: 140, line: 300 },
  ...opts.para,
  children: Array.isArray(text) ? text : [new TextRun({ text, size: 22, color: DARK, ...opts })],
});
const b = (t) => new TextRun({ text: t, bold: true, size: 22, color: DARK });
const r = (t) => new TextRun({ text: t, size: 22, color: DARK });
const code = (t) => new TextRun({ text: t, size: 20, font: "Consolas", color: "8E2455" });
const h1 = (t) => new Paragraph({ heading: HeadingLevel.HEADING_1, spacing: { before: 360, after: 160 }, children: [new TextRun({ text: t, bold: true, size: 32, color: GREEN })] });
const h2 = (t) => new Paragraph({ heading: HeadingLevel.HEADING_2, spacing: { before: 260, after: 120 }, children: [new TextRun({ text: t, bold: true, size: 26, color: DARK })] });
const li = (runs, ref = "bullets") => new Paragraph({
  numbering: { reference: ref, level: 0 }, spacing: { after: 90, line: 290 },
  children: Array.isArray(runs) ? runs : [new TextRun({ text: runs, size: 22, color: DARK })],
});
const num = (runs) => li(runs, "steps");

const cell = (t, w, head = false) => new TableCell({
  width: { size: w, type: WidthType.DXA },
  shading: head ? { type: ShadingType.CLEAR, fill: "EFF8EE" } : undefined,
  margins: { top: 80, bottom: 80, left: 120, right: 120 },
  children: [new Paragraph({ children: [new TextRun({ text: t, size: 20, bold: head, color: DARK })] })],
});
const table = (widths, rows) => new Table({
  columnWidths: widths,
  width: { size: widths.reduce((a, c) => a + c, 0), type: WidthType.DXA },
  rows: rows.map((row, i) => new TableRow({ children: row.map((t, j) => cell(t, widths[j], i === 0)) })),
});
const gap = () => new Paragraph({ spacing: { after: 120 }, children: [] });

const doc = new Document({
  numbering: {
    config: [
      { reference: "bullets", levels: [{ level: 0, format: LevelFormat.BULLET, text: "•", alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 460, hanging: 230 } } } }] },
      { reference: "steps", levels: [{ level: 0, format: LevelFormat.DECIMAL, text: "%1.", alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 460, hanging: 300 } } } }] },
    ],
  },
  styles: { default: { document: { run: { font: "Calibri", size: 22 } } } },
  sections: [{
    properties: { page: { size: { width: 12240, height: 15840 }, margin: { top: 1200, bottom: 1200, left: 1300, right: 1300 } } },
    footers: { default: new Footer({ children: [new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ children: [PageNumber.CURRENT], size: 18, color: MUT })] })] }) },
    children: [
      new Paragraph({ spacing: { after: 60 }, children: [new TextRun({ text: "M/s. Net Zone — bdnetzone.com", size: 20, color: MUT })] }),
      new Paragraph({ spacing: { after: 100 }, children: [new TextRun({ text: "WordPress Launch Guide & Owner's Manual", bold: true, size: 44, color: DARK })] }),
      p("Everything in one place: how to put the new site live on WordPress, how to change anything yourself afterwards, and how to publish blog posts. Written for a non-developer. Keep this file.", { color: MUT, size: 22 }),

      h1("Part A — What you have"),
      p("Inside your netzone-website-package/website-build folder:"),
      table([2800, 6800], [
        ["Item", "What it is"],
        ["netzone-theme.zip", "The WordPress theme. This one file carries the whole design. You upload it once in Part B."],
        ["wordpress-theme/blog-posts/", "12 ready blog posts (post-1 … post-12). You paste these in Part D."],
        ["preview/", "The same site as plain HTML. Double-click index.html to preview offline. Not needed for WordPress."],
        ["vercel-upload/", "Flat files for the temporary Vercel hosting you're using now. Retires when WordPress goes live."],
        ["wordpress-theme/netzone/", "Unzipped copy of the theme, for reference when editing files later (Part E)."],
        ["INSTALL-GUIDE.md", "Short text version of the launch steps. This document replaces it in more detail."],
      ]),
      gap(),

      h1("Part B — Going live, step by step (one time)"),
      h2("B1. What you need first"),
      li([b("Hosting: "), r("any cPanel hosting with PHP 7.4+ and MySQL. Most Bangladeshi shared hosting (ExonHost, Hostever, XeonBD, etc.) qualifies. 2 GB plans are plenty.")]),
      li([b("Domain: "), r("you already own bdnetzone.com. If the new hosting is a different company than the old one, you'll point the domain's nameservers to the new hosting in B9.")]),
      li([b("The theme zip "), r("from this folder, and about 2 hours of calm time.")]),

      h2("B2. Install WordPress (5 minutes)"),
      num([r("Log in to cPanel (your hosting company gave you the link, usually "), code("bdnetzone.com/cpanel"), r(").")]),
      num([r("Find "), b("Softaculous Apps Installer"), r(" and click "), b("WordPress"), r(" → Install.")]),
      num([r("Choose the domain bdnetzone.com, leave \"In Directory\" EMPTY (very important — empty means the site lives at bdnetzone.com, not bdnetzone.com/wp).")]),
      num([r("Set Site Name: Net Zone. Set your admin username (not \"admin\") and a strong password. Save these in a safe place — this is your website's master key.")]),
      num([r("Install. You can now log in at "), code("bdnetzone.com/wp-admin"), r(" — this is your website's control room, called the WordPress dashboard.")]),

      h2("B3. Turn on SSL (the padlock)"),
      num("In cPanel find \"SSL/TLS Status\" or \"Let's Encrypt SSL\" and enable the free certificate for bdnetzone.com."),
      num([r("In WordPress: "), b("Settings → General"), r(" — make both URLs start with "), code("https://"), r(".")]),

      h2("B4. Upload and activate the theme (3 minutes)"),
      num([b("Appearance → Themes → Add New Theme → Upload Theme"), r(" → choose "), code("netzone-theme.zip"), r(" → Install Now → "), b("Activate"), r(".")]),
      num([b("Settings → Permalinks"), r(" → select "), b("Post name"), r(" → Save Changes. Required — the menu links use clean URLs like /packages/.")]),

      h2("B5. Create the 10 pages (10 minutes)"),
      p("The design attaches to pages by their slug (the URL part). Create each page via Pages → Add New, type the title, then in the right sidebar set the URL/slug exactly as below, and Publish. Leave the content area empty — the theme fills everything."),
      table([3000, 2600, 4000], [
        ["Page title", "Slug (must match)", "What appears"],
        ["হোম", "home", "Homepage with slideshow & pricing"],
        ["প্যাকেজ", "packages", "All 9 BTRC packages"],
        ["কভারেজ এরিয়া", "coverage", "Two-upazila tabs + checker"],
        ["পে বিল", "pay-bill", "bKash payment steps"],
        ["সাপোর্ট", "support", "Hotlines + FAQ"],
        ["আমাদের সম্পর্কে", "about", "Story + licences"],
        ["যোগাযোগ", "contact", "Contact info + working form"],
        ["স্পিড টেস্ট", "speed-test", "Live speed test tool"],
        ["স্পিড ক্যালকুলেটর", "speed-calculator", "Package calculator tool"],
        ["ব্লগ", "blog", "Blog listing"],
      ]),
      gap(),
      num([b("Settings → Reading"), r(" → \"Your homepage displays\" = "), b("A static page"), r(" → Homepage: হোম, Posts page: ব্লগ → Save. Now visit the site — the full design should be there.")]),

      h2("B6. Put in your real numbers (2 minutes)"),
      num([b("Appearance → Customize → \"Net Zone তথ্য (Contact & bKash)\""), r(".")]),
      num([r("Verify the pre-filled values: bKash merchant 01339-334256, the three phone numbers, email, address. Add your real "), b("Facebook page URL"), r(" (the footer icon uses it). Click Publish.")]),
      p("One change here updates the header, footer, pay-bill page and contact page everywhere at once. This is always the safest place to change contact details."),

      h2("B7. Make the contact form deliver email"),
      num([b("Plugins → Add New"), r(" → search "), b("WP Mail SMTP"), r(" → Install → Activate → run its setup wizard with your email.")]),
      num("Open your যোগাযোগ page, send yourself a test message, confirm it lands in the admin email inbox (check spam the first time)."),

      h2("B8. Install the 12 blog posts (30 minutes)"),
      p("Full posting routine is in Part D. For these 12 pre-written ones: open each file from wordpress-theme/blog-posts/ in Notepad, copy the Title line into a new post's title, switch the editor to Code editor (⋮ menu, top right), paste the HTML below the comment, set the Category named in the file (create categories the first time), Publish. Delete the sample \"Hello world!\" post afterwards."),

      h2("B9. Point the domain and retire the old site"),
      p("If WordPress was installed on the hosting where bdnetzone.com already points, you're done — the old site is replaced automatically. If you bought new hosting: in your domain registrar's panel, replace the nameservers with the two your new host emailed you (looks like ns1.yourhost.com / ns2.yourhost.com). It takes 1 to 24 hours worldwide. The Vercel copy can stay as a backup or be deleted from vercel.com."),

      h2("B10. Final checklist before announcing"),
      li("SSL padlock shows on every page"),
      li("Test the coverage checker, speed test, calculator, and bKash copy button on a phone"),
      li("Contact form test email received"),
      li("Facebook URL set in Customizer"),
      li("Homepage testimonials swapped for 3 real customer quotes (Part E shows how)"),
      li("UpdraftPlus backup plugin installed and connected to Google Drive (Part F)"),

      h1("Part C — Your backend (answering your question directly)"),
      p([b("Yes, there is a backend, and it's WordPress itself. "), r("Everything content-related happens at "), code("bdnetzone.com/wp-admin"), r(" — the dashboard you created in B2. Blogs, page edits, the works. You log in from any browser, even your phone.")]),
      p([b("cPanel is NOT for content. "), r("Think of cPanel as the building's electrical room: hosting, email accounts, backups, files. You'll open it rarely — for SSL, for restoring a backup, or in an emergency (Part G). You never write blogs there.")]),
      p("So the daily answer is: wp-admin for everything you'll normally do; cPanel almost never."),

      h1("Part D — Publishing a blog post (your future routine)"),
      num([r("Go to "), code("bdnetzone.com/wp-admin"), r(" → "), b("Posts → Add New"), r(".")]),
      num("Type the title. Press Enter and just write — each paragraph is a \"block\"."),
      num("For a section heading, type \"/heading\" and pick Heading (use Heading 2). For bullet lists, \"/list\"."),
      num([r("To add a photo: \"/image\" → Upload. This uses the "), b("Media Library"), r(" — WordPress stores every image you ever upload there for reuse.")]),
      num([r("Right sidebar → "), b("Categories"), r(": tick one (গাইড, সিকিউরিটি, কোম্পানি নিউজ, Local Guide…). New category? Click \"Add New Category\" right there.")]),
      num([r("Right sidebar → "), b("Featured image"), r(" → upload one. Optional: posts without one automatically get a branded green gradient cover, so skipping it looks fine too.")]),
      num([b("Preview"), r(" (top right) to see it styled like the site, then "), b("Publish"), r(". It appears on the ব্লগ page instantly, newest first.")]),
      num([r("To fix a typo later: "), b("Posts → All Posts"), r(" → click the post → edit → "), b("Update"), r(". To remove: hover → Trash.")]),
      p([r("Writing in Word first? Paste directly — WordPress keeps headings and bold. And if I ever draft posts for you again as HTML files, use the Code-editor paste method from B8. There is also a free "), b("WordPress mobile app"), r(" (Jetpack) if you want to publish from your phone.")]),

      h1("Part E — Making changes yourself"),
      h2("Level 1 — Contact details, bKash, Facebook (zero risk)"),
      p([b("Appearance → Customize → Net Zone তথ্য"), r(". Change, Publish, done. Header, footer and all pages update together. Start here whenever a phone number, the bKash merchant number, email, address or Facebook link changes.")]),

      h2("Level 2 — Blog posts and their images (zero risk)"),
      p("Part D covers it. Nothing you do in Posts can break the design."),

      h2("Level 3 — Words and prices inside pages (small risk, very doable)"),
      p([r("Page texts live in the theme's template files. Open "), b("Appearance → Theme File Editor"), r(" (Tools → Theme File Editor on some setups), select the "), b("Net Zone"), r(" theme, pick the file, edit, "), b("Update File"), r(". The map:")]),
      table([3400, 6200], [
        ["To change…", "Edit this file"],
        ["Homepage: hero slides, pricing rows, testimonials, stats", "front-page.php"],
        ["Packages page: cards, comparison table, licence note", "page-packages.php"],
        ["Coverage: area chips in both tabs", "page-coverage.php"],
        ["Pay Bill: steps, FAQ", "page-pay-bill.php"],
        ["Support: hotlines, FAQ answers", "page-support.php"],
        ["About: story, licence text", "page-about.php"],
        ["Contact: cards, office hours", "page-contact.php"],
        ["Tools: calculator package list, speed test text", "page-speed-calculator.php / page-speed-test.php"],
        ["Coverage checker's recognised area names", "assets/js/main.js (the covered / expanding lists)"],
        ["Colors, fonts, spacing", "assets/css/main.css (brand green is --green:#47BA3D)"],
      ]),
      gap(),
      p([b("Worked example — a package price changes from ৳600 to ৳650: "), r("open front-page.php, press Ctrl+F in the editor, find "), code("৳600"), r(", change it, Update File. Then do the same in page-packages.php (the card AND the comparison table row), and in page-speed-calculator.php find "), code("[50, \"স্ট্যান্ডার্ড\", 600]"), r(" and make it 650. Three files, two minutes.")]),
      p([b("Worked example — a new area goes live: "), r("in page-coverage.php copy one existing green \"সক্রিয়\" chip block, paste it, change the name. Then in assets/js/main.js add the area's Bengali and English spellings to the "), code("covered"), r(" list so the checker says yes.")]),
      p([b("Safety rules: "), r("edit one thing at a time; never delete lines you don't understand; the text you change sits between > and < signs. Keep netzone-theme.zip safe — it is your factory reset. If a page ever goes blank after an edit, Part G fixes it in 5 minutes.")]),
      h2("What not to touch"),
      li("functions.php below the defaults section — a typo here can lock the whole site (recoverable, but stressful)"),
      li("Anything in header.php/footer.php structure — contact values there come from the Customizer anyway"),
      li("The theme's Update button if WordPress ever offers one — this is a custom theme; updates only come from me as a new zip"),

      h1("Part F — Monthly care (15 minutes)"),
      li([b("Backups: "), r("install UpdraftPlus, connect Google Drive, schedule weekly. Before any Level-3 edit, click \"Backup Now\". A backup turns every mistake into a 10-minute restore.")]),
      li([b("Updates: "), r("Dashboard → Updates — update WordPress core and plugins when offered (after a backup). The Net Zone theme is yours and custom; it never updates from wordpress.org.")]),
      li([b("Spam: "), r("if the contact form starts bringing junk, the built-in honeypot already blocks bots; add the free Akismet plugin if it grows.")]),
      li([b("Health: "), r("run your own speed test page, click through the menu on a phone, glance at the blog. 5 minutes.")]),

      h1("Part G — If something breaks"),
      table([3400, 6200], [
        ["Symptom", "Fix"],
        ["White/blank page after editing a file", "cPanel → File Manager → public_html/wp-content/themes/netzone → right-click the file you edited → Edit → undo your change (or delete the file and re-upload it from netzone-theme.zip). Site returns instantly."],
        ["Locked out of wp-admin", "Use the \"Lost your password?\" link. Email dead? cPanel → Softaculous → WordPress → your install → change admin password there."],
        ["Form submits but no email", "Reconfigure WP Mail SMTP; send a test from its own Tools tab. Shared-host mail without SMTP often goes to spam."],
        ["Site looks unstyled after a theme re-upload", "Appearance → Themes → make sure Net Zone is Active; then hard-refresh (Ctrl+Shift+R)."],
        ["Whole site down", "First check with your hosting company's support — usually server-side. Your UpdraftPlus backup can restore everything onto any new hosting in under an hour."],
      ]),
      gap(),

      h1("Part H — Your questions, answered in one line each"),
      p([b("\"How do I make the site live?\" "), r("Part B, top to bottom, once. About 2 hours including the blog posts.")]),
      p([b("\"What if I need to make changes?\" "), r("Contact/bKash → Customizer (Level 1). Blog → Posts (Level 2). Prices/words → Theme File Editor with the file map (Level 3). Backup first, then edit bravely.")]),
      p([b("\"Is there a backend for blogs?\" "), r("Yes — bdnetzone.com/wp-admin, the WordPress dashboard. Posts → Add New is the whole job. Not cPanel — cPanel is only the emergency room and the file cabinet.")]),
      p([b("\"When do I come back to you?\" "), r("New pages, design changes, new features (like another tool), or anything in the do-not-touch list. Send me the current theme folder and I'll return an updated zip.")]),
    ],
  }],
});

Packer.toBuffer(doc).then((buf) => {
  fs.writeFileSync("/tmp/WordPress-Guide.docx", buf);
  console.log("docx written", buf.length, "bytes");
});
