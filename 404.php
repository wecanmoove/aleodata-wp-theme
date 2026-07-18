<?php
/**
 * 404 template
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="content-wrap" style="text-align:center;">
	<h1>404</h1>
	<p class="muted"><?php esc_html_e( "Cette page n'existe pas ou plus.", 'aleodata' ); ?></p>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-gradient"><?php esc_html_e( "Retour à l'accueil", 'aleodata' ); ?></a></p>
</main>

<?php get_footer(); ?>
