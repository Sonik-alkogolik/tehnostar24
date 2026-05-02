<?php
/**
 * Contacts page template.
 * Template Name: Контакты
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_content = trim( (string) get_post_field( 'post_content', get_the_ID() ) );

$blog_posts = tehnostar24_get_latest_blog_posts( 2 );
?>

<main class="main">
	<?php tehnostar24_render_breadcrumbs( get_the_title() ); ?>

	<div class="page container">
		<h1 class="section_title">Контакты</h1>
		<div class="page_block">
			<div class="text_content kontakty">
				<?php if ( ! empty( $page_content ) ) : ?>
					<?php echo wp_kses_post( apply_filters( 'the_content', $page_content ) ); ?>
				<?php else : ?>
					<p><strong>Адрес головного предприятия:</strong> г. Москва, 1-й Иртышский проезд, д. 10, стр. 5</p>
					<p>Телефон: <a rel="nofollow" href="tel:+74951628505">8 (495) 162-85-05</a></p>
					<p>E-mail: <a class="cs-sidebar-contacts__email" title="tehnostarzakaz@mail.ru" rel="nofollow" href="mailto:tehnostarzakaz@mail.ru">tehnostarzakaz@mail.ru</a></p>
					<p><strong>ГРАФИК РАБОТЫ</strong></p>
					<p>Понедельник-Воскресенье</p>
					<p>08:00-20:00</p>
				<?php endif; ?>
			</div>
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


