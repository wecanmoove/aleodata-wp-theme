<?php
/**
 * Theme footer
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-col">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
				<span class="logo-mark"></span>
				<?php bloginfo( 'name' ); ?>
			</a>
			<p class="muted">
				Agence IA &amp; développement sur mesure.<br />
				<a href="mailto:contact@aleodata.com">contact@aleodata.com</a>
			</p>
		</div>

		<div class="footer-col">
			<h4>Services</h4>
			<ul>
				<li><a href="#services">Agents IA</a></li>
				<li><a href="#services">Apps Web</a></li>
				<li><a href="#services">Intégrations</a></li>
				<li><a href="#services">Automatisation</a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h4>Ressources</h4>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
				<li><a href="#">Documentation</a></li>
				<li><a href="#">Cas d'usage</a></li>
				<li><a href="#">FAQ</a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h4>Légal</h4>
			<ul>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'items_wrap'     => '%3$s',
					) );
				} else {
					echo '<li><a href="#">Conditions d\'utilisation</a></li>';
					echo '<li><a href="#">Confidentialité</a></li>';
					echo '<li><a href="#">Accessibilité</a></li>';
				}
				?>
			</ul>
		</div>
	</div>

	<p class="footer-bottom wrap">
		&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Tous droits réservés.
	</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
