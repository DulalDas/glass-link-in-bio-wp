<?php
/**
 * Plugin Name:       Glass Link in Bio
 * Description:       A beautiful frosted-glass link-in-bio page for WordPress. Avatar, links, social icons, QR code, per-link on/off, scheduling and visibility. No tracking, no external requests.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Dulal Das
 * Author URI:        https://www.facebook.com/share/1CJkZsQtna/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dd-glass-bio
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'DDGB_VER', '1.0.0' );
define( 'DDGB_URL', plugin_dir_url( __FILE__ ) );
define( 'DDGB_DIR', plugin_dir_path( __FILE__ ) );
require_once DDGB_DIR . 'includes/icons.php';
require_once DDGB_DIR . 'includes/admin.php';
require_once DDGB_DIR . 'includes/render.php';

function ddgb_register_cpt() {
	register_post_type( 'ddgb_page', array(
		'labels'       => array( 'name' => __( 'Bio Pages', 'dd-glass-bio' ), 'singular_name' => __( 'Bio Page', 'dd-glass-bio' ), 'add_new_item' => __( 'Add New Bio Page', 'dd-glass-bio' ), 'edit_item' => __( 'Edit Bio Page', 'dd-glass-bio' ), 'all_items' => __( 'All Bio Pages', 'dd-glass-bio' ) ),
		'public'       => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-id-alt',
		'supports'     => array( 'title' ),
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'bio' ),
	) );
}
add_action( 'init', function () {
	ddgb_register_cpt();
	add_shortcode( 'glass_bio', function ( $atts ) {
		$atts = shortcode_atts( array( 'id' => 0 ), $atts );
		return ddgb_render( (int) $atts['id'], false );
	} );
} );

register_activation_hook( __FILE__, function () {
	ddgb_register_cpt();
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

// Standalone full-page template for single bio pages.
add_filter( 'template_include', function ( $tpl ) {
	if ( is_singular( 'ddgb_page' ) ) { return DDGB_DIR . 'includes/template.php'; }
	return $tpl;
} );
