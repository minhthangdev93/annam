<?php
/**
 * Bảng giá hub — desktop table + mobile tabs.
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

$vehicle_types = annam_car_rental_get_vehicle_types();
unset( $vehicle_types['7-cho'] );
$routes        = annam_car_rental_sort_routes_for_display( annam_car_rental_get_routes_raw() );
$type_keys     = array_keys( $vehicle_types );
$default_tab   = 'limousine-9-11';
if ( ! isset( $vehicle_types[ $default_tab ] ) ) {
	$default_tab = $type_keys[0] ?? '';
}

$tab_labels = array(
	'7-cho'          => '7 chỗ',
	'limousine-9-11' => 'Limo 9–11',
	'16-cho'         => '16 chỗ',
	'29-cho'         => '29 chỗ',
	'45-cho'         => '45 chỗ',
);
?>
<div class="annam-cr-hub-pricing" data-annam-cr-hub-pricing data-default-tab="<?php echo esc_attr( $default_tab ); ?>">
	<div class="annam-cr-hub-pricing__mobile" aria-label="<?php esc_attr_e( 'Bảng giá theo loại xe', 'generatepress_child' ); ?>">
		<div class="annam-cr-hub-pricing__tabs-wrap">
			<div class="annam-cr-hub-pricing__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Chọn loại xe', 'generatepress_child' ); ?>">
				<?php foreach ( $type_keys as $vkey ) : ?>
					<?php
					$tab_label = $tab_labels[ $vkey ] ?? ( $vehicle_types[ $vkey ]['label'] ?? $vkey );
					$is_active = $vkey === $default_tab;
					?>
					<button
						type="button"
						class="annam-cr-hub-pricing__tab<?php echo $is_active ? ' is-active' : ''; ?>"
						role="tab"
						id="annam-cr-hub-tab-<?php echo esc_attr( $vkey ); ?>"
						aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
						aria-controls="annam-cr-hub-panel-<?php echo esc_attr( $vkey ); ?>"
						data-annam-cr-hub-tab="<?php echo esc_attr( $vkey ); ?>"
					>
						<?php echo esc_html( $tab_label ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>

		<?php foreach ( $type_keys as $vkey ) : ?>
			<?php
			$type_label = $vehicle_types[ $vkey ]['label'] ?? '';
			$is_active  = $vkey === $default_tab;
			?>
			<div
				class="annam-cr-hub-pricing__panel"
				role="tabpanel"
				id="annam-cr-hub-panel-<?php echo esc_attr( $vkey ); ?>"
				aria-labelledby="annam-cr-hub-tab-<?php echo esc_attr( $vkey ); ?>"
				data-annam-cr-hub-panel="<?php echo esc_attr( $vkey ); ?>"
				<?php echo $is_active ? '' : ' hidden'; ?>
			>
				<p class="annam-cr-hub-pricing__panel-desc">
					<?php
					printf(
						/* translators: %s: vehicle label */
						esc_html__( 'Giá %s — 2 chiều trọn gói, đón trả tận nơi linh hoạt cả 2 chiều', 'generatepress_child' ),
						esc_html( $type_label )
					);
					?>
				</p>
				<ul class="annam-cr-hub-price-list">
					<?php foreach ( $routes as $route ) : ?>
						<?php
						if ( ! isset( $route['prices'] ) || ! array_key_exists( $vkey, $route['prices'] ) ) {
							continue;
						}
						$price = max( 0, (int) $route['prices'][ $vkey ] );
						$label_display = annam_car_rental_format_route_pricing_label( $route['label'] );
						$is_priority   = annam_car_rental_is_priority_route( $route['id'] ?? '' );
						$is_hot        = ! empty( $route['hot'] );
						$item_class    = 'annam-cr-hub-price-list__item';
						if ( $is_priority ) {
							$item_class .= ' annam-cr-hub-price-list__item--priority';
						} elseif ( $is_hot ) {
							$item_class .= ' annam-cr-hub-price-list__item--hot';
						}
						?>
						<li class="<?php echo esc_attr( $item_class ); ?>">
							<span class="annam-cr-hub-price-list__route">
								<?php if ( $is_priority ) : ?>
									<span class="annam-cr-hub-price-list__badge"><?php esc_html_e( 'Nổi bật', 'generatepress_child' ); ?></span>
								<?php elseif ( $is_hot ) : ?>
									<span class="annam-cr-hub-price-list__hot" aria-hidden="true">🔥</span>
								<?php endif; ?>
								<?php echo esc_html( $label_display ); ?>
							</span>
							<strong class="annam-cr-hub-price-list__price"><?php echo esc_html( annam_car_rental_format_price( $price ) ); ?></strong>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="annam-cr-hub-pricing__desktop">
		<div class="annam-cr-table-wrap annam-cr-table-wrap--scroll annam-cr-table-wrap--sticky-head">
			<div class="annam-cr-table-wrap__x-scroll">
				<table class="annam-cr-table annam-cr-table--hub">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Hành trình', 'generatepress_child' ); ?></th>
							<?php foreach ( $vehicle_types as $type ) : ?>
								<th scope="col"><?php echo esc_html( $type['label'] ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $routes as $route ) : ?>
							<?php
							$is_priority = annam_car_rental_is_priority_route( $route['id'] ?? '' );
							$is_hot      = ! empty( $route['hot'] );
							$row_class   = '';
							if ( $is_priority ) {
								$row_class = 'annam-cr-table__row--priority';
							} elseif ( $is_hot ) {
								$row_class = 'annam-cr-table__row--hot';
							}
							?>
							<tr<?php echo $row_class ? ' class="' . esc_attr( $row_class ) . '"' : ''; ?>>
								<td>
									<?php if ( $is_priority ) : ?>
										<span class="annam-cr-priority-badge"><?php esc_html_e( 'Nổi bật', 'generatepress_child' ); ?></span>
									<?php elseif ( $is_hot ) : ?>
										<span class="annam-cr-hot">🔥</span>
									<?php endif; ?>
									<?php echo esc_html( annam_car_rental_format_route_pricing_label( $route['label'] ) ); ?>
								</td>
								<?php foreach ( $type_keys as $vkey ) : ?>
									<td class="annam-cr-table__price">
										<?php
										$p = isset( $route['prices'][ $vkey ] ) ? (int) $route['prices'][ $vkey ] : 0;
										echo esc_html( annam_car_rental_format_price( $p ) );
										?>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
