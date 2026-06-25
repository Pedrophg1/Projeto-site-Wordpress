<?php
require dirname( __DIR__ ) . '/wp-load.php';

switch_theme( 'codise-astra-child' );
update_option( 'template', 'astra' );
update_option( 'stylesheet', 'codise-astra-child' );

echo 'Active theme: ' . wp_get_theme()->get( 'Name' ) . PHP_EOL;
