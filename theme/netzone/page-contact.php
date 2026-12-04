<?php
/**
 * Template Name: Contact Us
 * (auto-used when the page slug is "contact")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>যোগাযোগ</b></div>
    <h1 class="bn" data-fx="rise3d">চলুন <span style="color:var(--green-2)">কথা বলি</span></h1>
    <p class="bn" data-fx="rise">নতুন সংযোগ নিতে চান, কভারেজ জানতে চান, নাকি পুরনো গ্রাহক হিসেবে সাহায্য দরকার — যেটাই হোক, আমরা শুনছি।</p>
  </div>
</section>

<!-- ═══════════ CONTACT GRID ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap contact-grid">
    <div data-fx="left" class="fx-stagger">
      <div class="c-card" data-fx="rise">
        <div class="f-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a9 9 0 0 1 9 9c0 6-9 11-9 11S3 17 3 11a9 9 0 0 1 9-9z"/><circle cx="12" cy="11" r="3"/></svg></div>
        <div><h3 class="bn">অফিস ও সার্ভিস এলাকা</h3><p class="bn">হাসাড়া, শ্রীনগর উপজেলা, মুন্সীগঞ্জ<br>অফিস ভিজিট: অ্যাপয়েন্টমেন্টে</p></div>
      </div>
      <div class="c-card" data-fx="rise">
        <div class="f-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg></div>
        <div><h3 class="bn">সাপোর্ট (২৪/৭)</h3><p><a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>"><?php echo esc_html( nz_opt('support_phone') ); ?></a></p></div>
      </div>
      <div class="c-card" data-fx="rise">
        <div class="f-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.5 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
        <div><h3 class="bn">নতুন সংযোগ / জেনারেল</h3><p><a href="tel:<?php echo esc_attr( nz_tel('general_phone') ); ?>"><?php echo esc_html( nz_opt('general_phone') ); ?></a></p></div>
      </div>
      <div class="c-card" data-fx="rise">
        <div class="f-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></div>
        <div><h3 class="bn">বিলিং ও অ্যাকাউন্টস</h3><p><a href="tel:<?php echo esc_attr( nz_tel('accounts_phone') ); ?>"><?php echo esc_html( nz_opt('accounts_phone') ); ?></a></p></div>
      </div>
      <div class="c-card" data-fx="rise">
        <div class="f-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg></div>
        <div><h3 class="bn">ইমেইল</h3><p><a href="mailto:<?php echo esc_attr( nz_opt('email') ); ?>" style="word-break:break-all"><?php echo esc_html( nz_opt('email') ); ?></a></p></div>
      </div>
      <div class="c-card" data-fx="rise">
        <div class="f-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2z"/></svg></div>
        <div><h3 class="bn">হোয়াটসঅ্যাপ</h3><p><a href="<?php echo esc_url( nz_wa_url() ); ?>"><?php echo esc_html( nz_opt('support_phone') ); ?> এ মেসেজ করুন</a></p></div>
      </div>
    </div>

    <div data-fx="right">
      <div class="form-card">
        <h3 class="bn">✉️ আমাদের মেসেজ পাঠান</h3>
        <?php if ( isset( $_GET['sent'] ) ) : ?>
          <div class="alert-ok bn">✅ আপনার বার্তা পাঠানো হয়েছে — আমরা দ্রুত যোগাযোগ করব। ধন্যবাদ!</div>
          <?php endif; ?>
          <form id="nz-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
          <input type="hidden" name="action" value="nz_contact">
          <?php wp_nonce_field( 'nz_contact', 'nz_nonce' ); ?>
          <input type="text" name="website" value="" style="display:none" tabindex="-1" autocomplete="off">
          <div class="frow">
            <div class="field"><label class="bn" for="cf-name">আপনার নাম *</label><input class="bn" id="cf-name" name="name" type="text" required placeholder="নাম লিখুন"></div>
            <div class="field"><label class="bn" for="cf-phone">ফোন নম্বর *</label><input id="cf-phone" name="phone" type="tel" required placeholder="01XXXXXXXXX"></div>
          </div>
          <div class="frow">
            <div class="field"><label class="bn" for="cf-email">ইমেইল (ঐচ্ছিক)</label><input id="cf-email" name="email" type="email" placeholder="you@email.com"></div>
            <div class="field"><label class="bn" for="cf-subject">বিষয়</label>
              <select class="bn" id="cf-subject" name="subject">
                <option>নতুন সংযোগ চাই</option>
                <option>কভারেজ জানতে চাই</option>
                <option>সাপোর্ট / সমস্যা</option>
                <option>বিলিং</option>
                <option>অন্যান্য</option>
              </select>
            </div>
          </div>
          <div class="field" style="margin-bottom:18px"><label class="bn" for="cf-msg">আপনার বার্তা *</label><textarea class="bn" id="cf-msg" name="message" required placeholder="আপনার এলাকা ও প্রয়োজন লিখুন…"></textarea></div>
          <button type="submit" class="btn btn-green btn-lg bn" style="width:100%">বার্তা পাঠান →</button>
          <p class="form-note bn">সাধারণত কয়েক ঘণ্টার মধ্যেই আমরা ফিরতি যোগাযোগ করি। জরুরি হলে সরাসরি কল করুন।</p>
        </form>
      </div>
    </div>
  </div>

  <div class="wrap">
    <div class="map-embed" data-fx="rise3d">
      <iframe src="https://www.google.com/maps?q=Hasara,+Sreenagar,+Munshiganj,+Bangladesh&output=embed" loading="lazy" title="নেট জোন সার্ভিস এলাকা ম্যাপ" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>

<?php get_footer(); ?>
