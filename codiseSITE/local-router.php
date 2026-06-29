<?php
function codise_str_starts_with($haystack, $needle) {
	return $needle === '' || strpos($haystack, $needle) === 0;
}

function codise_str_contains($haystack, $needle) {
	return $needle === '' || strpos($haystack, $needle) !== false;
}
$request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';

if ( ! empty( $_SERVER['REDIRECT_URL'] ) && $_SERVER['REDIRECT_URL'] !== '/local-router.php' ) {
	$request_uri = $_SERVER['REDIRECT_URL'];
	if ( ! empty( $_SERVER['QUERY_STRING'] ) ) {
		$request_uri .= '?' . $_SERVER['QUERY_STRING'];
	}
}

$path = parse_url($request_uri, PHP_URL_PATH);
$file = __DIR__ . rawurldecode($path);

if ($path !== '/' && is_file($file)) {
    return false;
}

if (codise_str_starts_with($path, '/local')) {
	require __DIR__ . '/local/index.php';
	return true;
}

if ($path === '/wp-admin' || $path === '/wp-admin/') {
	$_SERVER['SCRIPT_NAME'] = '/wp-admin/index.php';
	$_SERVER['PHP_SELF'] = '/wp-admin/index.php';
	$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/wp-admin/index.php';
	require __DIR__ . '/wp-admin/index.php';
	return true;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';

if ($path === '/' || $path === '/index.php') {
	require __DIR__ . '/wp-load.php';
	status_header(200);
	include get_stylesheet_directory() . '/front-page.php';
	return true;
}

$clean_path = trim($path, '/');
if ($clean_path === 'noticias') {
	require __DIR__ . '/wp-load.php';
	global $wp_query;
	$wp_query->is_home = false;
	$wp_query->is_archive = true;
	$wp_query->is_404 = false;
	status_header(200);
	include get_stylesheet_directory() . '/archive-news.php';
	return true;
}

if (
	$clean_path !== ''
	&& !codise_str_contains($clean_path, '.')
	&& !codise_str_starts_with($clean_path, 'wp-')
	&& !codise_str_starts_with($clean_path, 'publicacoes')
	&& !codise_str_starts_with($clean_path, 'protocolo')
	&& !codise_str_starts_with($clean_path, 'QR')
) {
	require __DIR__ . '/wp-load.php';
	$page = get_page_by_path($clean_path);
	if ($page) {
		global $post, $wp_query;
		$post = $page;
		setup_postdata($post);
		$wp_query->is_page = true;
		$wp_query->is_singular = true;
		$wp_query->is_404 = false;
		$wp_query->queried_object = $page;
		$wp_query->queried_object_id = $page->ID;
		status_header(200);
		include get_stylesheet_directory() . '/page.php';
		return true;
	}

	$post_object = get_page_by_path($clean_path, OBJECT, 'post');
	if ($post_object) {
		global $post, $wp_query;
		$post = $post_object;
		setup_postdata($post);
		$wp_query->is_single = true;
		$wp_query->is_singular = true;
		$wp_query->is_404 = false;
		$wp_query->queried_object = $post_object;
		$wp_query->queried_object_id = $post_object->ID;
		status_header(200);
		include get_stylesheet_directory() . '/single.php';
		return true;
	}
}

require __DIR__ . '/index.php';


