<?php
/**
 * Delivery and payment page template.
 * Template Name: Доставка и оплата
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_image_url = '';
if ( function_exists( 'get_field' ) ) {
	$page_image_url = tehnostar24_resolve_image_url( get_field( 'delivery_page_image' ) );
	if ( '' === $page_image_url ) {
		$page_image_url = tehnostar24_resolve_image_url( get_field( 'page_main_image' ) );
	}
}
?>

<main class="main">
	<?php tehnostar24_render_breadcrumbs( get_the_title() ); ?>

	<div class="page container">
		<h1 class="section_title"><?php the_title(); ?></h1>
		<div class="page_block">
			<div class="text_content">
				<?php the_content(); ?>
			</div>
			<?php if ( ! empty( $page_image_url ) ) : ?>
				<img class="page_img" src="<?php echo esc_url( $page_image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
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
get_footer();
