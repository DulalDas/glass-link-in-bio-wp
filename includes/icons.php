<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
/** Inline SVG icons (simple glyph paths, 24x24, own drawing; no brand assets or external files). */
function ddgb_icons() {
	return array(
		'website'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor"/>',
		'x'         => '<path d="M4 4l16 16M20 4L4 20"/>',
		'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>',
		'youtube'   => '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9l5 3-5 3z" fill="currentColor"/>',
		'github'    => '<path d="M9 19c-4 1-4-2-6-2m12 4v-3a3 3 0 0 0-1-2c3 0 6-1.5 6-6a5 5 0 0 0-1.4-3.5 4.6 4.6 0 0 0-.1-3.4S18.300 2.600 15.500 4.400a11 11 0 0 0-6 0C6.700 2.600 5.500 3.100 5.500 3.100a4.600 4.600 0 0 0-.1 3.400A5 5 0 0 0 4 10c0 4.500 3 6 6 6a3 3 0 0 0-1 2v3"/>',
		'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 11v6M8 7.500v.01M12 17v-6m0 3c0-2 1-3 3-3s2 1.500 2 3v3"/>',
		'whatsapp'  => '<path d="M4 20l1.200-4.200A8 8 0 1 1 8.300 19z"/><path d="M9 9c0 3 3 6 6 6l1-2-2-1-1 1c-1-.5-2-1.500-2.500-2.500l1-1-1-2z"/>',
		'telegram'  => '<path d="M21 4L3 11l6 2 2 6 3-4 5 4z"/><path d="M9 13l8-6"/>',
		'email'     => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'music'     => '<path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="17" cy="16" r="3"/>',
		'shop'      => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
		'star'      => '<path d="M12 3l2.700 5.600 6.100.9-4.400 4.300 1 6.100L12 17l-5.400 2.900 1-6.100L3.200 9.500l6.100-.9z"/>',
		'file'      => '<path d="M6 3h8l5 5v13H6z"/><path d="M14 3v5h5"/>',
	);
}
function ddgb_icon_svg( $key, $size = 22 ) {
	$i = ddgb_icons();
	if ( ! isset( $i[ $key ] ) ) { $key = 'website'; }
	return '<svg class="ddgb-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $i[ $key ] . '</svg>';
}
