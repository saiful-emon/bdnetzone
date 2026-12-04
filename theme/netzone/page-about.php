<?php
/**
 * Template Name: About Us
 * (auto-used when the page slug is "about")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>আমাদের সম্পর্কে</b></div>
    <h1 class="bn" data-fx="rise3d">প্রতিবেশীর মতো পাশে থাকা <span style="color:var(--green-2)">আপনার ISP</span></h1>
    <p class="bn" data-fx="rise">২০১৫ সাল থেকে শ্রীনগর ও সিরাজদিখানের ঘরে ঘরে দ্রুতগতির, নির্ভরযোগ্য ইন্টারনেট পৌঁছে দিচ্ছে নেট জোন — ১০ বছরেরও বেশি সময় ধরে।</p>
  </div>
</section>

<!-- ═══════════ STORY ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap grid-2" style="align-items:center;gap:48px">
    <div data-fx="left">
      <span class="kick">আমাদের গল্প</span>
      <h2 class="bn" style="font-size:clamp(1.6rem,3vw,2.3rem);color:var(--ink-on-paper)">শুরুটা ছিল একটা সহজ লক্ষ্য নিয়ে</h2>
      <p class="bn" style="color:var(--muted-on-paper);margin:18px 0;font-size:1.02rem">যে কমিউনিটি ধীরগতির সংযোগ আর ফোন-না-ধরা কাস্টমার সার্ভিসের চেয়ে ভালো কিছু পাওয়ার যোগ্য — তাদের কাছে সত্যিকারের ভালো ইন্টারনেট আর সত্যিকারের ভালো সাপোর্ট পৌঁছে দেওয়া।</p>
      <p class="bn" style="color:var(--muted-on-paper);font-size:1.02rem">আজও আমরা সেই একই প্রতিশ্রুতিতে প্রতিবেশীদের সেবা দিয়ে যাচ্ছি। নেট জোন বড় হয়েছে, নেটওয়ার্ক ছড়িয়েছে — কিন্তু বদলায়নি একটা জিনিস: ফোন করলে এখনো আপনার এলাকারই কেউ ধরে।</p>
      <div class="mt-2" style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-green bn">প্যাকেজ দেখুন</a>
        <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-dark bn">যোগাযোগ করুন</a>
      </div>
    </div>
    <div data-fx="right">
      <div class="f-card" style="background:#fff;border-color:#E2EEE1;box-shadow:var(--shadow-card)">
        <h3 class="bn" style="color:var(--ink-on-paper);font-size:1.25rem">🎯 আমাদের মিশন</h3>
        <p class="bn" style="color:var(--muted-on-paper);margin-top:10px">কমিউনিটির প্রতিটি ঘরে ও ব্যবসায় সাশ্রয়ী, নির্ভরযোগ্য ইন্টারনেট পৌঁছে দেওয়া — এমন সাপোর্ট সহ, যা লোকাল, দ্রুত এবং সৎ।</p>
        <hr style="border:0;border-top:1px dashed #E0EBDF;margin:22px 0">
        <h3 class="bn" style="color:var(--ink-on-paper);font-size:1.25rem">🛡️ লাইসেন্স ও কমপ্লায়েন্স</h3>
        <p class="bn" style="color:var(--muted-on-paper);margin-top:10px">M/s. Net Zone <b>বিটিআরসি-লাইসেন্সপ্রাপ্ত</b> ইন্টারনেট সার্ভিস প্রোভাইডার — শ্রীনগর থানা (লাইসেন্স নং ১৪.৩২.০০০০.৭০২.৪৭.৪৩২.২১.৪২৫) ও সিরাজদিখান থানা (লাইসেন্স নং ১৪.৩২.০০০০.৭০২.৪৭.৪৩২.২১.৪২৬), ইস্যু ০৮/১১/২০২২। জাতীয় 'এক দেশ, এক রেট' ট্যারিফ ও সেবার মান সংক্রান্ত সব নিয়ম মেনে পরিচালিত: স্বচ্ছ মূল্য, জবাবদিহিমূলক সেবা, আর আইনে সুরক্ষিত আপনার গ্রাহক অধিকার। গ্রাহক সেবা পরিচালিত হয় SMS ও সফটওয়্যারভিত্তিক টিকেটিং সিস্টেমে — প্রতিটি অভিযোগের রেকর্ড থাকে।</p>
        <div class="foot-badge bn" style="margin-top:18px;color:var(--green-dark);background:rgba(71,186,61,.1)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg> BTRC লাইসেন্সপ্রাপ্ত ISP</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ WHY STAY ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">কেন গ্রাহকরা থেকে যান</span>
      <h2 class="bn">১০ বছরে যা বদলায়নি</h2>
    </div>
    <div class="grid-3 fx-stagger">
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
        <h3 class="bn tilt-pop">১০+ বছরের প্রমাণিত সেবা</h3>
        <p class="bn">২০১৫ সাল থেকে শ্রীনগর ও সিরাজদিখানে শত শত পরিবারের দৈনন্দিন ভরসা।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <h3 class="bn tilt-pop">লোকাল টিম, চেনা মানুষ</h3>
        <p class="bn">দূরের কল সেন্টার নয় — এলাকার মানুষ, যারা নেটওয়ার্কটাও চেনে, মানুষগুলোকেও।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></div>
        <h3 class="bn tilt-pop">স্বচ্ছ মূল্য, ফ্রি ইনস্টলেশন</h3>
        <p class="bn">কোনো লুকানো ফি নেই, কোনো সারপ্রাইজ চার্জ নেই — যা দেখবেন, তাই দেবেন।</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ STATS ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="stats" data-fx="rise3d">
      <div class="stat"><b><span data-count="10">0</span>+</b><span class="bn">বছরের সেবা (২০১৫ থেকে)</span></div>
      <div class="stat"><b><span data-count="99">0</span>%</b><span class="bn">আপটাইম টার্গেট</span></div>
      <div class="stat"><b>২৪/৭</b><span class="bn">লোকাল সাপোর্ট</span></div>
      <div class="stat"><b>১০০%</b><span class="bn">অপটিক্যাল ফাইবার</span></div>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">আমাদের গল্পের অংশ হোন</h2>
      <p class="bn">নতুন সংযোগ থেকে শুরু করে যেকোনো প্রশ্ন — আমরা এক কলের দূরত্বে।</p>
      <div class="btns">
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-green btn-lg bn">প্যাকেজ দেখুন</a>
        <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-white btn-lg bn">যোগাযোগ করুন</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
