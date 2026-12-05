<?php
/**
 * Landing thuê xe Golf Limousine 11 chỗ đi sân golf.
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

require_once get_stylesheet_directory() . '/inc/golf-limo-pricing-data.php';
require_once get_stylesheet_directory() . '/inc/golf-limo-landing-config.php';
require_once get_stylesheet_directory() . '/inc/golf-limo-landing-booking.php';
require_once get_stylesheet_directory() . '/inc/golf-limo-landing-images-admin.php';

const ANNAM_GOLF_LIMO_TEMPLATE    = 'page-template-thue-xe-golf-limo.php';
const ANNAM_GOLF_LIMO_SLUG        = 'thue-xe-limousine-11-cho-di-san-golf';
/** Bump khi SEO title/description trong config đổi (ghi đè Rank Math meta). */
const ANNAM_GOLF_LIMO_SEO_VERSION = 1;

/**
 * @return bool
 */
function annam_golf_limo_is_landing_template() {
	if ( ! is_singular( 'page' ) ) {
		return false;
	}
	return ANNAM_GOLF_LIMO_TEMPLATE === get_page_template_slug( get_queried_object_id() );
}

/**
 * SVG icons nhẹ (stroke).
 *
 * @param string $name Icon key.
 * @return string
 */
function annam_golf_limo_icon( $name ) {
	$icons = array(
		'verified' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
		'calc'     => '<rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="16" y2="18"/>',
		'search'   => '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
		'call'     => '<path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>',
		'close'    => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'check'    => '<path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
		'seat'     => '<path d="M5 11V6a2 2 0 012-2h3"/><path d="M19 11V6a2 2 0 00-2-2h-3"/><path d="M5 11h14v4a2 2 0 01-2 2H7a2 2 0 01-2-2v-4z"/><path d="M7 17v3"/><path d="M17 17v3"/>',
		'luggage'  => '<path d="M6 20h12"/><path d="M8 20V8a2 2 0 012-2h4a2 2 0 012 2v12"/><path d="M10 6V4a2 2 0 014 0v2"/><path d="M8 12h8"/>',
		'drink'    => '<path d="M8 2h8l1 6H7L8 2z"/><path d="M7 8h10v2a5 5 0 01-5 5h0a5 5 0 01-5-5V8z"/><line x1="12" y1="15" x2="12" y2="22"/><line x1="9" y1="22" x2="15" y2="22"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>',
		'zalo'     => '<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>',
	);

	$name = sanitize_key( (string) $name );
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="annam-golf-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		$icons[ $name ]
	);
}

/**
 * @param string $layout Layout.
 * @return string
 */
function annam_golf_limo_sidebar_layout( $layout ) {
	return annam_golf_limo_is_landing_template() ? 'no-sidebar' : $layout;
}
add_filter( 'generate_sidebar_layout', 'annam_golf_limo_sidebar_layout', 20 );

/**
 * @param bool $show Show header.
 * @return bool
 */
function annam_golf_limo_hide_entry_header( $show ) {
	return annam_golf_limo_is_landing_template() ? false : $show;
}
add_filter( 'generate_show_entry_header', 'annam_golf_limo_hide_entry_header', 12 );

/**
 * @param string[] $classes Body classes.
 * @return string[]
 */
function annam_golf_limo_body_class( $classes ) {
	if ( annam_golf_limo_is_landing_template() ) {
		$classes[] = 'annam-golf-limo-landing-page';
	}
	return $classes;
}
add_filter( 'body_class', 'annam_golf_limo_body_class' );

/**
 * Enqueue assets.
 */
