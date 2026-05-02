<?php
/**
 * Single template for service post type.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$service_id    = get_the_ID();
	$service_title = get_the_title();
	$service_image = get_the_post_thumbnail_url( $service_id, 'full' );
	?>

	<main class="main">
		<?php tehnostar24_render_breadcrumbs( $service_title ); ?>

		<div class="page container">
			<h1 class="section_title"><?php echo esc_html( $service_title ); ?></h1>
			<div class="page_block">
				<div class="text_content">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $service_image ) ) : ?>
					<img class="page_img" src="<?php echo esc_url( $service_image ); ?>" alt="<?php echo esc_attr( $service_title ); ?>">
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

