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
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>পে বিল</b></div>
    <h1 class="bn" data-fx="rise3d">যে কোন স্থান থেকে <span style="color:var(--green-2)">বাংলা QR</span>-এ বিল দিন</h1>
    <p class="bn" data-fx="rise">বিকাশ, নগদ, রকেট বা ব্যাংকের অ্যাপ দিয়ে নেট জোনের বাংলা QR স্ক্যান করে ঘরে বসেই মাসিক বিল দিন। নিচে ধাপে ধাপে পুরো নিয়ম দেওয়া আছে।</p>
  </div>
</section>

<!-- ═══════════ MERCHANT CARD ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="pay-hero-card qr" data-fx="rise3d">
      <div>
        <h2 class="bn">বাংলা QR দিয়ে পেমেন্ট</h2>
        <p class="sub bn">আপনার অ্যাপের <b>QR স্ক্যান</b> অপশন থেকে পাশের QR কোডটি স্ক্যান করুন। রেফারেন্সে অবশ্যই আপনার <b>কাস্টমার আইডি</b> লিখবেন।</p>
        <p class="bn qr-label">বাংলা QR লোগো আছে এমন যেকোনো অ্যাপ দিয়ে পেমেন্ট করা যায়:</p>
        <div class="app-chips bn"><span>বিকাশ</span><span>নগদ</span><span>রকেট</span><span>উপায়</span><span>ব্যাংকের অ্যাপ</span></div>
        <p class="bn qr-label">মার্চেন্ট আইডি</p>
        <div class="merchant-num qr"><?php echo esc_html( nz_opt('qr_merchant_id') ); ?> <button class="copy-btn qr bn" data-copy="<?php echo esc_attr( nz_opt('qr_merchant_id') ); ?>">কপি করুন</button></div>
        <p class="bn qr-check">মার্চেন্ট নাম: M/S NET ZONE। পেমেন্টের আগে অ্যাপের স্ক্রিনে এই নাম ও আইডি মিলিয়ে নিন।</p>
        <p class="bn form-note">💡 কাস্টমার আইডি জানা না থাকলে অ্যাকাউন্টস টিমে কল করুন: <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" style="color:var(--green-dark);font-weight:800"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a></p>
      </div>
      <div class="qr-card">
        <img src="<?php echo esc_url( nz_qr_url() ); ?>" width="828" height="828" alt="নেট জোনের বাংলা QR কোড, মার্চেন্ট M/S NET ZONE">
        <div class="qr-name">M/S NET ZONE</div>
        <div class="qr-id">মার্চেন্ট আইডি: <?php echo esc_html( nz_opt('qr_merchant_id') ); ?></div>
        <a href="<?php echo esc_url( nz_qr_url() ); ?>" download="netzone-bangla-qr.png" class="btn btn-green bn">QR ছবি ডাউনলোড করুন</a>
        <p class="qr-tip bn">একই ফোন থেকে বিল দিচ্ছেন? ছবিটি ডাউনলোড করুন। অনেক অ্যাপের স্ক্যানারে গ্যালারি থেকে QR ছবি বেছে নেওয়ার অপশন থাকে।</p>
      </div>
    </div>

    <div class="alt-pay" data-fx="rise">
      <h3 class="bn">বিকল্প উপায়: বিকাশ মার্চেন্ট নম্বর</h3>
      <p class="bn">বিকাশ অ্যাপের <b>পেমেন্ট</b> অপশন থেকে আমাদের বিকাশ মার্চেন্ট নম্বরেও বিল দিতে পারেন। এখানেও রেফারেন্সে কাস্টমার আইডি লিখুন। তবে আমরা বাংলা QR ব্যবহারের পরামর্শ দিই।</p>
      <div class="merchant-num alt"><?php echo esc_html( nz_opt('bkash_number') ); ?> <button class="copy-btn bn" data-copy="<?php echo esc_attr( nz_tel('bkash_number') ); ?>">কপি করুন</button></div>
    </div>
  </div>
</section>

