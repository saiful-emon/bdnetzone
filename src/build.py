#!/usr/bin/env python3
"""Stitch Net Zone pages: header/footer from index.html + per-page bodies."""
import re, os, sys, io

ROOT = os.path.dirname(os.path.abspath(__file__))
PREVIEW = os.path.join(ROOT, "..", "preview")

with io.open(os.path.join(PREVIEW, "index.html"), encoding="utf-8") as f:
    home = f.read()

HERO_MARK = "<!-- ═══════════ HERO"
FOOT_MARK = "<!-- ═══════════ FOOTER"
head_tpl = home.split(HERO_MARK)[0]
foot_tpl = home[home.index(FOOT_MARK):]

# strip home-only JSON-LD from inner pages
head_tpl_inner = re.sub(r'<script type="application/ld\+json">.*?</script>\n', "", head_tpl, flags=re.S)

PAGES = {
    "packages":  {"file": "packages.html",  "title": "প্যাকেজ ও মূল্য | নেট জোন | BTRC Approved Tariff",
                  "desc": "নেট জোনের সব ইন্টারনেট প্যাকেজ | বিটিআরসি অনুমোদিত ট্যারিফ ৳৪০০ থেকে, প্রিমিয়াম ২৫০ এমবিপিএস পর্যন্ত। ফ্রি ইনস্টলেশন, ২৪/৭ সাপোর্ট।"},
    "coverage":  {"file": "coverage.html",  "title": "কভারেজ এরিয়া | নেট জোন | হাসাড়া, শ্রীনগর, মুন্সীগঞ্জ",
                  "desc": "আপনার এলাকায় নেট জোন আছে কিনা এখনই চেক করুন। হাসাড়া ও শ্রীনগর জুড়ে ফাইবার নেটওয়ার্ক, নতুন এলাকায় দ্রুত সম্প্রসারণ।"},
    "pay-bill":  {"file": "pay-bill.html",  "title": "পে বিল | বিকাশে বিল পরিশোধ করুন | নেট জোন",
                  "desc": "ঘরে বসে বিকাশে নেট জোনের মাসিক বিল পরিশোধ করুন | ধাপে ধাপে সহজ নিয়ম।"},
    "support":   {"file": "support.html",   "title": "সাপোর্ট ও সচরাচর জিজ্ঞাসা | নেট জোন | ২৪/৭ হটলাইন",
                  "desc": "নেট জোন সাপোর্ট সেন্টার | ২৪/৭ হটলাইন, সমস্যার দ্রুত সমাধান, বিটিআরসি সার্ভিস গ্যারান্টি ও সব প্রশ্নের উত্তর।"},
    "about":     {"file": "about.html",     "title": "আমাদের সম্পর্কে | নেট জোন | BTRC লাইসেন্সপ্রাপ্ত ISP",
                  "desc": "৫+ বছর ধরে হাসাড়া ও শ্রীনগরের ঘরে ঘরে নির্ভরযোগ্য ইন্টারনেট | নেট জোনের গল্প, মিশন ও প্রতিশ্রুতি।"},
    "contact":   {"file": "contact.html",   "title": "যোগাযোগ করুন | নেট জোন | নতুন সংযোগ ও সাপোর্ট",
                  "desc": "নতুন সংযোগ, সাপোর্ট বা বিলিং | নেট জোনের সাথে যোগাযোগ করুন। হাসাড়া, শ্রীনগর, মুন্সীগঞ্জ।"},
    "blog":      {"file": "blog.html",      "title": "ব্লগ ও নিউজ | নেট জোন",
                  "desc": "নেট জোনের সর্বশেষ খবর, টিপস ও গাইড | ইন্টারনেট প্যাকেজ বাছাই থেকে গ্রাহক অধিকার পর্যন্ত।"},
    "speed-test": {"file": "speed-test.html", "title": "ইন্টারনেট স্পিড টেস্ট | ডাউনলোড, আপলোড, পিং | নেট জোন",
                   "desc": "ফ্রি অনলাইন স্পিড টেস্ট | ডাউনলোড, আপলোড, পিং, জিটার ও প্যাকেট লস মাপুন এক ক্লিকে। নেট জোন, শ্রীনগর।"},
    "speed-calculator": {"file": "speed-calculator.html", "title": "কত Mbps দরকার? ইন্টারনেট স্পিড ক্যালকুলেটর | নেট জোন",
                   "desc": "ব্যবহারকারী, ডিভাইস আর কাজের ধরন দিন | কোন ইন্টারনেট প্যাকেজ যথেষ্ট, হিসাব করে দেখুন। ফ্রি টুল।"},
    "blog-dns-guide": {"file": "blog-dns-guide.html", "title": "DNS কী? নেট জোনের DNS কেন ব্যবহার করবেন | নেট জোন ব্লগ", "desc": "DNS কীভাবে কাজ করে আর ISP-র লোকাল DNS-এ স্ট্রিমিং কেন দ্রুত চলে।", "active": "blog"},
    "blog-malware-phishing": {"file": "blog-malware-phishing.html", "title": "র‍্যানসমওয়্যার, ম্যালওয়্যার, ফিশিং: পার্থক্য কী? | নেট জোন ব্লগ", "desc": "কোনটা সফটওয়্যার, কোনটা প্রতারণা, আর বাঁচার উপায় কী। সহজ গাইড।", "active": "blog"},
    "blog-virus-protection-tips": {"file": "blog-virus-protection-tips.html", "title": "ভাইরাস থেকে ব্যবসা বাঁচানোর ৭টি টিপস | নেট জোন ব্লগ", "desc": "ছোট ব্যবসার জন্য বাস্তব সুরক্ষা চেকলিস্ট, বেশিরভাগই ফ্রি।", "active": "blog"},
    "blog-best-isp-munshiganj": {"file": "blog-best-isp-munshiganj.html", "title": "Best ISP in Munshiganj (2026): 7 Options Compared | Net Zone Blog", "desc": "6 things that decide your broadband experience in Munshiganj and 7 providers to check them against.", "active": "blog"},
    "blog-best-isp-sreenagar": {"file": "blog-best-isp-sreenagar.html", "title": "Best ISP in Sreenagar: What to Check Before You Sign Up | Net Zone Blog", "desc": "5 questions to ask any ISP in Sreenagar upazila, current fibre coverage areas and package guide.", "active": "blog"},
    "blog-broadband-benefits": {"file": "blog-broadband-benefits.html", "title": "Get More From Your Broadband in Bangladesh | Net Zone Blog", "desc": "BDIX, cache servers, right-sizing your package and 4 more habits that pull full value from your line.", "active": "blog"},
    "blog-fiber-benefits": {"file": "blog-fiber-benefits.html", "title": "Fibre Optic Internet: What You Actually Gain | Net Zone Blog", "desc": "Why fibre stays fast in storms, cuts ping to single digits and outlives every package you buy.", "active": "blog"},
    "blog-wifi-speed-tips": {"file": "blog-wifi-speed-tips.html", "title": "Improve Your Wi-Fi Speed in 10 Simple Steps | Net Zone Blog", "desc": "Router placement, band splitting, channel choice: fix slow Wi-Fi without buying anything new.", "active": "blog"},
    "blog-internet-down-fix": {"file": "blog-internet-down-fix.html", "title": "Internet Down? Do This, Step by Step | Net Zone Blog", "desc": "7 ordered steps from ONU lights to the support call, plus your BTRC downtime billing rights.", "active": "blog"},
    "blog-post":   {"file": "blog-post.html",   "title": "স্বাগতম নেট জোনের নতুন যাত্রায় | নেট জোন ব্লগ", "desc": "৫ বছরের পথচলা আর নতুন ওয়েবসাইট | নেট জোনের গল্প।", "active": "blog"},
    "blog-post-2": {"file": "blog-post-2.html", "title": "সার্ভিস ডাউন হলে বিল কমবে | জানুন আপনার অধিকার | নেট জোন ব্লগ", "desc": "বিটিআরসি নিয়মে ডাউনটাইমে বিল ছাড় | কীভাবে কাজ করে।", "active": "blog"},
    "blog-post-3": {"file": "blog-post-3.html", "title": "কোন ইন্টারনেট প্যাকেজ আপনার জন্য? | নেট জোন ব্লগ", "desc": "পরিবারের ব্যবহার অনুযায়ী সঠিক স্পিড বাছাইয়ের সহজ গাইড।", "active": "blog"},
}

