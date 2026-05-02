<?php
/**
 * Theme header.
 *
 * @package tehnostar24
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="format-detection" content="telephone=no">
   <meta name="format-detection" content="date=no">
   <meta name="format-detection" content="address=no">
   <meta name="format-detection" content="email=no">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.svg" sizes="76x76">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.svg" sizes="120x120">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.svg" sizes="152x152">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.svg" sizes="180x180">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.png" sizes="76x76">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.png" sizes="120x120">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.png" sizes="152x152">
   <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.png" sizes="180x180">
   <link type="image/svg" rel="icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.svg">
   <link type="image/png" rel="icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.png">
   <link type="image/svg" rel="shortcut icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.svg">
   <link type="image/png" rel="shortcut icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/img/favicon.png">
   <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="header">

      <div class="header_top">
         <div class="header_top_inner container">
            <a class="header_top_link">
               <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M9 15.675L12.7125 11.9625C13.4467 11.2283 13.9466 10.2928 14.1492 9.27441C14.3517 8.25602 14.2477 7.20045 13.8503 6.24117C13.4529 5.28189 12.78 4.46198 11.9167 3.88513C11.0533 3.30827 10.0383 3.00038 9 3.00038C7.96167 3.00038 6.94666 3.30827 6.08331 3.88513C5.21997 4.46198 4.54706 5.28189 4.14969 6.24117C3.75231 7.20045 3.64831 8.25602 3.85084 9.27441C4.05337 10.2928 4.55333 11.2283 5.2875 11.9625L9 15.675ZM9 17.796L4.227 13.023C3.28301 12.079 2.64014 10.8763 2.3797 9.56689C2.11925 8.25752 2.25293 6.90032 2.76382 5.66693C3.27472 4.43353 4.13988 3.37933 5.24991 2.63764C6.35994 1.89594 7.66498 1.50006 9 1.50006C10.335 1.50006 11.6401 1.89594 12.7501 2.63764C13.8601 3.37933 14.7253 4.43353 15.2362 5.66693C15.7471 6.90032 15.8808 8.25752 15.6203 9.56689C15.3599 10.8763 14.717 12.079 13.773 13.023L9 17.796ZM9 9.75C9.39783 9.75 9.77936 9.59197 10.0607 9.31066C10.342 9.02936 10.5 8.64783 10.5 8.25C10.5 7.85218 10.342 7.47065 10.0607 7.18934C9.77936 6.90804 9.39783 6.75 9 6.75C8.60218 6.75 8.22065 6.90804 7.93934 7.18934C7.65804 7.47065 7.5 7.85218 7.5 8.25C7.5 8.64783 7.65804 9.02936 7.93934 9.31066C8.22065 9.59197 8.60218 9.75 9 9.75ZM9 11.25C8.20435 11.25 7.44129 10.9339 6.87868 10.3713C6.31607 9.80871 6 9.04565 6 8.25C6 7.45435 6.31607 6.69129 6.87868 6.12868C7.44129 5.56607 8.20435 5.25 9 5.25C9.79565 5.25 10.5587 5.56607 11.1213 6.12868C11.6839 6.69129 12 7.45435 12 8.25C12 9.04565 11.6839 9.80871 11.1213 10.3713C10.5587 10.9339 9.79565 11.25 9 11.25Z" fill="white"></path>
               </svg>
               <span>г. Москва, 1-й Иртышский проезд, д. 10, стр. 5</span>
            </a>

            <div class="header_top_part">
               <a href="mailto:tehnostarzakaz@mail.ru" class="header_top_link">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M2.25 2.25H15.75C15.9489 2.25 16.1397 2.32902 16.2803 2.46967C16.421 2.61032 16.5 2.80109 16.5 3V15C16.5 15.1989 16.421 15.3897 16.2803 15.5303C16.1397 15.671 15.9489 15.75 15.75 15.75H2.25C2.05109 15.75 1.86032 15.671 1.71967 15.5303C1.57902 15.3897 1.5 15.1989 1.5 15V3C1.5 2.80109 1.57902 2.61032 1.71967 2.46967C1.86032 2.32902 2.05109 2.25 2.25 2.25ZM15 5.4285L9.054 10.7535L3 5.412V14.25H15V5.4285ZM3.38325 3.75L9.04575 8.7465L14.6265 3.75H3.38325Z" fill="currentColor"></path>
                  </svg>
                  <span>tehnostarzakaz@mail.ru</span>
               </a>
               <a href="tel:+74951628505" class="header_top_link">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M14.9535 5.99999H15.75C16.1478 5.99999 16.5294 6.15802 16.8107 6.43933C17.092 6.72063 17.25 7.10216 17.25 7.49999V10.5C17.25 10.8978 17.092 11.2793 16.8107 11.5606C16.5294 11.842 16.1478 12 15.75 12H14.9535C14.7707 13.45 14.0649 14.7834 12.9688 15.75C11.8727 16.7166 10.4615 17.25 9 17.25V15.75C10.1935 15.75 11.3381 15.2759 12.182 14.432C13.0259 13.5881 13.5 12.4435 13.5 11.25V6.74999C13.5 5.55651 13.0259 4.41192 12.182 3.56801C11.3381 2.72409 10.1935 2.24999 9 2.24999C7.80653 2.24999 6.66193 2.72409 5.81802 3.56801C4.97411 4.41192 4.5 5.55651 4.5 6.74999V12H2.25C1.85218 12 1.47064 11.842 1.18934 11.5606C0.908035 11.2793 0.75 10.8978 0.75 10.5V7.49999C0.75 7.10216 0.908035 6.72063 1.18934 6.43933C1.47064 6.15802 1.85218 5.99999 2.25 5.99999H3.0465C3.22952 4.55016 3.93531 3.21694 5.03143 2.25049C6.12755 1.28405 7.53866 0.750793 9 0.750793C10.4613 0.750793 11.8724 1.28405 12.9686 2.25049C14.0647 3.21694 14.7705 4.55016 14.9535 5.99999ZM2.25 7.49999V10.5H3V7.49999H2.25ZM15 7.49999V10.5H15.75V7.49999H15ZM5.82 11.8387L6.615 10.5667C7.32981 11.0145 8.15652 11.2513 9 11.25C9.84348 11.2513 10.6702 11.0145 11.385 10.5667L12.18 11.8387C11.2269 12.4358 10.1247 12.7517 9 12.75C7.87534 12.7517 6.77306 12.4358 5.82 11.8387Z" fill="currentColor"></path>
                  </svg>
                  <span>8 495 162 85 05</span>
               </a>

               <a data-fancybox="" href="#hidden_cons" class="header_top_link">
                  Заказать звонок
               </a>
            </div>
         </div>
      </div>
      <div class="header_wrp container">
         <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo_link">
            <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/logo.svg" alt="">
         </a>

         <nav class="links_group">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'header_nav_menu',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'depth'          => 1,
					'walker'         => new Tehnostar24_Header_Nav_Walker(),
					'fallback_cb'    => 'false',
				)
			);
			?>
         </nav>

         <div class="menu-burger__header">
            <span></span>
         </div>
      </div>
   </header>

