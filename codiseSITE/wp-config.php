<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'WPCACHEHOME', '/var/www/html/wp-content/plugins/wp-super-cache/' );
$codise_is_local = ( PHP_SAPI === 'cli' ) || ( isset( $_SERVER['HTTP_HOST'] ) && preg_match( '/^(127\.0\.0\.1|localhost)(:\d+)?$/', $_SERVER['HTTP_HOST'] ) );
if ( $codise_is_local && function_exists( 'mysqli_report' ) ) {
	mysqli_report( MYSQLI_REPORT_OFF );
}
if ( $codise_is_local && ! function_exists( 'get_magic_quotes_gpc' ) ) {
	function get_magic_quotes_gpc() {
		return false;
	}
}
if ( $codise_is_local ) {
	error_reporting( E_ERROR | E_PARSE );
	ini_set( 'display_errors', '0' );
	define( 'DISABLE_WP_CRON', true );
}
define( 'DB_NAME', 'portal_codise' );

/** MySQL database username */
define( 'DB_USER', 'root' );

/** MySQL database password */
define( 'DB_PASSWORD', $codise_is_local ? '' : "Codise@_.1" );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

if ( $codise_is_local ) {
	$codise_local_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '127.0.0.1:8082';
	define( 'WP_HOME', 'http://' . $codise_local_host );
	define( 'WP_SITEURL', 'http://' . $codise_local_host );
} else {
	define( 'WP_HOME', 'https://codise.se.gov.br' );
	define( 'WP_SITEURL', 'https://codise.se.gov.br' );
}

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'x24mvq4yypbmjoxlldeyz9yop348fb1s4revdz2mzo4s1ls4jpskzsmnpv1mmgkk' );
define( 'SECURE_AUTH_KEY',  'nnt44qugvu59k1lay3g185ro202t19dl8y9vcn3ldlshlykadraci4zrd862wx9x' );
define( 'LOGGED_IN_KEY',    'n6ptrrsn4oktsugha0lb1qxsu0bhsgyxomiauuvhxmcbtjow94wo2xscxg9syaji' );
define( 'NONCE_KEY',        'klwr8hq6s6u5ecg7s7c9xdu3ivbldmormllw5byyssq4lamik5fptss1me6lwhvx' );
define( 'AUTH_SALT',        'vohjij4xxdrblqqwhcngcvuz8tco5x3wbhtupruw2f8eao7qu27exi36wu3yisn8' );
define( 'SECURE_AUTH_SALT', 'y0aveujqp4jfnkd6ukethgyeq3fy24sijqbr5sfieyyltqwvska5yqbxif0arhlz' );
define( 'LOGGED_IN_SALT',   'an66h9uvthdtk3q8xc7oqirlifctqznqgr7j9rrtnjuqslcvvvp5n0pigoynztwy' );
define( 'NONCE_SALT',       'yaxnlwpe5n8rwmee3iz6osgplrakqeij3fuqdkpv8dmboxkpmyc98rznxaf9hv5b' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpkr_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

if ( ! $codise_is_local ) {
	/* Configure HTTP Proxy Server */
	define('WP_PROXY_HOST', '172.28.110.20');
	define('WP_PROXY_PORT', '8080');
	define('WP_PROXY_USERNAME', 'jonathas.santos');
	define('WP_PROXY_PASSWORD', '@dmin1590');
	//define('WP_PROXY_BYPASS_HOSTS', 'localhost');
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once( ABSPATH . 'wp-settings.php' );
//Disable File Edits
define('DISALLOW_FILE_EDIT', true);
