<?php
/**
 * Reusable banner section.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

$slides = array();

if ( isset( $homepage_slides ) && is_array( $homepage_slides ) ) {
	$slides = $homepage_slides;
} else {
	$slides = tehnostar24_get_banner_slides( 3 );
}
?>

<section class="banner_wrp">
	<div class="banner container">
		<div class="banner_desc">
			<h3 class="banner_title">С нами
				всё <span style="color: #3786FD;">легко!</span></h3>
			<h4 class="banner_subtitle">Производство и монтаж грузовых лифтов и подъёмников по всей России</h4>
			<div class="banner_bottom">
				<a href="<?php echo esc_url( home_url( '/katalog/' ) ); ?>" class="btn">Каталог продукции</a>
				<a data-fancybox="" href="#hidden_cons" class="section_link">Консультация</a>
			</div>
		</div>

		<div class="banner_slider_wrp">
			<div class="swiper banner_slider">
				<div class="swiper-wrapper">
					<?php foreach ( $slides as $slide ) : ?>
						<div class="swiper-slide banner_slide">
							<div class="banner_slide_inner">
								<div class="banner_slider_txt">
									<span>тип</span>
									<span><?php echo esc_html( $slide['type'] ); ?></span>
								</div>
								<div class="banner_slider_txt">
									<span>цена</span>
									<span><?php echo esc_html( $slide['price'] ); ?></span>
								</div>

								<a data-fancybox="" href="#hidden_cons" class="banner_slider_link">Заказать</a>
							</div>

							<?php if ( ! empty( $slide['image'] ) ) : ?>
								<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" class="banner_slide_img">
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="arr_group">
					<div class="swiper-button-next banner_arr banner_arr_nxt" tabindex="0" role="button" aria-label="Next slide">
						<svg width="51" height="8" viewBox="0 0 51 8" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M0.5 3.5C0.223858 3.5 0 3.72386 0 4C0 4.27614 0.223858 4.5 0.5 4.5V3.5ZM50.8536 4.35355C51.0488 4.15829 51.0488 3.84171 50.8536 3.64645L47.6716 0.464466C47.4763 0.269204 47.1597 0.269204 46.9645 0.464466C46.7692 0.659728 46.7692 0.976311 46.9645 1.17157L49.7929 4L46.9645 6.82843C46.7692 7.02369 46.7692 7.34027 46.9645 7.53553C47.1597 7.7308 47.4763 7.7308 47.6716 7.53553L50.8536 4.35355ZM0.5 4.5H50.5V3.5H0.5V4.5Z" fill="#CDE1FE"></path>
						</svg>
					</div>
					<div class="swiper-button-prev banner_arr banner_arr_prv" tabindex="0" role="button" aria-label="Previous slide">
						<svg width="52" height="8" viewBox="0 0 52 8" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M51 3.5C51.2761 3.5 51.5 3.72386 51.5 4C51.5 4.27614 51.2761 4.5 51 4.5V3.5ZM0.646446 4.35355C0.451183 4.15829 0.451183 3.84171 0.646446 3.64645L3.82843 0.464466C4.02369 0.269204 4.34027 0.269204 4.53553 0.464466C4.7308 0.659728 4.7308 0.976311 4.53553 1.17157L1.70711 4L4.53553 6.82843C4.7308 7.02369 4.7308 7.34027 4.53553 7.53553C4.34027 7.7308 4.02369 7.7308 3.82843 7.53553L0.646446 4.35355ZM51 4.5H1V3.5H51V4.5Z" fill="#CDE1FE"></path>
						</svg>
					</div>
				</div>

				<div class="swiper-pagination banner_pag"></div>
			</div>
		</div>
	</div>
</section>

