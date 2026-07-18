<?php
/**
 * Fallback template — used for the blog listing and any request
 * that doesn't match a more specific template.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="content-wrap">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<div class="muted"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="muted"><?php esc_html_e( 'Aucun contenu trouvé.', 'aleodata' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
