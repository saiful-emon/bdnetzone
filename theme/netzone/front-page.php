<?php
/**
 * Front page — hero slideshow, UVP, pricing, coverage, guarantee.
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ HERO SLIDER ═══════════ -->
<section class="hero" id="hero">
  <div class="bg-grid" data-depth=".12"></div>
  <div class="orb orb-g" style="width:420px;height:420px;top:-120px;right:-80px" data-depth=".3"></div>
  <div class="orb orb-b" style="width:300px;height:300px;bottom:-60px;left:-100px" data-depth=".2"></div>

  <!-- Slide 1 — Super Fast Speed -->
  <div class="slide active">
    <div class="wrap slide-grid">
      <div>
        <span class="kicker bn">⚡ সবচেয়ে বেশি স্পিড • সবচেয়ে কম খরচে</span>
        <h1 class="bn">সুপার ফাস্ট <span class="hl">ইন্টারনেট</span><br>এখন <span class="hl-box">শ্রীনগর ও সিরাজদিখান</span> জুড়ে!</h1>
        <p class="lead bn">বিটিআরসি অনুমোদিত ট্যারিফে ১০০% অপটিক্যাল ফাইবার ব্রডব্যান্ড — মাত্র <b style="color:#fff">৳৪০০</b> থেকে শুরু। কোনো লুকানো চার্জ নেই।</p>
        <div class="hero-btns">
          <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-green btn-lg bn">প্যাকেজ দেখুন</a>
          <a href="<?php echo esc_url( home_url('/coverage/') ); ?>" class="btn btn-ghost btn-lg bn">কভারেজ চেক করুন</a>
        </div>
        <div class="hero-feats bn">
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>আল্ট্রা ফাস্ট স্পিড</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>২৪/৭ সাপোর্ট</span>
        </div>
      </div>
      <div class="hero-art">
        <!-- Speedometer -->
        <svg class="gauge" viewBox="0 0 400 300" data-depth=".18">
          <defs>
            <linearGradient id="gArc" x1="0" y1="1" x2="1" y2="0">
              <stop offset="0" stop-color="#2f8f27"/><stop offset=".6" stop-color="#47BA3D"/><stop offset="1" stop-color="#6BE05A"/>
            </linearGradient>
            <radialGradient id="gHub" cx=".5" cy=".5" r=".5">
              <stop offset="0" stop-color="#6BE05A"/><stop offset="1" stop-color="#1d5718"/>
            </radialGradient>
          </defs>
          <path d="M60 244 A155 155 0 1 1 340 244" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="26" stroke-linecap="round"/>
          <path d="M60 244 A155 155 0 1 1 340 244" fill="none" stroke="url(#gArc)" stroke-width="26" stroke-linecap="round" stroke-dasharray="520 700" style="filter:drop-shadow(0 0 14px rgba(71,186,61,.55))"/>
          <path d="M84 232 A128 128 0 1 1 316 232" fill="none" stroke="rgba(255,255,255,.14)" stroke-width="2.5" stroke-dasharray="2 21"/>
          <g class="needle" style="transform:rotate(-96deg)">
            <path d="M200 200 L193 192 L200 74 L207 192 Z" fill="#fff"/>
          </g>
          <circle cx="200" cy="200" r="17" fill="url(#gHub)" stroke="#0B0F0D" stroke-width="4"/>
          <text x="200" y="258" text-anchor="middle" font-size="42" font-weight="800" fill="#fff">200<tspan font-size="17" fill="#6BE05A"> Mbps</tspan></text>
          <text x="200" y="284" text-anchor="middle" font-size="14" font-weight="700" fill="#A7B8AC" letter-spacing="4">SUPER FAST SPEED</text>
          <text x="52" y="272" font-size="13" font-weight="700" fill="#5B6E60">0</text>
          <text x="330" y="272" font-size="13" font-weight="700" fill="#5B6E60">MAX</text>
        </svg>
      </div>
    </div>
  </div>

  <!-- Slide 2 — Gaming -->
  <div class="slide s-game">
    <div class="wrap slide-grid">
      <div>
        <span class="kicker bn" style="color:#c4b5fd;border-color:rgba(139,92,246,.4);background:rgba(139,92,246,.1)">🎮 গেমিং ও স্ট্রিমিং</span>
        <h1 class="bn">হাই লেভেলের <span class="hl">গেমিং</span> চলবে সুপার স্পিড-এ<br><span class="hl-box">নেট জোন</span> ইন্টারনেটে!</h1>
        <p class="lead bn">BDIX গেমিং সার্ভার, লো ল্যাটেন্সি, আর বাফারলেস ৪কে ইউটিউব-ফেসবুক স্ট্রিমিং — ল্যাগ এখন অতীত।</p>
        <div class="hero-btns">
          <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-green btn-lg bn">গেমিং প্যাকেজ দেখুন</a>
          <a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>" class="btn btn-ghost btn-lg bn">কল করুন</a>
        </div>
        <div class="hero-feats bn">
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>লো ল্যাটেন্সি</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>BDIX সার্ভার</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>৪কে স্ট্রিমিং</span>
        </div>
      </div>
      <div class="hero-art">
        <!-- Gaming rig: three monitors -->
        <svg class="rig" viewBox="0 0 520 360" data-depth=".18">
          <defs>
            <linearGradient id="scrA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2b1e5e"/><stop offset="1" stop-color="#5b21b6"/></linearGradient>
            <linearGradient id="scrB" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#123d14"/><stop offset="1" stop-color="#2f8f27"/></linearGradient>
            <linearGradient id="scrC" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1e3a5f"/><stop offset="1" stop-color="#3D8BFF"/></linearGradient>
          </defs>
          <!-- floor grid -->
          <g stroke="rgba(139,92,246,.35)" stroke-width="1">
            <path d="M40 330 L200 250 M120 336 L235 250 M260 340 L260 250 M400 336 L285 250 M480 330 L320 250"/>
            <path d="M20 300 H500 M60 275 H460 M100 258 H420" opacity=".5"/>
          </g>
          <!-- left monitor (angled) -->
          <g transform="translate(45 96) skewY(8)">
            <rect width="140" height="96" rx="8" fill="url(#scrA)" stroke="#8B5CF6" stroke-width="2"/>
            <circle cx="70" cy="48" r="17" fill="none" stroke="#FF6EB0" stroke-width="2.5"/>
            <path d="M70 26v12M70 58v12M48 48h12M80 48h12" stroke="#FF6EB0" stroke-width="2.5"/>
            <rect x="10" y="76" width="46" height="8" rx="4" fill="rgba(255,255,255,.35)"/>
          </g>
          <!-- right monitor (angled) -->
          <g transform="translate(335 88) skewY(-8)">
            <rect width="140" height="96" rx="8" fill="url(#scrC)" stroke="#3D8BFF" stroke-width="2"/>
            <path d="M14 76 L52 38 L84 60 L126 18" fill="none" stroke="#6BE05A" stroke-width="3.5" stroke-linecap="round"/>
            <circle cx="126" cy="18" r="5" fill="#6BE05A"/>
            <rect x="14" y="14" width="34" height="8" rx="4" fill="rgba(255,255,255,.35)"/>
          </g>
          <!-- centre monitor -->
          <g transform="translate(170 70)">
            <rect width="180" height="120" rx="10" fill="url(#scrB)" stroke="#47BA3D" stroke-width="2.5" style="filter:drop-shadow(0 0 18px rgba(71,186,61,.45))"/>
            <rect x="14" y="14" width="152" height="92" rx="6" fill="none" stroke="rgba(255,255,255,.35)" stroke-width="2"/>
            <circle cx="90" cy="60" r="19" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="2"/>
            <path d="M90 14 V106" stroke="rgba(255,255,255,.35)" stroke-width="2"/>
            <circle cx="52" cy="60" r="4.5" fill="#fff"/><circle cx="128" cy="60" r="4.5" fill="#fff"/>
            <rect x="76" y="196" width="28" height="14" fill="#182420"/>
            <rect x="52" y="208" width="76" height="7" rx="3.5" fill="#182420"/>
          </g>
          <!-- keyboard + mouse -->
          <g transform="translate(180 300)">
            <rect width="120" height="22" rx="6" fill="#182420" stroke="rgba(139,92,246,.5)"/>
            <g fill="rgba(255,255,255,.25)"><rect x="8" y="6" width="9" height="9" rx="2"/><rect x="21" y="6" width="9" height="9" rx="2"/><rect x="34" y="6" width="9" height="9" rx="2"/><rect x="47" y="6" width="9" height="9" rx="2"/><rect x="60" y="6" width="9" height="9" rx="2"/><rect x="73" y="6" width="9" height="9" rx="2"/><rect x="86" y="6" width="9" height="9" rx="2"/><rect x="99" y="6" width="12" height="9" rx="2"/></g>
            <ellipse cx="152" cy="12" rx="13" ry="18" fill="#182420" stroke="rgba(61,139,255,.6)"/>
          </g>
          <!-- particles -->
          <circle cx="60" cy="46" r="4" fill="#8B5CF6" opacity=".8"/>
          <circle cx="470" cy="60" r="5" fill="#47BA3D" opacity=".7"/>
          <circle cx="420" cy="26" r="3" fill="#FF6EB0" opacity=".8"/>
          <circle cx="120" cy="20" r="3" fill="#3D8BFF" opacity=".8"/>
        </svg>
      </div>
    </div>
  </div>

  <!-- Slide 3: Bangla QR Pay Bill -->
  <div class="slide s-qr">
    <div class="wrap slide-grid">
      <div>
        <span class="kicker bn">📱 ডিজিটাল পেমেন্ট</span>
        <h1 class="bn">যে কোন স্থান থেকে<br><span class="hl" style="white-space:nowrap">বাংলা QR-এ</span> বিল দিন</h1>
        <p class="lead bn">লাইনে দাঁড়ানোর দিন শেষ। বিকাশ, নগদ, রকেট বা ব্যাংকের অ্যাপে QR স্ক্যান করে ঘরে বসেই মাসিক বিল দিন।</p>
        <div class="hero-btns">
          <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>" class="btn btn-green btn-lg bn">পে বিল করুন</a>
          <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>" class="btn btn-ghost btn-lg bn">নিয়ম দেখুন</a>
        </div>
        <div class="hero-feats bn">
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>ইনস্ট্যান্ট কনফার্মেশন</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>যেকোনো বাংলা QR অ্যাপ</span>
        </div>
      </div>
      <div class="hero-art">
        <div class="phone" data-depth=".18" style="transform:rotate(4deg)">
          <div class="screen">
            <div class="pk-head qr"><span class="pk-logo">QR</span> বাংলা QR পেমেন্ট</div>
            <div class="pk-body bn">
              <div class="pk-row"><div><small>মার্চেন্ট</small>M/S NET ZONE<div class="pk-num qr"><?php echo esc_html( nz_opt('qr_merchant_id') ); ?></div></div></div>
              <div class="pk-row"><div><small>রেফারেন্স</small>কাস্টমার আইডি</div></div>
              <div class="pk-row"><div><small>পরিমাণ</small>৳ ৬০০</div></div>
              <div class="pk-btn qr">পেমেন্ট নিশ্চিত করুন →</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-arrows">
    <button class="prev" aria-label="আগের স্লাইড"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg></button>
    <button class="next" aria-label="পরের স্লাইড"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg></button>
  </div>
  <div class="hero-dots">
    <button class="active" aria-label="স্লাইড ১"></button>
    <button aria-label="স্লাইড ২"></button>
    <button aria-label="স্লাইড ৩"></button>
  </div>
</section>

<!-- ═══════════ UVP MARQUEE ═══════════ -->
<div class="uvp-band" aria-hidden="true">
  <div class="uvp-track bn">
    <span>সবচেয়ে বেশি স্পিড <i class="star">✦</i> সবচেয়ে কম খরচে <i class="star">✦</i> নেট জোন <i class="star">✦</i> ১০০% অপটিক্যাল ফাইবার <i class="star">✦</i> ফ্রি ইনস্টলেশন <i class="star">✦</i></span>
    <span>সবচেয়ে বেশি স্পিড <i class="star">✦</i> সবচেয়ে কম খরচে <i class="star">✦</i> নেট জোন <i class="star">✦</i> ১০০% অপটিক্যাল ফাইবার <i class="star">✦</i> ফ্রি ইনস্টলেশন <i class="star">✦</i></span>
  </div>
</div>

<!-- ═══════════ WHY NET ZONE ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">কেন নেট জোন</span>
      <h2 class="bn">যে কারণে হাজারো পরিবার <span class="u-glow" style="color:var(--green-2)">নেট জোনে</span></h2>
      <p class="bn">আমরা শুধু ইন্টারনেট দিই না — দিই এমন সেবা যেটার পেছনে আছে প্রতিবেশীর মতো পাশে থাকা একটা লোকাল টিম।</p>
    </div>
    <div class="grid-3 fx-stagger">
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
        <h3 class="bn tilt-pop">ব্লেজিং ফাস্ট স্পিড</h3>
        <p class="bn">স্ট্রিমিং, গেমিং, ভিডিও কল — সব চলবে একসাথে, বাফারিং ছাড়া। দিনরাত একই স্পিড।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="2.5"/><path d="M16.2 7.8a6 6 0 0 1 0 8.4M7.8 16.2a6 6 0 0 1 0-8.4M19 5a10 10 0 0 1 0 14M5 19A10 10 0 0 1 5 5"/></svg></div>
        <h3 class="bn tilt-pop">১০০% অপটিক্যাল ফাইবার</h3>
        <p class="bn">এন্ড-টু-এন্ড ফাইবার নেটওয়ার্ক — আবহাওয়া যাই হোক, সংযোগ থাকবে স্থিতিশীল ও ফিউচার-প্রুফ।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/><circle cx="12" cy="11" r="3"/></svg></div>
        <h3 class="bn tilt-pop">BDIX + CDN ক্যাশ সার্ভার</h3>
        <p class="bn">ইউটিউব, ফেসবুক, FTP — লোকাল BDIX ও CDN সার্ভারে চলবে হাই স্পিডে, ৪কে-তেও বাফারলেস।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg></div>
        <h3 class="bn tilt-pop">২৪/৭ লোকাল সাপোর্ট</h3>
        <p class="bn">বিদেশি কল সেন্টার নয় — আপনার এলাকার মানুষ, যারা ফোন ধরে এবং প্রয়োজনে বাসায় আসে।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></div>
        <h3 class="bn tilt-pop">ফ্রি ইনস্টলেশন</h3>
        <p class="bn">সব রেসিডেনশিয়াল প্যাকেজে ইনস্টলেশন সম্পূর্ণ ফ্রি — সাধারণত এক ঘণ্টারও কম সময়ে সংযোগ।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
        <h3 class="bn tilt-pop">বিটিআরসি লাইসেন্সপ্রাপ্ত</h3>
        <p class="bn">সরকার অনুমোদিত ট্যারিফ, স্বচ্ছ বিলিং আর আইনগতভাবে সুরক্ষিত গ্রাহক অধিকার — সব নিশ্চিত।</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ STATS ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="stats" data-fx="rise3d">
      <div class="stat"><b><span data-count="10">0</span>+</b><span class="bn">বছরের সেবা (২০১৫ থেকে)</span></div>
      <div class="stat"><b><span data-count="99">0</span>%</b><span class="bn">আপটাইম টার্গেট (GoS-A)</span></div>
      <div class="stat"><b>২৪/৭</b><span class="bn">ফোন ও অনলাইন সাপোর্ট</span></div>
      <div class="stat"><b><span data-count="2">0</span></b><span class="bn">উপজেলা জুড়ে ফাইবার নেটওয়ার্ক</span></div>
    </div>
  </div>
</section>

<!-- ═══════════ PRICING (like inspiration) ═══════════ -->
<section class="section on-paper fx3d" id="pricing">
  <div class="wrap">
    <div class="pricing-top">
      <div class="sec-head left" data-fx="left">
        <span class="kick">প্রাইসিং প্ল্যান</span>
        <h2 class="bn">আপনার বাজেটের প্যাকেজ বেছে নিন</h2>
        <p class="bn">বিটিআরসি অনুমোদিত ট্যারিফের মধ্যে সাজানো সব প্যাকেজ — কোনো লুকানো ফি নেই।</p>
      </div>
      <div class="actions" data-fx="right">
        <a href="<?php echo esc_url( home_url('/packages/#btrc') ); ?>" class="btn btn-dark btn-sm">✓ BTRC Approved Tariff</a>
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-green btn-sm bn">সব প্যাকেজ</a>
      </div>
    </div>

    <div class="prow-list fx-stagger">
      <div class="prow" data-fx="rise3d">
        <div class="p-name">
          <h3 class="bn">🔥 স্টার্টার</h3>
          <p class="bn">ব্রাউজিং, HD স্ট্রিমিং ও ছোট পরিবারের জন্য</p>
          <span class="p-badge">বিটিআরসি এক রেট</span>
        </div>
        <div><div class="speed-chip c-gray">20<small>Mbps</small></div></div>
        <div class="p-feats"><ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN কানেক্টিভিটি</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>HD ইউটিউব ও ফেসবুক স্ট্রিম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul></div>
        <div class="p-price">
          <div class="amt">৳400<small>/মাস</small></div>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green btn-sm bn">সাবস্ক্রাইব করুন</a>
        </div>
      </div>

      <div class="prow" data-fx="rise3d">
        <div class="p-name">
          <h3 class="bn">🔥 বেসিক</h3>
          <p class="bn">একাধিক ডিভাইস ও নিয়মিত ভিডিও কল</p>
          <span class="p-badge">বিটিআরসি এক রেট</span>
        </div>
        <div><div class="speed-chip c-green">30<small>Mbps</small></div></div>
        <div class="p-feats"><ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN কানেক্টিভিটি</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>HD ইউটিউব ও ফেসবুক স্ট্রিম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul></div>
        <div class="p-price">
          <div class="amt">৳500<small>/মাস</small></div>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green btn-sm bn">সাবস্ক্রাইব করুন</a>
        </div>
      </div>

      <div class="prow" data-fx="rise3d" style="border-color:var(--green);border-width:2px">
        <div class="p-name">
          <h3 class="bn">🔥 স্ট্যান্ডার্ড</h3>
          <p class="bn">৪কে স্ট্রিমিং, গেমিং ও বড় পরিবারের জন্য</p>
          <span class="p-badge hot">⭐ সবচেয়ে জনপ্রিয়</span>
        </div>
        <div><div class="speed-chip c-pink">50<small>Mbps</small></div></div>
        <div class="p-feats"><ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN কানেক্টিভিটি</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>৪কে ইউটিউব ও ফেসবুক স্ট্রিম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul></div>
        <div class="p-price">
          <div class="amt">৳600<small>/মাস</small></div>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green btn-sm bn">সাবস্ক্রাইব করুন</a>
        </div>
      </div>

      <div class="prow" data-fx="rise3d">
        <div class="p-name">
          <h3 class="bn">🔥 গোল্ড</h3>
          <p class="bn">পাওয়ার ইউজার ও স্মার্ট হোমের জন্য</p>
          <span class="p-badge">বিটিআরসি এক রেট</span>
        </div>
        <div><div class="speed-chip c-blue">80<small>Mbps</small></div></div>
        <div class="p-feats"><ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN কানেক্টিভিটি</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>৪কে ইউটিউব ও ফেসবুক স্ট্রিম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul></div>
        <div class="p-price">
          <div class="amt">৳800<small>/মাস</small></div>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green btn-sm bn">সাবস্ক্রাইব করুন</a>
        </div>
      </div>

      <div class="prow" data-fx="rise3d">
        <div class="p-name">
          <h3 class="bn">🔥 প্লাটিনাম</h3>
          <p class="bn">হোম অফিস ও কনটেন্ট ক্রিয়েটরদের জন্য</p>
          <span class="p-badge">বিটিআরসি এক রেট</span>
        </div>
        <div><div class="speed-chip c-violet">100<small>Mbps</small></div></div>
        <div class="p-feats"><ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN কানেক্টিভিটি</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>৪কে ইউটিউব ও ফেসবুক স্ট্রিম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul></div>
        <div class="p-price">
          <div class="amt">৳1000<small>/মাস</small></div>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green btn-sm bn">সাবস্ক্রাইব করুন</a>
        </div>
      </div>

      <div class="prow" data-fx="rise3d">
        <div class="p-name">
          <h3 class="bn">🔥 স্টার</h3>
          <p class="bn">অফিস, ব্যবসা ও সর্বোচ্চ চাহিদার জন্য</p>
          <span class="p-badge">বিটিআরসি এক রেট</span>
        </div>
        <div><div class="speed-chip c-dark">200<small>Mbps</small></div></div>
        <div class="p-feats"><ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN কানেক্টিভিটি</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>৪কে ইউটিউব ও ফেসবুক স্ট্রিম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul></div>
        <div class="p-price">
          <div class="amt">৳2000<small>/মাস</small></div>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green btn-sm bn">সাবস্ক্রাইব করুন</a>
        </div>
      </div>
    </div>

    <p class="note bn mt-2" data-fx="rise">📋 <b>বিটিআরসি 'এক দেশ, এক রেট' ট্যারিফ:</b> আমাদের ৯টি প্যাকেজের সবগুলোই সরকার-নির্ধারিত সর্বোচ্চ দরের মধ্যে (২০ Mbps ৳৪০০ থেকে ২০০ Mbps ৳২০০০)। শ্রীনগর ও সিরাজদিখান — দুই থানার জন্যই বিটিআরসি লাইসেন্সপ্রাপ্ত। বার্ষিক অগ্রিম পেমেন্টে বিশেষ ছাড়, জানতে কল করুন।</p>
  </div>
</section>

<!-- ═══════════ COVERAGE CALLOUT ═══════════ -->
<section class="section fx3d">
  <div class="orb orb-g" style="width:340px;height:340px;top:10%;left:-140px" data-depth=".25"></div>
  <div class="wrap cov-layout">
    <div data-fx="left">
      <span class="kick">কভারেজ এরিয়া</span>
      <h2 class="bn" style="font-size:clamp(1.7rem,3.4vw,2.5rem)">আপনার এলাকায় নেট জোন <span style="color:var(--green-2)">আছে কি?</span></h2>
      <p class="bn" style="color:var(--muted);margin:16px 0 26px;font-size:1.05rem">শ্রীনগর ও সিরাজদিখান উপজেলা জুড়ে আমাদের ফাইবার নেটওয়ার্ক — আর প্রতিমাসেই যুক্ত হচ্ছে নতুন এলাকা। আপনার এলাকার নাম লিখে এখনই চেক করুন।</p>
      <div class="hero-feats bn" style="margin:0 0 26px">
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/></svg>হাসাড়া, শ্রীনগর সদর — সক্রিয়</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/></svg>লস্করপুর, আলমপুর, বাড়ৈখালী, সাতগাঁও — সক্রিয়</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/></svg>সিরাজদিখান — সক্রিয়, সম্প্রসারণ চলছে</span>
      </div>
      <a href="<?php echo esc_url( home_url('/coverage/') ); ?>" class="btn btn-ghost bn">সম্পূর্ণ কভারেজ ম্যাপ দেখুন →</a>
    </div>
    <div class="checker" data-fx="right" style="position:relative;top:0">
      <h3 class="bn">⚡ কভারেজ চেকার</h3>
      <p class="bn">আপনার গ্রাম, ইউনিয়ন বা এলাকার নাম লিখুন</p>
      <div class="row">
        <input type="text" id="nz-area-input" class="bn" placeholder="যেমন: হাসাড়া, শ্রীনগর…">
        <button class="btn btn-green bn" id="nz-check-btn">চেক করুন</button>
      </div>
      <div class="chk-result bn" id="nz-check-result"></div>
    </div>
  </div>
</section>

<!-- ═══════════ BTRC GUARANTEE ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">গ্রাহক অধিকার</span>
      <h2 class="bn">সার্ভিস ডাউন? বিল কমবে — এটা আপনার <span style="color:var(--green-dark)">আইনি অধিকার</span></h2>
      <p class="bn">বিটিআরসি নিয়ম অনুযায়ী টানা ডাউনটাইমে বিল ছাড় বাধ্যতামূলক — নেট জোনে এটা অটোমেটিক প্রযোজ্য হয়, চাইতে হয় না।</p>
    </div>
    <div class="gtable fx-stagger">
      <div class="gcard" data-fx="rise3d">
        <div class="days bn">টানা ৫+ দিন ডাউন</div>
        <div class="pay bn">মাসিক বিলের মাত্র ৫০% দিবেন</div>
        <p class="bn">এক টানা ৫ দিন সংযোগ বিচ্ছিন্ন থাকলে সেই মাসের বিল অর্ধেক।</p>
      </div>
      <div class="gcard" data-fx="rise3d" style="border-color:var(--green);border-width:2px">
        <div class="days bn">টানা ১০+ দিন ডাউন</div>
        <div class="pay bn">মাসিক বিলের মাত্র ২৫% দিবেন</div>
        <p class="bn">টানা ১০ দিন সংযোগ না থাকলে বিলের তিন-চতুর্থাংশ মাফ।</p>
      </div>
      <div class="gcard" data-fx="rise3d">
        <div class="days bn">টানা ১৫+ দিন ডাউন</div>
        <div class="pay bn">পুরো মাস সম্পূর্ণ ফ্রি</div>
        <p class="bn">১৫ দিনের বেশি ডাউন থাকলে সেই মাসে কোনো বিলই দিতে হবে না।</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ TOOLS TEASER ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">ফ্রি টুলস</span>
      <h2 class="bn">নিজেই যাচাই করে নিন</h2>
    </div>
    <div class="grid-2 fx-stagger">
      <a href="<?php echo esc_url( home_url('/speed-test/') ); ?>" class="f-card tilt" data-fx="left" style="display:block">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
        <h3 class="bn tilt-pop">⚡ ইন্টারনেট স্পিড টেস্ট</h3>
        <p class="bn">ডাউনলোড, আপলোড, পিং, জিটার আর প্যাকেট লস — আপনার লাইনের আসল অবস্থা ৩০ সেকেন্ডে দেখুন।</p>
        <p class="mt-1" style="color:var(--green-2);font-weight:800" class="bn">টেস্ট করুন →</p>
      </a>
      <a href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>" class="f-card tilt" data-fx="right" style="display:block">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h3M13 10h3M8 14h3M13 14h3M8 18h3M13 18h3"/></svg></div>
        <h3 class="bn tilt-pop">🧮 কত স্পিড দরকার? ক্যালকুলেটর</h3>
        <p class="bn">কতজন ব্যবহার করবেন, কী কী চালাবেন — বলে দিন। কোন প্যাকেজ যথেষ্ট, হিসাব করে দেখাবে।</p>
        <p class="mt-1" style="color:var(--green-2);font-weight:800" class="bn">হিসাব করুন →</p>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════ TESTIMONIALS ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">গ্রাহকদের কথা</span>
      <h2 class="bn">প্রতিবেশীরাই বলছেন আমাদের গল্প</h2>
    </div>
    <div class="grid-3 fx-stagger">
      <div class="f-card tilt" data-fx="rise3d">
        <p class="bn tilt-pop" style="font-size:1.02rem;color:var(--text)">"নেট জোনে আসার পর স্পিড নিয়ে আর কোনো অভিযোগ নেই। সবচেয়ে ভালো লাগে, ফোন করলেই সাপোর্ট পাওয়া যায়। ঘুরতে হয় না।"</p>
        <p class="bn" style="margin-top:18px;color:var(--green-2);font-weight:700">গ্রাহক, হাসাড়া</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <p class="bn tilt-pop" style="font-size:1.02rem;color:var(--text)">"ছেলের অনলাইন ক্লাস আর আমার অফিসের ভিডিও কল, দুটোই একসাথে চলে। কোনো সমস্যা হয় না, দামটাও সাধ্যের মধ্যে।"</p>
        <p class="bn" style="margin-top:18px;color:var(--green-2);font-weight:700">গ্রাহক, শ্রীনগর</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <p class="bn tilt-pop" style="font-size:1.02rem;color:var(--text)">"গেমিংয়ের জন্য পিং খুবই ভালো। BDIX সার্ভারে ডাউনলোড স্পিড দেখে বন্ধুরাও এখন নেট জোন নিচ্ছে।"</p>
        <p class="bn" style="margin-top:18px;color:var(--green-2);font-weight:700">গ্রাহক, শ্রীনগর</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ FAQ TEASER ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">সচরাচর জিজ্ঞাসা</span>
      <h2 class="bn">যা জানতে চান সবাই</h2>
    </div>
    <div class="acc" data-fx="rise">
      <details>
        <summary class="bn">ইনস্টলেশন ফি কত? <span class="ic">＋</span></summary>
        <div class="acc-body bn">কোনো ইনস্টলেশন ফি নেই — নেট জোনে সংযোগ সম্পূর্ণ ফ্রি। সাধারণত এক ঘণ্টার মধ্যেই সংযোগ চালু হয়ে যায়।</div>
      </details>
      <details>
        <summary class="bn">পরে প্যাকেজ আপগ্রেড করা যাবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">অবশ্যই! যেকোনো সময় আমাদের সাপোর্ট টিমে কল করলেই দ্রুত প্যাকেজ পরিবর্তন করে দেওয়া হয় — কোনো ঝামেলা ছাড়াই।</div>
      </details>
      <details>
        <summary class="bn">বিল কীভাবে দেব? <span class="ic">＋</span></summary>
        <div class="acc-body bn">ঘরে বসেই বিকাশ, নগদ, রকেট বা ব্যাংকের অ্যাপে আমাদের বাংলা QR স্ক্যান করে বিল দিতে পারবেন। বিস্তারিত নিয়ম দেখুন আমাদের <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>" style="color:var(--green-dark);font-weight:700">পে বিল পেজে</a>, অথবা অ্যাকাউন্টস নম্বরে কল করুন: <?php echo esc_html( nz_opt('accounts_phone') ); ?>।</div>
      </details>
      <details>
        <summary class="bn">বার্ষিক পেমেন্টে ছাড় আছে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">হ্যাঁ! এক বছরের বিল অগ্রিম দিলে বিশেষ ছাড় পাবেন। বর্তমান অফার জানতে অ্যাকাউন্টস টিমে যোগাযোগ করুন।</div>
      </details>
    </div>
    <p class="tc mt-2"><a href="<?php echo esc_url( home_url('/support/') ); ?>" class="btn btn-dark bn">সব প্রশ্নের উত্তর দেখুন</a></p>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">আজই সংযুক্ত হোন — <span style="color:var(--green-2)">এক ঘণ্টায়</span> সংযোগ!</h2>
      <p class="bn">ফ্রি ইনস্টলেশন, বিটিআরসি অনুমোদিত ট্যারিফ, আর পাশে থাকা লোকাল সাপোর্ট — সব একসাথে।</p>
      <div class="btns">
        <a href="tel:<?php echo esc_attr( nz_tel('general_phone') ); ?>" class="btn btn-green btn-lg bn">📞 <?php echo esc_html( nz_opt('general_phone') ); ?></a>
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-white btn-lg bn">প্যাকেজ দেখুন</a>
      </div>
    </div>
  </div>
</section>


<?php get_footer(); ?>
