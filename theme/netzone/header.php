<?php
/**
 * Net Zone theme header.
 *
 * @package netzone
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="scroll-progress"></div>

<!-- ═══════════ TOPBAR ═══════════ -->
<div class="topbar">
  <div class="wrap">
    <div class="tb-left">
      <a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.5 2.8.7a2 2 0 0 1 1.7 2z"/></svg> ২৪/৭ হটলাইন: <?php echo esc_html( nz_opt('support_phone') ); ?></a>
      <span class="dot hide-sm"></span>
      <a class="hide-sm" href="mailto:<?php echo esc_attr( nz_opt('email') ); ?>"><?php echo esc_html( nz_opt('email') ); ?></a>
    </div>
    <div class="tb-right">
      <a href="<?php echo esc_url( home_url('/packages/#btrc') ); ?>" class="tb-badge">✓ BTRC Approved Tariff</a>
      <span class="dot"></span>
      <a href="<?php echo esc_url( home_url('/pay-bill/') ); ?>">পে বিল</a>
    </div>
  </div>
</div>

<!-- ═══════════ NAV ═══════════ -->
<header class="nav">
  <div class="wrap">
    <a class="brand" href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Net Zone">
      <svg viewBox="0 0 236 64" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Net Zone logo">
        <ellipse cx="30" cy="37" rx="26" ry="13" transform="rotate(-24 30 37)" fill="none" stroke="#47BA3D" stroke-width="4.2"/>
        <line x1="24" y1="44" x2="51" y2="6" stroke="#47BA3D" stroke-width="3.2" stroke-linecap="round"/>
        <text x="64" y="47" font-family="Georgia,'Times New Roman',serif" font-size="30" fill="#A79B97">Net</text>
        <text x="120" y="47" font-family="Georgia,'Times New Roman',serif" font-size="30" fill="#47BA3D">Zone</text>
      </svg>
    </a>
    <nav class="nav-links" id="navLinks">
      <?php
      nz_nav_link( 'home', 'হোম' );
      nz_nav_link( 'packages', 'প্যাকেজ' );
      nz_nav_link( 'coverage', 'কভারেজ' );
      nz_nav_link( 'pay-bill', 'পে বিল' );
      nz_nav_link( 'support', 'সাপোর্ট' );
      nz_nav_link( 'about', 'আমাদের সম্পর্কে' );
      nz_nav_link( 'blog', 'ব্লগ' );
      nz_nav_link( 'contact', 'যোগাযোগ' );
      ?>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-green btn-sm nav-cta">সংযোগ নিন</a>
    </nav>
    <button class="burger" aria-label="মেনু" aria-expanded="false">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h12"/></svg>
    </button>
  </div>
</header>

