<?php
/**
 * Theme header
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="wrap header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
			<span class="logo-mark"></span>
			<?php bloginfo( 'name' ); ?>
		</a>

		<nav class="main-nav" aria-label="Navigation principale">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-links',
				) );
			} else {
				echo '<div class="nav-links">';
				aleodata_default_menu();
				echo '</div>';
			}
			?>
		</nav>

		<div class="header-actions">
			<a href="#contact" class="btn-link">Nous contacter</a>
			<a href="#contact" class="btn-gradient">Démarrer</a>
		</div>

		<button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none">
				<path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			</svg>
		</button>
	</div>

	<div class="mobile-nav">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'mobile-nav-links',
			) );
		} else {
			echo '<div class="mobile-nav-links">';
			aleodata_default_menu();
			echo '</div>';
		}
		?>
		<a href="#contact" class="btn-gradient btn-block">Démarrer</a>
	</div>
</header>
