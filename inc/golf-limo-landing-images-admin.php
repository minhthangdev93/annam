<?php
/**
 * Admin: ảnh landing golf limo (meta box trên page).
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * @return string
 */
function annam_golf_limo_landing_images_meta_key() {
	return '_annam_golf_limo_landing_images';
}

/**
 * @param int $post_id Post ID.
 * @return bool
 */
function annam_golf_limo_is_landing_page( $post_id ) {
	return 'page-template-thue-xe-golf-limo.php' === get_page_template_slug( (int) $post_id );
}

/**
 * @return array<string,array{label:string,placement:string,recommended:string,ratio:string,formats:string,filesize:string,tip?:string}>
 */
function annam_golf_limo_landing_get_image_slots() {
	return array(
		'hero'      => array(
			'label'       => __( 'Ảnh Hero (xe / sân golf)', 'generatepress_child' ),
			'placement'   => __( 'Ảnh lớn trong khối hero đầu trang', 'generatepress_child' ),
			'recommended' => '1600 × 900 px',
			'ratio'       => '≈ 16 : 9 (ngang)',
			'formats'     => 'JPG, WebP',
			'filesize'    => __( '< 400 KB', 'generatepress_child' ),
			'tip'         => __( 'Upload ngang 1600×900 (16:9). Tránh ảnh dọc hoặc crop vuông — sẽ bị cắt lệch trên desktop.', 'generatepress_child' ),
		),
		'amenities' => array(
			'label'       => __( 'Ảnh tiện ích khoang', 'generatepress_child' ),
			'placement'   => __( 'Section « Khoang thương gia » — cột ảnh', 'generatepress_child' ),
			'recommended' => '1280 × 800 px',
			'ratio'       => '16 : 10 (ngang)',
			'formats'     => 'JPG, WebP',
			'filesize'    => __( '< 300 KB', 'generatepress_child' ),
			'tip'         => __( 'Nên dùng ảnh khoang / ghế Golf Limousine gốc An Nam, ngang 1280×800.', 'generatepress_child' ),
		),
		'cta'       => array(
			'label'       => __( 'Ảnh nền CTA cuối trang', 'generatepress_child' ),
			'placement'   => __( 'Nền section CTA hotline / Zalo cuối landing (tuỳ chọn)', 'generatepress_child' ),
			'recommended' => '1920 × 720 px',
			'ratio'       => '≈ 8 : 3 (ngang, cover)',
			'formats'     => 'JPG, WebP',
			'filesize'    => __( '< 400 KB', 'generatepress_child' ),
			'tip'         => __( 'Ảnh nền ngang rộng 1920×720; vùng giữa nên thoáng để chữ CTA dễ đọc.', 'generatepress_child' ),
		),
	);
}

/**
 * @param int $post_id Post ID.
 * @return array<string,int>
 */
function annam_golf_limo_get_landing_images_meta( $post_id ) {
	$saved = get_post_meta( (int) $post_id, annam_golf_limo_landing_images_meta_key(), true );
	return is_array( $saved ) ? $saved : array();
}

/**
 * @param int    $post_id Post ID.
 * @param string $slot    Slot key.
 * @return int
 */
