<?php
/**
 * tehnostar24 functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package tehnostar24
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function tehnostar24_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on tehnostar24, use a find and replace
		* to change 'tehnostar24' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'tehnostar24', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in multiple locations.
	register_nav_menus(
		array(
			'menu-1'               => esc_html__( 'Primary', 'tehnostar24' ),
			'header_nav_menu'      => esc_html__( 'Header Navigation', 'tehnostar24' ),
			'footer_mobile_menu'   => esc_html__( 'Footer Mobile Menu', 'tehnostar24' ),
			'footer_catalog_menu'  => esc_html__( 'Footer Catalog Menu', 'tehnostar24' ),
			'footer_services_menu' => esc_html__( 'Footer Services Menu', 'tehnostar24' ),
			'footer_company_menu'  => esc_html__( 'Footer Company Menu', 'tehnostar24' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'tehnostar24_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'tehnostar24_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function tehnostar24_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'tehnostar24_content_width', 640 );
}
add_action( 'after_setup_theme', 'tehnostar24_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function tehnostar24_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'tehnostar24' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'tehnostar24' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'tehnostar24_widgets_init' );

/**
 * Resolve image URL from ACF field value (URL, ID, or array).
 *
 * @param mixed $image_value ACF image field value.
 * @return string
 */
function tehnostar24_resolve_image_url( $image_value ) {
	if ( empty( $image_value ) ) {
		return '';
	}

	if ( is_array( $image_value ) && ! empty( $image_value['url'] ) ) {
		return tehnostar24_resolve_legacy_url( (string) $image_value['url'] );
	}

	if ( is_numeric( $image_value ) ) {
		$attachment_url = wp_get_attachment_image_url( (int) $image_value, 'full' );
		return $attachment_url ? $attachment_url : '';
	}

	if ( is_string( $image_value ) ) {
		return tehnostar24_resolve_legacy_url( $image_value );
	}

	return '';
}

/**
 * Resolve gallery image URLs from ACF value (gallery/image field in any return format).
 *
 * @param mixed $gallery_value ACF gallery/image field value.
 * @return array<int, string>
 */
function tehnostar24_resolve_gallery_images( $gallery_value ) {
	$urls = array();

	if ( empty( $gallery_value ) ) {
		return $urls;
	}

	if ( is_array( $gallery_value ) ) {
		// ACF "Image" field with "array" return format.
		if ( isset( $gallery_value['url'] ) ) {
			$single_url = tehnostar24_resolve_image_url( $gallery_value );
			if ( ! empty( $single_url ) ) {
				$urls[] = $single_url;
			}
		} else {
			// ACF "Gallery" field usually returns a list of items.
			foreach ( $gallery_value as $gallery_item ) {
				$item_url = tehnostar24_resolve_image_url( $gallery_item );
				if ( ! empty( $item_url ) ) {
					$urls[] = $item_url;
				}
			}
		}
	} else {
		$single_url = tehnostar24_resolve_image_url( $gallery_value );
		if ( ! empty( $single_url ) ) {
			$urls[] = $single_url;
		}
	}

	return array_values( array_unique( $urls ) );
}

/**
 * Render breadcrumbs with Yoast fallback.
 *
 * @param string $current_label Label for fallback breadcrumb.
 */
function tehnostar24_render_breadcrumbs( $current_label = '' ) {
	echo '<div class="breadcrumbs container">';

	if ( is_singular( 'tehnostar_service' ) ) {
		$service_label = '' !== (string) $current_label ? (string) $current_label : get_the_title();
		$services_url  = home_url( '/uslugi/' );

		echo '<a href="' . esc_url( home_url( '/' ) ) . '">Главная</a>';
		echo '<a class="infolink" href="' . esc_url( $services_url ) . '">Услуги</a>';
		echo '<a class="infolink infolink_last" style="cursor:pointer;">' . esc_html( $service_label ) . '</a>';
	} elseif ( is_singular( 'tehnostar_blog' ) ) {
		$blog_label = '' !== (string) $current_label ? (string) $current_label : get_the_title();
		$blog_url   = tehnostar24_get_blog_archive_url();

		echo '<a href="' . esc_url( home_url( '/' ) ) . '">Главная</a>';
		echo '<a class="infolink" href="' . esc_url( $blog_url ) . '">Блог</a>';
		echo '<a class="infolink infolink_last" style="cursor:pointer;">' . esc_html( $blog_label ) . '</a>';
	} elseif ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<div class="breadcrumbs_inner">', '</div>' );
	} else {
		echo '<a href="' . esc_url( home_url( '/' ) ) . '">Главная</a>';
		echo '<a class="infolink infolink_last" style="cursor:pointer;">' . esc_html( $current_label ) . '</a>';
	}

	echo '</div>';
}

/**
 * Get latest blog posts from custom blog CPT with fallback to default posts.
 *
 * @param int $limit Number of posts.
 * @return WP_Post[]
 */
function tehnostar24_get_latest_blog_posts( $limit = 2 ) {
	$posts = get_posts(
		array(
			'post_type'      => 'tehnostar_blog',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
		)
	);

	if ( ! empty( $posts ) ) {
		return $posts;
	}

	return get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
		)
	);
}

/**
 * Get archive URL for company blog.
 *
 * @return string
 */
function tehnostar24_get_blog_archive_url() {
	$archive_link = get_post_type_archive_link( 'tehnostar_blog' );
	return $archive_link ? $archive_link : home_url( '/blog/' );
}

/**
 * Register ACF fields for the delivery/payment page template.
 */
