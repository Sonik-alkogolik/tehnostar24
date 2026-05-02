<?php
/**
 * About page template.
 * Template Name: О компании
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_content   = trim( (string) get_post_field( 'post_content', get_the_ID() ) );
$page_image_url = function_exists( 'get_field' ) ? tehnostar24_resolve_image_url( get_field( 'page_main_image' ) ) : '';

$blog_posts = tehnostar24_get_latest_blog_posts( 2 );
?>

<main class="main">
	<?php tehnostar24_render_breadcrumbs( get_the_title() ); ?>

	<div class="page container">
		<h1 class="section_title">О компании</h1>
		<div class="page_block">
			<div class="text_content o-kompany">
				<?php if ( ! empty( $page_content ) ) : ?>
					<?php echo wp_kses_post( apply_filters( 'the_content', $page_content ) ); ?>
				<?php else : ?>
					
				<?php endif; ?>
			</div>
			<img class="page_img" src="<?php echo esc_url( ! empty( $page_image_url ) ? $page_image_url : get_template_directory_uri() . '/img/1651225511.jpg' ); ?>" alt="О компании">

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


