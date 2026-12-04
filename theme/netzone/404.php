<?php
/**
 * 404 page.
 *
 * @package netzone
 */

get_header();
?>

<section class="page-hero" style="min-height:60vh;display:grid;align-items:center">
  <div class="bg-grid"></div>
  <div class="wrap">
    <h1 style="font-size:clamp(4rem,10vw,7rem);color:var(--green-2)">404</h1>
    <h2 class="bn" data-fx="rise" style="font-size:1.6rem;margin-top:8px">পেজটি খুঁজে পাওয়া যায়নি</h2>
    <p class="bn" data-fx="rise">লিংকটি হয়তো বদলে গেছে — নিচের বাটন থেকে হোমপেজে ফিরে যান।</p>
    <p class="mt-2" data-fx="rise">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-green btn-lg bn">← হোমপেজে ফিরুন</a>
    </p>
  </div>
</section>

<?php get_footer(); ?>
