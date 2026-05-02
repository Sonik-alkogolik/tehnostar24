<?php
/**
 * Services page template.
 * Template Name: Услуги
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

$services = function_exists( 'tehnostar24_get_services' ) ? tehnostar24_get_services( -1 ) : array();
?>

<main class="main">
	<?php tehnostar24_render_breadcrumbs( get_the_title() ); ?>

	<div class="page container" style="margin-bottom: 82px">
		<h1 class="section_title">Услуги</h1>
		<div class="services_row">
			<?php foreach ( $services as $service ) : ?>
				<div class="card">
					<div class="card__front" style="background-image: url('<?php echo esc_url( $service['image'] ); ?>');">
						<div class="gradient"></div>
						<h3 class="card_title"><?php echo esc_html( $service['title'] ); ?></h3>
					</div>
					<div class="card__back">
						<div class="card__back_top">
							<h3 class="card__back_title"><?php echo esc_html( $service['title'] ); ?></h3>
							<p class="card__back_txt"><?php echo esc_html( $service['description'] ); ?></p>
						</div>
						<a href="<?php echo esc_url( $service['url'] ); ?>" class="card_back_link">Подробнее об услуге</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</main>

<?php
get_footer();