function tehnostar24_register_delivery_page_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_tehnostar24_delivery_page',
			'title'  => 'Доставка и оплата: дополнительные поля',
			'fields' => array(
				array(
					'key'           => 'field_tehnostar24_delivery_page_image',
					'label'         => 'Изображение страницы',
					'name'          => 'delivery_page_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-dostavka-i-oplata.php',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'tehnostar24_register_delivery_page_acf_fields' );

/**
 * Register ACF fields for the works page template.
 */
function tehnostar24_register_works_page_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_tehnostar24_works_page',
			'title'  => 'Наши работы: дополнительные поля',
			'fields' => array(
				array(
					'key'           => 'field_tehnostar24_works_page_video_urls',
					'label'         => 'Видео (ссылки)',
					'name'          => 'works_page_video_urls',
					'type'          => 'textarea',
					'instructions'  => 'Укажите по одной ссылке на видео в каждой строке (например, https://www.youtube.com/embed/...).',
					'rows'          => 6,
					'new_lines'     => '',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-nashi-raboty.php',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'tehnostar24_register_works_page_acf_fields' );

/**
 * Add page gallery meta box for "Наши работы" template.
 */
function tehnostar24_add_works_page_gallery_meta_box() {
	add_meta_box(
		'tehnostar24_works_page_gallery',
		'Галерея страницы "Наши работы"',
		'tehnostar24_render_works_page_gallery_meta_box',
		'page',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'tehnostar24_add_works_page_gallery_meta_box' );

/**
 * Render page gallery meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tehnostar24_render_works_page_gallery_meta_box( $post ) {
	$template = (string) get_page_template_slug( $post->ID );
	if ( 'page-nashi-raboty.php' !== $template ) {
		echo '<p><em>Поле доступно только для страницы с шаблоном "Наши работы".</em></p>';
		return;
	}

	$gallery_ids   = (string) get_post_meta( $post->ID, '_tehnostar24_works_page_gallery_ids', true );
	$gallery_items = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $gallery_ids ) ) ) );

	wp_nonce_field( 'tehnostar24_works_page_gallery_nonce', 'tehnostar24_works_page_gallery_nonce' );
	?>
	<div class="tehnostar24-works-page-gallery-box">
		<p>
			<button type="button" class="button button-primary" id="tehnostar24-works-page-gallery-open">Выбрать изображения</button>
			<button type="button" class="button" id="tehnostar24-works-page-gallery-clear">Очистить</button>
		</p>
		<p style="margin-top:6px;">
			<em>Чтобы выбрать несколько изображений, зажмите Ctrl.</em>
		</p>
		<input type="hidden" id="tehnostar24_works_page_gallery_ids" name="tehnostar24_works_page_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>">
		<div id="tehnostar24-works-page-gallery-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
			<?php foreach ( $gallery_items as $attachment_id ) : ?>
				<?php $thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' ); ?>
				<?php if ( ! empty( $thumb ) ) : ?>
					<div class="tehnostar24-gallery-item" data-id="<?php echo esc_attr( $attachment_id ); ?>" style="position:relative;display:inline-block;">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" style="width:72px;height:72px;object-fit:cover;border:1px solid #dcdcde;border-radius:4px;">
						<button type="button" class="tehnostar24-gallery-remove" aria-label="Удалить изображение" title="Удалить изображение" style="position:absolute;top:-6px;right:-6px;width:18px;height:18px;line-height:16px;border:none;border-radius:50%;background:#d63638;color:#fff;cursor:pointer;padding:0;font-size:14px;">&times;</button>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Save page gallery meta box.
 *
 * @param int $post_id Current post ID.
 */
function tehnostar24_save_works_page_gallery_meta_box( $post_id ) {
	if ( ! isset( $_POST['tehnostar24_works_page_gallery_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tehnostar24_works_page_gallery_nonce'] ) ), 'tehnostar24_works_page_gallery_nonce' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$template = isset( $_POST['page_template'] ) ? sanitize_text_field( wp_unslash( $_POST['page_template'] ) ) : (string) get_page_template_slug( $post_id );
	if ( 'page-nashi-raboty.php' !== $template ) {
		return;
	}

	$raw_ids = isset( $_POST['tehnostar24_works_page_gallery_ids'] ) ? (string) wp_unslash( $_POST['tehnostar24_works_page_gallery_ids'] ) : '';
	$ids     = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $raw_ids ) ) ) );
	$value   = implode( ',', $ids );

	if ( '' === $value ) {
		delete_post_meta( $post_id, '_tehnostar24_works_page_gallery_ids' );
		return;
	}

	update_post_meta( $post_id, '_tehnostar24_works_page_gallery_ids', $value );
}
add_action( 'save_post_page', 'tehnostar24_save_works_page_gallery_meta_box' );

/**
 * Print page gallery media uploader script on page edit screens.
 */
