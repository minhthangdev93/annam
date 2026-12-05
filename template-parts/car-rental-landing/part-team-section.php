<?php
/**
 * Section đội ngũ — ảnh lấy từ landing Limousine HN–Hạ Long.
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

$config = function_exists( 'annam_car_rental_get_landing_config' ) ? annam_car_rental_get_landing_config() : array();
$team   = isset( $config['team'] ) && is_array( $config['team'] ) ? $config['team'] : array();
$images = function_exists( 'annam_car_rental_get_halong_team_images' )
	? annam_car_rental_get_halong_team_images()
	: array();

if ( empty( $images ) ) {
	return;
}

$lightbox_items = array();
foreach ( $images as $image ) {
	$lightbox_items[] = array(
		'url'   => (string) ( $image['full'] ?? $image['url'] ?? '' ),
		'alt'   => (string) ( $image['alt'] ?? '' ),
		'label' => (string) ( $image['alt'] ?? '' ),
	);
}
?>
<section class="annam-cr-section annam-cr-section--team" id="doi-ngu">
	<div class="annam-cr-container">
		<header class="annam-cr-section__head annam-cr-section__head--center">
			<h2 class="annam-cr-section__title"><?php echo esc_html( $team['title'] ?? __( 'Đội ngũ An Nam Discovery', 'generatepress_child' ) ); ?></h2>
			<?php if ( ! empty( $team['lead'] ) ) : ?>
				<p class="annam-cr-section__desc"><?php echo esc_html( $team['lead'] ); ?></p>
			<?php endif; ?>
			<span class="annam-cr-section__accent" aria-hidden="true"></span>
		</header>

		<ul class="annam-cr-team-grid" data-annam-cr-team-gallery>
			<?php foreach ( $images as $index => $image ) : ?>
				<li class="annam-cr-team-grid__item">
					<button
						type="button"
						class="annam-cr-team-grid__btn"
						data-annam-cr-team-open="<?php echo esc_attr( (string) $index ); ?>"
						aria-label="<?php esc_attr_e( 'Xem ảnh đội ngũ', 'generatepress_child' ); ?>"
					>
						<img
							class="annam-cr-team-grid__img"
							src="<?php echo esc_url( $image['url'] ); ?>"
							alt="<?php echo esc_attr( $image['alt'] ); ?>"
							width="640"
							height="640"
							loading="lazy"
							decoding="async"
						/>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<script type="application/json" data-annam-cr-team-data><?php echo wp_json_encode( $lightbox_items ); ?></script>
	</div>

	<dialog class="annam-cr-trust-lightbox" data-annam-cr-team-lightbox aria-label="<?php esc_attr_e( 'Thư viện ảnh đội ngũ', 'generatepress_child' ); ?>">
		<div class="annam-cr-trust-lightbox__inner">
			<button type="button" class="annam-cr-trust-lightbox__close" data-annam-cr-team-close aria-label="<?php esc_attr_e( 'Đóng', 'generatepress_child' ); ?>">&times;</button>
			<button type="button" class="annam-cr-trust-lightbox__nav annam-cr-trust-lightbox__nav--prev" data-annam-cr-team-prev aria-label="<?php esc_attr_e( 'Ảnh trước', 'generatepress_child' ); ?>">&#10094;</button>
			<figure class="annam-cr-trust-lightbox__figure">
				<img class="annam-cr-trust-lightbox__img" src="" alt="" width="1200" height="800" decoding="async" data-annam-cr-team-lightbox-img />
				<figcaption class="annam-cr-trust-lightbox__caption" data-annam-cr-team-lightbox-caption></figcaption>
			</figure>
			<button type="button" class="annam-cr-trust-lightbox__nav annam-cr-trust-lightbox__nav--next" data-annam-cr-team-next aria-label="<?php esc_attr_e( 'Ảnh sau', 'generatepress_child' ); ?>">&#10095;</button>
		</div>
	</dialog>
</section>