function annam_golf_limo_enqueue_assets() {
	if ( ! annam_golf_limo_is_landing_template() ) {
		return;
	}

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$css = $dir . '/assets/css/golf-limo-landing.css';
	$js  = $dir . '/assets/js/golf-limo-landing.js';

	if ( file_exists( $css ) ) {
		wp_enqueue_style(
			'annam-golf-limo-landing',
			$uri . '/assets/css/golf-limo-landing.css',
			array( 'annam-design-tokens' ),
			(string) filemtime( $css )
		);
	}

	if ( file_exists( $js ) ) {
		wp_enqueue_script(
			'annam-golf-limo-landing',
			$uri . '/assets/js/golf-limo-landing.js',
			array(),
			(string) filemtime( $js ),
			true
		);

		$config = annam_golf_limo_get_landing_config();
		$rules  = $config['rules'] ?? annam_golf_limo_get_service_rules();

		wp_localize_script(
			'annam-golf-limo-landing',
			'annamGolfLimo',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'action'          => 'annam_golf_limo_booking',
				'nonce'           => wp_create_nonce( 'annam_golf_limo_booking' ),
				'pageUrl'         => get_permalink() ? get_permalink() : home_url( '/' ),
				'courses'         => $config['courses'] ?? array(),
				'earlyFee'        => (int) ( $rules['early_fee'] ?? 200000 ),
				'holidayMul'      => (float) ( $rules['holiday_rate'] ?? 1.3 ),
				'mobileCardLimit' => 8,
				'i18n'            => array(
					'sending'             => __( 'Đang gửi...', 'generatepress_child' ),
					'submitError'         => __( 'Không gửi được. Vui lòng thử lại hoặc gọi hotline.', 'generatepress_child' ),
					'allRegions'          => __( 'Tất cả', 'generatepress_child' ),
					'defaultMobileRegion' => __( 'Hà Nội', 'generatepress_child' ),
					'tableCount'          => __( 'Đang hiển thị %1$d / %2$d sân golf', 'generatepress_child' ),
					'empty'               => __( 'Không tìm thấy sân golf phù hợp. Vui lòng thử từ khóa khác.', 'generatepress_child' ),
					'day1'                => __( 'Trong ngày', 'generatepress_child' ),
					'day2'                => __( '2 ngày 1 đêm', 'generatepress_child' ),
					'day3'                => __( '3 ngày 2 đêm', 'generatepress_child' ),
					'book'                => __( 'Đặt xe', 'generatepress_child' ),
					'more'                => __( 'Xem thêm sân', 'generatepress_child' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'annam_golf_limo_enqueue_assets', 30 );

/**
 * @return array{title:string,description:string}
 */
function annam_golf_limo_landing_get_seo_defaults() {
	$config = function_exists( 'annam_golf_limo_get_landing_config' )
		? annam_golf_limo_get_landing_config( 0 )
		: array();
	$seo    = isset( $config['seo'] ) && is_array( $config['seo'] ) ? $config['seo'] : array();

	return array(
		'title'       => isset( $seo['title'] ) ? (string) $seo['title'] : 'Thuê xe Golf Limousine 11 chỗ đi sân golf | An Nam Discovery',
		'description' => isset( $seo['description'] ) ? (string) $seo['description'] : 'Bảng giá niêm yết 35 sân golf miền Bắc bằng Golf Limousine 11 chỗ. Tính giá nhanh, đã gồm VAT, đặt xe qua hotline hoặc form giữ chỗ.',
	);
}

/**
 * @return int
 */
function annam_golf_limo_landing_resolve_page_id() {
	$page = get_page_by_path( ANNAM_GOLF_LIMO_SLUG );
	if ( $page instanceof WP_Post ) {
		return (int) $page->ID;
	}

	$ids = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => array( 'publish', 'draft', 'private' ),
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'meta_key'               => '_wp_page_template',
			'meta_value'             => ANNAM_GOLF_LIMO_TEMPLATE,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return ! empty( $ids[0] ) ? (int) $ids[0] : 0;
}

/**
 * @param int  $page_id Page ID.
 * @param bool $force   Overwrite existing Rank Math meta.
 */
function annam_golf_limo_landing_seed_rank_math_meta( $page_id, $force = false ) {
	$page_id = (int) $page_id;
	if ( $page_id <= 0 ) {
		return;
	}
	$seo = annam_golf_limo_landing_get_seo_defaults();
	if ( $force || '' === trim( (string) get_post_meta( $page_id, 'rank_math_title', true ) ) ) {
		update_post_meta( $page_id, 'rank_math_title', $seo['title'] );
	}
	if ( $force || '' === trim( (string) get_post_meta( $page_id, 'rank_math_description', true ) ) ) {
		update_post_meta( $page_id, 'rank_math_description', $seo['description'] );
	}
}

/**
 * Sync Rank Math + WP page title khi SEO version bump.
 */
function annam_golf_limo_landing_maybe_sync_seo() {
	$stored = (int) get_option( 'annam_golf_limo_landing_seo_version', 0 );
	if ( $stored >= ANNAM_GOLF_LIMO_SEO_VERSION ) {
		return;
	}
	$page_id = annam_golf_limo_landing_resolve_page_id();
	if ( $page_id <= 0 ) {
		return;
	}
	annam_golf_limo_landing_seed_rank_math_meta( $page_id, true );
	wp_update_post(
		array(
			'ID'         => $page_id,
			'post_title' => 'Thuê xe Golf Limousine 11 chỗ đi sân golf',
		)
	);
	update_option( 'annam_golf_limo_landing_seo_version', ANNAM_GOLF_LIMO_SEO_VERSION, false );
	update_option( 'annam_golf_limo_landing_seo_seeded', 1, false );
}
add_action( 'init', 'annam_golf_limo_landing_maybe_sync_seo', 31 );

/**
 * @param string $title Title.
 * @return string
 */
function annam_golf_limo_landing_rank_math_title( $title ) {
	if ( ! annam_golf_limo_is_landing_template() ) {
		return $title;
	}
	return annam_golf_limo_landing_get_seo_defaults()['title'];
}
add_filter( 'rank_math/frontend/title', 'annam_golf_limo_landing_rank_math_title', 99 );

/**
 * @param string $desc Description.
 * @return string
 */
function annam_golf_limo_landing_rank_math_description( $desc ) {
	if ( ! annam_golf_limo_is_landing_template() ) {
		return $desc;
	}
	return annam_golf_limo_landing_get_seo_defaults()['description'];
}
add_filter( 'rank_math/frontend/description', 'annam_golf_limo_landing_rank_math_description', 99 );

/**
 * @param string $title Title.
 * @return string
 */
function annam_golf_limo_landing_document_title( $title ) {
	if ( ! annam_golf_limo_is_landing_template() ) {
		return $title;
	}
	return annam_golf_limo_landing_get_seo_defaults()['title'];
}
add_filter( 'pre_get_document_title', 'annam_golf_limo_landing_document_title', 99 );

/**
 * Tạo page nếu chưa có.
 */
function annam_golf_limo_maybe_create_page() {
	if ( get_option( 'annam_golf_limo_page_created_v1' ) ) {
		return;
	}

	$existing = get_page_by_path( ANNAM_GOLF_LIMO_SLUG );

	if ( $existing instanceof WP_Post ) {
		update_post_meta( $existing->ID, '_wp_page_template', ANNAM_GOLF_LIMO_TEMPLATE );
		annam_golf_limo_landing_seed_rank_math_meta( (int) $existing->ID, true );
	} else {
		$page_id = wp_insert_post(
			array(
				'post_title'   => 'Thuê xe Golf Limousine 11 chỗ đi sân golf',
				'post_name'    => ANNAM_GOLF_LIMO_SLUG,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			),
			true
		);
		if ( ! is_wp_error( $page_id ) && $page_id ) {
			update_post_meta( (int) $page_id, '_wp_page_template', ANNAM_GOLF_LIMO_TEMPLATE );
			annam_golf_limo_landing_seed_rank_math_meta( (int) $page_id, true );
		}
	}

	update_option( 'annam_golf_limo_page_created_v1', 1, false );
	update_option( 'annam_golf_limo_landing_seo_seeded', 1, false );
	update_option( 'annam_golf_limo_landing_seo_version', ANNAM_GOLF_LIMO_SEO_VERSION, false );
}
add_action( 'init', 'annam_golf_limo_maybe_create_page', 30 );