function tehnostar24_works_page_gallery_admin_script() {
	$screen = get_current_screen();
	if ( empty( $screen ) || 'page' !== $screen->post_type ) {
		return;
	}

	$post_id = 0;
	if ( isset( $_GET['post'] ) ) {
		$post_id = absint( $_GET['post'] );
	} elseif ( isset( $_POST['post_ID'] ) ) {
		$post_id = absint( $_POST['post_ID'] );
	}

	$template = '';
	if ( $post_id > 0 ) {
		$template = (string) get_page_template_slug( $post_id );
	} elseif ( isset( $_GET['post_type'] ) && 'page' === sanitize_text_field( wp_unslash( $_GET['post_type'] ) ) ) {
		$template = 'page-nashi-raboty.php';
	}

	if ( 'page-nashi-raboty.php' !== $template ) {
		return;
	}

	wp_enqueue_media();
	?>
	<script>
	(function($){
		const $idsInput = $('#tehnostar24_works_page_gallery_ids');
		const $preview = $('#tehnostar24-works-page-gallery-preview');
		let frame = null;

		function parseIds(){
			return ($idsInput.val() || '').split(',').map(function(v){
				return parseInt(v, 10);
			}).filter(Boolean);
		}

		function saveIds(ids){
			$idsInput.val(ids.join(','));
		}

		function removeId(id){
			const ids = parseIds().filter(function(currentId){
				return currentId !== id;
			});
			saveIds(ids);
			$preview.find('.tehnostar24-gallery-item[data-id="' + id + '"]').remove();
		}

		function createPreviewItem(id, url){
			const $item = $('<div/>', {
				class: 'tehnostar24-gallery-item',
				'data-id': id,
				style: 'position:relative;display:inline-block;'
			});

			const imageUrl = url || '';
			let $img;
			if (imageUrl) {
				$img = $('<img/>', {
					src: imageUrl,
					alt: '',
					style: 'width:72px;height:72px;object-fit:cover;border:1px solid #dcdcde;border-radius:4px;'
				});
			} else {
				$img = $('<div/>', {
					text: '#' + id,
					style: 'width:72px;height:72px;display:flex;align-items:center;justify-content:center;border:1px solid #dcdcde;border-radius:4px;background:#f6f7f7;color:#50575e;font-size:11px;'
				});
			}

			const $remove = $('<button/>', {
				type: 'button',
				class: 'tehnostar24-gallery-remove',
				'aria-label': 'Удалить изображение',
				title: 'Удалить изображение',
				html: '&times;',
				style: 'position:absolute;top:-6px;right:-6px;width:18px;height:18px;line-height:16px;border:none;border-radius:50%;background:#d63638;color:#fff;cursor:pointer;padding:0;font-size:14px;'
			});

			$item.append($img).append($remove);
			return $item;
		}

		function collectSelectedItems(selection){
			const items = [];
			selection.each(function(attachment){
				const id = parseInt(attachment.get('id'), 10);
				if (!id) {
					return;
				}
				const sizes = attachment.get('sizes') || {};
				const thumb = sizes.thumbnail && sizes.thumbnail.url ? sizes.thumbnail.url : '';
				const url = thumb || attachment.get('url') || attachment.get('icon') || '';
				items.push({ id: id, url: url });
			});
			return items;
		}

		function appendPreviewItems(items){
			items.forEach(function(item){
				if ($preview.find('.tehnostar24-gallery-item[data-id="' + item.id + '"]').length) {
					return;
				}
				$preview.append(createPreviewItem(item.id, item.url));
			});
		}

		$preview.off('click.tehnostar24remove').on('click.tehnostar24remove', '.tehnostar24-gallery-remove', function(e){
			e.preventDefault();
			const id = parseInt($(this).closest('.tehnostar24-gallery-item').data('id'), 10);
			if (!id) {
				return;
			}
			removeId(id);
		});

		$('#tehnostar24-works-page-gallery-open').on('click', function(e){
			e.preventDefault();

			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: 'Выберите изображения для страницы',
				button: { text: 'Использовать изображения' },
				multiple: true,
				library: { type: 'image' }
			});

			frame.on('select', function(){
				const selectedItems = collectSelectedItems(frame.state().get('selection'));
				const selectedIds = selectedItems.map(function(item){ return item.id; });
				const mergedIds = Array.from(new Set(parseIds().concat(selectedIds)));
				saveIds(mergedIds);
				appendPreviewItems(selectedItems);
			});

			frame.open();
		});

		$('#tehnostar24-works-page-gallery-clear').on('click', function(e){
			e.preventDefault();
			$idsInput.val('');
			$preview.empty();
		});
	})(jQuery);
	</script>
	<?php
}
add_action( 'admin_print_footer_scripts-post.php', 'tehnostar24_works_page_gallery_admin_script' );
add_action( 'admin_print_footer_scripts-post-new.php', 'tehnostar24_works_page_gallery_admin_script' );

/**
 * Get product image URL from standard WordPress fields.
 *
 * Priority:
 * 1) Featured image
 * 2) First attached image
 *
 * @param int $product_id Product post ID.
 * @return string
 */
function tehnostar24_get_product_image_url( $product_id ) {
	$product_id = (int) $product_id;
	if ( $product_id <= 0 ) {
		return '';
	}

	$featured_url = get_the_post_thumbnail_url( $product_id, 'full' );
	if ( ! empty( $featured_url ) ) {
		return (string) $featured_url;
	}

	$attachment_ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_parent'    => $product_id,
			'post_status'    => 'inherit',
			'post_mime_type' => 'image',
			'posts_per_page' => 1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $attachment_ids ) ) {
		$attachment_url = wp_get_attachment_image_url( (int) $attachment_ids[0], 'full' );
		if ( ! empty( $attachment_url ) ) {
			return (string) $attachment_url;
		}
	}

	return '';
}

/**
 * Get products for catalog sections.
 *
 * @param int $limit Posts limit.
 * @return array<int, array<string, string>>
 */
function tehnostar24_get_products( $limit = -1 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'tehnostar_product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'order'          => 'DESC',
		)
	);

	$items = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$product_id = get_the_ID();

			$product_video = function_exists( 'get_field' ) ? get_field( 'product_video_url', $product_id ) : '';
			$product_price = function_exists( 'get_field' ) ? get_field( 'product_price', $product_id ) : '';
			$product_link  = function_exists( 'get_field' ) ? get_field( 'product_link', $product_id ) : '';

			$image_url = tehnostar24_get_product_image_url( $product_id );

			$items[] = array(
				'id'    => (string) $product_id,
				'title' => get_the_title(),
				'url'   => ! empty( $product_link ) ? (string) $product_link : get_permalink(),
				'image' => $image_url ? $image_url : '',
				'video' => (string) $product_video,
				'price' => (string) $product_price,
			);
		}

		wp_reset_postdata();
	}

	return $items;
}

/**
 * Get works with gallery and video fields.
 *
 * @param int $limit Posts limit.
 * @return array<int, array<string, mixed>>
 */
function tehnostar24_get_works( $limit = -1 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'nashi_raboty',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'order'          => 'DESC',
		)
	);

	$items = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$work_id = get_the_ID();

			$work_video   = function_exists( 'get_field' ) ? get_field( 'work_video_url', $work_id ) : '';
			$gallery_ids  = (string) get_post_meta( $work_id, '_tehnostar24_work_gallery_ids', true );
			$gallery_urls = array();
			$fallback_img = get_the_post_thumbnail_url( $work_id, 'full' );

			if ( '' !== $gallery_ids ) {
				$ids = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $gallery_ids ) ) ) );

				foreach ( $ids as $attachment_id ) {
					$attachment_url = wp_get_attachment_image_url( $attachment_id, 'full' );
					if ( ! empty( $attachment_url ) ) {
						$gallery_urls[] = (string) $attachment_url;
					}
				}
			}

			if ( empty( $gallery_urls ) && ! empty( $fallback_img ) ) {
				$gallery_urls[] = (string) $fallback_img;
			}

			$items[] = array(
				'id'     => (int) $work_id,
				'title'  => get_the_title(),
				'url'    => get_permalink(),
				'image'  => ! empty( $gallery_urls ) ? (string) $gallery_urls[0] : '',
				'images' => $gallery_urls,
				'video'  => (string) $work_video,
			);
		}

		wp_reset_postdata();
	}

	return $items;
}

/**
 * Get banner slider items.
 *
 * @param int $limit Posts limit.
 * @return array<int, array<string, string>>
 */
