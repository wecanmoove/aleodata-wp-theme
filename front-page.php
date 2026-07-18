<?php
/**
 * Front page template — assembles the one-page agency site.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/process' );
get_template_part( 'template-parts/cta' );

get_footer();
