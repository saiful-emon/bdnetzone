<?php
/**
 * Template Name: Pay Bill (bKash)
 * (auto-used when the page slug is "pay-bill")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero pink">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>পে বিল</b></div>
    <h1 class="bn" data-fx="rise3d">যে কোন স্থান থেকে <span class="hl-pink" style="color:#FF6EB0">বিকাশে</span> বিল দিন</h1>
    <p class="bn" data-fx="rise">ইন্টারনেট ও মোবাইল ব্যাংকিংয়ের মাধ্যমে বিল দিন ঘরে বসেই — নিচে ধাপে ধাপে পুরো নিয়ম দেখানো আছে।</p>
  </div>
</section>

<!-- ═══════════ MERCHANT CARD ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="pay-hero-card" data-fx="rise3d">
      <div>
        <h2 class="bn">📱 বিকাশ মার্চেন্ট পেমেন্ট</h2>
        <p class="sub bn">বিকাশ অ্যাপের <b>"পেমেন্ট"</b> অপশন থেকে নিচের মার্চেন্ট নম্বরে বিল পরিশোধ করুন। রেফারেন্সে অবশ্যই আপনার <b>কাস্টমার আইডি</b> লিখবেন।</p>
        <div class="merchant-num">01339-334256 <button class="copy-btn bn" data-copy="01339334256">কপি করুন</button></div>
        <p class="bn" style="margin-top:10px;color:#8E2455;font-weight:700;font-size:.9rem">মার্চেন্ট নাম: M/s. Net Zone</p>
        <p class="bn form-note">💡 কাস্টমার আইডি জানা না থাকলে অ্যাকাউন্টস টিমে কল করুন: <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" style="color:var(--bkash);font-weight:800"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a></p>
      </div>
      <div class="phone" style="transform:rotate(-3deg)">
        <div class="screen">
          <div class="pk-head"><span class="pk-logo">b</span> বিকাশ পেমেন্ট</div>
          <div class="pk-body bn">
            <div class="pk-row"><div><small>মার্চেন্ট</small>M/s. Net Zone<div class="pk-num">01339-334256</div></div></div>
            <div class="pk-row"><div><small>রেফারেন্স</small>কাস্টমার আইডি</div></div>
            <div class="pk-row"><div><small>পরিমাণ</small>আপনার মাসিক বিল</div></div>
            <div class="pk-btn">পেমেন্ট নিশ্চিত করুন →</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ STEPS ═══════════ -->
<section class="section on-paper fx3d" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick" style="color:var(--bkash)">ধাপে ধাপে</span>
      <h2 class="bn">বিকাশে বিল দেওয়ার নিয়ম</h2>
    </div>
    <div class="steps" style="max-width:720px;margin:0 auto">
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">বিকাশ অ্যাপে লগইন করুন</h3><p class="bn">আপনার বিকাশ অ্যাকাউন্টের পিন দিয়ে অ্যাপে প্রবেশ করুন।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">"পেমেন্ট" অপশনে ট্যাপ করুন</h3><p class="bn">হোম স্ক্রিনের <b>পেমেন্ট</b> আইকনটি বেছে নিন (Send Money নয়)।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">মার্চেন্ট নম্বর লিখুন</h3><p class="bn">নেট জোনের মার্চেন্ট নম্বরটি টাইপ করুন, অথবা আমাদের অফিস/রসিদে থাকা QR কোড স্ক্যান করুন।</p>
        <div class="hint bn">M/s. Net Zone: 01339-334256</div></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">বিলের পরিমাণ দিন</h3><p class="bn">আপনার মাসিক প্যাকেজের টাকার অংক লিখুন (যেমন: ৳৫০০)।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">রেফারেন্সে কাস্টমার আইডি লিখুন</h3><p class="bn">রেফারেন্স ঘরে আপনার <b>কাস্টমার আইডি</b> লিখুন — এটি দিয়েই আমরা আপনার বিল শনাক্ত করি। ভুলে গেলে বিল আপডেট হতে দেরি হতে পারে।</p>
        <div class="hint bn">উদাহরণ: NZ-1023</div></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">পিন দিয়ে নিশ্চিত করুন</h3><p class="bn">বিকাশ পিন দিয়ে পেমেন্ট সম্পন্ন করুন। কনফার্মেশন SMS-এর <b>TrxID</b> সংরক্ষণ করুন — কোনো সমস্যায় এটিই আপনার প্রমাণ।</p></div>
      </div>
    </div>
    <p class="note bn mt-2" data-fx="rise" style="max-width:720px;margin-inline:auto">⚠️ পেমেন্টের পর বিল আপডেট না হলে বা ভুল হলে <b>TrxID সহ</b> অ্যাকাউন্টস টিমে যোগাযোগ করুন: <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" style="color:var(--green-dark);font-weight:800"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a> — আমরা দ্রুত সমাধান করে দেব।</p>
  </div>
</section>

<!-- ═══════════ PAY FAQ ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">প্রশ্নোত্তর</span>
      <h2 class="bn">বিল নিয়ে সচরাচর জিজ্ঞাসা</h2>
    </div>
    <div class="acc dark-acc" data-fx="rise">
      <details>
        <summary class="bn">বিল কবের মধ্যে পরিশোধ করতে হয়? <span class="ic">＋</span></summary>
        <div class="acc-body bn">মাসের শুরুতেই বিল পরিশোধের অনুরোধ করা হয় — এতে সংযোগ নিরবচ্ছিন্ন থাকে। নির্দিষ্ট তারিখ জানতে অ্যাকাউন্টস টিমে কল করুন।</div>
      </details>
      <details>
        <summary class="bn">পেমেন্টের পর কতক্ষণে বিল আপডেট হয়? <span class="ic">＋</span></summary>
        <div class="acc-body bn">রেফারেন্সে সঠিক কাস্টমার আইডি দিলে সাধারণত দ্রুতই আপডেট হয়ে যায়। দেরি হলে TrxID সহ অ্যাকাউন্টস নম্বরে জানান।</div>
      </details>
      <details>
        <summary class="bn">ভুল নম্বরে টাকা পাঠিয়ে ফেলেছি — কী করব? <span class="ic">＋</span></summary>
        <div class="acc-body bn">দ্রুত আমাদের অ্যাকাউন্টস টিমে কল করুন এবং বিকাশ হেল্পলাইন <b>16247</b>-এ অভিযোগ করুন। যত দ্রুত জানাবেন, সমাধানের সম্ভাবনা তত বেশি।</div>
      </details>
      <details>
        <summary class="bn">বিকাশ ছাড়া অন্য কোনো উপায়ে বিল দেওয়া যায়? <span class="ic">＋</span></summary>
        <div class="acc-body bn">বর্তমানে বিকাশই আমাদের ডিজিটাল পেমেন্ট মাধ্যম। এছাড়া অফিসে এসে সরাসরি নগদে বিল দিতে পারবেন। বিস্তারিত: <?php echo esc_html( nz_opt('accounts_phone') ); ?>।</div>
      </details>
      <details>
        <summary class="bn">পেমেন্টের রসিদ পাব কীভাবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">বিকাশের কনফার্মেশন SMS-ই আপনার ডিজিটাল রসিদ। অফিসিয়াল রসিদ দরকার হলে অ্যাকাউন্টস টিমকে জানালে ব্যবস্থা করে দেওয়া হবে।</div>
      </details>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom" style="background:linear-gradient(135deg,#33101f,#1f0a14 55%,#2a0d1a);border-color:rgba(226,19,110,.3)">
      <h2 class="bn">পেমেন্টে কোনো সমস্যা?</h2>
      <p class="bn">অ্যাকাউন্টস টিম আছে আপনার পাশে — TrxID হাতে রেখে কল করুন, বাকিটা আমরা দেখছি।</p>
      <div class="btns">
        <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" class="btn btn-bkash btn-lg bn">📞 <?php echo esc_html( nz_opt('accounts_phone') ); ?></a>
        <a href="<?php echo esc_url( home_url('/support/') ); ?>" class="btn btn-white btn-lg bn">সাপোর্ট সেন্টার</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
