<?php
/**
 * Reusable blog section.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

$blog_posts = array();

if ( isset( $homepage_blog_posts ) && is_array( $homepage_blog_posts ) ) {
	$blog_posts = $homepage_blog_posts;
} else {
	$blog_posts = tehnostar24_get_latest_blog_posts( 3 );
}
?>

<section class="blog container">
	<div class="section_header">
		<h2 class="section_title">Блог компании</h2>
		<a href="<?php echo esc_url( tehnostar24_get_blog_archive_url() ); ?>" class="section_link">Все статьи</a>
	</div>

	<div class="swiper blog_slider swiper-initialized swiper-horizontal swiper-backface-hidden">
		<div class="swiper-wrapper" aria-live="polite">
			<?php foreach ( $blog_posts as $blog_post ) : ?>
				<div class="swiper-slide blog_slide" style="margin-right: 30px;">
					<div class="blog_card">
						<h4 class="blog_title"><?php echo esc_html( get_the_title( $blog_post ) ); ?></h4>
						<div class="blog_inner">
							<div class="blog_txt"><?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', $blog_post->ID ) ) ); ?></div>
							<a href="<?php echo esc_url( get_permalink( $blog_post ) ); ?>" class="blog_link">Читать статью</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

