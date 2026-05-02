<?php
/**
 * Front page template.
 *
 * Template Name: Главная
 *
 * @package tehnostar24
 */

get_header();

$homepage_blog_posts = tehnostar24_get_latest_blog_posts( 3 );
$homepage_products   = tehnostar24_get_products( 6 );
$homepage_works      = tehnostar24_get_works( 3 );
$homepage_slides     = tehnostar24_get_banner_slides( 3 );
$homepage_video      = '';

foreach ( tehnostar24_get_works( -1 ) as $work_item ) {
	if ( empty( $homepage_video ) && ! empty( $work_item['video'] ) ) {
		$homepage_video = $work_item['video'];
	}
}
?>
<main class="main">
	<?php get_template_part( 'template-parts/section', 'banner' ); ?>
	<?php get_template_part( 'template-parts/section', 'coop' ); ?>
	<?php get_template_part( 'template-parts/section', 'catalog' ); ?>
	<?php get_template_part( 'template-parts/section', 'services' ); ?>
	<?php get_template_part( 'template-parts/section', 'safety' ); ?>
	<?php get_template_part( 'template-parts/section', 'partners' ); ?>
	<?php get_template_part( 'template-parts/section', 'our-works' ); ?>
	<?php get_template_part( 'template-parts/section', 'form' ); ?>
	<?php get_template_part( 'template-parts/section', 'blog' ); ?>
	<?php get_template_part( 'template-parts/section', 'geography' ); ?>
	<?php get_template_part( 'template-parts/section', 'about-us' ); ?>
	<?php get_template_part( 'template-parts/section', 'seo-block' ); ?>
	<?php get_template_part( 'template-parts/section', 'contacts' ); ?>
</main>

<?php
get_footer();





