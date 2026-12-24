<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pokaz_telefon = isset( $attributes['pokazTelefon'] ) ? (bool) $attributes['pokazTelefon'] : true;
$nazwa_firmy   = esc_html__( 'MojaFirma Serwis Komputerowy', 'mf-child' );
$telefon_raw   = '+48 500 000 000';
$telefon_href  = 'tel:' . preg_replace( '/[^+\d]/', '', $telefon_raw );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'mf-info-firmy',
	)
);
?>
<div <?php echo $wrapper_attributes; ?>>
	<p class="mf-info-firmy__nazwa"><strong><?php echo $nazwa_firmy; ?></strong></p>
	<?php if ( $pokaz_telefon ) : ?>
		<p class="mf-info-firmy__tel">
			<?php echo esc_html__( 'Tel.: ', 'mf-child' ); ?>
			<a href="<?php echo esc_url( $telefon_href ); ?>"><?php echo esc_html( $telefon_raw ); ?></a>
		</p>
	<?php endif; ?>
</div>