<!-- ═══════════ STEPS ═══════════ -->
<section class="section on-paper fx3d" style="padding-top:0">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick" style="color:var(--green-dark)">ধাপে ধাপে</span>
      <h2 class="bn">বাংলা QR-এ বিল দেওয়ার নিয়ম</h2>
    </div>
    <div class="steps green" style="max-width:720px;margin:0 auto">
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">অ্যাপে লগইন করুন</h3><p class="bn">বিকাশ, নগদ, রকেট, উপায় বা আপনার ব্যাংকের অ্যাপে প্রবেশ করুন।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">"QR স্ক্যান" অপশনে ট্যাপ করুন</h3><p class="bn">অ্যাপের হোম স্ক্রিনে <b>QR স্ক্যান</b> বা <b>Scan QR</b> অপশনটি বেছে নিন।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">নেট জোনের QR স্ক্যান করুন</h3><p class="bn">এই পেজের QR কোড, অফিসে রাখা QR অথবা ডাউনলোড করা QR ছবিটি স্ক্যান করুন।</p>
        <div class="hint bn">M/S NET ZONE<br>মার্চেন্ট আইডি: <?php echo esc_html( nz_opt('qr_merchant_id') ); ?></div></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">নাম ও আইডি মিলিয়ে নিন</h3><p class="bn">স্ক্রিনে মার্চেন্ট নাম <b>M/S NET ZONE</b> দেখাচ্ছে কিনা দেখে নিন। নাম না মিললে পেমেন্ট করবেন না।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">বিলের পরিমাণ দিন</h3><p class="bn">আপনার মাসিক প্যাকেজের টাকার অংক লিখুন (যেমন: ৳৬০০)।</p></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">রেফারেন্সে কাস্টমার আইডি লিখুন</h3><p class="bn">রেফারেন্স ঘরে আপনার <b>কাস্টমার আইডি</b> লিখুন। এটি দিয়েই আমরা আপনার বিল শনাক্ত করি। না লিখলে বিল আপডেট হতে দেরি হতে পারে।</p>
        <div class="hint bn">উদাহরণ: NZ-1023</div></div>
      </div>
      <div class="step" data-fx="left">
        <div class="step-n"></div>
        <div><h3 class="bn">পিন দিয়ে নিশ্চিত করুন</h3><p class="bn">অ্যাপের পিন দিয়ে পেমেন্ট সম্পন্ন করুন। রসিদের <b>ট্রানজেকশন আইডি (TrxID)</b> সংরক্ষণ করুন। কোনো সমস্যা হলে এটিই আপনার প্রমাণ।</p></div>
      </div>
    </div>
    <p class="note bn mt-2" data-fx="rise" style="max-width:720px;margin-inline:auto">⚠️ পেমেন্টের পর বিল আপডেট না হলে বা ভুল হলে <b>TrxID সহ</b> অ্যাকাউন্টস টিমে যোগাযোগ করুন: <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" style="color:var(--green-dark);font-weight:800"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a>। আমরা দ্রুত সমাধান করে দেব।</p>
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
        <div class="acc-body bn">মাসের শুরুতেই বিল পরিশোধের অনুরোধ করা হয়। এতে সংযোগ নিরবচ্ছিন্ন থাকে। নির্দিষ্ট তারিখ জানতে অ্যাকাউন্টস টিমে কল করুন।</div>
      </details>
      <details>
        <summary class="bn">কোন কোন অ্যাপ দিয়ে বিল দেওয়া যায়? <span class="ic">＋</span></summary>
        <div class="acc-body bn">বাংলা QR লোগো আছে এমন যেকোনো মোবাইল ব্যাংকিং বা ব্যাংকের অ্যাপ দিয়ে আমাদের QR স্ক্যান করে বিল দিতে পারবেন, যেমন বিকাশ, নগদ, রকেট ও উপায়। চাইলে অফিসে এসে সরাসরি ক্যাশেও বিল দিতে পারবেন।</div>
      </details>
      <details>
        <summary class="bn">পেমেন্টের পর কতক্ষণে বিল আপডেট হয়? <span class="ic">＋</span></summary>
        <div class="acc-body bn">রেফারেন্সে সঠিক কাস্টমার আইডি দিলে সাধারণত দ্রুতই আপডেট হয়ে যায়। দেরি হলে TrxID সহ অ্যাকাউন্টস নম্বরে জানান।</div>
      </details>
      <details>
        <summary class="bn">ভুল জায়গায় টাকা পাঠিয়ে ফেলেছি, কী করব? <span class="ic">＋</span></summary>
        <div class="acc-body bn">দ্রুত আমাদের অ্যাকাউন্টস টিমে কল করুন। যে অ্যাপ দিয়ে টাকা পাঠিয়েছেন, তার হেল্পলাইনেও অভিযোগ করুন (বিকাশ: <b>16247</b>)। যত দ্রুত জানাবেন, সমাধানের সম্ভাবনা তত বেশি।</div>
      </details>
      <details>
        <summary class="bn">পেমেন্টের রসিদ পাব কীভাবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">অ্যাপের পেমেন্ট রসিদ ও কনফার্মেশন SMS-ই আপনার ডিজিটাল রসিদ। অফিসিয়াল রসিদ দরকার হলে অ্যাকাউন্টস টিমকে জানালে ব্যবস্থা করে দেওয়া হবে।</div>
      </details>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">পেমেন্টে কোনো সমস্যা?</h2>
      <p class="bn">অ্যাকাউন্টস টিম আছে আপনার পাশে। TrxID হাতে রেখে কল করুন, বাকিটা আমরা দেখছি।</p>
      <div class="btns">
        <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" class="btn btn-green btn-lg bn">📞 <?php echo esc_html( nz_opt('accounts_phone') ); ?></a>
        <a href="<?php echo esc_url( home_url('/support/') ); ?>" class="btn btn-white btn-lg bn">সাপোর্ট সেন্টার</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
