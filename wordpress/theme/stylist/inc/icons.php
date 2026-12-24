<?php
/**
 * Inline SVG icons (lucide-style strokes) used across the theme.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon path definitions.
 *
 * @return array<string,string>
 */
function stylist_icon_paths() {
	return array(
		'menu'         => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'search'       => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>',
		'user'         => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>',
		'heart'        => '<path d="M12 20s-7-4.4-7-9.2A4 4 0 0 1 12 8.2 4 4 0 0 1 19 10.8C19 15.6 12 20 12 20z"/>',
		'bag'          => '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
		'plus'         => '<path d="M12 5v14M5 12h14"/>',
		'minus'        => '<path d="M5 12h14"/>',
		'arrow-left'   => '<path d="M19 12H5"/><path d="m11 6-6 6 6 6"/>',
		'arrow-right'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'x'            => '<path d="M6 6l12 12M18 6 6 18"/>',
		'check'        => '<path d="m5 13 4 4L19 7"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'chevron-left' => '<path d="m14 6-6 6 6 6"/>',
		'truck'        => '<path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/>',
		'shield'       => '<path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6z"/>',
		'headset'      => '<path d="M4 13a8 8 0 0 1 16 0v4a3 3 0 0 1-3 3h-3"/><rect x="2.5" y="12" width="4" height="6" rx="1.5"/><rect x="17.5" y="12" width="4" height="6" rx="1.5"/>',
		'refresh'      => '<path d="M20 12a8 8 0 1 1-2.3-5.7"/><path d="M20 4v4.5h-4.5"/>',
		'badge'        => '<circle cx="12" cy="9" r="5"/><path d="m8 13-2 8 6-3 6 3-2-8"/>',
		'flame'        => '<path d="M12 3s5 4.2 5 9a5 5 0 0 1-10 0c0-2 1-3.2 2-4.2 0 2 1 3.2 2 3.2 0-3 1-6 1-8z"/>',
		'star'         => '<path d="m12 3.5 2.6 5.6 6 .8-4.4 4.2 1.1 6-5.3-3-5.3 3 1.1-6L3.4 9.9l6-.8z"/>',
		'package'      => '<path d="M12 3 4 7v10l8 4 8-4V7z"/><path d="m4 7 8 4 8-4M12 11v10"/>',
		'instagram'    => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1"/>',
		'youtube'      => '<rect x="2.5" y="6" width="19" height="12" rx="3"/><path d="m11 9.5 4 2.5-4 2.5z"/>',
		'phone'        => '<path d="M6 3h3l2 5-2 1a10 10 0 0 0 5 5l1-2 5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 4 5a2 2 0 0 1 2-2z"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'map-pin'      => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'lock'         => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'card'         => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19"/>',
		'filter'       => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'trash'        => '<path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13"/>',
		'sparkles'     => '<path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>',
	);
}

/**
 * Render an inline icon.
 *
 * @param string $name  Icon key.
 * @param int    $size  Pixel size.
 * @param string $class Extra CSS classes.
 * @return string
 */
function stylist_icon( $name, $size = 20, $class = '' ) {
	$paths = stylist_icon_paths();

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg aria-hidden="true" focusable="false" class="%s" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">%s</svg>',
		esc_attr( $class ),
		(int) $size,
		(int) $size,
		$paths[ $name ]
	);
}

/**
 * Echo an inline icon.
 *
 * @param string $name  Icon key.
 * @param int    $size  Pixel size.
 * @param string $class Extra CSS classes.
 */
function stylist_the_icon( $name, $size = 20, $class = '' ) {
	echo stylist_icon( $name, $size, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
}
