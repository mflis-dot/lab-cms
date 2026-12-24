<?php
/**
 * render.php – blok mf-child/info-firmy.
 * Dostępne zmienne: $attributes, $content, $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mf_firma        = get_bloginfo( 'name' );
$mf_telefon_raw  = get_theme_mod( 'mf_phone', '+48 600 000 000' );
$mf_telefon      = is_string( $mf_telefon_raw ) && '' !== trim( $mf_telefon_raw ) ? $mf_telefon_raw : '+48 600 000 000';
$mf_tel_clean    = preg_replace( '/[^+\d]/', '', $mf_telefon );
$mf_tel_url      = 'tel:' . $mf_tel_clean;
$mf_pokaz_tel    = ! empty( $attributes['pokazTelefon'] );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mf-info-firmy' ) ); ?>>
	<p class="mf-info-firmy__nazwa">
		<strong><?php echo esc_html( $mf_firma ); ?></strong>
	</p>

	<?php if ( $mf_pokaz_tel && '' !== $mf_tel_clean ) : ?>
		<p class="mf-info-firmy__telefon">
			<?php esc_html_e( 'Telefon:', 'mf-child' ); ?>
			<a href="<?php echo esc_url( $mf_tel_url ); ?>">
				<?php echo esc_html( $mf_telefon ); ?>
			</a>
		</p>
	<?php endif; ?>
</div>