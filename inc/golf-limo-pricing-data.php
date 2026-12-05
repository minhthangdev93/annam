<?php
/**
 * Bảng giá Golf Limousine 11 chỗ đi sân golf (từ Excel niêm yết).
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * 35 sân golf + giá day1 / day2 / day3 (VNĐ/xe).
 *
 * @return array<int,array{id:int,region:string,name:string,km:int,day1:int,day2:int,day3:int,note:string}>
 */
function annam_golf_limo_get_courses() {
	$courses = array(
		array( 'id' => 1, 'region' => 'Hà Nội', 'name' => 'Long Biên Golf', 'km' => 10, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 2, 'region' => 'Hà Nội', 'name' => 'Vân Trì Golf', 'km' => 20, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 3, 'region' => 'Hà Nội', 'name' => 'Sky Lake Golf', 'km' => 45, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 4, 'region' => 'Hà Nội', 'name' => 'Hanoi Golf Club', 'km' => 40, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 5, 'region' => 'Hà Nội', 'name' => 'BRG Legend Hill', 'km' => 40, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 6, 'region' => 'Hà Nội', 'name' => 'BRG Kings Island', 'km' => 45, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 7, 'region' => 'Hà Nội', 'name' => 'Asean Resort Golf', 'km' => 45, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 8, 'region' => 'Phú Thọ', 'name' => 'Phoenix Golf', 'km' => 45, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 9, 'region' => 'Phú Thọ', 'name' => 'Flamingo Đại Lải', 'km' => 50, 'day1' => 2500000, 'day2' => 4000000, 'day3' => 5600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 10, 'region' => 'Phú Thọ', 'name' => 'Hilltop Valley', 'km' => 60, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 11, 'region' => 'Phú Thọ', 'name' => 'Heron Lake', 'km' => 60, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 12, 'region' => 'Phú Thọ', 'name' => 'Thanh Lanh Valley', 'km' => 60, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 13, 'region' => 'Phú Thọ', 'name' => 'Tam Đảo Golf', 'km' => 75, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 14, 'region' => 'Thái Nguyên', 'name' => 'Glory Golf', 'km' => 55, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 15, 'region' => 'Bắc Ninh', 'name' => 'Stone Highland', 'km' => 50, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 16, 'region' => 'Bắc Ninh', 'name' => 'Amber Hills', 'km' => 60, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 17, 'region' => 'Bắc Ninh', 'name' => 'Corn Hill', 'km' => 80, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 18, 'region' => 'Ninh Bình', 'name' => 'Legend Valley', 'km' => 60, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 19, 'region' => 'Ninh Bình', 'name' => 'Stone Valley', 'km' => 65, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6600000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 20, 'region' => 'Ninh Bình', 'name' => 'Tràng An Golf', 'km' => 100, 'day1' => 3600000, 'day2' => 6000000, 'day3' => 8400000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 21, 'region' => 'Ninh Bình', 'name' => 'Royal Golf Yên Thắng', 'km' => 110, 'day1' => 3600000, 'day2' => 6000000, 'day3' => 8400000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 22, 'region' => 'Hải Phòng', 'name' => 'Chí Linh Star', 'km' => 75, 'day1' => 3000000, 'day2' => 4800000, 'day3' => 6800000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 23, 'region' => 'Hải Phòng', 'name' => 'Sono Belle', 'km' => 110, 'day1' => 4000000, 'day2' => 6400000, 'day3' => 9000000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 24, 'region' => 'Hải Phòng', 'name' => 'Vinpearl Golf Vũ Yên', 'km' => 110, 'day1' => 4000000, 'day2' => 6400000, 'day3' => 9000000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 25, 'region' => 'Hải Phòng', 'name' => 'BRG Ruby Tree', 'km' => 125, 'day1' => 4000000, 'day2' => 6400000, 'day3' => 9000000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 26, 'region' => 'Hải Phòng', 'name' => 'Dragon Golf Links', 'km' => 125, 'day1' => 4000000, 'day2' => 6400000, 'day3' => 9000000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 27, 'region' => 'Quảng Ninh', 'name' => 'Silk Path Đông Triều', 'km' => 90, 'day1' => 3600000, 'day2' => 5800000, 'day3' => 8100000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 28, 'region' => 'Quảng Ninh', 'name' => 'FLC Hạ Long', 'km' => 160, 'day1' => 4200000, 'day2' => 6600000, 'day3' => 9000000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 29, 'region' => 'Quảng Ninh', 'name' => 'Tuần Châu Golf', 'km' => 170, 'day1' => 4200000, 'day2' => 6600000, 'day3' => 9200000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 30, 'region' => 'Quảng Ninh', 'name' => 'Móng Cái International', 'km' => 320, 'day1' => 6000000, 'day2' => 8800000, 'day3' => 12300000, 'note' => 'Khuyến cáo 2 ngày trở lên' ),
		array( 'id' => 31, 'region' => 'Thanh Hóa', 'name' => 'FLC Sầm Sơn', 'km' => 175, 'day1' => 4000000, 'day2' => 6400000, 'day3' => 9000000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 32, 'region' => 'Nghệ An', 'name' => 'Mường Thanh Diễn Lâm', 'km' => 260, 'day1' => 4500000, 'day2' => 7200000, 'day3' => 10000000, 'note' => 'Khuyến cáo 2 ngày trở lên' ),
		array( 'id' => 33, 'region' => 'Nghệ An', 'name' => 'Cửa Lò Golf Resort', 'km' => 300, 'day1' => 5000000, 'day2' => 8000000, 'day3' => 11200000, 'note' => 'Khuyến cáo 2 ngày trở lên' ),
		array( 'id' => 34, 'region' => 'Tây Bắc', 'name' => 'Yên Bái Star Golf', 'km' => 170, 'day1' => 4200000, 'day2' => 6600000, 'day3' => 9200000, 'note' => 'Khuyến cáo trong ngày' ),
		array( 'id' => 35, 'region' => 'Tây Bắc', 'name' => 'Sapa Grand Golf', 'km' => 320, 'day1' => 5500000, 'day2' => 8800000, 'day3' => 12300000, 'note' => 'Khuyến cáo 2 ngày trở lên' ),
	);

	return apply_filters( 'annam_golf_limo_courses', $courses );
}

