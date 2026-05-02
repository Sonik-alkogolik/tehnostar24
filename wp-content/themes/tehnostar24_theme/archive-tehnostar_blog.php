<?php
/**
 * Blog archive template.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="main">
	<div class="breadcrumbs container">
	<?php if ( function_exists( 'yoast_breadcrumb' ) ) { yoast_breadcrumb( '<div class="breadcrumbs_inner">', '</div>' ); } ?>
</div>


	<div class="page container" style="margin-bottom: 82px;">
		<h1 class="section_title">Блог</h1>

		<div class="blog_row">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="swiper-slide blog_slide">
						<div class="blog_card">
							<h4 class="blog_title"><?php the_title(); ?></h4>
							<div class="blog_inner">
								<div class="blog_txt">
									<?php echo wp_kses_post( apply_filters( 'the_content', get_the_content() ) ); ?>
								</div>

								<a href="<?php the_permalink(); ?>" class="blog_link">Читать статью</a>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/section', 'safety' ); ?>
	<?php get_template_part( 'template-parts/section', 'partners' ); ?>
	<?php get_template_part( 'template-parts/section', 'our-works' ); ?>
	<?php get_template_part( 'template-parts/section', 'form' ); ?>
	<?php get_template_part( 'template-parts/section', 'seo-block' ); ?>
	<?php get_template_part( 'template-parts/section', 'contacts' ); ?>
</main>

<?php
get_footer();

