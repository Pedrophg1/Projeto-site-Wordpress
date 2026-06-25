<?php
if ( is_single() ) {
	include get_template_directory() . '/single.php';
	return;
}

if ( is_page() ) {
	include get_template_directory() . '/page.php';
	return;
}

include get_template_directory() . '/page.php';
