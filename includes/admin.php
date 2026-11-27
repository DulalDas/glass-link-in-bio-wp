<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'ddgb_editor', __( 'Bio page builder', 'dd-glass-bio' ), 'ddgb_metabox', 'ddgb_page', 'normal', 'high' );
	add_meta_box( 'ddgb_credit', __( 'About', 'dd-glass-bio' ), function () {
		echo '<p>' . esc_html__( 'Glass Link in Bio, no tracking, no external requests.', 'dd-glass-bio' ) . '</p><p class="ddg-credit">Created by <a href="https://www.facebook.com/share/1CJkZsQtna/" target="_blank" rel="noopener">Dulal Das</a></p>';
	}, 'ddgb_page', 'side' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$s = get_current_screen();
	if ( ! $s || 'ddgb_page' !== $s->post_type ) { return; }
	wp_enqueue_media();
	wp_enqueue_style( 'ddgb-admin', DDGB_URL . 'assets/admin.css', array(), DDGB_VER );
	wp_enqueue_script( 'ddgb-admin', DDGB_URL . 'assets/admin.js', array( 'jquery' ), DDGB_VER, true );
	wp_localize_script( 'ddgb-admin', 'DDGB', array( 'icons' => array_keys( ddgb_icons() ) ) );
} );

function ddgb_metabox( $post ) {
	wp_nonce_field( 'ddgb_save', 'ddgb_nonce' );
	$d = ddgb_get_data( $post->ID );
	?>
	<div id="ddgb-admin" data-state="<?php echo esc_attr( wp_json_encode( $d ) ); ?>">
		<input type="hidden" name="ddgb_json" id="ddgb_json" value="">
		<div class="ddgb-a-row">
			<div class="ddgb-a-avatar"><img id="ddgb-a-img" alt="" width="80" height="80"><button type="button" class="button" id="ddgb-a-pick"><?php esc_html_e( 'Choose avatar', 'dd-glass-bio' ); ?></button> <button type="button" class="button-link" id="ddgb-a-clear"><?php esc_html_e( 'Remove', 'dd-glass-bio' ); ?></button></div>
			<div class="ddgb-a-fields">
				<label><?php esc_html_e( 'Display name', 'dd-glass-bio' ); ?><input type="text" data-k="name" class="widefat"></label>
				<label><?php esc_html_e( 'Short bio', 'dd-glass-bio' ); ?><textarea data-k="bio" rows="3" class="widefat"></textarea></label>
			</div>
		</div>
		<div class="ddgb-a-row">
			<label><?php esc_html_e( 'Background', 'dd-glass-bio' ); ?>
				<select data-k="theme"><?php foreach ( array( 'aurora' => 'Aurora', 'sunset' => 'Sunset', 'ocean' => 'Ocean', 'mint' => 'Mint', 'graphite' => 'Graphite' ) as $k => $v ) { echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $v ) . '</option>'; } ?></select></label>
			<label><?php esc_html_e( 'Light / dark', 'dd-glass-bio' ); ?>
				<select data-k="mode"><option value="auto"><?php esc_html_e( 'Follow visitor', 'dd-glass-bio' ); ?></option><option value="light"><?php esc_html_e( 'Light', 'dd-glass-bio' ); ?></option><option value="dark"><?php esc_html_e( 'Dark', 'dd-glass-bio' ); ?></option></select></label>
			<label class="ddgb-a-check"><input type="checkbox" data-k="qr"> <?php esc_html_e( 'Show QR code and copy-link buttons', 'dd-glass-bio' ); ?></label>
		</div>
		<h3><?php esc_html_e( 'Social icons', 'dd-glass-bio' ); ?></h3>
		<div id="ddgb-socials"></div><button type="button" class="button" id="ddgb-add-social">+ <?php esc_html_e( 'Add social icon', 'dd-glass-bio' ); ?></button>
		<h3><?php esc_html_e( 'Links', 'dd-glass-bio' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Drag the handle to reorder. Switch a link off to hide it without deleting it. Optional dates show it only between those days. Visibility can limit it to logged-in or logged-out visitors.', 'dd-glass-bio' ); ?></p>
		<div id="ddgb-links"></div><button type="button" class="button button-primary" id="ddgb-add-link">+ <?php esc_html_e( 'Add link', 'dd-glass-bio' ); ?></button>
	</div>
	<?php
}

add_action( 'save_post_ddgb_page', function ( $post_id ) {
	if ( ! isset( $_POST['ddgb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ddgb_nonce'] ) ), 'ddgb_save' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$raw = isset( $_POST['ddgb_json'] ) ? json_decode( wp_unslash( $_POST['ddgb_json'] ), true ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( ! is_array( $raw ) ) { return; }
	update_post_meta( $post_id, '_ddgb', ddgb_sanitize( $raw ) );
} );

function ddgb_sanitize( $r ) {
	$icons = array_keys( ddgb_icons() );
	$date  = function ( $v ) { return ( is_string( $v ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) ? $v : ''; };
	$out   = array(
		'name'   => sanitize_text_field( isset( $r['name'] ) ? $r['name'] : '' ),
		'bio'    => sanitize_textarea_field( isset( $r['bio'] ) ? $r['bio'] : '' ),
		'avatar' => esc_url_raw( isset( $r['avatar'] ) ? $r['avatar'] : '' ),
		'theme'  => in_array( isset( $r['theme'] ) ? $r['theme'] : '', array( 'aurora', 'sunset', 'ocean', 'mint', 'graphite' ), true ) ? $r['theme'] : 'aurora',
		'mode'   => in_array( isset( $r['mode'] ) ? $r['mode'] : '', array( 'auto', 'light', 'dark' ), true ) ? $r['mode'] : 'auto',
		'qr'     => ! empty( $r['qr'] ),
		'links'  => array(), 'socials' => array(),
	);
	foreach ( (array) ( isset( $r['links'] ) ? $r['links'] : array() ) as $l ) {
		if ( ! is_array( $l ) || empty( $l['url'] ) ) { continue; }
		$out['links'][] = array(
			'title' => sanitize_text_field( isset( $l['title'] ) ? $l['title'] : '' ),
			'url'   => esc_url_raw( $l['url'], array( 'http', 'https', 'mailto', 'tel' ) ),
			'icon'  => in_array( isset( $l['icon'] ) ? $l['icon'] : '', $icons, true ) ? $l['icon'] : 'website',
			'on'    => ! empty( $l['on'] ),
			'from'  => $date( isset( $l['from'] ) ? $l['from'] : '' ),
			'to'    => $date( isset( $l['to'] ) ? $l['to'] : '' ),
			'vis'   => in_array( isset( $l['vis'] ) ? $l['vis'] : '', array( 'all', 'in', 'out' ), true ) ? $l['vis'] : 'all',
		);
	}
	foreach ( (array) ( isset( $r['socials'] ) ? $r['socials'] : array() ) as $s ) {
		if ( ! is_array( $s ) || empty( $s['url'] ) ) { continue; }
		$out['socials'][] = array(
			'type' => in_array( isset( $s['type'] ) ? $s['type'] : '', $icons, true ) ? $s['type'] : 'website',
			'url'  => esc_url_raw( $s['url'], array( 'http', 'https', 'mailto', 'tel' ) ),
		);
	}
	return $out;
}
