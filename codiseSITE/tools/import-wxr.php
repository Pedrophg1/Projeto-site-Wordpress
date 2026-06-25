<?php
require dirname( __DIR__ ) . '/wp-load.php';

$xml_file = dirname( __DIR__ ) . '/wp-content/uploads/wpallimport/files/codise.WordPress.2019_05_08.xml';

if ( ! file_exists( $xml_file ) ) {
	fwrite( STDERR, "XML not found\n" );
	exit( 1 );
}

$xml = simplexml_load_file( $xml_file, 'SimpleXMLElement', LIBXML_NOCDATA );
if ( ! $xml ) {
	fwrite( STDERR, "Invalid XML\n" );
	exit( 1 );
}

$wp = $xml->channel->children( 'wp', true );
foreach ( $wp->category as $category ) {
	$name = trim( (string) $category->cat_name );
	$slug = trim( (string) $category->category_nicename );
	if ( $name && ! term_exists( $name, 'category' ) ) {
		wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
	}
}

$created = array(
	'post'       => 0,
	'page'       => 0,
	'attachment' => 0,
	'skipped'    => 0,
);

foreach ( $xml->channel->item as $item ) {
	$namespaces = $item->children( 'wp', true );
	$content_ns = $item->children( 'content', true );
	$excerpt_ns = $item->children( 'excerpt', true );

	$type = (string) $namespaces->post_type;
	if ( ! in_array( $type, array( 'post', 'page', 'attachment' ), true ) ) {
		$created['skipped']++;
		continue;
	}

	$status = (string) $namespaces->status;
	if ( ! $status ) {
		$status = 'publish';
	}

	$title = trim( (string) $item->title );
	if ( '' === $title ) {
		$title = ucfirst( $type ) . ' ' . (string) $namespaces->post_id;
	}

	$content = localize_codise_content( (string) $content_ns->encoded );
	$excerpt = localize_codise_content( (string) $excerpt_ns->encoded );
	$date = (string) $namespaces->post_date;
	if ( ! $date || '0000-00-00 00:00:00' === $date ) {
		$date = current_time( 'mysql' );
	}

	$postarr = array(
		'import_id'      => (int) $namespaces->post_id,
		'post_author'    => 1,
		'post_date'      => $date,
		'post_date_gmt'  => get_gmt_from_date( $date ),
		'post_content'   => $content,
		'post_excerpt'   => $excerpt,
		'post_title'     => $title,
		'post_status'    => $status,
		'post_name'      => (string) $namespaces->post_name,
		'post_type'      => $type,
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
		'guid'           => localize_codise_content( (string) $item->guid ),
	);

	$id = wp_insert_post( wp_slash( $postarr ), true );
	if ( is_wp_error( $id ) ) {
		$created['skipped']++;
		continue;
	}

	foreach ( $item->category as $cat ) {
		$domain = (string) $cat['domain'];
		if ( 'category' === $domain ) {
			wp_set_object_terms( $id, trim( (string) $cat ), 'category', true );
		}
	}

	foreach ( $namespaces->postmeta as $meta ) {
		$key = (string) $meta->meta_key;
		if ( '' === $key || str_starts_with( $key, '_edit_' ) ) {
			continue;
		}
		add_post_meta( $id, $key, maybe_unserialize( localize_codise_content( (string) $meta->meta_value ) ) );
	}

	if ( 'attachment' === $type ) {
		$url = localize_codise_content( (string) $namespaces->attachment_url );
		if ( $url ) {
			update_post_meta( $id, '_codise_local_attachment_url', $url );
		}
	}

	$created[ $type ]++;
}

$home = get_page_by_path( 'codise-local-home' );
if ( ! $home ) {
	$home_id = wp_insert_post( array(
		'post_title'   => 'CODISE Local Home',
		'post_name'    => 'codise-local-home',
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => 'Pagina inicial controlada pelo tema CODISE Local.',
	) );
} else {
	$home_id = $home->ID;
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'template', 'codise-local' );
update_option( 'stylesheet', 'codise-local' );
update_option( 'current_theme', 'CODISE Local' );
update_option( 'active_plugins', array() );
update_option( 'blogname', 'CODISE Sergipe' );
update_option( 'blogdescription', 'WordPress local gerado do acervo CODISESITE' );
update_option( 'permalink_structure', '/%postname%/' );

flush_rewrite_rules();

printf(
	"Imported posts=%d pages=%d attachments=%d skipped=%d\n",
	$created['post'],
	$created['page'],
	$created['attachment'],
	$created['skipped']
);

function localize_codise_content( $value ) {
	$site = site_url();
	$replacements = array(
		'https://www.codise.se.gov.br' => $site,
		'http://www.codise.se.gov.br'  => $site,
		'https://codise.se.gov.br'     => $site,
		'http://codise.se.gov.br'      => $site,
		'http://codise.digamais.com'   => $site,
		'https://codise.digamais.com'  => $site,
		'http://codise-v018.codise.gov-se' => $site,
		'https://codise-v018.codise.gov-se' => $site,
	);

	return str_replace( array_keys( $replacements ), array_values( $replacements ), $value );
}