function tehnostar24_get_banner_slides( $limit = 3 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'tehnostar_slider',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'order'          => 'DESC',
		)
	);

	$items = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$slide_id = get_the_ID();

			$items[] = array(
				'title' => get_the_title(),
				'type'  => (string) get_post_meta( $slide_id, '_tehnostar_slider_type', true ),
				'price' => (string) get_post_meta( $slide_id, '_tehnostar_slider_price', true ),
				'image' => (string) get_the_post_thumbnail_url( $slide_id, 'full' ),
			);
		}

		wp_reset_postdata();
	}

	return $items;
}

/**
 * Get services list.
 *
 * @param int $limit Posts limit.
 * @return array<int, array<string, string>>
 */
function tehnostar24_get_services( $limit = -1 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'tehnostar_service',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'order'          => 'DESC',
		)
	);

	$items = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$service_id = get_the_ID();

			$image_url   = get_the_post_thumbnail_url( $service_id, 'full' );
			$description = get_the_excerpt( $service_id );
			if ( '' === trim( $description ) ) {
				$description = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $service_id ) ), 20 );
			}

			$items[] = array(
				'title'       => get_the_title(),
				'description' => (string) $description,
				'image'       => $image_url ? (string) $image_url : '',
				'url'         => get_permalink(),
			);
		}

		wp_reset_postdata();
	}

	return $items;
}

/**
 * Register custom post type for "Наши работы".
 */
function tehnostar24_register_works_post_type() {
	$labels = array(
		'name'               => 'Наши работы',
		'singular_name'      => 'Наши работы',
		'menu_name'          => 'Наши работы',
		'name_admin_bar'     => 'Наши работы',
		'add_new'            => 'Добавить работу',
		'add_new_item'       => 'Добавить новую работу',
		'new_item'           => 'Новая работа',
		'edit_item'          => 'Редактировать работу',
		'view_item'          => 'Просмотр работы',
		'all_items'          => 'Все работы',
		'search_items'       => 'Искать работы',
		'not_found'          => 'Работы не найдены',
		'not_found_in_trash' => 'В корзине работ не найдено',
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-format-gallery',
		'has_archive'        => false,
		'publicly_queryable' => true,
		'rewrite'            => array( 'slug' => 'nashi-raboty', 'with_front' => false ),
		'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		'show_in_rest'       => true,
	);

	register_post_type( 'nashi_raboty', $args );
}
add_action( 'init', 'tehnostar24_register_works_post_type' );

/**
 * Register catalog, products and blog content types.
 */
