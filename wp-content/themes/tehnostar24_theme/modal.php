<?php
/**
 * Shared modals.
 *
 * @package tehnostar24
 */

$popup_form_shortcode = '[contact-form-7 id="49c3715" title="высплывающая форма"]';
?>
<div class="modal" style="display: none;" id="hidden_ord">
	<h2 class="modal_title" id="modal_title">Заказать товар</h2>
	<h3 class="modal_subtitle">Заполните форму, и мы свяжемся с Вами в ближайшее время для оформления заказа</h3>
	<div id="formus1"><?php echo do_shortcode( $popup_form_shortcode ); ?></div>
</div>

<div class="modal" style="display: none;" id="hidden_cons">
	<h2 class="modal_title">Нужна консультация?</h2>
	<h3 class="modal_subtitle">Заполните форму, и мы свяжемся с Вами в ближайшее время</h3>
	<div id="formus2"><?php echo do_shortcode( $popup_form_shortcode ); ?></div>
</div>

<div class="modal modal_thx" style="display: none;" id="hidden_thx">
	<div>
		<h2 class="modal_title_lg" style="text-align: center;">Спасибо за заявку!</h2>
		<h3 class="modal_subtitle" style="text-align: center;">В скором времени мы свяжемся с Вами</h3>
	</div>
	<img loading="lazy" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/cloud.svg" alt="">
</div>
