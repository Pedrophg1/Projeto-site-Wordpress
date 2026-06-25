<?php
$hero_image = codise_local_post_image_url( get_the_ID(), 'large' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php codise_local_header(); ?>

	<main>
		<?php
		global $post;
		if ( $post ) :
			setup_postdata( $post );
			?>
			<article class="codise-single">
				<header class="codise-single-hero">
					<div class="codise-single-meta">
						<span>Noticia</span>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time>
					</div>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( $hero_image ) : ?>
					<figure class="codise-single-image">
						<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php the_title_attribute(); ?>">
					</figure>
				<?php endif; ?>

				<div class="codise-single-body codise-wp-content" data-search-item>
					<?php the_content(); ?>
				</div>
			</article>
			<?php
			wp_reset_postdata();
		endif;
		?>
	</main>

	<?php codise_local_footer(); ?>
	<?php wp_footer(); ?>
</body>
</html>
