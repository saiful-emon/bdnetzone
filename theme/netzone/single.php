<?php
/**
 * Single blog post.
 *
 * @package netzone
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); $cats = get_the_category(); ?>
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">হোম</a> <span class="sep">/</span>
      <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">ব্লগ</a> <span class="sep">/</span>
      <b><?php echo $cats ? esc_html( $cats[0]->name ) : 'পোস্ট'; ?></b>
    </div>
    <h1 class="bn" data-fx="rise3d"><?php the_title(); ?></h1>
    <p class="bn" data-fx="rise"><?php echo esc_html( get_the_date() ); ?> • নেট জোন টিম</p>
  </div>
</section>

<section class="section on-paper">
  <div class="wrap">
    <div class="post-content bn" data-fx="rise">
      <?php if ( has_post_thumbnail() ) : ?>
        <?php the_post_thumbnail( 'large', array( 'style' => 'border-radius:18px;margin-bottom:26px;width:100%' ) ); ?>
      <?php endif; ?>
      <?php the_content(); ?>
      <p class="mt-2"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="btn btn-dark btn-sm bn">← সব পোস্ট</a></p>
    </div>
  </div>
</section>
<?php endwhile; ?>

<?php get_footer(); ?>
