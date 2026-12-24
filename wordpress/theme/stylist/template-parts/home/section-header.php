<?php
/**
 * Section heading with an optional link.
 *
 * @package Stylist
 *
 * @var array $args eyebrow, title, id, link_label, link_url, class.
 */

$eyebrow    = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$title      = isset( $args['title'] ) ? $args['title'] : '';
$id         = isset( $args['id'] ) ? $args['id'] : '';
$link_label = isset( $args['link_label'] ) ? $args['link_label'] : '';
$link_url   = isset( $args['link_url'] ) ? $args['link_url'] : '';
$class      = isset( $args['class'] ) ? $args['class'] : '';
?>
<div class="flex flex-wrap items-end justify-between gap-4 <?php echo esc_attr( $class ); ?>">
	<div>
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 id="<?php echo esc_attr( $id ); ?>" class="section-title mt-2"><?php echo wp_kses_post( $title ); ?></h2>
	</div>
	<?php if ( $link_label && $link_url ) : ?>
		<a href="<?php echo esc_url( $link_url ); ?>" class="link-arrow group pb-1">
			<?php echo esc_html( $link_label ); ?>
			<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
		</a>
	<?php endif; ?>
</div>
