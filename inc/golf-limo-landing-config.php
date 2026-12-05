<?php
/**
 * Config copy / CTA landing golf limo.
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * CTA từ contact site-wide.
 *
 * @return array<string,string>
 */
function annam_golf_limo_landing_get_cta() {
	$d             = function_exists( 'annam_contact_get_details' ) ? annam_contact_get_details() : array();
	$mobile        = isset( $d['mobile_display'] ) ? (string) $d['mobile_display'] : '0942471111';
	$mobile_digits = preg_replace( '/\D+/', '', $mobile );
	$mobile_pretty = preg_replace( '/^(\d{3})(\d{3})(\d{4})$/', '$1.$2.$3', $mobile_digits );
	if ( ! is_string( $mobile_pretty ) || '' === $mobile_pretty ) {
		$mobile_pretty = $mobile;
	}

	return apply_filters(
		'annam_golf_limo_landing_cta',
		array(
			'brand'            => isset( $d['brand'] ) ? (string) $d['brand'] : 'An Nam Discovery',
			'hotline_display'  => isset( $d['hotline_display'] ) ? (string) $d['hotline_display'] : '1900 8164',
			'hotline_tel'      => isset( $d['hotline_tel'] ) ? (string) $d['hotline_tel'] : 'tel:19008164',
			'hotline2_display' => $mobile_pretty,
			'hotline2_tel'     => 'tel:' . $mobile_digits,
			'zalo_url'         => isset( $d['zalo_url'] ) ? (string) $d['zalo_url'] : 'http://zalo.me/2127942034358673568',
		)
	);
}

/**
 * Config landing đầy đủ.
 *
 * @param int $page_id Page ID.
 * @return array<string,mixed>
 */
function annam_golf_limo_get_landing_config( $page_id = 0 ) {
	$page_id = $page_id ? (int) $page_id : (int) get_queried_object_id();
	$cta     = annam_golf_limo_landing_get_cta();
	$rules   = annam_golf_limo_get_service_rules();

	$hero_url      = $page_id && function_exists( 'annam_golf_limo_get_landing_image_url' )
		? annam_golf_limo_get_landing_image_url( $page_id, 'hero', 'large' )
		: '';
	$amenities_url = $page_id && function_exists( 'annam_golf_limo_get_landing_image_url' )
		? annam_golf_limo_get_landing_image_url( $page_id, 'amenities', 'large' )
		: '';
	$cta_url       = $page_id && function_exists( 'annam_golf_limo_get_landing_image_url' )
		? annam_golf_limo_get_landing_image_url( $page_id, 'cta', 'large' )
		: '';

	if ( ! $hero_url && $page_id ) {
		$thumb = get_the_post_thumbnail_url( $page_id, 'large' );
		if ( is_string( $thumb ) && '' !== $thumb ) {
			$hero_url = $thumb;
		}
	}

	$config = array(
		'page_id'    => $page_id,
		'slug'       => 'thue-xe-limousine-11-cho-di-san-golf',
		'cta'        => $cta,
		'courses'    => annam_golf_limo_get_courses(),
		'regions'    => annam_golf_limo_get_regions(),
		'rules'      => $rules,
		'images'     => array(
			'hero'      => $hero_url,
			'amenities' => $amenities_url,
			'cta'       => $cta_url,
		),
		'hero'       => array(
			'badge' => __( 'Đã gồm VAT • Không phụ thu cuối tuần • 10 giờ/ngày', 'generatepress_child' ),
			'title' => __( 'Thuê Golf Limousine 11 chỗ đi 35 sân miền Bắc', 'generatepress_child' ),
			'lead'  => __( '10 ghế thương gia, đón trả từ Hà Nội. Giá trọn gói xe, lái xe, nhiên liệu, cầu đường, nước uống và khăn lạnh.', 'generatepress_child' ),
			'stats' => array(
				array(
					'value' => '35 sân',
					'label' => __( 'Miền Bắc', 'generatepress_child' ),
				),
				array(
					'value' => '10 ghế',
					'label' => __( 'Khoang VIP', 'generatepress_child' ),
				),
				array(
					'value' => '2,5 tr',
					'label' => __( 'Giá từ / ngày', 'generatepress_child' ),
				),
			),
			'trust' => __( 'Hotline chính thức 1900 8164 · 094.247.1111 — điều hành xác nhận lịch & khoang gậy trước khi xuất phát.', 'generatepress_child' ),
		),
		'seo'        => array(
			'title'       => __( 'Thuê xe Golf Limousine 11 chỗ đi sân golf | An Nam Discovery', 'generatepress_child' ),
			'description' => __( 'Bảng giá niêm yết 35 sân golf miền Bắc bằng Golf Limousine 11 chỗ. Tính giá nhanh, đã gồm VAT, đặt xe qua hotline hoặc form giữ chỗ.', 'generatepress_child' ),
		),
		'calculator' => array(
			'title' => __( 'Tra cứu & tính giá nhanh', 'generatepress_child' ),
			'lead'  => __( 'Chọn sân golf và lịch trình để xem giá niêm yết', 'generatepress_child' ),
		),
		'pricing'    => array(
			'title' => __( 'Bảng giá niêm yết 35 sân golf', 'generatepress_child' ),
			'lead'  => __( 'Đơn vị: VNĐ/xe Golf Limousine 11 chỗ (10 ghế) • Phục vụ 10 giờ/ngày, miễn phí 50km nội vùng tại điểm.', 'generatepress_child' ),
		),
		'amenities'  => array(
			'title' => __( 'Khoang thương gia chuẩn Golf Limousine 11 chỗ (10 ghế)', 'generatepress_child' ),
			'lead'  => __( 'Thiết kế tối ưu cho nhóm golfer di chuyển đường dài với ghế da ngả êm ái và khoang chứa bộ gậy riêng biệt.', 'generatepress_child' ),
			'items' => array(
				array(
					'icon'  => 'seat',
					'title' => __( '10 ghế thương gia', 'generatepress_child' ),
					'text'  => __( 'Ghế bọc da rộng rãi, ngả lưng thoải mái sau 18 hố.', 'generatepress_child' ),
				),
				array(
					'icon'  => 'luggage',
					'title' => __( 'Xác nhận gậy & vali', 'generatepress_child' ),
					'text'  => __( 'Điều hành sắp xếp khoang theo số khách và bộ gậy thực tế.', 'generatepress_child' ),
				),
				array(
					'icon'  => 'drink',
					'title' => __( 'Trọn gói tiện ích', 'generatepress_child' ),
					'text'  => __( 'Đã gồm nước uống, khăn lạnh, cầu đường và nhiên liệu.', 'generatepress_child' ),
				),
				array(
					'icon'  => 'clock',
					'title' => __( '10 giờ phục vụ/ngày', 'generatepress_child' ),
					'text'  => __( 'Tính cả khứ hồi và thời gian chờ khách tại sân.', 'generatepress_child' ),
				),
			),
		),
		'form'       => array(
			'success_message' => __( 'Đã ghi nhận yêu cầu giữ xe. Điều hành sẽ liên hệ xác nhận trong ít phút.', 'generatepress_child' ),
		),
	);

	return apply_filters( 'annam_golf_limo_landing_config', $config, $page_id );
}
