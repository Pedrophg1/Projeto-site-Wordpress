<?php
require dirname( __DIR__ ) . '/wp-load.php';

$structure_page = get_page_by_path( 'estrutura-administrativa' );
$preview_url = 'https://codise.se.gov.br/wp-content/uploads/2025/07/17.06.25_ORGANOGRAMA-1200x848.jpg';
$image_url = 'https://codise.se.gov.br/wp-content/uploads/2025/07/17.06.25_ORGANOGRAMA.jpg';

$content = <<<HTML
<div class="codise-org-chart-page">
  <figure class="codise-org-chart">
    <button type="button" class="codise-image-zoom" data-zoom-image="{$image_url}" data-zoom-alt="Organograma da CODISE" aria-label="Ampliar organograma">
      <img src="{$preview_url}" alt="Organograma da CODISE">
      <span>Ampliar organograma</span>
    </button>
    <figcaption>Organograma institucional da CODISE atualizado em 17/06/2025.</figcaption>
  </figure>
</div>
HTML;

$page = get_page_by_path( 'estrutura-administrativa/organograma' );
if ( ! $page ) {
	$page = get_page_by_path( 'organograma' );
}
if ( ! $page ) {
	$pages = get_posts( array(
		'post_type'      => 'page',
		'name'           => 'organograma',
		'post_status'    => 'any',
		'posts_per_page' => 1,
	) );
	$page = $pages ? $pages[0] : null;
}

$data = array(
	'post_title'   => 'Organograma',
	'post_name'    => 'organograma',
	'post_type'    => 'page',
	'post_status'  => 'publish',
	'post_content' => $content,
	'menu_order'   => 1,
);

if ( $structure_page ) {
	$data['post_parent'] = (int) $structure_page->ID;
}

if ( $page ) {
	$data['ID'] = $page->ID;
	$id = wp_update_post( wp_slash( $data ), true );
} else {
	$id = wp_insert_post( wp_slash( $data ), true );
}

if ( is_wp_error( $id ) ) {
	fwrite( STDERR, $id->get_error_message() . PHP_EOL );
	exit( 1 );
}

update_post_meta( $id, '_codise_page_kind', 'organograma' );
update_post_meta( $id, '_codise_page_intro', 'Visualize a estrutura organizacional da CODISE em alta resolução.' );
delete_post_meta( $id, '_codise_transparency_category' );

flush_rewrite_rules();

echo 'Configured: Organograma #' . $id . PHP_EOL;
