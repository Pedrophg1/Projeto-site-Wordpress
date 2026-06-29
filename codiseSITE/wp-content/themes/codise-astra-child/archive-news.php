<?php
$hero_image = site_url( '/wp-content/uploads/2019/01/04122018-Visita-Governador-Hydra-940x400.jpeg' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'codise-news-archive' ); ?>>
	<?php codise_local_header(); ?>

	<main>
		<section class="codise-page-hero" style="--page-hero-image: url('<?php echo esc_url( $hero_image ); ?>')">
			<div>
				<span>Noticias</span>
				<h1>Noticias</h1>
				<p>Conteudo publicado no site antigo, agora distribuido no layout atual da CODISE.</p>
			</div>
		</section>

		<section class="documents-section codise-content">
			<?php codise_local_render_news_archive(); ?>
		</section>
	</main>

	<?php codise_local_footer(); ?>
	<?php wp_footer(); ?>
</body>
</html>
