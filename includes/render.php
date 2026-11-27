<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ddgb_defaults() {
	return array(
		'name' => '', 'bio' => '', 'avatar' => '', 'theme' => 'aurora', 'mode' => 'auto',
		'qr' => true, 'links' => array(), 'socials' => array(),
	);
}
function ddgb_get_data( $post_id ) {
	$raw = get_post_meta( $post_id, '_ddgb', true );
	$d   = is_array( $raw ) ? $raw : array();
	return wp_parse_args( $d, ddgb_defaults() );
}
/** Is this link visible right now for the current visitor? */
function ddgb_link_visible( $l ) {
	if ( empty( $l['on'] ) ) { return false; }
	$now = current_time( 'timestamp' );
	if ( ! empty( $l['from'] ) && strtotime( $l['from'] ) > $now ) { return false; }
	if ( ! empty( $l['to'] ) && strtotime( $l['to'] . ' 23:59:59' ) < $now ) { return false; }
	$v = isset( $l['vis'] ) ? $l['vis'] : 'all';
	if ( 'in' === $v && ! is_user_logged_in() ) { return false; }
	if ( 'out' === $v && is_user_logged_in() ) { return false; }
	return true;
}
function ddgb_enqueue() {
	wp_enqueue_style( 'ddgb', DDGB_URL . 'assets/bio.css', array(), DDGB_VER );
	wp_enqueue_script( 'ddgb-qr', DDGB_URL . 'assets/vendor/qrcode.js', array(), '2.0.4', true );
	wp_enqueue_script( 'ddgb', DDGB_URL . 'assets/bio.js', array( 'ddgb-qr' ), DDGB_VER, true );
}
function ddgb_render( $post_id, $standalone = true ) {
	$post = get_post( $post_id );
	if ( ! $post || 'ddgb_page' !== $post->post_type || 'publish' !== $post->post_status && ! current_user_can( 'edit_post', $post_id ) ) { return ''; }
	$d = ddgb_get_data( $post_id );
	if ( ! $standalone ) { ddgb_enqueue(); }
	$url = get_permalink( $post_id );
	ob_start(); ?>
	<div class="ddgb ddg ddg-<?php echo esc_attr( 'auto' === $d['mode'] ? 'auto' : $d['mode'] ); ?>" data-theme="<?php echo esc_attr( $d['theme'] ); ?>" data-url="<?php echo esc_url( $url ); ?>">
		<div class="ddgb-bg" aria-hidden="true"><i></i><i></i><i></i></div>
		<main class="ddgb-wrap">
			<div class="ddg-card ddgb-card">
				<button type="button" class="ddgb-mode ddg-btn" aria-label="<?php esc_attr_e( 'Toggle light and dark', 'dd-glass-bio' ); ?>">◐</button>
				<?php if ( $d['avatar'] ) : ?><img class="ddgb-avatar" src="<?php echo esc_url( $d['avatar'] ); ?>" alt="<?php echo esc_attr( $d['name'] ); ?>" width="104" height="104"><?php endif; ?>
				<h1 class="ddgb-name"><?php echo esc_html( $d['name'] ? $d['name'] : $post->post_title ); ?></h1>
				<?php if ( $d['bio'] ) : ?><p class="ddgb-bio"><?php echo nl2br( esc_html( $d['bio'] ) ); ?></p><?php endif; ?>
				<?php if ( $d['socials'] ) : ?>
				<ul class="ddgb-socials">
					<?php foreach ( $d['socials'] as $s ) : if ( empty( $s['url'] ) ) { continue; } ?>
					<li><a class="ddg-btn" href="<?php echo esc_url( $s['url'] ); ?>" rel="noopener me" target="_blank" aria-label="<?php echo esc_attr( $s['type'] ); ?>"><?php echo ddgb_icon_svg( $s['type'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
				<ul class="ddgb-links">
					<?php foreach ( $d['links'] as $l ) : if ( ! ddgb_link_visible( $l ) || empty( $l['url'] ) ) { continue; } ?>
					<li><a class="ddgb-link" href="<?php echo esc_url( $l['url'] ); ?>" rel="noopener" target="_blank"><?php echo ddgb_icon_svg( isset( $l['icon'] ) ? $l['icon'] : 'website' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $l['title'] ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
				<?php if ( $d['qr'] ) : ?>
				<div class="ddgb-share"><button type="button" class="ddg-btn ddgb-qrbtn" aria-expanded="false"><?php esc_html_e( 'QR code', 'dd-glass-bio' ); ?></button> <button type="button" class="ddg-btn ddgb-copy"><?php esc_html_e( 'Copy link', 'dd-glass-bio' ); ?></button>
					<div class="ddgb-qr" hidden></div></div>
				<?php endif; ?>
			</div>
		</main>
	</div>
	<?php
	return ob_get_clean();
}