function annam_golf_limo_get_landing_image_attachment_id( $post_id, $slot ) {
	$post_id = (int) $post_id;
	$slot    = sanitize_key( (string) $slot );
	if ( $post_id <= 0 || '' === $slot ) {
		return 0;
	}
	$meta = annam_golf_limo_get_landing_images_meta( $post_id );
	$id   = absint( $meta[ $slot ] ?? 0 );
	return ( $id > 0 && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * @param int    $post_id Post ID.
 * @param string $slot    Slot key.
 * @param string $size    Image size.
 * @return string
 */
function annam_golf_limo_get_landing_image_url( $post_id, $slot, $size = 'large' ) {
	$id = annam_golf_limo_get_landing_image_attachment_id( $post_id, $slot );
	if ( $id <= 0 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return is_string( $url ) ? $url : '';
}

/**
 * Meta box.
 */
function annam_golf_limo_landing_images_add_meta_box() {
	add_meta_box(
		'annam_golf_limo_landing_images',
		__( 'Ảnh Landing Golf Limousine', 'generatepress_child' ),
		'annam_golf_limo_landing_images_meta_box_render',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'annam_golf_limo_landing_images_add_meta_box' );

/**
 * @param string               $name          Field name.
 * @param array<string,string> $slot          Slot meta.
 * @param int                  $attachment_id Attachment ID.
 */
function annam_golf_limo_landing_render_image_field( $name, array $slot, $attachment_id ) {
	$attachment_id = absint( $attachment_id );
	$preview       = $attachment_id && wp_attachment_is_image( $attachment_id )
		? wp_get_attachment_image_url( $attachment_id, 'medium' )
		: '';

	$meta_note = '';
	if ( $attachment_id ) {
		$file = get_attached_file( $attachment_id );
		if ( $file && file_exists( $file ) ) {
			$size = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			if ( is_array( $size ) && ! empty( $size[0] ) && ! empty( $size[1] ) ) {
				$meta_note = sprintf(
					__( 'File hiện tại: %1$d × %2$d px', 'generatepress_child' ),
					(int) $size[0],
					(int) $size[1]
				);
			}
		}
	}
	$recommended = isset( $slot['recommended'] ) ? (string) $slot['recommended'] : '';
	$pick_title  = $recommended
		? sprintf(
			/* translators: 1: slot label, 2: recommended size */
			__( 'Chọn %1$s — khuyến nghị %2$s', 'generatepress_child' ),
			(string) ( $slot['label'] ?? __( 'ảnh', 'generatepress_child' ) ),
			$recommended
		)
		: '';
	?>
	<div
		class="annam-about-image-field annam-cabin-image-field"
		data-annam-about-image
		<?php if ( $recommended ) : ?>
			data-recommended="<?php echo esc_attr( $recommended ); ?>"
		<?php endif; ?>
		<?php if ( $pick_title ) : ?>
			data-pick-title="<?php echo esc_attr( $pick_title ); ?>"
		<?php endif; ?>
	>
		<label class="annam-about-image-field__label">
			<?php echo esc_html( $slot['label'] ?? '' ); ?>
			<?php if ( $recommended ) : ?>
				<span class="annam-cabin-image-field__size-badge"><?php echo esc_html( $recommended ); ?></span>
			<?php endif; ?>
		</label>
		<?php if ( ! empty( $slot['placement'] ) ) : ?>
			<p class="annam-cabin-image-field__placement"><?php echo esc_html( $slot['placement'] ); ?></p>
		<?php endif; ?>
		<ul class="annam-cabin-image-field__specs">
			<li><strong><?php esc_html_e( 'Kích thước khuyến nghị:', 'generatepress_child' ); ?></strong> <?php echo esc_html( $recommended ); ?></li>
			<li><strong><?php esc_html_e( 'Tỷ lệ:', 'generatepress_child' ); ?></strong> <?php echo esc_html( $slot['ratio'] ?? '' ); ?></li>
			<li>
				<strong><?php esc_html_e( 'Định dạng:', 'generatepress_child' ); ?></strong>
				<?php echo esc_html( $slot['formats'] ?? '' ); ?>
				<?php if ( ! empty( $slot['filesize'] ) ) : ?>
					· <strong><?php esc_html_e( 'Dung lượng:', 'generatepress_child' ); ?></strong>
					<?php echo esc_html( $slot['filesize'] ); ?>
				<?php endif; ?>
			</li>
		</ul>
		<?php if ( ! empty( $slot['tip'] ) ) : ?>
			<p class="description annam-cabin-image-field__tip"><?php echo esc_html( (string) $slot['tip'] ); ?></p>
		<?php endif; ?>
		<?php if ( $meta_note ) : ?>
			<p class="annam-cabin-image-field__current"><?php echo esc_html( $meta_note ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $attachment_id ); ?>" class="annam-about-attachment-id" />
		<div class="annam-media-preview annam-about-image-field__preview annam-cabin-image-field__preview">
			<?php if ( $preview ) : ?>
				<img src="<?php echo esc_url( $preview ); ?>" alt="" width="160" height="120" />
			<?php else : ?>
				<span class="annam-media-placeholder">
					<?php
					echo $recommended
						? esc_html( sprintf(
							/* translators: %s: recommended size e.g. 1600 × 900 px */
							__( 'Chưa chọn ảnh — khuyến nghị %s', 'generatepress_child' ),
							$recommended
						) )
						: esc_html__( 'Chưa chọn ảnh', 'generatepress_child' );
					?>
				</span>
			<?php endif; ?>
		</div>
		<p>
			<button type="button" class="button annam-about-pick-image">
				<?php
				echo $recommended
					? esc_html( sprintf(
						/* translators: %s: recommended size */
						__( 'Chọn ảnh (%s)', 'generatepress_child' ),
						$recommended
					) )
					: esc_html__( 'Chọn từ thư viện', 'generatepress_child' );
				?>
			</button>
			<button type="button" class="button annam-about-clear-image"><?php esc_html_e( 'Xóa ảnh', 'generatepress_child' ); ?></button>
		</p>
	</div>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function annam_golf_limo_landing_images_meta_box_render( $post ) {
	wp_nonce_field( 'annam_golf_limo_landing_images_save', 'annam_golf_limo_landing_images_nonce' );

	if ( ! annam_golf_limo_is_landing_page( $post->ID ) ) {
		echo '<p class="description">';
		esc_html_e( 'Chọn template « Thuê xe Limousine 11 chỗ đi sân golf » rồi lưu trang để quản lý ảnh tại đây.', 'generatepress_child' );
		echo '</p>';
		return;
	}

	$meta  = annam_golf_limo_get_landing_images_meta( $post->ID );
	$slots = annam_golf_limo_landing_get_image_slots();
	?>
	<div class="annam-golf-limo-images-admin">
		<p class="annam-cabin-images-intro">
			<?php esc_html_e( 'Upload ảnh xe / khoang An Nam Discovery thật. Hero khuyến nghị 1600 × 900 px (16:9). Nếu chưa chọn ảnh Hero, hệ thống dùng Ảnh đại diện của trang làm dự phòng (nên cùng kích thước).', 'generatepress_child' ); ?>
		</p>
		<div class="annam-cabin-images-grid">
			<?php
			foreach ( $slots as $key => $slot ) {
				annam_golf_limo_landing_render_image_field(
					'annam_golf_limo_landing_images[' . $key . ']',
					$slot,
					absint( $meta[ $key ] ?? 0 )
				);
			}
			?>
		</div>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function annam_golf_limo_landing_images_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['annam_golf_limo_landing_images_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['annam_golf_limo_landing_images_nonce'] ) ), 'annam_golf_limo_landing_images_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( ! annam_golf_limo_is_landing_page( $post_id ) ) {
		return;
	}

	$input = isset( $_POST['annam_golf_limo_landing_images'] ) && is_array( $_POST['annam_golf_limo_landing_images'] )
		? wp_unslash( $_POST['annam_golf_limo_landing_images'] )
		: array();

	$clean = array();
	foreach ( array_keys( annam_golf_limo_landing_get_image_slots() ) as $key ) {
		$clean[ $key ] = isset( $input[ $key ] ) ? absint( $input[ $key ] ) : 0;
	}

	update_post_meta( $post_id, annam_golf_limo_landing_images_meta_key(), $clean );
}
add_action( 'save_post_page', 'annam_golf_limo_landing_images_save_meta_box' );

/**
 * @param string $hook_suffix Hook.
 */
function annam_golf_limo_landing_images_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_media();

	$css_admin = $dir . '/assets/css/annam-admin.css';
	$js_admin  = $dir . '/assets/js/annam-admin.js';

	wp_enqueue_style(
		'annam-admin',
		$uri . '/assets/css/annam-admin.css',
		array(),
		file_exists( $css_admin ) ? (string) filemtime( $css_admin ) : '1.0.0'
	);

	wp_enqueue_script(
		'annam-admin',
		$uri . '/assets/js/annam-admin.js',
		array( 'jquery', 'media-upload', 'media-views', 'media-editor' ),
		file_exists( $js_admin ) ? (string) filemtime( $js_admin ) : '1.0.0',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'annam_golf_limo_landing_images_admin_assets' );

/**
 * Gợi ý kích thước trên box Ảnh đại diện (fallback Hero).
 *
 * @param string $content HTML.
 * @param int    $post_id Post ID.
 * @return string
 */
function annam_golf_limo_landing_featured_image_size_hint( $content, $post_id ) {
	if ( ! annam_golf_limo_is_landing_page( (int) $post_id ) ) {
		return $content;
	}
	$slots = annam_golf_limo_landing_get_image_slots();
	$rec   = isset( $slots['hero']['recommended'] ) ? (string) $slots['hero']['recommended'] : '1600 × 900 px';
	$note  = sprintf(
		/* translators: %s: recommended size */
		__( 'Landing Golf Limousine: nếu chưa upload Ảnh Hero ở meta box bên dưới, ảnh đại diện này dùng làm Hero. Khuyến nghị %s (16:9).', 'generatepress_child' ),
		$rec
	);
	return $content . '<p class="description" style="margin-top:8px;"><strong>' . esc_html( $note ) . '</strong></p>';
}
add_filter( 'admin_post_thumbnail_html', 'annam_golf_limo_landing_featured_image_size_hint', 10, 2 );
