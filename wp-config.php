<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'realestate_wp' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

// define( 'DB_NAME', 'u912243786_homestogether' );

// /** Database username */
// define( 'DB_USER', 'u912243786_root_homes' );

// /** Database password */
// define( 'DB_PASSWORD', 'HomesTogether@1' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          '(1T2my=]|k)#I/r@%eAkG.(2)P4ksU-<QO^x%pE:Gu{};ILx [[D:.;91Z4/;UY`' );
define( 'SECURE_AUTH_KEY',   'gx|a]U<5_b`0RsXbp*zA7o5[ec^*@lo~qEo?Ki$?T]T>dSFVHDlceQM|K5{-}K)3' );
define( 'LOGGED_IN_KEY',     'vZkxaCntSy]ILh2F&TxC?Z~J8An]1xHY|n2/GR[t|Gqn[[PhZrYKu_4}4A2Ujp8k' );
define( 'NONCE_KEY',         '8wma*p?^Oi+}6}2C;e8%j@IQ}jzdU?C8{S$s@o~3_%>nPXAp~_^:`M,Gp@?l;0F(' );
define( 'AUTH_SALT',         'IWE|x8Q-iCw-A/g+3ryVN>,J|+(D4IX,9{s+T4Z0epj){T<}qirVxk%+y!:nz=*!' );
define( 'SECURE_AUTH_SALT',  'hvR=J9Q]o:b(s[ b^CqraYUC?D%v2 ,FzWB_wQo`#=AFjAv8++sTMVf#G~S~b$Gi' );
define( 'LOGGED_IN_SALT',    'K]Kq6pL%xwIlZKS@wTD6TN$UZ)>%5&sKfzy;i{3`bmx&Q!!6N9pK8HoW~I#T-m~0' );
define( 'NONCE_SALT',        'l=scFCsa-ei{XYD;E=06&XZjxLc.%1gO<NKiTMx(`T`/{#t1{>8 |;gB)uVFlA><' );
define( 'WP_CACHE_KEY_SALT', '44*RHNM@r$4aB_>z^KT@m6R:L]hTdb/Y9~_`ivqBo)=em@ ^~p{Cpb$`k M/h;xJ' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */

/** The URL where WordPress is installed. */
$ht_host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( $_SERVER['HTTP_HOST'] ) : '';
if ( $ht_host === '' || strpos( $ht_host, 'localhost' ) === 0 || strpos( $ht_host, '127.0.0.1' ) === 0 ) {
	// Local development (XAMPP).
	define( 'WP_HOME', 'http://localhost/realEstate' );
	define( 'WP_SITEURL', 'http://localhost/realEstate' );
} else {
	// Production.
	define( 'WP_HOME', 'https://homestogether.psmcodes.in' );
	define( 'WP_SITEURL', 'https://homestogether.psmcodes.in' );
}



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
