<?php
/**
 * page-o-nas.php – szablon tylko dla strony o slugu "o-nas".
 * Hierarchia: page-o-nas.php (child) -> page.php (rodzic) -> index.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'mf-o-nas' ); ?>>
		<header class="entry-header alignwide">
			<h1 class="entry-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="mf-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<div class="entry-content">
			<?php the_content(); ?>
		</div>

		<section class="mf-o-nas-info alignwide" aria-labelledby="mf-o-nas-info-title">
			<h2 id="mf-o-nas-info-title">Dane firmy</h2>
			<ul>
				<li><strong>Nazwa:</strong> MojaFirma Serwis Komputerowy</li>
				<li><strong>Adres:</strong> ul. Przykładowa 12, 60-001 Poznań</li>
				<li><strong>Kontakt:</strong> kontakt@mojafirma.pl | +48 500 000 000</li>
				<li><strong>Godziny otwarcia:</strong> pon.–pt. 9:00–17:00</li>
			</ul>
		</section>
	</article>
	<?php
endwhile;

get_footer();