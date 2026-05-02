<?php
/**
 * Privacy policy page template.
 * Template Name: Политика конфиденциальности
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="main">
	<?php tehnostar24_render_breadcrumbs( 'Политика конфиденциальности' ); ?>

	<div class="page container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<h1 class="section_title"><?php the_title(); ?></h1>

				<div class="seo_txt">
					<?php the_content(); ?>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
