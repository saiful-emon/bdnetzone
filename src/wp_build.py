#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Generate the Net Zone WordPress theme from the finished static pages."""
import io, os, re, shutil

ROOT = os.path.dirname(os.path.abspath(__file__))
PREVIEW = os.path.join(ROOT, "..", "preview")
THEME = os.path.join(ROOT, "..", "theme", "netzone")

def read(p):
    with io.open(p, encoding="utf-8") as f: return f.read()

def write(p, s):
    os.makedirs(os.path.dirname(p), exist_ok=True)
    with io.open(p, "w", encoding="utf-8", newline="\n") as f: f.write(s)
    print("wrote", os.path.relpath(p, os.path.join(ROOT, "..")))

home = read(os.path.join(PREVIEW, "index.html"))
HERO_MARK = "<!-- ═══════════ HERO"
FOOT_MARK = "<!-- ═══════════ FOOTER"

# ---------------------------------------------------------------- replacements
PAGES = ["packages", "coverage", "pay-bill", "support", "about", "contact", "blog", "speed-test", "speed-calculator"]
BLOG_STUBS = [
    "blog-post.html", "blog-post-2.html", "blog-post-3.html",
    "blog-dns-guide.html", "blog-malware-phishing.html", "blog-virus-protection-tips.html",
    "blog-best-isp-munshiganj.html", "blog-best-isp-sreenagar.html", "blog-broadband-benefits.html",
    "blog-fiber-benefits.html", "blog-wifi-speed-tips.html", "blog-internet-down-fix.html",
]

def phpify(html):
    """Static markup -> PHP-aware markup (URLs, contact info, bKash)."""
    s = html
    # anchored page URLs first
    s = s.replace('href="packages.html#btrc"', 'href="<?php echo esc_url( home_url(\'/packages/#btrc\') ); ?>"')
    s = s.replace('href="packages.html#premium"', 'href="<?php echo esc_url( home_url(\'/packages/#premium\') ); ?>"')
    s = s.replace('href="#btrc"', 'href="#btrc"')
    # blog post stubs -> blog index (real posts get their own permalinks)
    for bp in BLOG_STUBS:
        s = s.replace('href="%s"' % bp, 'href="<?php echo esc_url( home_url(\'/blog/\') ); ?>"')
    # plain page URLs
    s = s.replace('href="index.html"', 'href="<?php echo esc_url( home_url(\'/\') ); ?>"')
    for p in PAGES:
        s = s.replace('href="%s.html"' % p, 'href="<?php echo esc_url( home_url(\'/%s/\') ); ?>"' % p)
    # phones
    s = s.replace('tel:+8801921046247', 'tel:<?php echo esc_attr( nz_tel(\'support_phone\') ); ?>')
    s = s.replace('+880 1921-046247', '<?php echo esc_html( nz_opt(\'support_phone\') ); ?>')
    s = s.replace('tel:+8801797570256', 'tel:<?php echo esc_attr( nz_tel(\'general_phone\') ); ?>')
    s = s.replace('+880 1797-570256', '<?php echo esc_html( nz_opt(\'general_phone\') ); ?>')
    s = s.replace('tel:+8801859664230', 'tel:<?php echo esc_attr( nz_tel(\'accounts_phone\') ); ?>')
    s = s.replace('+880 1859-664230', '<?php echo esc_html( nz_opt(\'accounts_phone\') ); ?>')
    # whatsapp + facebook + email
    s = s.replace('https://wa.me/8801921046247', '<?php echo esc_url( nz_wa_url() ); ?>')
    s = s.replace('<a href="#" aria-label="Facebook">', '<a href="<?php echo esc_url( nz_opt(\'facebook_url\') ); ?>" aria-label="Facebook">')
    s = s.replace('mailto:Iftakhyrul@bdnetzone.com', 'mailto:<?php echo esc_attr( nz_opt(\'email\') ); ?>')
    s = s.replace('Iftakhyrul@bdnetzone.com', '<?php echo esc_html( nz_opt(\'email\') ); ?>')
    # bKash merchant
    s = s.replace('data-copy="01XXXXXXXXX"', 'data-copy="<?php echo esc_attr( nz_tel(\'bkash_number\') ); ?>"')
    s = s.replace('01XXX-XXXXXX', '<?php echo esc_html( nz_opt(\'bkash_number\') ); ?>')
    s = s.replace('data-copy="01339334256"', 'data-copy="<?php echo esc_attr( nz_tel(\'bkash_number\') ); ?>"')
    s = s.replace('01339-334256', '<?php echo esc_html( nz_opt(\'bkash_number\') ); ?>')
    # Bangla QR merchant ID and QR image
    s = s.replace('data-copy="9006019903946601"', 'data-copy="<?php echo esc_attr( nz_opt(\'qr_merchant_id\') ); ?>"')
    s = s.replace('9006019903946601', '<?php echo esc_html( nz_opt(\'qr_merchant_id\') ); ?>')
    s = s.replace('assets/img/netzone-bangla-qr.png', '<?php echo esc_url( nz_qr_url() ); ?>')
    # footer address + year
    s = s.replace('হাসাড়া, শ্রীনগর, মুন্সীগঞ্জ<', '<?php echo esc_html( nz_opt(\'address\') ); ?><')
    s = s.replace('<span data-year>2026</span>', '<?php echo esc_html( date_i18n(\'Y\') ); ?>')
    return s

