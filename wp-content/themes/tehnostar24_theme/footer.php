<?php
/**
 * Theme footer.
 *
 * @package tehnostar24
 */
?>
<footer class="footer">
      <div class="footer_inner container">
         <div class="footer_row">
            <div class="footer_col">
               <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo_link">
                  <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/logo_white.svg" alt="">
               </a>

               <a href="tel:+74951628505" class="contacts_row">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M19.938 7.9999H21C21.5304 7.9999 22.0391 8.21061 22.4142 8.58569C22.7893 8.96076 23 9.46947 23 9.9999V13.9999C23 14.5303 22.7893 15.039 22.4142 15.4141C22.0391 15.7892 21.5304 15.9999 21 15.9999H19.938C19.6942 17.9332 18.7533 19.7111 17.2917 20.9999C15.8302 22.2887 13.9486 22.9999 12 22.9999V20.9999C13.5913 20.9999 15.1174 20.3678 16.2426 19.2425C17.3679 18.1173 18 16.5912 18 14.9999V8.9999C18 7.4086 17.3679 5.88248 16.2426 4.75726C15.1174 3.63204 13.5913 2.9999 12 2.9999C10.4087 2.9999 8.88258 3.63204 7.75736 4.75726C6.63214 5.88248 6 7.4086 6 8.9999V15.9999H3C2.46957 15.9999 1.96086 15.7892 1.58579 15.4141C1.21071 15.039 1 14.5303 1 13.9999V9.9999C1 9.46947 1.21071 8.96076 1.58579 8.58569C1.96086 8.21061 2.46957 7.9999 3 7.9999H4.062C4.30603 6.0668 5.24708 4.28917 6.70857 3.00058C8.17007 1.71198 10.0516 1.00098 12 1.00098C13.9484 1.00098 15.8299 1.71198 17.2914 3.00058C18.7529 4.28917 19.694 6.0668 19.938 7.9999ZM3 9.9999V13.9999H4V9.9999H3ZM20 9.9999V13.9999H21V9.9999H20ZM7.76 15.7849L8.82 14.0889C9.77308 14.6859 10.8754 15.0017 12 14.9999C13.1246 15.0017 14.2269 14.6859 15.18 14.0889L16.24 15.7849C14.9693 16.581 13.4995 17.0022 12 16.9999C10.5005 17.0022 9.03074 16.581 7.76 15.7849Z" fill="white"></path>
                  </svg>
                  <span>8 495 162 85 05</span>
               </a>
               <a href="mailto:tehnostarzakaz@mail.ru" class="contacts_row">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M3 3H21C21.2652 3 21.5196 3.10536 21.7071 3.29289C21.8946 3.48043 22 3.73478 22 4V20C22 20.2652 21.8946 20.5196 21.7071 20.7071C21.5196 20.8946 21.2652 21 21 21H3C2.73478 21 2.48043 20.8946 2.29289 20.7071C2.10536 20.5196 2 20.2652 2 20V4C2 3.73478 2.10536 3.48043 2.29289 3.29289C2.48043 3.10536 2.73478 3 3 3ZM20 7.238L12.072 14.338L4 7.216V19H20V7.238ZM4.511 5L12.061 11.662L19.502 5H4.511Z" fill="white"></path>
                  </svg>
                  <span>tehnostarzakaz@mail.ru</span>
               </a>

               <div class="social_block">
                  <a href="#" class="social_link">
                     <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/insta.svg" alt="">
                  </a>
                  <a href="#" class="social_link">
                     <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/vk.svg" alt="">
                  </a>
                  <a href="https://wapp.click/79611100467" class="social_link">
                     <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/wa.svg" alt="">
                  </a>
                  <a href="#" class="social_link">
                     <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/fb.svg" alt="">
                  </a>
                  <a href="https://www.youtube.com/channel/UCojtZLZCyphzfhIJWwOtn8A" class="social_link">
                     <img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/youtube.svg" alt="">
                  </a>
               </div>
            </div>

            <div class="mobile_col">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_mobile_menu',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'walker'         => new Tehnostar24_Footer_Nav_Walker( 'footer_link_lg' ),
						'fallback_cb'    => 'tehnostar24_footer_mobile_menu_fallback',
					)
				);
				?>
            </div>

            <div class="footer_col">
				<a href="<?php echo esc_url( home_url( '/katalog/' ) ); ?>" class="footer_link_lg">Каталог</a>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_catalog_menu',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'walker'         => new Tehnostar24_Footer_Nav_Walker( 'footer_link' ),
						'fallback_cb'    => 'tehnostar24_footer_catalog_menu_fallback',
					)
				);
				?>
            </div>
            <div class="footer_col">
				<a href="<?php echo esc_url( home_url( '/uslugi/' ) ); ?>" class="footer_link_lg">Услуги</a>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_services_menu',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'walker'         => new Tehnostar24_Footer_Nav_Walker( 'footer_link' ),
						'fallback_cb'    => 'tehnostar24_footer_services_menu_fallback',
					)
				);
				?>
            </div>
            <div class="footer_col">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_company_menu',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'walker'         => new Tehnostar24_Footer_Nav_Walker( 'footer_link_lg' ),
						'fallback_cb'    => 'tehnostar24_footer_company_menu_fallback',
					)
				);
				?>
            </div>
         </div>
         <div class="footer_row">
            <p class="footer_txt">© <?php echo esc_html( wp_date( 'Y' ) ); ?> ООО Техностар – грузовые подъемники и лифты.</p>
            <a href="/politika-konfidencialnosti/" class="footer_txt">Политика конфиденциальности</a>
            <a href="https://%D0%BC%D1%83%D0%BB%D1%8C%D1%82%D0%B7%D0%B0%D0%B2%D0%BE%D0%B4.%D1%80%D1%84/" class="multzavod_link">
               <img loading="" alt="">
            </a>
         </div>
      </div>
   </footer>

<?php get_template_part( 'modal' ); ?>

<script type="text/javascript">
   (function(m, e, t, r, i, k, a) {
      m[i] = m[i] || function() {
         (m[i].a = m[i].a || []).push(arguments)
      };
      m[i].l = 1 * new Date();
      k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k,
         a)
   })(window, document, "script", "https://cdn.jsdelivr.net/npm/yandex-metrica-watch/tag.js", "ym");
   ym(88710714, "init", {
      clickmap: true,
      trackLinks: true,
      accurateTrackBounce: true,   
      webvisor: true,
      trackHash: true,
      ecommerce: "dataLayer"
   });
   </script>
<noscript>
      <div><img src="https://mc.yandex.ru/watch/88710714" style="position:absolute; left:-9999px;" alt=""/></div>
   </noscript>

<?php wp_footer(); ?>
</body>
</html>