function tehnostar24_register_site_post_types() {
	register_post_type(
		'tehnostar_product',
		array(
			'labels' => array(
				'name'               => 'Товары',
				'singular_name'      => 'Товар',
				'menu_name'          => 'Товары',
				'add_new_item'       => 'Добавить товар',
				'edit_item'          => 'Редактировать товар',
				'all_items'          => 'Все товары',
				'not_found'          => 'Товары не найдены',
				'not_found_in_trash' => 'В корзине товаров не найдено',
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_position'      => 8,
			'menu_icon'          => 'dashicons-cart',
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'katalog' ),
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'tehnostar_product_category',
		'tehnostar_product',
		array(
			'labels' => array(
				'name'          => 'Категории товаров',
				'singular_name' => 'Категория товара',
				'menu_name'     => 'Категории товаров',
			),
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'katalog-category' ),
		)
	);

	register_post_type(
		'tehnostar_blog',
		array(
			'labels' => array(
				'name'               => 'Блог',
				'singular_name'      => 'Статья блога',
				'menu_name'          => 'Блог',
				'add_new_item'       => 'Добавить статью',
				'edit_item'          => 'Редактировать статью',
				'all_items'          => 'Все статьи',
				'not_found'          => 'Статьи не найдены',
				'not_found_in_trash' => 'В корзине статей не найдено',
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_position'      => 9,
			'menu_icon'          => 'dashicons-welcome-write-blog',
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'blog' ),
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions' ),
		)
	);

	register_post_type(
		'tehnostar_slider',
		array(
			'labels' => array(
				'name'               => 'Слайдер',
				'singular_name'      => 'Слайд',
				'menu_name'          => 'Слайдер',
				'add_new_item'       => 'Добавить слайд',
				'edit_item'          => 'Редактировать слайд',
				'all_items'          => 'Все слайды',
				'not_found'          => 'Слайды не найдены',
				'not_found_in_trash' => 'В корзине слайды не найдены',
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_position'      => 10,
			'menu_icon'          => 'dashicons-images-alt2',
			'has_archive'        => false,
			'publicly_queryable' => false,
			'rewrite'            => false,
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_type(
		'tehnostar_service',
		array(
			'labels' => array(
				'name'               => 'Услуги',
				'singular_name'      => 'Услуга',
				'menu_name'          => 'Услуги',
				'add_new_item'       => 'Добавить услугу',
				'edit_item'          => 'Редактировать услугу',
				'all_items'          => 'Все услуги',
				'not_found'          => 'Услуги не найдены',
				'not_found_in_trash' => 'В корзине услуги не найдены',
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_position'      => 11,
			'menu_icon'          => 'dashicons-admin-tools',
			'has_archive'        => false,
			'publicly_queryable' => true,
			'rewrite'            => array( 'slug' => 'uslugi' ),
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'tehnostar24_register_site_post_types' );

/**
 * Add meta box with slide fields.
 */
function tehnostar24_add_slider_meta_box() {
	add_meta_box(
		'tehnostar24_slider_fields',
		'Поля слайда',
		'tehnostar24_render_slider_meta_box',
		'tehnostar_slider',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'tehnostar24_add_slider_meta_box' );

/**
 * Render slider custom fields.
 *
 * @param WP_Post $post Current post object.
 */
function tehnostar24_render_slider_meta_box( $post ) {
	$slide_type  = (string) get_post_meta( $post->ID, '_tehnostar_slider_type', true );
	$slide_price = (string) get_post_meta( $post->ID, '_tehnostar_slider_price', true );

	wp_nonce_field( 'tehnostar24_slider_fields_nonce', 'tehnostar24_slider_fields_nonce' );
	?>
	<p>
		<label for="tehnostar24_slider_type"><strong>Тип</strong></label><br>
		<input type="text" id="tehnostar24_slider_type" name="tehnostar24_slider_type" value="<?php echo esc_attr( $slide_type ); ?>" class="widefat">
	</p>
	<p>
		<label for="tehnostar24_slider_price"><strong>Цена</strong></label><br>
		<input type="text" id="tehnostar24_slider_price" name="tehnostar24_slider_price" value="<?php echo esc_attr( $slide_price ); ?>" class="widefat">
	</p>
	<p>
		<em>Изображение задаётся через "Миниатюру записи".</em>
	</p>
	<?php
}

/**
 * Save slider custom fields.
 *
 * @param int $post_id Current post ID.
 */
function tehnostar24_save_slider_meta_box( $post_id ) {
	if ( ! isset( $_POST['tehnostar24_slider_fields_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tehnostar24_slider_fields_nonce'] ) ), 'tehnostar24_slider_fields_nonce' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tehnostar24_slider_type'] ) ) {
		update_post_meta(
			$post_id,
			'_tehnostar_slider_type',
			sanitize_text_field( wp_unslash( $_POST['tehnostar24_slider_type'] ) )
		);
	}

	if ( isset( $_POST['tehnostar24_slider_price'] ) ) {
		update_post_meta(
			$post_id,
			'_tehnostar_slider_price',
			sanitize_text_field( wp_unslash( $_POST['tehnostar24_slider_price'] ) )
		);
	}
}
add_action( 'save_post_tehnostar_slider', 'tehnostar24_save_slider_meta_box' );

/**
 * Add product gallery meta box.
 */
function tehnostar24_add_product_gallery_meta_box() {
	add_meta_box(
		'tehnostar24_product_gallery',
		'Галерея товара',
		'tehnostar24_render_product_gallery_meta_box',
		'tehnostar_product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'tehnostar24_add_product_gallery_meta_box' );

/**
 * Render product gallery meta box.
 *
 * @param WP_Post $post Current post object.
 */
function tehnostar24_render_product_gallery_meta_box( $post ) {
	$gallery_ids = (string) get_post_meta( $post->ID, '_tehnostar24_product_gallery_ids', true );
	$ids         = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $gallery_ids ) ) ) );

	wp_nonce_field( 'tehnostar24_product_gallery_nonce', 'tehnostar24_product_gallery_nonce' );
	?>
	<div class="tehnostar24-product-gallery-box">
		<p>
			<button type="button" class="button button-primary" id="tehnostar24-product-gallery-open">Выбрать изображения</button>
			<button type="button" class="button" id="tehnostar24-product-gallery-clear">Очистить</button>
		</p>
		<p style="margin-top:6px;">
			<em>Чтобы выбрать несколько изображений, зажмите Ctrl.</em>
		</p>
		<input type="hidden" id="tehnostar24_product_gallery_ids" name="tehnostar24_product_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>">
		<div id="tehnostar24-product-gallery-preview" style="display:flex;flex-wrap:wrap;gap:8px;">
			<?php foreach ( $ids as $attachment_id ) : ?>
				<?php $thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' ); ?>
				<?php if ( ! empty( $thumb ) ) : ?>
					<div class="tehnostar24-gallery-item" data-id="<?php echo esc_attr( $attachment_id ); ?>" style="position:relative;display:inline-block;">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" style="width:72px;height:72px;object-fit:cover;border:1px solid #dcdcde;border-radius:4px;">
						<button type="button" class="tehnostar24-gallery-remove" aria-label="Удалить изображение" title="Удалить изображение" style="position:absolute;top:-6px;right:-6px;width:18px;height:18px;line-height:16px;border:none;border-radius:50%;background:#d63638;color:#fff;cursor:pointer;padding:0;font-size:14px;">&times;</button>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<p style="margin-top:10px;">
			<em>Изображения из этого блока используются в слайдере товара после главного фото и видео.</em>
		</p>
	</div>
	<?php
}

/**
 * Save product gallery IDs meta.
 *
 * @param int $post_id Current post ID.
 */
function tehnostar24_save_product_gallery_meta_box( $post_id ) {
	if ( ! isset( $_POST['tehnostar24_product_gallery_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tehnostar24_product_gallery_nonce'] ) ), 'tehnostar24_product_gallery_nonce' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw_ids = isset( $_POST['tehnostar24_product_gallery_ids'] ) ? (string) wp_unslash( $_POST['tehnostar24_product_gallery_ids'] ) : '';
	$ids     = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $raw_ids ) ) ) );
	$value   = implode( ',', $ids );

	if ( '' === $value ) {
		delete_post_meta( $post_id, '_tehnostar24_product_gallery_ids' );
		return;
	}

	update_post_meta( $post_id, '_tehnostar24_product_gallery_ids', $value );
}
add_action( 'save_post_tehnostar_product', 'tehnostar24_save_product_gallery_meta_box' );

/**
 * Print product gallery media uploader script on product edit screens.
 */
