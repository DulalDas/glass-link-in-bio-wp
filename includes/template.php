<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
ddgb_enqueue();
$id = get_queried_object_id();
$d  = ddgb_get_data( $id );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo esc_html( $d['name'] ? $d['name'] : get_the_title( $id ) ); ?></title>
<meta name="description" content="<?php echo esc_attr( wp_trim_words( $d['bio'], 30 ) ); ?>">
<?php if ( $d['avatar'] ) : ?><meta property="og:image" content="<?php echo esc_url( $d['avatar'] ); ?>"><?php endif; ?>
<meta property="og:title" content="<?php echo esc_attr( $d['name'] ? $d['name'] : get_the_title( $id ) ); ?>">
<?php wp_head(); ?>
</head>
<body class="ddgb-body">
<?php echo ddgb_render( $id, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php wp_footer(); ?>
</body>
</html>
