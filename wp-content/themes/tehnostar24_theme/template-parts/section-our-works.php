<?php
/**
 * Reusable "Наши работы" section.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

$works = array();
$video = '';

if ( isset( $homepage_works ) && is_array( $homepage_works ) ) {
	$works = $homepage_works;
} else {
	$works = tehnostar24_get_works( 3 );
}

if ( isset( $homepage_video ) && is_string( $homepage_video ) ) {
	$video = $homepage_video;
} else {
	foreach ( tehnostar24_get_works( -1 ) as $work_item ) {
		if ( ! empty( $work_item['video'] ) ) {
			$video = (string) $work_item['video'];
			break;
		}
	}
}
?>

<section class="our_works container">
	<h2 class="section_title">Наши работы</h2>

	<div class="our_works_row">
		<div class="our_works_part photos">
			<?php foreach ( $works as $work_item ) : ?>
				<div class="card">
					<div class="card__front photo_side">
						<a href="<?php echo esc_url( $work_item['image'] ); ?>" data-fancybox="gallery1" class="photo_card">
							<img src="<?php echo esc_url( $work_item['image'] ); ?>" alt="">
							<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/icon.svg" alt="" class="photo_icon">
						</a>
					</div>
					<div class="card__back photo_side">
						<div class="photo_card">
							<a href="<?php echo esc_url( $work_item['image'] ); ?>" data-fancybox="gallery1">
								<svg class="photo_icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M18.031 16.617L22.314 20.899L20.899 22.314L16.617 18.031C15.0237 19.3082 13.042 20.0029 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20.0029 13.042 19.3082 15.0237 18.031 16.617ZM16.025 15.875C17.2941 14.5699 18.0029 12.8204 18 11C18 7.132 14.867 4 11 4C7.132 4 4 7.132 4 11C4 14.867 7.132 18 11 18C12.8204 18.0029 14.5699 17.2941 15.875 16.025L16.025 15.875Z" fill="white"></path>
								</svg>
							</a>

							<div class="card__back_top">
								<h3 class="card__back_title"><?php echo esc_html( $work_item['title'] ); ?></h3>
							</div>

							<a href="<?php echo esc_url( $work_item['url'] ); ?>" class="card_back_link">Больше подобных</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<a href="<?php echo esc_url( home_url( '/nashi-raboty/' ) ); ?>" class="photo_card_link">
				<span>Больше работ в портфолио</span>
				<span>Перейти</span>
			</a>
		</div>

		<div class="our_works_part video">
			<?php if ( ! empty( $video ) ) : ?>
				<iframe width="100%" height="100%" src="<?php echo esc_url( $video ); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			<?php endif; ?>
		</div>
	</div>
</section>

