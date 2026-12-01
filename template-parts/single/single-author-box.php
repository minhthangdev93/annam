<?php
/**
 * Author / E-E-A-T trust box dưới nội dung bài.
 *
 * @package GeneratePress_Child
 *
 * @var array $args {
 *   @type string $author_name
 *   @type string $job_title
 *   @type string $description
 *   @type string $about_url
 *   @type string $contact_url
 *   @type string $license
 *   @type string $tax_id
 * }
 */

defined( 'ABSPATH' ) || exit;

$args = isset( $args ) && is_array( $args ) ? $args : array();
$author_name = isset( $args['author_name'] ) ? (string) $args['author_name'] : 'An Nam Discovery';
$job_title   = isset( $args['job_title'] ) ? (string) $args['job_title'] : '';
$description = isset( $args['description'] ) ? (string) $args['description'] : '';
$about_url   = isset( $args['about_url'] ) ? (string) $args['about_url'] : '';
$contact_url = isset( $args['contact_url'] ) ? (string) $args['contact_url'] : '';
$license     = isset( $args['license'] ) ? (string) $args['license'] : '';
$tax_id      = isset( $args['tax_id'] ) ? (string) $args['tax_id'] : '';
?>
<aside class="annam-author-box" aria-label="<?php echo esc_attr__( 'Thông tin biên tập & thương hiệu', 'generatepress_child' ); ?>">
	<div class="annam-author-box__inner">
		<p class="annam-author-box__eyebrow"><?php echo esc_html__( 'Đơn vị biên tập', 'generatepress_child' ); ?></p>
		<h2 class="annam-author-box__name"><?php echo esc_html( $author_name ); ?></h2>
		<?php if ( $job_title ) : ?>
			<p class="annam-author-box__role"><?php echo esc_html( $job_title ); ?></p>
		<?php endif; ?>
		<?php if ( $description ) : ?>
			<p class="annam-author-box__bio"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
		<ul class="annam-author-box__trust">
			<?php if ( $license ) : ?>
				<li><?php echo esc_html__( 'GP lữ hành quốc tế:', 'generatepress_child' ); ?> <strong><?php echo esc_html( $license ); ?></strong></li>
			<?php endif; ?>
			<?php if ( $tax_id ) : ?>
				<li><?php echo esc_html__( 'MST:', 'generatepress_child' ); ?> <strong><?php echo esc_html( $tax_id ); ?></strong></li>
			<?php endif; ?>
			<li><?php echo esc_html__( 'Tổng đài:', 'generatepress_child' ); ?> <strong>1900 8164</strong> · Hotline <strong>094 247 1111</strong></li>
		</ul>
		<?php if ( $about_url || $contact_url ) : ?>
			<p class="annam-author-box__links">
				<?php if ( $about_url ) : ?>
					<a href="<?php echo esc_url( $about_url ); ?>"><?php echo esc_html__( 'Giới thiệu An Nam Discovery', 'generatepress_child' ); ?></a>
				<?php endif; ?>
				<?php if ( $about_url && $contact_url ) : ?>
					<span aria-hidden="true"> · </span>
				<?php endif; ?>
				<?php if ( $contact_url ) : ?>
					<a href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html__( 'Liên hệ tư vấn', 'generatepress_child' ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</aside>
