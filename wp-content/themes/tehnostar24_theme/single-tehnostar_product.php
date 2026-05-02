<?php
/**
 * Single template for product post type.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$product_id    = get_the_ID();
	$product_title = get_the_title();

	$product_price = function_exists( 'get_field' ) ? get_field( 'product_price', $product_id ) : get_post_meta( $product_id, 'product_price', true );
	$product_video = function_exists( 'get_field' ) ? get_field( 'product_video_url', $product_id ) : get_post_meta( $product_id, 'product_video_url', true );

	$specs_title = function_exists( 'get_field' ) ? get_field( 'specs_title', $product_id ) : '';
	$specs_intro = function_exists( 'get_field' ) ? get_field( 'specs_intro', $product_id ) : '';

	$spec_fields = array(
		// Универсальный набор характеристик (показываем только заполненные поля).
		'spec_load_capacity'        => 'Грузоподъёмность (M)',
		'spec_platform_length'      => 'Длина платформы (A)',
		'spec_platform_depth'       => 'Глубина платформы (B)',
		'spec_lift_height'          => 'Высота подъёма (H)',
		'spec_lift_speed'           => 'Скорость подъёма',
		'spec_voltage'              => 'Напряжение',
		'spec_cargo_weight'         => 'Вес груза, кг',
		'spec_cargo_volume'         => 'Объем груза, м³',
		'spec_skip_speed'           => 'Скорость движения СКИП, м/с',
		'spec_skip_lift_height'     => 'Высота подъема, м',
		'spec_tilt_angle'           => 'Угол наклона к горизонту, градус',
		'spec_work_temperature'     => 'Рабочая температура, C°',
		'spec_material_density'     => 'Средняя плотность материала, кг/м³',
		'spec_lift_dimensions'      => 'Размеры подъемника',
		'spec_installation_options' => 'Варианты установки',
		'spec_single_platform_width' => 'Ширина одной платформы (В)',
		'spec_stairwell_height'      => 'Высота лестничного пролёта (Н)',
		'spec_stairwell_length'      => 'Длина лестничного пролёта (с)',
		'spec_max_dimensions'        => 'Максимальные размеры',
		'spec_platform_size'         => 'Размер платформы',
	);

	$specs = array();
	foreach ( $spec_fields as $spec_key => $spec_label ) {
		$spec_value = function_exists( 'get_field' ) ? get_field( $spec_key, $product_id ) : get_post_meta( $product_id, $spec_key, true );
		if ( ! empty( $spec_value ) ) {
			$specs[] = array(
				'label' => $spec_label,
				'value' => $spec_value,
			);
		}
	}

	$gallery_items    = array();
	$seen_image_urls  = array();
	$add_gallery_item = static function ( $type, $url ) use ( &$gallery_items, &$seen_image_urls ) {
		$url = is_string( $url ) ? trim( $url ) : '';
		if ( '' === $url ) {
			return;
		}

		if ( 'image' === $type ) {
			if ( isset( $seen_image_urls[ $url ] ) ) {
				return;
			}
			$seen_image_urls[ $url ] = true;
		}

		$gallery_items[] = array(
			'type' => $type,
			'url'  => $url,
		);
	};

	$main_image_url = function_exists( 'tehnostar24_get_product_image_url' ) ? tehnostar24_get_product_image_url( $product_id ) : get_the_post_thumbnail_url( $product_id, 'full' );
	$add_gallery_item( 'image', $main_image_url );

	if ( ! empty( $product_video ) ) {
		$add_gallery_item( 'video', $product_video );
	}

	// Product gallery managed in admin meta box.
	$product_gallery_ids_meta = (string) get_post_meta( $product_id, '_tehnostar24_product_gallery_ids', true );
	$product_gallery_ids      = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $product_gallery_ids_meta ) ) ) );
	if ( ! empty( $product_gallery_ids ) ) {
		foreach ( $product_gallery_ids as $attachment_id ) {
			$gallery_url = wp_get_attachment_image_url( (int) $attachment_id, 'full' );
			$add_gallery_item( 'image', $gallery_url );
		}
	}

	if ( empty( $product_gallery_ids ) ) {
		$product_gallery = function_exists( 'get_field' ) ? get_field( 'product_gallery', $product_id ) : array();
		if ( is_array( $product_gallery ) && ! empty( $product_gallery ) ) {
			foreach ( $product_gallery as $gallery_image ) {
				$gallery_url = function_exists( 'tehnostar24_resolve_image_url' ) ? tehnostar24_resolve_image_url( $gallery_image ) : '';
				$add_gallery_item( 'image', $gallery_url );
			}
		}

		$product_gallery_urls = function_exists( 'get_field' ) ? get_field( 'product_gallery_urls', $product_id ) : '';
		if ( ! empty( $product_gallery_urls ) && is_string( $product_gallery_urls ) ) {
			$urls = preg_split( '/\r\n|\r|\n/', $product_gallery_urls );
			if ( is_array( $urls ) ) {
				foreach ( $urls as $url ) {
					$url = trim( $url );
					$add_gallery_item( 'image', $url );
				}
			}
		}
	}

	if ( empty( $gallery_items ) ) {
		$thumb = get_the_post_thumbnail_url( $product_id, 'full' );
		$add_gallery_item( 'image', $thumb );
	}

	$other_products = tehnostar24_get_products( -1 );
	$other_products = array_values(
		array_filter(
			$other_products,
			static function ( $item ) use ( $product_id ) {
				return isset( $item['id'] ) && (int) $item['id'] !== (int) $product_id;
			}
		)
	);
	$other_products = array_slice( $other_products, 0, 6 );
	?>

	<main class="main product-single-page">
		<div class="breadcrumbs container">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a>
			<a class="infolink" href="<?php echo esc_url( home_url( '/katalog/' ) ); ?>">Каталог</a>
			<a class="infolink infolink_last" style="cursor:pointer;"><?php echo esc_html( $product_title ); ?></a>
		</div>

		<div class="page container">
			<div class="product_header">
				<h1 class="section_title" id="product_title"><?php echo esc_html( $product_title ); ?></h1>
				<div class="product_header_inner">
					<?php if ( ! empty( $product_price ) ) : ?>
						<span class="product_price"><?php echo esc_html( $product_price ); ?></span>
					<?php endif; ?>
					<a class="btn product_btn" id="btn">Заказать</a>
				</div>
			</div>

			<div class="product_block new_product_block">
				<div class="product_imgs new_wrapper">
					<div class="product_main_slider_wrapper">
						<div class="swiper-pagination"></div>
						<div class="product_media_slider swiper">
							<div class="swiper-wrapper">
								<?php foreach ( $gallery_items as $gallery_item ) : ?>
									<div class="swiper-slide">
										<?php if ( 'video' === $gallery_item['type'] ) : ?>
											<div class="produc_main_slide">
												<iframe width="100%" height="100%" src="<?php echo esc_url( $gallery_item['url'] ); ?>" title="Видео товара" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											</div>
										<?php else : ?>
											<a href="<?php echo esc_url( $gallery_item['url'] ); ?>" data-fancybox="product-gallery" class="produc_main_slide">
												<img src="<?php echo esc_url( $gallery_item['url'] ); ?>" alt="<?php echo esc_attr( $product_title ); ?>">
											</a>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="produtct_thumbs_wrapper">
						<div class="gallery-thumbs swiper">
							<div class="swiper-wrapper">
								<?php foreach ( $gallery_items as $gallery_item ) : ?>
									<div class="swiper-slide">
										<div class="product_thumb_slide">
											<?php if ( 'video' === $gallery_item['type'] ) : ?>
												<iframe width="100%" height="100%" src="<?php echo esc_url( $gallery_item['url'] ); ?>" title="Превью видео" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
											<?php else : ?>
												<img src="<?php echo esc_url( $gallery_item['url'] ); ?>" alt="<?php echo esc_attr( $product_title ); ?>">
											<?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>

				<div class="product_desc">
					<?php if ( ! empty( $specs ) || ! empty( $specs_intro ) ) : ?>
						<div class="product_list_of">
							<div class="product_list_of_title"><?php echo esc_html( ! empty( $specs_title ) ? $specs_title : 'Технические характеристики' ); ?></div>
							<?php if ( ! empty( $specs_intro ) ) : ?>
								<h3><?php echo esc_html( $specs_intro ); ?></h3>
							<?php endif; ?>

							<?php if ( ! empty( $specs ) ) : ?>
								<ul>
									<?php foreach ( $specs as $spec_item ) : ?>
										<?php
										$spec_value_output = trim( (string) $spec_item['value'] );
										if ( '' !== $spec_value_output && ! preg_match( '/;\s*$/u', $spec_value_output ) ) {
											$spec_value_output .= ';';
										}
										?>
										<li>
											<p><?php echo esc_html( $spec_item['label'] ); ?></p>
											<p><?php echo esc_html( $spec_value_output ); ?></p>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="product_content">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</div>

		<section class="contacts_and_form_section">
			<div class="container">
				<div class="form_block">
					<h5 class="form_title">Нужна консультация?</h5>
					<h6 class="form_subtitle">Заполните форму, и мы свяжемся с Вами в ближайшее время</h6>
					<div id="formus3"></div>
				</div>
				<div class="contacts_block">
					<span class="contacts_title">Контакты</span>
					<div class="contacts_row"><span>г. Москва, 1-й Иртышский проезд, д. 10, стр. 5</span></div>
					<div class="contacts_row"><span>ежедневно, 8.00 - 20.00</span></div>
					<a href="tel:+74951628505" class="contacts_row"><span>8 495 162 85 05</span></a>
					<a href="mailto:tehnostarzakaz@mail.ru" class="contacts_row"><span>tehnostarzakaz@mail.ru</span></a>
					<a data-fancybox="" href="#hidden_cons" class="contacts_link">Заказать звонок</a>
				</div>
			</div>
		</section>

		<?php if ( ! empty( $other_products ) ) : ?>
			<section class="catalog container">
				<div style="margin-bottom:20px" class="section_header">
					<h2 class="section_title">Другие подъемники</h2>
					<a href="<?php echo esc_url( home_url( '/katalog/' ) ); ?>" class="section_link">Смотреть всё</a>
				</div>
				<div class="scroll_icon_wrapper">
                        <div class="t915__scroll-icon-wrapper">
                          <!--?xml version="1.0" encoding="UTF-8"?-->
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 300" height="42" width="42">
                            <rect class="tooltip-horizontal-scroll-icon_card" x="480" width="200" height="200" rx="5" fill="rgba(0,255,255,0.2)"></rect>
                            <rect class="tooltip-horizontal-scroll-icon_card" y="0" width="200" height="200" rx="5" fill="rgba(255,255,255,0.2)"></rect>
                            <rect class="tooltip-horizontal-scroll-icon_card" x="240" width="200" height="200" rx="5" fill="rgba(255,255,255,0.5)"></rect>
                            <path class="tooltip-horizontal-scroll-icon_hand" d="M78.9579 285.7C78.9579 285.7 37.8579 212.5 20.5579 180.8C-2.44209 138.6 -6.2422 120.8 9.6579 112C19.5579 106.5 33.2579 108.8 41.6579 123.4L61.2579 154.6V32.3C61.2579 32.3 60.0579 0 83.0579 0C107.558 0 105.458 32.3 105.458 32.3V91.7C105.458 91.7 118.358 82.4 133.458 86.6C141.158 88.7 150.158 92.4 154.958 104.6C154.958 104.6 185.658 89.7 200.958 121.4C200.958 121.4 236.358 114.4 236.358 151.1C236.358 187.8 192.158 285.7 192.158 285.7H78.9579Z" fill="rgba(46, 49, 70, 1)"></path>
                            <style>
                              .tooltip-horizontal-scroll-icon_hand {
                                animation: tooltip-horizontal-scroll-icon_anim-scroll-hand 2s infinite;
                              }
                              .tooltip-horizontal-scroll-icon_card {
                                animation: tooltip-horizontal-scroll-icon_anim-scroll-card 2s infinite;
                              }
                              @keyframes tooltip-horizontal-scroll-icon_anim-scroll-hand {
                                0% {
                                  transform: translateX(80px) scale(1);
                                  opacity: 0;
                                }
                                10% {
                                  transform: translateX(80px) scale(1);
                                  opacity: 1;
                                }
                                20%,
                                60% {
                                  transform: translateX(175px) scale(0.6);
                                  opacity: 1;
                                }
                                80% {
                                  transform: translateX(5px) scale(0.6);
                                  opacity: 1;
                                }
                                to {
                                  transform: translateX(5px) scale(0.6);
                                  opacity: 0;
                                }
                              }
                              @keyframes tooltip-horizontal-scroll-icon_anim-scroll-card {
                                0%,
                                60% {
                                  transform: translateX(0);
                                }
                                80%,
                                to {
                                  transform: translateX(-240px);
                                }
                              }
                            </style>
                          </svg>
                        </div>
                        </div>
				<div class="swiper catalog_slider">
					<div class="swiper-wrapper">
						<?php foreach ( $other_products as $item ) : ?>
							<div class="swiper-slide catalog_slide" style="margin-right: 30px;">
								<div class="catalog_card">
									<div class="catalog_card_inner">
										<div class="catalog_card_top">
											<?php if ( ! empty( $item['video'] ) ) : ?>
												<a class="video_btn" data-fancybox="" href="<?php echo esc_url( $item['video'] ); ?>" data-width="600" data-height="300">
													<span>Видео</span>
												</a>
											<?php else : ?>
												<a class="video_btn" data-fancybox="" href="" data-width="600" data-height="300" style="visibility:hidden;"><span>Видео</span></a>
											<?php endif; ?>

											<?php if ( ! empty( $item['image'] ) ) : ?>
												<a href="<?php echo esc_url( $item['image'] ); ?>" data-fancybox="other-products" class="pic_btn"></a>
											<?php endif; ?>
										</div>
										<a href="<?php echo esc_url( $item['url'] ); ?>">
											<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" class="catalog_img">
										</a>
										<a href="<?php echo esc_url( $item['url'] ); ?>" class="catalog_title"><?php echo esc_html( $item['title'] ); ?></a>
									</div>
									<div class="catalog_card_bottom">
										<span class="catalog_price"><?php echo esc_html( $item['price'] ); ?></span>
										<a href="<?php echo esc_url( $item['url'] ); ?>" class="catalog_link">Подробнее</a>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>

	<?php
endwhile;

get_footer();
