<?php
/**
 * Single template for blog post type.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$blog_id      = get_the_ID();
	$blog_title   = get_the_title();
	$blog_image   = get_the_post_thumbnail_url( $blog_id, 'full' );
	?>

	<main class="main">
		<?php tehnostar24_render_breadcrumbs( $blog_title ); ?>

		<div class="page container blog-single">
			<h1 class="section_title blog-single__title"><?php echo esc_html( $blog_title ); ?></h1>

			<div class="page_block blog-single__block">
				<div class="text_content blog-single__text">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $blog_image ) ) : ?>
					<img class="page_img blog-single__image" src="<?php echo esc_url( $blog_image ); ?>" alt="<?php echo esc_attr( $blog_title ); ?>">
				<?php endif; ?>
			</div>
		</div>

		<?php get_template_part( 'template-parts/section', 'safety' ); ?>
		<?php get_template_part( 'template-parts/section', 'partners' ); ?>
		<?php get_template_part( 'template-parts/section', 'our-works' ); ?>
		<?php get_template_part( 'template-parts/section', 'form' ); ?>
		<?php get_template_part( 'template-parts/section', 'blog' ); ?>
		<?php get_template_part( 'template-parts/section', 'geography' ); ?>
		<?php get_template_part( 'template-parts/section', 'contacts' ); ?>
	</main>

	<?php
endwhile;

get_footer();
