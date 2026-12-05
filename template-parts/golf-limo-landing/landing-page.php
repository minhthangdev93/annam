<?php
/**
 * Landing Golf Limousine — markup chính.
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

$config     = function_exists( 'annam_golf_limo_get_landing_config' ) ? annam_golf_limo_get_landing_config() : array();
$cta        = $config['cta'] ?? array();
$hero       = $config['hero'] ?? array();
$calc       = $config['calculator'] ?? array();
$pricing    = $config['pricing'] ?? array();
$amenities  = $config['amenities'] ?? array();
$rules      = $config['rules'] ?? array();
$images     = $config['images'] ?? array();
$hero_img   = (string) ( $images['hero'] ?? '' );
$amen_img   = (string) ( $images['amenities'] ?? '' );
$cta_img    = (string) ( $images['cta'] ?? '' );
$phone2     = (string) ( $cta['hotline2_display'] ?? '094.247.1111' );
$phone2_tel = (string) ( $cta['hotline2_tel'] ?? 'tel:0942471111' );
$hotline    = (string) ( $cta['hotline_display'] ?? '1900 8164' );
$hotline_tel = (string) ( $cta['hotline_tel'] ?? 'tel:19008164' );
$zalo       = (string) ( $cta['zalo_url'] ?? '#' );
$icon       = static function ( $name ) {
	return function_exists( 'annam_golf_limo_icon' ) ? annam_golf_limo_icon( $name ) : '';
};
?>
<div class="annam-golf" id="top">

	<section class="annam-golf-hero" id="tinh-gia">
		<div class="annam-golf-wrap">
			<div class="annam-golf-hero__grid">
				<div class="annam-golf-hero__copy">
					<div class="annam-golf-badges">
						<span class="annam-golf-badge annam-golf-badge--teal">
							<?php echo $icon( 'verified' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $hero['badge'] ?? '' ); ?></span>
						</span>
					</div>

					<h1 class="annam-golf-hero__title"><?php echo esc_html( $hero['title'] ?? '' ); ?></h1>
					<p class="annam-golf-hero__lead"><?php echo esc_html( $hero['lead'] ?? '' ); ?></p>

					<figure class="annam-golf-hero__media">
						<?php if ( $hero_img ) : ?>
							<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php esc_attr_e( 'Xe Golf Limousine 11 chỗ An Nam Discovery', 'generatepress_child' ); ?>" width="960" height="540" loading="eager" decoding="async" />
						<?php else : ?>
							<div class="annam-golf-hero__placeholder" role="img" aria-label="<?php esc_attr_e( 'Ảnh xe Golf Limousine', 'generatepress_child' ); ?>">
								<span><?php esc_html_e( 'Ảnh xe Golf Limousine sẽ được cập nhật sớm', 'generatepress_child' ); ?></span>
							</div>
						<?php endif; ?>
						<div class="annam-golf-stats">
							<?php foreach ( (array) ( $hero['stats'] ?? array() ) as $stat ) : ?>
								<div class="annam-golf-stats__item">
									<span class="annam-golf-stats__value"><?php echo esc_html( $stat['value'] ?? '' ); ?></span>
									<span class="annam-golf-stats__label"><?php echo esc_html( $stat['label'] ?? '' ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</figure>
				</div>

				<aside class="annam-golf-calc" aria-labelledby="annam-golf-calc-title">
					<header class="annam-golf-calc__head">
						<div>
							<h2 id="annam-golf-calc-title" class="annam-golf-calc__title"><?php echo esc_html( $calc['title'] ?? '' ); ?></h2>
							<p class="annam-golf-calc__lead"><?php echo esc_html( $calc['lead'] ?? '' ); ?></p>
						</div>
						<span class="annam-golf-calc__icon" aria-hidden="true"><?php echo $icon( 'calc' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</header>

					<div class="annam-golf-field">
						<label for="annam-golf-calc-course"><?php esc_html_e( 'Chọn sân golf (35 sân)', 'generatepress_child' ); ?></label>
						<select id="annam-golf-calc-course"></select>
					</div>

					<div class="annam-golf-field">
						<span class="annam-golf-field__label"><?php esc_html_e( 'Gói thời gian', 'generatepress_child' ); ?></span>
						<div class="annam-golf-pkg" role="group" aria-label="<?php esc_attr_e( 'Chọn gói thời gian', 'generatepress_child' ); ?>">
							<button type="button" class="annam-golf-pkg__btn is-active" data-pkg="day1"><?php esc_html_e( 'Trong ngày', 'generatepress_child' ); ?></button>
							<button type="button" class="annam-golf-pkg__btn" data-pkg="day2"><?php esc_html_e( '2N1Đ', 'generatepress_child' ); ?></button>
							<button type="button" class="annam-golf-pkg__btn" data-pkg="day3"><?php esc_html_e( '3N2Đ', 'generatepress_child' ); ?></button>
						</div>
					</div>

					<div class="annam-golf-checks">
						<label class="annam-golf-check">
							<span class="annam-golf-check__left">
								<input id="annam-golf-calc-early" type="checkbox" />
								<span><?php esc_html_e( 'Đón sớm trước 05:00', 'generatepress_child' ); ?></span>
							</span>
							<span class="annam-golf-check__fee">+200.000đ</span>
						</label>
						<label class="annam-golf-check">
							<span class="annam-golf-check__left">
								<input id="annam-golf-calc-holiday" type="checkbox" />
								<span><?php esc_html_e( 'Dịp Lễ, Tết (+30%)', 'generatepress_child' ); ?></span>
							</span>
							<span class="annam-golf-check__fee">+30%</span>
						</label>
					</div>

					<div class="annam-golf-result">
						<div class="annam-golf-result__row">
							<span id="annam-golf-calc-meta" class="annam-golf-result__meta">—</span>
							<span id="annam-golf-calc-note" class="annam-golf-note">—</span>
						</div>
						<div class="annam-golf-result__total">
							<span><?php esc_html_e( 'Tổng giá niêm yết', 'generatepress_child' ); ?></span>
							<strong id="annam-golf-calc-total">—</strong>
						</div>
						<p class="annam-golf-result__hint"><?php esc_html_e( 'Đã gồm VAT, lái xe, xăng xe, cầu đường, nước uống & khăn lạnh.', 'generatepress_child' ); ?></p>
					</div>

					<div class="annam-golf-calc__actions">
						<button type="button" class="annam-golf-btn annam-golf-btn--primary" data-annam-golf-open-calc>
							<?php esc_html_e( 'Đặt tuyến này', 'generatepress_child' ); ?>
						</button>
						<a class="annam-golf-btn annam-golf-btn--ghost" href="<?php echo esc_url( $phone2_tel ); ?>">
							<?php echo $icon( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $phone2 ); ?></span>
						</a>
					</div>
					<?php if ( ! empty( $hero['trust'] ) ) : ?>
						<p class="annam-golf-calc__trust"><?php echo esc_html( $hero['trust'] ); ?></p>
					<?php endif; ?>
				</aside>
			</div>
		</div>
	</section>

	<section class="annam-golf-pricing" id="bang-gia">
		<div class="annam-golf-wrap">
			<div class="annam-golf-pricing__head">
				<div>
					<h2 class="annam-golf-section-title"><?php echo esc_html( $pricing['title'] ?? '' ); ?></h2>
					<p class="annam-golf-section-lead"><?php echo esc_html( $pricing['lead'] ?? '' ); ?></p>
				</div>
				<div class="annam-golf-search">
					<span class="annam-golf-search__icon" aria-hidden="true"><?php echo $icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<input id="annam-golf-search" type="search" placeholder="<?php esc_attr_e( 'Tìm tên sân golf hoặc tỉnh...', 'generatepress_child' ); ?>" />
				</div>
			</div>

			<div class="annam-golf-list-pkg" role="group" aria-label="<?php esc_attr_e( 'Gói hiển thị trên danh sách mobile', 'generatepress_child' ); ?>">
				<button type="button" class="annam-golf-list-pkg__btn is-active" data-list-pkg="day1"><?php esc_html_e( 'Trong ngày', 'generatepress_child' ); ?></button>
				<button type="button" class="annam-golf-list-pkg__btn" data-list-pkg="day2"><?php esc_html_e( '2N1Đ', 'generatepress_child' ); ?></button>
				<button type="button" class="annam-golf-list-pkg__btn" data-list-pkg="day3"><?php esc_html_e( '3N2Đ', 'generatepress_child' ); ?></button>
			</div>

			<div id="annam-golf-region-chips" class="annam-golf-chips" role="group" aria-label="<?php esc_attr_e( 'Lọc theo khu vực', 'generatepress_child' ); ?>"></div>

			<div class="annam-golf-table-wrap" aria-hidden="false">
				<table class="annam-golf-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'STT', 'generatepress_child' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Khu vực', 'generatepress_child' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Sân golf', 'generatepress_child' ); ?></th>
							<th scope="col" class="is-num"><?php esc_html_e( 'Km (1 chiều)', 'generatepress_child' ); ?></th>
							<th scope="col" class="is-num"><?php esc_html_e( 'Trong ngày / lượt', 'generatepress_child' ); ?></th>
							<th scope="col" class="is-num"><?php esc_html_e( '2 ngày 1 đêm', 'generatepress_child' ); ?></th>
							<th scope="col" class="is-num"><?php esc_html_e( '3 ngày 2 đêm', 'generatepress_child' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Khuyến cáo', 'generatepress_child' ); ?></th>
							<th scope="col" class="is-num"><?php esc_html_e( 'Đặt xe', 'generatepress_child' ); ?></th>
						</tr>
					</thead>
					<tbody id="annam-golf-pricing-tbody"></tbody>
				</table>
			</div>

			<div id="annam-golf-course-cards" class="annam-golf-cards"></div>
			<p class="annam-golf-more-wrap">
				<button type="button" id="annam-golf-more" class="annam-golf-btn annam-golf-btn--ghost annam-golf-more" hidden>
					<?php esc_html_e( 'Xem thêm sân', 'generatepress_child' ); ?>
				</button>
			</p>

			<div class="annam-golf-pricing__foot">
				<span id="annam-golf-table-count"></span>
				<span class="annam-golf-pricing__note"><?php esc_html_e( 'Tuyến 2 ngày 1 đêm & 3 ngày 2 đêm đã bao gồm 50km nội vùng/ngày', 'generatepress_child' ); ?></span>
			</div>
		</div>
	</section>

	<section class="annam-golf-amenities" id="tien-ich">
		<div class="annam-golf-wrap annam-golf-amenities__grid">
			<figure class="annam-golf-amenities__media">
				<?php if ( $amen_img ) : ?>
					<img src="<?php echo esc_url( $amen_img ); ?>" alt="<?php esc_attr_e( 'Nội thất khoang thương gia Golf Limousine An Nam Discovery', 'generatepress_child' ); ?>" width="800" height="500" loading="lazy" decoding="async" />
				<?php else : ?>
					<div class="annam-golf-hero__placeholder">
						<span><?php esc_html_e( 'Ảnh khoang sẽ được cập nhật sớm', 'generatepress_child' ); ?></span>
					</div>
				<?php endif; ?>
			</figure>
			<div class="annam-golf-amenities__copy">
				<h2 class="annam-golf-section-title"><?php echo esc_html( $amenities['title'] ?? '' ); ?></h2>
				<p class="annam-golf-section-lead"><?php echo esc_html( $amenities['lead'] ?? '' ); ?></p>
				<div class="annam-golf-amen-grid">
					<?php foreach ( (array) ( $amenities['items'] ?? array() ) as $item ) : ?>
						<article class="annam-golf-amen">
							<span class="annam-golf-amen__icon" aria-hidden="true"><?php echo $icon( (string) ( $item['icon'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div>
								<h3 class="annam-golf-amen__title"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
								<p class="annam-golf-amen__text"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="annam-golf-rules" id="quy-dinh">
		<div class="annam-golf-wrap">
			<div class="annam-golf-rules__intro">
				<h2 class="annam-golf-section-title"><?php esc_html_e( 'Điều kiện phục vụ & phụ phí minh bạch', 'generatepress_child' ); ?></h2>
				<p class="annam-golf-section-lead"><?php esc_html_e( 'Áp dụng thống nhất cho toàn bộ 35 tuyến sân golf của An Nam Discovery.', 'generatepress_child' ); ?></p>
			</div>
			<div class="annam-golf-rules__grid">
				<div class="annam-golf-rules__table-wrap">
					<table class="annam-golf-rules-table">
						<thead>
							<tr>
								<th scope="col"><?php esc_html_e( 'Hạng mục', 'generatepress_child' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Mức áp dụng', 'generatepress_child' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Ghi chú', 'generatepress_child' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( (array) ( $rules['rows'] ?? array() ) as $row ) : ?>
								<tr>
									<td class="annam-golf-rules-table__item"><?php echo esc_html( $row['item'] ?? '' ); ?></td>
									<td class="annam-golf-rules-table__value"><?php echo esc_html( $row['value'] ?? '' ); ?></td>
									<td><?php echo esc_html( $row['note'] ?? '' ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<aside class="annam-golf-note-card">
					<h3><?php esc_html_e( 'Lưu ý hành lý & tuyến xa', 'generatepress_child' ); ?></h3>
					<p><strong><?php esc_html_e( 'Hành lý:', 'generatepress_child' ); ?></strong> <?php echo esc_html( $rules['notes']['luggage'] ?? '' ); ?></p>
					<p><strong><?php esc_html_e( 'Tuyến xa:', 'generatepress_child' ); ?></strong> <?php echo esc_html( $rules['notes']['long'] ?? '' ); ?></p>
					<a class="annam-golf-btn annam-golf-btn--primary annam-golf-btn--block" href="#tinh-gia" data-annam-golf-scroll-calc>
						<?php esc_html_e( 'Xác nhận lịch trình', 'generatepress_child' ); ?>
					</a>
				</aside>
			</div>
		</div>
	</section>

	<section class="annam-golf-final" id="lien-he"<?php echo $cta_img ? ' style="--annam-golf-cta-bg:url(' . esc_url( $cta_img ) . ')"' : ''; ?>>
		<div class="annam-golf-wrap annam-golf-final__inner">
			<h2 class="annam-golf-final__title"><?php esc_html_e( 'Giữ xe Golf Limousine cho lịch chơi golf của bạn', 'generatepress_child' ); ?></h2>
			<p class="annam-golf-final__lead"><?php esc_html_e( 'Điều hành An Nam Discovery xác nhận tuyến, số khách và bộ gậy trước khi xuất phát.', 'generatepress_child' ); ?></p>
			<div class="annam-golf-final__actions">
				<button type="button" class="annam-golf-btn annam-golf-btn--accent" data-annam-golf-open>
					<?php esc_html_e( 'Gửi yêu cầu giữ xe', 'generatepress_child' ); ?>
				</button>
				<a class="annam-golf-btn annam-golf-btn--light" href="<?php echo esc_url( $hotline_tel ); ?>">
					<?php echo $icon( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $hotline ); ?></span>
				</a>
				<a class="annam-golf-btn annam-golf-btn--light" href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo $icon( 'zalo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Nhắn Zalo', 'generatepress_child' ); ?></span>
				</a>
			</div>
		</div>
	</section>

	<div class="annam-golf-sticky" aria-label="<?php esc_attr_e( 'Liên hệ nhanh', 'generatepress_child' ); ?>">
		<a class="annam-golf-sticky__btn annam-golf-sticky__btn--call" href="<?php echo esc_url( $phone2_tel ); ?>">
			<?php echo $icon( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( $phone2 ); ?></span>
		</a>
		<a class="annam-golf-sticky__btn annam-golf-sticky__btn--zalo" href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo $icon( 'zalo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Zalo', 'generatepress_child' ); ?></span>
		</a>
		<button type="button" class="annam-golf-sticky__btn annam-golf-sticky__btn--book" data-annam-golf-open>
			<span><?php esc_html_e( 'Đặt xe', 'generatepress_child' ); ?></span>
		</button>
	</div>

	<div id="annam-golf-modal" class="annam-golf-modal" hidden role="dialog" aria-modal="true" aria-labelledby="annam-golf-modal-title">
		<div class="annam-golf-modal__backdrop" data-annam-golf-close tabindex="-1"></div>
		<div class="annam-golf-modal__panel">
			<div class="annam-golf-modal__head">
				<div>
					<h3 id="annam-golf-modal-title"><?php esc_html_e( 'Đặt xe Golf Limousine', 'generatepress_child' ); ?></h3>
					<p><?php esc_html_e( 'Điều hành An Nam Discovery sẽ liên hệ xác nhận trong 15 phút.', 'generatepress_child' ); ?></p>
				</div>
				<button type="button" class="annam-golf-modal__close" data-annam-golf-close aria-label="<?php esc_attr_e( 'Đóng', 'generatepress_child' ); ?>">
					<?php echo $icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>

			<form id="annam-golf-booking-form" class="annam-golf-form" novalidate>
				<input type="hidden" name="annam_golf_nonce" value="" />
				<input type="hidden" name="annam_golf_ts" value="" />
				<input type="hidden" name="annam_golf_website" value="" tabindex="-1" autocomplete="off" class="annam-golf-hp" />
				<input type="hidden" name="annam_golf_summary" id="annam-golf-summary" value="" />
				<input type="hidden" name="annam_golf_course" id="annam-golf-course-field" value="" />
				<input type="hidden" name="annam_golf_pkg" id="annam-golf-pkg-field" value="" />
				<input type="hidden" name="annam_golf_price" id="annam-golf-price-field" value="" />
				<input type="hidden" name="annam_golf_page_url" value="<?php echo esc_url( get_permalink() ? get_permalink() : '' ); ?>" />

				<div class="annam-golf-form__summary">
					<span class="annam-golf-form__summary-label"><?php esc_html_e( 'Tuyến đã chọn', 'generatepress_child' ); ?></span>
					<span id="annam-golf-modal-summary" class="annam-golf-form__summary-text">—</span>
				</div>

				<div class="annam-golf-field">
					<label for="annam-golf-name"><?php esc_html_e( 'Họ và tên / Nhóm golfer', 'generatepress_child' ); ?></label>
					<input id="annam-golf-name" name="annam_golf_name" type="text" required placeholder="<?php esc_attr_e( 'Ví dụ: Anh Minh (nhóm 6 golfer)', 'generatepress_child' ); ?>" />
				</div>

				<div class="annam-golf-form__row">
					<div class="annam-golf-field">
						<label for="annam-golf-phone"><?php esc_html_e( 'Số điện thoại', 'generatepress_child' ); ?></label>
						<input id="annam-golf-phone" name="annam_golf_phone" type="tel" required placeholder="09xx xxx xxx" inputmode="tel" autocomplete="tel" />
					</div>
					<div class="annam-golf-field">
						<label for="annam-golf-bags"><?php esc_html_e( 'Số khách & bộ gậy', 'generatepress_child' ); ?></label>
						<input id="annam-golf-bags" name="annam_golf_bags" type="text" placeholder="<?php esc_attr_e( 'VD: 6 khách, 6 gậy', 'generatepress_child' ); ?>" />
					</div>
				</div>

				<p class="annam-golf-form__fraud"><?php esc_html_e( 'An Nam Discovery chỉ liên hệ qua hotline / Zalo chính thức trên website. Không chuyển khoản theo yêu cầu lạ.', 'generatepress_child' ); ?></p>

				<button type="submit" class="annam-golf-btn annam-golf-btn--primary annam-golf-btn--block" id="annam-golf-submit">
					<?php esc_html_e( 'Gửi yêu cầu giữ xe', 'generatepress_child' ); ?>
				</button>
				<p id="annam-golf-form-error" class="annam-golf-form__error" hidden></p>
			</form>

			<div id="annam-golf-booking-success" class="annam-golf-success" hidden>
				<span class="annam-golf-success__icon" aria-hidden="true"><?php echo $icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h4><?php esc_html_e( 'Đã ghi nhận yêu cầu giữ xe', 'generatepress_child' ); ?></h4>
				<p><?php esc_html_e( 'Điều hành sẽ gọi xác nhận lịch đón và khoang hành lý qua hotline 1900.8164 hoặc 094.247.1111.', 'generatepress_child' ); ?></p>
				<button type="button" class="annam-golf-btn annam-golf-btn--ghost" data-annam-golf-close><?php esc_html_e( 'Đóng', 'generatepress_child' ); ?></button>
			</div>
		</div>
	</div>
</div>
