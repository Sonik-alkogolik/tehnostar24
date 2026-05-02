<?php
/**
 * Reusable services section.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="services container">
	<h2 class="section_title">Наши услуги</h2>

<div class="services_row">
	<div class="card">
		<div class="card__front" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/img/1651160181.jpg' ); ?>');">
			<div class="gradient"></div>
			<h3 class="card_title">Консультация</h3>
		</div>
		<div class="card__back">
			<div class="card__back_top">
				<h3 class="card__back_title">Консультация</h3>
				<p class="card__back_txt">Наши специалисты расскажут Вам обо всех тонкостях и нюансах</p>
			</div>

			<a href="<?php echo esc_url( home_url( '/uslugi/konsultaciya/' ) ); ?>" class="card_back_link">Подробнее об услуге</a>
		</div>
	</div>

	<div class="card">
		<div class="card__front" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/img/1651160225.jpg' ); ?>');">
			<div class="gradient"></div>
			<h3 class="card_title">Проектирование</h3>
		</div>
		<div class="card__back">
			<div class="card__back_top">
				<h3 class="card__back_title">Проектирование</h3>
				<p class="card__back_txt"></p>
			</div>

			<a href="<?php echo esc_url( home_url( '/uslugi/proektirovanie/' ) ); ?>" class="card_back_link">Подробнее об услуге</a>
		</div>
	</div>

	<div class="card">
		<div class="card__front" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/img/1651160242.jpg' ); ?>');">
			<div class="gradient"></div>
			<h3 class="card_title">Производство</h3>
		</div>
		<div class="card__back">
			<div class="card__back_top">
				<h3 class="card__back_title">Производство</h3>
				<p class="card__back_txt"></p>
			</div>

			<a href="<?php echo esc_url( home_url( '/uslugi/proizvodstvo/' ) ); ?>" class="card_back_link">Подробнее об услуге</a>
		</div>
	</div>

	<div class="card">
		<div class="card__front" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/img/1651160268.jpg' ); ?>');">
			<div class="gradient"></div>
			<h3 class="card_title">Монтаж</h3>
		</div>
		<div class="card__back">
			<div class="card__back_top">
				<h3 class="card__back_title">Монтаж</h3>
				<p class="card__back_txt"></p>
			</div>

			<a href="<?php echo esc_url( home_url( '/uslugi/montazh/' ) ); ?>" class="card_back_link">Подробнее об услуге</a>
		</div>
	</div>
</div>


</section>