/**
 * Quy định phục vụ & phụ phí.
 *
 * @return array{early_fee:int,holiday_rate:float,overtime_hour:int,over_km:int,local_km:int,rows:array<int,array{item:string,value:string,note:string}>,notes:array<string,string>}
 */
function annam_golf_limo_get_service_rules() {
	$rules = array(
		'early_fee'     => 200000,
		'holiday_rate'  => 1.3,
		'overtime_hour' => 150000,
		'over_km'       => 15000,
		'local_km'      => 50,
		'rows'          => array(
			array(
				'item'  => 'Giờ phục vụ/ngày',
				'value' => '10 giờ',
				'note'  => 'Tính cả di chuyển khứ hồi và chờ khách; đảm bảo an toàn lái xe.',
			),
			array(
				'item'  => 'Vượt giờ',
				'value' => '150.000đ/giờ',
				'note'  => 'Chỉ áp dụng khi điều hành xác nhận trước.',
			),
			array(
				'item'  => 'Vượt lộ trình',
				'value' => '15.000đ/km',
				'note'  => 'Ngoài lộ trình đã thỏa thuận theo thực tế.',
			),
			array(
				'item'  => 'Đón trước 05:00',
				'value' => '200.000đ/chuyến',
				'note'  => 'Phụ phí đón sớm theo chuyến.',
			),
			array(
				'item'  => 'Km nội vùng/ngày',
				'value' => '50 km',
				'note'  => 'Tour dài ngày; ngoài hành trình chính đi/về Hà Nội.',
			),
			array(
				'item'  => 'Cuối tuần & VAT',
				'value' => 'Không phụ thu • Đã gồm VAT',
				'note'  => 'Dịp Lễ, Tết phụ thu +30% so với bảng giá quy định.',
			),
		),
		'notes'         => array(
			'luggage' => 'Vui lòng xác nhận trước số khách, số bộ gậy và vali; không mặc định chở đủ 10 khách kèm 10 bộ gậy.',
			'long'    => 'Từ 200 km ưu tiên lịch 2 ngày trở lên. Tuyến 150–175 km kiểm tra khả năng hoàn thành trong 10 giờ/ngày.',
			'include' => 'Xe, lái xe, nhiên liệu, cầu đường, nước uống, khăn lạnh.',
		),
	);

	return apply_filters( 'annam_golf_limo_service_rules', $rules );
}

/**
 * Danh sách khu vực (giữ thứ tự xuất hiện trong bảng giá).
 *
 * @return string[]
 */
function annam_golf_limo_get_regions() {
	$regions = array();
	foreach ( annam_golf_limo_get_courses() as $course ) {
		$region = (string) ( $course['region'] ?? '' );
		if ( '' !== $region && ! in_array( $region, $regions, true ) ) {
			$regions[] = $region;
		}
	}
	return $regions;
}