# ---------------------------------------------------------------- header.php
head_part = home.split(HERO_MARK)[0]
# body-open onwards (topbar + nav)
m = re.search(r"<body>\s*", head_part)
chrome = head_part[m.end():]
# swap the whole nav-links block for PHP helper calls
nav_php = """<nav class="nav-links" id="navLinks">
      <?php
      nz_nav_link( 'home', 'হোম' );
      nz_nav_link( 'packages', 'প্যাকেজ' );
      nz_nav_link( 'coverage', 'কভারেজ' );
      nz_nav_link( 'pay-bill', 'পে বিল' );
      nz_nav_link( 'support', 'সাপোর্ট' );
      nz_nav_link( 'about', 'আমাদের সম্পর্কে' );
      nz_nav_link( 'blog', 'ব্লগ' );
      nz_nav_link( 'contact', 'যোগাযোগ' );
      ?>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-green btn-sm nav-cta">সংযোগ নিন</a>
    </nav>"""
chrome = re.sub(r'<nav class="nav-links" id="navLinks">.*?</nav>', nav_php, chrome, flags=re.S)
chrome = phpify(chrome)

header_php = """<?php
/**
 * Net Zone theme header.
 *
 * @package netzone
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
""" + chrome

write(os.path.join(THEME, "header.php"), header_php)

# ---------------------------------------------------------------- footer.php
foot_part = home[home.index(FOOT_MARK):]
foot_part = foot_part.replace('<script src="assets/js/main.js"></script>\n', '')
foot_part = foot_part.replace("</body>\n</html>\n", "").replace("</body>\n</html>", "")
foot_part = phpify(foot_part)
footer_php = "<?php\n/**\n * Net Zone theme footer.\n *\n * @package netzone\n */\n?>\n" + foot_part + """<?php wp_footer(); ?>
</body>
</html>
"""
write(os.path.join(THEME, "footer.php"), footer_php)

# ---------------------------------------------------------------- front-page.php
front_body = home[home.index(HERO_MARK):home.index(FOOT_MARK)]
front_php = """<?php
/**
 * Front page — hero slideshow, UVP, pricing, coverage, guarantee.
 *
 * @package netzone
 */

get_header();
?>
""" + phpify(front_body) + "\n<?php get_footer(); ?>\n"
write(os.path.join(THEME, "front-page.php"), front_php)

# ---------------------------------------------------------------- page templates
TPL = {
    "packages":  ("page-packages.php",  "Packages"),
    "coverage":  ("page-coverage.php",  "Coverage Area"),
    "pay-bill":  ("page-pay-bill.php",  "Pay Bill (bKash)"),
    "support":   ("page-support.php",   "Support / FAQ"),
    "about":     ("page-about.php",     "About Us"),
    "contact":   ("page-contact.php",   "Contact Us"),
    "speed-test":       ("page-speed-test.php",       "Speed Test"),
    "speed-calculator": ("page-speed-calculator.php", "Speed Calculator"),
}
for key, (fname, tname) in TPL.items():
    body = read(os.path.join(ROOT, "bodies", key + ".html"))
    body = phpify(body)
    if key == "contact":
        body = body.replace(
            '<form id="nz-contact-form" data-static method="post" action="#">',
            """<?php if ( isset( $_GET['sent'] ) ) : ?>
          <div class="alert-ok bn">✅ আপনার বার্তা পাঠানো হয়েছে — আমরা দ্রুত যোগাযোগ করব। ধন্যবাদ!</div>
          <?php endif; ?>
          <form id="nz-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
          <input type="hidden" name="action" value="nz_contact">
          <?php wp_nonce_field( 'nz_contact', 'nz_nonce' ); ?>"""
        )
    php = """<?php
/**
 * Template Name: %s
 * (auto-used when the page slug is "%s")
 *
 * @package netzone
 */

get_header();
?>
%s
<?php get_footer(); ?>
""" % (tname, key, body)
    write(os.path.join(THEME, fname), php)

# ---------------------------------------------------------------- assets
for sub in ["css", "js", "img"]:
    src = os.path.join(PREVIEW, "assets", sub)
    dst = os.path.join(THEME, "assets", sub)
    os.makedirs(dst, exist_ok=True)
    for name in os.listdir(src):
        shutil.copyfile(os.path.join(src, name), os.path.join(dst, name))
    print("copied assets/" + sub)

print("wp_build done")
