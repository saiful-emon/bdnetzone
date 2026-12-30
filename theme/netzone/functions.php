<?php
/**
 * Net Zone theme functions.
 *
 * @package netzone
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------- setup */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => 'Primary Menu (optional — header nav is built in)' ) );
} );

/* -------------------------------------------------- assets */
add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'nz-fonts', 'https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'nz-main', get_template_directory_uri() . '/assets/css/main.css', array(), $v );
	wp_enqueue_style( 'nz-style', get_stylesheet_uri(), array( 'nz-main' ), $v );
	wp_enqueue_script( 'nz-main', get_template_directory_uri() . '/assets/js/main.js', array(), $v, true );
	wp_localize_script( 'nz-main', 'NZ', array(
		'generalPhone'        => nz_tel( 'general_phone' ),
		'generalPhoneDisplay' => nz_opt( 'general_phone' ),
	) );
} );

/* -------------------------------------------------- site info helpers */
function nz_defaults() {
	return array(
		'support_phone'  => '+880 1921-046247',
		'general_phone'  => '+880 1797-570256',
		'accounts_phone' => '+880 1859-664230',
		'email'          => 'Iftakhyrul@bdnetzone.com',
		'address'        => 'হাসাড়া, শ্রীনগর, মুন্সীগঞ্জ',
		'bkash_number'   => '01339-334256',
		'qr_merchant_id' => '9006019903946601',
		'qr_image'       => '',
		'whatsapp'       => '8801921046247',
		'facebook_url'   => '#',
	);
}

function nz_opt( $key ) {
	$d = nz_defaults();
	$v = get_theme_mod( 'nz_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
	return is_string( $v ) ? trim( $v ) : $v;
}

function nz_tel( $key ) {
	return preg_replace( '/[^0-9+]/', '', nz_opt( $key ) );
}

/* Bangla QR image: the uploaded one from the Customizer, or the theme's default. */
function nz_qr_url() {
	$img = nz_opt( 'qr_image' );
	return $img ? $img : get_template_directory_uri() . '/assets/img/netzone-bangla-qr.png';
}

function nz_wa_url() {
	return 'https://wa.me/' . preg_replace( '/[^0-9]/', '', nz_opt( 'whatsapp' ) );
}

/**
 * Header nav link with active state.
 */
function nz_nav_link( $slug, $label ) {
	if ( 'home' === $slug ) {
		$url    = home_url( '/' );
		$active = is_front_page();
	} elseif ( 'blog' === $slug ) {
		$url    = home_url( '/blog/' );
		$active = is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_archive();
	} else {
		$url    = home_url( '/' . $slug . '/' );
		$active = is_page( $slug );
	}
	printf(
		'<a href="%s"%s>%s</a>',
		esc_url( $url ),
		$active ? ' class="active"' : '',
		esc_html( $label )
	);
}

/* -------------------------------------------------- customizer */
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'nz_info', array(
		'title'    => 'Net Zone তথ্য (Contact, Bangla QR & bKash)',
		'priority' => 20,
	) );

	$fields = array(
		'support_phone'  => array( 'সাপোর্ট ফোন (২৪/৭ hotline)', 'text' ),
		'general_phone'  => array( 'জেনারেল / নতুন সংযোগ ফোন', 'text' ),
		'accounts_phone' => array( 'অ্যাকাউন্টস / বিলিং ফোন', 'text' ),
		'email'          => array( 'ইমেইল', 'text' ),
		'address'        => array( 'ঠিকানা (ফুটারে দেখাবে)', 'text' ),
		'bkash_number'   => array( 'bKash মার্চেন্ট নম্বর (বিকল্প উপায়) ⚠️ অবশ্যই আসল নম্বর দিন', 'text' ),
		'qr_merchant_id' => array( 'বাংলা QR মার্চেন্ট আইডি (অ্যাপের রসিদে যে আইডি দেখায়)', 'text' ),
		'whatsapp'       => array( 'WhatsApp নম্বর (শুধু সংখ্যা, যেমন 8801921046247)', 'text' ),
		'facebook_url'   => array( 'Facebook পেজ URL', 'url' ),
	);

	foreach ( $fields as $key => $cfg ) {
		$wp_customize->add_setting( 'nz_' . $key, array(
			'default'           => nz_defaults()[ $key ],
			'sanitize_callback' => ( 'url' === $cfg[1] ) ? 'esc_url_raw' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'nz_' . $key, array(
			'label'   => $cfg[0],
			'section' => 'nz_info',
			'type'    => 'text',
		) );
	}

	// Bangla QR image. Leave empty to use the QR that ships with the theme.
	$wp_customize->add_setting( 'nz_qr_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nz_qr_image', array(
		'label'       => 'বাংলা QR ছবি',
		'description' => 'নতুন QR পেলে এখানে আপলোড করুন। খালি রাখলে থিমের QR দেখাবে। QR বদলালে উপরের মার্চেন্ট আইডিও বদলে দিন।',
		'section'     => 'nz_info',
	) ) );
} );

/* -------------------------------------------------- head extras */
add_action( 'wp_head', function () {
	// Fallback favicon when no Site Icon is set.
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	}
	// LocalBusiness structured data on the front page.
	if ( is_front_page() ) {
		$ld = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'LocalBusiness',
			'name'        => 'Net Zone',
			'description' => 'BTRC-licensed Internet Service Provider in Sreenagar, Munshiganj',
			'telephone'   => nz_tel( 'general_phone' ),
			'email'       => nz_opt( 'email' ),
			'url'         => home_url( '/' ),
			'priceRange'  => '৳400-৳3150',
			'address'     => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Hasara, Sreenagar',
				'addressRegion'   => 'Munshiganj',
				'addressCountry'  => 'BD',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 5 );

/* -------------------------------------------------- excerpts */
add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/* -------------------------------------------------- contact form */
add_action( 'admin_post_nopriv_nz_contact', 'nz_handle_contact' );
add_action( 'admin_post_nz_contact', 'nz_handle_contact' );

function nz_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );

	if ( ! isset( $_POST['nz_nonce'] ) || ! wp_verify_nonce( $_POST['nz_nonce'], 'nz_contact' ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	// Honeypot — bots fill this, humans never see it.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( $name && $phone && $message ) {
		$body  = "নাম: {$name}\nফোন: {$phone}\nইমেইল: " . ( $email ? $email : '—' ) . "\nবিষয়: {$subject}\n\n{$message}\n\n— bdnetzone.com ওয়েবসাইট ফর্ম";
		$headers = array();
		if ( $email ) {
			$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
		}
		wp_mail(
			get_option( 'admin_email' ),
			'ওয়েবসাইট থেকে নতুন বার্তা — ' . $name . ( $subject ? ' (' . $subject . ')' : '' ),
			$body,
			$headers
		);
	}

	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) );
	exit;
}
