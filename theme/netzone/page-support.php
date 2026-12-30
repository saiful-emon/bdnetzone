<?php
/**
 * Template Name: Support / FAQ
 * (auto-used when the page slug is "support")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>সাপোর্ট</b></div>
    <h1 class="bn" data-fx="rise3d">সাপোর্ট সেন্টার — আমরা আছি <span style="color:var(--green-2)">২৪/৭</span></h1>
    <p class="bn" data-fx="rise">দিন হোক বা রাত — ফোন করলেই পাবেন আপনার এলাকার মানুষকে, যিনি সমস্যাটা বোঝেন এবং সমাধান করেন।</p>
  </div>
</section>

<!-- ═══════════ HOTLINES ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="grid-4 fx-stagger">
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg></div>
        <h3 class="bn tilt-pop">সাপোর্ট হটলাইন (২৪/৭)</h3>
        <p class="bn">সংযোগ সমস্যা ও টেকনিক্যাল সহায়তা</p>
        <p class="mt-1"><a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>" style="color:var(--green-dark);font-weight:800;font-size:1.05rem"><?php echo esc_html( nz_opt('support_phone') ); ?></a></p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.5 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
        <h3 class="bn tilt-pop">জেনারেল কন্টাক্ট</h3>
        <p class="bn">নতুন সংযোগ ও সাধারণ জিজ্ঞাসা</p>
        <p class="mt-1"><a href="tel:<?php echo esc_attr( nz_tel('general_phone') ); ?>" style="color:var(--green-dark);font-weight:800;font-size:1.05rem"><?php echo esc_html( nz_opt('general_phone') ); ?></a></p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></div>
        <h3 class="bn tilt-pop">বিলিং ও অ্যাকাউন্টস</h3>
        <p class="bn">বিল, পেমেন্ট ও বার্ষিক অফার</p>
        <p class="mt-1"><a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>" style="color:var(--green-dark);font-weight:800;font-size:1.05rem"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a></p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg></div>
        <h3 class="bn tilt-pop">ইমেইল</h3>
        <p class="bn">লিখিত অভিযোগ ও ডকুমেন্ট</p>
        <p class="mt-1"><a href="mailto:<?php echo esc_attr( nz_opt('email') ); ?>" style="color:var(--green-dark);font-weight:800;font-size:.92rem;word-break:break-all"><?php echo esc_html( nz_opt('email') ); ?></a></p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ QUICK FIX ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">দ্রুত সমাধান</span>
      <h2 class="bn">কল করার আগে ৬০ সেকেন্ডের <span style="color:var(--green-2)">চেকলিস্ট</span></h2>
      <p class="bn">অনেক সমস্যা এই তিন ধাপেই ঠিক হয়ে যায় — না হলে তো আমরা আছিই।</p>
    </div>
    <div class="grid-3 fx-stagger">
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop" style="font-size:1.3rem">১</div>
        <h3 class="bn tilt-pop">রাউটার রিস্টার্ট করুন</h3>
        <p class="bn">রাউটারের পাওয়ার খুলে ৩০ সেকেন্ড অপেক্ষা করে আবার লাগান — ৭০% সমস্যা এতেই মিটে যায়।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop" style="font-size:1.3rem">২</div>
        <h3 class="bn tilt-pop">ক্যাবল ও আলো দেখুন</h3>
        <p class="bn">ফাইবার ক্যাবল ঠিকমতো লাগানো আছে কিনা আর রাউটারে লাল আলো (LOS) জ্বলছে কিনা খেয়াল করুন।</p>
      </div>
      <div class="f-card tilt" data-fx="rise3d">
        <div class="f-ico tilt-pop" style="font-size:1.3rem">৩</div>
        <h3 class="bn tilt-pop">তবুও ঠিক না হলে — কল করুন</h3>
        <p class="bn">লাল আলো জ্বললে বা সমস্যা থাকলে ২৪/৭ হটলাইনে কল করুন — দরকারে টেকনিশিয়ান বাসায় যাবে।</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ GUARANTEE ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">গ্রাহক অধিকার</span>
      <h2 class="bn">ডাউনটাইমে বিল ছাড় — বিটিআরসি নিয়মে</h2>
      <p class="bn">টানা বিভ্রাটে বিল ছাড় আপনার আইনি অধিকার — নেট জোনে এটি অটোমেটিক প্রযোজ্য।</p>
    </div>
    <div class="gtable fx-stagger">
      <div class="gcard" data-fx="rise3d"><div class="days bn">টানা ৫+ দিন</div><div class="pay bn">মাসিক বিলের ৫০% দিবেন</div><p class="bn">অর্ধেক বিল মাফ</p></div>
      <div class="gcard" data-fx="rise3d" style="border-color:var(--green);border-width:2px"><div class="days bn">টানা ১০+ দিন</div><div class="pay bn">মাসিক বিলের ২৫% দিবেন</div><p class="bn">তিন-চতুর্থাংশ মাফ</p></div>
      <div class="gcard" data-fx="rise3d"><div class="days bn">টানা ১৫+ দিন</div><div class="pay bn">সম্পূর্ণ ফ্রি</div><p class="bn">সেই মাসে কোনো বিল নয়</p></div>
    </div>
  </div>
</section>

<!-- ═══════════ FULL FAQ ═══════════ -->
<section class="section fx3d">
  <div class="wrap">
    <div class="sec-head" data-fx="rise3d">
      <span class="kick">সচরাচর জিজ্ঞাসা</span>
      <h2 class="bn">সব প্রশ্নের উত্তর</h2>
    </div>
    <div class="acc dark-acc" data-fx="rise">
      <details open>
        <summary class="bn">ইন্টারনেট বন্ধ — এখন কী করব? <span class="ic">＋</span></summary>
        <div class="acc-body bn">প্রথমে রাউটার রিস্টার্ট করুন (উপরের চেকলিস্ট দেখুন)। ঠিক না হলে ২৪/৭ হটলাইনে কল করুন: <b><?php echo esc_html( nz_opt('support_phone') ); ?></b> — টিম সমস্যা নির্ণয় করবে এবং দরকারে টেকনিশিয়ান পাঠাবে।</div>
      </details>
      <details>
        <summary class="bn">বিল কীভাবে দেব? <span class="ic">＋</span></summary>
        <div class="acc-body bn">সবচেয়ে সহজ উপায় বাংলা QR: বিকাশ, নগদ, রকেট বা ব্যাংকের অ্যাপে আমাদের QR স্ক্যান করে বিল দিন। <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>" style="color:var(--green-2);font-weight:700">পে বিল পেজে</a> ধাপে ধাপে নিয়ম দেওয়া আছে। এছাড়া অফিসে সরাসরি ক্যাশেও দিতে পারবেন।</div>
      </details>
      <details>
        <summary class="bn">কয়েকদিন ধরে সার্ভিস বন্ধ থাকলে বিলের কী হবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">বিটিআরসি নিয়ম অনুযায়ী — টানা ৫ দিন বন্ধ থাকলে বিলের ৫০%, ১০ দিনে ২৫% দেবেন, আর ১৫ দিনের বেশি হলে সেই মাসে কোনো বিলই দিতে হবে না। নেট জোনে এটা অটোমেটিক প্রযোজ্য হয়।</div>
      </details>
      <details>
        <summary class="bn">প্যাকেজ আপগ্রেড করব কীভাবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">যেকোনো সময় কল বা ইমেইল করুন — উপযুক্ত স্পিড বেছে নিতে সাহায্য করব এবং দ্রুত প্যাকেজ বদলে দেব।</div>
      </details>
      <details>
        <summary class="bn">ইনস্টলেশন কি সত্যিই ফ্রি? <span class="ic">＋</span></summary>
        <div class="acc-body bn">হ্যাঁ — সব রেসিডেনশিয়াল প্যাকেজে ইনস্টলেশন সম্পূর্ণ ফ্রি, কোনো শর্ত নেই।</div>
      </details>
      <details>
        <summary class="bn">বার্ষিক পেমেন্টে ছাড় আছে? <span class="ic">＋</span></summary>
        <div class="acc-body bn">আছে! এক বছরের বিল অগ্রিম দিলে বিশেষ ছাড়। বর্তমান অফার জানতে অ্যাকাউন্টস টিম: <?php echo esc_html( nz_opt('accounts_phone') ); ?>।</div>
      </details>
      <details>
        <summary class="bn">আমার এলাকায় নেট জোন আছে কিনা জানব কীভাবে? <span class="ic">＋</span></summary>
        <div class="acc-body bn"><a href="<?php echo esc_url( home_url('/coverage/') ); ?>" style="color:var(--green-2);font-weight:700">কভারেজ পেজে</a> গিয়ে এলাকার নাম লিখে চেক করুন, অথবা ঠিকানাসহ সরাসরি আমাদের কল করুন।</div>
      </details>
      <details>
        <summary class="bn">অভিযোগ করার পর কতদিনে সমাধান হয়? <span class="ic">＋</span></summary>
        <div class="acc-body bn">প্রতিটি অভিযোগ টিকেট আকারে নথিভুক্ত হয় এবং দ্রুততার সাথে সমাধান করা হয় — বেশিরভাগ ক্ষেত্রে একই দিনে। বিটিআরসি নিয়ম অনুযায়ী সব অভিযোগের রেকর্ড অন্তত ৬ মাস সংরক্ষিত থাকে।</div>
      </details>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">সমস্যা এখনো আছে? সরাসরি কথা বলুন</h2>
      <p class="bn">২৪ ঘণ্টা, সপ্তাহের ৭ দিন — আমাদের টিম এক কলের দূরত্বে।</p>
      <div class="btns">
        <a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>" class="btn btn-green btn-lg bn">📞 ২৪/৭ হটলাইন</a>
        <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-white btn-lg bn">মেসেজ পাঠান</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