function tehnostar24_product_gallery_admin_script() {
	$screen = get_current_screen();
	if ( empty( $screen ) || 'tehnostar_product' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	?>
	<script>
	(function($){
		const $idsInput = $('#tehnostar24_product_gallery_ids');
		const $preview = $('#tehnostar24-product-gallery-preview');
		let frame = null;

		function parseIds(){
			return ($idsInput.val() || '').split(',').map(function(v){
				return parseInt(v, 10);
			}).filter(Boolean);
		}

		function saveIds(ids){
			$idsInput.val(ids.join(','));
		}

		function removeId(id){
			const ids = parseIds().filter(function(currentId){
				return currentId !== id;
			});
			saveIds(ids);
			$preview.find('.tehnostar24-gallery-item[data-id="' + id + '"]').remove();
		}

		function createPreviewItem(id, url){
			const $item = $('<div/>', {
				class: 'tehnostar24-gallery-item',
				'data-id': id,
				style: 'position:relative;display:inline-block;'
			});

			const imageUrl = url || '';
			let $img;
			if (imageUrl) {
				$img = $('<img/>', {
					src: imageUrl,
					alt: '',
					style: 'width:72px;height:72px;object-fit:cover;border:1px solid #dcdcde;border-radius:4px;'
				});
			} else {
				$img = $('<div/>', {
					text: '#' + id,
					style: 'width:72px;height:72px;display:flex;align-items:center;justify-content:center;border:1px solid #dcdcde;border-radius:4px;background:#f6f7f7;color:#50575e;font-size:11px;'
				});
			}

			const $remove = $('<button/>', {
				type: 'button',
				class: 'tehnostar24-gallery-remove',
				'aria-label': 'Удалить изображение',
				title: 'Удалить изображение',
				html: '&times;',
				style: 'position:absolute;top:-6px;right:-6px;width:18px;height:18px;line-height:16px;border:none;border-radius:50%;background:#d63638;color:#fff;cursor:pointer;padding:0;font-size:14px;'
			});

			$item.append($img).append($remove);
			return $item;
		}

		function renderPreview(selection){
			$preview.empty();
			selection.forEach(function(item){
				if (!item.id) {
					return;
				}
				const url = item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url;
				$preview.append(createPreviewItem(item.id, url));
			});
		}

		function collectSelectedItems(selection){
			const items = [];
			selection.each(function(attachment){
				const id = parseInt(attachment.get('id'), 10);
				if (!id) {
					return;
				}
				const sizes = attachment.get('sizes') || {};
				const thumb = sizes.thumbnail && sizes.thumbnail.url ? sizes.thumbnail.url : '';
				const url = thumb || attachment.get('url') || attachment.get('icon') || '';
				items.push({ id: id, url: url });
			});
			return items;
		}

		function appendPreviewItems(items){
			items.forEach(function(item){
				if ($preview.find('.tehnostar24-gallery-item[data-id="' + item.id + '"]').length) {
					return;
				}
				$preview.append(createPreviewItem(item.id, item.url));
			});
		}

		$preview.off('click.tehnostar24remove').on('click.tehnostar24remove', '.tehnostar24-gallery-remove', function(e){
			e.preventDefault();
			const id = parseInt($(this).closest('.tehnostar24-gallery-item').data('id'), 10);
			if (!id) {
				return;
			}
			removeId(id);
		});

		$('#tehnostar24-product-gallery-open').on('click', function(e){
			e.preventDefault();

			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: 'Выберите изображения товара',
				button: { text: 'Использовать изображения' },
				multiple: true,
				library: { type: 'image' }
			});

			frame.on('select', function(){
				const selectedItems = collectSelectedItems(frame.state().get('selection'));
				const selectedIds = selectedItems.map(function(item){ return item.id; });
				const mergedIds = Array.from(new Set(parseIds().concat(selectedIds)));
				saveIds(mergedIds);
				appendPreviewItems(selectedItems);
			});

			frame.open();
		});

		$('#tehnostar24-product-gallery-clear').on('click', function(e){
			e.preventDefault();
			$idsInput.val('');
			$preview.empty();
		});
	})(jQuery);
	</script>
	<?php
}
add_action( 'admin_print_footer_scripts-post.php', 'tehnostar24_product_gallery_admin_script' );
add_action( 'admin_print_footer_scripts-post-new.php', 'tehnostar24_product_gallery_admin_script' );

/**
 * Add media meta box for "Наши работы".
 */
function tehnostar24_add_works_media_meta_box() {
	add_meta_box(
		'tehnostar24_works_media',
		'Медиа работы',
		'tehnostar24_render_works_media_meta_box',
		'nashi_raboty',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'tehnostar24_add_works_media_meta_box' );

/**
 * Render works gallery controls.
 *
 * @param WP_Post $post Current post object.
 */
function tehnostar24_render_works_media_meta_box( $post ) {
	$gallery_ids   = (string) get_post_meta( $post->ID, '_tehnostar24_work_gallery_ids', true );
	$gallery_items = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $gallery_ids ) ) ) );

	wp_nonce_field( 'tehnostar24_works_media_nonce', 'tehnostar24_works_media_nonce' );
	?>
	<div class="tehnostar24-works-media-box">
		<p><strong>Галерея работы</strong></p>
		<p>
			<button type="button" class="button button-primary" id="tehnostar24-work-gallery-open">Выбрать изображения</button>
			<button type="button" class="button" id="tehnostar24-work-gallery-clear">Очистить</button>
		</p>
		<p style="margin-top:6px;">
			<em>Чтобы выбрать несколько изображений, зажмите Ctrl.</em>
		</p>
		<input type="hidden" id="tehnostar24_work_gallery_ids" name="tehnostar24_work_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>">
		<div id="tehnostar24-work-gallery-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
			<?php foreach ( $gallery_items as $attachment_id ) : ?>
				<?php $thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' ); ?>
				<?php if ( ! empty( $thumb ) ) : ?>
					<div class="tehnostar24-gallery-item" data-id="<?php echo esc_attr( $attachment_id ); ?>" style="position:relative;display:inline-block;">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" style="width:72px;height:72px;object-fit:cover;border:1px solid #dcdcde;border-radius:4px;">
						<button type="button" class="tehnostar24-gallery-remove" aria-label="Удалить изображение" title="Удалить изображение" style="position:absolute;top:-6px;right:-6px;width:18px;height:18px;line-height:16px;border:none;border-radius:50%;background:#d63638;color:#fff;cursor:pointer;padding:0;font-size:14px;">&times;</button>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Save works gallery meta.
 *
 * @param int $post_id Current post ID.
 */
function tehnostar24_save_works_media_meta_box( $post_id ) {
	if ( ! isset( $_POST['tehnostar24_works_media_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tehnostar24_works_media_nonce'] ) ), 'tehnostar24_works_media_nonce' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw_gallery_ids = isset( $_POST['tehnostar24_work_gallery_ids'] ) ? (string) wp_unslash( $_POST['tehnostar24_work_gallery_ids'] ) : '';
	$gallery_ids     = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $raw_gallery_ids ) ) ) );
	$gallery_value   = implode( ',', $gallery_ids );

	if ( '' === $gallery_value ) {
		delete_post_meta( $post_id, '_tehnostar24_work_gallery_ids' );
	} else {
		update_post_meta( $post_id, '_tehnostar24_work_gallery_ids', $gallery_value );
	}
}
add_action( 'save_post_nashi_raboty', 'tehnostar24_save_works_media_meta_box' );

/**
 * Print media uploader script for "Наши работы" edit screens.
 */
