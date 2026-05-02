<?php
/**
 * Single template for "Наши работы".
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

$theme_uri = get_template_directory_uri();

while ( have_posts() ) :
	the_post();

	$work_id    = get_the_ID();
	$work_title = get_the_title();
	$work_video = function_exists( 'get_field' ) ? (string) get_field( 'work_video_url', $work_id ) : '';
	$work_gallery_ids   = (string) get_post_meta( $work_id, '_tehnostar24_work_gallery_ids', true );
	$work_images        = array();
	$featured_image     = get_the_post_thumbnail_url( $work_id, 'full' );

	if ( '' !== $work_gallery_ids ) {
		$ids = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $work_gallery_ids ) ) ) );
		foreach ( $ids as $attachment_id ) {
			$attachment_url = wp_get_attachment_image_url( $attachment_id, 'full' );
			if ( ! empty( $attachment_url ) ) {
				$work_images[] = (string) $attachment_url;
			}
		}
	}

	if ( empty( $work_images ) && ! empty( $featured_image ) ) {
		$work_images[] = (string) $featured_image;
	}
	?>

	<main class="main padding">
		<div class="breadcrumbs container">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a>
			<a class="infolink" href="<?php echo esc_url( home_url( '/nashi-raboty/' ) ); ?>">Наши работы</a>
			<a class="infolink infolink_last" style="cursor:pointer;"><?php echo esc_html( $work_title ); ?></a>
		</div>

		<div class="page container" style="margin-bottom: 90px;">
			<h1 class="section_title"><?php echo esc_html( $work_title ); ?></h1>

			<div class="our_works_grid">
				<?php foreach ( $work_images as $image_url ) : ?>
					<a href="<?php echo esc_url( $image_url ); ?>" data-fancybox="gallery1" class="photo_card">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="">
						<img src="<?php echo esc_url( $theme_uri ); ?>/img/icon.svg" alt="" class="photo_icon">
					</a>
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $work_video ) ) : ?>
				<div class="video_grid">
					<div class="video">
						<iframe width="100%" height="100%" src="<?php echo esc_url( $work_video ); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
					</div>
				</div>
			<?php endif; ?>
		</div>

			<?php get_template_part( 'template-parts/section', 'safety' ); ?>

			<?php get_template_part( 'template-parts/section', 'partners' ); ?>

			<?php get_template_part( 'template-parts/section', 'form' ); ?>

			<?php get_template_part( 'template-parts/section', 'contacts' ); ?>
	</main>

	<?php
endwhile;

get_footer();