def build_page(key, meta):
    body_path = os.path.join(ROOT, "bodies", key + ".html")
    with io.open(body_path, encoding="utf-8") as f:
        body = f.read()
    head = head_tpl_inner
    # title + descriptions + og
    head = re.sub(r"<title>.*?</title>", "<title>" + meta["title"] + "</title>", head, flags=re.S)
    head = re.sub(r'(<meta name="description" content=").*?(">)', r"\g<1>" + meta["desc"] + r"\g<2>", head)
    head = re.sub(r'(<meta property="og:title" content=").*?(">)', r"\g<1>" + meta["title"] + r"\g<2>", head)
    head = re.sub(r'(<meta property="og:description" content=").*?(">)', r"\g<1>" + meta["desc"] + r"\g<2>", head)
    # nav active state
    active = meta.get("active", key)
    head = head.replace('<a href="index.html" class="active">', '<a href="index.html">')
    head = head.replace('<a href="%s.html">' % active, '<a href="%s.html" class="active">' % active)
    out = head + body + "\n" + foot_tpl
    with io.open(os.path.join(PREVIEW, meta["file"]), "w", encoding="utf-8") as f:
        f.write(out)
    print("built", meta["file"])

for key, meta in PAGES.items():
    build_page(key, meta)
print("done")
