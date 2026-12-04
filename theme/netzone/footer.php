<?php
/**
 * Net Zone theme footer.
 *
 * @package netzone
 */
?>
<!-- ═══════════ FOOTER ═══════════ -->
<footer>
  <div class="wrap foot-grid">
    <div>
      <svg viewBox="0 0 236 64" xmlns="http://www.w3.org/2000/svg" style="height:44px;width:auto;margin-bottom:16px">
        <ellipse cx="30" cy="37" rx="26" ry="13" transform="rotate(-24 30 37)" fill="none" stroke="#47BA3D" stroke-width="4.2"/>
        <line x1="24" y1="44" x2="51" y2="6" stroke="#47BA3D" stroke-width="3.2" stroke-linecap="round"/>
        <text x="64" y="47" font-family="Georgia,'Times New Roman',serif" font-size="30" fill="#A79B97">Net</text>
        <text x="120" y="47" font-family="Georgia,'Times New Roman',serif" font-size="30" fill="#47BA3D">Zone</text>
      </svg>
      <p class="bn">M/s. Net Zone: বিটিআরসি লাইসেন্সপ্রাপ্ত ইন্টারনেট সার্ভিস প্রোভাইডার। ২০১৫ সাল থেকে শ্রীনগর ও সিরাজদিখানের ঘরে ঘরে দ্রুতগতির নির্ভরযোগ্য ইন্টারনেট পৌঁছে দিচ্ছি।</p>
      <div class="foot-badge bn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg> BTRC লাইসেন্সপ্রাপ্ত ISP</div>
    </div>
    <div>
      <h4 class="bn">কুইক লিংক</h4>
      <div class="foot-links bn">
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>">→ প্যাকেজ ও মূল্য</a>
        <a href="<?php echo esc_url( home_url('/coverage/') ); ?>">→ কভারেজ এরিয়া</a>
        <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>">→ বিকাশে পে বিল</a>
        <a href="<?php echo esc_url( home_url('/speed-test/') ); ?>">→ স্পিড টেস্ট</a>
        <a href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>">→ স্পিড ক্যালকুলেটর</a>
        <a href="<?php echo esc_url( home_url('/support/') ); ?>">→ সাপোর্ট ও FAQ</a>
        <a href="<?php echo esc_url( home_url('/about/') ); ?>">→ আমাদের সম্পর্কে</a>
        <a href="<?php echo esc_url( home_url('/blog/') ); ?>">→ ব্লগ</a>
      </div>
    </div>
    <div>
      <h4 class="bn">জনপ্রিয় প্যাকেজ</h4>
      <div class="foot-links bn">
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>">স্টার্টার — 20 Mbps ৳400</a>
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>">স্ট্যান্ডার্ড — 50 Mbps ৳600</a>
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>">প্লাটিনাম — 100 Mbps ৳1000</a>
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>">স্টার — 200 Mbps ৳2000</a>
        <a href="<?php echo esc_url( home_url('/packages/#btrc') ); ?>">সব বিটিআরসি ট্যারিফ →</a>
      </div>
    </div>
    <div>
      <h4 class="bn">যোগাযোগ</h4>
      <ul class="foot-contact bn">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/><circle cx="12" cy="11" r="3"/></svg> <?php echo esc_html( nz_opt('address') ); ?></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.5 2.8.7a2 2 0 0 1 1.7 2z"/></svg> <span>সাপোর্ট (২৪/৭): <a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>"><?php echo esc_html( nz_opt('support_phone') ); ?></a><br>জেনারেল: <a href="tel:<?php echo esc_attr( nz_tel('general_phone') ); ?>"><?php echo esc_html( nz_opt('general_phone') ); ?></a><br>অ্যাকাউন্টস: <a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a></span></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg> <a href="mailto:<?php echo esc_attr( nz_opt('email') ); ?>"><?php echo esc_html( nz_opt('email') ); ?></a></li>
      </ul>
    </div>
  </div>
  <div class="foot-bottom">
    <div class="wrap">
      <span class="bn">© <?php echo esc_html( date_i18n('Y') ); ?> M/s. Net Zone। সর্বস্বত্ব সংরক্ষিত। BTRC লাইসেন্সপ্রাপ্ত ISP।</span>
      <div class="socials">
        <a href="<?php echo esc_url( nz_opt('facebook_url') ); ?>" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="<?php echo esc_url( nz_wa_url() ); ?>" aria-label="WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.2 1.2-1.7 1.2-.4.1-1 .1-1.6-.1-3.5-1.1-5.8-4.6-6-4.8-.2-.3-1.4-1.9-1.4-3.6 0-1.7.9-2.5 1.2-2.9.3-.3.7-.4.9-.4h.6c.2 0 .5-.1.7.5l1 2.3c.1.2.1.4 0 .6l-.4.6-.5.6c-.2.2-.3.4-.1.7.2.3.9 1.5 2 2.4 1.4 1.2 2.5 1.6 2.9 1.8.3.2.5.1.7-.1l1.1-1.3c.2-.3.5-.2.8-.1l2.2 1c.3.2.5.3.6.4.1.2.1.9-.1 1.5z"/></svg></a>
      </div>
    </div>
  </div>
</footer>

<!-- floating call -->
<div class="fab">
  <a class="call" href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>" aria-label="কল করুন">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.5 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
  </a>
</div>

<!-- mobile quick bar -->
<nav class="mbar" aria-label="দ্রুত মেনু">
  <div class="mbar-in bn">
    <a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.5 2.8.7a2 2 0 0 1 1.7 2z"/></svg>কল</a>
    <a href="<?php echo esc_url( home_url('/packages/') ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>প্যাকেজ</a>
    <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>" class="pay"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>পে বিল</a>
    <a href="<?php echo esc_url( home_url('/coverage/') ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/><circle cx="12" cy="11" r="3"/></svg>কভারেজ</a>
  </div>
</nav>

<?php wp_footer(); ?>
</body>
</html>