function tehnostar24_works_media_admin_script() {
	$screen = get_current_screen();
	if ( empty( $screen ) || 'nashi_raboty' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	?>
	<script>
	(function($){
		const $galleryIdsInput = $('#tehnostar24_work_gallery_ids');
		const $galleryPreview = $('#tehnostar24-work-gallery-preview');
		let galleryFrame = null;

		function parseIds(){
			return ($galleryIdsInput.val() || '').split(',').map(function(v){
				return parseInt(v, 10);
			}).filter(Boolean);
		}

		function saveIds(ids){
			$galleryIdsInput.val(ids.join(','));
		}

		function removeId(id){
			const ids = parseIds().filter(function(currentId){
				return currentId !== id;
			});
			saveIds(ids);
			$galleryPreview.find('.tehnostar24-gallery-item[data-id="' + id + '"]').remove();
		}

		function createPreviewItem(id, url){
			const $item = $('<div/>', {
				class: 'tehnostar24-gallery-item',
				'data-id': id,
				style: 'position:relative;display:inline-block;'
			});

			const imageUrl = url || '';
			let $img;
			if (imageUrl) {
				$img = $('<img/>', {
					src: imageUrl,
					alt: '',
					style: 'width:72px;height:72px;object-fit:cover;border:1px solid #dcdcde;border-radius:4px;'
				});
			} else {
				$img = $('<div/>', {
					text: '#' + id,
					style: 'width:72px;height:72px;display:flex;align-items:center;justify-content:center;border:1px solid #dcdcde;border-radius:4px;background:#f6f7f7;color:#50575e;font-size:11px;'
				});
			}

			const $remove = $('<button/>', {
				type: 'button',
				class: 'tehnostar24-gallery-remove',
				'aria-label': 'Удалить изображение',
				title: 'Удалить изображение',
				html: '&times;',
				style: 'position:absolute;top:-6px;right:-6px;width:18px;height:18px;line-height:16px;border:none;border-radius:50%;background:#d63638;color:#fff;cursor:pointer;padding:0;font-size:14px;'
			});

			$item.append($img).append($remove);
			return $item;
		}

		function renderGalleryPreview(selection){
			$galleryPreview.empty();
			selection.forEach(function(item){
				if (!item.id) {
					return;
				}
				const url = item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url;
				$galleryPreview.append(createPreviewItem(item.id, url));
			});
		}

		function collectSelectedItems(selection){
			const items = [];
			selection.each(function(attachment){
				const id = parseInt(attachment.get('id'), 10);
				if (!id) {
					return;
				}
				const sizes = attachment.get('sizes') || {};
				const thumb = sizes.thumbnail && sizes.thumbnail.url ? sizes.thumbnail.url : '';
				const url = thumb || attachment.get('url') || attachment.get('icon') || '';
				items.push({ id: id, url: url });
			});
			return items;
		}

		function appendPreviewItems(items){
			items.forEach(function(item){
				if ($galleryPreview.find('.tehnostar24-gallery-item[data-id="' + item.id + '"]').length) {
					return;
				}
				$galleryPreview.append(createPreviewItem(item.id, item.url));
			});
		}

		$galleryPreview.off('click.tehnostar24remove').on('click.tehnostar24remove', '.tehnostar24-gallery-remove', function(e){
			e.preventDefault();
			const id = parseInt($(this).closest('.tehnostar24-gallery-item').data('id'), 10);
			if (!id) {
				return;
			}
			removeId(id);
		});

		$('#tehnostar24-work-gallery-open').on('click', function(e){
			e.preventDefault();

			if (galleryFrame) {
				galleryFrame.open();
				return;
			}

			galleryFrame = wp.media({
				title: 'Выберите изображения работы',
				button: { text: 'Использовать изображения' },
				multiple: true,
				library: { type: 'image' }
			});

			galleryFrame.on('select', function(){
				const selectedItems = collectSelectedItems(galleryFrame.state().get('selection'));
				const selectedIds = selectedItems.map(function(item){ return item.id; });
				const mergedIds = Array.from(new Set(parseIds().concat(selectedIds)));
				saveIds(mergedIds);
				appendPreviewItems(selectedItems);
			});

			galleryFrame.open();
		});

		$('#tehnostar24-work-gallery-clear').on('click', function(e){
			e.preventDefault();
			$galleryIdsInput.val('');
			$galleryPreview.empty();
		});
	})(jQuery);
	</script>
	<?php
}
add_action( 'admin_print_footer_scripts-post.php', 'tehnostar24_works_media_admin_script' );
add_action( 'admin_print_footer_scripts-post-new.php', 'tehnostar24_works_media_admin_script' );

/**
 * Flush rewrite rules only on theme switch.
 *
 * Keeping flush on every request (e.g. on init) can heavily load admin save.
 */
function tehnostar24_flush_rewrite_on_theme_switch() {
	tehnostar24_register_works_post_type();
	tehnostar24_register_site_post_types();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'tehnostar24_flush_rewrite_on_theme_switch' );

/**
 * Use classic editor for products to avoid Gutenberg REST 403 issues in admin.
 *
 * @param bool   $use_block_editor Current state.
 * @param string $post_type        Post type.
 * @return bool
 */
function tehnostar24_disable_block_editor_for_products( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, array( 'tehnostar_product', 'tehnostar_slider', 'tehnostar_service' ), true ) ) {
		return false;
	}

	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'tehnostar24_disable_block_editor_for_products', 10, 2 );

/**
 * Disable Gutenberg globally and use classic editor/widgets by default.
 */
add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false', 100 );

/**
 * Convert legacy tehnostar24.ru URLs to current site/theme URLs.
 *
 * @param string $url Source URL.
 * @return string
 */
function tehnostar24_resolve_legacy_url( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return (string) $url;
	}

	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) || false === stripos( $parts['host'], 'tehnostar24.ru' ) ) {
		return $url;
	}

	$path  = isset( $parts['path'] ) ? (string) $parts['path'] : '/';
	$query = isset( $parts['query'] ) ? (string) $parts['query'] : '';

	// Prefer local assets from the active theme image directory.
	$basename = wp_basename( $path );
	if ( '' !== $basename ) {
		$local_path = trailingslashit( get_template_directory() ) . 'img/' . $basename;
		if ( file_exists( $local_path ) ) {
			return trailingslashit( get_template_directory_uri() ) . 'img/' . rawurlencode( $basename );
		}
	}

	$resolved = home_url( $path );
	if ( '' !== $query ) {
		$resolved .= '?' . $query;
	}

	return $resolved;
}

/**
 * Replace legacy domain URLs in rendered frontend HTML.
 *
 * @param string $html Full HTML output.
 * @return string
 */
function tehnostar24_replace_legacy_urls_in_html( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}

	return preg_replace_callback(
		'#https?://tehnostar24\.ru/[^\s"\'<>()]+#i',
		static function ( $matches ) {
			return tehnostar24_resolve_legacy_url( $matches[0] );
		},
		$html
	);
}


/**
 * Enqueue scripts and styles.
 */
