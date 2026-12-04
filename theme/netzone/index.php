<?php
/**
 * Generic fallback template (archives, search, uncategorised views).
 *
 * @package netzone
 */

get_header();
?>

<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <h1 class="bn" data-fx="rise3d"><?php
    if ( is_search() ) {
      printf( 'খোঁজার ফলাফল: %s', esc_html( get_search_query() ) );
    } elseif ( is_archive() ) {
      the_archive_title();
    } else {
      echo 'নেট জোন';
    }
    ?></h1>
  </div>
</section>

<section class="section on-paper fx3d">
  <div class="wrap">
    <?php if ( have_posts() ) : ?>
    <div class="blog-grid fx-stagger">
      <?php while ( have_posts() ) : the_post(); ?>
      <article class="post-card" data-fx="rise3d">
        <a href="<?php the_permalink(); ?>" class="post-thumb" style="background:linear-gradient(135deg,#2f8f27,#123312)">
          <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:100%;object-fit:cover' ) ); } else { ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
          <?php } ?>
        </a>
        <div class="post-body">
          <span class="post-meta bn"><?php echo esc_html( get_the_date() ); ?></span>
          <h3 class="bn"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p class="bn"><?php echo esc_html( get_the_excerpt() ); ?></p>
          <a class="post-link bn" href="<?php the_permalink(); ?>">পড়ুন →</a>
        </div>
      </article>
      <?php endwhile; ?>
    </div>
    <div class="tc mt-3"><?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
    <?php else : ?>
    <p class="tc bn" style="color:var(--muted-on-paper);font-size:1.1rem">কিছু পাওয়া যায়নি।</p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
