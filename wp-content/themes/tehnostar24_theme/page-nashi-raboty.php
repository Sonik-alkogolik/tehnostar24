<?php
/**
 * Page template for "Наши работы".
 * Template Name: Наши работы
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

$theme_uri = get_template_directory_uri();

$gallery_images = array();
$video_urls     = array();

/*
$all_works = tehnostar24_get_works( -1 );

foreach ( $all_works as $work_item ) {
	if ( ! empty( $work_item['images'] ) && is_array( $work_item['images'] ) ) {
		foreach ( $work_item['images'] as $work_image_url ) {
			if ( ! empty( $work_image_url ) ) {
				$gallery_images[] = (string) $work_image_url;
			}
		}
	} elseif ( ! empty( $work_item['image'] ) ) {
		$gallery_images[] = (string) $work_item['image'];
	}

	if ( ! empty( $work_item['video'] ) ) {
		$video_urls[] = (string) $work_item['video'];
	}
}

$gallery_images = array_values( array_unique( $gallery_images ) );
$video_urls     = array_values( array_unique( $video_urls ) );
*/

$gallery_ids = (string) get_post_meta( get_the_ID(), '_tehnostar24_works_page_gallery_ids', true );
$ids         = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $gallery_ids ) ) ) );
foreach ( $ids as $attachment_id ) {
	$image_url = wp_get_attachment_image_url( $attachment_id, 'full' );
	if ( ! empty( $image_url ) ) {
		$gallery_images[] = (string) $image_url;
	}
}

if ( function_exists( 'get_field' ) ) {
	$video_urls_raw = get_field( 'works_page_video_urls' );
	if ( is_string( $video_urls_raw ) && '' !== trim( $video_urls_raw ) ) {
		$video_lines = preg_split( '/\r\n|\r|\n/', $video_urls_raw );
		if ( is_array( $video_lines ) ) {
			foreach ( $video_lines as $video_line ) {
				$video_url = trim( (string) $video_line );
				if ( '' !== $video_url ) {
					$video_urls[] = $video_url;
				}
			}
		}
	}
}

$gallery_images = array_values( array_unique( $gallery_images ) );
$video_urls     = array_values( array_unique( $video_urls ) );
?>

<main class="main">
	<?php tehnostar24_render_breadcrumbs( get_the_title() ); ?>

	<div class="page container" style="margin-bottom: 90px;">
		<h1 class="section_title">Наши работы</h1>
		<div class="our_works_grid">
			<?php if ( ! empty( $gallery_images ) ) : ?>
				<?php foreach ( $gallery_images as $image_url ) : ?>
					<a href="<?php echo esc_url( $image_url ); ?>" data-fancybox="gallery1" class="photo_card">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="">
						<svg class="photo_icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M18.031 16.617L22.314 20.899L20.899 22.314L16.617 18.031C15.0237 19.3082 13.042 20.0029 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20.0029 13.042 19.3082 15.0237 18.031 16.617ZM16.025 15.875C17.2941 14.5699 18.0029 12.8204 18 11C18 7.132 14.867 4 11 4C7.132 4 4 7.132 4 11C4 14.867 7.132 18 11 18C12.8204 18.0029 14.5699 17.2941 15.875 16.025L16.025 15.875Z" fill="white"></path>
						</svg>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<div class="video_grid">
			<?php if ( ! empty( $video_urls ) ) : ?>
				<?php foreach ( $video_urls as $video_url ) : ?>
					<div class="video">
						<iframe width="100%" height="100%" src="<?php echo esc_url( $video_url ); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/section', 'safety' ); ?>

	<?php get_template_part( 'template-parts/section', 'partners' ); ?>

	<?php get_template_part( 'template-parts/section', 'form' ); ?>

	<?php get_template_part( 'template-parts/section', 'contacts' ); ?>
</main>

<?php
get_footer();