function tehnostar24_scripts() {
	$theme_uri = get_template_directory_uri();
	$theme_dir = get_template_directory();

	$asset_ver = static function ( $relative_path ) use ( $theme_dir ) {
		$full_path = $theme_dir . $relative_path;
		return file_exists( $full_path ) ? (string) filemtime( $full_path ) : _S_VERSION;
	};

	wp_enqueue_style(
		'tehnostar24-reset',
		$theme_uri . '/assets/css/reset.css',
		array(),
		$asset_ver( '/assets/css/reset.css' )
	);

	wp_enqueue_style(
		'tehnostar24-swiper',
		$theme_uri . '/assets/css/swiper-bundle.min.css',
		array( 'tehnostar24-reset' ),
		$asset_ver( '/assets/css/swiper-bundle.min.css' )
	);

	wp_enqueue_style(
		'tehnostar24-fancybox',
		$theme_uri . '/assets/css/fancybox.css',
		array( 'tehnostar24-reset' ),
		$asset_ver( '/assets/css/fancybox.css' )
	);

	wp_enqueue_style(
		'tehnostar24-main',
		$theme_uri . '/assets/css/styles.css',
		array( 'tehnostar24-reset', 'tehnostar24-swiper', 'tehnostar24-fancybox' ),
		$asset_ver( '/assets/css/styles.css' )
	);

	if ( is_singular( 'tehnostar_product' ) ) {
		wp_enqueue_style(
			'tehnostar24-single-product',
			$theme_uri . '/assets/css/single-product.css',
			array( 'tehnostar24-main' ),
			$asset_ver( '/assets/css/single-product.css' )
		);
	}

	if ( is_singular( 'tehnostar_service' ) ) {
		wp_enqueue_style(
			'tehnostar24-single-service',
			$theme_uri . '/assets/css/single-service.css',
			array( 'tehnostar24-main' ),
			$asset_ver( '/assets/css/single-service.css' )
		);
	}

	if ( is_singular( 'tehnostar_blog' ) ) {
		wp_enqueue_style(
			'tehnostar24-single-blog',
			$theme_uri . '/assets/css/single-blog.css',
			array( 'tehnostar24-main' ),
			$asset_ver( '/assets/css/single-blog.css' )
		);
	}

	wp_enqueue_script( 'jquery' );

	wp_enqueue_script(
		'tehnostar24-yandex-maps',
		'https://api-maps.yandex.ru/2.1/?lang=ru_RU',
		array(),
		null,
		true
	);

	wp_enqueue_script(
		'tehnostar24-maskedinput',
		$theme_uri . '/assets/js/jquery.maskedinput.min.js',
		array( 'jquery' ),
		$asset_ver( '/assets/js/jquery.maskedinput.min.js' ),
		true
	);

	wp_enqueue_script(
		'tehnostar24-fancybox',
		$theme_uri . '/assets/js/fancybox.umd.js',
		array(),
		$asset_ver( '/assets/js/fancybox.umd.js' ),
		true
	);

	wp_enqueue_script(
		'tehnostar24-swiper',
		$theme_uri . '/assets/js/swiper-bundle.min.js',
		array(),
		$asset_ver( '/assets/js/swiper-bundle.min.js' ),
		true
	);

	// wp_enqueue_script(
	// 	'tehnostar24-forms',
	// 	$theme_uri . '/assets/js/forms-ajax.js',
	// 	array( 'jquery' ),
	// 	$asset_ver( '/assets/js/forms-ajax.js' ),
	// 	true
	// );

	wp_enqueue_script(
		'tehnostar24-main',
		$theme_uri . '/assets/js/main.js',
		array( 'jquery', 'tehnostar24-swiper', 'tehnostar24-fancybox', 'tehnostar24-maskedinput', 'tehnostar24-yandex-maps' ),
		$asset_ver( '/assets/js/main.js' ),
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'tehnostar24_scripts' );

/**
 * Header menu walker without list wrappers to keep legacy header markup.
 */
class Tehnostar24_Header_Nav_Walker extends Walker_Nav_Menu {
	/**
	 * Skip submenu wrappers.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
	}

	/**
	 * Skip submenu wrappers.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
	}

	/**
	 * Print one top-level link as plain anchor.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = array( 'header_link' );

		if ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) ) {
			$classes[] = 'current-menu-item';
		}

		$atts = '';

		if ( ! empty( $item->url ) ) {
			$atts .= ' href="' . esc_url( $item->url ) . '"';
		}

		if ( ! empty( $item->target ) ) {
			$atts .= ' target="' . esc_attr( $item->target ) . '"';
		}

		if ( ! empty( $item->xfn ) ) {
			$atts .= ' rel="' . esc_attr( $item->xfn ) . '"';
		}

		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a' . $atts . ' class="' . esc_attr( implode( ' ', $classes ) ) . '">' . wp_kses_post( $title ) . '</a>';
	}

	/**
	 * No closing wrapper needed for plain anchors.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
	}
}

/**
 * Footer menu walker without wrappers.
 */
class Tehnostar24_Footer_Nav_Walker extends Walker_Nav_Menu {
	/**
	 * CSS class for links.
	 *
	 * @var string
	 */
	private $link_class = 'footer_link';

	/**
	 * Constructor.
	 *
	 * @param string $link_class CSS class for menu links.
	 */
	public function __construct( $link_class = 'footer_link' ) {
		$this->link_class = $link_class;
	}

	/**
	 * Skip submenu wrappers.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
	}

	/**
	 * Skip submenu wrappers.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
	}

	/**
	 * Print footer links as plain anchors.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$atts = '';

		if ( ! empty( $item->url ) ) {
			$atts .= ' href="' . esc_url( $item->url ) . '"';
		}

		if ( ! empty( $item->target ) ) {
			$atts .= ' target="' . esc_attr( $item->target ) . '"';
		}

		if ( ! empty( $item->xfn ) ) {
			$atts .= ' rel="' . esc_attr( $item->xfn ) . '"';
		}

		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a' . $atts . ' class="' . esc_attr( $this->link_class ) . '">' . wp_kses_post( $title ) . '</a>';
	}

	/**
	 * No closing wrapper needed for plain anchors.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   Additional arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
	}
}
add_filter( 'wpseo_title', function( $title ) {
	if ( is_post_type_archive( 'tehnostar_blog' ) ) {
		return 'Блог - ' . get_bloginfo( 'name' );
	}
	return $title;
}, 20 );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}
