<?php
/**
 * Template Name: Packages
 * (auto-used when the page slug is "packages")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>প্যাকেজ</b></div>
    <h1 class="bn" data-fx="rise3d">আমাদের ইন্টারনেট <span style="color:var(--green-2)">প্যাকেজসমূহ</span></h1>
    <p class="bn" data-fx="rise">বিটিআরসি অনুমোদিত 'এক দেশ, এক রেট' ট্যারিফের ৯টি প্যাকেজ — ২০ Mbps ৳৪০০ থেকে ২০০ Mbps ৳২০০০ পর্যন্ত। শ্রীনগর ও সিরাজদিখান, দুই উপজেলাতেই একই রেট।</p>
    <div class="mt-2" data-fx="rise" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="#btrc" class="btn btn-green bn">প্যাকেজ দেখুন</a>
      <a href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>" class="btn btn-ghost bn">🧮 কত Mbps দরকার?</a>
    </div>
  </div>
</section>

<!-- ═══════════ PACKAGES ═══════════ -->
<section class="section on-paper fx3d" id="btrc">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">বিটিআরসি অনুমোদিত ট্যারিফ</span>
      <h2 class="bn">এক দেশ, এক রেট — ৯টি প্যাকেজ</h2>
      <p class="bn">সব প্যাকেজে ফ্রি ইনস্টলেশন, ১:৮ কনটেনশন রেশিও ও ২৪/৭ সাপোর্ট। কোন প্যাকেজ যথেষ্ট বুঝতে <a href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>" style="color:var(--green-dark);font-weight:700">স্পিড ক্যালকুলেটর</a> ব্যবহার করুন।</p>
    </div>

    <div class="pkg-grid fx-stagger">
      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-gray"><h3 class="bn">স্টার্টার</h3><div class="spd">20 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳400</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ব্রাউজিং, HD স্ট্রিমিং, ছোট পরিবার</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-green"><h3 class="bn">বেসিক</h3><div class="spd">30 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳500</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>একাধিক ডিভাইস ও ভিডিও কল</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d" style="border:2px solid var(--green)">
        <div class="ribbon bn">জনপ্রিয়</div>
        <div class="pkg-head c-pink"><h3 class="bn">স্ট্যান্ডার্ড</h3><div class="spd">50 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳600</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>৪কে স্ট্রিমিং, গেমিং, বড় পরিবার</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-blue"><h3 class="bn">সিলভার</h3><div class="spd">60 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳700</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>স্ট্রিমিং + গেমিং একসাথে</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-amber"><h3 class="bn">গোল্ড</h3><div class="spd">80 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳800</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>পাওয়ার ইউজার ও স্মার্ট হোম</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d" style="border:2px solid var(--violet)">
        <div class="ribbon bn" style="background:linear-gradient(135deg,#a07bff,#6d3fe0)">বেস্ট ভ্যালু</div>
        <div class="pkg-head c-violet"><h3 class="bn">প্লাটিনাম</h3><div class="spd">100 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳1000</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হোম অফিস ও কনটেন্ট ক্রিয়েটর</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-green bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-green"><h3 class="bn">ডায়মন্ড</h3><div class="spd">130 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳1200</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হেভি ইউজ ও বড় পরিবার</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-blue"><h3 class="bn">স্যাফায়ার</h3><div class="spd">150 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳1500</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ছোট অফিস ও ব্যবসা</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>

      <div class="pkg-card tilt" data-fx="rise3d">
        <div class="pkg-head c-dark"><h3 class="bn">স্টার</h3><div class="spd">200 <small>Mbps</small></div></div>
        <div class="pkg-price"><b>৳2000</b><span class="bn">/মাস</span></div>
        <ul class="bn">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অফিস, ব্যবসা ও সর্বোচ্চ চাহিদা</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>হাই স্পিড BDIX ও CDN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>অপটিক্যাল ফাইবার সংযোগ</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>২৪/৭ ফোন ও অনলাইন সাপোর্ট</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>১:৮ কনটেনশন রেশিও</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>ফ্রি ইনস্টলেশন</li>
        </ul>
        <div class="pkg-cta"><a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">সাবস্ক্রাইব করুন</a></div>
      </div>
    </div>

    <p class="note bn mt-2" data-fx="rise">🛡️ <b>অফিসিয়াল ট্যারিফ:</b> উপরের ৯টি প্যাকেজ বিটিআরসির 'এক দেশ, এক রেট' নির্দেশনা অনুযায়ী কমিশনে দাখিলকৃত আমাদের অনুমোদিত ট্যারিফ চার্ট। M/s. Net Zone শ্রীনগর থানা (লাইসেন্স নং ১৪.৩২.০০০০.৭০২.৪৭.৪৩২.২১.৪২৫) ও সিরাজদিখান থানা (লাইসেন্স নং ১৪.৩২.০০০০.৭০২.৪৭.৪৩২.২১.৪২৬), উভয়ের জন্য বিটিআরসি লাইসেন্সপ্রাপ্ত — ইস্যু: ০৮/১১/২০২২।</p>
  </div>
</section>

<!-- ═══════════ COMPARISON TABLE ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">এক নজরে</span>
      <h2 class="bn">সব প্যাকেজের তুলনা</h2>
    </div>
    <div class="tbl-wrap" data-fx="rise3d">
      <table class="cmp">
        <thead><tr><th>প্যাকেজ</th><th>স্পিড</th><th>মূল্য/মাস</th><th>উপযুক্ত যাদের জন্য</th></tr></thead>
        <tbody class="bn">
          <tr><td><b>স্টার্টার</b></td><td>20 Mbps</td><td>৳400</td><td>ব্রাউজিং, HD স্ট্রিমিং, ছোট পরিবার</td></tr>
          <tr><td><b>বেসিক</b></td><td>30 Mbps</td><td>৳500</td><td>একাধিক ডিভাইস, নিয়মিত ভিডিও কল</td></tr>
          <tr><td><b>স্ট্যান্ডার্ড</b> ⭐</td><td>50 Mbps</td><td>৳600</td><td>৪কে স্ট্রিমিং, গেমিং, বড় পরিবার</td></tr>
          <tr><td><b>সিলভার</b></td><td>60 Mbps</td><td>৳700</td><td>স্ট্রিমিং + গেমিং একসাথে</td></tr>
          <tr><td><b>গোল্ড</b></td><td>80 Mbps</td><td>৳800</td><td>পাওয়ার ইউজার, স্মার্ট হোম</td></tr>
          <tr><td><b>প্লাটিনাম</b> ⭐</td><td>100 Mbps</td><td>৳1000</td><td>হোম অফিস, কনটেন্ট ক্রিয়েটর</td></tr>
          <tr><td><b>ডায়মন্ড</b></td><td>130 Mbps</td><td>৳1200</td><td>হেভি ইউজ, বড় পরিবার</td></tr>
          <tr><td><b>স্যাফায়ার</b></td><td>150 Mbps</td><td>৳1500</td><td>ছোট অফিস ও ব্যবসা</td></tr>
          <tr><td><b>স্টার</b></td><td>200 Mbps</td><td>৳2000</td><td>অফিস, ব্যবসা, সর্বোচ্চ চাহিদা</td></tr>
        </tbody>
      </table>
    </div>
    <p class="note dark-note bn mt-2" data-fx="rise">💼 <b>আরও বেশি ব্যান্ডউইথ বা ডেডিকেটেড লাইন দরকার?</b> কর্পোরেট ও SME সংযোগের জন্য সরাসরি কথা বলুন: <a href="tel:<?php echo esc_attr( nz_tel('general_phone') ); ?>" style="color:var(--green-2);font-weight:800"><?php echo esc_html( nz_opt('general_phone') ); ?></a></p>
  </div>
</section>

<!-- ═══════════ SERVICE GUARANTEE ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">সার্ভিস কমিটমেন্ট</span>
      <h2 class="bn">ডাউনটাইমে বিল ছাড় — <span style="color:var(--green-dark)">অটোমেটিক</span></h2>
      <p class="bn">বিটিআরসি নিয়ম অনুযায়ী — চাইতে হবে না, আমরা নিজেরাই প্রয়োগ করি।</p>
    </div>
    <div class="gtable fx-stagger">
      <div class="gcard" data-fx="rise3d"><div class="days bn">৫+ দিন ডাউন</div><div class="pay bn">বিলের ৫০% দিবেন</div></div>
      <div class="gcard" data-fx="rise3d"><div class="days bn">১০+ দিন ডাউন</div><div class="pay bn">বিলের ২৫% দিবেন</div></div>
      <div class="gcard" data-fx="rise3d"><div class="days bn">১৫+ দিন ডাউন</div><div class="pay bn">পুরো মাস ফ্রি</div></div>
    </div>
  </div>
</section>

<!-- ═══════════ FAQ ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">প্রশ্নোত্তর</span>
      <h2 class="bn">প্যাকেজ নিয়ে সচরাচর জিজ্ঞাসা</h2>
    </div>
    <div class="acc dark-acc" data-fx="rise">
      <details>
        <summary class="bn">'এক দেশ, এক রেট' মানে কী? <span class="ic">＋</span></summary>
        <div class="acc-body bn">বিটিআরসির নির্দেশনায় সারাদেশে ব্রডব্যান্ডের সর্বোচ্চ মূল্য এক — ঢাকা শহরে যে রেট, শ্রীনগর-সিরাজদিখানেও সেই একই রেট। আমাদের ৯টি প্যাকেজ এই অনুমোদিত চার্ট অনুযায়ীই সাজানো।</div>
      </details>
      <details>
        <summary class="bn">ইনস্টলেশন ফি আছে কি? <span class="ic">＋</span></summary>
        <div class="acc-body bn">না — সব রেসিডেনশিয়াল প্যাকেজে ইনস্টলেশন সম্পূর্ণ ফ্রি।</div>
      </details>
      <details>
        <summary class="bn">পরে প্যাকেজ পরিবর্তন করা যাবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">হ্যাঁ, যেকোনো সময়। সাপোর্ট টিমে কল করলেই দ্রুত আপগ্রেড বা ডাউনগ্রেড করে দেওয়া হয়।</div>
      </details>
      <details>
        <summary class="bn">১:৮ কনটেনশন রেশিও মানে কী? <span class="ic">＋</span></summary>
        <div class="acc-body bn">বিটিআরসি নিয়ম অনুযায়ী শেয়ারড ব্রডব্যান্ডে সর্বোচ্চ ৮ জন গ্রাহক একটি ব্যান্ডউইথ ভাগ করতে পারেন — এটাই দেশের স্ট্যান্ডার্ড, এবং আমরা কখনো এর বেশি লোড দিই না।</div>
      </details>
      <details>
        <summary class="bn">বার্ষিক অগ্রিম পেমেন্টে ছাড় কত? <span class="ic">＋</span></summary>
        <div class="acc-body bn">সময়ভেদে অফার পরিবর্তন হয় — বর্তমান অফার জানতে অ্যাকাউন্টস টিমে কল করুন: <?php echo esc_html( nz_opt('accounts_phone') ); ?>।</div>
      </details>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">কোন প্যাকেজ নেবেন বুঝছেন না?</h2>
      <p class="bn">স্পিড ক্যালকুলেটরে ৩০ সেকেন্ডে হিসাব করুন, অথবা এক কলেই আমরা বেছে দেব।</p>
      <div class="btns">
        <a href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>" class="btn btn-green btn-lg bn">🧮 ক্যালকুলেটর খুলুন</a>
        <a href="tel:<?php echo esc_attr( nz_tel('general_phone') ); ?>" class="btn btn-white btn-lg bn">📞 কল করুন</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
