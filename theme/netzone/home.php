<?php
/**
 * Blog index (set as the "Posts page" in Settings → Reading).
 *
 * @package netzone
 */

get_header();

$nz_gradients = array(
	'linear-gradient(135deg,#2f8f27,#123312)',
	'linear-gradient(135deg,#3057d8,#101c46)',
	'linear-gradient(135deg,#e8447c,#4a1030)',
	'linear-gradient(135deg,#6d3fe0,#1d1046)',
);
$nz_icons = array(
	'<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zM22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
	'<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
	'<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
	'<svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>',
);
?>

<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">হোম</a> <span class="sep">/</span> <b>ব্লগ</b></div>
    <h1 class="bn" data-fx="rise3d">নিউজ ও <span style="color:var(--green-2)">ব্লগ</span></h1>
    <p class="bn" data-fx="rise">নেট জোনের খবর, দরকারি টিপস আর আপনার গ্রাহক অধিকারের কথা — সব এক জায়গায়।</p>
  </div>
</section>

<section class="section on-paper fx3d">
  <div class="wrap">
    <?php if ( have_posts() ) : ?>
    <div class="blog-grid fx-stagger">
      <?php
      $nz_i = 0;
      while ( have_posts() ) :
        the_post();
        $g = $nz_gradients[ $nz_i % 4 ];
        $ic = $nz_icons[ $nz_i % 4 ];
        $nz_i++;
        $cats = get_the_category();
      ?>
      <article class="post-card" data-fx="rise3d">
        <a href="<?php the_permalink(); ?>" class="post-thumb" style="background:<?php echo esc_attr( $g ); ?>">
          <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:100%;object-fit:cover' ) ); } else { echo $ic; } ?>
        </a>
        <div class="post-body">
          <span class="post-meta bn"><?php echo $cats ? esc_html( $cats[0]->name ) : esc_html( get_the_date() ); ?></span>
          <h3 class="bn"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p class="bn"><?php echo esc_html( get_the_excerpt() ); ?></p>
          <a class="post-link bn" href="<?php the_permalink(); ?>">পড়ুন →</a>
        </div>
      </article>
      <?php endwhile; ?>
    </div>
    <div class="tc mt-3">
      <?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?>
    </div>
    <?php else : ?>
    <p class="tc bn" style="color:var(--muted-on-paper);font-size:1.1rem">এখনো কোনো পোস্ট প্রকাশিত হয়নি — শীঘ্রই আসছে!</p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
