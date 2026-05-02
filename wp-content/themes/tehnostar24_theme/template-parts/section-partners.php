<?php
/**
 * Partners section.
 *
 * @package tehnostar24
 */

defined( 'ABSPATH' ) || exit;

$theme_uri = get_template_directory_uri();
$logos     = array(
	'1651166266.svg',
	'1651166268.svg',
	'1651166270.svg',
	'1651166267.svg',
	'1651166271.svg',
);
?>

<section class="partners container">
	<h2 class="section_title">Мы сотрудничаем <br>с известными компаниями</h2>
	<div class="partners_row">
		<?php foreach ( $logos as $logo_file ) : ?>
			<div class="partners_item">
				<img src="<?php echo esc_url( $theme_uri . '/img/' . $logo_file ); ?>" alt="logo">
			</div>
		<?php endforeach; ?>
	</div>
</section>

